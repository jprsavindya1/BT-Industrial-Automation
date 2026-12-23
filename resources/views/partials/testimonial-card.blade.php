@props(['testimonial', 'isMarquee' => false])

<div class="bg-glass-card hover-glass-card p-4 sm:p-5 rounded-xl flex flex-col justify-between relative group cursor-pointer transition-all duration-300 {{ $isMarquee ? 'w-[280px] sm:w-[310px] shrink-0' : 'w-full' }}"
     role="button"
     tabindex="0"
     data-testimonial-card
     data-name="{{ $testimonial->name }}"
     data-role="{{ $testimonial->role }}{{ $testimonial->company ? ' • ' . $testimonial->company : '' }}"
     data-rating="{{ $testimonial->rating }}"
     data-content="{{ $testimonial->content }}">
    <div>
        <!-- Top Row: Rating Stars + Read more -->
        <div class="flex items-center justify-between gap-2 mb-3">
            <div class="flex items-center gap-0.5 text-brand-gold">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-3.5 h-3.5 {{ $i <= $testimonial->rating ? 'fill-current text-brand-gold' : 'text-slate-600 fill-none stroke-current' }}" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                @endfor
            </div>
            <span class="text-[11px] font-medium text-slate-400 group-hover:text-brand-gold transition-colors inline-flex items-center gap-0.5 shrink-0">
                Read more
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </span>
        </div>

        <!-- Compact Quote -->
        <p class="text-slate-300 text-xs sm:text-[13px] leading-relaxed mb-4 line-clamp-3 min-h-[3.75rem]">
            "{{ $testimonial->content }}"
        </p>
    </div>

    <!-- Author + Verified Badge -->
    <div class="flex items-center justify-between gap-2 border-t border-brand-blue-light/10 pt-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-full bg-brand-gold/10 border border-brand-gold/30 flex items-center justify-center font-bold text-brand-gold text-xs uppercase shrink-0">
                {{ substr($testimonial->name, 0, 2) }}
            </div>
            <div class="min-w-0">
                <h4 class="text-white text-xs font-semibold truncate">{{ $testimonial->name }}</h4>
                <span class="text-[10px] text-slate-500 uppercase tracking-wider block truncate">
                    {{ $testimonial->role }}{{ $testimonial->company ? ' • ' . $testimonial->company : '' }}
                </span>
            </div>
        </div>
        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold tracking-wider uppercase bg-emerald-500/10 text-emerald-400 border border-emerald-500/25 [html[data-theme='light']_&]:bg-emerald-50 [html[data-theme='light']_&]:text-emerald-700 [html[data-theme='light']_&]:border-emerald-200 shrink-0">
            VERIFIED
        </span>
    </div>
</div>
