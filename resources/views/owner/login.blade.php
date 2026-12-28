<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Admin Login | BT Industrial Automation</title>

    @php
        $adminOgImage = asset('images/admin-og-preview.jpg');
    @endphp
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="BT Industrial Automation">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Admin Login | BT Industrial Automation">
    <meta property="og:description" content="BT Industrial Automation Sri Lanka — Owner & Staff Admin Portal">
    <meta property="og:image" content="{{ $adminOgImage }}">
    @if(str_starts_with($adminOgImage, 'https://'))
    <meta property="og:image:secure_url" content="{{ $adminOgImage }}">
    @endif
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="1024">
    <meta property="og:image:alt" content="BT Industrial Automation Admin Portal">
    <meta property="twitter:card" content="summary">
    <meta property="twitter:image" content="{{ $adminOgImage }}">

    <link rel="icon" type="image/png" href="{{ asset('logo-monogram.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo-monogram.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen antialiased">
<main class="min-h-screen flex flex-col items-center justify-center bg-slate-950 py-10 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Grid backdrop -->
    <div class="absolute inset-0 bg-dot-grid-lg"></div>
    <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-brand-gold/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-72 h-72 bg-brand-blue-light/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-md w-full space-y-6 bg-[#111827]/90 border border-[#1e293b] p-6 sm:p-8 rounded-2xl backdrop-blur-md relative z-10 shadow-2xl">
        <div>
            <div class="mx-auto w-16 h-16 bg-slate-900 border-2 border-brand-gold flex items-center justify-center rounded-xl shadow-lg relative overflow-hidden">
                <span class="font-serif font-bold text-3xl text-white">B<span class="text-brand-gold">T</span></span>
            </div>
            <h2 class="mt-5 text-center text-3xl font-serif font-bold text-white tracking-wide">
                Admin Portal
            </h2>
            <p class="mt-1.5 text-center text-xs text-slate-400 font-sans tracking-widest uppercase">
                Sign in with Password or Fingerprint
            </p>
        </div>

        @if($errors->any())
            <div class="bg-rose-950/40 border border-rose-500/40 text-rose-200 px-4 py-3 rounded-xl text-xs sm:text-sm">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Live Lockout Countdown Box -->
        <div id="login-lockout-banner"
             class="{{ ($lockoutSeconds ?? 0) > 0 ? '' : 'hidden' }} bg-amber-950/40 border border-amber-500/40 text-amber-200 px-4 py-3 rounded-xl text-xs flex items-center gap-2.5">
            <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            <span id="login-lockout-text"></span>
        </div>

        <!-- Fingerprint Auth Error / Status Alert -->
        <div id="fingerprint-login-feedback" class="hidden px-4 py-3 rounded-xl text-xs sm:text-sm"></div>

        <!-- Primary Email + Password Form -->
        <form id="admin-password-login-form" class="space-y-4" action="{{ route('login') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="email-address" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Email Address</label>
                    <input id="email-address" name="email" type="email" autocomplete="email webauthn" required
                           value="{{ old('email') }}"
                           class="appearance-none rounded-xl relative block w-full px-4 py-3 bg-[#0a101d] border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 sm:text-sm transition-all duration-300"
                           placeholder="name@btautomation.lk">
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="appearance-none rounded-xl relative block w-full pl-4 pr-11 py-3 bg-[#0a101d] border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 sm:text-sm transition-all duration-300"
                               placeholder="••••••••">
                        @include('partials.password-toggle-btn', ['target' => 'password'])
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label for="remember-me" class="inline-flex items-center cursor-pointer">
                    <input id="remember-me" name="remember" type="checkbox"
                           class="h-4 w-4 text-amber-500 focus:ring-amber-500 border-[#1e293b] bg-[#0a101d] rounded">
                    <span class="ml-2 block text-xs sm:text-sm text-slate-400">Remember me</span>
                </label>
            </div>

            <button type="submit" id="btn-password-login"
                    class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-slate-950 bg-amber-500 hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-all duration-300 shadow-lg shadow-amber-500/15 cursor-pointer">
                Sign In
            </button>
        </form>

        <!-- Divider -->
        <div class="relative flex items-center py-1">
            <div class="flex-grow border-t border-[#1e293b]"></div>
            <span class="shrink mx-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500">OR BIOMETRIC PASSKEY</span>
            <div class="flex-grow border-t border-[#1e293b]"></div>
        </div>

        <!-- Fingerprint Login Action -->
        <div class="space-y-2.5">
            <button type="button" id="btn-fingerprint-login"
                    class="w-full flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-[#0a101d] hover:bg-slate-900 border border-amber-500/50 hover:border-amber-400 text-amber-400 hover:text-amber-300 font-bold text-sm transition-all duration-300 cursor-pointer disabled:opacity-50 disabled:pointer-events-none">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path>
                </svg>
                <span id="fingerprint-login-btn-text">Sign in with Fingerprint</span>
            </button>

            <div id="fingerprint-nonhttps-notice" class="hidden rounded-xl bg-amber-950/30 border border-amber-500/30 px-3.5 py-2.5 text-[11px] text-amber-300 leading-relaxed">
                Fingerprint Login requires HTTPS (e.g., <span class="font-mono text-amber-200">https://btindustrialautomation.com</span>) or <span class="font-mono text-amber-200">localhost</span>. Email and Password sign-in remains active.
            </div>

            <p class="text-center text-[11px] text-slate-500">
                Leave email blank for registered passkey picker, or enter your email first.
            </p>
        </div>
    </div>

    <div class="mt-6 text-center relative z-10">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-amber-400 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Back to Public Website</span>
        </a>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = @json(csrf_token());
    const optionsUrl = @json(route('login.webauthn.options'));
    const verifyUrl = @json(route('login.webauthn.verify'));

    const fpBtn = document.getElementById('btn-fingerprint-login');
    const fpBtnText = document.getElementById('fingerprint-login-btn-text');
    const fpFeedback = document.getElementById('fingerprint-login-feedback');
    const nonHttpsNotice = document.getElementById('fingerprint-nonhttps-notice');
    const emailInput = document.getElementById('email-address');
    const rememberInput = document.getElementById('remember-me');
    const lockoutBanner = document.getElementById('login-lockout-banner');
    const lockoutText = document.getElementById('login-lockout-text');

    let lockoutRemaining = Number(@json((int) ($lockoutSeconds ?? 0)));
    let lockoutTimer = null;

    function startLockoutCountdown(seconds) {
        lockoutRemaining = Math.max(0, Math.floor(seconds));
        if (lockoutTimer) clearInterval(lockoutTimer);
        if (lockoutRemaining <= 0) {
            lockoutBanner.classList.add('hidden');
            return;
        }
        lockoutBanner.classList.remove('hidden');

        const render = () => {
            if (lockoutRemaining <= 0) {
                clearInterval(lockoutTimer);
                lockoutBanner.classList.add('hidden');
                return;
            }
            const m = Math.floor(lockoutRemaining / 60);
            const s = lockoutRemaining % 60;
            lockoutText.textContent = `Too many failed attempts. Sign-in locked for ${m}m ${String(s).padStart(2, '0')}s.`;
            lockoutRemaining--;
        };

        render();
        lockoutTimer = setInterval(render, 1000);
    }

    if (lockoutRemaining > 0) {
        startLockoutCountdown(lockoutRemaining);
    }

    function showFpFeedback(msg, type = 'error') {
        fpFeedback.textContent = msg;
        fpFeedback.className = type === 'success'
            ? 'px-4 py-3 rounded-xl text-xs sm:text-sm bg-emerald-950/40 border border-emerald-500/40 text-emerald-300'
            : (type === 'info'
                ? 'px-4 py-3 rounded-xl text-xs sm:text-sm bg-slate-900 border border-[#1e293b] text-slate-300'
                : 'px-4 py-3 rounded-xl text-xs sm:text-sm bg-rose-950/40 border border-rose-500/40 text-rose-300');
        fpFeedback.classList.remove('hidden');
    }

    function base64UrlToUint8Array(base64Url) {
        const padding = '='.repeat((4 - (base64Url.length % 4)) % 4);
        const base64 = (base64Url + padding).replace(/-/g, '+').replace(/_/g, '/');
        const raw = atob(base64);
        const arr = new Uint8Array(raw.length);
        for (let i = 0; i < raw.length; i++) arr[i] = raw.charCodeAt(i);
        return arr;
    }

    function bufferToBase64Url(buffer) {
        const bytes = new Uint8Array(buffer);
        let str = '';
        for (let i = 0; i < bytes.byteLength; i++) str += String.fromCharCode(bytes[i]);
        return btoa(str).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }

    const host = window.location.hostname;
    const isWebAuthnHostAllowed = window.isSecureContext && typeof window.PublicKeyCredential !== 'undefined' && host !== '127.0.0.1';

    if (!isWebAuthnHostAllowed) {
        fpBtn.disabled = true;
        nonHttpsNotice.classList.remove('hidden');
        if (host === '127.0.0.1') {
            nonHttpsNotice.innerHTML = 'Browser Fingerprint Login cannot run on <span class="font-mono text-amber-200">127.0.0.1</span> over HTTP. Open <a href="' + window.location.href.replace('127.0.0.1', 'localhost') + '" class="underline font-semibold text-amber-200">localhost</a> locally or use HTTPS in production.';
        }
        return;
    }

    fpBtn.addEventListener('click', async function () {
        fpFeedback.classList.add('hidden');
        fpBtn.disabled = true;
        fpBtnText.textContent = 'Waiting for Fingerprint...';

        try {
            const emailVal = emailInput.value.trim();
            const optRes = await fetch(optionsUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ email: emailVal || null }),
            });
            const optData = await optRes.json();

            if (!optRes.ok) {
                if (optData.lockout_seconds) startLockoutCountdown(optData.lockout_seconds);
                showFpFeedback(optData.message || 'Unable to start Fingerprint authentication.', 'error');
                return;
            }

            const pk = optData.publicKey;
            pk.challenge = base64UrlToUint8Array(pk.challenge);
            if (Array.isArray(pk.allowCredentials)) {
                pk.allowCredentials = pk.allowCredentials.map(c => ({
                    ...c,
                    id: base64UrlToUint8Array(c.id),
                }));
            }

            const assertion = await navigator.credentials.get({ publicKey: pk });
            if (!assertion) {
                showFpFeedback('Fingerprint authentication was cancelled.', 'error');
                return;
            }

            fpBtnText.textContent = 'Verifying Signature...';
            const verifyRes = await fetch(verifyUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    id: bufferToBase64Url(assertion.rawId),
                    clientDataJSON: bufferToBase64Url(assertion.response.clientDataJSON),
                    authenticatorData: bufferToBase64Url(assertion.response.authenticatorData),
                    signature: bufferToBase64Url(assertion.response.signature),
                    userHandle: assertion.response.userHandle ? bufferToBase64Url(assertion.response.userHandle) : null,
                    remember: Boolean(rememberInput?.checked),
                }),
            });

            const verifyData = await verifyRes.json();
            if (!verifyRes.ok || !verifyData.success) {
                if (verifyData.lockout_seconds) startLockoutCountdown(verifyData.lockout_seconds);
                showFpFeedback(verifyData.message || 'Fingerprint verification failed.', 'error');
                return;
            }

            showFpFeedback('Fingerprint verified! Redirecting...', 'success');
            window.location.href = verifyData.redirect || @json(route('owner.dashboard'));
        } catch (err) {
            const msg = err && err.name === 'NotAllowedError'
                ? 'Fingerprint prompt timed out or was cancelled.'
                : (err?.message || 'Fingerprint authentication failed.');
            showFpFeedback(msg, 'error');
        } finally {
            fpBtn.disabled = false;
            fpBtnText.textContent = 'Sign in with Fingerprint';
        }
    });
});
</script>
</body>
</html>
