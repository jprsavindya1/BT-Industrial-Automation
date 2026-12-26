@php
    $availability = $product->public_availability_status;
    $isOutOfStock = $availability === 'Out of Stock';
    $hasVariants = $product->variants->isNotEmpty();

    $badgeStyle = match($availability) {
        'Pre-Order' => 'border-sky-500/35 text-sky-300',
        'Out of Stock' => 'border-red-500/35 text-red-300',
        default => 'border-emerald-500/35 text-emerald-300',
    };
    $dotStyle = match($availability) {
        'Pre-Order' => 'bg-sky-400 shadow-[0_0_6px_rgba(56,189,248,0.85)]',
        'Out of Stock' => 'bg-red-400/90',
        default => 'bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.9)]',
    };

    $imgHeight = $imageHeightClass ?? 'h-44';
    $showDesc = $showDescription ?? true;
    $showFeat = $showFeaturedBadge ?? true;
    $btnPadding = $ctaPaddingClass ?? 'px-3.5 py-1.5';
    $titleSize = $titleClass ?? 'text-base';
@endphp

<div class="bg-glass-card hover-glass-card rounded-xl overflow-hidden flex flex-col justify-between group {{ $isOutOfStock ? 'opacity-85 hover:opacity-100 transition-opacity' : '' }}">

    <!-- Image / Schematic Header Area -->
    <a href="{{ route('products.show', $product->slug) }}"
       class="block {{ $imgHeight }} bg-slate-900 relative group-hover:bg-slate-950 transition-all duration-300 overflow-hidden animate-shimmer">
        @if($product->primary_image_url)
            <img src="{{ $product->primary_image_url }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover transition-all duration-300 group-hover:scale-105 {{ $isOutOfStock ? 'grayscale opacity-55 group-hover:opacity-75' : '' }}">
        @else
            <div class="w-full h-full flex items-center justify-center relative">
                <div class="absolute inset-0 bg-dot-grid"></div>
                <div class="w-20 h-20 {{ $isOutOfStock ? 'text-slate-700/70' : 'text-slate-700 group-hover:text-brand-gold' }} transition-colors duration-300 relative z-10">
                    @if($product->category && $product->category->slug == 'plcs-controllers')
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    @elseif($product->category && $product->category->slug == 'industrial-sensors')
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    @elseif($product->category && $product->category->slug == 'solar-solutions')
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 3v1m0 16v1m9-9h-1M4 12H3M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                    @else
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    @endif
                </div>
            </div>
        @endif

        @if($showFeat && $product->is_featured)
            <div class="absolute top-3 left-3 bg-brand-gold/15 backdrop-blur-sm border border-brand-gold/30 px-2 py-0.5 rounded text-[8px] text-brand-gold font-bold uppercase tracking-wider z-20">
                Featured
            </div>
        @endif

        <!-- Public Stock Status Pill Badge (Top-Right) -->
        <div class="absolute top-3 right-3 z-20 backdrop-blur-sm bg-slate-950/75 border {{ $badgeStyle }} px-2.5 py-1 rounded-full text-[11px] font-semibold inline-flex items-center gap-1.5 shadow-lg">
            <span class="w-1.5 h-1.5 rounded-full {{ $dotStyle }}"></span>
            <span>{{ $availability }}</span>
        </div>
    </a>

    <!-- Product Info -->
    <div class="p-6 flex flex-col justify-between flex-grow">
        <div>
            <span class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold block mb-1">
                {{ $product->category ? $product->category->name : 'Uncategorized' }}
            </span>
            <h3 class="{{ $isOutOfStock ? 'text-slate-300' : 'text-white' }} font-serif font-semibold {{ $titleSize }} leading-snug group-hover:text-brand-gold transition-colors duration-300">
                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>
            @if($showDesc)
                <p class="text-xs {{ $isOutOfStock ? 'text-slate-500' : 'text-slate-400' }} mt-2 line-clamp-2 leading-relaxed">
                    {{ $product->description }}
                </p>
            @endif
        </div>

        <div class="mt-6 pt-4 border-t border-brand-blue-light/10 flex items-center justify-between gap-2">
            <div class="flex flex-col">
                <span class="text-[8px] text-slate-500 font-semibold uppercase">{{ $hasVariants ? 'From' : 'Price' }}</span>
                <span class="{{ $isOutOfStock ? 'text-brand-gold/60' : 'text-brand-gold' }} font-bold text-base">
                    LKR {{ number_format($product->effective_price, 2) }}
                </span>
            </div>

            @if($isOutOfStock)
                <a href="{{ route('products.show', $product->slug) }}"
                   class="{{ $btnPadding }} bg-slate-900/80 hover:bg-brand-gold/15 border border-slate-700 hover:border-brand-gold/60 text-slate-300 hover:text-brand-gold text-xs font-bold rounded-lg transition-all duration-300 shrink-0">
                    Inquire
                </a>
            @else
                <a href="{{ route('products.show', $product->slug) }}"
                   class="{{ $btnPadding }} bg-brand-blue-light/20 hover:bg-brand-gold hover:text-slate-950 text-white text-xs font-bold rounded-lg transition-all duration-300 border border-brand-blue-light/50 hover:border-brand-gold shrink-0">
                    Details
                </a>
            @endif
        </div>
    </div>

</div>
