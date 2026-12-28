<div class="space-y-6">

    <!-- Staff Header + Add Staff CTA -->
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xl">
        <div>
            <h3 class="text-lg font-serif font-bold text-white">Staff and Owner Accounts</h3>
            <p class="text-xs text-slate-400 mt-1">Control team portal access. Disabled accounts are signed out immediately while retaining full audit history.</p>
        </div>
        <button type="button" id="btn-open-add-staff"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm inline-flex items-center justify-center gap-2 transition-all shadow-lg shadow-amber-500/15 cursor-pointer shrink-0">
            <span>+</span>
            <span>Add Staff Account</span>
        </button>
    </div>

    <!-- Staff Table -->
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse admin-responsive-table">
                <thead>
                    <tr class="bg-slate-900/60 border-b border-[#1e293b] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-3 xl:px-5">Account</th>
                        <th class="py-3.5 px-2.5 xl:px-5 whitespace-nowrap">Role</th>
                        <th class="py-3.5 px-2.5 xl:px-5 whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-2.5 xl:px-5 whitespace-nowrap">Last Login</th>
                        <th class="py-3.5 px-3 xl:px-5 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e293b] text-sm">
                    @foreach($staffUsers as $staff)
                        @php
                            $isSelf = (int) $staff->id === (int) $currentUser->id;
                        @endphp
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="py-4 px-3 xl:px-5">
                                <div class="flex items-center gap-2.5 xl:gap-3">
                                    <div class="w-9 h-9 rounded-full bg-amber-500/15 border border-amber-500/30 hidden xl:flex items-center justify-center text-amber-400 font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($staff->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0 max-w-[160px] sm:max-w-[185px] xl:max-w-[240px]">
                                        <div class="font-semibold text-white flex items-center gap-2 flex-wrap">
                                            <span class="truncate">{{ $staff->name }}</span>
                                            @if($isSelf)
                                                <span class="px-1.5 py-0.5 rounded bg-slate-800 border border-slate-700 text-[10px] text-slate-300 font-medium shrink-0">You</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-400 font-mono truncate" title="{{ $staff->email }}">{{ $staff->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-2.5 xl:px-5 whitespace-nowrap">
                                @if($staff->isOwner())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-500/15 border border-amber-500/40 text-amber-400">
                                        Owner
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-500/15 border border-sky-500/40 text-sky-400">
                                        Staff
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-2.5 xl:px-5 whitespace-nowrap">
                                @if($staff->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/15 border border-emerald-500/35 text-emerald-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-500/15 border border-rose-500/35 text-rose-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                        Disabled
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-2.5 xl:px-5 text-xs text-slate-300 whitespace-nowrap">
                                @if($staff->last_login_at)
                                    @php $loginAt = $staff->last_login_at->setTimezone('Asia/Colombo'); @endphp
                                    <div class="xl:hidden leading-tight">
                                        <div>{{ $loginAt->format('M d, Y') }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $loginAt->format('h:i A') }}</div>
                                    </div>
                                    <div class="hidden xl:block">{{ $loginAt->format('M d, Y h:i A') }}</div>
                                    @if($staff->last_login_ip)
                                        <div class="text-[11px] font-mono text-slate-500 mt-0.5">{{ $staff->last_login_ip }}</div>
                                    @endif
                                @else
                                    <span class="text-slate-500">Never</span>
                                @endif
                            </td>

                            <td class="py-4 px-3 xl:px-5 text-right">
                                @php
                                    $actionBtnBase = 'w-full h-8 px-2 rounded-lg text-xs font-bold inline-flex items-center justify-center whitespace-nowrap cursor-pointer transition-colors';
                                @endphp
                                <div class="grid grid-cols-2 md:inline-grid md:grid-cols-[118px_118px] xl:grid-cols-[124px_124px] gap-2 w-full md:w-[244px] xl:w-[256px] shrink-0">
                                    <button type="button"
                                            class="btn-open-email-staff {{ $actionBtnBase }} bg-[#0a101d] border border-[#1e293b] hover:border-amber-500 text-slate-200 hover:text-amber-400"
                                            data-staff-id="{{ $staff->id }}"
                                            data-staff-name="{{ $staff->name }}"
                                            data-staff-email="{{ $staff->email }}"
                                            data-is-self="{{ $isSelf ? '1' : '0' }}">
                                        {{ $isSelf ? 'Change Email' : 'Edit Email' }}
                                    </button>

                                    <button type="button"
                                            class="btn-open-reset-staff {{ $actionBtnBase }} bg-[#0a101d] border border-[#1e293b] hover:border-amber-500 text-slate-200 hover:text-amber-400"
                                            data-staff-id="{{ $staff->id }}"
                                            data-staff-name="{{ $staff->name }}"
                                            data-staff-email="{{ $staff->email }}">
                                        Reset Password
                                    </button>

                                    @if(!$isSelf)
                                        <form action="{{ route('owner.settings.staff.toggle-status', $staff->id) }}" method="POST"
                                              class="m-0 w-full"
                                              data-confirm="{{ $staff->is_active ? 'Disabling this account immediately logs them out and blocks both password and Fingerprint logins.' : 'Re-enable portal sign-in for this account?' }}"
                                              data-confirm-title="{{ $staff->is_active ? 'Disable Account' : 'Enable Account' }}"
                                              data-confirm-item="{{ $staff->name }} ({{ $staff->email }})">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="{{ $actionBtnBase }} {{ $staff->is_active ? 'bg-rose-950/30 border border-rose-900/50 hover:bg-rose-900 text-rose-300 hover:text-white' : 'bg-emerald-950/30 border border-emerald-500/40 hover:bg-emerald-800 text-emerald-300 hover:text-white' }}">
                                                {{ $staff->is_active ? 'Disable' : 'Enable' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('owner.settings.staff.destroy', $staff->id) }}" method="POST"
                                              class="m-0 w-full"
                                              data-confirm="Permanently remove this account? Their active sessions and fingerprint devices will be removed while Audit Log history stays intact."
                                              data-confirm-title="Remove Account"
                                              data-confirm-item="{{ $staff->name }} ({{ $staff->email }})"
                                              data-confirm-btn="Remove Account">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="{{ $actionBtnBase }} bg-rose-950/30 border border-rose-500/40 hover:bg-rose-900/60 text-rose-300 hover:text-white">
                                                Remove
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Add Staff Account Modal -->
<div id="add-staff-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-lg w-full p-5 sm:p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#1e293b] pb-4 mb-5">
            <div>
                <h3 class="text-xl font-serif font-bold text-white">Add Staff Account</h3>
                <p class="text-xs text-slate-400 mt-0.5">Grant portal access with role-based permissions</p>
            </div>
            <button type="button" id="btn-close-add-staff" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="add-staff-form" action="{{ route('owner.settings.staff.store') }}" method="POST" autocomplete="off" class="space-y-4">
            @csrf

            <div>
                <label for="staff_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Full Name *</label>
                <input type="text" id="staff_name" name="name" value="{{ old('name') }}" required
                       autocomplete="off"
                       placeholder="e.g. Kasun Perera"
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label for="staff_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Email Address *</label>
                <input type="email" id="staff_email" name="email" value="{{ old('email') }}" required
                       autocomplete="off" data-lpignore="true"
                       placeholder="staff@btautomation.lk"
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label for="staff_role" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Account Role *</label>
                <select id="staff_role" name="role" required
                        class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    <option value="staff" selected>Staff (Catalog, Repairs, Downloads, Own Security)</option>
                    <option value="owner">Owner (Full Access incl. Staff and Audit Log)</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="staff_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Temporary Password *</label>
                    <div class="relative">
                        <input type="password" id="staff_password" name="password" required
                               autocomplete="new-password"
                               data-pw-strength-input
                               class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                        @include('partials.password-toggle-btn', ['target' => 'staff_password'])
                    </div>
                </div>
                <div>
                    <label for="staff_password_confirm" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Confirm Password *</label>
                    <div class="relative">
                        <input type="password" id="staff_password_confirm" name="password_confirmation" required
                               autocomplete="new-password"
                               data-pw-confirm-for="staff_password"
                               class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                        @include('partials.password-toggle-btn', ['target' => 'staff_password_confirm'])
                    </div>
                </div>
            </div>

            @include('owner.settings.partials.password-strength-meter', [
                'targetId' => 'staff_password',
                'confirmId' => 'staff_password_confirm',
            ])

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-3 border-t border-[#1e293b]">
                <button type="button" id="btn-cancel-add-staff"
                        class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs font-bold cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs cursor-pointer">
                    Create Staff Account
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reset Staff Password Modal -->
<div id="reset-staff-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#1e293b] pb-4 mb-4">
            <div>
                <h3 class="text-lg font-serif font-bold text-white">Reset Password</h3>
                <p id="reset-staff-target-label" class="text-xs text-amber-400 font-mono mt-0.5"></p>
            </div>
            <button type="button" id="btn-close-reset-staff" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="reset-staff-form" action="#" method="POST" autocomplete="off" class="space-y-4">
            @csrf

            <div>
                <label for="reset_staff_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">New Password *</label>
                <div class="relative">
                    <input type="password" id="reset_staff_password" name="password" required
                           autocomplete="new-password"
                           data-pw-strength-input
                           class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    @include('partials.password-toggle-btn', ['target' => 'reset_staff_password'])
                </div>
            </div>

            @include('owner.settings.partials.password-strength-meter', [
                'targetId' => 'reset_staff_password',
            ])

            <div>
                <label for="reset_staff_password_confirm" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Confirm New Password *</label>
                <div class="relative">
                    <input type="password" id="reset_staff_password_confirm" name="password_confirmation" required
                           autocomplete="new-password"
                           data-pw-confirm-for="reset_staff_password"
                           class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    @include('partials.password-toggle-btn', ['target' => 'reset_staff_password_confirm'])
                </div>
                <div data-pw-match-for="reset_staff_password" class="hidden items-center gap-1.5 mt-1.5 text-[11px] font-semibold">
                    <span data-pw-match-icon></span>
                    <span data-pw-match-text></span>
                </div>
            </div>

            <p class="text-[11px] text-slate-400">
                Resetting this password immediately invalidates all active sessions for this user.
            </p>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-3 border-t border-[#1e293b]">
                <button type="button" id="btn-cancel-reset-staff"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs font-bold cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs cursor-pointer">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Change Account Email Modal -->
<div id="edit-email-staff-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#1e293b] pb-4 mb-4">
            <div>
                <h3 class="text-lg font-serif font-bold text-white">Change Login Email</h3>
                <p id="edit-email-target-label" class="text-xs text-amber-400 font-mono mt-0.5"></p>
            </div>
            <button type="button" id="btn-close-edit-email" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="edit-email-staff-form" action="#" method="POST" autocomplete="off" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="edit_staff_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">New Email Address *</label>
                <input type="email" id="edit_staff_email" name="email" required
                       autocomplete="off" data-lpignore="true"
                       placeholder="owner@btautomation.lk"
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label for="edit_email_current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Your Current Password *</label>
                <div class="relative">
                    <input type="password" id="edit_email_current_password" name="current_password" required
                           autocomplete="current-password"
                           class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl pl-4 pr-11 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    @include('partials.password-toggle-btn', ['target' => 'edit_email_current_password'])
                </div>
            </div>

            <p id="edit-email-session-note" class="text-[11px] text-slate-400 leading-relaxed">
                For security, changing login email signs out other active sessions.
            </p>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-3 border-t border-[#1e293b]">
                <button type="button" id="btn-cancel-edit-email"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs font-bold cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs cursor-pointer">
                    Save Email
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const staffUrlBase = @json(route('owner.settings.staff'));

    function bindModal(modalId, closeIds) {
        const modal = document.getElementById(modalId);
        if (!modal) return { modal: null, open: () => {}, close: () => {} };
        const close = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); };
        const open = () => {
            if (window.resetPasswordUx) window.resetPasswordUx(modal);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };
        closeIds.forEach((id) => document.getElementById(id)?.addEventListener('click', close));
        modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
        return { modal, open, close };
    }

    const addCtl = bindModal('add-staff-modal', ['btn-close-add-staff', 'btn-cancel-add-staff']);
    document.getElementById('btn-open-add-staff')?.addEventListener('click', addCtl.open);

    const resetCtl = bindModal('reset-staff-modal', ['btn-close-reset-staff', 'btn-cancel-reset-staff']);
    const resetForm = document.getElementById('reset-staff-form');
    const resetLabel = document.getElementById('reset-staff-target-label');

    document.querySelectorAll('.btn-open-reset-staff').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-staff-id');
            const name = btn.getAttribute('data-staff-name');
            const email = btn.getAttribute('data-staff-email');
            resetForm.action = `${staffUrlBase}/${id}/reset-password`;
            resetLabel.textContent = `${name} (${email})`;
            resetForm.reset();
            resetCtl.open();
        });
    });

    const emailCtl = bindModal('edit-email-staff-modal', ['btn-close-edit-email', 'btn-cancel-edit-email']);
    const emailForm = document.getElementById('edit-email-staff-form');
    const emailLabel = document.getElementById('edit-email-target-label');
    const emailInput = document.getElementById('edit_staff_email');
    const emailNote = document.getElementById('edit-email-session-note');

    document.querySelectorAll('.btn-open-email-staff').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-staff-id');
            const name = btn.getAttribute('data-staff-name');
            const email = btn.getAttribute('data-staff-email');
            const isSelf = btn.getAttribute('data-is-self') === '1';

            emailForm.action = `${staffUrlBase}/${id}/email`;
            emailLabel.textContent = `${name} (${email})`;
            emailForm.reset();
            if (emailInput) emailInput.value = email || '';
            if (emailNote) {
                emailNote.textContent = isSelf
                    ? 'For security, changing your login email regenerates this session and signs out other active devices.'
                    : 'For security, updating this email signs out active sessions for this user.';
            }
            emailCtl.open();
        });
    });
});
</script>
