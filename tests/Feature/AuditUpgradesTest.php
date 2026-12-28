<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\RepairJob;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuditUpgradesTest extends TestCase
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

    private function createStaff(string $email = 'staff@btautomation.lk'): User
    {
        return User::create([
            'name' => 'BT Staff',
            'email' => $email,
            'password' => Hash::make('StaffPass@2026'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);
    }

    public function test_dynamic_sitemap_policies_and_custom_error_views_render(): void
    {
        $category = Category::create([
            'name' => 'VFDs and Drives',
            'slug' => 'vfds-and-drives',
            'icon' => 'bolt',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Delta VFD-M 2.2kW',
            'slug' => 'delta-vfd-m-22kw',
            'sku' => 'VFD-DELTA-22',
            'price' => 92000,
            'stock_status' => 'In Stock',
            'stock_qty' => 4,
            'low_stock_threshold' => 2,
        ]);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));
        $sitemap->assertSee(route('products.show', $product->slug), false);
        $sitemap->assertSee(route('policies'), false);

        $detail = $this->get(route('products.show', $product->slug));
        $detail->assertStatus(200);
        $detail->assertSee('Add to Quote List');
        $detail->assertSee('"@type":"Product"', false);
        $detail->assertSee('"@type":"BreadcrumbList"', false);
        $detail->assertSee('<link rel="canonical" href="' . route('products.show', $product->slug) . '">', false);

        // Verify Homepage & Catalog single H1 + canonical tags + WhatsApp/OG social preview image
        $home = $this->get(route('home'));
        $home->assertStatus(200);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $home->getContent()));
        $home->assertSee('<link rel="canonical" href="' . route('home') . '">', false);
        $expectedOgImage = asset('images/og-preview.jpg');
        $home->assertSee('<meta property="og:image" content="' . $expectedOgImage . '">', false);
        $home->assertSee('<meta property="twitter:image" content="' . $expectedOgImage . '">', false);
        $home->assertSee('<meta property="og:image:width" content="1024">', false);
        $detail->assertSee('<meta property="og:image" content="' . $expectedOgImage . '">', false);

        $catalogSorted = $this->get('/products?sort=price_low');
        $catalogSorted->assertStatus(200);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $catalogSorted->getContent()));
        $catalogSorted->assertSee('<link rel="canonical" href="' . route('products.index') . '">', false);

        $policies = $this->get('/warranty-and-policies');
        $policies->assertStatus(200);
        $policies->assertSee('90-Day VFD and Inverter Repair Warranty');

        $this->assertStringContainsString('403', view('errors.403')->render());
        $this->assertStringContainsString('500', view('errors.500')->render());
        $this->assertStringContainsString('503', view('errors.503')->render());
    }

    public function test_variant_search_suggestions_price_filter_and_sort(): void
    {
        $category = Category::create([
            'name' => 'Drives',
            'slug' => 'drives',
            'icon' => 'bolt',
        ]);

        $cheap = Product::create([
            'category_id' => $category->id,
            'name' => 'Omron Relay 24V',
            'slug' => 'omron-relay-24v',
            'sku' => 'REL-24',
            'price' => 2500,
            'stock_status' => 'In Stock',
            'stock_qty' => 10,
            'low_stock_threshold' => 2,
        ]);

        $vfd = Product::create([
            'category_id' => $category->id,
            'name' => 'AS180 Vector Drive',
            'slug' => 'as180-vector-drive',
            'sku' => 'AS180-BASE',
            'price' => 0,
            'stock_status' => 'In Stock',
            'stock_qty' => 0,
            'low_stock_threshold' => 2,
        ]);
        $vfd->variants()->create([
            'label' => '3.7kW / 5HP Heavy Duty',
            'variant_sku' => 'AS180-37-SPEC',
            'price' => 135000,
            'stock_status' => 'In Stock',
            'stock_qty' => 3,
            'low_stock_threshold' => 2,
            'auto_out_of_stock' => true,
            'sort_order' => 0,
        ]);

        // Variant label and variant SKU search on catalog
        $resBySku = $this->get('/products?search=AS180-37-SPEC');
        $resBySku->assertStatus(200);
        $resBySku->assertSee('AS180 Vector Drive');
        $resBySku->assertDontSee('Omron Relay 24V');

        $resByLabel = $this->get('/products?search=Heavy%20Duty');
        $resByLabel->assertStatus(200);
        $resByLabel->assertSee('AS180 Vector Drive');

        // Live autocomplete suggestions must also match variant SKUs and never leak stock_qty
        $suggest = $this->getJson('/api/search-suggestions?query=AS180-37-SPEC');
        $suggest->assertStatus(200);
        $suggest->assertJsonFragment(['name' => 'AS180 Vector Drive']);
        $this->assertStringNotContainsString('stock_qty', $suggest->getContent());

        // Price range matches variant prices
        $priceFiltered = $this->get('/products?min_price=100000&max_price=150000');
        $priceFiltered->assertStatus(200);
        $priceFiltered->assertSee('AS180 Vector Drive');
        $priceFiltered->assertDontSee('Omron Relay 24V');

        // Sort endpoints respond cleanly
        $this->get('/products?sort=price_low')->assertStatus(200);
        $this->get('/products?sort=price_high')->assertStatus(200);
        $this->assertTrue($cheap->id !== $vfd->id);
    }

    public function test_honeypot_blocks_spam_and_quote_items_attach_to_inquiry(): void
    {
        $this->post('/contact', [
            'website_url' => 'http://spam-bot.invalid',
            'name' => 'Bot Sender',
            'email' => 'bot@example.com',
            'message' => 'This is automated spam message content.',
        ])->assertRedirect();

        $this->assertDatabaseCount('inquiries', 0);

        $this->postJson('/api/repairs', [
            'website_url' => 'spam-filled',
            'client_name' => 'Bot Repair',
            'phone' => '0770000000',
            'device_type' => 'Other',
            'brand_model' => 'Spam VFD',
            'fault_description' => 'Automated submission test.',
        ])->assertStatus(201)->assertJsonPath('jobId', 'BT-REP-0000');

        $this->assertDatabaseCount('repair_jobs', 0);

        $quotePayload = json_encode([
            ['name' => 'Siemens S7-1200', 'variant_label' => 'CPU 1214C', 'sku' => '6ES7214', 'qty' => 2],
        ]);

        $this->postJson('/contact', [
            'name' => 'Kasun Perera',
            'email' => 'kasun@factory.lk',
            'phone' => '+94771234567',
            'message' => 'Need formal BOM quotation delivered to Horana.',
            'quote_items' => $quotePayload,
        ])->assertStatus(200);

        $inquiry = Inquiry::first();
        $this->assertNotNull($inquiry);
        $this->assertStringContainsString('Requested Quote / BOM Items', $inquiry->message);
        $this->assertStringContainsString('2x Siemens S7-1200 [CPU 1214C] (SKU: 6ES7214)', $inquiry->message);
    }

    public function test_dynamic_company_contact_settings_and_audit_log(): void
    {
        $owner = $this->createOwner();

        $this->actingAs($owner)
            ->put(route('owner.business-hours.contact'), [
                'company_phone' => '+94 77 999 8877',
                'company_whatsapp' => '+94 77 999 8877',
                'company_email' => 'sales@btindustrial.lk',
                'company_address' => '120 Tech Park Road, Horana, Sri Lanka',
                'company_facebook_url' => 'https://facebook.com/btindustrial',
                'company_facebook_label' => 'BT Automation Official',
                'company_map_query' => '6.7200,80.0700',
                'notification_email' => 'alerts@btindustrial.lk',
            ])
            ->assertRedirect(route('owner.business-hours.index'));

        $contactPage = $this->get('/contact');
        $contactPage->assertStatus(200);
        $contactPage->assertSee('+94 77 999 8877');
        $contactPage->assertSee('sales@btindustrial.lk');
        $contactPage->assertSee('120 Tech Park Road, Horana, Sri Lanka');

        $homePage = $this->get('/');
        $homePage->assertStatus(200);
        $homePage->assertSee('https://wa.me/94779998877', false);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'company_settings_updated',
            'user_id' => $owner->id,
        ]);

        // Keep DB clean of test setting mutation if needed later
        SiteSetting::setValue('company_phone', '+94 70 385 0140');
    }

    public function test_product_duplicate_xlsx_export_and_category_cleanup(): void
    {
        $owner = $this->createOwner();
        $category = Category::create([
            'name' => 'HMIs',
            'slug' => 'hmis',
            'icon' => 'screen',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Weintek MT8071iE HMI',
            'slug' => 'weintek-mt8071ie',
            'sku' => 'HMI-8071',
            'brand' => 'Weintek',
            'variant_label' => 'Screen Size',
            'price' => 54000,
            'stock_status' => 'In Stock',
            'stock_qty' => 6,
            'low_stock_threshold' => 2,
        ]);
        $product->variants()->create([
            'label' => '7 inch',
            'variant_sku' => 'HMI-8071-7',
            'price' => 54000,
            'stock_status' => 'In Stock',
            'stock_qty' => 6,
            'low_stock_threshold' => 2,
            'sort_order' => 0,
        ]);

        $dupRes = $this->actingAs($owner)
            ->post(route('owner.products.duplicate', $product->id));
        $dupRes->assertRedirect();
        $this->assertDatabaseCount('products', 2);
        $this->assertDatabaseHas('products', ['name' => 'Weintek MT8071iE HMI (Copy)']);
        $this->assertDatabaseHas('product_variants', ['variant_sku' => 'HMI-8071-7-COPY']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'product_duplicated']);

        $exportRes = $this->actingAs($owner)->get(route('owner.products.export'));
        $exportRes->assertStatus(200);
        $this->assertStringStartsWith('PK', $exportRes->getContent());
        $this->assertDatabaseHas('audit_logs', ['action' => 'catalog_exported']);

        $this->actingAs($owner)
            ->delete(route('owner.categories.destroy', $category->id))
            ->assertRedirect(route('owner.categories.index'));
        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseHas('audit_logs', ['action' => 'category_deleted']);
    }

    public function test_repair_receipt_audit_trail_and_owner_only_backup_rbac(): void
    {
        $owner = $this->createOwner();
        $staff = $this->createStaff();

        // Repair lifecycle logs and printable receipt
        $this->actingAs($staff)->post(route('owner.repairs.store'), [
            'client_name' => 'Sunil Fernando',
            'phone' => '0712345678',
            'device_type' => 'Other',
            'custom_device_type' => 'Soft Starter',
            'brand_model' => 'ABB PSTX30',
            'fault_description' => 'Bypass contactor error',
            'status' => 'Pending',
        ])->assertRedirect();

        $job = RepairJob::first();
        $this->assertNotNull($job);
        $this->assertDatabaseHas('audit_logs', ['action' => 'repair_created']);

        $receiptRes = $this->actingAs($staff)->get(route('owner.repairs.receipt', $job->id));
        $receiptRes->assertStatus(200);
        $receiptRes->assertSee($job->job_id);
        $receiptRes->assertSee('90-day component and workmanship warranty');

        // Staff is strictly forbidden from Owner-only JSON database backup
        $this->actingAs($staff)
            ->get(route('owner.settings.backup'))
            ->assertStatus(403);

        // Owner can download full non-secret JSON database backup
        $backupRes = $this->actingAs($owner)->get(route('owner.settings.backup'));
        $backupRes->assertStatus(200);
        $decoded = json_decode($backupRes->getContent(), true);
        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('tables', $decoded);
        $this->assertArrayHasKey('repair_jobs', $decoded['tables']);
        $this->assertStringNotContainsString($owner->password, $backupRes->getContent());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'database_backup_downloaded',
            'user_id' => $owner->id,
        ]);
    }
}
