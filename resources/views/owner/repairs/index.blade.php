@extends('layouts.owner')

@section('title', 'VFD and Inverter Repairs | BT Industrial Automation')
@section('header_title', 'VFD and Inverter Repairs')
@section('header_subtitle', 'Manage repair tickets, diagnostics, quotes, and service status')

@section('header_actions')
    <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3 w-full sm:w-auto">
        <button type="button" id="btn-manage-device-types"
                class="w-full sm:w-auto justify-center whitespace-nowrap px-4 py-2.5 bg-[#111827] hover:bg-slate-800 border border-[#1e293b] hover:border-amber-500/60 text-slate-200 font-semibold text-xs sm:text-sm rounded-xl transition-all duration-300 inline-flex items-center gap-2 cursor-pointer">
            <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
            </svg>
            <span>Manage Device Types</span>
            <span id="device-type-count-badge" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/15 border border-amber-500/35 text-amber-400">{{ $activeDeviceTypeCount }}</span>
        </button>

        <button type="button" id="btn-new-repair-job"
                class="w-full sm:w-auto justify-center whitespace-nowrap px-4 sm:px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm rounded-xl transition-all duration-300 shadow-lg shadow-amber-500/15 inline-flex items-center gap-2 cursor-pointer">
            <span>+</span>
            <span>New Repair Job</span>
        </button>
    </div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- 4 KPI Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5 flex items-start justify-between">
            <div>
                <p class="text-3xl font-bold text-white">{{ $kpis['activeJobs'] }}</p>
                <p class="text-xs text-slate-400 mt-1">Active Jobs</p>
            </div>
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
            </svg>
        </div>

        <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5">
            <p class="text-3xl font-bold text-white">{{ $kpis['pendingDiagnostics'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Pending Diagnostics</p>
        </div>

        <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5">
            <p class="text-3xl font-bold text-white">{{ $kpis['readyForPickup'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Ready for Pickup</p>
        </div>

        <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5">
            <p class="text-3xl font-bold text-white">{{ $kpis['completedRepairs'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Completed Repairs</p>
        </div>
    </div>

    <!-- Search & Status Filter Bar -->
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-4 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <form action="{{ route('owner.repairs.index') }}" method="GET" class="flex-1 max-w-md relative">
            <input type="hidden" name="status" value="{{ $status }}">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by Job ID, client, or model..."
                   class="w-full bg-slate-900 border border-slate-700/80 rounded-xl pl-10 pr-4 py-2 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-500 transition-colors">
        </form>

        <div class="flex items-center gap-2 flex-nowrap overflow-x-auto no-scrollbar pb-1 lg:flex-wrap lg:pb-0">
            @foreach(['All', 'Pending', 'Diagnosing', 'In Repair', 'Ready', 'Completed'] as $st)
                <a href="{{ route('owner.repairs.index', ['status' => $st, 'search' => $search]) }}"
                   class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 {{ $status === $st ? 'bg-amber-500/15 border border-amber-500/60 text-amber-400' : 'bg-slate-900 border border-slate-700/70 text-slate-300 hover:border-slate-500 hover:text-white' }}">
                    {{ $st }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Repair Jobs Data Table -->
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl overflow-hidden">
        <!-- Mobile Card View (< md) -->
        <div class="md:hidden divide-y divide-[#1e293b]">
            @forelse($repairs as $job)
                @php
                    $pillClassesMob = match($job->status) {
                        'Pending' => 'bg-slate-800 text-slate-300 border-slate-600',
                        'Diagnosing' => 'bg-blue-950/70 text-blue-300 border-blue-500/40',
                        'In Repair' => 'bg-amber-950/70 text-amber-300 border-amber-500/40',
                        'Ready' => 'bg-green-950/70 text-green-300 border-green-500/40',
                        'Completed' => 'bg-emerald-950/70 text-emerald-300 border-emerald-500/40',
                        default => 'bg-slate-800 text-slate-300 border-slate-600',
                    };
                @endphp
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="font-mono font-semibold text-white text-sm flex items-center gap-1.5">
                                <span>{{ $job->job_id }}</span>
                                @if($job->show_on_website && $job->status === 'Completed')
                                    <span class="inline-block w-2 h-2 rounded-full bg-amber-400" title="Featured on Website"></span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $job->client_name }} &bull; {{ $job->phone }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold border shrink-0 {{ $pillClassesMob }}">
                            {{ $job->status }}
                        </span>
                    </div>

                    <div class="bg-slate-900/60 border border-[#1e293b] rounded-xl p-3 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-medium text-slate-100">{{ $job->brand_model }}</span>
                            <span class="text-xs font-semibold text-amber-400 shrink-0">
                                {{ $job->estimated_cost !== null ? 'LKR ' . number_format((float) $job->estimated_cost, 0) : 'Pending' }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-400">{{ $job->displayDeviceType() }}{{ $job->power_rating ? ' • ' . $job->power_rating : '' }}</div>
                        <p class="text-xs text-slate-300 line-clamp-2 pt-0.5">{{ $job->fault_description }}</p>
                    </div>

                    @php
                        $waDigits = preg_replace('/[^0-9]/', '', (string) $job->phone);
                        if (str_starts_with($waDigits, '0')) {
                            $waDigits = '94' . substr($waDigits, 1);
                        }
                        $waText = "Hello {$job->client_name}, your repair ticket {$job->job_id} ({$job->brand_model}) status is now: {$job->status}." . ($job->estimated_cost !== null ? ' Estimated cost: LKR ' . number_format((float) $job->estimated_cost, 0) . '.' : '');
                        $waHref = $waDigits ? 'https://wa.me/' . $waDigits . '?text=' . urlencode($waText) : null;
                    @endphp
                    <div class="flex flex-wrap items-center gap-2">
                        @if($waHref)
                            <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer"
                               class="px-3 py-2 rounded-lg bg-emerald-950/40 border border-emerald-500/40 text-emerald-400 text-xs font-bold">
                                WhatsApp
                            </a>
                        @endif
                        <a href="{{ route('owner.repairs.receipt', $job->id) }}" target="_blank"
                           class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 hover:border-amber-500 text-slate-300 text-xs font-bold">
                            Receipt
                        </a>
                        <button type="button"
                                onclick="document.getElementById('repair-edit-trigger-{{ $job->id }}')?.click()"
                                class="flex-1 py-2 rounded-lg bg-slate-900 border border-slate-700 hover:border-amber-500 text-xs font-bold text-slate-200 cursor-pointer">
                            Edit Ticket
                        </button>
                        <form action="{{ route('owner.repairs.destroy', $job->id) }}" method="POST" class="flex-1"
                              data-confirm="Are you sure you want to permanently delete repair job {{ $job->job_id }}?"
                              data-confirm-title="Delete Repair Job"
                              data-confirm-item="{{ $job->job_id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2 rounded-lg bg-rose-950/30 border border-rose-900/50 text-rose-300 text-xs font-bold cursor-pointer">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500 text-sm">
                    No repair jobs found.
                </div>
            @endforelse
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#1e293b] text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-900/50">
                        <th class="py-3.5 px-5">JOB ID</th>
                        <th class="py-3.5 px-5">CLIENT</th>
                        <th class="py-3.5 px-5">DEVICE / MODEL</th>
                        <th class="py-3.5 px-5">FAULT</th>
                        <th class="py-3.5 px-5">STATUS</th>
                        <th class="py-3.5 px-5">EST. COST</th>
                        <th class="py-3.5 px-5 text-right">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e293b] text-sm">
                    @forelse($repairs as $job)
                        @php
                            $pillClasses = match($job->status) {
                                'Pending' => 'bg-slate-800 text-slate-300 border-slate-600',
                                'Diagnosing' => 'bg-blue-950/70 text-blue-300 border-blue-500/40',
                                'In Repair' => 'bg-amber-950/70 text-amber-300 border-amber-500/40',
                                'Ready' => 'bg-green-950/70 text-green-300 border-green-500/40',
                                'Completed' => 'bg-emerald-950/70 text-emerald-300 border-emerald-500/40',
                                default => 'bg-slate-800 text-slate-300 border-slate-600',
                            };
                        @endphp
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="py-4 px-5 font-mono font-semibold text-white whitespace-nowrap">
                                {{ $job->job_id }}
                                @if($job->show_on_website && $job->status === 'Completed')
                                    <span class="ml-1.5 inline-block w-2 h-2 rounded-full bg-amber-400" title="Featured on Website"></span>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                <div class="text-white font-medium">{{ $job->client_name }}</div>
                                <div class="text-xs text-slate-400">{{ $job->phone }}</div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="text-slate-100 font-medium">{{ $job->brand_model }}</div>
                                <div class="text-xs text-slate-400">{{ $job->displayDeviceType() }}{{ $job->power_rating ? ' • ' . $job->power_rating : '' }}</div>
                            </td>
                            <td class="py-4 px-5 text-slate-300 max-w-[220px]">
                                <span class="line-clamp-1">{{ $job->fault_description }}</span>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $pillClasses }}">
                                    {{ $job->status }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-slate-200 whitespace-nowrap font-medium">
                                {{ $job->estimated_cost !== null ? 'LKR ' . number_format((float) $job->estimated_cost, 0) : 'Pending' }}
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                @php
                                    $deskWaDigits = preg_replace('/[^0-9]/', '', (string) $job->phone);
                                    if (str_starts_with($deskWaDigits, '0')) {
                                        $deskWaDigits = '94' . substr($deskWaDigits, 1);
                                    }
                                    $deskWaText = "Hello {$job->client_name}, your repair ticket {$job->job_id} ({$job->brand_model}) status is now: {$job->status}." . ($job->estimated_cost !== null ? ' Estimated cost: LKR ' . number_format((float) $job->estimated_cost, 0) . '.' : '');
                                    $deskWaHref = $deskWaDigits ? 'https://wa.me/' . $deskWaDigits . '?text=' . urlencode($deskWaText) : null;
                                @endphp
                                <div class="inline-flex items-center gap-3">
                                    @if($deskWaHref)
                                        <a href="{{ $deskWaHref }}" target="_blank" rel="noopener noreferrer"
                                           title="Send Status Update via WhatsApp"
                                           class="text-xs font-medium text-emerald-400 hover:text-emerald-300 inline-flex items-center gap-1 transition-colors">
                                            WhatsApp
                                        </a>
                                    @endif

                                    <a href="{{ route('owner.repairs.receipt', $job->id) }}" target="_blank"
                                       title="Open Printable Job Sheet / Receipt"
                                       class="text-xs font-medium text-sky-400 hover:text-sky-300 inline-flex items-center gap-1 transition-colors">
                                        Receipt
                                    </a>

                                    <button type="button"
                                            id="repair-edit-trigger-{{ $job->id }}"
                                            class="btn-edit-repair text-xs font-medium text-slate-300 hover:text-amber-400 inline-flex items-center gap-1 cursor-pointer transition-colors"
                                            data-job="{{ json_encode([
                                                'id' => $job->id,
                                                'job_id' => $job->job_id,
                                                'client_name' => $job->client_name,
                                                'phone' => $job->phone,
                                                'device_type' => $job->device_type,
                                                'custom_device_type' => $job->custom_device_type,
                                                'brand_model' => $job->brand_model,
                                                'power_rating' => $job->power_rating,
                                                'fault_description' => $job->fault_description,
                                                'diagnostic_notes' => $job->diagnostic_notes,
                                                'estimated_cost' => $job->estimated_cost,
                                                'status' => $job->status,
                                                'show_on_website' => (bool) $job->show_on_website,
                                            ]) }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        Edit
                                    </button>

                                    <form action="{{ route('owner.repairs.destroy', $job->id) }}" method="POST" class="inline"
                                          data-confirm="Are you sure you want to delete this repair job ticket? This action cannot be undone."
                                          data-confirm-title="Delete Repair Job"
                                          data-confirm-item="{{ $job->job_id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-slate-400 hover:text-rose-400 inline-flex items-center gap-1 cursor-pointer transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-sm">
                                No repair jobs found matching your search or filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination / Count Footer -->
        <div class="px-5 py-4 border-t border-[#1e293b] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <span class="font-mono">
                Showing {{ $repairs->firstItem() ?? 0 }}-{{ $repairs->lastItem() ?? 0 }} of {{ $repairs->total() }} jobs
            </span>
            <div>
                {{ $repairs->links() }}
            </div>
        </div>
    </div>

</div>

<!-- Create / Edit Repair Job Modal -->
<div id="repair-job-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#1e293b] pb-4 mb-5">
            <div>
                <h3 id="modal-title" class="text-xl font-serif font-bold text-white">New Repair Job</h3>
                <p id="modal-subtitle" class="text-xs text-slate-400 mt-0.5">Create a new VFD or inverter repair ticket</p>
            </div>
            <button type="button" id="btn-close-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="repair-job-form" action="{{ route('owner.repairs.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="modal-method" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="m_client_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Client Name *</label>
                    <input type="text" id="m_client_name" name="client_name" required
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label for="m_phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Phone / WhatsApp *</label>
                    <input type="text" id="m_phone" name="phone" required
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="m_device_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Device Type *</label>
                    <select id="m_device_type" name="device_type" required
                            class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                        @foreach($activeDeviceTypes as $dt)
                            <option value="{{ $dt->name }}">{{ $dt->name }}</option>
                        @endforeach
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label for="m_brand_model" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Brand and Model *</label>
                    <input type="text" id="m_brand_model" name="brand_model" required
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label for="m_power_rating" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Power Rating</label>
                    <input type="text" id="m_power_rating" name="power_rating" placeholder="e.g. 7.5kW"
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <!-- Custom Device Type input (shown when Device Type = Other) -->
            <div id="m_custom_device_wrapper" class="hidden">
                <label for="m_custom_device_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Specify Device Type</label>
                <input type="text" id="m_custom_device_type" name="custom_device_type" placeholder="e.g. Industrial UPS, PLC Power Supply"
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label for="m_fault_description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Fault Description *</label>
                <textarea id="m_fault_description" name="fault_description" rows="2" required
                          class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="m_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Status *</label>
                    <select id="m_status" name="status" required
                            class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                        <option value="Pending">Pending</option>
                        <option value="Diagnosing">Diagnosing</option>
                        <option value="In Repair">In Repair</option>
                        <option value="Ready">Ready</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div>
                    <label for="m_estimated_cost" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Estimated Cost (LKR)</label>
                    <input type="number" step="0.01" min="0" id="m_estimated_cost" name="estimated_cost" placeholder="e.g. 24500"
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div>
                <label for="m_diagnostic_notes" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Diagnostic Notes (Visible on Public Tracker)</label>
                <textarea id="m_diagnostic_notes" name="diagnostic_notes" rows="2" placeholder="Technician findings, replaced parts, test bench status..."
                          class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500"></textarea>
            </div>

            <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-900/70 border border-slate-800 cursor-pointer">
                <input type="checkbox" id="m_show_on_website" name="show_on_website" value="1"
                       class="w-4 h-4 rounded text-amber-500 bg-slate-800 border-slate-600 focus:ring-amber-500">
                <span class="text-xs sm:text-sm text-slate-200 font-medium">
                    Feature in Recent Completed Repairs on Website (shown when Status is Completed)
                </span>
            </label>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#1e293b]">
                <button type="button" id="btn-cancel-modal" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-sm font-medium cursor-pointer">
                    Cancel
                </button>
                <button type="submit" id="btn-save-modal" class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm cursor-pointer">
                    Save Repair Job
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Manage Device Types Modal -->
<div id="manage-device-types-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#1e293b] pb-4 mb-5">
            <div>
                <h3 class="text-xl font-serif font-bold text-white">Manage Device Types</h3>
                <p class="text-xs text-slate-400 mt-0.5">Configure supported equipment categories shown on the public repair page and admin forms ("Other" is always included automatically)</p>
            </div>
            <button type="button" id="btn-close-dt-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Add New Device Type Form -->
        <form id="add-device-type-form" class="bg-slate-900/60 border border-[#1e293b] rounded-xl p-4 mb-5 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                    <label for="dt_new_name" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Device Type Name *</label>
                    <input type="text" id="dt_new_name" placeholder="e.g. Soft Starter" required
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
                <div class="sm:col-span-5">
                    <label for="dt_new_desc" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Description (Optional)</label>
                    <input type="text" id="dt_new_desc" placeholder="Short description"
                           class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" id="btn-add-dt"
                            class="w-full py-2 px-3 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm cursor-pointer transition-colors">
                        Add Type
                    </button>
                </div>
            </div>
            <div id="dt-feedback-msg" class="hidden text-xs px-3 py-2 rounded-lg"></div>
        </form>

        <!-- Existing Device Types List -->
        <div class="space-y-2.5" id="device-types-list">
            <!-- Populated dynamically via JS -->
        </div>

        <div class="flex items-center justify-between pt-5 mt-5 border-t border-[#1e293b] text-xs text-slate-500">
            <span>Built-in fallback: <strong class="text-slate-300">Other</strong> (always appended to dropdowns)</span>
            <button type="button" id="btn-done-dt-modal" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-200 hover:text-white text-sm font-medium cursor-pointer">
                Done
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = @json(csrf_token());
    const modal = document.getElementById('repair-job-modal');
    const form = document.getElementById('repair-job-form');
    const methodInput = document.getElementById('modal-method');
    const titleEl = document.getElementById('modal-title');
    const subtitleEl = document.getElementById('modal-subtitle');
    const deviceTypeSelect = document.getElementById('m_device_type');
    const customWrapper = document.getElementById('m_custom_device_wrapper');
    const customInput = document.getElementById('m_custom_device_type');

    const storeUrl = @json(route('owner.repairs.store'));
    const updateUrlBase = @json(route('owner.repairs.index'));

    // Device Types State
    const dtIndexUrl = @json(route('owner.repair-device-types.index'));
    const dtStoreUrl = @json(route('owner.repair-device-types.store'));
    const dtBaseUrl = @json(route('owner.repair-device-types.index'));

    let allDeviceTypes = @json($deviceTypes->values());

    function toggleCustomDeviceInput() {
        if (deviceTypeSelect.value === 'Other') {
            customWrapper.classList.remove('hidden');
        } else {
            customWrapper.classList.add('hidden');
        }
    }

    deviceTypeSelect.addEventListener('change', toggleCustomDeviceInput);

    function syncJobDeviceTypeSelect(selectedValue = null) {
        const currentVal = selectedValue !== null ? selectedValue : deviceTypeSelect.value;
        deviceTypeSelect.innerHTML = '';

        const activeTypes = allDeviceTypes.filter(t => t.is_active);
        activeTypes.forEach(t => {
            const opt = document.createElement('option');
            opt.value = t.name;
            opt.textContent = t.name;
            deviceTypeSelect.appendChild(opt);
        });

        // If editing an older job whose device_type was deactivated/deleted, preserve it cleanly
        if (currentVal && currentVal !== 'Other' && !activeTypes.some(t => t.name === currentVal)) {
            const legacyOpt = document.createElement('option');
            legacyOpt.value = currentVal;
            legacyOpt.textContent = `${currentVal} (Archived)`;
            deviceTypeSelect.appendChild(legacyOpt);
        }

        const otherOpt = document.createElement('option');
        otherOpt.value = 'Other';
        otherOpt.textContent = 'Other';
        deviceTypeSelect.appendChild(otherOpt);

        if (currentVal) {
            deviceTypeSelect.value = currentVal;
        }
        toggleCustomDeviceInput();
    }

    function updateDeviceTypeCountBadge() {
        const activeCount = allDeviceTypes.filter(t => t.is_active).length;
        document.getElementById('device-type-count-badge').textContent = activeCount;
    }

    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('btn-new-repair-job').addEventListener('click', function () {
        form.reset();
        form.action = storeUrl;
        methodInput.value = 'POST';
        titleEl.textContent = 'New Repair Job';
        subtitleEl.textContent = 'Create a new VFD or inverter repair ticket';
        document.getElementById('m_status').value = 'Pending';
        document.getElementById('m_show_on_website').checked = false;
        syncJobDeviceTypeSelect(allDeviceTypes.find(t => t.is_active)?.name || 'Other');
        customInput.value = '';
        toggleCustomDeviceInput();
        openModal();
    });

    document.querySelectorAll('.btn-edit-repair').forEach(btn => {
        btn.addEventListener('click', function () {
            const job = JSON.parse(this.getAttribute('data-job'));
            form.action = `${updateUrlBase}/${job.id}`;
            methodInput.value = 'PUT';
            titleEl.textContent = `Edit ${job.job_id}`;
            subtitleEl.textContent = 'Update diagnostics, quote, status, or website showcase';

            document.getElementById('m_client_name').value = job.client_name || '';
            document.getElementById('m_phone').value = job.phone || '';
            syncJobDeviceTypeSelect(job.device_type || 'Other');
            customInput.value = job.custom_device_type || '';
            toggleCustomDeviceInput();
            document.getElementById('m_brand_model').value = job.brand_model || '';
            document.getElementById('m_power_rating').value = job.power_rating || '';
            document.getElementById('m_fault_description').value = job.fault_description || '';
            document.getElementById('m_status').value = job.status || 'Pending';
            document.getElementById('m_estimated_cost').value = job.estimated_cost !== null ? job.estimated_cost : '';
            document.getElementById('m_diagnostic_notes').value = job.diagnostic_notes || '';
            document.getElementById('m_show_on_website').checked = Boolean(job.show_on_website);

            openModal();
        });
    });

    document.getElementById('btn-close-modal').addEventListener('click', closeModal);
    document.getElementById('btn-cancel-modal').addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });

    // =========================================================================
    // Manage Device Types Modal Logic
    // =========================================================================
    const dtModal = document.getElementById('manage-device-types-modal');
    const dtListEl = document.getElementById('device-types-list');
    const dtAddForm = document.getElementById('add-device-type-form');
    const dtFeedbackEl = document.getElementById('dt-feedback-msg');

    function showDtFeedback(msg, isError = false) {
        dtFeedbackEl.textContent = msg;
        dtFeedbackEl.className = isError
            ? 'text-xs px-3 py-2 rounded-lg bg-rose-950/50 border border-rose-500/40 text-rose-300'
            : 'text-xs px-3 py-2 rounded-lg bg-emerald-950/50 border border-emerald-500/40 text-emerald-300';
        dtFeedbackEl.classList.remove('hidden');
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderDeviceTypesList() {
        updateDeviceTypeCountBadge();
        syncJobDeviceTypeSelect();

        if (!allDeviceTypes.length) {
            dtListEl.innerHTML = '<div class="text-center py-6 text-slate-400 text-xs">No custom device types configured yet. Only "Other" will be available.</div>';
            return;
        }

        dtListEl.innerHTML = allDeviceTypes.map(dt => {
            const statusPill = dt.is_active
                ? '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-950/70 text-emerald-300 border border-emerald-500/40">Active</span>'
                : '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-800 text-slate-400 border border-slate-600">Inactive</span>';

            return `
                <div class="bg-slate-900/70 border border-[#1e293b] rounded-xl p-3.5" data-dt-row="${dt.id}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-sm font-semibold text-white">${escapeHtml(dt.name)}</span>
                                ${statusPill}
                                <span class="text-[11px] font-mono text-slate-400">${dt.repair_jobs_count ?? 0} job(s)</span>
                            </div>
                            ${dt.description ? `<p class="text-xs text-slate-400 mt-1 truncate">${escapeHtml(dt.description)}</p>` : ''}
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" data-dt-toggle="${dt.id}"
                                    class="px-2.5 py-1 rounded-lg border border-slate-700 hover:border-amber-500/60 text-xs text-slate-300 hover:text-white cursor-pointer">
                                ${dt.is_active ? 'Disable' : 'Enable'}
                            </button>
                            <button type="button" data-dt-edit="${dt.id}"
                                    class="px-2.5 py-1 rounded-lg border border-slate-700 hover:border-amber-500/60 text-xs text-slate-300 hover:text-amber-400 cursor-pointer">
                                Edit
                            </button>
                            <button type="button" data-dt-delete="${dt.id}"
                                    class="px-2.5 py-1 rounded-lg border border-slate-700 hover:border-rose-500/60 text-xs text-slate-400 hover:text-rose-400 cursor-pointer">
                                Delete
                            </button>
                        </div>
                    </div>
                    <div class="hidden mt-3 pt-3 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-12 gap-2 items-center" data-dt-edit-box="${dt.id}">
                        <input type="text" value="${escapeHtml(dt.name)}" data-dt-edit-name="${dt.id}"
                               class="sm:col-span-4 bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-amber-500">
                        <input type="text" value="${escapeHtml(dt.description || '')}" placeholder="Description" data-dt-edit-desc="${dt.id}"
                               class="sm:col-span-5 bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-amber-500">
                        <div class="sm:col-span-3 flex gap-1.5 justify-end">
                            <button type="button" data-dt-save="${dt.id}" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs cursor-pointer">Save</button>
                            <button type="button" data-dt-cancel="${dt.id}" class="px-2.5 py-1.5 rounded-lg border border-slate-700 text-slate-300 text-xs cursor-pointer">Cancel</button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function refreshDeviceTypes() {
        const res = await fetch(dtIndexUrl, { headers: { 'Accept': 'application/json' } });
        if (res.ok) {
            const data = await res.json();
            allDeviceTypes = data.deviceTypes || [];
            renderDeviceTypesList();
        }
    }

    document.getElementById('btn-manage-device-types').addEventListener('click', function () {
        dtFeedbackEl.classList.add('hidden');
        renderDeviceTypesList();
        dtModal.classList.remove('hidden');
        dtModal.classList.add('flex');
        refreshDeviceTypes();
    });

    function closeDtModal() {
        dtModal.classList.add('hidden');
        dtModal.classList.remove('flex');
    }

    document.getElementById('btn-close-dt-modal').addEventListener('click', closeDtModal);
    document.getElementById('btn-done-dt-modal').addEventListener('click', closeDtModal);
    dtModal.addEventListener('click', function (e) {
        if (e.target === dtModal) closeDtModal();
    });

    dtAddForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const name = document.getElementById('dt_new_name').value.trim();
        const description = document.getElementById('dt_new_desc').value.trim();
        if (!name) return;

        const btn = document.getElementById('btn-add-dt');
        btn.disabled = true;

        try {
            const res = await fetch(dtStoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ name, description: description || null, is_active: true }),
            });
            const data = await res.json();
            if (!res.ok) {
                showDtFeedback(data.message || 'Could not add device type.', true);
            } else {
                document.getElementById('dt_new_name').value = '';
                document.getElementById('dt_new_desc').value = '';
                showDtFeedback(data.message || 'Device type added.');
                await refreshDeviceTypes();
            }
        } catch (err) {
            showDtFeedback('Network error while adding device type.', true);
        } finally {
            btn.disabled = false;
        }
    });

    dtListEl.addEventListener('click', async function (e) {
        const toggleBtn = e.target.closest('[data-dt-toggle]');
        if (toggleBtn) {
            const id = Number(toggleBtn.getAttribute('data-dt-toggle'));
            const dt = allDeviceTypes.find(t => t.id === id);
            if (!dt) return;
            const res = await fetch(`${dtBaseUrl}/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ is_active: !dt.is_active }),
            });
            const data = await res.json();
            if (res.ok) {
                showDtFeedback(data.message);
                await refreshDeviceTypes();
            } else {
                showDtFeedback(data.message || 'Update failed.', true);
            }
            return;
        }

        const editBtn = e.target.closest('[data-dt-edit]');
        if (editBtn) {
            const id = editBtn.getAttribute('data-dt-edit');
            const box = dtListEl.querySelector(`[data-dt-edit-box="${id}"]`);
            if (box) box.classList.toggle('hidden');
            return;
        }

        const cancelBtn = e.target.closest('[data-dt-cancel]');
        if (cancelBtn) {
            const id = cancelBtn.getAttribute('data-dt-cancel');
            const box = dtListEl.querySelector(`[data-dt-edit-box="${id}"]`);
            if (box) box.classList.add('hidden');
            return;
        }

        const saveBtn = e.target.closest('[data-dt-save]');
        if (saveBtn) {
            const id = saveBtn.getAttribute('data-dt-save');
            const nameVal = dtListEl.querySelector(`[data-dt-edit-name="${id}"]`).value.trim();
            const descVal = dtListEl.querySelector(`[data-dt-edit-desc="${id}"]`).value.trim();
            const res = await fetch(`${dtBaseUrl}/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ name: nameVal, description: descVal || null }),
            });
            const data = await res.json();
            if (res.ok) {
                showDtFeedback(data.message);
                await refreshDeviceTypes();
            } else {
                showDtFeedback(data.message || 'Could not update device type.', true);
            }
            return;
        }

        const delBtn = e.target.closest('[data-dt-delete]');
        if (delBtn) {
            const id = Number(delBtn.getAttribute('data-dt-delete'));
            const dt = allDeviceTypes.find(t => t.id === id);
            if (!dt) return;
            const warn = dt.repair_jobs_count > 0
                ? `Delete "${dt.name}"? ${dt.repair_jobs_count} existing repair job(s) will keep their historical device type label.`
                : `Delete device type "${dt.name}"?`;
            const ok = await window.adminConfirm({
                title: 'Delete Device Type',
                message: warn,
                item: dt.name,
                confirmText: 'Delete Type',
            });
            if (!ok) return;

            const res = await fetch(`${dtBaseUrl}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const data = await res.json();
            if (res.ok) {
                showDtFeedback(data.message);
                await refreshDeviceTypes();
            } else {
                showDtFeedback(data.message || 'Could not delete device type.', true);
            }
        }
    });
});
</script>
@endsection
