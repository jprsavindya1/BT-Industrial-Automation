@props(['targetId', 'confirmId' => null])
<div data-pw-meter-for="{{ $targetId }}"
     @if($confirmId) data-pw-confirm-id="{{ $confirmId }}" @endif
     class="rounded-xl bg-[#0a101d]/90 border border-[#1e293b] p-3 space-y-2.5 text-xs transition-colors">

    <!-- Header Row: Label + Strength Badge -->
    <div class="flex items-center justify-between gap-2">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
            Password Security
        </span>
        <span data-pw-strength-badge
              class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-800/90 text-slate-400 border border-slate-700/80 transition-colors">
            <span data-pw-strength-dot class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
            <span data-pw-strength-text>Type to check</span>
        </span>
    </div>

    <!-- 3-Tier Visual Progress Bar (Weak / Good / Strong) -->
    <div class="grid grid-cols-3 gap-1.5" aria-hidden="true">
        <div data-pw-seg="1" class="h-1.5 rounded-full bg-slate-800 transition-colors duration-150"></div>
        <div data-pw-seg="2" class="h-1.5 rounded-full bg-slate-800 transition-colors duration-150"></div>
        <div data-pw-seg="3" class="h-1.5 rounded-full bg-slate-800 transition-colors duration-150"></div>
    </div>

    <!-- Dynamic Feedback Message -->
    <p data-pw-guidance class="text-[11px] text-slate-400 leading-relaxed">
        Minimum 10 characters combining uppercase, lowercase, and numbers.
    </p>

    <!-- Live Allowed Characters and Symbols Checklist -->
    <div class="flex flex-wrap gap-1.5">
        @php
            $rules = [
                ['key' => 'length', 'label' => '10+ chars', 'title' => 'Required: at least 10 characters'],
                ['key' => 'upper',  'label' => 'Uppercase (A-Z)', 'title' => 'Required: capital letters A to Z'],
                ['key' => 'lower',  'label' => 'Lowercase (a-z)', 'title' => 'Required: small letters a to z'],
                ['key' => 'number', 'label' => 'Number (0-9)', 'title' => 'Required: digits 0 to 9'],
                ['key' => 'symbol', 'label' => 'Symbol (@ # $ % ! & * _ -)', 'title' => 'Recommended for Strong: special symbols'],
            ];
        @endphp
        @foreach($rules as $rule)
            <span data-pw-rule="{{ $rule['key'] }}"
                  title="{{ $rule['title'] }}"
                  class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg border border-slate-800 bg-slate-900/90 text-slate-400 text-[10px] sm:text-[11px] font-medium transition-colors">
                <svg data-pw-rule-icon="idle" class="w-3 h-3 text-slate-600 shrink-0" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <circle cx="8" cy="8" r="3"></circle>
                </svg>
                <svg data-pw-rule-icon="met" class="w-3 h-3 text-emerald-400 shrink-0 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>{{ $rule['label'] }}</span>
            </span>
        @endforeach
    </div>

    <p class="text-[10px] text-slate-500 leading-relaxed">
        Allowed characters: letters (<span class="font-mono text-slate-400">A-Z, a-z</span>), numbers (<span class="font-mono text-slate-400">0-9</span>), and symbols (<span class="font-mono text-slate-400">@ # $ % ! &amp; * _ - + = ?</span>).
    </p>

    @if($confirmId)
        <div data-pw-match-for="{{ $targetId }}" data-pw-match-bordered class="hidden items-center gap-1.5 pt-1.5 border-t border-slate-800/80 text-[11px] font-semibold">
            <span data-pw-match-icon></span>
            <span data-pw-match-text></span>
        </div>
    @endif
</div>
