<?php

namespace Tests\Feature;

use App\Http\Controllers\Owner\AuthController;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\WebauthnCredential;
use App\Services\InventoryService;
use App\Services\WebAuthnService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityUpgradeTest extends TestCase
{
    use RefreshDatabase;

    private function createOwner(string $email = 'owner@btautomation.lk'): User
    {
        return User::create([
            'name' => 'BT Owner',
            'email' => $email,
            'password' => Hash::make('OwnerPass@2026'),
            'role' => User::ROLE_OWNER,
            'is_active' => true,
        ]);
    }

    public function test_security_headers_and_session_hardening_defaults(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $response->assertSee('noindex, nofollow, noarchive');
        $response->assertSee('Sign in with Fingerprint');
        $response->assertSee('<meta property="og:image" content="' . asset('images/admin-og-preview.jpg') . '">', false);
        $response->assertSee('<meta property="twitter:image" content="' . asset('images/admin-og-preview.jpg') . '">', false);

        $this->assertTrue((bool) config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
    }

    public function test_predictable_admin_urls_return_404_and_secret_admin_url_works(): void
    {
        // Old/predictable admin & login paths must return 404 (no redirect leakage)
        $this->get('/login')->assertStatus(404);
        $this->post('/login', [])->assertStatus(404);
        $this->get('/owner')->assertStatus(404);
        $this->get('/owner/products')->assertStatus(404);
        $this->get('/admin')->assertStatus(404);
        $this->patchJson('/api/admin/products/1/stock', ['stock_qty' => 5])->assertStatus(404);

        // Secret admin URL serves login & authenticated owner routes cleanly
        $adminPath = config('app.admin_path');
        $this->assertNotEmpty($adminPath);
        $this->assertStringEndsWith('/' . $adminPath . '/login', route('login'));

        $robotsRes = $this->get('/robots.txt');
        $robotsRes->assertStatus(200);
        $robots = $robotsRes->getContent();
        $this->assertStringNotContainsString($adminPath, $robots);
        $this->assertStringContainsString('Sitemap: ' . route('sitemap'), $robots);

        $owner = $this->createOwner();
        $dashRes = $this->actingAs($owner)->get(route('owner.dashboard'));
        $dashRes->assertStatus(200);
        $dashRes->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
        $this->assertStringContainsString('no-store', (string) $dashRes->headers->get('Cache-Control'));
    }

    public function test_owner_sees_all_security_tabs_and_can_manage_staff_and_enforce_rbac(): void
    {
        $owner = $this->createOwner();

        // Owner sees all 3 tabs
        $res = $this->actingAs($owner)->get(route('owner.settings'));
        $res->assertStatus(200);
        $res->assertSee('My Security');
        $res->assertSee('Staff Accounts');
        $res->assertSee('Audit Log');

        // Weak password rejected
        $weakRes = $this->actingAs($owner)->post(route('owner.settings.staff.store'), [
            'name' => 'Weak User',
            'email' => 'weak@btautomation.lk',
            'role' => 'staff',
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ]);
        $weakRes->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'weak@btautomation.lk']);

        // Owner creates Staff with strong password
        $createRes = $this->actingAs($owner)->post(route('owner.settings.staff.store'), [
            'name' => 'Kasun Staff',
            'email' => 'staff@btautomation.lk',
            'role' => 'staff',
            'password' => 'StaffPass@2026',
            'password_confirmation' => 'StaffPass@2026',
        ]);
        $createRes->assertRedirect(route('owner.settings.staff'));

        $staff = User::where('email', 'staff@btautomation.lk')->firstOrFail();
        $this->assertSame(User::ROLE_STAFF, $staff->role);
        $this->assertTrue($staff->is_active);
        $this->assertDatabaseHas('audit_logs', ['action' => 'staff_created', 'module' => 'Staff']);

        // Staff logs in via password -> audit logged + dashboard works
        $this->post(route('logout'));
        $loginRes = $this->post(route('login'), [
            'email' => 'staff@btautomation.lk',
            'password' => 'StaffPass@2026',
        ]);
        $loginRes->assertRedirect(route('owner.dashboard'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'login_password', 'user_id' => $staff->id]);

        // Staff can view Dashboard, Products, and own My Security tab
        $this->actingAs($staff)->get(route('owner.dashboard'))->assertStatus(200);
        $this->actingAs($staff)->get(route('owner.products.index'))->assertStatus(200);

        $staffSettings = $this->actingAs($staff)->get(route('owner.settings'));
        $staffSettings->assertStatus(200);
        $staffSettings->assertSee('Change Account Password');
        $staffSettings->assertSee('Fingerprint Login');
        $staffSettings->assertSee('Active Sessions');
        $staffSettings->assertDontSee('Staff and Owner Accounts');
        $staffSettings->assertDontSee('Immutable Audit Log');

        // Staff strictly receives 403 Forbidden on Staff Management & Audit Log URLs
        $this->actingAs($staff)->get(route('owner.settings', ['tab' => 'staff']))->assertStatus(403);
        $this->actingAs($staff)->get(route('owner.settings', ['tab' => 'audit-log']))->assertStatus(403);
        $this->actingAs($staff)->get(route('owner.settings.staff'))->assertStatus(403);
        $this->actingAs($staff)->get(route('owner.settings.audit-logs'))->assertStatus(403);
        $this->actingAs($staff)->post(route('owner.settings.staff.store'), [])->assertStatus(403);
        $this->actingAs($staff)->patch(route('owner.settings.staff.toggle-status', $owner->id))->assertStatus(403);
    }

    public function test_disabling_staff_invalidates_sessions_kicks_user_out_and_blocks_login(): void
    {
        $owner = $this->createOwner();
        $staff = User::create([
            'name' => 'Test Staff',
            'email' => 'kasun@btautomation.lk',
            'password' => Hash::make('KasunPass@2026'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        // Seed active session rows for staff in DB
        DB::table('sessions')->insert([
            'id' => 'staff_sess_12345',
            'user_id' => $staff->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 Chrome/120',
            'payload' => base64_encode('a:0:{}'),
            'last_activity' => now()->timestamp,
        ]);

        // Owner cannot disable themselves
        $selfDisable = $this->actingAs($owner)->patch(route('owner.settings.staff.toggle-status', $owner->id));
        $selfDisable->assertSessionHas('error');
        $this->assertTrue($owner->fresh()->is_active);

        // Owner disables Staff -> sessions purged immediately + audit log created
        $disableRes = $this->actingAs($owner)->patch(route('owner.settings.staff.toggle-status', $staff->id));
        $disableRes->assertRedirect(route('owner.settings.staff'));
        $this->assertFalse($staff->fresh()->is_active);
        $this->assertDatabaseMissing('sessions', ['id' => 'staff_sess_12345']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'staff_disabled', 'module' => 'Staff']);

        // Existing authenticated Staff request is immediately kicked out on next hit
        $kicked = $this->actingAs($staff->fresh())->get(route('owner.dashboard'));
        $kicked->assertRedirect(route('login'));
        $this->assertGuest();

        // Future password login blocked
        $blockedPw = $this->post(route('login'), [
            'email' => 'kasun@btautomation.lk',
            'password' => 'KasunPass@2026',
        ]);
        $blockedPw->assertSessionHasErrors('email');
        $this->assertGuest();

        // Future fingerprint login options blocked with 403
        $blockedFp = $this->postJson(route('login.webauthn.options'), [
            'email' => 'kasun@btautomation.lk',
        ]);
        $blockedFp->assertStatus(403);
    }

    public function test_reset_staff_password_and_revoke_sessions(): void
    {
        $owner = $this->createOwner();
        $staff = User::create([
            'name' => 'Reset Staff',
            'email' => 'reset@btautomation.lk',
            'password' => Hash::make('OldPass@2026'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        DB::table('sessions')->insert([
            'id' => 'staff_active_sess_99',
            'user_id' => $staff->id,
            'ip_address' => '10.0.0.5',
            'user_agent' => 'Mozilla/5.0 Android Chrome',
            'payload' => base64_encode('a:0:{}'),
            'last_activity' => now()->timestamp,
        ]);

        $res = $this->actingAs($owner)->post(route('owner.settings.staff.reset-password', $staff->id), [
            'password' => 'NewStaff@2026',
            'password_confirmation' => 'NewStaff@2026',
        ]);
        $res->assertRedirect(route('owner.settings.staff'));
        $this->assertDatabaseMissing('sessions', ['id' => 'staff_active_sess_99']);
        $this->assertTrue(Hash::check('NewStaff@2026', $staff->fresh()->password));
        $this->assertDatabaseHas('audit_logs', ['action' => 'staff_password_reset']);

        // Test revoke other sessions for owner
        DB::table('sessions')->insert([
            'id' => 'owner_other_device_sess',
            'user_id' => $owner->id,
            'ip_address' => '192.168.1.50',
            'user_agent' => 'Mozilla/5.0 iPhone Safari',
            'payload' => base64_encode('a:0:{}'),
            'last_activity' => now()->timestamp,
        ]);

        $revokeRes = $this->actingAs($owner)->post(route('owner.settings.sessions.revoke-others'), [
            'current_password' => 'OwnerPass@2026',
        ]);
        $revokeRes->assertRedirect(route('owner.settings', ['tab' => 'my-security']));
        $this->assertDatabaseMissing('sessions', ['id' => 'owner_other_device_sess']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'sessions_revoked']);
    }

    public function test_five_failed_logins_trigger_fifteen_minute_lockout_and_audit_log(): void
    {
        $owner = $this->createOwner('locktest@btautomation.lk');
        $key = AuthController::throttleKey('locktest@btautomation.lk', '127.0.0.1');
        RateLimiter::clear($key);

        for ($i = 1; $i <= 5; $i++) {
            $res = $this->post(route('login'), [
                'email' => 'locktest@btautomation.lk',
                'password' => 'WrongPassword123',
            ]);
            $res->assertSessionHasErrors('email');
        }

        $this->assertTrue(RateLimiter::tooManyAttempts($key, 5));
        $this->assertSame(5, AuditLog::where('action', 'login_failed')->count());
        $this->assertSame(1, AuditLog::where('action', 'login_locked_out')->count());

        // Even correct password is blocked while locked out
        $lockedAttempt = $this->post(route('login'), [
            'email' => 'locktest@btautomation.lk',
            'password' => 'OwnerPass@2026',
        ]);
        $lockedAttempt->assertSessionHasErrors('email');
        $this->assertGuest();

        RateLimiter::clear($key);
    }

    public function test_catalog_stock_and_product_actions_write_immutable_audit_logs(): void
    {
        $owner = $this->createOwner();
        $cat = Category::create([
            'name' => 'Inverters',
            'slug' => 'inverters',
            'description' => 'Drives',
            'icon' => 'activity',
        ]);

        // Create Product
        $createRes = $this->actingAs($owner)->post(route('owner.products.store'), [
            'category_id' => $cat->id,
            'name' => 'Delta VFD-M 7.5kW',
            'sku' => 'VFD-DM-75',
            'brand' => 'Delta',
            'price' => 85000,
            'stock_status' => 'In Stock',
            'stock_qty' => 4,
            'low_stock_threshold' => 5,
            'auto_out_of_stock' => '1',
        ]);
        $createRes->assertRedirect(route('owner.products.index'));

        $product = Product::where('sku', 'VFD-DM-75')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'product_created', 'module' => 'Catalog']);

        // Inline stock adjustment
        $stockRes = $this->actingAs($owner)->patchJson(route('owner.products.stock.update', $product->id), [
            'stock_qty' => 12,
        ]);
        $stockRes->assertStatus(200)->assertJson(['success' => true, 'stock_qty' => 12]);
        $stockLog = AuditLog::where('action', 'stock_updated')->latest('id')->first();
        $this->assertNotNull($stockLog);
        $this->assertStringContainsString('4 -> 12', $stockLog->description);
        $this->assertStringContainsString('VFD-DM-75', $stockLog->description);

        // Update product
        $this->actingAs($owner)->put(route('owner.products.update', $product->id), [
            'category_id' => $cat->id,
            'name' => 'Delta VFD-M 7.5kW Pro',
            'sku' => 'VFD-DM-75',
            'brand' => 'Delta',
            'price' => 88000,
            'stock_status' => 'In Stock',
            'stock_qty' => 12,
            'low_stock_threshold' => 5,
            'auto_out_of_stock' => '1',
        ])->assertRedirect(route('owner.products.index'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'product_updated', 'module' => 'Catalog']);

        // Delete product
        $this->actingAs($owner)->delete(route('owner.products.destroy', $product->id))
            ->assertRedirect(route('owner.products.index'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'product_deleted', 'module' => 'Catalog']);

        // Ensure no update/delete route exists for audit logs
        $this->actingAs($owner)->delete(route('owner.settings.audit-logs') . '/1')->assertStatus(404);
        $this->actingAs($owner)->put(route('owner.settings.audit-logs') . '/1', [])->assertStatus(404);
    }

    public function test_webauthn_registration_options_enforce_platform_and_user_verification(): void
    {
        $owner = $this->createOwner();

        $res = $this->actingAs($owner)->postJson(route('owner.settings.webauthn.register-options'));
        $res->assertStatus(200);

        $json = $res->json('publicKey');
        $this->assertSame('platform', $json['authenticatorSelection']['authenticatorAttachment'] ?? null);
        $this->assertSame('required', $json['authenticatorSelection']['userVerification'] ?? null);
        $this->assertNotEmpty($json['challenge']);
    }

    public function test_bulk_import_writes_audit_log_entry(): void
    {
        $owner = $this->createOwner();
        $cat = Category::create([
            'name' => 'Controllers',
            'slug' => 'controllers',
            'description' => 'PLC units',
            'icon' => 'cpu',
        ]);

        $token = 'test_import_token_123';
        Cache::put("bulk_import_{$token}", [
            'user_id' => $owner->id,
            'auto_create_categories' => false,
            'products' => [
                [
                    'name' => 'Coolmay FX3GC',
                    'sku' => 'CLM-FX3GC',
                    'category_name' => $cat->name,
                    'category_id' => $cat->id,
                    'brand' => 'Coolmay',
                    'variant_label' => 'Model / Option',
                    'price' => 42000,
                    'stock_status' => 'In Stock',
                    'stock_qty' => 8,
                    'low_stock_threshold' => 3,
                    'auto_out_of_stock' => true,
                    'is_featured' => false,
                    'introduction' => 'Industrial PLC',
                    'performance_features' => [],
                    'protections' => [],
                    'services_included' => Product::DEFAULT_SERVICES,
                    'specifications' => [],
                    'primary_image_url' => null,
                    'gallery_image_urls' => [],
                    'datasheet_url' => null,
                    'variants' => [],
                    'has_duplicate_sku' => false,
                ],
            ],
        ], now()->addMinutes(10));

        $res = $this->actingAs($owner)->postJson(route('owner.products.bulk-import.execute'), [
            'token' => $token,
            'duplicate_mode' => 'skip',
        ]);

        $res->assertStatus(200)->assertJson(['createdCount' => 1]);
        $log = AuditLog::where('action', 'bulk_import_completed')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString('1 created', $log->description);
    }

    public function test_webauthn_login_verifies_ecdsa_signature_and_blocks_counter_replay(): void
    {
        $owner = $this->createOwner('fp@btautomation.lk');
        $service = app(WebAuthnService::class);

        $publicKeyPem = "-----BEGIN PUBLIC KEY-----\nMFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEmSejCLz4u28L9xYpBkvWWV0NskOK\nALABpvOcqXqOBeDNfqYRv/P3Dw6z+3KDqZkRwdP5YOJ9Dw+B5EVAhGRYtQ==\n-----END PUBLIC KEY-----\n";
        $privateKeyPem = "-----BEGIN PRIVATE KEY-----\nMIGHAgEAMBMGByqGSM49AgEGCCqGSM49AwEHBG0wawIBAQQggn5nkuVag/E5lCki\n2TINw0SXcuecgm3Jma4fkdl5mZ6hRANCAASZJ6MIvPi7bwv3FikGS9ZZXQ2yQ4oA\nsAGm85ypeo4F4M1+phG/8/cPDrP7coOpmRHB0/lg4n0PD4HkRUCEZFi1\n-----END PRIVATE KEY-----\n";
        $ecKey = openssl_pkey_get_private($privateKeyPem);
        $this->assertNotFalse($ecKey);
        $credIdBin = random_bytes(32);
        $credIdB64Url = $service->base64UrlEncode($credIdBin);

        $cred = WebauthnCredential::create([
            'user_id' => $owner->id,
            'name' => 'Laptop Biometric',
            'credential_id' => $credIdB64Url,
            'credential_id_hash' => WebauthnCredential::hashCredentialId($credIdB64Url),
            'public_key' => $publicKeyPem,
            'sign_count' => 5,
        ]);

        $buildSignedPayload = function (string $challengeB64Url, int $signCount) use ($ecKey) {
            $clientDataJson = json_encode([
                'type' => 'webauthn.get',
                'challenge' => $challengeB64Url,
                'origin' => 'http://localhost',
                'crossOrigin' => false,
            ]);
            // rpIdHash (localhost) + flags (UP 0x01 | UV 0x04 = 0x05) + big-endian uint32 signCount
            $authDataBin = hash('sha256', 'localhost', true) . "\x05" . pack('N', $signCount);
            $signedBytes = $authDataBin . hash('sha256', $clientDataJson, true);
            openssl_sign($signedBytes, $sigBin, $ecKey, OPENSSL_ALGO_SHA256);

            return [$clientDataJson, $authDataBin, $sigBin];
        };

        $adminPath = config('app.admin_path');

        // Valid assertion with incremented signCount = 6
        $optRes = $this->postJson("http://localhost/{$adminPath}/login/webauthn/options", ['email' => 'fp@btautomation.lk']);
        $optRes->assertStatus(200);
        $challenge = $optRes->json('publicKey.challenge');

        [$clientDataJson, $authDataBin, $sigBin] = $buildSignedPayload($challenge, 6);
        $verifyRes = $this->postJson("http://localhost/{$adminPath}/login/webauthn/verify", [
            'id' => $credIdB64Url,
            'clientDataJSON' => $service->base64UrlEncode($clientDataJson),
            'authenticatorData' => $service->base64UrlEncode($authDataBin),
            'signature' => $service->base64UrlEncode($sigBin),
            'userHandle' => $service->base64UrlEncode((string) $owner->id),
        ]);

        $verifyRes->assertStatus(200)->assertJson(['success' => true]);
        $this->assertAuthenticatedAs($owner);
        $this->assertSame(6, $cred->fresh()->sign_count);
        $this->assertDatabaseHas('audit_logs', ['action' => 'login_fingerprint', 'user_id' => $owner->id]);

        // Log out and simulate replay attack using stale signCount = 6 (<= stored 6)
        $this->post(route('logout'));
        $optRes2 = $this->postJson("http://localhost/{$adminPath}/login/webauthn/options", ['email' => 'fp@btautomation.lk']);
        $optRes2->assertStatus(200);
        $challenge2 = $optRes2->json('publicKey.challenge');

        [$clientDataJson2, $authDataBin2, $sigBin2] = $buildSignedPayload($challenge2, 6);
        $replayRes = $this->postJson("http://localhost/{$adminPath}/login/webauthn/verify", [
            'id' => $credIdB64Url,
            'clientDataJSON' => $service->base64UrlEncode($clientDataJson2),
            'authenticatorData' => $service->base64UrlEncode($authDataBin2),
            'signature' => $service->base64UrlEncode($sigBin2),
        ]);

        $replayRes->assertStatus(401);
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['action' => 'login_failed', 'user_id' => $owner->id]);
    }

    public function test_owner_can_change_own_and_staff_email_with_rbac_and_audit_log(): void
    {
        $owner = $this->createOwner('owner@btautomation.lk');
        $staff = User::create([
            'name' => 'Gihan Staff',
            'email' => 'gihan@btautomation.lk',
            'password' => Hash::make('StaffPass@2026'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        // Staff is strictly forbidden from Owner email routes & UI
        $this->actingAs($staff)->get(route('owner.settings'))
            ->assertStatus(200)
            ->assertDontSee('Owner Login Email');

        $this->actingAs($staff)->put(route('owner.settings.email'), [
            'email' => 'hacked@btautomation.lk',
            'current_password' => 'StaffPass@2026',
        ])->assertStatus(403);

        $this->actingAs($staff)->patch(route('owner.settings.staff.email', $owner->id), [
            'email' => 'hacked@btautomation.lk',
            'current_password' => 'StaffPass@2026',
        ])->assertStatus(403);

        // Wrong current password rejected for Owner
        $this->actingAs($owner)->put(route('owner.settings.email'), [
            'email' => 'new-owner@btautomation.lk',
            'current_password' => 'WrongPassword1',
        ])->assertSessionHasErrors('current_password');
        $this->assertSame('owner@btautomation.lk', $owner->fresh()->email);

        // Duplicate email (case-insensitive) rejected
        $this->actingAs($owner)->put(route('owner.settings.email'), [
            'email' => 'GIHAN@btautomation.lk',
            'current_password' => 'OwnerPass@2026',
        ])->assertSessionHasErrors('email');
        $this->assertSame('owner@btautomation.lk', $owner->fresh()->email);

        // Seed another active session for Owner that must be revoked on email change
        DB::table('sessions')->insert([
            'id' => 'owner_other_device_sess',
            'user_id' => $owner->id,
            'ip_address' => '10.0.0.2',
            'user_agent' => 'Other Browser',
            'payload' => 'dGVzdA==',
            'last_activity' => time(),
        ]);

        // Owner changes own email from My Security tab (normalized lowercase)
        $ownRes = $this->actingAs($owner)->put(route('owner.settings.email'), [
            'email' => '  Director@BTAutomation.lk ',
            'current_password' => 'OwnerPass@2026',
        ]);
        $ownRes->assertRedirect(route('owner.settings', ['tab' => 'my-security']));
        $ownRes->assertSessionHas('success');

        $this->assertSame('director@btautomation.lk', $owner->fresh()->email);
        $this->assertDatabaseMissing('sessions', ['id' => 'owner_other_device_sess']);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'email_changed',
            'user_id' => $owner->id,
            'module' => 'Security',
        ]);

        // Owner updates email via Staff Accounts endpoint cleanly + logs out target's sessions
        DB::table('sessions')->insert([
            'id' => 'staff_other_sess',
            'user_id' => $staff->id,
            'ip_address' => '10.0.0.3',
            'user_agent' => 'Staff Browser',
            'payload' => 'dGVzdA==',
            'last_activity' => time(),
        ]);

        $staffEmailRes = $this->actingAs($owner)->patch(route('owner.settings.staff.email', $staff->id), [
            'email' => 'gihan.new@btautomation.lk',
            'current_password' => 'OwnerPass@2026',
        ]);
        $staffEmailRes->assertRedirect(route('owner.settings.staff'));
        $staffEmailRes->assertSessionHas('success');

        $this->assertSame('gihan.new@btautomation.lk', $staff->fresh()->email);
        $this->assertDatabaseMissing('sessions', ['id' => 'staff_other_sess']);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'email_changed',
            'module' => 'Staff',
        ]);

        // Verify Owner can log out and sign back in with the NEW email, while OLD email no longer works
        $this->post(route('logout'));
        $this->post(route('login'), [
            'email' => 'owner@btautomation.lk',
            'password' => 'OwnerPass@2026',
        ])->assertSessionHasErrors('email');

        $this->post(route('login'), [
            'email' => 'director@btautomation.lk',
            'password' => 'OwnerPass@2026',
        ])->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($owner);
    }

    public function test_owner_can_permanently_remove_staff_account_while_preserving_audit_logs(): void
    {
        $owner = $this->createOwner('owner@btautomation.lk');
        $staff = User::create([
            'name' => 'Former Staff',
            'email' => 'former@btautomation.lk',
            'password' => Hash::make('StaffPass@2026'),
            'role' => User::ROLE_STAFF,
            'is_active' => false,
        ]);

        // Seed session, webauthn device, and audit history for this staff member
        DB::table('sessions')->insert([
            'id' => 'former_staff_sess',
            'user_id' => $staff->id,
            'ip_address' => '10.0.0.9',
            'user_agent' => 'Chrome',
            'payload' => 'dGVzdA==',
            'last_activity' => time(),
        ]);
        AuditLog::create([
            'user_id' => $staff->id,
            'user_name' => $staff->name,
            'user_role' => $staff->role,
            'action' => 'login_password',
            'module' => 'Auth',
            'description' => 'Previous login before removal',
            'created_at' => now(),
        ]);

        // Staff cannot call delete endpoint (403)
        $otherStaff = User::create([
            'name' => 'Active Staff',
            'email' => 'active@btautomation.lk',
            'password' => Hash::make('StaffPass@2026'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);
        $this->actingAs($otherStaff)->delete(route('owner.settings.staff.destroy', $staff->id))->assertStatus(403);

        // Owner cannot delete own account
        $this->actingAs($owner)->delete(route('owner.settings.staff.destroy', $owner->id))
            ->assertRedirect(route('owner.settings.staff'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $owner->id]);

        // Owner permanently removes target staff account
        $delRes = $this->actingAs($owner)->delete(route('owner.settings.staff.destroy', $staff->id));
        $delRes->assertRedirect(route('owner.settings.staff'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
        $this->assertDatabaseMissing('sessions', ['id' => 'former_staff_sess']);
        // Previous audit log remains intact (null user_id, name/role preserved) and new staff_deleted log recorded
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => null,
            'user_name' => 'Former Staff',
            'action' => 'login_password',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'staff_deleted',
            'module' => 'Staff',
            'user_id' => $owner->id,
        ]);
    }
}
