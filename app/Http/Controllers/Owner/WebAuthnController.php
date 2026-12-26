<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WebauthnCredential;
use App\Services\AuditLogger;
use App\Services\WebAuthnService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use lbuchs\WebAuthn\WebAuthnException;

class WebAuthnController extends Controller
{
    private const REG_SESSION_KEY = 'webauthn_register_challenge';
    private const AUTH_SESSION_KEY = 'webauthn_auth_challenge';

    public function __construct(private readonly WebAuthnService $webAuthnService)
    {
    }

    /**
     * Generate cryptographic WebAuthn registration options (authenticated user in Security Settings).
     */
    public function registerOptions(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $server = $this->webAuthnService->makeServer($request);

            $excludeIds = $user->webauthnCredentials()
                ->pluck('credential_id')
                ->map(fn (string $b64Url) => $this->webAuthnService->base64UrlDecode($b64Url))
                ->all();

            $args = $server->getCreateArgs(
                (string) $user->id,
                $user->email,
                $user->name,
                60,
                'required', // Discoverable platform passkey so one-tap login works
                'required', // Strictly enforce user verification (biometric / PIN)
                false,      // authenticatorAttachment = "platform"
                $excludeIds
            );

            $request->session()->put(self::REG_SESSION_KEY, [
                'challenge' => base64_encode($server->getChallenge()->getBinaryString()),
                'user_id' => $user->id,
                'expires_at' => now()->addMinutes(5)->timestamp,
            ]);

            return response()->json($args);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Could not initialize Fingerprint registration: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Verify signed WebAuthn attestation response and store the user's platform credential.
     */
    public function registerVerify(Request $request)
    {
        $validated = $request->validate([
            'clientDataJSON' => ['required', 'string'],
            'attestationObject' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $pending = $request->session()->pull(self::REG_SESSION_KEY);

        if (!$pending || (int) ($pending['user_id'] ?? 0) !== (int) $user->id || now()->timestamp > (int) ($pending['expires_at'] ?? 0)) {
            return response()->json([
                'message' => 'Fingerprint registration session expired. Please try again.',
            ], 422);
        }

        try {
            $server = $this->webAuthnService->makeServer($request);
            $challengeBin = base64_decode((string) $pending['challenge'], true);
            $clientDataBin = $this->webAuthnService->base64UrlDecode($validated['clientDataJSON']);
            $attestationBin = $this->webAuthnService->base64UrlDecode($validated['attestationObject']);

            $data = $server->processCreate(
                $clientDataBin,
                $attestationBin,
                $challengeBin,
                true,  // requireUserVerification
                true,  // requireUserPresent
                false, // failIfRootMismatch (no root CA bundle required for platform passkeys)
                false  // requireCtsProfileMatch
            );

            $credentialIdB64Url = $this->webAuthnService->base64UrlEncode((string) $data->credentialId);
            $credentialHash = WebauthnCredential::hashCredentialId($credentialIdB64Url);

            if (WebauthnCredential::where('credential_id_hash', $credentialHash)->exists()) {
                return response()->json([
                    'message' => 'This fingerprint device is already registered.',
                ], 422);
            }

            $deviceName = filled($validated['device_name'] ?? null)
                ? trim((string) $validated['device_name'])
                : $this->webAuthnService->detectDeviceName($request->userAgent());

            $aaguid = is_string($data->AAGUID ?? null) && $data->AAGUID !== ''
                ? bin2hex($data->AAGUID)
                : null;

            $credential = $user->webauthnCredentials()->create([
                'name' => Str::limit($deviceName, 120, ''),
                'credential_id' => $credentialIdB64Url,
                'credential_id_hash' => $credentialHash,
                'public_key' => $data->credentialPublicKey,
                'sign_count' => max(0, (int) ($data->signatureCounter ?? 0)),
                'aaguid' => $aaguid,
                'attestation_format' => $data->attestationFormat ?? null,
                'user_agent' => $request->userAgent() ? Str::limit((string) $request->userAgent(), 500, '') : null,
                'last_used_at' => now(),
            ]);

            AuditLogger::log(
                'fingerprint_added',
                'Security',
                "Added Fingerprint Login device: {$credential->name}",
                $user,
                $request
            );

            return response()->json([
                'success' => true,
                'message' => "Fingerprint device \"{$credential->name}\" enabled successfully.",
                'credential' => [
                    'id' => $credential->id,
                    'name' => $credential->name,
                    'created_at' => $credential->created_at?->format('M d, Y'),
                ],
            ]);
        } catch (WebAuthnException $e) {
            return response()->json([
                'message' => 'Fingerprint verification failed: ' . $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save fingerprint credential.',
            ], 500);
        }
    }

    /**
     * Remove a registered fingerprint credential owned by the logged-in user.
     */
    public function destroy(Request $request, string $id)
    {
        /** @var User $user */
        $user = $request->user();
        $credential = $user->webauthnCredentials()->findOrFail($id);
        $deviceName = $credential->name;
        $credential->delete();

        AuditLogger::log(
            'fingerprint_removed',
            'Security',
            "Removed Fingerprint Login device: {$deviceName}",
            $user,
            $request
        );

        return back()->with('success', "Fingerprint device \"{$deviceName}\" removed successfully.");
    }

    /**
     * Generate cryptographic assertion challenge for Fingerprint Login (guest route).
     */
    public function authOptions(Request $request)
    {
        $validated = $request->validate([
            'email' => ['nullable', 'email'],
        ]);

        $email = isset($validated['email']) ? strtolower(trim($validated['email'])) : '';
        $ipKey = AuthController::fingerprintIpThrottleKey($request->ip());

        if (RateLimiter::tooManyAttempts($ipKey, AuthController::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($ipKey);
            return response()->json([
                'message' => AuthController::formatLockoutMessage($seconds),
                'lockout_seconds' => $seconds,
            ], 429);
        }

        if ($email !== '') {
            $emailKey = AuthController::throttleKey($email, $request->ip());
            if (RateLimiter::tooManyAttempts($emailKey, AuthController::MAX_ATTEMPTS)) {
                $seconds = RateLimiter::availableIn($emailKey);
                return response()->json([
                    'message' => AuthController::formatLockoutMessage($seconds),
                    'lockout_seconds' => $seconds,
                ], 429);
            }
        }

        $credentialIds = [];
        if ($email !== '') {
            $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
            if ($user && !$user->is_active) {
                $emailKey = AuthController::throttleKey($email, $request->ip());
                RateLimiter::hit($emailKey, AuthController::DECAY_SECONDS);
                AuditLogger::log('login_failed', 'Auth', "Fingerprint sign-in rejected for disabled account ({$email})", $user, $request);

                return response()->json([
                    'message' => 'This account has been disabled. Please contact the Owner administrator.',
                ], 403);
            }

            if (!$user || $user->webauthnCredentials()->count() === 0) {
                return response()->json([
                    'message' => 'No registered fingerprint device found for this email. Use password login or leave email empty for passkey selection.',
                ], 422);
            }

            $credentialIds = $user->webauthnCredentials()
                ->pluck('credential_id')
                ->map(fn (string $b64Url) => $this->webAuthnService->base64UrlDecode($b64Url))
                ->all();
        }

        try {
            $server = $this->webAuthnService->makeServer($request);
            $args = $server->getGetArgs(
                $credentialIds,
                60,
                false, // allowUsb
                false, // allowNfc
                false, // allowBle
                false, // allowHybrid
                true,  // allowInternal (platform biometric sensor)
                'required'
            );

            $request->session()->put(self::AUTH_SESSION_KEY, [
                'challenge' => base64_encode($server->getChallenge()->getBinaryString()),
                'email' => $email,
                'expires_at' => now()->addMinutes(5)->timestamp,
            ]);

            return response()->json($args);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Could not initialize Fingerprint sign-in: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Verify cryptographic WebAuthn assertion, enforce sign counter and RBAC active checks, and sign user in.
     */
    public function authVerify(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'string'],
            'clientDataJSON' => ['required', 'string'],
            'authenticatorData' => ['required', 'string'],
            'signature' => ['required', 'string'],
            'userHandle' => ['nullable', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $pending = $request->session()->pull(self::AUTH_SESSION_KEY);
        $ipKey = AuthController::fingerprintIpThrottleKey($request->ip());
        $pendingEmail = (string) ($pending['email'] ?? '');

        if (RateLimiter::tooManyAttempts($ipKey, AuthController::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($ipKey);
            return response()->json([
                'message' => AuthController::formatLockoutMessage($seconds),
                'lockout_seconds' => $seconds,
            ], 429);
        }

        if ($pendingEmail !== '') {
            $emailKey = AuthController::throttleKey($pendingEmail, $request->ip());
            if (RateLimiter::tooManyAttempts($emailKey, AuthController::MAX_ATTEMPTS)) {
                $seconds = RateLimiter::availableIn($emailKey);
                return response()->json([
                    'message' => AuthController::formatLockoutMessage($seconds),
                    'lockout_seconds' => $seconds,
                ], 429);
            }
        }

        if (!$pending || now()->timestamp > (int) ($pending['expires_at'] ?? 0)) {
            return response()->json([
                'message' => 'Fingerprint login challenge expired. Please try again.',
            ], 422);
        }

        $credential = null;
        $user = null;

        try {
            $credIdBin = $this->webAuthnService->base64UrlDecode($validated['id']);
            $credIdCanonical = $this->webAuthnService->base64UrlEncode($credIdBin);
            $credHash = WebauthnCredential::hashCredentialId($credIdCanonical);

            $credential = WebauthnCredential::with('user')
                ->where('credential_id_hash', $credHash)
                ->first();

            if (!$credential || !$credential->user) {
                return $this->failFingerprintLogin(
                    $request,
                    $ipKey,
                    $pendingEmail,
                    null,
                    'Unknown fingerprint credential presented'
                );
            }

            $user = $credential->user;
            $userEmailKey = AuthController::throttleKey($user->email, $request->ip());

            if (RateLimiter::tooManyAttempts($userEmailKey, AuthController::MAX_ATTEMPTS)) {
                $seconds = RateLimiter::availableIn($userEmailKey);
                return response()->json([
                    'message' => AuthController::formatLockoutMessage($seconds),
                    'lockout_seconds' => $seconds,
                ], 429);
            }

            if ($pendingEmail !== '' && strtolower($user->email) !== strtolower($pendingEmail)) {
                return $this->failFingerprintLogin(
                    $request,
                    $userEmailKey,
                    $user->email,
                    $user,
                    'Fingerprint credential does not match entered email'
                );
            }

            if (!empty($validated['userHandle'])) {
                $decodedUserHandle = $this->webAuthnService->base64UrlDecode($validated['userHandle']);
                if ($decodedUserHandle !== '' && $decodedUserHandle !== (string) $user->id) {
                    return $this->failFingerprintLogin(
                        $request,
                        $userEmailKey,
                        $user->email,
                        $user,
                        'WebAuthn userHandle mismatch'
                    );
                }
            }

            if (!$user->is_active) {
                return $this->failFingerprintLogin(
                    $request,
                    $userEmailKey,
                    $user->email,
                    $user,
                    'Fingerprint login blocked for disabled account',
                    403,
                    'This account has been disabled. Please contact the Owner administrator.'
                );
            }

            $server = $this->webAuthnService->makeServer($request);
            $challengeBin = base64_decode((string) $pending['challenge'], true);
            $clientDataBin = $this->webAuthnService->base64UrlDecode($validated['clientDataJSON']);
            $authDataBin = $this->webAuthnService->base64UrlDecode($validated['authenticatorData']);
            $sigBin = $this->webAuthnService->base64UrlDecode($validated['signature']);

            $server->processGet(
                $clientDataBin,
                $authDataBin,
                $sigBin,
                $credential->public_key,
                $challengeBin,
                (int) $credential->sign_count,
                true, // requireUserVerification
                true  // requireUserPresent
            );

            // Success: update sign counter & usage metadata
            $newSignCount = $server->getSignatureCounter();
            $credential->update([
                'sign_count' => $newSignCount !== null ? $newSignCount : $credential->sign_count,
                'last_used_at' => now(),
            ]);

            RateLimiter::clear($ipKey);
            RateLimiter::clear($userEmailKey);

            Auth::login($user, (bool) ($validated['remember'] ?? false));
            $request->session()->regenerate();

            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            AuditLogger::log(
                'login_fingerprint',
                'Auth',
                "Signed in with Fingerprint ({$credential->name})",
                $user,
                $request
            );

            return response()->json([
                'success' => true,
                'redirect' => redirect()->intended(route('owner.dashboard'))->getTargetUrl(),
            ]);
        } catch (WebAuthnException $e) {
            $failKey = $user ? AuthController::throttleKey($user->email, $request->ip()) : $ipKey;
            return $this->failFingerprintLogin(
                $request,
                $failKey,
                $user?->email ?? $pendingEmail,
                $user,
                'Fingerprint cryptographic check failed: ' . $e->getMessage()
            );
        } catch (\Throwable $e) {
            $failKey = $user ? AuthController::throttleKey($user->email, $request->ip()) : $ipKey;
            return $this->failFingerprintLogin(
                $request,
                $failKey,
                $user?->email ?? $pendingEmail,
                $user,
                'Fingerprint authentication error'
            );
        }
    }

    private function failFingerprintLogin(
        Request $request,
        string $primaryKey,
        string $emailLabel,
        ?User $user,
        string $reason,
        int $status = 401,
        string $clientMessage = 'Fingerprint verification failed. Please try again or use your password.'
    ) {
        $ipKey = AuthController::fingerprintIpThrottleKey($request->ip());
        RateLimiter::hit($primaryKey, AuthController::DECAY_SECONDS);
        if ($ipKey !== $primaryKey) {
            RateLimiter::hit($ipKey, AuthController::DECAY_SECONDS);
        }

        $displayIdentity = $emailLabel !== '' ? $emailLabel : 'Unknown / Passkey';
        $fallback = $user ? [] : [
            'user_id' => null,
            'user_name' => $displayIdentity,
            'user_role' => 'guest',
        ];

        AuditLogger::log(
            'login_failed',
            'Auth',
            "{$reason} ({$displayIdentity})",
            $user,
            $request,
            $fallback
        );

        $lockedKey = RateLimiter::tooManyAttempts($primaryKey, AuthController::MAX_ATTEMPTS)
            ? $primaryKey
            : (RateLimiter::tooManyAttempts($ipKey, AuthController::MAX_ATTEMPTS) ? $ipKey : null);

        if ($lockedKey) {
            $seconds = RateLimiter::availableIn($lockedKey);
            AuditLogger::log(
                'login_locked_out',
                'Auth',
                "Fingerprint login locked out for 15 minutes after 5 failed attempts ({$displayIdentity})",
                $user,
                $request,
                $fallback
            );

            return response()->json([
                'message' => AuthController::formatLockoutMessage($seconds),
                'lockout_seconds' => $seconds,
            ], 429);
        }

        return response()->json([
            'message' => $clientMessage,
        ], $status);
    }
}
