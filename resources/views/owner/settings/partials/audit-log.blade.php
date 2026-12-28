<div class="space-y-6">

    <!-- Read-Only Notice + Filter Bar -->
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5 sm:p-6 space-y-4 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#1e293b] pb-4">
            <div>
                <h3 class="text-lg font-serif font-bold text-white">Immutable Audit Log</h3>
                <p class="text-xs text-slate-400 mt-1">Chronological security, authentication, staff, and inventory activity history.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-slate-900 border border-[#1e293b] text-slate-300 shrink-0 self-start sm:self-center">
                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                Strictly Read-Only
            </span>
        </div>

        <form action="{{ route('owner.settings.audit-logs') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-12 gap-3">
            <div class="sm:col-span-2 lg:col-span-2 xl:col-span-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search user, action, SKU, or IP..."
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-3.5 py-2 text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
            </div>

            <div class="xl:col-span-2">
                <select name="user_id" class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    <option value="">All Users</option>
                    @foreach($auditFilterUsers as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ ucfirst($u->role) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="xl:col-span-2">
                <select name="action_filter" class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    <option value="">All Actions</option>
                    @foreach($auditActions as $act)
                        <option value="{{ $act }}" {{ request('action_filter') === $act ? 'selected' : '' }}>
                            {{ strtoupper(str_replace('_', ' ', $act)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 xl:col-span-2">
                <select name="module_filter" class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    <option value="">All Modules</option>
                    @foreach($auditModules as $mod)
                        <option value="{{ $mod }}" {{ request('module_filter') === $mod ? 'selected' : '' }}>
                            {{ $mod }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2 lg:col-span-2 xl:col-span-3 grid grid-cols-2 gap-2">
                <input type="date" name="date_from" value="{{ request('date_from') }}" aria-label="Date From"
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-2.5 py-2 text-xs text-white focus:outline-none focus:border-amber-500">
                <input type="date" name="date_to" value="{{ request('date_to') }}" aria-label="Date To"
                       class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl px-2.5 py-2 text-xs text-white focus:outline-none focus:border-amber-500">
            </div>

            <div class="sm:col-span-2 lg:col-span-4 xl:col-span-12 flex flex-wrap items-center justify-end gap-2.5">
                @if(request()->hasAny(['search', 'user_id', 'action_filter', 'module_filter', 'date_from', 'date_to']))
                    <a href="{{ route('owner.settings.audit-logs') }}"
                       class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs font-bold">
                        Reset Filters
                    </a>
                @endif
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs cursor-pointer transition-colors">
                    Apply Filters
                </button>
            </div>
        </form>
    </div>

    <!-- Audit Trail Table -->
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse admin-responsive-table">
                <thead>
                    <tr class="bg-slate-900/60 border-b border-[#1e293b] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-3 xl:px-5">Timestamp</th>
                        <th class="py-3.5 px-3 xl:px-5">User</th>
                        <th class="py-3.5 px-3 xl:px-5">Action</th>
                        <th class="py-3.5 px-3 xl:px-5">Details / Description</th>
                        <th class="py-3.5 px-3 xl:px-5">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e293b] text-sm">
                    @forelse($auditLogs as $log)
                        @php
                            $meta = $log->badgeMeta();
                            $rolePill = match($log->user_role) {
                                'owner' => 'bg-amber-500/15 border-amber-500/35 text-amber-400',
                                'staff' => 'bg-sky-500/15 border-sky-500/35 text-sky-400',
                                default => 'bg-slate-800 border-slate-700 text-slate-400',
                            };
                        @endphp
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="py-3.5 px-3 xl:px-5 font-mono text-xs text-slate-300 whitespace-nowrap">
                                @php $ts = $log->created_at?->setTimezone('Asia/Colombo'); @endphp
                                <div class="xl:hidden leading-tight">
                                    <div>{{ $ts?->format('Y-m-d') }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $ts?->format('h:i:s A') }}</div>
                                </div>
                                <span class="hidden xl:inline">{{ $ts?->format('Y-m-d h:i:s A') }}</span>
                            </td>
                            <td class="py-3.5 px-3 xl:px-5">
                                <div class="font-semibold text-white text-xs sm:text-sm">{{ $log->user_name }}</div>
                                <span class="inline-flex items-center px-1.5 py-0.5 mt-0.5 rounded border text-[9px] font-bold uppercase tracking-wider {{ $rolePill }}">
                                    {{ $log->user_role }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 xl:px-5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[10px] font-bold tracking-wider {{ $meta['classes'] }}">
                                    {{ $meta['label'] }}
                                </span>
                                <span class="block text-[10px] text-slate-500 mt-0.5">{{ $log->module }}</span>
                            </td>
                            <td class="py-3.5 px-3 xl:px-5 text-xs sm:text-sm text-slate-200 max-w-md break-words">
                                {{ $log->description }}
                            </td>
                            <td class="py-3.5 px-3 xl:px-5 font-mono text-xs text-slate-400 whitespace-nowrap">
                                {{ $log->ip_address ?: 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-5 text-center text-slate-500 text-sm">
                                No audit log records match the current filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($auditLogs && $auditLogs->total() > 0)
            <div class="px-5 py-4 border-t border-[#1e293b] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <span class="font-mono">
                    Showing {{ $auditLogs->firstItem() ?? 0 }}-{{ $auditLogs->lastItem() ?? 0 }} of {{ $auditLogs->total() }} entries
                </span>
                <div>
                    {{ $auditLogs->links() }}
                </div>
            </div>
        @endif
    </div>

</div>
