<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuditLogger
{
    /**
     * Record an immutable audit log entry for authentication, security, staff, or inventory actions.
     */
    public static function log(
        string $action,
        string $module,
        string $description,
        ?User $actor = null,
        ?Request $request = null,
        array $fallbackActor = []
    ): void {
        $req = $request ?? request();
        $user = $actor ?? Auth::user();

        if ($user instanceof User) {
            $userId = $user->id;
            $userName = $user->name;
            $userRole = $user->role ?: User::ROLE_STAFF;
        } else {
            $userId = $fallbackActor['user_id'] ?? null;
            $userName = Str::limit((string) ($fallbackActor['user_name'] ?? 'Guest'), 150, '');
            $userRole = Str::limit((string) ($fallbackActor['user_role'] ?? 'guest'), 30, '');
        }

        AuditLog::create([
            'user_id' => $userId,
            'user_name' => $userName,
            'user_role' => $userRole,
            'action' => Str::limit($action, 60, ''),
            'module' => Str::limit($module, 50, ''),
            'description' => $description,
            'ip_address' => $req?->ip(),
            'user_agent' => $req?->userAgent() ? Str::limit((string) $req->userAgent(), 500, '') : null,
            'created_at' => now(),
        ]);
    }
}
