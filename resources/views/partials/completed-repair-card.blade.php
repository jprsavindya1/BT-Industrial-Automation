@props(['repair', 'isMarquee' => false, 'isMobileSlide' => false, 'isActiveSlide' => false])

@php
    $sizeCls = $isMobileSlide
        ? 'w-[85%] min-w-[85%] snap-center shrink-0 mobile-repair-slide'
        : ($isMarquee ? 'w-[280px] sm:w-[300px] shrink-0' : 'w-full');
    $borderCls = ($isMobileSlide && $isActiveSlide)
        ? 'border-amber-500/70 shadow-[0_0_16px_rgba(245,158,11,0.12)]'
        : 'border-[#1e293b]';
@endphp

<div class="repair-showcase-card bg-[#111827] border {{ $borderCls }} hover:border-[#f59e0b] hover:shadow-[0_0_20px_rgba(245,158,11,0.2)] rounded-2xl p-5 transition-all duration-300 flex flex-col justify-between {{ $sizeCls }}">
    <div>
        <div class="flex items-center justify-between gap-2 mb-3.5">
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/10 border border-amber-500/30 text-amber-400 truncate max-w-[190px]">
                {{ strtoupper($repair->displayDeviceType()) }}
            </span>
            <div class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
        </div>

        <h3 class="text-white font-bold text-base mb-3.5 truncate" title="{{ $repair->brand_model }}">
            {{ $repair->brand_model }}
        </h3>
    </div>

    <div class="space-y-2 text-xs border-t border-slate-800 pt-3">
        <div class="flex items-start justify-between gap-3">
            <span class="text-slate-500 shrink-0">Fault:</span>
            <span class="text-slate-300 text-right line-clamp-1" title="{{ $repair->fault_description }}">{{ $repair->fault_description }}</span>
        </div>
        <div class="flex items-center justify-between gap-3">
            <span class="text-slate-500">Completed:</span>
            <span class="text-slate-300">{{ optional($repair->completed_at)->diffForHumans() ?? optional($repair->updated_at)->diffForHumans() }}</span>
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
