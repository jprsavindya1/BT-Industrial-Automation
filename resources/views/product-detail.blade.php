@extends('layouts.app')

@section('title', $product->name . ' | BT Industrial Automation')
@section('meta_title', $product->name . ' | BT Industrial Automation')
@section('meta_description', Str::limit(strip_tags($product->introduction ?: $product->description), 150) ?: ($product->name . ' industrial automation component available at BT Industrial Automation Sri Lanka.'))
@section('og_image', $initialImage ?? asset('logo-monogram.png'))
@section('og_type', 'product')

@php
    $variants = $product->variants;
    $firstVariant = $variants->first();
    $initialPrice = $firstVariant ? (float) $firstVariant->price : $product->effective_price;
    $initialStock = ($firstVariant && $firstVariant->stock_status) ? $firstVariant->stock_status : ($product->stock_status ?: 'In Stock');
    $initialSku = ($firstVariant && $firstVariant->variant_sku) ? $firstVariant->variant_sku : $product->sku;
    $variantLabel = $product->resolved_variant_label;
    $initialImage = ($firstVariant && $firstVariant->resolved_image_url) ? $firstVariant->resolved_image_url : $product->primary_image_url;
    $hasVariantImages = $variants->contains(fn ($v) => (bool) $v->resolved_image_url);

    $galleryUrls = [];
    if ($product->primary_image_url) {
        $galleryUrls[] = $product->primary_image_url;
    }
    foreach ($product->galleryImages as $galleryImage) {
        if ($galleryImage->url && !in_array($galleryImage->url, $galleryUrls, true)) {
            $galleryUrls[] = $galleryImage->url;
        }
    }

    $variantsPayload = [];
    foreach ($variants as $v) {
        $variantsPayload[] = [
            'id' => $v->id,
            'label' => $v->label,
            'sku' => $v->variant_sku ?: $product->sku,
            'price' => (float) $v->price,
            'stock_status' => $v->stock_status ?: ($product->stock_status ?: 'In Stock'),
            'image_url' => $v->resolved_image_url,
        ];
    }

    $performanceFeatures = is_array($product->performance_features) ? $product->performance_features : [];
    $protections = is_array($product->protections) ? $product->protections : [];
    $specifications = is_array($product->specifications) ? $product->specifications : [];
    $services = $product->resolvedServicesIncluded();

    $rawIntro = trim((string) ($product->introduction ?: $product->description ?: ''));
    $introHasHtml = $rawIntro !== '' && preg_match('/<(p|br|b|strong|i|em|h2|h3|ul|ol|li|a)\b/i', $rawIntro);
    $cleanIntroHtml = $introHasHtml
        ? strip_tags($rawIntro, '<p><br><b><strong><i><em><h2><h3><ul><ol><li><a>')
        : '';

    $stockBadgeClasses = match($initialStock) {
        'Pre-Order' => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
        'Out of Stock' => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
        default => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
    };
    $stockDotClass = match($initialStock) {
        'Pre-Order' => 'bg-amber-400',
        'Out of Stock' => 'bg-rose-400',
        default => 'bg-emerald-400',
    };
    $availabilityUri = match($initialStock) {
        'Out of Stock' => 'https://schema.org/OutOfStock',
        'Pre-Order' => 'https://schema.org/PreOrder',
        default => 'https://schema.org/InStock',
    };
    $productJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => Str::limit(strip_tags($product->introduction ?: $product->description), 240),
        'sku' => $initialSku ?: $product->slug,
        'brand' => [
            '@type' => 'Brand',
            'name' => $product->brand ?: 'BT Industrial Automation',
        ],
        'image' => array_values(array_filter([$initialImage ?: $product->primary_image_url])),
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => 'LKR',
            'price' => number_format((float) $initialPrice, 2, '.', ''),
            'availability' => $availabilityUri,
            'url' => route('products.show', $product->slug),
        ],
    ];
    $breadcrumbLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_values(array_filter([
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => route('home'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Products',
                'item' => route('products.index'),
            ],
            $product->category ? [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $product->category->name,
                'item' => route('products.index', ['category' => $product->category->slug]),
            ] : null,
            [
                '@type' => 'ListItem',
                'position' => $product->category ? 4 : 3,
                'name' => $product->name,
                'item' => route('products.show', $product->slug),
            ],
        ])),
    ];
@endphp

@push('head')
<script type="application/ld+json">{!! json_encode($productJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="py-10 md:py-14 bg-[#0a101d]">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Category Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-400 mb-8">
            <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">Home</a>
            <span class="text-slate-600">&rsaquo;</span>
            <a href="{{ route('products.index') }}" class="hover:text-brand-gold transition-colors">Products</a>
            @if($product->category)
                <span class="text-slate-600">&rsaquo;</span>
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-brand-gold transition-colors">{{ $product->category->name }}</a>
            @endif
            <span class="text-slate-600">&rsaquo;</span>
            <span class="text-slate-200 font-medium truncate max-w-[190px] sm:max-w-md">{{ $product->name }}</span>
        </nav>

        <!-- Main 2-Column Product Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start mb-16">

            <!-- Left Column: High-Contrast Gallery Viewer + Introduction -->
            <div class="lg:col-span-6 space-y-6">

                <!-- Main Image Viewer -->
                <div class="relative bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden aspect-square flex items-center justify-center p-5 sm:p-8 md:p-12 shadow-xl">
                    <div class="absolute inset-0 bg-dot-grid-lg opacity-60 pointer-events-none"></div>

                    <div id="main-preview-image-wrap" class="relative z-10 w-full h-full flex items-center justify-center rounded-xl overflow-hidden {{ $initialImage ? '' : 'hidden' }}">
                        <img id="main-preview-image" src="{{ $initialImage ?? '' }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain rounded-xl transition-transform duration-300 hover:scale-105">
                    </div>

                    <div id="main-placeholder-icon" class="w-36 h-36 text-slate-700 hover:text-brand-gold hover:scale-105 transition-all duration-300 relative z-10 {{ $initialImage ? 'hidden' : '' }}">
                        @if($product->category && $product->category->slug == 'plcs-controllers')
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.9" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        @elseif($product->category && $product->category->slug == 'industrial-sensors')
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.9" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        @elseif($product->category && $product->category->slug == 'solar-solutions')
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.9" d="M12 3v1m0 16v1m9-9h-1M4 12H3M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                        @else
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.9" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        @endif
                    </div>

                    @if($product->is_featured)
                        <div class="absolute top-4 left-4 z-20 bg-brand-gold/15 border border-brand-gold/30 px-3 py-1 rounded-full text-[10px] text-brand-gold font-bold uppercase tracking-wider">
                            Featured Component
                        </div>
                    @endif

                    <div class="absolute bottom-4 right-4 z-20 text-[10px] font-mono text-slate-500">
                        BT INDUSTRIAL AUTOMATION &reg;
                    </div>
                </div>

                <!-- Gallery Thumbnails -->
                @if(count($galleryUrls) > 1 || ($hasVariantImages && count($galleryUrls) >= 1))
                    <div class="flex gap-3 overflow-x-auto pb-2">
                        @foreach($galleryUrls as $index => $thumbUrl)
                            <button type="button"
                                    data-gallery-src="{{ $thumbUrl }}"
                                    onclick="switchPreviewImage('{{ $thumbUrl }}', this)"
                                    class="gallery-thumbnail w-20 h-20 bg-[#111827] border-2 {{ $initialImage === $thumbUrl ? 'border-brand-gold' : 'border-slate-800 hover:border-brand-gold/50' }} rounded-xl overflow-hidden cursor-pointer flex items-center justify-center p-2 shrink-0 transition-all duration-200">
                                <img src="{{ $thumbUrl }}" alt="{{ $product->name }} view {{ $index + 1 }}" class="max-h-full max-w-full object-contain rounded">
                            </button>
                        @endforeach
                    </div>
                @endif

                <!-- Introduction Section Below Gallery -->
                <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 md:p-7 shadow-lg">
                    <div class="flex items-center gap-2.5 mb-3 pb-3 border-b border-slate-800">
                        <span class="w-1.5 h-5 rounded-full bg-brand-gold"></span>
                        <h2 class="text-xl font-serif font-bold text-white">Introduction</h2>
                    </div>

                    @if($introHasHtml)
                        <div class="text-slate-300 text-sm leading-relaxed space-y-2.5 [&_h2]:text-white [&_h2]:font-serif [&_h2]:font-bold [&_h2]:text-base [&_h2]:mt-3 [&_h3]:text-amber-400 [&_h3]:font-semibold [&_h3]:text-sm [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-1 [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:space-y-1 [&_a]:text-brand-gold [&_a]:underline [&_strong]:text-white [&_b]:text-white">
                            {!! $cleanIntroHtml !!}
                        </div>
                    @elseif($rawIntro !== '')
                        <div class="text-slate-300 text-sm leading-relaxed space-y-2">
                            {!! nl2br(e($rawIntro)) !!}
                        </div>
                    @else
                        <p class="text-slate-500 text-sm">Industrial-grade component supplied and supported by BT Industrial Automation, Sri Lanka.</p>
                    @endif
                </div>

            </div>

            <!-- Right Column: Pricing, Variants, Actions & Tabs -->
            <div class="lg:col-span-6 space-y-6">

                <!-- Purchase & Configuration Card -->
                <div class="bg-[#111827] border border-slate-800 rounded-2xl p-5 sm:p-6 md:p-8 shadow-xl">

                    <!-- Category & Stock Status -->
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-brand-gold/10 text-brand-gold border border-brand-gold/25 text-[11px] font-bold uppercase tracking-widest">
                            {{ $product->category ? $product->category->name : 'Uncategorized' }}
                        </span>

                        <span id="stock-status-badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-semibold {{ $stockBadgeClasses }}">
                            <span id="stock-status-dot" class="w-1.5 h-1.5 rounded-full {{ $stockDotClass }}"></span>
                            <span id="stock-status-text">{{ $initialStock }}</span>
                        </span>
                    </div>

                    <!-- Product Title -->
                    <h1 class="text-2xl md:text-4xl font-serif font-bold text-white tracking-wide leading-tight mb-3">
                        {{ $product->name }}
                    </h1>

                    <!-- Brand & SKU Metadata -->
                    @if($product->brand || $initialSku)
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-400 mb-5">
                            @if($product->brand)
                                <div class="flex items-center gap-1.5">
                                    <span class="text-slate-500 uppercase tracking-wider text-[10px] font-semibold">Brand:</span>
                                    <span class="text-slate-200 font-semibold">{{ $product->brand }}</span>
                                </div>
                            @endif
                            <div id="sku-container" class="flex items-center gap-1.5 {{ $initialSku ? '' : 'hidden' }}">
                                <span class="text-slate-500 uppercase tracking-wider text-[10px] font-semibold">SKU:</span>
                                <span id="display-sku" class="text-slate-200 font-mono bg-slate-900 border border-slate-800 px-2 py-0.5 rounded">{{ $initialSku }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Prominent LKR Price -->
                    <div class="bg-[#0a101d] border border-slate-800/90 rounded-xl px-5 py-4 mb-6">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <div>
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 block mb-0.5">Unit Price</span>
                                <div id="display-price" class="text-2xl md:text-3xl font-bold text-brand-gold tracking-tight">
                                    LKR {{ number_format($initialPrice, 2) }}
                                </div>
                            </div>
                            <div id="display-total-wrap" class="hidden text-right">
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 block mb-0.5">Estimated Total</span>
                                <span id="display-total" class="text-sm font-mono font-bold text-slate-200">LKR {{ number_format($initialPrice, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Variant Selector (shown when product has variants) -->
                    @if($variants->isNotEmpty())
                        <div class="mb-5">
                            <label for="variant-selector" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                {{ strtoupper($variantLabel) }} <span class="text-brand-gold">*</span>
                            </label>
                            <div class="relative">
                                <select id="variant-selector"
                                        class="w-full appearance-none bg-[#0a101d] border border-slate-700 hover:border-slate-600 focus:border-brand-gold rounded-xl py-3 pl-4 pr-10 text-sm text-white font-medium focus:outline-none transition-colors cursor-pointer">
                                    @foreach($variants as $idx => $variant)
                                        <option value="{{ $idx }}"
                                                data-label="{{ $variant->label }}"
                                                data-price="{{ (float) $variant->price }}"
                                                data-sku="{{ $variant->variant_sku ?: $product->sku }}"
                                                data-stock="{{ $variant->stock_status ?: ($product->stock_status ?: 'In Stock') }}"
                                                data-image="{{ $variant->resolved_image_url ?? '' }}"
                                                {{ $idx === 0 ? 'selected' : '' }}>
                                            {{ $variant->label }} — LKR {{ number_format((float) $variant->price, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-slate-400 pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    @endif

                    <!-- Quantity Selector -->
                    <div class="mb-6">
                        <label for="quantity-input" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Quantity
                        </label>
                        <div class="inline-flex items-center bg-[#0a101d] border border-slate-700 rounded-xl overflow-hidden">
                            <button type="button" id="qty-decrease" aria-label="Decrease quantity"
                                    class="w-11 h-11 flex items-center justify-center text-slate-300 hover:text-white hover:bg-slate-800 transition-colors font-bold text-lg cursor-pointer">
                                &minus;
                            </button>
                            <input type="number" id="quantity-input" value="1" min="1" max="999"
                                   class="w-14 h-11 bg-transparent text-center text-sm font-mono font-bold text-white focus:outline-none border-x border-slate-800 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                            <button type="button" id="qty-increase" aria-label="Increase quantity"
                                    class="w-11 h-11 flex items-center justify-center text-slate-300 hover:text-white hover:bg-slate-800 transition-colors font-bold text-lg cursor-pointer">
                                +
                            </button>
                        </div>
                    </div>

                    <!-- Primary Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a id="whatsapp-order-btn" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                           class="flex-1 inline-flex items-center justify-center gap-2.5 px-6 py-3.5 bg-brand-gold hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition-all duration-200 shadow-lg shadow-amber-500/15">
                            <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.457L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.625 1.45 5.489 0 9.952-4.43 9.955-9.874.002-2.638-1.025-5.117-2.894-6.985C16.46 1.877 13.993 1.05 12.012 1.05c-5.495 0-9.958 4.43-9.961 9.874-.001 1.943.513 3.847 1.49 5.539l-.98 3.578 3.696-.959zM17.47 14.39c-.299-.149-1.778-.868-2.046-.967-.27-.099-.465-.148-.66.15-.195.297-.757.943-.928 1.14-.173.199-.347.223-.647.075-.3-.15-1.267-.462-2.41-1.47-1.018-.9-1.7-2.014-1.9-2.312-.2-.298-.02-.459.13-.608.134-.134.3-.347.45-.52.149-.174.199-.298.299-.497.1-.2.05-.375-.025-.524-.075-.15-.66-1.56-.9-2.14-.24-.575-.48-.497-.66-.507-.17-.01-.365-.01-.56-.01-.195 0-.51.074-.78.368-.27.298-1.025 1.002-1.025 2.443 0 1.44 1.05 2.829 1.199 3.028.15.198 2.067 3.125 5.006 4.394 2.099.907 2.862.99 3.874.84 1.023-.151 2.21-.902 2.52-1.773.31-.871.31-1.617.21-1.77-.098-.15-.36-.25-.66-.399z"/>
                            </svg>
                            Request Quote / Order
                        </a>

                        <button type="button" id="add-to-quote-list-btn"
                                class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-[#0a101d] hover:bg-slate-800 text-slate-100 border border-slate-700 hover:border-brand-gold font-semibold text-sm rounded-xl transition-all duration-200 cursor-pointer">
                            <svg class="w-4 h-4 text-brand-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Add to Quote List</span>
                        </button>

                        @if($product->datasheet_url)
                            <a href="{{ $product->datasheet_url }}" target="_blank" rel="noopener"
                               class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-[#0a101d] hover:bg-brand-gold/10 text-brand-gold border border-brand-gold/50 hover:border-brand-gold font-semibold text-sm rounded-xl transition-all duration-200">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Download Datasheet (PDF)
                            </a>
                        @endif
                    </div>

                    <p class="text-[11px] text-slate-500 mt-3">
                        Opens WhatsApp with your selected model, option, and quantity pre-filled for fast quotation.
                    </p>
                </div>

                <!-- Two Clean Tabs: PRODUCT INFO & SERVICES INCLUDE -->
                <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                    <div class="grid grid-cols-2 border-b border-slate-800 bg-[#0d1424]" role="tablist">
                        <button type="button"
                                role="tab"
                                aria-selected="true"
                                data-detail-tab="info"
                                onclick="switchProductDetailTab('info')"
                                class="detail-tab-btn py-3.5 sm:py-4 px-2 sm:px-4 text-[11px] sm:text-sm font-bold uppercase tracking-wider text-brand-gold border-b-2 border-brand-gold transition-colors cursor-pointer">
                            PRODUCT INFO
                        </button>
                        <button type="button"
                                role="tab"
                                aria-selected="false"
                                data-detail-tab="services"
                                onclick="switchProductDetailTab('services')"
                                class="detail-tab-btn py-3.5 sm:py-4 px-2 sm:px-4 text-[11px] sm:text-sm font-bold uppercase tracking-wider text-slate-400 hover:text-white border-b-2 border-transparent transition-colors cursor-pointer">
                            SERVICES INCLUDE
                        </button>
                    </div>

                    <!-- Tab 1: PRODUCT INFO -->
                    <div id="detail-tab-info" class="p-6 md:p-7 space-y-7">

                        <!-- Performance Features -->
                        @if(!empty($performanceFeatures))
                            <div>
                                <h3 class="text-base font-serif font-bold text-white mb-4 flex items-center gap-2">
                                    <span class="w-1.5 h-4 rounded-full bg-brand-gold"></span>
                                    Performance Features
                                </h3>
                                <div class="space-y-4">
                                    @foreach($performanceFeatures as $feature)
                                        <div class="bg-[#0a101d] border border-slate-800/80 rounded-xl p-4">
                                            @if(!empty($feature['title']))
                                                <h4 class="text-sm font-semibold text-amber-400 mb-1 flex items-center gap-2">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-gold shrink-0"></span>
                                                    {{ $feature['title'] }}
                                                </h4>
                                            @endif
                                            @if(!empty($feature['description']))
                                                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed pl-3.5">
                                                    {{ $feature['description'] }}
                                                </p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Converter & Motor Protection -->
                        @if(!empty($protections))
                            <div>
                                <h3 class="text-base font-serif font-bold text-white mb-3 flex items-center gap-2">
                                    <span class="w-1.5 h-4 rounded-full bg-brand-gold"></span>
                                    Converter and Motor Protection
                                </h3>
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach($protections as $protection)
                                        <li class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-300 bg-[#0a101d] border border-slate-800/70 rounded-lg px-3.5 py-2.5">
                                            <svg class="w-4 h-4 text-brand-gold shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                            <span>{{ $protection }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Technical Specifications -->
                        @if(!empty($specifications))
                            <div>
                                <h3 class="text-base font-serif font-bold text-white mb-3 flex items-center gap-2">
                                    <span class="w-1.5 h-4 rounded-full bg-brand-gold"></span>
                                    Technical Specifications
                                </h3>
                                <div class="border border-slate-800 rounded-xl overflow-x-auto">
                                    <table class="w-full text-left text-xs sm:text-sm">
                                        <tbody class="divide-y divide-slate-800">
                                            @foreach($specifications as $label => $value)
                                                <tr class="{{ $loop->even ? 'bg-[#0a101d]/80' : 'bg-[#0d1526]' }}">
                                                    <td class="px-3.5 sm:px-4 py-3 text-slate-400 font-medium w-2/5 break-words">{{ $label }}</td>
                                                    <td class="px-3.5 sm:px-4 py-3 text-white font-mono font-semibold break-words">{{ $value }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        @if(empty($performanceFeatures) && empty($protections) && empty($specifications))
                            <div class="text-center py-6 text-slate-400 text-sm">
                                Full engineering specifications and wiring documentation are available on request from our technical team.
                            </div>
                        @endif
                    </div>

                    <!-- Tab 2: SERVICES INCLUDE -->
                    <div id="detail-tab-services" class="hidden p-6 md:p-7 space-y-4">
                        <p class="text-xs text-slate-400 mb-2">
                            After-sales support and engineering coverage included with this component:
                        </p>

                        <div class="space-y-3">
                            @if(!empty($services['phone_support']))
                                <div class="flex items-start gap-3.5 bg-[#0a101d] border border-slate-800 rounded-xl p-4">
                                    <div class="w-9 h-9 rounded-lg bg-brand-gold/10 border border-brand-gold/25 flex items-center justify-center text-brand-gold shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-white">Unlimited Sri Lanka Based Phone Support</h4>
                                        <p class="text-xs text-slate-400 mt-1">Direct telephone assistance for setup, parameter tuning, and operational queries.</p>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($services['engineer_support']))
                                <div class="flex items-start gap-3.5 bg-[#0a101d] border border-slate-800 rounded-xl p-4">
                                    <div class="w-9 h-9 rounded-lg bg-brand-gold/10 border border-brand-gold/25 flex items-center justify-center text-brand-gold shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-white">Access To Our Team Of Engineers</h4>
                                        <p class="text-xs text-slate-400 mt-1">Consult experienced automation engineers for PLC integration, motor sizing, and commissioning.</p>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($services['warranty_claims']))
                                <div class="flex items-start gap-3.5 bg-[#0a101d] border border-slate-800 rounded-xl p-4">
                                    <div class="w-9 h-9 rounded-lg bg-brand-gold/10 border border-brand-gold/25 flex items-center justify-center text-brand-gold shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-white">Hassle Free Warranty Claims</h4>
                                        <p class="text-xs text-slate-400 mt-1">Streamlined local diagnostics, service bench testing, and warranty claim handling.</p>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($services['custom_notes']))
                                <div class="bg-[#0a101d] border border-amber-500/25 rounded-xl p-4">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-brand-gold mb-1.5">Additional Service Coverage</h4>
                                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">{{ $services['custom_notes'] }}</p>
                                </div>
                            @endif

                            @if(empty($services['phone_support']) && empty($services['engineer_support']) && empty($services['warranty_claims']) && empty($services['custom_notes']))
                                <div class="text-center py-6 text-slate-400 text-sm">
                                    Standard BT Industrial Automation technical consultation is available via our engineering desk.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Direct Call Info Card -->
                <div class="bg-[#111827] border border-slate-800 p-5 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 bg-[#0a101d] rounded-full flex items-center justify-center text-brand-gold border border-brand-gold/30 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-white text-sm font-semibold">Prefer a direct call?</h4>
                            <p class="text-xs text-slate-400">Contact our engineering sales desk directly</p>
                        </div>
                    </div>
                    @php $phoneRaw = ($siteContact ?? \App\Models\SiteSetting::getCompanyContact())['phone']; @endphp
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneRaw) }}" class="text-brand-gold font-mono font-bold text-sm hover:underline shrink-0 pl-14 sm:pl-0">
                        {{ $phoneRaw }}
                    </a>
                </div>

            </div>
        </div>

        <!-- Related Products Section -->
        @if(!$relatedProducts->isEmpty())
            <div class="pt-12 border-t border-slate-800/80">
                <h3 class="text-2xl font-serif font-bold text-white mb-8">Related Components</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $rel)
                        @include('partials.product-card', [
                            'product' => $rel,
                            'imageHeightClass' => 'h-40',
                            'showDescription' => false,
                            'showFeaturedBadge' => false,
                            'titleClass' => 'text-sm',
                        ])
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

<script>
    const productDetailConfig = {
        id: @json($product->id),
        name: @json($product->name),
        brand: @json($product->brand),
        baseSku: @json($product->sku),
        basePrice: @json($initialPrice),
        baseStock: @json($initialStock),
        primaryImage: @json($product->primary_image_url),
        variantLabel: @json($variantLabel),
        url: @json(route('products.show', $product->slug)),
        whatsappNumber: @json($whatsappNumber),
        variants: @json($variantsPayload)
    };

    function setMainPreviewImage(src) {
        const mainImg = document.getElementById('main-preview-image');
        const imgWrap = document.getElementById('main-preview-image-wrap');
        const placeholder = document.getElementById('main-placeholder-icon');

        if (src) {
            if (mainImg) mainImg.src = src;
            if (imgWrap) imgWrap.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        } else {
            if (mainImg) mainImg.removeAttribute('src');
            if (imgWrap) imgWrap.classList.add('hidden');
            if (placeholder) placeholder.classList.remove('hidden');
        }
    }

    function switchPreviewImage(src, thumbnailEl) {
        setMainPreviewImage(src);
        document.querySelectorAll('.gallery-thumbnail').forEach(function (el) {
            el.classList.remove('border-brand-gold');
            el.classList.add('border-slate-800');
        });
        if (thumbnailEl) {
            thumbnailEl.classList.remove('border-slate-800');
            thumbnailEl.classList.add('border-brand-gold');
        }
    }

    function switchProductDetailTab(tabName) {
        const infoPanel = document.getElementById('detail-tab-info');
        const servicesPanel = document.getElementById('detail-tab-services');

        if (infoPanel && servicesPanel) {
            infoPanel.classList.toggle('hidden', tabName !== 'info');
            servicesPanel.classList.toggle('hidden', tabName !== 'services');
        }

        document.querySelectorAll('.detail-tab-btn').forEach(function (btn) {
            const isActive = btn.getAttribute('data-detail-tab') === tabName;
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            if (isActive) {
                btn.classList.add('text-brand-gold', 'border-brand-gold');
                btn.classList.remove('text-slate-400', 'border-transparent');
            } else {
                btn.classList.remove('text-brand-gold', 'border-brand-gold');
                btn.classList.add('text-slate-400', 'border-transparent');
            }
        });
    }

    (function initProductInteractiveControls() {
        const variantSelect = document.getElementById('variant-selector');
        const qtyInput = document.getElementById('quantity-input');
        const qtyDec = document.getElementById('qty-decrease');
        const qtyInc = document.getElementById('qty-increase');
        const displayPrice = document.getElementById('display-price');
        const displayTotalWrap = document.getElementById('display-total-wrap');
        const displayTotal = document.getElementById('display-total');
        const displaySku = document.getElementById('display-sku');
        const skuContainer = document.getElementById('sku-container');
        const stockBadge = document.getElementById('stock-status-badge');
        const stockDot = document.getElementById('stock-status-dot');
        const stockText = document.getElementById('stock-status-text');
        const whatsappBtn = document.getElementById('whatsapp-order-btn');

        function formatLkr(amount) {
            const num = Number(amount || 0);
            return 'LKR ' + num.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function applyStockBadge(status) {
            if (!stockBadge || !stockText || !stockDot) return;
            stockText.textContent = status;

            stockBadge.classList.remove(
                'bg-emerald-500/15', 'text-emerald-400', 'border-emerald-500/30',
                'bg-amber-500/15', 'text-amber-400', 'border-amber-500/30',
                'bg-rose-500/15', 'text-rose-400', 'border-rose-500/30'
            );
            stockDot.classList.remove('bg-emerald-400', 'bg-amber-400', 'bg-rose-400');

            if (status === 'Pre-Order') {
                stockBadge.classList.add('bg-amber-500/15', 'text-amber-400', 'border-amber-500/30');
                stockDot.classList.add('bg-amber-400');
            } else if (status === 'Out of Stock') {
                stockBadge.classList.add('bg-rose-500/15', 'text-rose-400', 'border-rose-500/30');
                stockDot.classList.add('bg-rose-400');
            } else {
                stockBadge.classList.add('bg-emerald-500/15', 'text-emerald-400', 'border-emerald-500/30');
                stockDot.classList.add('bg-emerald-400');
            }
        }

        function syncSelectionState(shouldUpdateImage = true) {
            let selectedPrice = productDetailConfig.basePrice;
            let selectedLabel = null;
            let selectedSku = productDetailConfig.baseSku;
            let selectedStock = productDetailConfig.baseStock;
            let selectedImage = productDetailConfig.primaryImage;

            if (variantSelect && productDetailConfig.variants.length > 0) {
                const idx = parseInt(variantSelect.value, 10) || 0;
                const variant = productDetailConfig.variants[idx];
                if (variant) {
                    selectedPrice = variant.price;
                    selectedLabel = variant.label;
                    selectedSku = variant.sku || productDetailConfig.baseSku;
                    selectedStock = variant.stock_status || productDetailConfig.baseStock;
                    selectedImage = variant.image_url || productDetailConfig.primaryImage;
                }
            }

            if (shouldUpdateImage) {
                setMainPreviewImage(selectedImage);
                document.querySelectorAll('.gallery-thumbnail').forEach(function (el) {
                    const isMatch = Boolean(selectedImage) && el.getAttribute('data-gallery-src') === selectedImage;
                    el.classList.toggle('border-brand-gold', isMatch);
                    el.classList.toggle('border-slate-800', !isMatch);
                });
            }

            let qty = parseInt(qtyInput ? qtyInput.value : '1', 10);
            if (isNaN(qty) || qty < 1) {
                qty = 1;
                if (qtyInput) qtyInput.value = '1';
            }

            if (displayPrice) {
                displayPrice.textContent = formatLkr(selectedPrice);
            }

            if (displayTotalWrap && displayTotal) {
                if (qty > 1) {
                    displayTotal.textContent = formatLkr(selectedPrice * qty);
                    displayTotalWrap.classList.remove('hidden');
                } else {
                    displayTotalWrap.classList.add('hidden');
                }
            }

            if (displaySku && skuContainer) {
                if (selectedSku) {
                    displaySku.textContent = selectedSku;
                    skuContainer.classList.remove('hidden');
                } else {
                    skuContainer.classList.add('hidden');
                }
            }

            applyStockBadge(selectedStock);

            if (whatsappBtn) {
                let message = "Hi BT Industrial Automation,\n\nI am interested in the following product:\n";
                message += "*Product:* " + productDetailConfig.name + "\n";
                if (productDetailConfig.brand) {
                    message += "*Brand:* " + productDetailConfig.brand + "\n";
                }
                if (selectedSku) {
                    message += "*SKU:* " + selectedSku + "\n";
                }
                if (selectedLabel) {
                    message += "*" + productDetailConfig.variantLabel + ":* " + selectedLabel + "\n";
                }
                if (selectedPrice > 0) {
                    message += "*Unit Price:* " + formatLkr(selectedPrice) + "\n";
                }
                message += "*Quantity:* " + qty + "\n";
                if (qty > 1 && selectedPrice > 0) {
                    message += "*Total Estimate:* " + formatLkr(selectedPrice * qty) + "\n";
                }
                message += "*Link:* " + productDetailConfig.url + "\n\nPlease let me know how I can order this.";

                whatsappBtn.href = "https://wa.me/" + productDetailConfig.whatsappNumber + "?text=" + encodeURIComponent(message);
            }
        }

        if (variantSelect) {
            variantSelect.addEventListener('change', function () {
                syncSelectionState(true);
            });
        }

        if (qtyDec && qtyInput) {
            qtyDec.addEventListener('click', function () {
                const current = parseInt(qtyInput.value, 10) || 1;
                if (current > 1) {
                    qtyInput.value = String(current - 1);
                    syncSelectionState(false);
                }
            });
        }

        if (qtyInc && qtyInput) {
            qtyInc.addEventListener('click', function () {
                const current = parseInt(qtyInput.value, 10) || 1;
                if (current < 999) {
                    qtyInput.value = String(current + 1);
                    syncSelectionState(false);
                }
            });
        }

        if (qtyInput) {
            qtyInput.addEventListener('input', function () { syncSelectionState(false); });
            qtyInput.addEventListener('change', function () { syncSelectionState(false); });
        }

        const addToQuoteBtn = document.getElementById('add-to-quote-list-btn');
        if (addToQuoteBtn) {
            addToQuoteBtn.addEventListener('click', function () {
                let selectedPrice = productDetailConfig.basePrice;
                let selectedLabel = null;
                let selectedSku = productDetailConfig.baseSku;
                if (variantSelect && productDetailConfig.variants.length > 0) {
                    const idx = parseInt(variantSelect.value, 10) || 0;
                    const variant = productDetailConfig.variants[idx];
                    if (variant) {
                        selectedPrice = variant.price;
                        selectedLabel = variant.label;
                        selectedSku = variant.sku || productDetailConfig.baseSku;
                    }
                }
                const qty = Math.max(1, parseInt(qtyInput ? qtyInput.value : '1', 10) || 1);
                if (typeof window.btAddToQuoteList === 'function') {
                    window.btAddToQuoteList({
                        product_id: productDetailConfig.id,
                        name: productDetailConfig.name,
                        sku: selectedSku,
                        variant_label: selectedLabel,
                        price: selectedPrice,
                        url: productDetailConfig.url,
                        qty: qty
                    });
                    const span = addToQuoteBtn.querySelector('span');
                    if (span) {
                        const prev = span.textContent;
                        span.textContent = 'Added to Quote List';
                        setTimeout(function () { span.textContent = prev; }, 1600);
                    }
                }
            });
        }

        syncSelectionState(true);
    })();
</script>
@endsection
