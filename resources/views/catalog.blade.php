@extends('layouts.app')

@php
    $activeCat = request('category') ? $categories->firstWhere('slug', request('category')) : null;
    $catalogSeoTitle = ($activeCat ? $activeCat->name . ' | ' : '') . 'Products Catalog | BT Industrial Automation';
    $catalogSeoDesc = $activeCat
        ? "Explore {$activeCat->name} at BT Industrial Automation Sri Lanka. Request live quotations on industrial components, PLCs, VFDs, HMIs, sensors, and spare parts."
        : 'Browse industrial PLCs, VFDs, HMIs, servo drives, proximity sensors, and solar automation hardware across Sri Lanka with transparent pricing and expert engineering support.';
@endphp
@section('title', $catalogSeoTitle)
@section('meta_title', $catalogSeoTitle)
@section('meta_description', $catalogSeoDesc)
@section('canonical', $activeCat ? route('products.index', ['category' => $activeCat->slug]) : route('products.index'))

@section('content')
<div class="py-12 bg-slate-950">
    <div class="container mx-auto px-4">
        
        <!-- Breadcrumb / Header -->
        <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-serif font-bold text-white tracking-wide">
                    @if(request('category'))
                        {{ $categories->firstWhere('slug', request('category'))->name ?? 'Products Catalog' }}
                    @else
                        Products Catalog
                    @endif
                </h1>
                <p class="text-slate-400 text-sm mt-1">
                    Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} components
                </p>
            </div>

            <!-- Search Status / Filters Clear + Sort Dropdown -->
            @php
                $currentSort = request('sort', 'latest');
                $sortLabels = [
                    'latest' => 'Latest First',
                    'price_low' => 'Price: Low to High',
                    'price_high' => 'Price: High to Low',
                ];
                if (!array_key_exists($currentSort, $sortLabels)) {
                    $currentSort = 'latest';
                }
            @endphp
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto justify-between md:justify-end">
                <div class="flex items-center gap-2.5">
                    <label for="catalog_sort_ui_trigger" class="text-xs text-slate-400 font-semibold whitespace-nowrap">Sort by:</label>
                    <div id="catalog-sort-dropdown-wrapper" class="relative min-w-[180px] sm:min-w-[196px]">
                        <select id="catalog-sort-select"
                                onchange="applyCatalogSort(this.value)"
                                tabindex="-1" aria-hidden="true"
                                class="opacity-0 pointer-events-none absolute inset-0 w-full h-full">
                            @foreach($sortLabels as $sortVal => $sortText)
                                <option value="{{ $sortVal }}" {{ $currentSort === $sortVal ? 'selected' : '' }}>{{ $sortText }}</option>
                            @endforeach
                        </select>
                        <button type="button" id="catalog_sort_ui_trigger"
                                aria-haspopup="listbox" aria-expanded="false"
                                class="w-full flex items-center justify-between gap-2.5 bg-[#0f172a]/90 hover:bg-[#111827] border border-brand-blue-light/50 hover:border-amber-500/60 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-100 text-left shadow-sm focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold/40 transition-all duration-200 cursor-pointer">
                            <span class="flex items-center gap-2 min-w-0">
                                <svg class="w-3.5 h-3.5 text-brand-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path>
                                </svg>
                                <span id="catalog_sort_ui_label" class="truncate">{{ $sortLabels[$currentSort] }}</span>
                            </span>
                            <svg id="catalog_sort_ui_chevron" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                @if(request('search') || request('category') || request('min_price') || request('max_price') || request('featured') || request('in_stock') || request('pre_order') || (request('sort') && request('sort') !== 'latest'))
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-xs bg-brand-gold/10 hover:bg-brand-gold/20 border border-brand-gold/30 text-brand-gold font-bold px-4 py-2 rounded-full transition-all duration-300">
                        Clear Active Filters
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </div>
        </div>

        @php
            $activeFilterCount = (request('category') ? 1 : 0)
                + (request('min_price') ? 1 : 0)
                + (request('max_price') ? 1 : 0)
                + (request('in_stock') == '1' ? 1 : 0)
                + (request('pre_order') == '1' ? 1 : 0)
                + (request('featured') == '1' ? 1 : 0);
        @endphp

        <!-- Mobile / Tablet Filter Accordion Toggle -->
        <div class="lg:hidden mb-4">
            <button type="button" id="mobile-catalog-filter-toggle"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-xl bg-brand-blue-dark/40 border border-brand-blue-light/30 text-white text-sm font-semibold transition-colors hover:border-brand-gold/50 cursor-pointer"
                    aria-expanded="false" aria-controls="catalog-filter-aside">
                <span class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span>Filters and Availability</span>
                    @if($activeFilterCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-brand-gold text-slate-950">{{ $activeFilterCount }}</span>
                    @endif
                </span>
                <svg id="mobile-catalog-filter-chevron" class="w-4 h-4 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- Sidebar: Advanced Filter Form -->
            <aside id="catalog-filter-aside" class="hidden lg:block space-y-6">
                <form action="{{ route('products.index') }}" method="GET" class="space-y-6">
                    <!-- Maintain active search query -->
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    <!-- Categories Filter Card -->
                    <div class="bg-brand-blue-dark/30 border border-brand-blue-light/20 p-6 rounded-xl">
                        <h3 class="text-white font-serif font-bold text-lg mb-4 pb-2 border-b border-brand-blue-light/20">Categories</h3>
                        
                        <!-- Hidden inputs for category and sort selection in the form submit -->
                        <input type="hidden" id="filter-category" name="category" value="{{ request('category') }}">
                        <input type="hidden" id="filter-sort" name="sort" value="{{ request('sort', 'latest') }}">
                        
                        <div class="space-y-2">
                            <button type="button" onclick="selectCategory('')" 
                                    class="w-full text-left py-1.5 px-3 rounded text-sm transition-all duration-300 {{ !request('category') ? 'bg-brand-gold text-slate-950 font-bold' : 'text-slate-300 hover:text-brand-gold hover:bg-brand-blue-light/20' }}">
                                All Categories
                            </button>
                            @foreach($categories as $cat)
                                <button type="button" onclick="selectCategory('{{ $cat->slug }}')" 
                                        class="w-full text-left py-1.5 px-3 rounded text-sm transition-all duration-300 {{ request('category') == $cat->slug ? 'bg-brand-gold text-slate-950 font-bold' : 'text-slate-300 hover:text-brand-gold hover:bg-brand-blue-light/20' }}">
                                    {{ $cat->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter Card -->
                    <div class="bg-brand-blue-dark/30 border border-brand-blue-light/20 p-6 rounded-xl">
                        <h3 class="text-white font-serif font-bold text-lg mb-4 pb-2 border-b border-brand-blue-light/20">Price Range</h3>
                        <div class="space-y-4">
                            <div class="flex gap-2 items-center">
                                <div class="flex-grow">
                                    <label for="min_price" class="sr-only">Min Price</label>
                                    <input type="number" id="min_price" name="min_price" placeholder="Min" 
                                           value="{{ request('min_price') }}"
                                           class="w-full bg-brand-blue-light/20 border border-brand-blue-light/60 rounded-lg py-1.5 px-3 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold">
                                </div>
                                <span class="text-slate-500 text-xs">-</span>
                                <div class="flex-grow">
                                    <label for="max_price" class="sr-only">Max Price</label>
                                    <input type="number" id="max_price" name="max_price" placeholder="Max" 
                                           value="{{ request('max_price') }}"
                                           class="w-full bg-brand-blue-light/20 border border-brand-blue-light/60 rounded-lg py-1.5 px-3 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-gold">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Availability Filter Card -->
                    <div class="bg-brand-blue-dark/30 border border-brand-blue-light/20 p-6 rounded-xl">
                        <h3 class="text-white font-serif font-bold text-lg mb-4 pb-2 border-b border-brand-blue-light/20">Availability</h3>
                        <div class="space-y-3">
                            <label for="in_stock" class="flex items-center gap-3 text-slate-300 text-sm cursor-pointer hover:text-white transition-colors">
                                <input type="checkbox" id="in_stock" name="in_stock" value="1" {{ request('in_stock') == '1' ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-brand-blue-light/60 bg-brand-blue-light/20 text-brand-gold focus:ring-brand-gold focus:ring-opacity-25 focus:ring-offset-0 focus:outline-none cursor-pointer">
                                <span class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    In Stock Only
                                </span>
                            </label>
                            <label for="pre_order" class="flex items-center gap-3 text-slate-300 text-sm cursor-pointer hover:text-white transition-colors">
                                <input type="checkbox" id="pre_order" name="pre_order" value="1" {{ request('pre_order') == '1' ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-brand-blue-light/60 bg-brand-blue-light/20 text-brand-gold focus:ring-brand-gold focus:ring-opacity-25 focus:ring-offset-0 focus:outline-none cursor-pointer">
                                <span class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                                    Pre-Order
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Featured Items Card -->
                    <div class="bg-brand-blue-dark/30 border border-brand-blue-light/20 p-6 rounded-xl">
                        <div class="flex items-center justify-between">
                            <label for="featured" class="text-slate-300 text-sm font-semibold cursor-pointer">Featured Products Only</label>
                            <input type="checkbox" id="featured" name="featured" value="1" {{ request('featured') == '1' ? 'checked' : '' }}
                                   class="w-4 h-4 rounded border-brand-blue-light/60 bg-brand-blue-light/20 text-brand-gold focus:ring-brand-gold focus:ring-opacity-25 focus:ring-offset-0 focus:outline-none cursor-pointer">
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button type="submit" class="flex-grow py-2.5 bg-brand-gold hover:bg-brand-gold-dark text-slate-950 font-bold text-xs rounded-full transition-colors duration-300 shadow-md">
                            Apply Filters
                        </button>
                        @if(request('category') || request('min_price') || request('max_price') || request('featured') || request('search') || request('in_stock') || request('pre_order'))
                            <a href="{{ route('products.index') }}" class="py-2.5 px-4 bg-brand-blue-light/20 hover:bg-brand-blue-light/35 border border-brand-blue-light text-white font-semibold text-xs rounded-full transition-colors duration-300 flex items-center justify-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <script>
                    function selectCategory(slug) {
                        document.getElementById('filter-category').value = slug;
                        document.getElementById('filter-category').form.submit();
                    }
                    function applyCatalogSort(sortVal) {
                        const sortInput = document.getElementById('filter-sort');
                        if (sortInput && sortInput.form) {
                            sortInput.value = sortVal;
                            sortInput.form.submit();
                        }
                    }

                    document.addEventListener('DOMContentLoaded', function () {
                        const toggleBtn = document.getElementById('mobile-catalog-filter-toggle');
                        const asideEl = document.getElementById('catalog-filter-aside');
                        const chevronEl = document.getElementById('mobile-catalog-filter-chevron');
                        if (toggleBtn && asideEl) {
                            toggleBtn.addEventListener('click', function () {
                                const isHidden = asideEl.classList.contains('hidden');
                                asideEl.classList.toggle('hidden', !isHidden);
                                toggleBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                                if (chevronEl) {
                                    chevronEl.classList.toggle('rotate-180', isHidden);
                                }
                            });
                        }

                        // Custom Dark Navy + Amber-Gold Sort Dropdown
                        const sortSelect = document.getElementById('catalog-sort-select');
                        const sortTrigger = document.getElementById('catalog_sort_ui_trigger');
                        const sortLabel = document.getElementById('catalog_sort_ui_label');
                        const sortChevron = document.getElementById('catalog_sort_ui_chevron');
                        if (sortSelect && sortTrigger && sortLabel && sortChevron) {
                            const sortMenu = document.createElement('div');
                            sortMenu.id = 'catalog_sort_ui_menu';
                            sortMenu.setAttribute('role', 'listbox');
                            sortMenu.className = 'hidden fixed z-[9999] bg-[#0f172a]/95 border border-[#1e293b] rounded-xl shadow-2xl shadow-black/80 p-1.5 backdrop-blur-md admin-dropdown-menu';
                            document.body.appendChild(sortMenu);
                            let sortOpen = false;

                            function closeSortMenu() {
                                if (!sortOpen) return;
                                sortMenu.classList.add('hidden');
                                sortTrigger.setAttribute('aria-expanded', 'false');
                                sortTrigger.classList.remove('border-brand-gold', 'ring-1', 'ring-brand-gold/40');
                                sortChevron.classList.remove('rotate-180', 'text-amber-400');
                                sortOpen = false;
                            }

                            function renderSortMenu() {
                                const currentOpt = sortSelect.options[sortSelect.selectedIndex];
                                sortLabel.textContent = currentOpt ? currentOpt.textContent.trim() : 'Latest First';
                                sortMenu.innerHTML = '';

                                Array.from(sortSelect.options).forEach((opt) => {
                                    const isSelected = opt.value === sortSelect.value;
                                    const item = document.createElement('button');
                                    item.type = 'button';
                                    item.setAttribute('role', 'option');
                                    item.setAttribute('data-value', opt.value);
                                    item.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                                    item.className = isSelected
                                        ? 'w-full flex items-center justify-between gap-2.5 px-3 py-2 rounded-lg text-xs bg-amber-500/15 text-amber-400 border border-amber-500/25 font-semibold text-left cursor-pointer transition-colors'
                                        : 'w-full flex items-center justify-between gap-2.5 px-3 py-2 rounded-lg text-xs text-slate-200 hover:bg-slate-800/90 hover:text-amber-300 border border-transparent text-left cursor-pointer transition-colors';

                                    const textSpan = document.createElement('span');
                                    textSpan.className = 'truncate';
                                    textSpan.textContent = opt.textContent.trim();
                                    item.appendChild(textSpan);

                                    if (isSelected) {
                                        const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                                        check.setAttribute('class', 'w-3.5 h-3.5 text-amber-400 shrink-0');
                                        check.setAttribute('fill', 'none');
                                        check.setAttribute('stroke', 'currentColor');
                                        check.setAttribute('viewBox', '0 0 24 24');
                                        check.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>';
                                        item.appendChild(check);
                                    }

                                    item.addEventListener('click', function (e) {
                                        e.stopPropagation();
                                        const changed = sortSelect.value !== opt.value;
                                        sortSelect.value = opt.value;
                                        renderSortMenu();
                                        closeSortMenu();
                                        if (changed) {
                                            applyCatalogSort(opt.value);
                                        }
                                    });

                                    sortMenu.appendChild(item);
                                });
                            }

                            function openSortMenu() {
                                renderSortMenu();
                                const rect = sortTrigger.getBoundingClientRect();
                                const viewportW = window.innerWidth;
                                const menuWidth = Math.min(Math.max(rect.width, 196), viewportW - 16);
                                const alignedLeft = Math.min(Math.max(8, rect.right - menuWidth), viewportW - menuWidth - 8);

                                sortMenu.style.width = menuWidth + 'px';
                                sortMenu.style.left = alignedLeft + 'px';
                                sortMenu.classList.remove('hidden');

                                const menuHeight = sortMenu.scrollHeight || 132;
                                const spaceBelow = window.innerHeight - rect.bottom;
                                if (spaceBelow < menuHeight + 12 && rect.top > menuHeight + 12) {
                                    sortMenu.style.top = (rect.top - menuHeight - 6) + 'px';
                                } else {
                                    sortMenu.style.top = (rect.bottom + 6) + 'px';
                                }

                                sortTrigger.setAttribute('aria-expanded', 'true');
                                sortTrigger.classList.add('border-brand-gold', 'ring-1', 'ring-brand-gold/40');
                                sortChevron.classList.add('rotate-180', 'text-amber-400');
                                sortOpen = true;
                            }

                            sortTrigger.addEventListener('click', function (e) {
                                e.stopPropagation();
                                if (sortOpen) {
                                    closeSortMenu();
                                } else {
                                    openSortMenu();
                                }
                            });

                            sortTrigger.addEventListener('keydown', function (e) {
                                if (e.key === 'Escape') {
                                    closeSortMenu();
                                } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                                    e.preventDefault();
                                    const opts = Array.from(sortSelect.options);
                                    if (!opts.length) return;
                                    const curIdx = opts.findIndex(o => o.value === sortSelect.value);
                                    const nextIdx = e.key === 'ArrowDown'
                                        ? (curIdx + 1) % opts.length
                                        : (curIdx - 1 + opts.length) % opts.length;
                                    sortSelect.value = opts[nextIdx].value;
                                    applyCatalogSort(opts[nextIdx].value);
                                }
                            });

                            document.addEventListener('click', function (e) {
                                if (sortOpen && !sortMenu.contains(e.target) && !sortTrigger.contains(e.target)) {
                                    closeSortMenu();
                                }
                            });
                            window.addEventListener('resize', closeSortMenu);
                            window.addEventListener('scroll', closeSortMenu, { passive: true });
                        }
                    });
                </script>
            </aside>

            <!-- Products List -->
            <div class="lg:col-span-3">
                @if($products->isEmpty())
                    <div class="bg-brand-blue-dark/20 border border-brand-blue-light/10 text-center py-20 rounded-xl px-4">
                        <svg class="w-16 h-16 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h3 class="text-xl font-serif font-bold text-white mb-2">No Products Found</h3>
                        <p class="text-slate-400 text-sm">We couldn't find any products matching your selection.</p>
                        <a href="{{ route('products.index') }}" class="inline-block mt-6 px-6 py-2 bg-brand-gold hover:bg-brand-gold-dark text-slate-950 font-semibold rounded-full text-xs transition-colors duration-300">
                            View All Products
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            @include('partials.product-card', [
                                'product' => $product,
                                'imageHeightClass' => 'h-44',
                            ])
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
