@extends('layouts.owner')

@section('title', 'Dashboard Overview | BT Industrial Automation')
@section('header_title', 'Dashboard Overview')
@section('header_subtitle', 'System overview and quick controls for BT Industrial Automation')

@section('header_actions')
<a href="{{ route('owner.products.create') }}" class="px-4 py-2 bg-brand-gold hover:bg-brand-gold-dark text-slate-950 font-bold rounded-lg text-sm transition-all duration-300 transform hover:-translate-y-0.5 flex items-center gap-2 shadow-lg shadow-brand-gold/10">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    New Product
</a>
@endsection

@section('content')
<div class="space-y-8">

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 sm:gap-5">

        <!-- Total Products Card -->
        <div class="bg-glass-card hover-glass-card p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute inset-0 bg-dot-grid"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Catalog Products</span>
                    <h3 class="text-2xl xl:text-3xl font-serif font-bold text-white mt-2">{{ $productsCount }}</h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-slate-900 border border-brand-blue-light/50 flex items-center justify-center text-brand-gold group-hover:bg-brand-gold group-hover:text-slate-950 transition-all duration-300 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
            <div class="mt-4 text-xs text-slate-500 relative z-10">
                <a href="{{ route('owner.products.index') }}" class="hover:underline flex items-center gap-1">Manage Products &rarr;</a>
            </div>
        </div>

        <!-- Low Stock Alerts Highlighted Card -->
        <a href="{{ route('owner.products.index', ['filter' => 'low_stock']) }}"
           id="dashboard-alert-kpi-card"
           class="block p-5 rounded-2xl relative overflow-hidden group border transition-all duration-300 hover:-translate-y-0.5 {{ $lowStockAlertCount > 0 ? 'border-rose-500/45 bg-gradient-to-br from-rose-950/35 via-[#111827] to-amber-950/15 shadow-lg shadow-rose-950/20' : 'border-emerald-500/30 bg-[#111827]' }}">
            <div class="absolute inset-0 bg-dot-grid opacity-50"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <span class="text-[11px] {{ $lowStockAlertCount > 0 ? 'text-rose-300' : 'text-emerald-300' }} font-semibold uppercase tracking-wider">Low Stock Alerts</span>
                    <h3 id="dashboard-alert-kpi-count" class="text-2xl xl:text-3xl font-serif font-bold text-white mt-2">{{ $lowStockAlertCount }}</h3>
                </div>
                <div class="w-11 h-11 rounded-xl {{ $lowStockAlertCount > 0 ? 'bg-rose-950/60 border border-rose-500/40 text-rose-400 group-hover:bg-rose-500 group-hover:text-white' : 'bg-emerald-950/50 border border-emerald-500/30 text-emerald-400' }} flex items-center justify-center transition-all duration-300 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
            <div id="dashboard-alert-kpi-sub" class="mt-4 text-xs {{ $lowStockAlertCount > 0 ? 'text-rose-400 font-medium' : 'text-emerald-400' }} relative z-10">
                Below minimum threshold &rarr;
            </div>
        </a>

        <!-- Featured Products Card -->
        <div class="bg-glass-card hover-glass-card p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute inset-0 bg-dot-grid"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Featured Items</span>
                    <h3 class="text-2xl xl:text-3xl font-serif font-bold text-white mt-2">{{ $featuredCount }}</h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-slate-900 border border-brand-blue-light/50 flex items-center justify-center text-brand-gold group-hover:bg-brand-gold group-hover:text-slate-950 transition-all duration-300 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"></path></svg>
                </div>
            </div>
            <div class="mt-4 text-xs text-slate-500 relative z-10">
                Showcased on homepage grids.
            </div>
        </div>

        <!-- Total Categories Card -->
        <div class="bg-glass-card hover-glass-card p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute inset-0 bg-dot-grid"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Product Categories</span>
                    <h3 class="text-2xl xl:text-3xl font-serif font-bold text-white mt-2">{{ $categoriesCount }}</h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-slate-900 border border-brand-blue-light/50 flex items-center justify-center text-brand-gold group-hover:bg-brand-gold group-hover:text-slate-950 transition-all duration-300 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
            </div>
            <div class="mt-4 text-xs text-slate-500 relative z-10">
                <a href="{{ route('owner.categories.index') }}" class="hover:underline flex items-center gap-1">Manage Categories &rarr;</a>
            </div>
        </div>

        <!-- Total Inquiries Card -->
        <div class="bg-glass-card hover-glass-card p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute inset-0 bg-dot-grid"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Customer Inquiries</span>
                    <div class="flex items-baseline gap-2 mt-2">
                        <h3 class="text-2xl xl:text-3xl font-serif font-bold text-white">{{ $inquiriesCount }}</h3>
                        @if($unreadInquiriesCount > 0)
                            <span class="text-[10px] font-bold text-slate-950 bg-brand-gold px-2 py-0.5 rounded-full">
                                {{ $unreadInquiriesCount }} new
                            </span>
                        @endif
                    </div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-slate-900 border border-brand-blue-light/50 flex items-center justify-center text-brand-gold group-hover:bg-brand-gold group-hover:text-slate-950 transition-all duration-300 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div class="mt-4 text-xs text-slate-500 relative z-10">
                <a href="{{ route('owner.inquiries.index') }}" class="hover:underline flex items-center gap-1">Manage Messages &rarr;</a>
            </div>
        </div>

    </div>

    <!-- Low Stock & Restock Alerts Panel -->
    <div id="low-stock-alerts-panel" class="bg-[#111827]/90 border border-[#1e293b] rounded-2xl overflow-hidden shadow-xl">
        <div class="p-6 border-b border-[#1e293b] flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h4 class="font-serif font-bold text-lg text-white">Low Stock and Restock Alerts</h4>
                <span id="alerts-panel-pill"
                      class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $lowStockAlertCount > 0 ? 'bg-rose-500/15 border border-rose-500/35 text-rose-400' : 'bg-emerald-500/15 border border-emerald-500/30 text-emerald-400' }}">
                    @if($lowStockAlertCount > 0)
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <span>{{ $lowStockAlertCount }} {{ $lowStockAlertCount === 1 ? 'Alert' : 'Alerts' }}</span>
                    @else
                        <span>All Stocked</span>
                    @endif
                </span>
            </div>
            <a href="{{ route('owner.products.index', ['filter' => 'low_stock']) }}" class="text-xs font-semibold text-brand-gold hover:underline">
                View All Alerts &rarr;
            </a>
        </div>

        <div id="alerts-empty-state" class="{{ $lowStockAlerts->isEmpty() ? '' : 'hidden' }} p-10 text-center text-slate-400 text-sm">
            All products and variants are currently above their low-stock thresholds.
        </div>

        @if($lowStockAlerts->isNotEmpty())
            <div class="overflow-x-auto" id="alerts-table-wrap">
                <table class="w-full text-left border-collapse admin-responsive-table">
                    <thead>
                        <tr class="bg-slate-900/60 border-b border-[#1e293b] text-slate-400 text-[11px] uppercase font-semibold tracking-wider">
                            <th class="py-3.5 px-6">Product</th>
                            <th class="py-3.5 px-6">Stock Level</th>
                            <th class="py-3.5 px-6">Public Status</th>
                            <th class="py-3.5 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="alerts-table-body" class="divide-y divide-[#1e293b] text-sm">
                        @foreach($lowStockAlerts as $alertItem)
                            @php
                                $rowKey = $alertItem['type'] . '-' . $alertItem['id'];
                                $qty = (int) $alertItem['stock_qty'];
                                $min = (int) $alertItem['low_stock_threshold'];
                                $unitLabel = $qty === 1 ? '1 unit left' : "{$qty} units left";
                                $stockStatus = $alertItem['stock_status'];
                                $statusPillCls = match($stockStatus) {
                                    'Out of Stock' => 'bg-rose-500/15 border-rose-500/35 text-rose-400',
                                    'Pre-Order' => 'bg-sky-500/15 border-sky-500/35 text-sky-400',
                                    default => 'bg-emerald-500/15 border-emerald-500/35 text-emerald-400',
                                };
                            @endphp
                            <tr data-alert-row="{{ $rowKey }}" class="hover:bg-slate-900/40 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-white">{{ $alertItem['display_name'] }}</div>
                                    <div class="text-[11px] text-slate-500 font-mono mt-0.5">
                                        {{ $alertItem['sku'] }} &bull; {{ $alertItem['category_name'] }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span data-stock-level-text class="font-semibold {{ $qty === 0 ? 'text-rose-400' : 'text-amber-400' }}">
                                        {{ $unitLabel }} (Min: {{ $min }})
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span data-public-status-pill class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-xs font-semibold {{ $statusPillCls }}">
                                        {{ $stockStatus }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <button type="button"
                                            data-alert-item="{{ json_encode($alertItem) }}"
                                            onclick="openQuickStockModal(JSON.parse(this.getAttribute('data-alert-item')))"
                                            class="inline-flex items-center gap-1.5 text-xs bg-[#0a101d] border border-amber-500/40 hover:border-amber-400 text-amber-400 hover:bg-amber-500 hover:text-slate-950 font-bold px-3 py-1.5 rounded-lg transition-all cursor-pointer">
                                        + Update Stock
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Recent Products Table Section -->
    <div class="bg-brand-blue-dark/20 border border-brand-blue-light/20 rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-brand-blue-light/25 flex items-center justify-between">
            <h4 class="font-serif font-bold text-lg text-white">Recently Added Products</h4>
            <a href="{{ route('owner.products.index') }}" class="text-xs font-semibold text-brand-gold hover:underline">View All &rarr;</a>
        </div>

        @if($latestProducts->isEmpty())
            <div class="p-12 text-center text-slate-500 text-sm">
                No products added yet. Click <a href="{{ route('owner.products.create') }}" class="text-brand-gold hover:underline">here</a> to add your first product.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse admin-responsive-table">
                    <thead>
                        <tr class="bg-slate-900/60 border-b border-brand-blue-light/20 text-slate-400 text-xs uppercase font-semibold">
                            <th class="py-4 px-6">Product</th>
                            <th class="py-4 px-6">Category</th>
                            <th class="py-4 px-6">Price</th>
                            <th class="py-4 px-6">Featured</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-blue-light/10 text-sm">
                        @foreach($latestProducts as $prod)
                            <tr class="hover:bg-brand-blue-light/5 transition-colors">
                                <td class="py-4 px-6 font-semibold text-white">{{ $prod->name }}</td>
                                <td class="py-4 px-6 text-slate-400">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-brand-blue-light/30 border border-brand-blue-light/50 text-xs">
                                        {{ $prod->category->name }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-mono text-brand-gold">LKR {{ number_format($prod->effective_price, 2) }}</td>
                                <td class="py-4 px-6">
                                    @if($prod->is_featured)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-brand-gold/10 border border-brand-gold/30 text-brand-gold text-xs font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-brand-gold"></span>
                                            Yes
                                        </span>
                                    @else
                                        <span class="text-slate-500 text-xs">No</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('owner.products.edit', $prod->id) }}" class="inline-flex items-center gap-1 text-xs bg-slate-900 border border-brand-blue-light hover:border-brand-gold text-slate-300 hover:text-brand-gold font-bold px-3 py-1.5 rounded-lg transition-all duration-300">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Recent Inquiries Section -->
    <div class="bg-brand-blue-dark/20 border border-brand-blue-light/20 rounded-2xl overflow-hidden mt-8">
        <div class="p-6 border-b border-brand-blue-light/25 flex items-center justify-between">
            <h4 class="font-serif font-bold text-lg text-white">Recent Customer Inquiries</h4>
            <a href="{{ route('owner.inquiries.index') }}" class="text-xs font-semibold text-brand-gold hover:underline">View All &rarr;</a>
        </div>

        @if($latestInquiries->isEmpty())
            <div class="p-12 text-center text-slate-500 text-sm">
                No customer inquiries received yet.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse admin-responsive-table">
                    <thead>
                        <tr class="bg-slate-900/60 border-b border-brand-blue-light/20 text-slate-400 text-xs uppercase font-semibold">
                            <th class="py-4 px-6">Sender</th>
                            <th class="py-4 px-6">Contact Info</th>
                            <th class="py-4 px-6">Snippet</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-blue-light/10 text-sm">
                        @foreach($latestInquiries as $inq)
                            <tr class="hover:bg-brand-blue-light/5 transition-colors {{ !$inq->is_read ? 'font-semibold text-white bg-brand-blue-light/5' : 'text-slate-300' }}">
                                <td class="py-4 px-6 text-white">{{ $inq->name }}</td>
                                <td class="py-4 px-6 text-slate-400 font-mono text-xs">
                                    <div>{{ $inq->email }}</div>
                                    @if($inq->phone)
                                        <div class="mt-0.5">{{ $inq->phone }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-slate-400 max-w-xs truncate">
                                    {{ Str::limit($inq->message, 60) }}
                                </td>
                                <td class="py-4 px-6">
                                    @if(!$inq->is_read)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-brand-gold/10 border border-brand-gold/30 text-brand-gold text-xs font-semibold">
                                            New
                                        </span>
                                    @else
                                        <span class="text-slate-500 text-xs">Read</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex justify-end items-center gap-2">
                                        <form action="{{ route('owner.inquiries.toggle-read', $inq->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs bg-slate-900 border border-brand-blue-light hover:border-brand-gold text-slate-300 hover:text-brand-gold font-bold px-2.5 py-1.5 rounded-lg transition-all duration-300 cursor-pointer">
                                                {{ $inq->is_read ? 'Mark Unread' : 'Mark Read' }}
                                            </button>
                                        </form>
                                        <a href="{{ route('owner.inquiries.index') }}" class="text-xs bg-brand-blue-light/20 hover:bg-brand-gold hover:text-slate-950 text-white font-bold px-2.5 py-1.5 rounded-lg transition-all duration-300">
                                            View
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

<!-- Quick Update Stock Modal -->
<div id="quick-stock-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
    <div class="bg-[#111827] border border-[#1e293b] w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#1e293b] flex items-center justify-between bg-slate-900/60">
            <div>
                <h3 class="text-base font-serif font-bold text-white">Quick Restock Update</h3>
                <p id="quick-stock-subtitle" class="text-xs text-slate-400 mt-0.5 truncate max-w-xs"></p>
            </div>
            <button type="button" onclick="closeQuickStockModal()" class="text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="quick-stock-form" class="p-6 space-y-5">
            <div>
                <div class="flex items-center justify-between text-xs text-slate-400 mb-2">
                    <label for="quick-stock-qty" class="font-semibold uppercase tracking-wider">New Stock Quantity (Admin Only)</label>
                    <span id="quick-stock-current-hint" class="font-mono text-amber-400"></span>
                </div>
                <input id="quick-stock-qty" type="number" min="0" step="1" required
                       class="w-full bg-[#0a101d] border border-[#1e293b] focus:border-amber-500 rounded-xl px-4 py-3 text-base font-mono font-bold text-white focus:outline-none">
                <div class="flex flex-wrap items-center gap-2 mt-2.5">
                    <span class="text-[11px] text-slate-500">Quick add:</span>
                    <button type="button" onclick="adjustQuickStock(5)" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-mono text-amber-400 cursor-pointer">+5</button>
                    <button type="button" onclick="adjustQuickStock(10)" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-mono text-amber-400 cursor-pointer">+10</button>
                    <button type="button" onclick="adjustQuickStock(25)" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-mono text-amber-400 cursor-pointer">+25</button>
                </div>
            </div>

            <div id="quick-stock-error" class="hidden text-xs text-rose-400 bg-rose-950/30 border border-rose-500/30 px-3 py-2 rounded-lg"></div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-[#1e293b]">
                <button type="button" onclick="closeQuickStockModal()" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs font-bold cursor-pointer">
                    Cancel
                </button>
                <button type="submit" id="quick-stock-submit" class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold cursor-pointer">
                    Save Stock
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let activeStockItem = null;
    const csrfTokenDash = @json(csrf_token());

    function openQuickStockModal(item) {
        activeStockItem = item;
        document.getElementById('quick-stock-subtitle').textContent = item.display_name;
        document.getElementById('quick-stock-current-hint').textContent = `Current: ${item.stock_qty} (Min: ${item.low_stock_threshold})`;
        document.getElementById('quick-stock-qty').value = item.stock_qty;
        document.getElementById('quick-stock-error').classList.add('hidden');

        const modal = document.getElementById('quick-stock-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('quick-stock-qty').focus();
    }

    function closeQuickStockModal() {
        const modal = document.getElementById('quick-stock-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        activeStockItem = null;
    }

    function adjustQuickStock(delta) {
        const input = document.getElementById('quick-stock-qty');
        const current = Math.max(0, parseInt(input.value || '0', 10) || 0);
        input.value = current + delta;
    }

    function applyStatusPillStyles(pillEl, status) {
        if (!pillEl) return;
        pillEl.textContent = status;
        pillEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full border text-xs font-semibold ';
        if (status === 'Out of Stock') {
            pillEl.className += 'bg-rose-500/15 border-rose-500/35 text-rose-400';
        } else if (status === 'Pre-Order') {
            pillEl.className += 'bg-sky-500/15 border-sky-500/35 text-sky-400';
        } else {
            pillEl.className += 'bg-emerald-500/15 border-emerald-500/35 text-emerald-400';
        }
    }

    document.getElementById('quick-stock-form').addEventListener('submit', async function (e) {
        e.preventDefault();
        if (!activeStockItem) return;

        const submitBtn = document.getElementById('quick-stock-submit');
        const errBox = document.getElementById('quick-stock-error');
        const newQty = Math.max(0, parseInt(document.getElementById('quick-stock-qty').value || '0', 10) || 0);

        submitBtn.disabled = true;
        submitBtn.textContent = 'Saving...';
        errBox.classList.add('hidden');

        const variantStockTpl = @json(route('owner.variants.stock.update', ['id' => '__ID__']));
        const productStockTpl = @json(route('owner.products.stock.update', ['id' => '__ID__']));
        const url = activeStockItem.type === 'variant'
            ? variantStockTpl.replace('__ID__', activeStockItem.id)
            : productStockTpl.replace('__ID__', activeStockItem.id);

        try {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfTokenDash,
                },
                body: JSON.stringify({ stock_qty: newQty }),
            });
            const data = await res.json();

            if (!res.ok || !data.success) {
                errBox.textContent = data.message || 'Could not update stock.';
                errBox.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Save Stock';
                return;
            }

            const rowKey = `${data.type}-${data.id}`;
            const row = document.querySelector(`[data-alert-row="${rowKey}"]`);
            if (row) {
                if (data.is_low_stock) {
                    const levelEl = row.querySelector('[data-stock-level-text]');
                    if (levelEl) {
                        const unitStr = data.stock_qty === 1 ? '1 unit left' : `${data.stock_qty} units left`;
                        levelEl.textContent = `${unitStr} (Min: ${data.low_stock_threshold})`;
                        levelEl.className = `font-semibold ${data.stock_qty === 0 ? 'text-rose-400' : 'text-amber-400'}`;
                    }
                    applyStatusPillStyles(row.querySelector('[data-public-status-pill]'), data.stock_status);
                    activeStockItem.stock_qty = data.stock_qty;
                    activeStockItem.stock_status = data.stock_status;
                    const btn = row.querySelector('button');
                    if (btn) {
                        btn.setAttribute('data-alert-item', JSON.stringify(activeStockItem));
                    }
                } else {
                    row.remove();
                }
            }

            // Refresh alert counts across Dashboard & global sidebar/header bell
            const totalAlerts = data.alert_count;
            const kpiCount = document.getElementById('dashboard-alert-kpi-count');
            const panelPill = document.getElementById('alerts-panel-pill');
            const tbody = document.getElementById('alerts-table-body');
            const tableWrap = document.getElementById('alerts-table-wrap');
            const emptyState = document.getElementById('alerts-empty-state');

            if (kpiCount) kpiCount.textContent = String(totalAlerts);
            if (panelPill) {
                if (totalAlerts > 0) {
                    panelPill.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-500/15 border border-rose-500/35 text-rose-400';
                    panelPill.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span>${totalAlerts} ${totalAlerts === 1 ? 'Alert' : 'Alerts'}</span>`;
                } else {
                    panelPill.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/15 border border-emerald-500/30 text-emerald-400';
                    panelPill.textContent = 'All Stocked';
                }
            }
            if (tbody && tbody.children.length === 0) {
                if (tableWrap) tableWrap.classList.add('hidden');
                if (emptyState) emptyState.classList.remove('hidden');
            }
            if (window.updateAdminStockAlertBadges) {
                window.updateAdminStockAlertBadges(totalAlerts);
            }

            closeQuickStockModal();
        } catch (err) {
            errBox.textContent = 'Network error while saving stock.';
            errBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Save Stock';
        }
    });
</script>
@endsection
