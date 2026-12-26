<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SessionDeviceService
{
    /**
     * Fetch active database sessions for the given user.
     */
    public function getActiveSessions(User $user, string $currentSessionId): Collection
    {
        $table = config('session.table', 'sessions');
        $cutoff = now()->subMinutes((int) config('session.lifetime', 120))->getTimestamp();

        return DB::table($table)
            ->where('user_id', $user->id)
            ->where('last_activity', '>=', $cutoff)
            ->orderByDesc('last_activity')
            ->get()
            ->map(function ($row) use ($currentSessionId) {
                $parsed = self::parseUserAgent($row->user_agent);
                $lastActive = Carbon::createFromTimestamp((int) $row->last_activity);

                return [
                    'id' => $row->id,
                    'ip_address' => $row->ip_address ?: 'Unknown IP',
                    'device_label' => $parsed['label'],
                    'os' => $parsed['os'],
                    'browser' => $parsed['browser'],
                    'is_mobile' => $parsed['is_mobile'],
                    'last_active' => $lastActive,
                    'last_active_human' => $lastActive->diffForHumans(),
                    'is_current' => hash_equals($currentSessionId, $row->id),
                ];
            });
    }

    /**
     * Revoke a single session owned by the given user.
     */
    public function revokeSession(User $user, string $sessionId): bool
    {
        $table = config('session.table', 'sessions');

        return DB::table($table)
            ->where('id', $sessionId)
            ->where('user_id', $user->id)
            ->delete() > 0;
    }

    /**
     * Revoke every active session for the user except the current session ID.
     */
    public function revokeOtherSessions(User $user, string $currentSessionId): int
    {
        $table = config('session.table', 'sessions');

        return DB::table($table)
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->delete();
    }

    /**
     * Invalidate all active sessions for a user (used when disabling or resetting a staff account).
     */
    public function invalidateAllUserSessions(User $user): int
    {
        $table = config('session.table', 'sessions');

        return DB::table($table)
            ->where('user_id', $user->id)
            ->delete();
    }

    /**
     * Parse browser and operating system details cleanly from a User-Agent string.
     */
    public static function parseUserAgent(?string $userAgent): array
    {
        $ua = trim((string) $userAgent);
        if ($ua === '') {
            return [
                'os' => 'Unknown OS',
                'browser' => 'Unknown Browser',
                'label' => 'Unknown Device / Browser',
                'is_mobile' => false,
            ];
        }

        $isMobile = (bool) preg_match('/Android|iPhone|iPad|iPod|Mobile/i', $ua);

        $os = 'Unknown OS';
        if (preg_match('/SM-[A-Z0-9]+/i', $ua, $m)) {
            $os = 'Samsung (' . strtoupper($m[0]) . ') / Android';
        } elseif (stripos($ua, 'Android') !== false) {
            $os = 'Android';
        } elseif (stripos($ua, 'iPhone') !== false) {
            $os = 'iPhone (iOS)';
        } elseif (stripos($ua, 'iPad') !== false) {
            $os = 'iPad (iPadOS)';
        } elseif (stripos($ua, 'Windows NT 10.0') !== false || stripos($ua, 'Windows NT 11.0') !== false) {
            $os = 'Windows 10/11';
        } elseif (stripos($ua, 'Windows') !== false) {
            $os = 'Windows';
        } elseif (stripos($ua, 'Macintosh') !== false || stripos($ua, 'Mac OS X') !== false) {
            $os = 'macOS';
        } elseif (stripos($ua, 'Linux') !== false) {
            $os = 'Linux';
        }

        $browser = 'Browser';
        if (stripos($ua, 'Edg/') !== false || stripos($ua, 'EdgA/') !== false) {
            $browser = 'Microsoft Edge';
        } elseif (stripos($ua, 'SamsungBrowser') !== false) {
            $browser = 'Samsung Internet';
        } elseif (stripos($ua, 'OPR/') !== false || stripos($ua, 'Opera') !== false) {
            $browser = 'Opera';
        } elseif (stripos($ua, 'Firefox/') !== false || stripos($ua, 'FxiOS') !== false) {
            $browser = 'Firefox';
        } elseif (stripos($ua, 'Chrome/') !== false || stripos($ua, 'CriOS') !== false) {
            $browser = 'Chrome';
        } elseif (stripos($ua, 'Safari/') !== false) {
            $browser = 'Safari';
        }

        return [
            'os' => $os,
            'browser' => $browser,
            'label' => "{$os} / {$browser}",
            'is_mobile' => $isMobile,
        ];
    }
}
