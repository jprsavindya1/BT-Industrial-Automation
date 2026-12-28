<div class="space-y-6">

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        <!-- Left Column: Change Password -->
        <div class="xl:col-span-5 bg-[#111827] border border-[#1e293b] rounded-2xl p-5 sm:p-6 shadow-xl min-w-0">
            <div class="border-b border-[#1e293b] pb-4 mb-5">
                <h3 class="text-lg font-serif font-bold text-white">Change Account Password</h3>
                <p class="text-xs text-slate-400 mt-1">Minimum 10 characters with uppercase, lowercase, and numbers.</p>
            </div>

            <form action="{{ route('owner.settings.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Current Password *</label>
                    <div class="relative">
                        <input id="current_password" name="current_password" type="password" required
                               autocomplete="current-password"
                               class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                        @include('partials.password-toggle-btn', ['target' => 'current_password'])
                    </div>
                </div>

                <div>
                    <label for="new_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">New Password *</label>
                    <div class="relative">
                        <input id="new_password" name="password" type="password" required
                               autocomplete="new-password"
                               data-pw-strength-input
                               class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                        @include('partials.password-toggle-btn', ['target' => 'new_password'])
                    </div>
                </div>

                @include('owner.settings.partials.password-strength-meter', [
                    'targetId' => 'new_password',
                ])

                <div>
                    <label for="new_password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Confirm New Password *</label>
                    <div class="relative">
                        <input id="new_password_confirmation" name="password_confirmation" type="password" required
                               autocomplete="new-password"
                               data-pw-confirm-for="new_password"
                               class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                        @include('partials.password-toggle-btn', ['target' => 'new_password_confirmation'])
                    </div>
                    <div data-pw-match-for="new_password" class="hidden items-center gap-1.5 mt-1.5 text-[11px] font-semibold">
                        <span data-pw-match-icon></span>
                        <span data-pw-match-text></span>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm transition-all shadow-lg shadow-amber-500/15 cursor-pointer">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Column: Fingerprint Login + Owner Email -->
        <div class="xl:col-span-7 space-y-6 min-w-0">
            <div class="bg-[#111827] border border-[#1e293b] rounded-2xl overflow-hidden shadow-xl">
                <div class="p-5 sm:p-6 border-b border-[#1e293b] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h3 class="text-lg font-serif font-bold text-white">Fingerprint Login</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/15 border border-amber-500/35 text-amber-400">
                            Platform Biometric
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Sign in quickly using this phone or laptop's built-in fingerprint sensor.</p>
                </div>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                <!-- Non-HTTPS Warning Notice (rendered when WebAuthn context is insecure) -->
                <div id="settings-webauthn-nonhttps" class="hidden bg-amber-950/35 border border-amber-500/35 text-amber-200 px-4 py-3 rounded-xl text-xs leading-relaxed">
                    Fingerprint Login requires an HTTPS origin (e.g., <span class="font-mono text-amber-300">https://btindustrialautomation.com</span>) or <span class="font-mono text-amber-300">localhost</span>. Password sign-in remains fully operational.
                </div>

                <!-- Feedback Banner -->
                <div id="webauthn-register-feedback" class="hidden px-4 py-3 rounded-xl text-xs sm:text-sm"></div>

                <!-- Enable / Register Current Device Form -->
                <div class="bg-[#0a101d] border border-[#1e293b] rounded-xl p-4">
                    <label for="fingerprint-device-name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Device Nickname (This Browser)
                    </label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <input type="text" id="fingerprint-device-name" value="{{ $detectedDeviceName }}" maxlength="100"
                               placeholder="e.g. Samsung S24 / Android Chrome"
                               class="w-full min-w-0 sm:flex-1 bg-[#111827] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                        <button type="button" id="btn-enable-fingerprint"
                                class="w-full sm:w-auto px-4 sm:px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm inline-flex items-center justify-center gap-2 whitespace-nowrap shrink-0 cursor-pointer transition-all disabled:opacity-50 disabled:pointer-events-none">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path>
                            </svg>
                            <span id="btn-enable-fp-text">Enable Fingerprint Login</span>
                        </button>
                    </div>
                </div>

                <!-- Registered Devices List -->
                @if($credentials->isEmpty())
                    <div class="text-center py-8 border border-dashed border-[#1e293b] rounded-xl text-slate-400 text-xs sm:text-sm">
                        No fingerprint devices registered yet. Click "Enable Fingerprint Login" above on your phone or laptop.
                    </div>
                @else
                    <div class="border border-[#1e293b] rounded-xl overflow-hidden">
                        <table class="w-full text-left border-collapse admin-responsive-table">
                            <thead>
                                <tr class="bg-slate-900/60 border-b border-[#1e293b] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                    <th class="py-3 px-4">Device Name</th>
                                    <th class="py-3 px-4">Added</th>
                                    <th class="py-3 px-4">Last Used</th>
                                    <th class="py-3 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e293b] text-sm">
                                @foreach($credentials as $cred)
                                    <tr class="hover:bg-slate-900/30 transition-colors">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/25 flex items-center justify-center text-amber-400 shrink-0">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path>
                                                    </svg>
                                                </div>
                                                <span class="font-semibold text-white">{{ $cred->name }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-xs text-slate-400">
                                            {{ $cred->created_at?->setTimezone('Asia/Colombo')->format('M d, Y') }}
                                        </td>
                                        <td class="py-3.5 px-4 text-xs text-slate-300">
                                            {{ $cred->last_used_at ? $cred->last_used_at->diffForHumans() : 'Never' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right">
                                            <form action="{{ route('owner.settings.webauthn.destroy', $cred->id) }}" method="POST"
                                                  data-confirm="Remove Fingerprint Login from this device?"
                                                  data-confirm-title="Remove Fingerprint Device"
                                                  data-confirm-item="{{ $cred->name }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-950/30 border border-rose-900/50 hover:bg-rose-900 text-rose-300 hover:text-white text-xs font-bold cursor-pointer transition-colors">
                                                    Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        @if($currentUser->isOwner())
            <!-- Owner Login Email Update Card -->
            <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5 sm:p-6 shadow-xl">
                <div class="border-b border-[#1e293b] pb-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h3 class="text-lg font-serif font-bold text-white">Owner Login Email</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/15 border border-amber-500/35 text-amber-400">
                                Owner Only
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Change the email address used to sign in as Owner (does not alter public contact email).</p>
                    </div>
                    <span class="text-xs font-mono text-amber-300 bg-[#0a101d] border border-[#1e293b] px-3 py-1 rounded-lg self-start sm:self-center shrink-0 max-w-full truncate">
                        {{ $currentUser->email }}
                    </span>
                </div>

                <form action="{{ route('owner.settings.email') }}" method="POST" autocomplete="off" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                        <div class="min-w-0">
                            <label for="owner_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">New Email Address *</label>
                            <input id="owner_email" name="email" type="email" value="{{ old('email', $currentUser->email) }}" required
                                   autocomplete="off" data-lpignore="true"
                                   placeholder="owner@btautomation.lk"
                                   class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                        </div>

                        <div class="min-w-0">
                            <label for="owner_email_current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Current Password *</label>
                            <div class="relative">
                                <input id="owner_email_current_password" name="current_password" type="password" required
                                       autocomplete="current-password"
                                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                                @include('partials.password-toggle-btn', ['target' => 'owner_email_current_password'])
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                        <p class="text-[11px] text-slate-500">
                            Changing your email regenerates this session and signs out other active devices.
                        </p>
                        <button type="submit"
                                class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm transition-all shadow-lg shadow-amber-500/15 cursor-pointer shrink-0">
                            Update Login Email
                        </button>
                    </div>
                </form>
            </div>
        @endif

        </div>
    </div>

    <!-- Active Sessions Panel -->
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl overflow-hidden shadow-xl">
        <div class="p-5 sm:p-6 border-b border-[#1e293b] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-serif font-bold text-white">Active Sessions</h3>
                <p class="text-xs text-slate-400 mt-1">Devices currently signed in to your account.</p>
            </div>

            @if($activeSessions->count() > 1)
                <button type="button" id="btn-open-revoke-others"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl bg-rose-950/30 hover:bg-rose-900/60 border border-rose-500/40 text-rose-300 hover:text-white font-bold text-xs transition-all cursor-pointer shrink-0">
                    Log Out All Other Devices
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse admin-responsive-table">
                <thead>
                    <tr class="bg-slate-900/60 border-b border-[#1e293b] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-5">Device / Browser</th>
                        <th class="py-3.5 px-5">IP Address</th>
                        <th class="py-3.5 px-5">Last Active</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e293b] text-sm">
                    @forelse($activeSessions as $sess)
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#0a101d] border border-[#1e293b] flex items-center justify-center text-slate-300 shrink-0">
                                        @if($sess['is_mobile'])
                                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="font-semibold text-white block">{{ $sess['device_label'] }}</span>
                                        <span class="text-[11px] text-slate-500">{{ $sess['os'] }} &bull; {{ $sess['browser'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 font-mono text-xs text-slate-300">{{ $sess['ip_address'] }}</td>
                            <td class="py-3.5 px-5 text-xs text-slate-300">{{ $sess['last_active_human'] }}</td>
                            <td class="py-3.5 px-5">
                                @if($sess['is_current'])
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/15 border border-emerald-500/35 text-emerald-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        Current Device
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-800 border border-slate-700 text-slate-300">
                                        Active
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @if($sess['is_current'])
                                    <span class="text-xs text-slate-500">Current session</span>
                                @else
                                    <form action="{{ route('owner.settings.sessions.revoke', $sess['id']) }}" method="POST"
                                          data-confirm="Sign out this device session immediately?"
                                          data-confirm-title="Revoke Session"
                                          data-confirm-item="{{ $sess['device_label'] }} ({{ $sess['ip_address'] }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-950/30 border border-rose-900/50 hover:bg-rose-900 text-rose-300 hover:text-white text-xs font-bold cursor-pointer transition-colors">
                                            Revoke
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-5 text-center text-slate-500 text-sm">No active database sessions recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Confirm Current Password Modal for Logging Out All Other Devices -->
<div id="revoke-others-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-[#1e293b] pb-3.5 mb-4">
            <h3 class="text-lg font-serif font-bold text-white">Log Out All Other Devices</h3>
            <button type="button" id="btn-close-revoke-others" class="p-1 text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <p class="text-xs text-slate-300 mb-4 leading-relaxed">
            Enter your current password to terminate every other active session across other browsers or mobile devices.
        </p>

        <form action="{{ route('owner.settings.sessions.revoke-others') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="revoke_confirm_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Current Password *</label>
                <div class="relative">
                    <input type="password" id="revoke_confirm_password" name="current_password" required
                           autocomplete="current-password"
                           class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    @include('partials.password-toggle-btn', ['target' => 'revoke_confirm_password'])
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-2">
                <button type="button" id="btn-cancel-revoke-others"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs font-bold cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold cursor-pointer">
                    Log Out Other Devices
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = @json(csrf_token());
    const regOptionsUrl = @json(route('owner.settings.webauthn.register-options'));
    const regVerifyUrl = @json(route('owner.settings.webauthn.register'));

    const enableBtn = document.getElementById('btn-enable-fingerprint');
    const enableBtnText = document.getElementById('btn-enable-fp-text');
    const deviceInput = document.getElementById('fingerprint-device-name');
    const regFeedback = document.getElementById('webauthn-register-feedback');
    const nonHttpsBox = document.getElementById('settings-webauthn-nonhttps');

    // Revoke All Other Sessions Modal
    const revokeModal = document.getElementById('revoke-others-modal');
    const openRevokeBtn = document.getElementById('btn-open-revoke-others');
    const closeRevokeBtn = document.getElementById('btn-close-revoke-others');
    const cancelRevokeBtn = document.getElementById('btn-cancel-revoke-others');

    if (openRevokeBtn && revokeModal) {
        const closeRevoke = () => {
            revokeModal.classList.add('hidden');
            revokeModal.classList.remove('flex');
        };
        openRevokeBtn.addEventListener('click', () => {
            revokeModal.classList.remove('hidden');
            revokeModal.classList.add('flex');
        });
        closeRevokeBtn?.addEventListener('click', closeRevoke);
        cancelRevokeBtn?.addEventListener('click', closeRevoke);
        revokeModal.addEventListener('click', (e) => { if (e.target === revokeModal) closeRevoke(); });
    }

    function showRegFeedback(msg, isSuccess = false) {
        regFeedback.textContent = msg;
        regFeedback.className = isSuccess
            ? 'px-4 py-3 rounded-xl text-xs sm:text-sm bg-emerald-950/40 border border-emerald-500/40 text-emerald-300'
            : 'px-4 py-3 rounded-xl text-xs sm:text-sm bg-rose-950/40 border border-rose-500/40 text-rose-300';
        regFeedback.classList.remove('hidden');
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
    const isWebAuthnSupported = window.isSecureContext && typeof window.PublicKeyCredential !== 'undefined' && host !== '127.0.0.1';

    if (!isWebAuthnSupported && enableBtn) {
        enableBtn.disabled = true;
        nonHttpsBox?.classList.remove('hidden');
        if (host === '127.0.0.1' && nonHttpsBox) {
            nonHttpsBox.innerHTML = 'Browser Fingerprint registration requires <a href="' + window.location.href.replace('127.0.0.1', 'localhost') + '" class="underline font-bold text-amber-300">localhost</a> instead of 127.0.0.1 locally, or HTTPS in production.';
        }
        return;
    }

    enableBtn?.addEventListener('click', async function () {
        regFeedback.classList.add('hidden');
        enableBtn.disabled = true;
        enableBtnText.textContent = 'Scan Fingerprint...';

        try {
            const optRes = await fetch(regOptionsUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({}),
            });
            const optData = await optRes.json();

            if (!optRes.ok) {
                showRegFeedback(optData.message || 'Could not start device registration.');
                return;
            }

            const pk = optData.publicKey;
            pk.challenge = base64UrlToUint8Array(pk.challenge);
            pk.user.id = base64UrlToUint8Array(pk.user.id);
            if (Array.isArray(pk.excludeCredentials)) {
                pk.excludeCredentials = pk.excludeCredentials.map(c => ({
                    ...c,
                    id: base64UrlToUint8Array(c.id),
                }));
            }

            const credential = await navigator.credentials.create({ publicKey: pk });
            if (!credential) {
                showRegFeedback('Fingerprint setup was cancelled.');
                return;
            }

            enableBtnText.textContent = 'Saving Passkey...';
            const saveRes = await fetch(regVerifyUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    device_name: deviceInput?.value?.trim() || '',
                    clientDataJSON: bufferToBase64Url(credential.response.clientDataJSON),
                    attestationObject: bufferToBase64Url(credential.response.attestationObject),
                }),
            });

            const saveData = await saveRes.json();
            if (!saveRes.ok || !saveData.success) {
                showRegFeedback(saveData.message || 'Failed to register fingerprint device.');
                return;
            }

            showRegFeedback(saveData.message || 'Fingerprint enabled!', true);
            setTimeout(() => window.location.reload(), 700);
        } catch (err) {
            const msg = err && err.name === 'InvalidStateError'
                ? 'This device already has a registered Fingerprint Login passkey for this account.'
                : (err && err.name === 'NotAllowedError'
                    ? 'Fingerprint verification timed out or was cancelled.'
                    : (err?.message || 'Fingerprint registration failed.'));
            showRegFeedback(msg);
        } finally {
            enableBtn.disabled = false;
            enableBtnText.textContent = 'Enable Fingerprint Login';
        }
    });
});
</script>
