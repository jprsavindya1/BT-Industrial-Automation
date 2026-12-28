@extends('layouts.app')

@section('title', 'VFD and Inverter Repair | BT Industrial Automation')
@section('meta_title', 'VFD and Inverter Repair and Diagnostics | BT Industrial Automation Sri Lanka')
@section('meta_description', 'Professional component-level repair, IGBT replacement, and full load testing for industrial VFDs and solar hybrid inverters across Sri Lanka.')

@section('content')
<div class="bg-[#0a101d] text-slate-100">

    <!-- Hero Section + Services Grid + 4-Step Process -->
    <section class="relative pt-14 pb-16 overflow-hidden border-b border-slate-800/80">
        <div class="absolute inset-0 bg-dot-grid opacity-30 pointer-events-none"></div>
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[540px] h-[260px] bg-amber-500/10 blur-[110px] rounded-full pointer-events-none"></div>

        <div class="container mx-auto px-4 relative z-10">
            <!-- Hero Header -->
            <div class="max-w-3xl mx-auto text-center">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/35 text-amber-400 text-[11px] font-semibold tracking-[0.14em] uppercase mb-6">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                    </svg>
                    CERTIFIED REPAIR AND DIAGNOSTICS CENTER
                </span>

                <h1 class="text-3xl sm:text-5xl md:text-6xl font-serif font-bold tracking-tight text-white leading-tight mb-5">
                    VFD and Inverter Repair<br class="hidden sm:inline">
                    <span class="text-amber-400">and Diagnostics</span>
                </h1>

                <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto mb-6">
                    Professional component-level repair, IGBT replacement, and full load testing for industrial VFDs and solar hybrid inverters across Sri Lanka.
                </p>

                <!-- Inline Trust Row -->
                <div class="flex flex-wrap items-center justify-center gap-x-4 sm:gap-x-5 gap-y-2 text-xs sm:text-sm text-slate-300 mb-8">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        All Major Brands
                    </span>
                    <span class="text-slate-600 hidden sm:inline">&bull;</span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span id="hero-device-type-count">{{ $deviceTypeCount }} Supported Device {{ \Illuminate\Support\Str::plural('Type', $deviceTypeCount) }}</span>
                    </span>
                    <span class="text-slate-600 hidden sm:inline">&bull;</span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Full Load Testing
                    </span>
                    <span class="text-slate-600 hidden sm:inline">&bull;</span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        90-Day Repair Warranty
                    </span>
                </div>

                <!-- Hero CTAs -->
                <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center gap-3 sm:gap-4 max-w-sm sm:max-w-none mx-auto">
                    <a href="#repair-request-card"
                       class="w-full sm:w-auto px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm transition-all duration-300 shadow-lg shadow-amber-500/20 hover:-translate-y-0.5 inline-flex items-center justify-center gap-2">
                        Request a Repair <span>&rarr;</span>
                    </a>
                    <a href="#track-repair-card"
                       class="w-full sm:w-auto px-6 py-3 rounded-xl bg-[#111827] hover:bg-slate-800 border border-slate-700 hover:border-amber-500/60 text-slate-100 font-semibold text-sm transition-all duration-300 text-center">
                        Track Repair Status
                    </a>
                </div>
            </div>

            <!-- Supported Equipment Types Badge Strip -->
            <div class="mt-12 bg-[#111827]/80 border border-[#1e293b] rounded-2xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3 shrink-0">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">Supported Equipment Types</span>
                    <span id="supported-types-counter" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/15 border border-amber-500/35 text-amber-400">
                        {{ $deviceTypeCount }} Device {{ \Illuminate\Support\Str::plural('Type', $deviceTypeCount) }}
                    </span>
                </div>
                <div id="supported-types-badges" class="flex flex-wrap items-center gap-2">
                    @foreach($deviceTypes as $dt)
                        <span class="px-3 py-1 rounded-lg bg-[#0a101d] border border-[#1e293b] text-xs font-medium text-slate-200 inline-flex items-center gap-1.5"
                              @if($dt->description) title="{{ $dt->description }}" @endif>
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            {{ $dt->name }}
                        </span>
                    @endforeach
                </div>
            </div>

            <!-- 4-Column Services Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-6">
                <!-- Service 1 -->
                <div class="bg-[#111827]/90 border border-[#1e293b] hover:border-amber-500/50 rounded-2xl p-6 transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center text-amber-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-white font-semibold text-base mb-2">IGBT and Power Module</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Gate driver testing, module replacement, thermal compound re-application, and power stage calibration.
                    </p>
                </div>

                <!-- Service 2 -->
                <div class="bg-[#111827]/90 border border-[#1e293b] hover:border-amber-500/50 rounded-2xl p-6 transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center text-amber-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <h3 class="text-white font-semibold text-base mb-2">Control PCB Repair</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Microcontroller diagnostics, SMD component reflow, logic circuit troubleshooting, and firmware validation.
                    </p>
                </div>

                <!-- Service 3 -->
                <div class="bg-[#111827]/90 border border-[#1e293b] hover:border-amber-500/50 rounded-2xl p-6 transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center text-amber-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-white font-semibold text-base mb-2">Capacitor and Cooling</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        DC bus capacitor bank testing and replacement, fan overhaul, and thermal management restoration.
                    </p>
                </div>

                <!-- Service 4 -->
                <div class="bg-[#111827]/90 border border-[#1e293b] hover:border-amber-500/50 rounded-2xl p-6 transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center text-amber-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-white font-semibold text-base mb-2">Solar Hybrid Inverters</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Hybrid and grid-tied inverter diagnostics, MPPT board repair, switching circuit service, and load bank test.
                    </p>
                </div>
            </div>

            <!-- 4-Step Repair Process Bar -->
            <div class="mt-6 bg-[#111827]/90 border border-[#1e293b] rounded-2xl p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-amber-400 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-semibold">1. Inspection</h4>
                        <p class="text-slate-400 text-xs mt-0.5">Diagnostic teardown and fault isolation</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-amber-400 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-semibold">2. Quote</h4>
                        <p class="text-slate-400 text-xs mt-0.5">Transparent cost breakdown and parts list</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-amber-400 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-semibold">3. Component Repair</h4>
                        <p class="text-slate-400 text-xs mt-0.5">Expert micro-soldering and replacement</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-amber-400 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-semibold">4. Load Test</h4>
                        <p class="text-slate-400 text-xs mt-0.5">Full dynamic testing on test bench</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Completed Repairs Section -->
    <section id="completed-repairs" class="py-10 md:py-14 border-b border-slate-800/80 overflow-hidden">
        <div class="container mx-auto px-4">
            <!-- Header Row: Title + Count Pill on Left, Filter Pills + View All on Right -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 md:gap-5 mb-5 md:mb-8">
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-amber-400 block mb-1.5">RECENT COMPLETED REPAIRS</span>
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-white">Recent Completed Repairs</h2>
                        <span id="completed-total-pill" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-500/15 border border-amber-500/35 text-amber-400">
                            {{ $completedTotalCount }} Total
                        </span>
                    </div>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1">A few of our latest successful diagnostics and repairs from our Horana workshop</p>
                </div>

                <div class="flex flex-col md:flex-row md:items-center gap-2.5 w-full lg:w-auto">
                    <!-- Dynamic Device Type Filter Pills (1 horizontal scrollable row on mobile) -->
                    <div id="completed-filter-pills" class="flex items-center gap-2 flex-nowrap overflow-x-auto no-scrollbar pb-1 w-full md:w-auto md:flex-wrap md:pb-0">
                        <button type="button" data-repair-filter="All"
                                class="repair-filter-pill shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold md:font-semibold transition-all duration-200 cursor-pointer bg-[#f59e0b] text-slate-950 border border-[#f59e0b] md:bg-amber-500/15 md:border-amber-500/60 md:text-amber-400">
                            All
                        </button>
                        @foreach($deviceTypes as $dt)
                            <button type="button" data-repair-filter="{{ $dt->name }}"
                                    class="repair-filter-pill shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 cursor-pointer bg-[#111827] border border-[#1e293b] text-slate-300 hover:border-slate-500 hover:text-white">
                                {{ $dt->name }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Desktop View All Button (Mobile uses full-width CTA below carousel) -->
                    <button type="button" id="btn-view-all-repairs"
                            class="hidden md:inline-flex px-3.5 py-1.5 rounded-full bg-[#111827] hover:bg-slate-800 border border-[#1e293b] hover:border-amber-500/60 text-amber-400 hover:text-amber-300 text-xs font-semibold transition-all duration-200 items-center gap-1.5 cursor-pointer shrink-0">
                        <span>View All ({{ $completedTotalCount }})</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>

            <!-- Conditional Display Container -->
            <div id="completed-repairs-display">
                <!-- Mobile View (< 768px): Single-Card Touch Swipe Carousel + Controls + Full-Width CTA -->
                <div class="block md:hidden mobile-completed-wrapper">
                    @if($completedRepairs->isEmpty())
                        <div class="bg-[#111827]/70 border border-[#1e293b] rounded-2xl p-6 text-center">
                            <p class="text-slate-400 text-xs">Completed and featured workshop repairs will appear here as soon as our technicians publish them.</p>
                        </div>
                    @else
                        <div id="mobile-repairs-carousel" class="flex flex-nowrap overflow-x-auto snap-x snap-mandatory gap-3 pb-2 scroll-smooth no-scrollbar">
                            @foreach($completedRepairs as $rep)
                                @include('partials.completed-repair-card', [
                                    'repair' => $rep,
                                    'isMobileSlide' => true,
                                    'isActiveSlide' => $loop->first,
                                ])
                            @endforeach
                        </div>

                        <!-- Slider Control Bar -->
                        <div id="mobile-carousel-controls" class="mt-3 flex items-center justify-between gap-3">
                            <button type="button" id="mobile-carousel-prev" disabled
                                    class="w-9 h-9 rounded-full bg-[#111827] border border-[#1e293b] text-slate-200 hover:border-amber-500/60 disabled:opacity-35 disabled:pointer-events-none flex items-center justify-center transition-all cursor-pointer shrink-0"
                                    aria-label="Previous completed repair">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>

                            <div class="flex items-center gap-2.5 min-w-0">
                                <div id="mobile-carousel-dots" class="flex items-center gap-1.5 overflow-hidden">
                                    @foreach($completedRepairs as $idx => $rep)
                                        @if($idx < 8)
                                            <button type="button" data-slide-dot="{{ $idx }}"
                                                    class="h-1.5 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-5 bg-[#f59e0b]' : 'w-1.5 bg-slate-600' }}"
                                                    aria-label="Go to slide {{ $idx + 1 }}"></button>
                                        @endif
                                    @endforeach
                                </div>
                                <span id="mobile-carousel-counter" class="text-[11px] font-mono text-slate-400 shrink-0">
                                    1 / {{ $completedRepairs->count() }}
                                </span>
                            </div>

                            <button type="button" id="mobile-carousel-next" {{ $completedRepairs->count() <= 1 ? 'disabled' : '' }}
                                    class="w-9 h-9 rounded-full bg-[#111827] border border-[#1e293b] text-slate-200 hover:border-amber-500/60 disabled:opacity-35 disabled:pointer-events-none flex items-center justify-center transition-all cursor-pointer shrink-0"
                                    aria-label="Next completed repair">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    @endif

                    <button type="button" id="btn-view-all-repairs-mobile"
                            class="w-full mt-4 py-2.5 px-4 rounded-xl bg-[#111827] hover:bg-slate-800 border border-amber-500/50 hover:border-amber-400 text-amber-400 text-xs font-semibold flex items-center justify-center gap-2 transition-all cursor-pointer">
                        <span>View All Completed Repairs ({{ $completedTotalCount }})</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                <!-- Desktop View (>= 768px): Unchanged <= 8 static 4-col grid | > 8 fixed 2-row marquee -->
                <div class="hidden md:block desktop-completed-wrapper">
                    @if($completedRepairs->isEmpty())
                        <div class="bg-[#111827]/70 border border-[#1e293b] rounded-2xl p-8 text-center">
                            <p class="text-slate-400 text-sm">Completed and featured workshop repairs will appear here as soon as our technicians publish them.</p>
                        </div>
                    @elseif($completedRepairs->count() <= 8)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach($completedRepairs as $rep)
                                @include('partials.completed-repair-card', ['repair' => $rep, 'isMarquee' => false])
                            @endforeach
                        </div>
                    @else
                        @php
                            $row1Base = $completedRepairs->values()->filter(fn ($item, $idx) => $idx % 2 === 0)->values();
                            $row2Base = $completedRepairs->values()->filter(fn ($item, $idx) => $idx % 2 === 1)->values();
                            $row1Half = collect();
                            while ($row1Half->count() < 6 && $row1Base->isNotEmpty()) {
                                $row1Half = $row1Half->concat($row1Base);
                            }
                            $row2Half = collect();
                            while ($row2Half->count() < 6 && $row2Base->isNotEmpty()) {
                                $row2Half = $row2Half->concat($row2Base);
                            }
                        @endphp
                        <div class="space-y-4 relative">
                            <!-- Left & Right #0a101d Edge Fade Overlays -->
                            <div class="pointer-events-none absolute inset-y-0 left-0 w-10 sm:w-16 bg-gradient-to-r from-[#0a101d] to-transparent z-10"></div>
                            <div class="pointer-events-none absolute inset-y-0 right-0 w-10 sm:w-16 bg-gradient-to-l from-[#0a101d] to-transparent z-10"></div>

                            <!-- Row 1: Scrolls Left -->
                            <div class="testimonials-marquee-row">
                                <div class="testimonials-track-left">
                                    @for($pass = 0; $pass < 2; $pass++)
                                        @foreach($row1Half as $rep)
                                            @include('partials.completed-repair-card', ['repair' => $rep, 'isMarquee' => true])
                                        @endforeach
                                    @endfor
                                </div>
                            </div>

                            <!-- Row 2: Scrolls Right -->
                            <div class="testimonials-marquee-row">
                                <div class="testimonials-track-right">
                                    @for($pass = 0; $pass < 2; $pass++)
                                        @foreach($row2Half as $rep)
                                            @include('partials.completed-repair-card', ['repair' => $rep, 'isMarquee' => true])
                                        @endforeach
                                    @endfor
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- View All Completed Repairs Modal -->
    <div id="view-all-repairs-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="view-all-modal-title">
        <div id="view-all-modal-panel" class="bg-[#0f172a] border border-[#1e293b] rounded-2xl max-w-6xl w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-[#1e293b] flex items-center justify-between gap-4 shrink-0 bg-[#111827]">
                <div>
                    <div class="flex items-center gap-3">
                        <h3 id="view-all-modal-title" class="text-xl font-serif font-bold text-white">All Completed Repairs</h3>
                        <span id="modal-total-badge" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-500/15 border border-amber-500/35 text-amber-400">
                            {{ $completedTotalCount }} Total
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Browse all verified workshop diagnostics and dispatched equipment</p>
                </div>
                <button type="button" id="btn-close-view-all" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors cursor-pointer" aria-label="Close modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Search & Device Type Filters inside Modal -->
            <div class="px-6 py-4 border-b border-[#1e293b] flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 shrink-0 bg-[#0a101d]/70">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" id="modal-repairs-search" placeholder="Search by brand, model, or fault..."
                           class="w-full bg-[#111827] border border-[#1e293b] rounded-xl pl-10 pr-4 py-2 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-500 transition-colors">
                </div>

                <div id="modal-repairs-filters" class="flex flex-wrap items-center gap-1.5">
                    <button type="button" data-modal-filter="All"
                            class="modal-filter-pill px-3 py-1.5 rounded-full text-xs font-semibold transition-all cursor-pointer bg-amber-500/15 border border-amber-500/60 text-amber-400">
                        All
                    </button>
                    @foreach($deviceTypes as $dt)
                        <button type="button" data-modal-filter="{{ $dt->name }}"
                                class="modal-filter-pill px-3 py-1.5 rounded-full text-xs font-semibold transition-all cursor-pointer bg-[#111827] border border-[#1e293b] text-slate-300 hover:border-slate-500 hover:text-white">
                            {{ $dt->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Modal Body (Grid) -->
            <div class="p-6 overflow-y-auto flex-1">
                <div id="modal-repairs-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Loaded via JS -->
                </div>
            </div>

            <!-- Modal Pagination Footer -->
            <div class="px-6 py-4 border-t border-[#1e293b] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400 shrink-0 bg-[#111827]">
                <span id="modal-pagination-info" class="font-mono">Showing 0 of 0 repairs</span>
                <div id="modal-pagination-buttons" class="flex items-center gap-1.5"></div>
            </div>
        </div>
    </div>

    <!-- Interactive 2-Column Section: Track Your Repair Status & Submit Repair Request -->
    <section class="py-16">
        <div class="container mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

            <!-- Left Card: Track Your Repair Status -->
            <div id="track-repair-card" class="bg-[#111827] border border-[#1e293b] rounded-2xl p-6 sm:p-8 scroll-mt-24">
                <h3 class="text-xl font-serif font-bold text-white mb-1">Track Your Repair Status</h3>
                <p class="text-slate-400 text-xs sm:text-sm mb-6">Enter your ticket number to view live repair progress</p>

                <form id="track-repair-form" class="mb-6">
                    <label for="track_job_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Repair Ticket ID</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" id="track_job_id" name="job_id" placeholder="e.g. BT-REP-1042" required
                               class="flex-1 bg-slate-900 border border-brand-blue-light/50 rounded-lg px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors duration-300 uppercase">
                        <button type="submit" id="track-submit-btn"
                                class="px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm transition-all duration-300 shrink-0 cursor-pointer">
                            Check Status
                        </button>
                    </div>
                </form>

                <!-- Error Alert -->
                <div id="track-error-box" class="hidden bg-rose-950/40 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-xl text-xs sm:text-sm mb-6"></div>

                <!-- 4-Step Visual Progress Stepper -->
                <div class="py-4 px-1 sm:px-2">
                    <div class="relative flex items-start justify-between">
                        <!-- Connector Background Line -->
                        <div class="absolute top-3.5 left-[10%] right-[10%] h-0.5 bg-slate-700/80 z-0"></div>
                        <!-- Active Progress Line -->
                        <div id="stepper-progress-bar" class="absolute top-3.5 left-[10%] h-0.5 bg-amber-500 z-0 transition-all duration-500" style="width: 0%;"></div>

                        @foreach(['Received', 'Diagnosing', 'In Repair', 'Ready'] as $idx => $stepLabel)
                            <div class="relative z-10 flex flex-col items-center w-1/4 text-center px-0.5" data-step-index="{{ $idx }}">
                                <div class="step-circle w-7 h-7 rounded-full border-2 border-slate-700 bg-[#111827] flex items-center justify-center text-slate-500 transition-all duration-300">
                                    <svg class="w-3.5 h-3.5 hidden step-check" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="w-2 h-2 rounded-full bg-current step-dot"></span>
                                </div>
                                <span class="step-label text-[10px] sm:text-xs leading-tight font-medium text-slate-400 mt-2.5">{{ $stepLabel }}</span>
                                <span class="step-badge hidden mt-1 px-1.5 sm:px-2 py-0.5 rounded bg-amber-500/15 border border-amber-500/30 text-amber-400 text-[9px] sm:text-[10px] font-semibold">Active</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Live Ticket Details Result -->
                <div id="track-result-details" class="hidden mt-5 bg-slate-950/60 border border-slate-800 rounded-xl p-4 space-y-2.5 text-xs sm:text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-800 pb-2.5">
                        <div class="min-w-0">
                            <span class="text-slate-500 text-[11px] uppercase tracking-wider block">Device / Model</span>
                            <span id="track-res-model" class="text-white font-semibold break-words"></span>
                            <span id="track-res-type" class="ml-1.5 px-2 py-0.5 rounded bg-amber-500/10 border border-amber-500/30 text-amber-400 text-[10px] font-bold uppercase inline-block mt-1 sm:mt-0"></span>
                        </div>
                        <span id="track-res-status-pill" class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase shrink-0"></span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-slate-400">Estimated Cost:</span>
                        <span id="track-res-cost" class="text-amber-400 font-semibold">Pending Quote</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Technician Diagnostic Notes:</span>
                        <p id="track-res-notes" class="text-slate-200 bg-[#111827] border border-slate-800 rounded-lg p-3 text-xs leading-relaxed">Awaiting initial workshop inspection.</p>
                    </div>
                    <div class="text-[11px] text-slate-500 text-right">
                        Last updated: <span id="track-res-updated"></span>
                    </div>
                </div>

                <p id="track-helper-text" class="text-slate-500 text-xs mt-4">
                    Enter your Ticket ID (e.g. BT-REP-1001) to view live technician status, diagnostic notes, and dispatch details.
                </p>
            </div>

            <!-- Right Card: Submit Repair Request -->
            <div id="repair-request-card" class="bg-[#111827] border border-[#1e293b] rounded-2xl p-6 sm:p-8 scroll-mt-24">
                <h3 class="text-xl font-serif font-bold text-white mb-1">Submit Repair Request</h3>
                <p class="text-slate-400 text-xs sm:text-sm mb-6">Tell us about your faulty unit for a quick diagnostic estimate</p>

                <!-- Confirmation Box on Success -->
                <div id="repair-submit-success" class="hidden bg-emerald-950/40 border border-emerald-500/40 text-emerald-200 p-4 sm:p-5 rounded-xl mb-6">
                    <div class="flex flex-col sm:flex-row items-start sm:justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs uppercase tracking-wider text-emerald-400 font-bold mb-1">Repair Request Confirmed</p>
                            <p class="text-sm text-slate-200">Your Repair Ticket ID is:</p>
                            <p id="generated-ticket-id" class="text-xl sm:text-2xl font-mono font-bold text-amber-400 mt-1 tracking-wide break-all"></p>
                        </div>
                        <div class="flex sm:flex-col gap-2 w-full sm:w-auto shrink-0">
                            <button type="button" id="copy-ticket-btn" class="flex-1 sm:flex-initial px-3 py-2 sm:py-1.5 rounded-lg bg-slate-900 border border-slate-700 hover:border-amber-500 text-xs font-semibold text-white cursor-pointer">
                                Copy ID
                            </button>
                            <button type="button" id="track-now-btn" class="flex-1 sm:flex-initial px-3 py-2 sm:py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-xs font-bold text-slate-950 cursor-pointer">
                                Track Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Validation Error Box -->
                <div id="repair-submit-errors" class="hidden bg-rose-950/40 border border-rose-500/40 text-rose-300 px-5 py-4 rounded-xl text-xs sm:text-sm mb-6"></div>

                <form id="repair-request-form" action="{{ route('api.repairs.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="client_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Full Name *</label>
                            <input type="text" id="client_name" name="client_name" placeholder="Enter your full name" required
                                   class="w-full bg-slate-900 border border-brand-blue-light/50 rounded-lg px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors duration-300">
                        </div>
                        <div>
                            <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Phone / WhatsApp *</label>
                            <input type="tel" id="phone" name="phone" placeholder="e.g. +94 70 385 0140" required
                                   class="w-full bg-slate-900 border border-brand-blue-light/50 rounded-lg px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors duration-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="device_type_ui_trigger" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Device Type *</label>
                            <div id="device-type-dropdown-wrapper" class="relative w-full">
                                <select id="device_type" name="device_type" required tabindex="-1" aria-hidden="true"
                                        class="opacity-0 pointer-events-none absolute inset-0 w-full h-full">
                                    @foreach($deviceTypes as $dt)
                                        <option value="{{ $dt->name }}">{{ $dt->name }}</option>
                                    @endforeach
                                    <option value="Other">Other</option>
                                </select>
                                <button type="button" id="device_type_ui_trigger"
                                        aria-haspopup="listbox" aria-expanded="false"
                                        class="w-full flex items-center justify-between gap-2 bg-slate-900 hover:bg-slate-900/90 border border-brand-blue-light/50 hover:border-amber-500/60 rounded-lg px-4 py-2.5 text-sm text-slate-100 text-left focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all duration-300 cursor-pointer">
                                    <span id="device_type_ui_label" class="truncate font-medium">{{ $deviceTypes->first()?->name ?? 'Other' }}</span>
                                    <svg id="device_type_ui_chevron" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="brand_model" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Brand and Model *</label>
                            <input type="text" id="brand_model" name="brand_model" placeholder="e.g. Delta VFD-M / Danfoss FC-302" required
                                   class="w-full bg-slate-900 border border-brand-blue-light/50 rounded-lg px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors duration-300">
                        </div>
                    </div>

                    <!-- Custom Device Type Input (revealed when 'Other' is selected) -->
                    <div id="custom-device-type-wrapper" class="hidden transition-all duration-300">
                        <label for="custom_device_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Specify Your Device Type</label>
                        <input type="text" id="custom_device_type" name="custom_device_type" placeholder="e.g. Soft Starter, Industrial UPS, PLC Power Module"
                               class="w-full bg-slate-900 border border-brand-blue-light/50 rounded-lg px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors duration-300">
                    </div>

                    <div>
                        <label for="power_rating" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Power Rating (kW)</label>
                        <input type="text" id="power_rating" name="power_rating" placeholder="e.g. 7.5kW, 15kW, 30kW"
                               class="w-full sm:w-1/2 bg-slate-900 border border-brand-blue-light/50 rounded-lg px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors duration-300">
                    </div>

                    <div>
                        <label for="fault_description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Fault Description *</label>
                        <textarea id="fault_description" name="fault_description" rows="3" placeholder="Describe the fault, error code, or symptoms..." required
                                  class="w-full bg-slate-900 border border-brand-blue-light/50 rounded-lg px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors duration-300"></textarea>
                    </div>

                    <button type="submit" id="repair-submit-btn"
                            class="w-full py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-xl text-sm transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg shadow-amber-500/15 cursor-pointer">
                        Submit Repair Request
                    </button>

                    <p class="text-center text-[11px] text-slate-500 mt-2">
                        Our Horana team will contact you within 2 hours with an assessment.
                    </p>
                </form>
            </div>

        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const trackForm = document.getElementById('track-repair-form');
    const trackInput = document.getElementById('track_job_id');
    const trackError = document.getElementById('track-error-box');
    const trackDetails = document.getElementById('track-result-details');
    const progressBar = document.getElementById('stepper-progress-bar');
    const stepItems = document.querySelectorAll('[data-step-index]');

    const statusToStep = {
        'Pending': 0,
        'Diagnosing': 1,
        'In Repair': 2,
        'Ready': 3,
        'Completed': 4
    };

    const statusColors = {
        'Pending': 'bg-slate-800 text-slate-300 border border-slate-700',
        'Diagnosing': 'bg-blue-950/70 text-blue-300 border border-blue-500/40',
        'In Repair': 'bg-amber-950/70 text-amber-300 border border-amber-500/40',
        'Ready': 'bg-green-950/70 text-green-300 border border-green-500/40',
        'Completed': 'bg-emerald-950/70 text-emerald-300 border border-emerald-500/40'
    };

    function renderStepper(status) {
        const activeIdx = statusToStep[status] ?? 0;
        const clampedForBar = Math.min(activeIdx, 3);
        progressBar.style.width = (clampedForBar * 26.6) + '%';

        stepItems.forEach((el, idx) => {
            const circle = el.querySelector('.step-circle');
            const check = el.querySelector('.step-check');
            const dot = el.querySelector('.step-dot');
            const label = el.querySelector('.step-label');
            const badge = el.querySelector('.step-badge');

            circle.className = 'step-circle w-7 h-7 rounded-full border-2 flex items-center justify-center transition-all duration-300';
            label.className = 'step-label text-xs font-medium mt-2.5';
            badge.classList.add('hidden');
            check.classList.add('hidden');
            dot.classList.remove('hidden');

            if (idx < activeIdx || (status === 'Completed' && idx === 3)) {
                circle.classList.add('border-amber-500', 'bg-amber-500', 'text-slate-950');
                check.classList.remove('hidden');
                dot.classList.add('hidden');
                label.classList.add('text-white');
            } else if (idx === activeIdx) {
                circle.classList.add('border-amber-500', 'bg-amber-500/20', 'text-amber-400', 'shadow-[0_0_15px_rgba(245,158,11,0.45)]');
                label.classList.add('text-white', 'font-semibold');
                badge.classList.remove('hidden');
            } else {
                circle.classList.add('border-slate-700', 'bg-[#111827]', 'text-slate-500');
                label.classList.add('text-slate-400');
            }
        });
    }

    async function checkRepairStatus(ticketId) {
        const cleanId = ticketId.trim().toUpperCase();
        if (!cleanId) return;

        trackError.classList.add('hidden');
        try {
            const res = await fetch(`{{ url('/api/repairs/track') }}/${encodeURIComponent(cleanId)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();

            if (!res.ok) {
                trackDetails.classList.add('hidden');
                trackError.textContent = data.message || 'Repair ticket not found.';
                trackError.classList.remove('hidden');
                renderStepper('Pending');
                return;
            }

            renderStepper(data.status);

            document.getElementById('track-res-model').textContent = data.brandModel + (data.powerRating ? ` (${data.powerRating})` : '');
            document.getElementById('track-res-type').textContent = (data.deviceType === 'Other' && data.customDeviceType)
                ? `Other — ${data.customDeviceType}`
                : data.deviceType;
            const statusPill = document.getElementById('track-res-status-pill');
            statusPill.textContent = data.status;
            statusPill.className = 'px-2.5 py-1 rounded-full text-[11px] font-bold uppercase ' + (statusColors[data.status] || statusColors['Pending']);

            document.getElementById('track-res-cost').textContent = data.estimatedCost !== null
                ? 'LKR ' + Number(data.estimatedCost).toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 2 })
                : 'Pending Quote';

            document.getElementById('track-res-notes').textContent = data.diagnosticNotes || 'Awaiting initial workshop inspection.';
            document.getElementById('track-res-updated').textContent = data.updatedAtHuman || 'Just now';

            trackDetails.classList.remove('hidden');
        } catch (err) {
            trackError.textContent = 'Unable to check status right now. Please try again.';
            trackError.classList.remove('hidden');
        }
    }

    if (trackForm) {
        trackForm.addEventListener('submit', function (e) {
            e.preventDefault();
            checkRepairStatus(trackInput.value);
        });
    }

    // Custom Device Type Reveal & Dark UI Dropdown when 'Other' is selected
    const deviceTypeSelect = document.getElementById('device_type');
    const customTypeWrapper = document.getElementById('custom-device-type-wrapper');
    const customTypeInput = document.getElementById('custom_device_type');
    const dtTrigger = document.getElementById('device_type_ui_trigger');
    const dtLabel = document.getElementById('device_type_ui_label');
    const dtChevron = document.getElementById('device_type_ui_chevron');
    let dtMenu = null;
    let dtIsOpen = false;

    function syncCustomDeviceInput() {
        if (!deviceTypeSelect || !customTypeWrapper) return;
        if (deviceTypeSelect.value === 'Other') {
            customTypeWrapper.classList.remove('hidden');
        } else {
            customTypeWrapper.classList.add('hidden');
            if (customTypeInput) customTypeInput.value = '';
        }
    }

    function closeDeviceTypeMenu() {
        if (!dtIsOpen || !dtMenu || !dtTrigger || !dtChevron) return;
        dtMenu.classList.add('hidden');
        dtTrigger.setAttribute('aria-expanded', 'false');
        dtTrigger.classList.remove('border-brand-gold', 'ring-1', 'ring-brand-gold');
        dtChevron.classList.remove('rotate-180', 'text-amber-400');
        dtIsOpen = false;
    }

    function renderDeviceTypeMenu() {
        if (!deviceTypeSelect || !dtLabel) return;
        const selectedOpt = deviceTypeSelect.options[deviceTypeSelect.selectedIndex];
        dtLabel.textContent = selectedOpt ? selectedOpt.textContent.trim() : 'Select device type';

        if (!dtMenu) return;
        dtMenu.innerHTML = '';

        Array.from(deviceTypeSelect.options).forEach((opt) => {
            const item = document.createElement('button');
            item.type = 'button';
            item.setAttribute('role', 'option');
            item.setAttribute('data-value', opt.value);
            const isSelected = opt.value === deviceTypeSelect.value && !opt.disabled;
            item.setAttribute('aria-selected', isSelected ? 'true' : 'false');

            if (isSelected) {
                item.className = 'w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-sm bg-amber-500/15 text-amber-400 font-semibold text-left cursor-pointer transition-colors';
            } else {
                item.className = 'w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-sm text-slate-200 hover:bg-slate-800/90 hover:text-amber-300 text-left cursor-pointer transition-colors';
            }

            const textSpan = document.createElement('span');
            textSpan.className = 'truncate';
            textSpan.textContent = opt.textContent.trim();
            item.appendChild(textSpan);

            if (isSelected) {
                const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                check.setAttribute('class', 'w-4 h-4 text-amber-400 shrink-0');
                check.setAttribute('fill', 'none');
                check.setAttribute('stroke', 'currentColor');
                check.setAttribute('viewBox', '0 0 24 24');
                check.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>';
                item.appendChild(check);
            }

            item.addEventListener('click', function (e) {
                e.stopPropagation();
                const changed = deviceTypeSelect.value !== opt.value;
                deviceTypeSelect.value = opt.value;
                renderDeviceTypeMenu();
                closeDeviceTypeMenu();
                if (changed) {
                    deviceTypeSelect.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            dtMenu.appendChild(item);
        });
    }

    function openDeviceTypeMenu() {
        if (!dtTrigger || !dtMenu || !dtChevron) return;
        renderDeviceTypeMenu();
        const rect = dtTrigger.getBoundingClientRect();
        const viewportW = window.innerWidth;
        const menuWidth = Math.min(Math.max(rect.width, 180), viewportW - 16);
        const clampedLeft = Math.min(Math.max(8, rect.left), viewportW - menuWidth - 8);

        dtMenu.style.width = menuWidth + 'px';
        dtMenu.style.left = clampedLeft + 'px';
        dtMenu.classList.remove('hidden');

        const menuHeight = Math.min(dtMenu.scrollHeight, 240);
        const spaceBelow = window.innerHeight - rect.bottom;
        if (spaceBelow < menuHeight + 12 && rect.top > menuHeight + 12) {
            dtMenu.style.top = (rect.top - menuHeight - 6) + 'px';
        } else {
            dtMenu.style.top = (rect.bottom + 6) + 'px';
        }

        dtTrigger.setAttribute('aria-expanded', 'true');
        dtTrigger.classList.add('border-brand-gold', 'ring-1', 'ring-brand-gold');
        dtChevron.classList.add('rotate-180', 'text-amber-400');
        dtIsOpen = true;
    }

    if (deviceTypeSelect) {
        if (dtTrigger) {
            dtMenu = document.createElement('div');
            dtMenu.id = 'device_type_ui_menu';
            dtMenu.setAttribute('role', 'listbox');
            dtMenu.className = 'hidden fixed z-[9999] bg-[#0f172a] border border-[#1e293b] rounded-xl shadow-2xl shadow-black/70 p-1.5 max-h-60 overflow-y-auto backdrop-blur-md';
            document.body.appendChild(dtMenu);

            const nativeDtDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
            Object.defineProperty(deviceTypeSelect, 'value', {
                get() {
                    return nativeDtDescriptor.get.call(this);
                },
                set(val) {
                    nativeDtDescriptor.set.call(this, val);
                    renderDeviceTypeMenu();
                }
            });

            dtTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (dtIsOpen) {
                    closeDeviceTypeMenu();
                } else {
                    openDeviceTypeMenu();
                }
            });

            dtTrigger.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeDeviceTypeMenu();
                } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    const opts = Array.from(deviceTypeSelect.options);
                    if (!opts.length) return;
                    const curIdx = opts.findIndex(o => o.value === deviceTypeSelect.value);
                    const nextIdx = e.key === 'ArrowDown'
                        ? (curIdx + 1) % opts.length
                        : (curIdx - 1 + opts.length) % opts.length;
                    deviceTypeSelect.value = opts[nextIdx].value;
                    deviceTypeSelect.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            document.addEventListener('click', function (e) {
                if (dtIsOpen && dtMenu && !dtMenu.contains(e.target) && !dtTrigger.contains(e.target)) {
                    closeDeviceTypeMenu();
                }
            });
            window.addEventListener('resize', closeDeviceTypeMenu);
            window.addEventListener('scroll', function (e) {
                if (dtIsOpen && (!dtMenu || !dtMenu.contains(e.target))) {
                    closeDeviceTypeMenu();
                }
            }, { passive: true });
        }

        deviceTypeSelect.addEventListener('change', function () {
            renderDeviceTypeMenu();
            syncCustomDeviceInput();
        });
        renderDeviceTypeMenu();
        syncCustomDeviceInput();
    }

    // Submit Repair Request Form (AJAX)
    const repairForm = document.getElementById('repair-request-form');
    const submitBtn = document.getElementById('repair-submit-btn');
    const successBox = document.getElementById('repair-submit-success');
    const errorBox = document.getElementById('repair-submit-errors');
    const generatedIdEl = document.getElementById('generated-ticket-id');
    const copyTicketBtn = document.getElementById('copy-ticket-btn');
    const trackNowBtn = document.getElementById('track-now-btn');

    if (repairForm) {
        repairForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            errorBox.classList.add('hidden');
            successBox.classList.add('hidden');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';

            try {
                const formData = new FormData(repairForm);
                const res = await fetch(repairForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });
                const data = await res.json();

                if (!res.ok) {
                    const msgs = data.errors ? Object.values(data.errors).flat() : [data.message || 'Validation error.'];
                    errorBox.innerHTML = '<ul class="list-disc pl-5 space-y-1">' + msgs.map(m => `<li>${m}</li>`).join('') + '</ul>';
                    errorBox.classList.remove('hidden');
                } else {
                    generatedIdEl.textContent = data.jobId;
                    successBox.classList.remove('hidden');
                    repairForm.reset();
                    renderDeviceTypeMenu();
                    syncCustomDeviceInput();
                }
            } catch (err) {
                errorBox.textContent = 'Something went wrong while submitting your request. Please try again.';
                errorBox.classList.remove('hidden');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Repair Request';
            }
        });
    }

    if (copyTicketBtn) {
        copyTicketBtn.addEventListener('click', function () {
            const code = generatedIdEl.textContent.trim();
            if (code && navigator.clipboard) {
                navigator.clipboard.writeText(code);
                copyTicketBtn.textContent = 'Copied!';
                setTimeout(() => { copyTicketBtn.textContent = 'Copy ID'; }, 1800);
            }
        });
    }

    if (trackNowBtn) {
        trackNowBtn.addEventListener('click', function () {
            const code = generatedIdEl.textContent.trim();
            if (code) {
                trackInput.value = code;
                document.getElementById('track-repair-card').scrollIntoView({ behavior: 'smooth' });
                checkRepairStatus(code);
            }
        });
    }

    // =========================================================================
    // Completed Repairs: Mobile Carousel + Desktop Grid/Marquee + View All Modal
    // =========================================================================
    const completedApiUrl = @json(route('api.repairs.completed'));
    const completedDisplay = document.getElementById('completed-repairs-display');
    const filterPills = document.querySelectorAll('.repair-filter-pill');
    let totalCompletedCount = @json($completedTotalCount);

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function buildRepairCardHtml(rep, mode = 'grid', isActive = false) {
        let widthCls = 'w-full';
        let borderCls = 'border-[#1e293b]';
        if (mode === 'marquee') {
            widthCls = 'w-[280px] sm:w-[300px] shrink-0';
        } else if (mode === 'mobile') {
            widthCls = 'w-[85%] min-w-[85%] snap-center shrink-0 mobile-repair-slide';
            if (isActive) {
                borderCls = 'border-amber-500/70 shadow-[0_0_16px_rgba(245,158,11,0.12)]';
            }
        }

        const badgeText = escapeHtml((rep.displayDeviceType || rep.deviceType || '').toUpperCase());
        const modelText = escapeHtml(rep.brandModel || '');
        const faultText = escapeHtml(rep.faultDescription || '');
        const completedText = escapeHtml(rep.completedAt || '');

        return `
            <div class="repair-showcase-card bg-[#111827] border ${borderCls} hover:border-[#f59e0b] hover:shadow-[0_0_20px_rgba(245,158,11,0.2)] rounded-2xl p-5 transition-all duration-300 flex flex-col justify-between ${widthCls}">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/10 border border-amber-500/30 text-amber-400 truncate max-w-[190px]">
                            ${badgeText}
                        </span>
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-white font-bold text-base mb-3.5 truncate" title="${modelText}">${modelText}</h3>
                </div>
                <div class="space-y-2 text-xs border-t border-slate-800 pt-3">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500 shrink-0">Fault:</span>
                        <span class="text-slate-300 text-right line-clamp-1" title="${faultText}">${faultText}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-slate-500">Completed:</span>
                        <span class="text-slate-300">${completedText}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-slate-500">Status:</span>
                        <span class="inline-flex items-center gap-1.5 text-emerald-400 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            Tested and Dispatched
                        </span>
                    </div>
                </div>
            </div>
        `;
    }

    function bindMobileCarousel() {
        const carousel = document.getElementById('mobile-repairs-carousel');
        const prevBtn = document.getElementById('mobile-carousel-prev');
        const nextBtn = document.getElementById('mobile-carousel-next');
        const dotsWrap = document.getElementById('mobile-carousel-dots');
        const counterEl = document.getElementById('mobile-carousel-counter');
        const mobileViewAllBtn = document.getElementById('btn-view-all-repairs-mobile');

        if (mobileViewAllBtn) {
            mobileViewAllBtn.addEventListener('click', openViewAllModal);
        }

        if (!carousel) return;

        const slides = Array.from(carousel.querySelectorAll('.mobile-repair-slide'));
        const total = slides.length;
        let activeIdx = 0;
        let rafPending = false;

        function updateUI(idx) {
            activeIdx = Math.max(0, Math.min(idx, total - 1));

            slides.forEach((slide, i) => {
                if (i === activeIdx) {
                    slide.classList.remove('border-[#1e293b]');
                    slide.classList.add('border-amber-500/70', 'shadow-[0_0_16px_rgba(245,158,11,0.12)]');
                } else {
                    slide.classList.add('border-[#1e293b]');
                    slide.classList.remove('border-amber-500/70', 'shadow-[0_0_16px_rgba(245,158,11,0.12)]');
                }
            });

            if (counterEl) {
                counterEl.textContent = `${activeIdx + 1} / ${total}`;
            }

            if (prevBtn) prevBtn.disabled = activeIdx <= 0;
            if (nextBtn) nextBtn.disabled = activeIdx >= total - 1;

            if (dotsWrap) {
                const maxDots = Math.min(total, 8);
                const mappedDot = total <= 8 ? activeIdx : Math.round((activeIdx / Math.max(total - 1, 1)) * (maxDots - 1));
                Array.from(dotsWrap.querySelectorAll('[data-slide-dot]')).forEach((dot, dIdx) => {
                    if (dIdx === mappedDot) {
                        dot.className = 'h-1.5 rounded-full transition-all duration-300 cursor-pointer w-5 bg-[#f59e0b]';
                    } else {
                        dot.className = 'h-1.5 rounded-full transition-all duration-300 cursor-pointer w-1.5 bg-slate-600';
                    }
                });
            }
        }

        function goToSlide(idx) {
            const targetIdx = Math.max(0, Math.min(idx, total - 1));
            const target = slides[targetIdx];
            if (!target) return;
            const targetLeft = target.offsetLeft - (carousel.clientWidth - target.clientWidth) / 2;
            carousel.scrollTo({ left: Math.max(0, targetLeft), behavior: 'smooth' });
            updateUI(targetIdx);
        }

        carousel.addEventListener('scroll', function () {
            if (rafPending) return;
            rafPending = true;
            requestAnimationFrame(() => {
                rafPending = false;
                const centerX = carousel.scrollLeft + carousel.clientWidth / 2;
                let closestIdx = 0;
                let closestDist = Infinity;
                slides.forEach((slide, i) => {
                    const slideCenter = slide.offsetLeft + slide.clientWidth / 2;
                    const dist = Math.abs(slideCenter - centerX);
                    if (dist < closestDist) {
                        closestDist = dist;
                        closestIdx = i;
                    }
                });
                if (closestIdx !== activeIdx) {
                    updateUI(closestIdx);
                }
            });
        }, { passive: true });

        if (prevBtn) {
            prevBtn.addEventListener('click', () => goToSlide(activeIdx - 1));
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', () => goToSlide(activeIdx + 1));
        }
        if (dotsWrap) {
            dotsWrap.addEventListener('click', (e) => {
                const dot = e.target.closest('[data-slide-dot]');
                if (!dot) return;
                const dIdx = parseInt(dot.getAttribute('data-slide-dot'), 10);
                if (total <= 8) {
                    goToSlide(dIdx);
                } else {
                    goToSlide(Math.round((dIdx / 7) * (total - 1)));
                }
            });
        }

        carousel.scrollLeft = 0;
        updateUI(0);
    }

    function renderCompletedSection(items) {
        if (!completedDisplay) return;

        // 1. Mobile HTML (< 768px)
        let mobileInnerHtml = '';
        if (!items || items.length === 0) {
            mobileInnerHtml = `
                <div class="bg-[#111827]/70 border border-[#1e293b] rounded-2xl p-6 text-center">
                    <p class="text-slate-400 text-xs">No completed repairs found for this device type yet.</p>
                </div>
            `;
        } else {
            const dotsCount = Math.min(items.length, 8);
            const dotsHtml = Array.from({ length: dotsCount }, (_, i) => `
                <button type="button" data-slide-dot="${i}"
                        class="h-1.5 rounded-full transition-all duration-300 cursor-pointer ${i === 0 ? 'w-5 bg-[#f59e0b]' : 'w-1.5 bg-slate-600'}"
                        aria-label="Go to slide ${i + 1}"></button>
            `).join('');

            mobileInnerHtml = `
                <div id="mobile-repairs-carousel" class="flex flex-nowrap overflow-x-auto snap-x snap-mandatory gap-3 pb-2 scroll-smooth no-scrollbar">
                    ${items.map((rep, i) => buildRepairCardHtml(rep, 'mobile', i === 0)).join('')}
                </div>
                <div id="mobile-carousel-controls" class="mt-3 flex items-center justify-between gap-3">
                    <button type="button" id="mobile-carousel-prev" disabled
                            class="w-9 h-9 rounded-full bg-[#111827] border border-[#1e293b] text-slate-200 hover:border-amber-500/60 disabled:opacity-35 disabled:pointer-events-none flex items-center justify-center transition-all cursor-pointer shrink-0"
                            aria-label="Previous completed repair">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div id="mobile-carousel-dots" class="flex items-center gap-1.5 overflow-hidden">${dotsHtml}</div>
                        <span id="mobile-carousel-counter" class="text-[11px] font-mono text-slate-400 shrink-0">1 / ${items.length}</span>
                    </div>
                    <button type="button" id="mobile-carousel-next" ${items.length <= 1 ? 'disabled' : ''}
                            class="w-9 h-9 rounded-full bg-[#111827] border border-[#1e293b] text-slate-200 hover:border-amber-500/60 disabled:opacity-35 disabled:pointer-events-none flex items-center justify-center transition-all cursor-pointer shrink-0"
                            aria-label="Next completed repair">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            `;
        }

        const mobileHtml = `
            <div class="block md:hidden mobile-completed-wrapper">
                ${mobileInnerHtml}
                <button type="button" id="btn-view-all-repairs-mobile"
                        class="w-full mt-4 py-2.5 px-4 rounded-xl bg-[#111827] hover:bg-slate-800 border border-amber-500/50 hover:border-amber-400 text-amber-400 text-xs font-semibold flex items-center justify-center gap-2 transition-all cursor-pointer">
                    <span>View All Completed Repairs (${totalCompletedCount})</span>
                    <span>&rarr;</span>
                </button>
            </div>
        `;

        // 2. Desktop HTML (>= 768px): unchanged <= 8 grid vs > 8 marquee
        let desktopInnerHtml = '';
        if (!items || items.length === 0) {
            desktopInnerHtml = `
                <div class="bg-[#111827]/70 border border-[#1e293b] rounded-2xl p-8 text-center">
                    <p class="text-slate-400 text-sm">No completed repairs found for this device type yet.</p>
                </div>
            `;
        } else if (items.length <= 8) {
            desktopInnerHtml = `
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    ${items.map(rep => buildRepairCardHtml(rep, 'grid')).join('')}
                </div>
            `;
        } else {
            const row1Base = items.filter((_, idx) => idx % 2 === 0);
            const row2Base = items.filter((_, idx) => idx % 2 === 1);

            const buildHalf = (base) => {
                const half = [];
                while (half.length < 6 && base.length > 0) {
                    half.push(...base);
                }
                return half;
            };

            const row1Half = buildHalf(row1Base);
            const row2Half = buildHalf(row2Base);

            const row1Html = [...row1Half, ...row1Half].map(rep => buildRepairCardHtml(rep, 'marquee')).join('');
            const row2Html = [...row2Half, ...row2Half].map(rep => buildRepairCardHtml(rep, 'marquee')).join('');

            desktopInnerHtml = `
                <div class="space-y-4 relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 w-10 sm:w-16 bg-gradient-to-r from-[#0a101d] to-transparent z-10"></div>
                    <div class="pointer-events-none absolute inset-y-0 right-0 w-10 sm:w-16 bg-gradient-to-l from-[#0a101d] to-transparent z-10"></div>
                    <div class="testimonials-marquee-row">
                        <div class="testimonials-track-left">${row1Html}</div>
                    </div>
                    <div class="testimonials-marquee-row">
                        <div class="testimonials-track-right">${row2Html}</div>
                    </div>
                </div>
            `;
        }

        const desktopHtml = `<div class="hidden md:block desktop-completed-wrapper">${desktopInnerHtml}</div>`;

        completedDisplay.innerHTML = mobileHtml + desktopHtml;
        bindMobileCarousel();
    }

    function setActivePill(pills, activeAttr, activeValue, isHeaderFilter = false) {
        pills.forEach(p => {
            const val = p.getAttribute(activeAttr);
            const baseClass = p.className.split(' ')[0];
            if (isHeaderFilter) {
                if (val === activeValue) {
                    p.className = `${baseClass} shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold md:font-semibold transition-all duration-200 cursor-pointer bg-[#f59e0b] text-slate-950 border border-[#f59e0b] md:bg-amber-500/15 md:border-amber-500/60 md:text-amber-400`;
                } else {
                    p.className = `${baseClass} shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 cursor-pointer bg-[#111827] border border-[#1e293b] text-slate-300 hover:border-slate-500 hover:text-white`;
                }
            } else {
                if (val === activeValue) {
                    p.className = `${baseClass} px-3 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 cursor-pointer bg-amber-500/15 border border-amber-500/60 text-amber-400`;
                } else {
                    p.className = `${baseClass} px-3 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 cursor-pointer bg-[#111827] border border-[#1e293b] text-slate-300 hover:border-slate-500 hover:text-white`;
                }
            }
        });
    }

    filterPills.forEach(pill => {
        pill.addEventListener('click', async function () {
            const selectedType = this.getAttribute('data-repair-filter') || 'All';
            setActivePill(filterPills, 'data-repair-filter', selectedType, true);

            try {
                const url = `${completedApiUrl}?deviceType=${encodeURIComponent(selectedType)}`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    if (typeof data.totalCount === 'number') {
                        totalCompletedCount = data.totalCount;
                    }
                    renderCompletedSection(data.items || []);
                }
            } catch (err) {
                // Keep existing display if network fails
            }
        });
    });

    // View All Repairs Modal
    const viewAllModal = document.getElementById('view-all-repairs-modal');
    const viewAllPanel = document.getElementById('view-all-modal-panel');
    const btnViewAll = document.getElementById('btn-view-all-repairs');
    const btnCloseViewAll = document.getElementById('btn-close-view-all');
    const modalGrid = document.getElementById('modal-repairs-grid');
    const modalSearch = document.getElementById('modal-repairs-search');
    const modalFilterPills = document.querySelectorAll('.modal-filter-pill');
    const modalPagInfo = document.getElementById('modal-pagination-info');
    const modalPagBtns = document.getElementById('modal-pagination-buttons');

    let modalDeviceType = 'All';
    let modalSearchQuery = '';
    let modalPage = 1;
    let searchDebounceTimer = null;

    async function loadModalRepairs() {
        modalGrid.innerHTML = '<div class="col-span-full py-12 text-center text-slate-400 text-sm">Loading completed repairs...</div>';
        const params = new URLSearchParams({
            paginated: '1',
            perPage: '12',
            page: String(modalPage),
            deviceType: modalDeviceType,
            search: modalSearchQuery,
        });

        try {
            const res = await fetch(`${completedApiUrl}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            const items = data.items || [];
            const pag = data.pagination || { currentPage: 1, lastPage: 1, total: 0, from: 0, to: 0 };

            if (!items.length) {
                modalGrid.innerHTML = '<div class="col-span-full py-12 text-center text-slate-400 text-sm">No completed repairs match your search or filter.</div>';
            } else {
                modalGrid.innerHTML = items.map(rep => buildRepairCardHtml(rep, 'grid')).join('');
            }

            modalPagInfo.textContent = `Showing ${pag.from}-${pag.to} of ${pag.total} repairs`;

            let btnsHtml = '';
            if (pag.lastPage > 1) {
                const prevDisabled = pag.currentPage <= 1 ? 'opacity-40 pointer-events-none' : '';
                const nextDisabled = pag.currentPage >= pag.lastPage ? 'opacity-40 pointer-events-none' : '';
                btnsHtml += `<button type="button" data-modal-page="${pag.currentPage - 1}" class="px-3 py-1.5 rounded-lg border border-[#1e293b] text-slate-300 hover:border-amber-500/60 cursor-pointer ${prevDisabled}">Previous</button>`;
                for (let p = 1; p <= pag.lastPage; p++) {
                    if (p === 1 || p === pag.lastPage || Math.abs(p - pag.currentPage) <= 1) {
                        const activeCls = p === pag.currentPage
                            ? 'bg-amber-500 text-slate-950 font-bold border-amber-500'
                            : 'border-[#1e293b] text-slate-300 hover:border-amber-500/60';
                        btnsHtml += `<button type="button" data-modal-page="${p}" class="px-3 py-1.5 rounded-lg border cursor-pointer ${activeCls}">${p}</button>`;
                    } else if (Math.abs(p - pag.currentPage) === 2) {
                        btnsHtml += `<span class="px-1 text-slate-500">...</span>`;
                    }
                }
                btnsHtml += `<button type="button" data-modal-page="${pag.currentPage + 1}" class="px-3 py-1.5 rounded-lg border border-[#1e293b] text-slate-300 hover:border-amber-500/60 cursor-pointer ${nextDisabled}">Next</button>`;
            }
            modalPagBtns.innerHTML = btnsHtml;
        } catch (err) {
            modalGrid.innerHTML = '<div class="col-span-full py-12 text-center text-rose-300 text-sm">Failed to load completed repairs.</div>';
        }
    }

    function openViewAllModal() {
        viewAllModal.classList.remove('hidden');
        viewAllModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        loadModalRepairs();
    }

    function closeViewAllModal() {
        viewAllModal.classList.add('hidden');
        viewAllModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    if (btnViewAll) {
        btnViewAll.addEventListener('click', openViewAllModal);
    }
    if (btnCloseViewAll) {
        btnCloseViewAll.addEventListener('click', closeViewAllModal);
    }
    if (viewAllModal) {
        viewAllModal.addEventListener('click', function (e) {
            if (viewAllPanel && !viewAllPanel.contains(e.target)) {
                closeViewAllModal();
            }
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && viewAllModal && !viewAllModal.classList.contains('hidden')) {
            closeViewAllModal();
        }
    });

    modalFilterPills.forEach(pill => {
        pill.addEventListener('click', function () {
            modalDeviceType = this.getAttribute('data-modal-filter') || 'All';
            modalPage = 1;
            setActivePill(modalFilterPills, 'data-modal-filter', modalDeviceType, false);
            loadModalRepairs();
        });
    });

    if (modalSearch) {
        modalSearch.addEventListener('input', function () {
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(() => {
                modalSearchQuery = modalSearch.value.trim();
                modalPage = 1;
                loadModalRepairs();
            }, 250);
        });
    }

    if (modalPagBtns) {
        modalPagBtns.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-modal-page]');
            if (!btn) return;
            const targetPage = parseInt(btn.getAttribute('data-modal-page'), 10);
            if (targetPage && targetPage !== modalPage) {
                modalPage = targetPage;
                loadModalRepairs();
            }
        });
    }

    // Bind initial SSR mobile carousel controls
    bindMobileCarousel();
});
</script>
@endsection
