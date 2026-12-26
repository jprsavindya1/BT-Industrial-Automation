<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Job Sheet {{ $job->job_id }} | BT Industrial Automation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .print-sheet {
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-800 antialiased min-h-screen py-8 px-4">

    <!-- Screen Toolbar -->
    <div class="no-print max-w-3xl mx-auto mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('owner.repairs.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-900 border border-slate-700 text-slate-200 hover:border-amber-500 text-sm font-semibold transition">
            <span>&larr;</span> Back to VFD Repairs
        </a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-sm font-bold shadow-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Print Job Sheet / Receipt
            </button>
        </div>
    </div>

    <!-- Printable Job Sheet Card -->
    <div class="print-sheet max-w-3xl mx-auto bg-white rounded-2xl border border-slate-300 shadow-2xl overflow-hidden">
        <!-- Header Band -->
        <div class="bg-slate-900 text-white px-6 sm:px-8 py-6 border-b-4 border-amber-500 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-xl font-bold tracking-wider uppercase text-white">BT Industrial Automation</div>
                <div class="text-xs text-amber-400 font-semibold uppercase tracking-widest mt-0.5">Certified VFD and Inverter Diagnostics Center</div>
                <div class="text-xs text-slate-300 mt-2 space-y-0.5">
                    <div>{{ $siteContact['address'] }}</div>
                    <div>Tel / WhatsApp: {{ $siteContact['phone'] }} &middot; Email: {{ $siteContact['email'] }}</div>
                </div>
            </div>
            <div class="sm:text-right bg-slate-800/80 border border-slate-700 rounded-xl px-4 py-3 shrink-0">
                <div class="text-[11px] uppercase tracking-widest text-slate-400 font-semibold">Repair Ticket ID</div>
                <div class="text-2xl font-mono font-extrabold text-amber-400 tracking-wide mt-0.5">{{ $job->job_id }}</div>
                <div class="text-[11px] text-slate-300 mt-1">Logged: {{ $job->created_at?->format('Y-m-d H:i') }}</div>
            </div>
        </div>

        <!-- Body -->
        <div class="p-6 sm:p-8 space-y-6">
            <!-- Client & Equipment Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Customer Details</div>
                    <div class="text-base font-bold text-slate-900">{{ $job->client_name }}</div>
                    <div class="text-sm text-slate-700 mt-1 font-mono">{{ $job->phone }}</div>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Equipment Specifications</div>
                    <div class="text-base font-bold text-slate-900">{{ $job->brand_model }}</div>
                    <div class="text-sm text-slate-700 mt-1">
                        Category: <span class="font-semibold">{{ $job->display_device_type }}</span>
                        @if($job->power_rating)
                            &middot; Rating: <span class="font-semibold">{{ $job->power_rating }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Reported Fault -->
            <div class="border border-slate-200 rounded-xl p-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Customer Reported Fault</div>
                <p class="text-sm text-slate-800 whitespace-pre-line leading-relaxed">{{ $job->fault_description }}</p>
            </div>

            <!-- Diagnostics & Status -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border border-slate-200 rounded-xl p-4 bg-slate-50/70">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Current Stage</div>
                    <div class="text-sm font-bold text-slate-900 mt-1">{{ $job->status }}</div>
                </div>
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Estimated Cost</div>
                    <div class="text-sm font-mono font-bold text-slate-900 mt-1">
                        {{ $job->estimated_cost !== null ? 'LKR ' . number_format((float) $job->estimated_cost, 2) : 'Pending Quote' }}
                    </div>
                </div>
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Completed Date</div>
                    <div class="text-sm text-slate-800 mt-1">
                        {{ $job->completed_at ? $job->completed_at->format('Y-m-d') : 'In Progress' }}
                    </div>
                </div>
            </div>

            @if($job->diagnostic_notes)
            <div class="border border-amber-200 bg-amber-50/50 rounded-xl p-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-amber-800 mb-1.5">Technician Diagnostic Notes</div>
                <p class="text-sm text-slate-800 whitespace-pre-line leading-relaxed">{{ $job->diagnostic_notes }}</p>
            </div>
            @endif

            <!-- Warranty & Tracking Footer -->
            <div class="border-t border-slate-200 pt-5 flex flex-col sm:flex-row justify-between gap-4 text-xs text-slate-600">
                <div class="space-y-1 max-w-md">
                    <div class="font-bold text-slate-800 uppercase tracking-wider">Terms and Warranty Summary</div>
                    <p>90-day component and workmanship warranty on replaced parts. Track repair progress live online at <span class="font-mono text-slate-900">{{ route('vfd-repair') }}</span> using ticket <span class="font-mono font-bold">{{ $job->job_id }}</span>.</p>
                </div>
                <div class="sm:text-right flex flex-col justify-end">
                    <div class="w-44 border-b border-slate-400 h-8 sm:ml-auto"></div>
                    <div class="text-[11px] text-slate-500 mt-1">Authorized Technician Signature</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
