<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>@yield('title', 'Owner Dashboard | BT Industrial Automation')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('logo-monogram.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo-monogram.png') }}">

    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen antialiased">

    <!-- Top Mobile Header -->
    <header class="bg-brand-blue-dark border-b border-brand-blue-light/50 lg:hidden sticky top-0 z-50">
        <div class="px-4 py-3 flex items-center justify-between">
            <a href="{{ route('owner.dashboard') }}" class="flex items-center gap-2">
                <img src="{{ asset('logo-monogram.png') }}" alt="BT Logo" class="w-8 h-8 object-contain">
                <span class="font-serif font-bold text-sm tracking-wide text-white">Owner Portal</span>
            </a>
            <button onclick="toggleSidebar()" class="p-2 text-slate-400 hover:text-brand-gold focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>
        </div>
    </header>

    <!-- Sidebar Navigation -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-brand-blue-dark border-r border-brand-blue-light/40 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col justify-between pt-16 lg:pt-0">
        <div class="p-6">
            <div class="hidden lg:flex items-center gap-3 mb-8">
                <img src="{{ asset('logo-monogram.png') }}" alt="BT Logo" class="w-10 h-10 object-contain">
                <div class="flex flex-col">
                    <h2 class="font-serif font-bold text-sm tracking-wider text-white">BT INDUSTRIAL</h2>
                    <span class="text-[8px] font-sans tracking-[0.15em] text-slate-400 font-semibold uppercase">{{ Auth::user()->isOwner() ? 'Owner Admin' : 'Staff Portal' }}</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1">
                <a href="{{ route('owner.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ request()->routeIs('owner.dashboard') ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path>
                    </svg>
                    Dashboard
                </a>
                
                <a href="{{ route('owner.products.index') }}" 
                   class="flex items-center justify-between px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ (request()->routeIs('owner.products.*') && !request()->routeIs('owner.products.bulk-import*')) ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>Products</span>
                    </div>
                    <span id="sidebar-low-stock-badge"
                          class="{{ ($headerLowStockCount ?? 0) > 0 ? 'inline-flex' : 'hidden' }} items-center justify-center min-w-[20px] h-5 px-1.5 text-[10px] font-bold rounded-full bg-rose-500 text-white shadow-sm">
                        {{ $headerLowStockCount ?? 0 }}
                    </span>
                </a>

                <a href="{{ route('owner.products.bulk-import') }}"
                   class="ml-4 flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium rounded-xl border transition-all duration-300 {{ request()->routeIs('owner.products.bulk-import*') ? 'bg-amber-500/15 border-amber-500/40 text-amber-400 font-bold' : 'border-transparent text-slate-400 hover:bg-brand-blue-light/20 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Bulk Import
                </a>

                <a href="{{ route('owner.categories.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ request()->routeIs('owner.categories.*') ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Categories
                </a>

                <a href="{{ route('owner.downloads.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ request()->routeIs('owner.downloads.*') ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Software Downloads
                </a>

                <a href="{{ route('owner.testimonials.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ request()->routeIs('owner.testimonials.*') ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Testimonials
                </a>

                <a href="{{ route('owner.inquiries.index') }}" 
                   class="flex items-center justify-between px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ request()->routeIs('owner.inquiries.*') ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Inquiries</span>
                    </div>
                    @php
                        $unreadInquiriesCount = \App\Models\Inquiry::where('is_read', false)->count();
                    @endphp
                    @if($unreadInquiriesCount > 0)
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('owner.inquiries.*') ? 'bg-slate-950 text-brand-gold' : 'bg-brand-gold text-slate-950' }}">
                            {{ $unreadInquiriesCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('owner.repairs.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ request()->routeIs('owner.repairs.*') ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    VFD Repairs
                </a>

                <a href="{{ route('owner.business-hours.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ request()->routeIs('owner.business-hours.*') ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Business Hours
                </a>

                <a href="{{ route('owner.settings') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300 {{ request()->routeIs('owner.settings*') ? 'text-slate-950 bg-brand-gold font-bold shadow-lg shadow-brand-gold/10' : 'text-slate-400 hover:bg-brand-blue-light/30 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Security Settings
                </a>
            </nav>
        </div>

        <!-- Bottom Actions -->
        <div class="p-6 border-t border-brand-blue-light/20 bg-brand-blue-dark/50">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 rounded-full bg-brand-gold/20 flex items-center justify-center text-brand-gold font-bold text-sm shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-white font-medium truncate">{{ Auth::user()->name }}</span>
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider shrink-0 {{ Auth::user()->isOwner() ? 'bg-amber-500/15 text-amber-400 border border-amber-500/35' : 'bg-sky-500/15 text-sky-400 border border-sky-500/35' }}">
                            {{ Auth::user()->isOwner() ? 'Owner' : 'Staff' }}
                        </span>
                    </div>
                    <span class="text-[10px] text-slate-500 truncate">{{ Auth::user()->email }}</span>
                </div>
            </div>

            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xs text-slate-400 hover:text-brand-gold transition-colors py-2 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Public Website
            </a>

            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded-lg bg-red-950/20 border border-red-900/50 hover:bg-red-900 text-red-300 hover:text-white text-xs font-semibold transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper (lg:pl-64 offsets content from the fixed sidebar on large displays) -->
    <div class="lg:pl-64 min-h-screen flex flex-col min-w-0">
        <!-- Main Content Area -->
        <main class="flex-grow p-4 sm:p-6 md:p-8 lg:p-10 bg-slate-950 min-h-0 min-w-0">
            <!-- Breadcrumbs / Top header info -->
            <div class="mb-6 sm:mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-brand-blue-light/10 pb-5 sm:pb-6">
                <div class="min-w-0">
                    <h1 class="text-2xl md:text-3xl font-serif font-bold text-white tracking-wide break-words">
                        @yield('header_title', 'Owner Dashboard')
                    </h1>
                    <p class="text-slate-400 text-xs mt-1">@yield('header_subtitle', 'Manage catalog products and configuration parameters')</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 w-full md:w-auto">
                    <!-- Notification Bell for Low Stock Alerts -->
                    <div class="relative" id="header-low-stock-bell-wrap">
                        <button type="button"
                                id="header-low-stock-bell-btn"
                                onclick="toggleLowStockBellDropdown(event)"
                                aria-label="Low stock alerts"
                                class="relative p-2.5 rounded-lg bg-[#111827] border border-[#1e293b] hover:border-amber-500/60 text-slate-300 hover:text-amber-400 transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span id="header-low-stock-badge"
                                  class="{{ ($headerLowStockCount ?? 0) > 0 ? 'flex' : 'hidden' }} absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 items-center justify-center rounded-full bg-rose-500 text-white text-[10px] font-bold ring-2 ring-slate-950">
                                {{ $headerLowStockCount ?? 0 }}
                            </span>
                        </button>

                        <!-- Quick Alerts Dropdown -->
                        <div id="low-stock-bell-menu"
                             class="hidden fixed inset-x-3 top-16 sm:inset-auto sm:absolute sm:right-0 sm:top-auto sm:mt-2 sm:w-96 bg-[#0d1526] border border-[#1e293b] rounded-2xl shadow-2xl z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-[#1e293b] bg-slate-900/70 flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-white">Low Stock Alerts</span>
                                <span id="header-bell-summary-pill" class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ ($headerLowStockCount ?? 0) > 0 ? 'bg-rose-500/20 text-rose-400 border border-rose-500/35' : 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' }}">
                                    {{ ($headerLowStockCount ?? 0) > 0 ? ($headerLowStockCount . ' Alerts') : 'All Stocked' }}
                                </span>
                            </div>

                            <div class="max-h-64 overflow-y-auto divide-y divide-[#1e293b]">
                                @forelse(($headerLowStockAlerts ?? collect()) as $bellAlert)
                                    <a href="{{ route('owner.products.index', ['filter' => 'low_stock', 'search' => $bellAlert['name']]) }}"
                                       class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-slate-900/70 transition-colors">
                                        <div class="min-w-0">
                                            <div class="text-xs font-semibold text-white truncate">{{ $bellAlert['display_name'] }}</div>
                                            <div class="text-[10px] text-slate-400 font-mono mt-0.5">Min threshold: {{ $bellAlert['low_stock_threshold'] }}</div>
                                        </div>
                                        <span class="shrink-0 text-xs font-bold {{ $bellAlert['stock_qty'] === 0 ? 'text-rose-400' : 'text-amber-400' }}">
                                            {{ $bellAlert['stock_qty'] }} left
                                        </span>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-slate-400">
                                        All products and variants are above minimum stock levels.
                                    </div>
                                @endforelse
                            </div>

                            <div class="px-4 py-2.5 border-t border-[#1e293b] bg-slate-900/50 flex items-center justify-between gap-2">
                                <a href="{{ route('owner.dashboard') }}#low-stock-alerts-panel"
                                   class="text-[11px] font-semibold text-slate-400 hover:text-white transition-colors">
                                    Dashboard Panel
                                </a>
                                <a href="{{ route('owner.products.index', ['filter' => 'low_stock']) }}"
                                   class="text-[11px] font-bold text-amber-400 hover:text-amber-300 transition-colors">
                                    View Low Stock Filter &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    @yield('header_actions')
                </div>
            </div>

            <!-- Flash Session Alerts -->
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 bg-emerald-950/30 border border-emerald-800 text-emerald-200 px-4 py-3.5 rounded-xl text-sm">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 bg-red-950/30 border border-red-800 text-red-200 px-4 py-3.5 rounded-xl text-sm">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Backdrop for mobile sidebar -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm hidden lg:hidden"></div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        // Convert wide Admin tables labeled .admin-responsive-table into stacked mobile cards (< 768px)
        document.addEventListener('DOMContentLoaded', function () {
            function hydrateResponsiveTable(table) {
                const ths = Array.from(table.querySelectorAll('thead th'));
                if (!ths.length) return;

                const labels = ths.map(th =>
                    (th.getAttribute('data-mobile-label') || th.textContent || '')
                        .replace(/\s*\([^)]*\)/g, '')
                        .replace(/\s+/g, ' ')
                        .trim()
                );

                const applyRows = () => {
                    table.querySelectorAll('tbody tr').forEach(tr => {
                        const tds = Array.from(tr.children);
                        if (tds.length === 1 && tds[0].hasAttribute('colspan')) {
                            tr.classList.add('mobile-empty-row');
                            return;
                        }
                        tr.classList.remove('mobile-empty-row');
                        tds.forEach((td, idx) => {
                            if (idx === 0) {
                                td.setAttribute('data-mobile-cell', 'primary');
                                td.removeAttribute('data-label');
                                return;
                            }
                            const lbl = labels[idx] || '';
                            const isActionCol = /^(actions?|details \/ actions)$/i.test(lbl) || (idx === ths.length - 1 && ths[idx].classList.contains('text-right'));
                            if (isActionCol) {
                                td.setAttribute('data-mobile-cell', 'actions');
                                td.removeAttribute('data-label');
                            } else if (lbl) {
                                td.setAttribute('data-label', lbl);
                                if (!td.querySelector(':scope > .mobile-cell-value')) {
                                    const wrap = document.createElement('div');
                                    wrap.className = 'mobile-cell-value';
                                    while (td.firstChild) {
                                        wrap.appendChild(td.firstChild);
                                    }
                                    td.appendChild(wrap);
                                }
                            }
                        });
                    });
                };

                applyRows();
                const tbody = table.querySelector('tbody');
                if (tbody && !tbody.dataset.responsiveObserved) {
                    tbody.dataset.responsiveObserved = 'true';
                    new MutationObserver(applyRows).observe(tbody, { childList: true });
                }
            }

            document.querySelectorAll('table.admin-responsive-table').forEach(hydrateResponsiveTable);
        });

        // Global Admin Custom Dark Dropdown Enhancer
        (function () {
            let activeDropdown = null;

            function closeAllDropdowns() {
                if (!activeDropdown) return;
                const { menu, trigger, chevron } = activeDropdown;
                menu.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.classList.remove('border-amber-500', 'ring-1', 'ring-amber-500');
                chevron.classList.remove('rotate-180', 'text-amber-400');
                activeDropdown = null;
            }

            function enhanceSelect(select) {
                if (!select || select.dataset.uiEnhanced === 'true') return;
                select.dataset.uiEnhanced = 'true';
                select.classList.add('admin-ui-select-native');

                const wrapper = document.createElement('div');
                wrapper.className = 'relative w-full admin-dropdown-wrapper';
                select.parentNode.insertBefore(wrapper, select);
                wrapper.appendChild(select);

                // Keep native select focusable/submittable for form & required validation
                select.classList.add('opacity-0', 'pointer-events-none', 'absolute', 'inset-0', 'w-full', 'h-full');
                select.tabIndex = -1;

                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.className = 'w-full flex items-center justify-between gap-2 bg-slate-900/95 hover:bg-slate-900 border border-[#1e293b] hover:border-amber-500/60 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 rounded-xl px-3.5 py-2.5 text-sm text-left transition-all duration-200 cursor-pointer';

                const labelSpan = document.createElement('span');
                labelSpan.className = 'truncate font-medium';

                const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                chevron.setAttribute('class', 'w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200');
                chevron.setAttribute('fill', 'none');
                chevron.setAttribute('stroke', 'currentColor');
                chevron.setAttribute('viewBox', '0 0 24 24');
                chevron.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>';

                trigger.appendChild(labelSpan);
                trigger.appendChild(chevron);
                wrapper.appendChild(trigger);

                const menu = document.createElement('div');
                menu.setAttribute('role', 'listbox');
                menu.className = 'admin-dropdown-menu hidden fixed z-[9999] bg-[#0f172a] border border-[#1e293b] rounded-xl shadow-2xl shadow-black/70 p-1.5 max-h-60 overflow-y-auto backdrop-blur-md';
                document.body.appendChild(menu);

                function renderOptions() {
                    const selectedOption = select.options[select.selectedIndex];
                    if (selectedOption) {
                        labelSpan.textContent = selectedOption.textContent.trim();
                        labelSpan.className = selectedOption.disabled
                            ? 'truncate text-slate-500'
                            : 'truncate text-slate-100 font-medium';
                    } else {
                        labelSpan.textContent = 'Select...';
                        labelSpan.className = 'truncate text-slate-500';
                    }

                    menu.innerHTML = '';
                    Array.from(select.options).forEach((opt) => {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.setAttribute('role', 'option');
                        const isSelected = opt.value === select.value && !opt.disabled;
                        item.setAttribute('aria-selected', isSelected ? 'true' : 'false');

                        if (opt.disabled) {
                            item.disabled = true;
                            item.className = 'w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs text-slate-500 cursor-not-allowed text-left';
                        } else if (isSelected) {
                            item.className = 'w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm bg-amber-500/15 text-amber-400 font-semibold text-left cursor-pointer transition-colors';
                        } else {
                            item.className = 'w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm text-slate-200 hover:bg-slate-800/90 hover:text-amber-300 text-left cursor-pointer transition-colors';
                        }

                        const textEl = document.createElement('span');
                        textEl.className = 'truncate';
                        textEl.textContent = opt.textContent.trim();
                        item.appendChild(textEl);

                        if (isSelected) {
                            const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                            check.setAttribute('class', 'w-4 h-4 text-amber-400 shrink-0');
                            check.setAttribute('fill', 'none');
                            check.setAttribute('stroke', 'currentColor');
                            check.setAttribute('viewBox', '0 0 24 24');
                            check.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>';
                            item.appendChild(check);
                        }

                        if (!opt.disabled) {
                            item.addEventListener('click', function (e) {
                                e.stopPropagation();
                                const changed = select.value !== opt.value;
                                select.value = opt.value;
                                renderOptions();
                                closeAllDropdowns();
                                if (changed) {
                                    select.dispatchEvent(new Event('change', { bubbles: true }));
                                }
                            });
                        }

                        menu.appendChild(item);
                    });
                }

                function positionAndOpenMenu() {
                    const rect = trigger.getBoundingClientRect();
                    const viewportW = window.innerWidth;
                    const menuWidth = Math.min(Math.max(rect.width, 140), viewportW - 16);
                    const clampedLeft = Math.min(Math.max(8, rect.left), viewportW - menuWidth - 8);
                    menu.style.width = menuWidth + 'px';
                    menu.style.left = clampedLeft + 'px';

                    menu.classList.remove('hidden');
                    const menuHeight = Math.min(menu.scrollHeight, 240);
                    const spaceBelow = window.innerHeight - rect.bottom;

                    if (spaceBelow < menuHeight + 12 && rect.top > menuHeight + 12) {
                        menu.style.top = (rect.top - menuHeight - 6) + 'px';
                    } else {
                        menu.style.top = (rect.bottom + 6) + 'px';
                    }

                    trigger.setAttribute('aria-expanded', 'true');
                    trigger.classList.add('border-amber-500', 'ring-1', 'ring-amber-500');
                    chevron.classList.add('rotate-180', 'text-amber-400');
                    activeDropdown = { menu, trigger, chevron };
                }

                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isSame = activeDropdown && activeDropdown.menu === menu;
                    closeAllDropdowns();
                    if (!isSame) {
                        renderOptions();
                        positionAndOpenMenu();
                    }
                });

                trigger.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        closeAllDropdowns();
                    } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        const enabled = Array.from(select.options).filter(o => !o.disabled);
                        if (!enabled.length) return;
                        const curIdx = enabled.findIndex(o => o.value === select.value);
                        const nextIdx = e.key === 'ArrowDown'
                            ? (curIdx + 1) % enabled.length
                            : (curIdx - 1 + enabled.length) % enabled.length;
                        select.value = enabled[nextIdx].value;
                        renderOptions();
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });

                // Intercept programmatic select.value = "..." updates
                const nativeDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
                Object.defineProperty(select, 'value', {
                    get() {
                        return nativeDescriptor.get.call(this);
                    },
                    set(val) {
                        nativeDescriptor.set.call(this, val);
                        renderOptions();
                    }
                });

                select.addEventListener('change', renderOptions);

                if (select.form) {
                    select.form.addEventListener('reset', function () {
                        setTimeout(renderOptions, 0);
                    });
                }

                const observer = new MutationObserver(renderOptions);
                observer.observe(select, { childList: true, subtree: true, attributes: true });

                renderOptions();
            }

            window.enhanceAdminSelect = enhanceSelect;

            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('main select').forEach(enhanceSelect);
            });

            document.addEventListener('click', closeAllDropdowns);
            window.addEventListener('resize', closeAllDropdowns);
            window.addEventListener('scroll', function (e) {
                if (activeDropdown && e.target !== activeDropdown.menu) {
                    closeAllDropdowns();
                }
            }, true);
        })();

        // Low-Stock Header Bell & Global Badge Sync
        function toggleLowStockBellDropdown(e) {
            if (e) e.stopPropagation();
            const menu = document.getElementById('low-stock-bell-menu');
            if (!menu) return;
            menu.classList.toggle('hidden');
        }

        window.updateAdminStockAlertBadges = function (count) {
            const safeCount = Math.max(0, parseInt(count || 0, 10) || 0);
            const sidebarBadge = document.getElementById('sidebar-low-stock-badge');
            const headerBadge = document.getElementById('header-low-stock-badge');
            const bellPill = document.getElementById('header-bell-summary-pill');

            if (sidebarBadge) {
                sidebarBadge.textContent = String(safeCount);
                sidebarBadge.classList.toggle('hidden', safeCount <= 0);
                sidebarBadge.classList.toggle('inline-flex', safeCount > 0);
            }
            if (headerBadge) {
                headerBadge.textContent = String(safeCount);
                headerBadge.classList.toggle('hidden', safeCount <= 0);
                headerBadge.classList.toggle('flex', safeCount > 0);
            }
            if (bellPill) {
                bellPill.textContent = safeCount > 0 ? `${safeCount} Alerts` : 'All Stocked';
                bellPill.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold ' + (
                    safeCount > 0
                        ? 'bg-rose-500/20 text-rose-400 border border-rose-500/35'
                        : 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30'
                );
            }
        };

        document.addEventListener('click', function (e) {
            const wrap = document.getElementById('header-low-stock-bell-wrap');
            const menu = document.getElementById('low-stock-bell-menu');
            if (menu && wrap && !wrap.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

    <!-- Custom Admin Confirmation & Notification Modal -->
    <div id="admin-confirm-modal"
         class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/80 backdrop-blur-md p-4 transition-opacity duration-200 opacity-0"
         role="dialog"
         aria-modal="true"
         aria-labelledby="admin-confirm-title">
        <div id="admin-confirm-panel"
             class="w-full max-w-md bg-[#111827] border border-[#1e293b] rounded-2xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-200">
            <!-- Top Accent Bar -->
            <div id="admin-confirm-accent" class="h-1 w-full bg-gradient-to-r from-rose-500 via-amber-500 to-rose-500"></div>

            <div class="p-6">
                <div class="flex items-start gap-4">
                    <div id="admin-confirm-icon-wrap"
                         class="w-11 h-11 rounded-xl bg-rose-500/15 border border-rose-500/35 text-rose-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 id="admin-confirm-title" class="text-lg font-serif font-bold text-white leading-snug">
                            Confirm Action
                        </h3>
                        <p id="admin-confirm-message" class="text-sm text-slate-300 mt-1.5 leading-relaxed"></p>
                        <div id="admin-confirm-item-wrap" class="hidden mt-3 px-3 py-2 rounded-xl bg-[#0a101d] border border-[#1e293b] text-xs font-semibold text-amber-400 truncate"></div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-900/60 border-t border-[#1e293b] flex items-center justify-end gap-3">
                <button type="button" id="admin-confirm-cancel"
                        class="px-4 py-2 rounded-xl bg-[#0a101d] border border-[#1e293b] hover:border-slate-600 text-slate-300 hover:text-white text-xs font-bold transition-all cursor-pointer">
                    Cancel
                </button>
                <button type="button" id="admin-confirm-ok"
                        class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-lg shadow-rose-950/40 transition-all cursor-pointer inline-flex items-center gap-1.5">
                    Delete
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Admin Toast Notification -->
    <div id="admin-toast-container" class="fixed bottom-5 right-5 z-[110] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <script>
        (function () {
            const modal = document.getElementById('admin-confirm-modal');
            const panel = document.getElementById('admin-confirm-panel');
            const titleEl = document.getElementById('admin-confirm-title');
            const msgEl = document.getElementById('admin-confirm-message');
            const itemWrap = document.getElementById('admin-confirm-item-wrap');
            const okBtn = document.getElementById('admin-confirm-ok');
            const cancelBtn = document.getElementById('admin-confirm-cancel');
            const iconWrap = document.getElementById('admin-confirm-icon-wrap');
            const accent = document.getElementById('admin-confirm-accent');

            let activeResolver = null;

            function closeDialog(result) {
                if (!modal) return;
                const resolver = activeResolver;
                activeResolver = null;
                if (!resolver) return;
                okBtn.disabled = true;
                modal.classList.add('opacity-0');
                if (panel) panel.classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    okBtn.disabled = false;
                    resolver(result);
                }, 120);
            }

            window.adminConfirm = function (options) {
                const opts = typeof options === 'string' ? { message: options } : (options || {});
                const title = opts.title || 'Confirm Deletion';
                const message = opts.message || 'Are you sure you want to continue?';
                const itemLabel = opts.item || '';
                const confirmText = opts.confirmText || 'Delete';
                const cancelText = opts.cancelText || 'Cancel';
                const variant = opts.variant || 'danger';

                titleEl.textContent = title;
                msgEl.textContent = message;
                okBtn.textContent = confirmText;
                cancelBtn.textContent = cancelText;

                if (itemLabel) {
                    itemWrap.textContent = itemLabel;
                    itemWrap.classList.remove('hidden');
                } else {
                    itemWrap.classList.add('hidden');
                }

                if (variant === 'warning') {
                    accent.className = 'h-1 w-full bg-gradient-to-r from-amber-500 via-yellow-400 to-amber-500';
                    iconWrap.className = 'w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/35 text-amber-400 flex items-center justify-center shrink-0';
                    okBtn.className = 'px-5 py-2 rounded-xl bg-brand-gold hover:bg-amber-400 text-slate-950 text-xs font-bold shadow-lg shadow-amber-950/30 transition-all cursor-pointer inline-flex items-center gap-1.5';
                } else {
                    accent.className = 'h-1 w-full bg-gradient-to-r from-rose-500 via-amber-500 to-rose-500';
                    iconWrap.className = 'w-11 h-11 rounded-xl bg-rose-500/15 border border-rose-500/35 text-rose-400 flex items-center justify-center shrink-0';
                    okBtn.className = 'px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-lg shadow-rose-950/40 transition-all cursor-pointer inline-flex items-center gap-1.5';
                }

                okBtn.disabled = false;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                requestAnimationFrame(() => {
                    modal.classList.remove('opacity-0');
                    if (panel) panel.classList.remove('scale-95');
                });
                cancelBtn.focus();

                return new Promise((resolve) => {
                    activeResolver = resolve;
                });
            };

            window.adminNotify = function (message, type = 'info') {
                const container = document.getElementById('admin-toast-container');
                if (!container) return;
                const toast = document.createElement('div');
                const isErr = type === 'error';
                toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3.5 rounded-xl border shadow-2xl text-xs font-semibold transition-all duration-200 ${
                    isErr
                        ? 'bg-[#1a1016] border-rose-500/45 text-rose-200'
                        : 'bg-[#111827] border-amber-500/45 text-amber-200'
                }`;
                const dot = document.createElement('span');
                dot.className = `w-2 h-2 rounded-full ${isErr ? 'bg-rose-400' : 'bg-amber-400'} shrink-0`;
                const textSpan = document.createElement('span');
                textSpan.className = 'flex-1';
                textSpan.textContent = String(message ?? '');
                toast.appendChild(dot);
                toast.appendChild(textSpan);
                container.appendChild(toast);
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 220);
                }, 4000);
            };

            okBtn?.addEventListener('click', () => closeDialog(true));
            cancelBtn?.addEventListener('click', () => closeDialog(false));
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeDialog(false);
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closeDialog(false);
                }
            });

            // Intercept any <form data-confirm="..."> submission cleanly with double-submit protection
            document.addEventListener('submit', async function (e) {
                const form = e.target;
                if (!form || !form.matches || !form.matches('form[data-confirm]')) return;
                e.preventDefault();

                if (form.dataset.submitting === 'true' || activeResolver) {
                    return;
                }

                const confirmed = await window.adminConfirm({
                    title: form.getAttribute('data-confirm-title') || 'Confirm Deletion',
                    message: form.getAttribute('data-confirm'),
                    item: form.getAttribute('data-confirm-item') || '',
                    confirmText: form.getAttribute('data-confirm-btn') || 'Delete',
                });
                if (confirmed) {
                    form.dataset.submitting = 'true';
                    const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50', 'pointer-events-none');
                    }
                    form.submit();
                }
            });
        })();
    </script>
</body>
</html>
