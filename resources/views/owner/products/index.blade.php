@extends('layouts.owner')

@section('title', 'Products Inventory | BT Industrial Automation')
@section('header_title', 'Products Inventory')
@section('header_subtitle', 'Manage catalog products, stock levels, public visibility, and pricing for BT Industrial Automation')

@section('header_actions')
<div class="flex flex-wrap items-center gap-3">
    <a href="{{ route('owner.products.export') }}" class="px-4 py-2 bg-[#111827] hover:bg-slate-800 border border-[#1e293b] hover:border-emerald-500/60 text-emerald-400 font-semibold rounded-lg text-sm transition-all duration-300 flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        Export (.xlsx)
    </a>
    <a href="{{ route('owner.products.bulk-import') }}" class="px-4 py-2 bg-[#111827] hover:bg-slate-800 border border-[#1e293b] hover:border-amber-500/60 text-amber-400 font-semibold rounded-lg text-sm transition-all duration-300 flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
        Bulk Import (Excel)
    </a>
    <a href="{{ route('owner.products.create') }}" class="px-4 py-2 bg-brand-gold hover:bg-brand-gold-dark text-slate-950 font-bold rounded-lg text-sm transition-all duration-300 transform hover:-translate-y-0.5 flex items-center gap-2 shadow-lg shadow-brand-gold/10">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add Product
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Filter Tabs & Search Bar Container -->
    <div class="bg-[#111827]/90 border border-[#1e293b] rounded-2xl overflow-hidden shadow-lg">

        <!-- Filter Tabs Row -->
        <div class="px-6 pt-4 border-b border-[#1e293b] flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-6 overflow-x-auto">
                <a href="{{ route('owner.products.index', array_filter(['filter' => 'all', 'search' => request('search'), 'category' => request('category')])) }}"
                   class="pb-3.5 text-sm font-semibold whitespace-nowrap border-b-2 transition-colors {{ $activeFilter === 'all' ? 'border-amber-500 text-amber-400' : 'border-transparent text-slate-400 hover:text-white' }}">
                    All Products (<span id="tab-count-all">{{ $tabCounts['all'] }}</span>)
                </a>

                <a href="{{ route('owner.products.index', array_filter(['filter' => 'low_stock', 'search' => request('search'), 'category' => request('category')])) }}"
                   class="pb-3.5 text-sm font-semibold whitespace-nowrap border-b-2 inline-flex items-center gap-2 transition-colors {{ $activeFilter === 'low_stock' ? 'border-amber-500 text-amber-400' : 'border-transparent text-slate-400 hover:text-white' }}">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <span>Low Stock (<span id="tab-count-low-stock">{{ $tabCounts['low_stock'] }}</span>)</span>
                </a>

                <a href="{{ route('owner.products.index', array_filter(['filter' => 'out_of_stock', 'search' => request('search'), 'category' => request('category')])) }}"
                   class="pb-3.5 text-sm font-semibold whitespace-nowrap border-b-2 inline-flex items-center gap-2 transition-colors {{ $activeFilter === 'out_of_stock' ? 'border-amber-500 text-amber-400' : 'border-transparent text-slate-400 hover:text-white' }}">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Out of Stock (<span id="tab-count-out-of-stock">{{ $tabCounts['out_of_stock'] }}</span>)</span>
                </a>

                <a href="{{ route('owner.products.index', array_filter(['filter' => 'pre_order', 'search' => request('search'), 'category' => request('category')])) }}"
                   class="pb-3.5 text-sm font-semibold whitespace-nowrap border-b-2 inline-flex items-center gap-2 transition-colors {{ $activeFilter === 'pre_order' ? 'border-amber-500 text-amber-400' : 'border-transparent text-slate-400 hover:text-white' }}">
                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                    <span>Pre-Order (<span id="tab-count-pre-order">{{ $tabCounts['pre_order'] }}</span>)</span>
                </a>
            </div>
        </div>

        <!-- Search and Category Filter Form -->
        <form action="{{ route('owner.products.index') }}" method="GET" class="p-5 flex flex-col md:flex-row items-center gap-4 justify-between">
            <input type="hidden" name="filter" value="{{ $activeFilter }}">
            <div class="w-full md:w-2/3 flex flex-col md:flex-row items-center gap-4">
                <div class="w-full relative">
                    <input type="text" name="search" placeholder="Search products, SKU, brand, or variants..."
                           value="{{ request('search') }}"
                           class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl py-2.5 pl-4 pr-10 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-500 transition-all">
                </div>

                <div class="w-full md:w-64 shrink-0">
                    <select name="category"
                            class="w-full bg-[#0a101d] border border-[#1e293b] rounded-xl py-2.5 px-4 text-sm text-white focus:outline-none focus:border-amber-500 transition-all">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="w-full md:w-auto flex items-center gap-3 justify-end">
                @if(request('search') || request('category') || $activeFilter !== 'all')
                    <a href="{{ route('owner.products.index') }}" class="text-xs text-slate-400 hover:text-amber-400 font-semibold transition-colors">
                        Reset
                    </a>
                @endif
                <button type="submit" class="px-5 py-2.5 bg-slate-900 border border-[#1e293b] hover:border-amber-500 text-slate-200 hover:text-amber-400 font-bold text-xs rounded-xl transition-all cursor-pointer">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-[#111827]/90 border border-[#1e293b] rounded-2xl overflow-hidden shadow-xl">
        @if($products->isEmpty())
            <div class="p-12 text-center text-slate-400 text-sm">
                No products found matching your selection.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse admin-responsive-table">
                    <thead>
                        <tr class="bg-slate-900/70 border-b border-[#1e293b] text-slate-400 text-[11px] uppercase font-semibold tracking-wider">
                            <th class="py-4 px-5">Product</th>
                            <th class="py-4 px-5">
                                Public Status
                                <span class="block text-[9px] font-normal normal-case text-slate-500">(what customers see)</span>
                            </th>
                            <th class="py-4 px-5">Admin Stock (Internal)</th>
                            <th class="py-4 px-5">Alert Level</th>
                            <th class="py-4 px-5">Price</th>
                            <th class="py-4 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e293b] text-sm">
                        @foreach($products as $prod)
                            @php
                                $hasVariants = $prod->variants->isNotEmpty();
                                $prodStatus = $prod->stock_status ?? 'In Stock';
                                $statusPillCls = match($prodStatus) {
                                    'Out of Stock' => 'bg-rose-500/15 border-rose-500/35 text-rose-400',
                                    'Pre-Order' => 'bg-sky-500/15 border-sky-500/35 text-sky-400',
                                    default => 'bg-emerald-500/15 border-emerald-500/35 text-emerald-400',
                                };
                                $statusDotCls = match($prodStatus) {
                                    'Out of Stock' => 'bg-rose-400',
                                    'Pre-Order' => 'bg-sky-400',
                                    default => 'bg-emerald-400',
                                };
                            @endphp
                            <tr class="hover:bg-slate-900/40 transition-colors" data-product-row="{{ $prod->id }}">
                                <!-- Product Info & Thumbnail -->
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-10 h-10 bg-slate-900 border border-[#1e293b] rounded-lg flex items-center justify-center overflow-hidden shrink-0">
                                            @if($prod->primary_image_url)
                                                <img src="{{ $prod->primary_image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-contain">
                                            @else
                                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-semibold text-white">{{ $prod->name }}</div>
                                            <div class="text-[11px] text-slate-500 mt-0.5 flex flex-wrap items-center gap-2">
                                                <span>{{ $prod->category ? $prod->category->name : 'Uncategorized' }}</span>
                                                @if($prod->sku)
                                                    <span class="font-mono">&bull; {{ $prod->sku }}</span>
                                                @endif
                                                @if($hasVariants)
                                                    <span class="px-1.5 py-0.5 rounded bg-amber-500/10 border border-amber-500/25 text-amber-400 text-[10px] font-semibold">
                                                        {{ $prod->variants->count() }} variants
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Public Status -->
                                <td class="py-4 px-5">
                                    <span id="product-status-pill-{{ $prod->id }}"
                                          class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $statusPillCls }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $statusDotCls }}"></span>
                                        <span>{{ $prodStatus }}</span>
                                    </span>
                                </td>

                                <!-- Admin Stock (Internal) -->
                                <td class="py-4 px-5">
                                    @if($hasVariants)
                                        @php
                                            $totalVarStock = $prod->variants->sum('stock_qty');
                                            $lowVarCount = $prod->variants->filter(fn ($v) => $v->stock_qty <= $v->low_stock_threshold)->count();
                                        @endphp
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span id="product-variant-total-{{ $prod->id }}"
                                                  class="px-2.5 py-1 rounded-lg bg-[#0a101d] border border-[#1e293b] text-xs font-mono font-semibold text-slate-200">
                                                Total: {{ $totalVarStock }} units
                                            </span>
                                            <span id="product-variant-alerts-{{ $prod->id }}"
                                                  class="{{ $lowVarCount > 0 ? 'inline-flex' : 'hidden' }} items-center px-2 py-0.5 rounded-full bg-amber-500/15 border border-amber-500/35 text-amber-400 text-[10px] font-semibold">
                                                {{ $lowVarCount }} alert{{ $lowVarCount === 1 ? '' : 's' }}
                                            </span>
                                            <button type="button"
                                                    onclick="toggleVariantDrawer({{ $prod->id }}, this)"
                                                    class="px-2.5 py-1.5 min-h-[30px] rounded-lg bg-amber-500/10 border border-amber-500/30 text-[11px] font-semibold text-amber-400 hover:bg-amber-500/20 cursor-pointer transition-colors">
                                                Adjust Variants &darr;
                                            </button>
                                        </div>
                                    @else
                                        @php
                                            $qty = (int) $prod->stock_qty;
                                            $thresh = (int) $prod->low_stock_threshold;
                                        @endphp
                                        <div class="flex items-center gap-2.5"
                                             data-stepper
                                             data-type="product"
                                             data-id="{{ $prod->id }}"
                                             data-threshold="{{ $thresh }}"
                                             data-status="{{ $prodStatus }}">
                                            <div class="inline-flex items-center bg-[#0a101d] border border-[#1e293b] rounded-lg overflow-hidden">
                                                <button type="button" onclick="stepStock(this, -1)" aria-label="Decrease stock"
                                                        class="w-8 h-8 shrink-0 flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition-colors font-bold cursor-pointer">&minus;</button>
                                                <input type="number" min="0" value="{{ $qty }}"
                                                       onchange="commitStepperInput(this)"
                                                       onkeydown="if(event.key==='Enter'){event.preventDefault(); this.blur();}"
                                                       class="stepper-input w-11 h-8 bg-transparent text-center text-xs font-mono font-bold text-white focus:outline-none border-x border-[#1e293b] [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                                <button type="button" onclick="stepStock(this, 1)" aria-label="Increase stock"
                                                        class="w-8 h-8 shrink-0 flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition-colors font-bold cursor-pointer">+</button>
                                            </div>
                                            <span class="stepper-state-badge">
                                                @if($qty === 0 && $prodStatus !== 'Pre-Order')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-rose-500/15 border border-rose-500/35 text-rose-400 text-[10px] font-semibold">Empty</span>
                                                @elseif($qty > 0 && $qty <= $thresh)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-500/15 border border-amber-500/35 text-amber-400 text-[10px] font-semibold">Low Stock</span>
                                                @elseif($qty > $thresh)
                                                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-400" title="Healthy Stock"></span>
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Alert Level -->
                                <td class="py-4 px-5 text-xs font-mono text-slate-400">
                                    @if($hasVariants)
                                        Per Variant
                                    @else
                                        Min: {{ $prod->low_stock_threshold }}
                                    @endif
                                </td>

                                <!-- Price -->
                                <td class="py-4 px-5 font-mono font-semibold text-amber-400">
                                    @if($hasVariants)
                                        <span class="text-[10px] text-slate-500 block font-sans">From</span>
                                    @endif
                                    LKR {{ number_format($prod->effective_price, 2) }}
                                </td>

                                <!-- Actions -->
                                <td class="py-4 px-5 text-right">
                                    <div class="flex justify-end gap-2">
                                        <form action="{{ route('owner.products.duplicate', $prod->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    title="Clone product and variants"
                                                    class="inline-flex items-center gap-1 text-xs bg-[#0a101d] border border-[#1e293b] hover:border-sky-500 text-sky-400 hover:text-sky-300 font-bold px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">
                                                Duplicate
                                            </button>
                                        </form>
                                        <a href="{{ route('owner.products.edit', $prod->id) }}"
                                           class="inline-flex items-center gap-1 text-xs bg-[#0a101d] border border-[#1e293b] hover:border-amber-500 text-slate-300 hover:text-amber-400 font-bold px-3 py-1.5 rounded-lg transition-all">
                                            Edit
                                        </a>
                                        <form action="{{ route('owner.products.destroy', $prod->id) }}" method="POST"
                                              data-confirm="Are you sure you want to permanently delete this product and its variants?"
                                              data-confirm-title="Delete Product"
                                              data-confirm-item="{{ $prod->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 text-xs bg-red-950/20 border border-red-900/50 hover:bg-red-900 text-red-300 hover:text-white font-bold px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Nested Variant Stock Sub-Rows -->
                            @if($hasVariants)
                                @foreach($prod->variants as $variant)
                                    @php
                                        $vQty = (int) $variant->stock_qty;
                                        $vThresh = (int) $variant->low_stock_threshold;
                                        $vStatus = $variant->stock_status ?? 'In Stock';
                                        $vPillCls = match($vStatus) {
                                            'Out of Stock' => 'bg-rose-500/15 border-rose-500/35 text-rose-400',
                                            'Pre-Order' => 'bg-sky-500/15 border-sky-500/35 text-sky-400',
                                            default => 'bg-emerald-500/15 border-emerald-500/35 text-emerald-400',
                                        };
                                        $vDotCls = match($vStatus) {
                                            'Out of Stock' => 'bg-rose-400',
                                            'Pre-Order' => 'bg-sky-400',
                                            default => 'bg-emerald-400',
                                        };
                                    @endphp
                                    <tr class="variant-drawer-{{ $prod->id }} bg-[#0a101d]/65 border-l-2 {{ $vQty === 0 ? 'border-l-rose-500/70' : ($vQty <= $vThresh ? 'border-l-amber-500/70' : 'border-l-slate-700') }}">
                                        <td class="py-3 pl-14 pr-5">
                                            <div class="text-xs font-semibold text-slate-200">{{ $prod->name }} ({{ $variant->label }})</div>
                                            @if($variant->variant_sku)
                                                <div class="text-[10px] text-slate-500 font-mono mt-0.5">SKU: {{ $variant->variant_sku }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3 px-5">
                                            <span id="variant-status-pill-{{ $variant->id }}"
                                                  class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $vPillCls }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $vDotCls }}"></span>
                                                <span>{{ $vStatus }}</span>
                                            </span>
                                        </td>
                                        <td class="py-3 px-5">
                                            <div class="flex items-center gap-2.5"
                                                 data-stepper
                                                 data-type="variant"
                                                 data-id="{{ $variant->id }}"
                                                 data-product-id="{{ $prod->id }}"
                                                 data-threshold="{{ $vThresh }}"
                                                 data-status="{{ $vStatus }}">
                                                <div class="inline-flex items-center bg-[#0d1526] border border-[#1e293b] rounded-lg overflow-hidden">
                                                    <button type="button" onclick="stepStock(this, -1)" aria-label="Decrease variant stock"
                                                            class="w-8 h-8 shrink-0 flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition-colors font-bold cursor-pointer">&minus;</button>
                                                    <input type="number" min="0" value="{{ $vQty }}"
                                                           onchange="commitStepperInput(this)"
                                                           onkeydown="if(event.key==='Enter'){event.preventDefault(); this.blur();}"
                                                           class="stepper-input w-11 h-8 bg-transparent text-center text-xs font-mono font-bold text-white focus:outline-none border-x border-[#1e293b] [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                                    <button type="button" onclick="stepStock(this, 1)" aria-label="Increase variant stock"
                                                            class="w-8 h-8 shrink-0 flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition-colors font-bold cursor-pointer">+</button>
                                                </div>
                                                <span class="stepper-state-badge">
                                                    @if($vQty === 0 && $vStatus !== 'Pre-Order')
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-rose-500/15 border border-rose-500/35 text-rose-400 text-[10px] font-semibold">Empty</span>
                                                    @elseif($vQty > 0 && $vQty <= $vThresh)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-500/15 border border-amber-500/35 text-amber-400 text-[10px] font-semibold">Low Stock</span>
                                                    @elseif($vQty > $vThresh)
                                                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-400" title="Healthy Stock"></span>
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-5 text-xs font-mono text-slate-400">
                                            Min: {{ $vThresh }}
                                        </td>
                                        <td class="py-3 px-5 text-xs font-mono font-semibold text-amber-400">
                                            LKR {{ number_format($variant->price, 2) }}
                                        </td>
                                        <td class="py-3 px-5 text-right">
                                            <a href="{{ route('owner.products.edit', $prod->id) }}" class="text-[11px] text-slate-400 hover:text-amber-400 font-semibold">Edit Parent</a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div class="px-6 py-4 border-t border-[#1e293b] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <div>
                    Showing {{ $products->firstItem() ?? 0 }}&ndash;{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
                </div>
                @if($products->hasPages())
                    <div>
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>

<script>
    const csrfTokenProducts = @json(csrf_token());

    function toggleVariantDrawer(productId, btn) {
        const rows = document.querySelectorAll(`.variant-drawer-${productId}`);
        let anyHidden = false;
        rows.forEach(r => {
            r.classList.toggle('hidden');
            if (r.classList.contains('hidden')) anyHidden = true;
        });
        if (btn) {
            btn.innerHTML = anyHidden ? 'Adjust Variants &rarr;' : 'Adjust Variants &darr;';
        }
    }

    function renderPublicStatusPill(el, status) {
        if (!el) return;
        let pillCls = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold ';
        let dotCls = 'w-1.5 h-1.5 rounded-full ';
        if (status === 'Out of Stock') {
            pillCls += 'bg-rose-500/15 border-rose-500/35 text-rose-400';
            dotCls += 'bg-rose-400';
        } else if (status === 'Pre-Order') {
            pillCls += 'bg-sky-500/15 border-sky-500/35 text-sky-400';
            dotCls += 'bg-sky-400';
        } else {
            pillCls += 'bg-emerald-500/15 border-emerald-500/35 text-emerald-400';
            dotCls += 'bg-emerald-400';
        }
        el.className = pillCls;
        el.innerHTML = `<span class="${dotCls}"></span><span>${status}</span>`;
    }

    function renderStepperBadge(badgeEl, qty, threshold, status) {
        if (!badgeEl) return;
        if (qty === 0 && status !== 'Pre-Order') {
            badgeEl.innerHTML = '<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-rose-500/15 border border-rose-500/35 text-rose-400 text-[10px] font-semibold">Empty</span>';
        } else if (qty > 0 && qty <= threshold) {
            badgeEl.innerHTML = '<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-500/15 border border-amber-500/35 text-amber-400 text-[10px] font-semibold">Low Stock</span>';
        } else if (qty > threshold) {
            badgeEl.innerHTML = '<span class="inline-block w-2 h-2 rounded-full bg-emerald-400" title="Healthy Stock"></span>';
        } else {
            badgeEl.innerHTML = '';
        }
    }

    function stepStock(btn, delta) {
        const wrapper = btn.closest('[data-stepper]');
        if (!wrapper) return;
        const input = wrapper.querySelector('.stepper-input');
        const nextVal = Math.max(0, (parseInt(input.value || '0', 10) || 0) + delta);
        input.value = nextVal;
        persistStepperStock(wrapper, nextVal);
    }

    function commitStepperInput(input) {
        const wrapper = input.closest('[data-stepper]');
        if (!wrapper) return;
        const nextVal = Math.max(0, parseInt(input.value || '0', 10) || 0);
        input.value = nextVal;
        persistStepperStock(wrapper, nextVal);
    }

    async function persistStepperStock(wrapper, qty) {
        const type = wrapper.getAttribute('data-type');
        const id = wrapper.getAttribute('data-id');
        const input = wrapper.querySelector('.stepper-input');
        const badgeEl = wrapper.querySelector('.stepper-state-badge');
        const thresh = parseInt(wrapper.getAttribute('data-threshold') || '5', 10) || 5;
        const curStatus = wrapper.getAttribute('data-status') || 'In Stock';

        // Optimistic state indicator
        renderStepperBadge(badgeEl, qty, thresh, curStatus);

        const variantStockTpl = @json(route('owner.variants.stock.update', ['id' => '__ID__']));
        const productStockTpl = @json(route('owner.products.stock.update', ['id' => '__ID__']));
        const url = type === 'variant'
            ? variantStockTpl.replace('__ID__', id)
            : productStockTpl.replace('__ID__', id);

        try {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfTokenProducts,
                },
                body: JSON.stringify({ stock_qty: qty }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                return;
            }

            if (input) input.value = data.stock_qty;
            wrapper.setAttribute('data-status', data.stock_status);
            renderStepperBadge(badgeEl, data.stock_qty, data.low_stock_threshold, data.stock_status);

            if (type === 'variant') {
                renderPublicStatusPill(document.getElementById(`variant-status-pill-${data.id}`), data.stock_status);
                renderPublicStatusPill(document.getElementById(`product-status-pill-${data.product_id}`), data.parent_stock_status);

                const totalEl = document.getElementById(`product-variant-total-${data.product_id}`);
                const alertsEl = document.getElementById(`product-variant-alerts-${data.product_id}`);
                if (totalEl) totalEl.textContent = `Total: ${data.parent_total_stock} units`;
                if (alertsEl) {
                    const cnt = data.parent_low_alert_count || 0;
                    alertsEl.textContent = `${cnt} alert${cnt === 1 ? '' : 's'}`;
                    alertsEl.classList.toggle('hidden', cnt <= 0);
                    alertsEl.classList.toggle('inline-flex', cnt > 0);
                }

                const vRow = wrapper.closest('tr');
                if (vRow) {
                    vRow.classList.remove('border-l-rose-500/70', 'border-l-amber-500/70', 'border-l-slate-700');
                    vRow.classList.add(data.stock_qty === 0 ? 'border-l-rose-500/70' : (data.stock_qty <= data.low_stock_threshold ? 'border-l-amber-500/70' : 'border-l-slate-700'));
                }
            } else {
                renderPublicStatusPill(document.getElementById(`product-status-pill-${data.id}`), data.stock_status);
            }

            // Refresh tab counts & global notification badges
            if (data.tab_counts) {
                const map = {
                    'tab-count-all': data.tab_counts.all,
                    'tab-count-low-stock': data.tab_counts.low_stock,
                    'tab-count-out-of-stock': data.tab_counts.out_of_stock,
                    'tab-count-pre-order': data.tab_counts.pre_order,
                };
                Object.entries(map).forEach(([elId, val]) => {
                    const el = document.getElementById(elId);
                    if (el) el.textContent = String(val);
                });
            }

            if (window.updateAdminStockAlertBadges) {
                window.updateAdminStockAlertBadges(data.alert_count);
            }
        } catch (err) {
            console.error('Failed to update stock:', err);
        }
    }
</script>
@endsection
