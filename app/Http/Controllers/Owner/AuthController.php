<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public const MAX_ATTEMPTS = 5;
    public const DECAY_SECONDS = 900; // 15 minutes

    public function showLogin(Request $request)
    {
        $lockoutSeconds = 0;
        $oldEmail = strtolower(trim((string) old('email', '')));
        if ($oldEmail !== '') {
            $key = self::throttleKey($oldEmail, $request->ip());
            if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
                $lockoutSeconds = RateLimiter::availableIn($key);
            }
        }

        return view('owner.login', [
            'lockoutSeconds' => session('lockout_seconds', $lockoutSeconds),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $normalizedEmail = strtolower(trim($credentials['email']));
        $key = self::throttleKey($normalizedEmail, $request->ip());

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);
            $message = self::formatLockoutMessage($seconds);

            return back()
                ->withErrors(['email' => $message])
                ->with('lockout_seconds', $seconds)
                ->onlyInput('email');
        }

        $user = User::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if ($user && !$user->is_active) {
            $this->recordFailedLogin(
                $request,
                $key,
                $normalizedEmail,
                $user,
                'Login rejected for disabled account'
            );

            return back()
                ->withErrors(['email' => 'This account has been disabled. Please contact the Owner administrator.'])
                ->onlyInput('email');
        }

        $attemptEmail = $user ? $user->email : $credentials['email'];
        if (Auth::attempt(['email' => $attemptEmail, 'password' => $credentials['password']], $request->boolean('remember'))) {
            RateLimiter::clear($key);
            RateLimiter::clear(self::fingerprintIpThrottleKey($request->ip()));

            $request->session()->regenerate();

            /** @var User $authUser */
            $authUser = Auth::user();
            $authUser->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            AuditLogger::log(
                'login_password',
                'Auth',
                "Signed in with password ({$authUser->email})",
                $authUser,
                $request
            );

            return redirect()->intended(route('owner.dashboard'));
        }

        $lockedSeconds = $this->recordFailedLogin(
            $request,
            $key,
            $normalizedEmail,
            $user,
            'Invalid password login attempt'
        );

        if ($lockedSeconds > 0) {
            return back()
                ->withErrors(['email' => self::formatLockoutMessage($lockedSeconds)])
                ->with('lockout_seconds', $lockedSeconds)
                ->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();
        if ($user) {
            AuditLogger::log(
                'logout',
                'Auth',
                "Signed out ({$user->email})",
                $user,
                $request
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public static function throttleKey(string $email, ?string $ip): string
    {
        return 'admin-login:' . sha1(strtolower(trim($email)) . '|' . ($ip ?? '0.0.0.0'));
    }

    public static function fingerprintIpThrottleKey(?string $ip): string
    {
        return 'admin-login-fp:' . sha1($ip ?? '0.0.0.0');
    }

    public static function formatLockoutMessage(int $seconds): string
    {
        $minutes = intdiv($seconds, 60);
        $remSeconds = $seconds % 60;

        return $minutes > 0
            ? "Too many failed login attempts. Account sign-in is locked for {$minutes}m {$remSeconds}s."
            : "Too many failed login attempts. Account sign-in is locked for {$remSeconds}s.";
    }

    /**
     * Hit rate limiter, write audit trail on failed login, and log lockout when hitting the 5th attempt.
     */
    protected function recordFailedLogin(Request $request, string $key, string $email, ?User $user, string $reason): int
    {
        RateLimiter::hit($key, self::DECAY_SECONDS);

        $fallback = $user ? [] : [
            'user_id' => null,
            'user_name' => $email,
            'user_role' => 'guest',
        ];

        AuditLogger::log(
            'login_failed',
            'Auth',
            "{$reason} ({$email})",
            $user,
            $request,
            $fallback
        );

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);
            AuditLogger::log(
                'login_locked_out',
                'Auth',
                "Login locked out for 15 minutes after 5 failed attempts ({$email})",
                $user,
                $request,
                $fallback
            );

            return $seconds;
        }

        return 0;
    }
}
