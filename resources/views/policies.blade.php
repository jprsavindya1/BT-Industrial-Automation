@extends('layouts.app')

@section('title', 'Warranty and Policies | BT Industrial Automation')
@section('meta_description', 'Review BT Industrial Automation Sri Lanka warranty terms for VFD and inverter repairs, automation hardware return policies, and customer privacy standards.')

@section('content')
<div class="pt-28 pb-20 min-h-screen bg-slate-950 text-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-gold/10 border border-brand-gold/30 text-brand-gold text-[11px] font-semibold uppercase tracking-widest mb-4">
                Service Standards and Terms
            </span>
            <h1 class="text-3xl sm:text-4xl font-serif font-bold text-white tracking-wide">
                Warranty and <span class="text-brand-gold italic">Service Policies</span>
            </h1>
            <p class="text-slate-400 text-sm sm:text-base mt-3 leading-relaxed">
                Clear, transparent service terms covering component sales, certified VFD and inverter diagnostics, and customer engineering privacy at BT Industrial Automation.
            </p>
        </div>

        <div class="space-y-6">
            <!-- Section 1: 90-Day Repair Warranty -->
            <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-brand-gold/10 border border-brand-gold/25 text-brand-gold flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">1. 90-Day VFD and Inverter Repair Warranty</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Applies to component-level repairs completed and bench load-tested at our lab.</p>
                    </div>
                </div>
                <div class="space-y-3 text-sm text-slate-300 leading-relaxed">
                    <p>
                        All Variable Frequency Drives (VFDs), Solar Hybrid Inverters, and Servo Drives repaired by BT Industrial Automation carry a <strong class="text-white">90-day warranty</strong> on replaced components (such as IGBT power modules, gate drivers, DC bus capacitors, and SMPS sections) and workmanship.
                    </p>
                    <ul class="list-disc pl-5 space-y-1.5 text-slate-400">
                        <li>Warranty coverage begins from the date the unit is marked Ready / Completed on your <span class="text-amber-400 font-mono text-xs">BT-REP</span> ticket.</li>
                        <li>Warranty does not cover external damage caused after collection by lightning/power surges, moisture or conductive dust ingress, incorrect input/motor wiring, or broken service seals.</li>
                        <li>Diagnostic evaluation quotes are provided upfront before replacement parts are ordered or installed.</li>
                    </ul>
                </div>
            </section>

            <!-- Section 2: Component Warranty & Returns -->
            <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">2. Industrial Hardware Warranty and Returns</h2>
                        <p class="text-xs text-slate-400 mt-0.5">PLCs, HMIs, Industrial Sensors, VFDs, and Control Gear.</p>
                    </div>
                </div>
                <div class="space-y-3 text-sm text-slate-300 leading-relaxed">
                    <ul class="list-disc pl-5 space-y-1.5 text-slate-400">
                        <li><strong class="text-slate-200">In-Stock Components:</strong> Checked prior to dispatch. Any Dead-On-Arrival (DOA) or factory defect must be reported within 7 calendar days of receipt in original ESD-safe packaging.</li>
                        <li><strong class="text-slate-200">Electrical Over-Stress Exclusion:</strong> PLCs, sensors, and drives damaged by over-voltage, short circuits on outputs, or reverse polarity wiring are excluded from replacement claims.</li>
                        <li><strong class="text-slate-200">Pre-Order Hardware:</strong> Quoted lead times typically range from 7 to 14 business days depending on brand and air-freight schedules.</li>
                    </ul>
                </div>
            </section>

            <!-- Section 3: Privacy & Biometric Data -->
            <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-500/25 text-sky-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">3. Privacy and Ticket Confidentiality</h2>
                        <p class="text-xs text-slate-400 mt-0.5">How we protect customer inquiries, contact records, and repair telemetry.</p>
                    </div>
                </div>
                <div class="space-y-3 text-sm text-slate-300 leading-relaxed">
                    <ul class="list-disc pl-5 space-y-1.5 text-slate-400">
                        <li>Customer phone numbers, plant locations, and quotation requests are never published or shared with third parties.</li>
                        <li>The public Repair Status Tracker only displays the ticket code, device model, diagnostic notes, and repair stage.</li>
                        <li>For support on any active warranty claim or order inquiry, contact our engineering team directly via <a href="{{ route('contact') }}" class="text-brand-gold hover:underline">Contact Us</a>.</li>
                    </ul>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
