@csrf

<!-- CropperJS CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

@php
    $isEdit = isset($product);
    $services = $isEdit ? $product->resolvedServicesIncluded() : \App\Models\Product::DEFAULT_SERVICES;
    $existingVariants = $isEdit ? $product->variants->map(fn ($v) => [
        'id' => $v->id,
        'label' => $v->label,
        'variant_sku' => $v->variant_sku,
        'image_url' => $v->image_url,
        'resolved_image_url' => $v->resolved_image_url,
        'price' => $v->price,
        'stock_status' => $v->stock_status,
        'stock_qty' => $v->stock_qty ?? 0,
        'low_stock_threshold' => $v->low_stock_threshold ?? 5,
    ])->values()->all() : [];

    $initialVariantLabel = old('variant_label', $isEdit ? ($product->variant_label ?: 'Model / Option') : 'Model / Option');

    $initialAutoOutOfStock = (bool) old('auto_out_of_stock', $isEdit ? ($product->auto_out_of_stock ?? true) : true);

    $existingFeatures = ($isEdit && is_array($product->performance_features))
        ? $product->performance_features
        : [];

    $existingProtectionsText = ($isEdit && is_array($product->protections))
        ? implode("\n", $product->protections)
        : '';
@endphp

<div class="space-y-8">
    <!-- 1. Basic Info Grid -->
    <div class="space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Category selection -->
            <div>
                <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Category *</label>
                <select id="category_id" name="category_id" required
                        class="appearance-none rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300">
                    <option value="" disabled {{ !$isEdit ? 'selected' : '' }}>Select a Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $isEdit ? $product->category_id : '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Brand / Manufacturer -->
            <div>
                <label for="brand" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Brand / Manufacturer</label>
                <input id="brand" name="brand" type="text"
                       value="{{ old('brand', $isEdit ? $product->brand : '') }}"
                       class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300"
                       placeholder="e.g. Siemens, AStar, Omron">
            </div>

            <!-- Product Name -->
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Product Name *</label>
                <input id="name" name="name" type="text" required
                       value="{{ old('name', $isEdit ? $product->name : '') }}"
                       class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300"
                       placeholder="e.g. AS180 Industrial Duty VFD">
            </div>

            <!-- SKU / Model Code -->
            <div>
                <label for="sku" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">SKU / Model Code</label>
                <input id="sku" name="sku" type="text"
                       value="{{ old('sku', $isEdit ? $product->sku : '') }}"
                       class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white font-mono focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300"
                       placeholder="e.g. AS180-0.75G-3">
            </div>
        </div>

        <!-- Inventory & Stock (Basic Info) -->
        <div class="bg-[#0a101d]/70 border border-[#1e293b] rounded-xl p-5 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#1e293b] pb-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-white">Inventory and Stock (Basic Info)</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/15 border border-amber-500/30 text-amber-400">Admin Controls</span>
                </div>
                <span class="text-[11px] text-slate-500 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Quantities &amp; alert thresholds are strictly hidden from customers
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 items-start">
                <!-- Base Price -->
                <div>
                    <label for="price" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Base Price (LKR)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0"
                           value="{{ old('price', $isEdit ? $product->price : '') }}"
                           class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300"
                           placeholder="e.g. 79500.00">
                    <span class="text-[10px] text-slate-500 mt-1 block">Auto-filled from lowest variant if left blank.</span>
                </div>

                <!-- Public Stock Status -->
                <div>
                    <label for="stock_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Public Stock Status *</label>
                    <select id="stock_status" name="stock_status" required
                            class="appearance-none rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300">
                        @foreach(\App\Models\Product::STOCK_STATUSES as $st)
                            <option value="{{ $st }}" {{ old('stock_status', $isEdit ? ($product->stock_status ?? 'In Stock') : 'In Stock') === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-[10px] text-slate-500 mt-1 block">Badge shown publicly on storefront.</span>
                </div>

                <!-- Stock Quantity (Admin Only) -->
                <div>
                    <label for="stock_qty" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Stock Quantity (Admin Only)</label>
                    <div class="relative">
                        <input id="stock_qty" name="stock_qty" type="number" min="0" step="1"
                               value="{{ old('stock_qty', $isEdit ? ($product->stock_qty ?? 0) : 0) }}"
                               class="rounded-xl block w-full pl-4 pr-10 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white font-mono focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300"
                               placeholder="0">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none" title="Hidden on public website">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </span>
                    </div>
                    <span class="text-[10px] text-slate-500 mt-1 block">Hidden on public website</span>
                </div>

                <!-- Low Stock Alert Threshold -->
                <div>
                    <label for="low_stock_threshold" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Low Stock Alert At</label>
                    <input id="low_stock_threshold" name="low_stock_threshold" type="number" min="0" step="1"
                           value="{{ old('low_stock_threshold', $isEdit ? ($product->low_stock_threshold ?? 5) : 5) }}"
                           class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white font-mono focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300"
                           placeholder="5">
                    <span class="text-[10px] text-slate-500 mt-1 block">Alert admin when stock &le; threshold</span>
                </div>
            </div>

            <!-- Auto Out-of-Stock Toggle -->
            <div class="pt-3 border-t border-[#1e293b]/80 flex flex-wrap items-center justify-between gap-3">
                <label for="auto_out_of_stock" class="inline-flex items-center gap-3 cursor-pointer select-none">
                    <input type="hidden" name="auto_out_of_stock" value="0">
                    <div class="relative inline-flex items-center">
                        <input id="auto_out_of_stock" name="auto_out_of_stock" type="checkbox" value="1"
                               {{ $initialAutoOutOfStock ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:bg-amber-500 transition-colors after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                    </div>
                    <span class="text-sm text-slate-200 font-medium">Auto-switch public status to Out of Stock when quantity hits 0</span>
                </label>
                <span id="base-stock-alert-hint" class="text-[11px] font-semibold"></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
            <!-- Primary Product Image -->
            <div>
                <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Primary Product Image</label>
                <input id="image" name="image" type="file" accept="image/*"
                       class="rounded-xl block w-full px-3 py-2 bg-slate-900 border border-[#1e293b] text-xs text-slate-300 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-slate-800 file:text-amber-400 file:font-semibold hover:file:bg-slate-700 cursor-pointer">
                <input type="hidden" name="cropped_primary_image" id="cropped_primary_image">
                <span class="text-[10px] text-slate-500 mt-1 block">JPG, PNG, WebP up to 2MB (crop preview).</span>

                <div id="cropped-preview-container" class="hidden mt-2 flex items-center gap-3 bg-slate-900/60 p-2.5 rounded-lg border border-brand-gold/40">
                    <img id="cropped-preview-thumbnail" src="" alt="Cropped Preview" class="w-10 h-10 object-cover rounded border border-brand-gold/20">
                    <span class="text-[11px] font-semibold text-brand-gold">Cropped Image Ready</span>
                </div>

                @if($isEdit && $product->primary_image_url)
                    <div id="current-image-preview-box" class="mt-2 flex items-center gap-2.5 bg-slate-900/60 p-2 rounded-lg border border-[#1e293b]">
                        <img src="{{ $product->primary_image_url }}" alt="Preview" class="w-9 h-9 object-contain rounded">
                        <span class="text-[11px] text-slate-400 truncate">{{ basename($product->image ?? $product->primary_image_url) }}</span>
                    </div>
                @endif
            </div>

            <!-- Datasheet / Manual PDF Upload -->
            <div>
                <label for="datasheet_pdf" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Datasheet PDF Upload</label>
                <input id="datasheet_pdf" name="datasheet_pdf" type="file" accept=".pdf,application/pdf"
                       class="rounded-xl block w-full px-3 py-2 bg-slate-900 border border-[#1e293b] text-xs text-slate-300 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-slate-800 file:text-amber-400 file:font-semibold hover:file:bg-slate-700 cursor-pointer">
                <span class="text-[10px] text-slate-500 mt-1 block">Technical datasheet PDF (Max 5MB) or paste URL below.</span>

                <input id="datasheet_url" name="datasheet_url" type="url"
                       value="{{ old('datasheet_url', ($isEdit && \Illuminate\Support\Str::startsWith($product->datasheet_path ?? '', ['http://', 'https://'])) ? $product->datasheet_path : '') }}"
                       placeholder="Or external PDF URL (https://...)"
                       class="mt-2 rounded-lg block w-full px-3 py-1.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-xs text-slate-200 focus:outline-none focus:border-amber-500">

                @if($isEdit && $product->datasheet_url)
                    <div class="mt-2 flex items-center justify-between gap-2 bg-slate-900/60 px-2.5 py-1.5 rounded-lg border border-[#1e293b] text-[11px]">
                        <a href="{{ $product->datasheet_url }}" target="_blank" class="text-amber-400 hover:underline truncate">View Current PDF</a>
                        <label class="inline-flex items-center gap-1 text-rose-400 cursor-pointer shrink-0">
                            <input type="checkbox" name="remove_datasheet" value="1" class="rounded bg-slate-800 border-slate-600 text-rose-500">
                            Remove
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <!-- Featured Switch -->
        <div class="flex items-center pt-1">
            <input id="is_featured" name="is_featured" type="checkbox" value="1"
                   {{ old('is_featured', $isEdit && $product->is_featured) ? 'checked' : '' }}
                   class="h-4 w-4 text-amber-500 focus:ring-amber-500 border-slate-600 bg-slate-900 rounded cursor-pointer">
            <label for="is_featured" class="ml-2 block text-sm text-slate-300 cursor-pointer">
                Featured Component (Showcase on the homepage)
            </label>
        </div>
    </div>

    <!-- 2. Gallery Images Row -->
    <div class="pt-6 border-t border-[#1e293b] space-y-3">
        <div>
            <label for="gallery" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Product Gallery Images</label>
            <input id="gallery" name="gallery[]" type="file" accept="image/*" multiple
                   class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-amber-400 file:font-semibold hover:file:bg-slate-700 cursor-pointer">
            <span class="text-[10px] text-slate-500">Optional. Upload multiple gallery photos (JPG, PNG, WebP up to 2MB each).</span>
        </div>

        @if($isEdit && $product->galleryImages->count() > 0)
            <div class="mt-4">
                <span class="text-xs font-semibold text-slate-400 block mb-2">Current Gallery:</span>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-900/60 p-4 rounded-xl border border-[#1e293b]">
                    @foreach($product->galleryImages as $galleryImage)
                        <div id="gallery-image-{{ $galleryImage->id }}" class="relative group aspect-square bg-[#0a101d] rounded-lg overflow-hidden border border-[#1e293b] transition-all duration-300">
                            <img src="{{ $galleryImage->url }}" alt="Gallery Image" class="w-full h-full object-contain p-1">
                            <button type="button" onclick="deleteGalleryImage({{ $galleryImage->id }})"
                                    class="absolute top-1.5 right-1.5 p-1 bg-red-950/80 border border-red-900/50 hover:bg-red-900 text-red-300 hover:text-white rounded-lg shadow transition-colors duration-200 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- 3. Product Variants Section (Options & Per-Variant Images) -->
    <div class="pt-6 border-t border-[#1e293b]">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 mb-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Product Variants (Options and Images)</label>
                <p class="text-[11px] text-slate-500 mt-0.5">Optional. Define model/size/power options with dedicated photos, SKUs, pricing, and stock.</p>
            </div>
            <button type="button" onclick="addVariantRow()"
                    class="px-3.5 py-1.5 rounded-xl bg-amber-500/10 border border-amber-500/40 hover:border-amber-400 text-amber-400 hover:bg-amber-500 hover:text-slate-950 text-xs font-bold transition-all cursor-pointer shrink-0">
                + Add Variant
            </button>
        </div>

        <!-- Variant Dropdown Label Input -->
        <div class="mb-4 max-w-md">
            <label for="variant_label" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                Variant Dropdown Label <span class="text-slate-500 font-normal normal-case">(e.g. KW / HP, Screen Size, Model)</span>
            </label>
            <input id="variant_label" name="variant_label" type="text"
                   value="{{ $initialVariantLabel }}"
                   placeholder="e.g. KW / HP, Screen Size, Model"
                   class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all">
        </div>

        <div class="bg-[#0a101d]/80 border border-[#1e293b] rounded-xl overflow-hidden">
            <p class="md:hidden text-[11px] text-amber-400/90 mb-2">Swipe horizontally to inspect or edit all variant columns &rarr;</p>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[900px]">
                    <thead>
                        <tr class="bg-slate-900/70 border-b border-[#1e293b] text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="py-2.5 px-3 w-24">Image</th>
                            <th class="py-2.5 px-3">Variant Option</th>
                            <th class="py-2.5 px-3">Variant SKU</th>
                            <th class="py-2.5 px-3">Price (LKR)</th>
                            <th class="py-2.5 px-3">Stock Qty (Admin)</th>
                            <th class="py-2.5 px-3">Low Alert</th>
                            <th class="py-2.5 px-3">Public Status</th>
                            <th class="py-2.5 px-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="variants-container" class="divide-y divide-[#1e293b]">
                        <!-- Dynamic variant rows injected here -->
                    </tbody>
                </table>
            </div>
            <div id="variants-empty-hint" class="px-4 py-4 text-center text-xs text-slate-500">
                No variants added. Single base price and stock quantity will be used (click <strong>+ Add Variant</strong> to add options).
            </div>
        </div>

        <p class="mt-2.5 text-[11px] text-slate-500 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>Tip: Selecting a variant on the website automatically switches the main product image to its assigned variant photo.</span>
        </p>
    </div>

    <!-- 4. Description & Documentation (Tabbed UI) -->
    <div class="pt-6 border-t border-[#1e293b]">
        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-3">Description and Documentation</label>

        <!-- Tab Navigation -->
        <div class="flex flex-wrap items-center gap-6 border-b border-[#1e293b] mb-5">
            <button type="button" data-doc-tab="intro"
                    class="doc-tab-btn pb-3 text-sm font-semibold border-b-2 border-amber-500 text-amber-400 transition-colors cursor-pointer">
                Introduction
            </button>
            <button type="button" data-doc-tab="features"
                    class="doc-tab-btn pb-3 text-sm font-semibold border-b-2 border-transparent text-slate-400 hover:text-white transition-colors cursor-pointer">
                Features and Protection
            </button>
            <button type="button" data-doc-tab="services"
                    class="doc-tab-btn pb-3 text-sm font-semibold border-b-2 border-transparent text-slate-400 hover:text-white transition-colors cursor-pointer">
                Services Included
            </button>
        </div>

        <!-- Tab 1: Introduction -->
        <div id="doc-panel-intro" class="doc-tab-panel space-y-4">
            <div class="bg-[#0a101d] border border-[#1e293b] rounded-xl overflow-hidden">
                <!-- Rich Text Formatting Toolbar -->
                <div class="flex flex-wrap items-center gap-1.5 px-3 py-2 bg-slate-900/70 border-b border-[#1e293b]">
                    <button type="button" onclick="formatIntro('bold')" class="px-2.5 py-1.5 min-w-[32px] min-h-[32px] inline-flex items-center justify-center rounded text-xs font-bold text-slate-300 hover:bg-slate-800 hover:text-amber-400 cursor-pointer" title="Bold">B</button>
                    <button type="button" onclick="formatIntro('italic')" class="px-2.5 py-1.5 min-w-[32px] min-h-[32px] inline-flex items-center justify-center rounded text-xs italic font-serif text-slate-300 hover:bg-slate-800 hover:text-amber-400 cursor-pointer" title="Italic">I</button>
                    <button type="button" onclick="formatIntro('formatBlock', 'h3')" class="px-2.5 py-1.5 min-w-[32px] min-h-[32px] inline-flex items-center justify-center rounded text-xs font-bold text-slate-300 hover:bg-slate-800 hover:text-amber-400 cursor-pointer" title="Heading">H2</button>
                    <button type="button" onclick="formatIntro('insertUnorderedList')" class="px-2.5 py-1.5 min-h-[32px] inline-flex items-center justify-center rounded text-xs text-slate-300 hover:bg-slate-800 hover:text-amber-400 cursor-pointer" title="Bullet List">&bull; List</button>
                    <button type="button" onclick="insertIntroLink()" class="px-2.5 py-1.5 min-h-[32px] inline-flex items-center justify-center rounded text-xs text-slate-300 hover:bg-slate-800 hover:text-amber-400 cursor-pointer" title="Insert Link">Link</button>
                </div>
                <div id="intro-editor" contenteditable="true"
                     class="min-h-[140px] p-4 text-sm text-slate-200 focus:outline-none prose prose-invert max-w-none leading-relaxed">{!! old('introduction', $isEdit ? $product->introduction : '') !!}</div>
                <textarea id="introduction-input" name="introduction" class="hidden">{{ old('introduction', $isEdit ? $product->introduction : '') }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Short Catalog Summary (Optional)</label>
                <textarea id="description" name="description" rows="2"
                          class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all duration-300"
                          placeholder="Brief summary shown on catalog cards (auto-generated from Introduction if left blank)">{{ old('description', $isEdit ? $product->description : '') }}</textarea>
            </div>
        </div>

        <!-- Tab 2: Features & Protection -->
        <div id="doc-panel-features" class="doc-tab-panel hidden space-y-6">
            <div>
                <div class="flex items-center justify-between gap-4 mb-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Performance Features</label>
                        <p class="text-[11px] text-slate-500">Add key performance highlights (e.g. Energy-Saving Mode, Rapid Dynamic Response)</p>
                    </div>
                    <button type="button" onclick="addFeatureRow()"
                            class="px-3 py-1.5 rounded-xl bg-amber-500/10 border border-amber-500/40 hover:border-amber-400 text-amber-400 text-xs font-bold cursor-pointer">
                        + Add Feature
                    </button>
                </div>
                <div id="features-container" class="space-y-3"></div>
            </div>

            <div>
                <label for="protections_text" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Converter and Motor Protection (One item per line)</label>
                <textarea id="protections_text" name="protections_text" rows="4"
                          class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all"
                          placeholder="Output current limit&#10;Converter overload protection&#10;Radiator over-temperature protection">{{ old('protections_text', $existingProtectionsText) }}</textarea>
            </div>
        </div>

        <!-- Tab 3: Services Included -->
        <div id="doc-panel-services" class="doc-tab-panel hidden space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <label class="flex items-start gap-3 p-4 rounded-xl bg-slate-900/70 border border-[#1e293b] cursor-pointer hover:border-amber-500/40 transition-colors">
                    <input type="checkbox" name="service_phone" value="1"
                           {{ old('service_phone', $services['phone_support'] ?? true) ? 'checked' : '' }}
                           class="mt-0.5 h-4 w-4 rounded text-amber-500 bg-slate-800 border-slate-600 focus:ring-amber-500">
                    <div>
                        <span class="text-sm font-semibold text-white block">Phone Support</span>
                        <span class="text-xs text-slate-400">Unlimited Sri Lanka Based Phone Support</span>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-4 rounded-xl bg-slate-900/70 border border-[#1e293b] cursor-pointer hover:border-amber-500/40 transition-colors">
                    <input type="checkbox" name="service_engineer" value="1"
                           {{ old('service_engineer', $services['engineer_support'] ?? true) ? 'checked' : '' }}
                           class="mt-0.5 h-4 w-4 rounded text-amber-500 bg-slate-800 border-slate-600 focus:ring-amber-500">
                    <div>
                        <span class="text-sm font-semibold text-white block">Engineer Support</span>
                        <span class="text-xs text-slate-400">Access To Our Team Of Engineers</span>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-4 rounded-xl bg-slate-900/70 border border-[#1e293b] cursor-pointer hover:border-amber-500/40 transition-colors">
                    <input type="checkbox" name="service_warranty" value="1"
                           {{ old('service_warranty', $services['warranty_claims'] ?? true) ? 'checked' : '' }}
                           class="mt-0.5 h-4 w-4 rounded text-amber-500 bg-slate-800 border-slate-600 focus:ring-amber-500">
                    <div>
                        <span class="text-sm font-semibold text-white block">Warranty Claims</span>
                        <span class="text-xs text-slate-400">Hassle Free Warranty Claims</span>
                    </div>
                </label>
            </div>

            <div>
                <label for="service_custom_notes" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Optional Custom Service Notes</label>
                <input id="service_custom_notes" name="service_custom_notes" type="text"
                       value="{{ old('service_custom_notes', $services['custom_notes'] ?? '') }}"
                       placeholder="e.g. Free on-site commissioning for 15kW+ units in Western Province"
                       class="rounded-xl block w-full px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 text-sm">
            </div>
        </div>
    </div>

    <!-- 5. Technical Specifications Dynamic Builder -->
    <div class="pt-6 border-t border-[#1e293b]">
        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Technical Specifications</label>
        <div id="specs-container" class="space-y-3"></div>
        <button type="button" onclick="addSpecRow()"
                class="mt-3 text-xs bg-slate-900 border border-brand-gold/30 hover:border-brand-gold text-brand-gold hover:bg-brand-gold hover:text-slate-950 font-bold px-4 py-2 rounded-xl transition-all duration-300 cursor-pointer">
            + Add Specification Row
        </button>
    </div>
</div>

<script>
    function escapeAttr(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function updateVariantsEmptyHint() {
        const container = document.getElementById('variants-container');
        const hint = document.getElementById('variants-empty-hint');
        if (!container || !hint) return;
        hint.style.display = container.children.length > 0 ? 'none' : 'block';
    }

    function refreshVariantRowHighlight(rowEl) {
        if (!rowEl) return;
        const qtyInput = rowEl.querySelector('.variant-qty-input');
        const threshInput = rowEl.querySelector('.variant-thresh-input');
        const badge = rowEl.querySelector('.variant-stock-badge');
        if (!qtyInput || !threshInput || !badge) return;

        const qty = Math.max(0, parseInt(qtyInput.value || '0', 10) || 0);
        const thresh = Math.max(0, parseInt(threshInput.value || '0', 10) || 0);

        rowEl.classList.remove('bg-amber-500/10', 'border-l-2', 'border-l-amber-500', 'bg-rose-500/10', 'border-l-rose-500');
        if (qty === 0) {
            rowEl.classList.add('bg-rose-500/10', 'border-l-2', 'border-l-rose-500');
            badge.innerHTML = `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-500/15 border border-rose-500/35 text-rose-400 text-[10px] font-semibold">Empty (0)</span>`;
        } else if (qty <= thresh) {
            rowEl.classList.add('bg-amber-500/10', 'border-l-2', 'border-l-amber-500');
            badge.innerHTML = `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-500/15 border border-amber-500/35 text-amber-400 text-[10px] font-semibold">Low Stock (${qty})</span>`;
        } else {
            badge.innerHTML = `<span class="inline-flex items-center gap-1 text-emerald-400 text-[10px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> OK</span>`;
        }
    }

    let variantRowCounter = 0;

    function addVariantRow(label = '', sku = '', price = '', stockStatus = 'In Stock', stockQty = 0, lowThreshold = 5, variantId = '', existingImageUrl = '', resolvedImageUrl = '') {
        const container = document.getElementById('variants-container');
        const idx = variantRowCounter++;
        const rowId = 'var-' + idx + '-' + Math.random().toString(36).slice(2, 6);
        const statuses = ['In Stock', 'Pre-Order', 'Out of Stock'];
        const optionsHtml = statuses.map(s => `<option value="${s}" ${s === stockStatus ? 'selected' : ''}>${s}</option>`).join('');
        const hasImg = Boolean(resolvedImageUrl);

        const html = `
            <tr id="${rowId}" class="transition-colors">
                <td class="p-3 align-top">
                    <input type="hidden" name="variants[${idx}][existing_image_url]" value="${escapeAttr(existingImageUrl)}" class="variant-existing-img-input">
                    <input type="hidden" name="variants[${idx}][remove_image]" value="0" class="variant-remove-img-input">
                    <input type="file" name="variants[${idx}][image_file]" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden variant-file-input">

                    <div class="flex flex-col items-center gap-1.5 w-20">
                        <div class="relative w-12 h-12 rounded-lg bg-slate-900 border border-[#1e293b] overflow-hidden flex items-center justify-center shrink-0">
                            <img src="${escapeAttr(resolvedImageUrl)}" alt="Variant photo"
                                 class="variant-img-preview w-full h-full object-contain p-0.5 ${hasImg ? '' : 'hidden'}">
                            <svg class="variant-img-placeholder w-5 h-5 text-slate-600 ${hasImg ? 'hidden' : ''}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <button type="button" title="Remove variant image (revert to primary photo)"
                                    class="variant-img-clear ${hasImg ? '' : 'hidden'} absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-rose-950/90 border border-rose-500/40 text-rose-300 hover:bg-rose-600 hover:text-white text-[10px] leading-none flex items-center justify-center cursor-pointer">&times;</button>
                        </div>
                        <button type="button"
                                class="variant-upload-btn px-2.5 py-0.5 rounded-md bg-slate-900 border border-[#1e293b] hover:border-amber-500/60 text-[10px] font-semibold text-slate-300 hover:text-amber-400 transition-colors cursor-pointer">
                            ${hasImg ? 'Change' : 'Upload'}
                        </button>
                    </div>
                </td>
                <td class="p-3 align-top">
                    <input type="hidden" name="variants[${idx}][id]" value="${escapeAttr(variantId)}">
                    <input type="text" name="variants[${idx}][label]" value="${escapeAttr(label)}" placeholder="e.g. 0.75kW / 1HP or 7 inch"
                           class="w-full bg-slate-900 border border-[#1e293b] rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                </td>
                <td class="p-3 align-top">
                    <input type="text" name="variants[${idx}][variant_sku]" value="${escapeAttr(sku)}" placeholder="Optional SKU"
                           class="w-full bg-slate-900 border border-[#1e293b] rounded-lg px-3 py-2 text-sm font-mono text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                </td>
                <td class="p-3 align-top">
                    <input type="number" step="0.01" min="0" name="variants[${idx}][price]" value="${escapeAttr(price)}" placeholder="79500"
                           class="w-full bg-slate-900 border border-[#1e293b] rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                </td>
                <td class="p-3 align-top">
                    <div class="flex items-center gap-2">
                        <input type="number" min="0" step="1" name="variants[${idx}][stock_qty]" value="${escapeAttr(stockQty)}"
                               class="variant-qty-input w-20 bg-slate-900 border border-[#1e293b] rounded-lg px-2.5 py-2 text-sm font-mono text-white focus:outline-none focus:border-amber-500">
                        <span class="variant-stock-badge shrink-0"></span>
                    </div>
                </td>
                <td class="p-3 align-top">
                    <input type="number" min="0" step="1" name="variants[${idx}][low_stock_threshold]" value="${escapeAttr(lowThreshold)}"
                           class="variant-thresh-input w-20 bg-slate-900 border border-[#1e293b] rounded-lg px-2.5 py-2 text-sm font-mono text-white focus:outline-none focus:border-amber-500">
                </td>
                <td class="p-3 align-top min-w-[140px]">
                    <select name="variants[${idx}][stock_status]" class="w-full bg-slate-900 border border-[#1e293b] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                        ${optionsHtml}
                    </select>
                </td>
                <td class="p-3 align-top text-right">
                    <button type="button" onclick="document.getElementById('${rowId}').remove(); updateVariantsEmptyHint();"
                            class="text-rose-400 hover:text-rose-300 p-2 cursor-pointer" title="Remove Variant">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </td>
            </tr>
        `;
        container.insertAdjacentHTML('beforeend', html);
        const rowEl = document.getElementById(rowId);
        const sel = rowEl ? rowEl.querySelector('select') : null;
        if (sel && window.enhanceAdminSelect) {
            window.enhanceAdminSelect(sel);
        }
        const qtyInput = rowEl ? rowEl.querySelector('.variant-qty-input') : null;
        const threshInput = rowEl ? rowEl.querySelector('.variant-thresh-input') : null;
        [qtyInput, threshInput].forEach(el => {
            if (el) el.addEventListener('input', () => refreshVariantRowHighlight(rowEl));
        });

        // Variant image upload / clear controls
        const fileInput = rowEl.querySelector('.variant-file-input');
        const uploadBtn = rowEl.querySelector('.variant-upload-btn');
        const previewImg = rowEl.querySelector('.variant-img-preview');
        const placeholderSvg = rowEl.querySelector('.variant-img-placeholder');
        const clearBtn = rowEl.querySelector('.variant-img-clear');
        const removeHidden = rowEl.querySelector('.variant-remove-img-input');

        if (uploadBtn && fileInput) {
            uploadBtn.addEventListener('click', () => fileInput.click());
            fileInput.addEventListener('change', (e) => {
                const file = e.target.files && e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    previewImg.src = ev.target.result;
                    previewImg.classList.remove('hidden');
                    placeholderSvg.classList.add('hidden');
                    clearBtn.classList.remove('hidden');
                    uploadBtn.textContent = 'Change';
                    removeHidden.value = '0';
                };
                reader.readAsDataURL(file);
            });
        }
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                if (fileInput) fileInput.value = '';
                previewImg.src = '';
                previewImg.classList.add('hidden');
                placeholderSvg.classList.remove('hidden');
                clearBtn.classList.add('hidden');
                uploadBtn.textContent = 'Upload';
                removeHidden.value = '1';
            });
        }

        refreshVariantRowHighlight(rowEl);
        updateVariantsEmptyHint();
    }

    function addFeatureRow(title = '', desc = '') {
        const container = document.getElementById('features-container');
        const rowId = 'pf-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7);
        const html = `
            <div id="${rowId}" class="grid grid-cols-1 md:grid-cols-12 gap-3 bg-slate-900/50 border border-[#1e293b] rounded-xl p-3 items-start">
                <div class="md:col-span-4">
                    <input type="text" name="pf_titles[]" value="${escapeAttr(title)}" placeholder="Feature Title (e.g. Energy-Saving Mode)"
                           class="w-full bg-slate-900 border border-[#1e293b] rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                </div>
                <div class="md:col-span-7">
                    <input type="text" name="pf_descriptions[]" value="${escapeAttr(desc)}" placeholder="Brief description of this feature..."
                           class="w-full bg-slate-900 border border-[#1e293b] rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                </div>
                <div class="md:col-span-1 flex justify-end">
                    <button type="button" onclick="document.getElementById('${rowId}').remove()" class="text-rose-400 hover:text-rose-300 p-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    function addSpecRow(key = '', value = '') {
        const container = document.getElementById('specs-container');
        const rowId = 'row-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
        const html = `
            <div id="${rowId}" class="flex items-center gap-3">
                <input type="text" name="spec_keys[]" value="${escapeAttr(key)}" placeholder="Specification Label (e.g. Manufacturer)"
                       class="rounded-xl block w-1/2 px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all">
                <input type="text" name="spec_values[]" value="${escapeAttr(value)}" placeholder="Specification Value (e.g. Siemens)"
                       class="rounded-xl block w-1/2 px-4 py-2.5 bg-slate-900 border border-[#1e293b] placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm transition-all">
                <button type="button" onclick="document.getElementById('${rowId}').remove()" class="text-rose-400 hover:text-rose-300 p-2 shrink-0 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    function formatIntro(cmd, val = null) {
        const editor = document.getElementById('intro-editor');
        if (!editor) return;
        editor.focus();
        document.execCommand(cmd, false, val);
        document.getElementById('introduction-input').value = editor.innerHTML;
    }

    function insertIntroLink() {
        const url = prompt('Enter URL (https://...)');
        if (url) {
            formatIntro('createLink', url);
        }
    }

    async function deleteGalleryImage(id) {
        const confirmed = await window.adminConfirm({
            title: 'Delete Gallery Image',
            message: 'Are you sure you want to permanently remove this gallery image?',
            confirmText: 'Remove Image',
        });
        if (!confirmed) return;

        const csrfToken = document.querySelector('input[name="_token"]').value;
        const container = document.getElementById(`gallery-image-${id}`);

        const galleryDeleteUrl = @json(route('owner.products.gallery-image.destroy', ['id' => '__ID__'])).replace('__ID__', id);
        fetch(galleryDeleteUrl, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                container.classList.add('scale-95', 'opacity-0');
                setTimeout(() => container.remove(), 300);
            } else {
                window.adminNotify('Failed to delete image. Please try again.', 'error');
            }
        })
        .catch(() => window.adminNotify('An error occurred while deleting the image.', 'error'));
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Tab switching for Description & Documentation
        const tabBtns = document.querySelectorAll('.doc-tab-btn');
        const tabPanels = document.querySelectorAll('.doc-tab-panel');
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const target = this.getAttribute('data-doc-tab');
                tabBtns.forEach(b => {
                    b.classList.remove('border-amber-500', 'text-amber-400');
                    b.classList.add('border-transparent', 'text-slate-400');
                });
                this.classList.add('border-amber-500', 'text-amber-400');
                this.classList.remove('border-transparent', 'text-slate-400');

                tabPanels.forEach(p => p.classList.add('hidden'));
                const activePanel = document.getElementById(`doc-panel-${target}`);
                if (activePanel) activePanel.classList.remove('hidden');
            });
        });

        // Sync rich introduction editor
        const introEditor = document.getElementById('intro-editor');
        const introHidden = document.getElementById('introduction-input');
        if (introEditor && introHidden) {
            introEditor.addEventListener('input', () => {
                introHidden.value = introEditor.innerHTML;
            });
            if (introEditor.form || introHidden.closest('form')) {
                introHidden.closest('form').addEventListener('submit', () => {
                    introHidden.value = introEditor.innerHTML;
                });
            }
        }

        // Seed initial Variants
        const initialVariants = @json($existingVariants);
        initialVariants.forEach(v => addVariantRow(
            v.label,
            v.variant_sku || '',
            v.price,
            v.stock_status,
            v.stock_qty ?? 0,
            v.low_stock_threshold ?? 5,
            v.id || '',
            v.image_url || '',
            v.resolved_image_url || ''
        ));
        updateVariantsEmptyHint();

        // Live alert indicator for Base Stock Quantity & Auto Out-of-Stock rule
        const baseQtyInput = document.getElementById('stock_qty');
        const baseThreshInput = document.getElementById('low_stock_threshold');
        const baseAlertHint = document.getElementById('base-stock-alert-hint');
        const autoSwitchInput = document.getElementById('auto_out_of_stock');
        const baseStatusSelect = document.getElementById('stock_status');

        function syncBaseStockHint() {
            if (!baseQtyInput || !baseThreshInput || !baseAlertHint) return;
            const q = Math.max(0, parseInt(baseQtyInput.value || '0', 10) || 0);
            const t = Math.max(0, parseInt(baseThreshInput.value || '0', 10) || 0);
            const auto = autoSwitchInput ? autoSwitchInput.checked : true;
            const st = baseStatusSelect ? baseStatusSelect.value : 'In Stock';

            if (q === 0) {
                baseAlertHint.className = 'text-[11px] font-semibold text-rose-400';
                baseAlertHint.textContent = (auto && st !== 'Pre-Order')
                    ? '0 units: triggers Low Stock Alert and auto-switches Public Status to Out of Stock'
                    : '0 units: triggers Low Stock Alert';
            } else if (q <= t) {
                baseAlertHint.className = 'text-[11px] font-semibold text-amber-400';
                baseAlertHint.textContent = `Low Stock Warning (${q} units left <= min ${t})`;
            } else {
                baseAlertHint.className = 'text-[11px] font-semibold text-emerald-400';
                baseAlertHint.textContent = `Healthy stock (${q} units > min ${t})`;
            }
        }
        [baseQtyInput, baseThreshInput, autoSwitchInput, baseStatusSelect].forEach(el => {
            if (el) {
                el.addEventListener('input', syncBaseStockHint);
                el.addEventListener('change', syncBaseStockHint);
            }
        });
        syncBaseStockHint();

        // Seed initial Performance Features
        const initialFeatures = @json($existingFeatures);
        if (initialFeatures.length > 0) {
            initialFeatures.forEach(f => addFeatureRow(f.title || '', f.description || ''));
        } else {
            addFeatureRow();
        }

        // Seed initial Specifications
        @if($isEdit && $product->specifications)
            @foreach($product->specifications as $key => $val)
                addSpecRow(@json($key), @json($val));
            @endforeach
        @else
            addSpecRow();
        @endif
    });
</script>

<!-- Crop Modal HTML -->
<div id="crop-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-md p-4">
    <div class="bg-brand-blue-dark border border-brand-blue-light/50 w-full max-w-4xl rounded-2xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
        <div class="p-5 border-b border-brand-blue-light/25 flex justify-between items-center bg-slate-900/40">
            <div>
                <h3 class="text-base font-serif font-bold text-white">Adjust Product Photo</h3>
                <p class="text-xs text-slate-400">Crop, zoom, or rotate to fit the product card perfectly</p>
            </div>
            <button type="button" id="crop-cancel-btn-top" class="text-slate-400 hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="p-4 sm:p-6 overflow-y-auto flex-grow grid grid-cols-1 md:grid-cols-5 gap-4 sm:gap-6">
            <div class="md:col-span-3 flex flex-col justify-between space-y-4">
                <div class="relative bg-slate-950 rounded-xl overflow-hidden border border-brand-blue-light/25 flex items-center justify-center min-h-[210px] sm:min-h-[300px] max-h-[320px] sm:max-h-[400px]">
                    <img id="crop-image-element" style="max-height: 380px; display: block; max-width: 100%;">
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2 bg-slate-900/60 p-2.5 rounded-xl border border-brand-blue-light/20">
                    <button type="button" id="crop-zoom-in" class="p-2 bg-slate-950 border border-brand-blue-light/60 hover:border-brand-gold hover:text-brand-gold text-slate-300 rounded-lg transition-all" title="Zoom In">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                    <button type="button" id="crop-zoom-out" class="p-2 bg-slate-950 border border-brand-blue-light/60 hover:border-brand-gold hover:text-brand-gold text-slate-300 rounded-lg transition-all" title="Zoom Out">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                    </button>
                    <button type="button" id="crop-rotate-left" class="p-2 bg-slate-950 border border-brand-blue-light/60 hover:border-brand-gold hover:text-brand-gold text-slate-300 rounded-lg transition-all" title="Rotate Left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </button>
                    <button type="button" id="crop-rotate-right" class="p-2 bg-slate-950 border border-brand-blue-light/60 hover:border-brand-gold hover:text-brand-gold text-slate-300 rounded-lg transition-all" title="Rotate Right">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                    <div class="h-6 w-px bg-brand-blue-light/35 mx-1"></div>
                    <button type="button" id="crop-aspect-4-3" class="px-2.5 py-1 text-xs bg-brand-gold text-slate-950 font-bold rounded-md transition-all">4:3 Ratio</button>
                    <button type="button" id="crop-aspect-free" class="px-2.5 py-1 text-xs bg-slate-950 border border-brand-blue-light/60 hover:border-brand-gold hover:text-brand-gold text-slate-300 rounded-md transition-all">Free Ratio</button>
                </div>
            </div>

            <div class="md:col-span-2 flex flex-col justify-start items-center">
                <span class="text-xs font-semibold text-slate-400 mb-3 self-start uppercase tracking-wider">Live Customer Preview:</span>

                <div class="w-full max-w-[240px] bg-brand-blue-dark border border-brand-blue-light/30 rounded-xl overflow-hidden flex flex-col justify-between shadow-xl">
                    <div class="h-36 bg-slate-950 relative overflow-hidden">
                        <img id="preview-card-img" class="w-full h-full object-cover" src="{{ asset('logo-monogram.png') }}" alt="Preview">
                        <div class="absolute top-2 left-2 bg-brand-gold/10 border border-brand-gold/25 px-2 py-0.5 rounded text-[8px] text-brand-gold font-bold uppercase tracking-wider z-20">
                            Featured
                        </div>
                    </div>

                    <div class="p-4 flex flex-col justify-between flex-grow bg-slate-900/40">
                        <div>
                            <span id="preview-card-category" class="text-[8px] text-slate-500 uppercase tracking-widest font-semibold block mb-1">Select Category</span>
                            <h3 id="preview-card-title" class="text-white font-serif font-semibold text-xs leading-snug truncate">Product Name</h3>
                            <p class="text-[9px] text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                Detailed preview text is rendered here when viewed by the user.
                            </p>
                        </div>
                        <div class="mt-3 pt-2.5 border-t border-brand-blue-light/10 flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-[7px] text-slate-500 font-semibold uppercase">Price</span>
                                <span id="preview-card-price" class="text-brand-gold font-bold text-xs">LKR 0.00</span>
                            </div>
                            <span class="px-2 py-0.5 bg-brand-blue-light/20 text-white text-[8px] font-bold rounded border border-brand-blue-light/50">Details</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-5 border-t border-brand-blue-light/25 bg-slate-900/40 flex justify-end gap-2.5">
            <button type="button" id="crop-cancel-btn" class="px-4 py-2 border border-brand-blue-light text-slate-300 hover:text-white rounded-xl text-xs font-bold transition-all duration-300">
                Cancel
            </button>
            <button type="button" id="crop-save-btn" class="px-5 py-2 text-xs font-bold rounded-xl text-slate-950 bg-brand-gold hover:bg-brand-gold-dark transition-all duration-300">
                Crop and Save Image
            </button>
        </div>
    </div>
</div>

<script>
    let cropperInstance = null;

    document.addEventListener('DOMContentLoaded', function() {
        const imageInput = document.getElementById('image');
        const cropModal = document.getElementById('crop-modal');
        const cropImageElement = document.getElementById('crop-image-element');
        const previewCardImg = document.getElementById('preview-card-img');
        const previewCardTitle = document.getElementById('preview-card-title');
        const previewCardCategory = document.getElementById('preview-card-category');
        const previewCardPrice = document.getElementById('preview-card-price');

        const nameInput = document.getElementById('name');
        const categorySelect = document.getElementById('category_id');
        const priceInput = document.getElementById('price');

        function syncCardText() {
            previewCardTitle.innerText = nameInput.value.trim() !== '' ? nameInput.value : 'Product Name';
            if (categorySelect.selectedIndex >= 0 && categorySelect.value !== '') {
                previewCardCategory.innerText = categorySelect.options[categorySelect.selectedIndex].text.toUpperCase();
            } else {
                previewCardCategory.innerText = 'SELECT CATEGORY';
            }
            const priceVal = parseFloat(priceInput.value);
            if (!isNaN(priceVal) && priceVal >= 0) {
                previewCardPrice.innerText = 'LKR ' + priceVal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            } else {
                previewCardPrice.innerText = 'LKR 0.00';
            }
        }

        nameInput.addEventListener('input', syncCardText);
        categorySelect.addEventListener('change', syncCardText);
        priceInput.addEventListener('input', syncCardText);

        imageInput.addEventListener('change', function(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    cropImageElement.src = event.target.result;
                    cropModal.classList.remove('hidden');
                    cropModal.classList.add('flex');
                    syncCardText();

                    if (cropperInstance) cropperInstance.destroy();
                    cropperInstance = new Cropper(cropImageElement, {
                        aspectRatio: 4 / 3,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.9,
                        restore: false,
                        guides: true,
                        center: true,
                        highlight: false,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                        toggleDragModeOnDblclick: false,
                        crop() {
                            const canvas = cropperInstance.getCroppedCanvas({ width: 240, height: 180 });
                            if (canvas) previewCardImg.src = canvas.toDataURL('image/jpeg');
                        }
                    });
                };
                reader.readAsDataURL(files[0]);
            }
        });

        document.getElementById('crop-zoom-in').addEventListener('click', () => cropperInstance && cropperInstance.zoom(0.1));
        document.getElementById('crop-zoom-out').addEventListener('click', () => cropperInstance && cropperInstance.zoom(-0.1));
        document.getElementById('crop-rotate-left').addEventListener('click', () => cropperInstance && cropperInstance.rotate(-90));
        document.getElementById('crop-rotate-right').addEventListener('click', () => cropperInstance && cropperInstance.rotate(90));

        document.getElementById('crop-aspect-4-3').addEventListener('click', function() {
            if (cropperInstance) {
                cropperInstance.setAspectRatio(4 / 3);
                this.classList.replace('bg-slate-950', 'bg-brand-gold');
                this.classList.replace('text-slate-300', 'text-slate-950');
                const freeBtn = document.getElementById('crop-aspect-free');
                freeBtn.classList.replace('bg-brand-gold', 'bg-slate-950');
                freeBtn.classList.replace('text-slate-950', 'text-slate-300');
            }
        });

        document.getElementById('crop-aspect-free').addEventListener('click', function() {
            if (cropperInstance) {
                cropperInstance.setAspectRatio(NaN);
                this.classList.replace('bg-slate-950', 'bg-brand-gold');
                this.classList.replace('text-slate-300', 'text-slate-950');
                const ratioBtn = document.getElementById('crop-aspect-4-3');
                ratioBtn.classList.replace('bg-brand-gold', 'bg-slate-950');
                ratioBtn.classList.replace('text-slate-950', 'text-slate-300');
            }
        });

        function closeCropModal() {
            cropModal.classList.add('hidden');
            cropModal.classList.remove('flex');
            if (cropperInstance) {
                cropperInstance.destroy();
                cropperInstance = null;
            }
        }

        [document.getElementById('crop-cancel-btn'), document.getElementById('crop-cancel-btn-top')].forEach(btn => {
            btn.addEventListener('click', function() {
                imageInput.value = '';
                closeCropModal();
            });
        });

        document.getElementById('crop-save-btn').addEventListener('click', function() {
            if (cropperInstance) {
                const canvas = cropperInstance.getCroppedCanvas({ width: 800, height: 600, imageSmoothingEnabled: true, imageSmoothingQuality: 'high' });
                if (canvas) {
                    const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
                    document.getElementById('cropped_primary_image').value = dataUrl;
                    document.getElementById('cropped-preview-thumbnail').src = dataUrl;
                    document.getElementById('cropped-preview-container').classList.remove('hidden');
                    const currentBox = document.getElementById('current-image-preview-box');
                    if (currentBox) currentBox.classList.add('hidden');
                }
            }
            closeCropModal();
        });
    });
</script>
