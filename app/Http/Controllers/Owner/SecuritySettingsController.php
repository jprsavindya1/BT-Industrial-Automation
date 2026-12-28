<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\SessionDeviceService;
use App\Services\WebAuthnService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class SecuritySettingsController extends Controller
{
    public function __construct(
        private readonly SessionDeviceService $sessionDeviceService,
        private readonly WebAuthnService $webAuthnService
    ) {
    }

    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();
        $tab = $request->query('tab', 'my-security');

        if (!in_array($tab, ['my-security', 'staff', 'audit-log'], true)) {
            $tab = 'my-security';
        }

        if (!$user->isOwner() && in_array($tab, ['staff', 'audit-log'], true)) {
            abort(403, 'Forbidden. Owner privileges are required to access this section.');
        }

        return view('owner.settings', $this->buildViewData($request, $tab));
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        /** @var User $user */
        $user = $request->user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->regenerate();

        AuditLogger::log(
            'password_changed',
            'Security',
            "Changed account password ({$user->email})",
            $user,
            $request
        );

        return redirect()
            ->route('owner.settings', ['tab' => 'my-security'])
            ->with('success', 'Password updated successfully.');
    }

    public function updateEmail(Request $request)
    {
        /** @var User $user */
        $user = $request->user();
        if (!$user->isOwner()) {
            abort(403, 'Forbidden. Only Owner accounts can change login email.');
        }

        $result = $this->processEmailUpdate($request, $user, 'Security');

        return redirect()
            ->route('owner.settings', ['tab' => 'my-security'])
            ->with($result['status'], $result['message']);
    }

    /**
     * Shared validation, normalization, session invalidation, and audit logging for login email updates.
     *
     * @return array{changed: bool, status: 'success'|'error', message: string}
     */
    public function processEmailUpdate(Request $request, User $target, string $module = 'Security'): array
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'current_password' => ['required', 'current_password'],
        ]);

        /** @var User $actor */
        $actor = $request->user();
        $newEmail = strtolower(trim((string) $validated['email']));
        $oldEmail = strtolower(trim((string) $target->email));

        if ($newEmail === $oldEmail) {
            return [
                'changed' => false,
                'status' => 'error',
                'message' => 'The new email address is the same as the current email address.',
            ];
        }

        $exists = User::query()
            ->whereRaw('LOWER(email) = ?', [$newEmail])
            ->where('id', '!=', $target->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'email' => 'This email address is already registered to another account.',
            ]);
        }

        $target->forceFill([
            'email' => $newEmail,
            'remember_token' => Str::random(60),
        ])->save();

        RateLimiter::clear(AuthController::throttleKey($oldEmail, $request->ip()));

        $isSelf = (int) $target->id === (int) $actor->id;
        if ($isSelf) {
            $request->session()->regenerate();
            $revokedCount = $this->sessionDeviceService->revokeOtherSessions($target, $request->session()->getId());
            $sessionNote = $revokedCount > 0 ? " {$revokedCount} other active session(s) signed out." : '';
        } else {
            $this->sessionDeviceService->invalidateAllUserSessions($target);
            $sessionNote = ' Their active sessions have been signed out.';
        }

        AuditLogger::log(
            'email_changed',
            $module,
            "Changed login email for {$target->name} from {$oldEmail} to {$newEmail}",
            $actor,
            $request
        );

        return [
            'changed' => true,
            'status' => 'success',
            'message' => $isSelf
                ? "Your login email has been updated to {$newEmail}.{$sessionNote}"
                : "Updated login email for {$target->name} to {$newEmail}.{$sessionNote}",
        ];
    }

    public function revokeSession(Request $request, string $sessionId)
    {
        /** @var User $user */
        $user = $request->user();
        $currentId = $request->session()->getId();

        if (hash_equals($currentId, $sessionId)) {
            return redirect()
                ->route('owner.settings', ['tab' => 'my-security'])
                ->with('error', 'Use the Logout button to end your current session.');
        }

        $deleted = $this->sessionDeviceService->revokeSession($user, $sessionId);

        if ($deleted) {
            AuditLogger::log(
                'sessions_revoked',
                'Security',
                "Revoked a device session for {$user->email}",
                $user,
                $request
            );

            return redirect()
                ->route('owner.settings', ['tab' => 'my-security'])
                ->with('success', 'Selected device session has been signed out.');
        }

        return redirect()
            ->route('owner.settings', ['tab' => 'my-security'])
            ->with('error', 'Session not found or already expired.');
    }

    public function revokeOtherSessions(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $currentId = $request->session()->getId();
        $count = $this->sessionDeviceService->revokeOtherSessions($user, $currentId);

        AuditLogger::log(
            'sessions_revoked',
            'Security',
            "Logged out all other devices ({$count} session(s) terminated)",
            $user,
            $request
        );

        return redirect()
            ->route('owner.settings', ['tab' => 'my-security'])
            ->with('success', $count > 0
                ? "Signed out {$count} other active session(s)."
                : 'No other active device sessions were found.');
    }

    /**
     * Build shared tab view data while strictly withholding Owner-only data from Staff accounts.
     */
    public function buildViewData(Request $request, string $activeTab = 'my-security'): array
    {
        /** @var User $user */
        $user = $request->user();
        $credentials = $user->webauthnCredentials()->get();
        $activeSessions = $this->sessionDeviceService->getActiveSessions($user, $request->session()->getId());
        $detectedDeviceName = $this->webAuthnService->detectDeviceName($request->userAgent());

        $staffUsers = collect();
        $auditLogs = null;
        $auditFilterUsers = collect();
        $auditActions = collect();
        $auditModules = collect();

        if ($user->isOwner()) {
            $staffUsers = User::query()
                ->orderByRaw("CASE WHEN role = 'owner' THEN 0 ELSE 1 END")
                ->orderBy('name')
                ->get();

            $auditQuery = AuditLog::query()->latest('created_at')->latest('id');

            if ($request->filled('search')) {
                $search = trim((string) $request->input('search'));
                $auditQuery->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%{$search}%")
                        ->orWhere('user_name', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%");
                });
            }

            if ($request->filled('user_id')) {
                $auditQuery->where('user_id', (int) $request->input('user_id'));
            }

            if ($request->filled('action_filter')) {
                $auditQuery->where('action', (string) $request->input('action_filter'));
            }

            if ($request->filled('module_filter')) {
                $auditQuery->where('module', (string) $request->input('module_filter'));
            }

            if ($request->filled('date_from')) {
                $auditQuery->whereDate('created_at', '>=', (string) $request->input('date_from'));
            }

            if ($request->filled('date_to')) {
                $auditQuery->whereDate('created_at', '<=', (string) $request->input('date_to'));
            }

            $auditLogs = $auditQuery->paginate(20)->withQueryString();
            $auditFilterUsers = User::orderBy('name')->get(['id', 'name', 'role']);
            $auditActions = AuditLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');
            $auditModules = AuditLog::query()->select('module')->distinct()->orderBy('module')->pluck('module');
        }

        return [
            'activeTab' => $activeTab,
            'currentUser' => $user,
            'credentials' => $credentials,
            'activeSessions' => $activeSessions,
            'detectedDeviceName' => $detectedDeviceName,
            'staffUsers' => $staffUsers,
            'auditLogs' => $auditLogs,
            'auditFilterUsers' => $auditFilterUsers,
            'auditActions' => $auditActions,
            'auditModules' => $auditModules,
        ];
    }

    public function downloadBackup(Request $request)
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user && $user->isOwner(), 403, 'Forbidden. Owner privileges required.');

        $tables = [
            'categories',
            'category_icons',
            'products',
            'product_gallery_images',
            'product_variants',
            'software_downloads',
            'business_hours',
            'site_settings',
            'repair_device_types',
            'repair_jobs',
            'testimonials',
            'inquiries',
            'audit_logs',
        ];

        $snapshot = [
            'generated_at' => now()->toIso8601String(),
            'timezone' => config('app.timezone'),
            'database_driver' => DB::getDriverName(),
            'generated_by' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'users' => User::query()->get(['id', 'name', 'email', 'role', 'is_active', 'last_login_at', 'created_at'])->toArray(),
            'tables' => [],
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $snapshot['tables'][$table] = DB::table($table)->get()->toArray();
            }
        }

        $filename = 'bt-industrial-backup-' . now()->format('Y-m-d_His') . '.json';

        AuditLogger::log(
            'database_backup_downloaded',
            'Security',
            "Downloaded full read-only database JSON backup ({$filename}).",
            $user,
            $request
        );

        $json = json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return response($json, 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen((string) $json),
        ]);
    }
}
