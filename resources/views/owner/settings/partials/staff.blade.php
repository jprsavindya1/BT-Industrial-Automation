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
                        <th class="py-3.5 px-5">Account</th>
                        <th class="py-3.5 px-5">Role</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5">Last Login</th>
                        <th class="py-3.5 px-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e293b] text-sm">
                    @foreach($staffUsers as $staff)
                        @php
                            $isSelf = (int) $staff->id === (int) $currentUser->id;
                        @endphp
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400 font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($staff->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-semibold text-white flex items-center gap-2">
                                            <span>{{ $staff->name }}</span>
                                            @if($isSelf)
                                                <span class="px-1.5 py-0.5 rounded bg-slate-800 border border-slate-700 text-[10px] text-slate-300 font-medium">You</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-400 font-mono truncate">{{ $staff->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-5">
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

                            <td class="py-4 px-5">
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

                            <td class="py-4 px-5 text-xs text-slate-300">
                                @if($staff->last_login_at)
                                    <div>{{ $staff->last_login_at->setTimezone('Asia/Colombo')->format('M d, Y h:i A') }}</div>
                                    @if($staff->last_login_ip)
                                        <div class="text-[11px] font-mono text-slate-500">{{ $staff->last_login_ip }}</div>
                                    @endif
                                @else
                                    <span class="text-slate-500">Never</span>
                                @endif
                            </td>

                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <button type="button"
                                            class="btn-open-reset-staff px-3 py-1.5 rounded-lg bg-[#0a101d] border border-[#1e293b] hover:border-amber-500 text-xs font-bold text-slate-200 hover:text-amber-400 cursor-pointer transition-colors"
                                            data-staff-id="{{ $staff->id }}"
                                            data-staff-name="{{ $staff->name }}"
                                            data-staff-email="{{ $staff->email }}">
                                        Reset Password
                                    </button>

                                    @if(!$isSelf)
                                        <form action="{{ route('owner.settings.staff.toggle-status', $staff->id) }}" method="POST"
                                              data-confirm="{{ $staff->is_active ? 'Disabling this account immediately logs them out and blocks both password and Fingerprint logins.' : 'Re-enable portal sign-in for this account?' }}"
                                              data-confirm-title="{{ $staff->is_active ? 'Disable Account' : 'Enable Account' }}"
                                              data-confirm-item="{{ $staff->name }} ({{ $staff->email }})">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer transition-colors {{ $staff->is_active ? 'bg-rose-950/30 border border-rose-900/50 hover:bg-rose-900 text-rose-300 hover:text-white' : 'bg-emerald-950/30 border border-emerald-500/40 hover:bg-emerald-800 text-emerald-300 hover:text-white' }}">
                                                {{ $staff->is_active ? 'Disable' : 'Enable' }}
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

        <form action="{{ route('owner.settings.staff.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="staff_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Full Name *</label>
                <input type="text" id="staff_name" name="name" value="{{ old('name') }}" required
                       placeholder="e.g. Kasun Perera"
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label for="staff_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Email Address *</label>
                <input type="email" id="staff_email" name="email" value="{{ old('email') }}" required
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
                    <input type="password" id="staff_password" name="password" required
                           class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label for="staff_password_confirm" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Confirm Password *</label>
                    <input type="password" id="staff_password_confirm" name="password_confirmation" required
                           class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>
            <p class="text-[11px] text-slate-500">Password must be at least 10 characters with uppercase, lowercase letters, and numbers.</p>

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
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-[#1e293b] pb-4 mb-4">
            <div>
                <h3 class="text-lg font-serif font-bold text-white">Reset Password</h3>
                <p id="reset-staff-target-label" class="text-xs text-amber-400 font-mono mt-0.5"></p>
            </div>
            <button type="button" id="btn-close-reset-staff" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="reset-staff-form" action="#" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="reset_staff_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">New Password *</label>
                <input type="password" id="reset_staff_password" name="password" required
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label for="reset_staff_password_confirm" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Confirm New Password *</label>
                <input type="password" id="reset_staff_password_confirm" name="password_confirmation" required
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const addModal = document.getElementById('add-staff-modal');
    const openAdd = document.getElementById('btn-open-add-staff');
    const closeAdd = () => { addModal.classList.add('hidden'); addModal.classList.remove('flex'); };

    openAdd?.addEventListener('click', () => { addModal.classList.remove('hidden'); addModal.classList.add('flex'); });
    document.getElementById('btn-close-add-staff')?.addEventListener('click', closeAdd);
    document.getElementById('btn-cancel-add-staff')?.addEventListener('click', closeAdd);
    addModal?.addEventListener('click', (e) => { if (e.target === addModal) closeAdd(); });

    const resetModal = document.getElementById('reset-staff-modal');
    const resetForm = document.getElementById('reset-staff-form');
    const resetLabel = document.getElementById('reset-staff-target-label');
    const resetUrlBase = @json(route('owner.settings.staff'));
    const closeReset = () => { resetModal.classList.add('hidden'); resetModal.classList.remove('flex'); };

    document.querySelectorAll('.btn-open-reset-staff').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-staff-id');
            const name = btn.getAttribute('data-staff-name');
            const email = btn.getAttribute('data-staff-email');
            resetForm.action = `${resetUrlBase}/${id}/reset-password`;
            resetLabel.textContent = `${name} (${email})`;
            resetForm.reset();
            resetModal.classList.remove('hidden');
            resetModal.classList.add('flex');
        });
    });

    document.getElementById('btn-close-reset-staff')?.addEventListener('click', closeReset);
    document.getElementById('btn-cancel-reset-staff')?.addEventListener('click', closeReset);
    resetModal?.addEventListener('click', (e) => { if (e.target === resetModal) closeReset(); });
});
</script>
