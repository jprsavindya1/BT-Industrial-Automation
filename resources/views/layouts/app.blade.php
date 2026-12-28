<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BT Industrial Automation | Sri Lanka')</title>
    
    <!-- Primary Meta Tags -->
    <meta name="title" content="@yield('meta_title', 'BT Industrial Automation | Sri Lanka')">
    <meta name="description" content="@yield('meta_description', 'Your trusted partner in industrial automation. Supplying PLCs, Sensors, Inverters, and Solar Solutions across Sri Lanka.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Industrial Automation Sri Lanka, PLC, VFD, HMI, Sensors, VFD Repair Horana, Solar Inverter Repair, Siemens, Omron, Delta, Coolmay')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', request()->url())">

    <!-- Open Graph / Facebook / WhatsApp -->
    @php
        $defaultOgImage = asset('images/og-preview.jpg');
        $resolvedOgImage = trim($__env->yieldContent('og_image', $defaultOgImage)) ?: $defaultOgImage;
    @endphp
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="BT Industrial Automation">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', 'BT Industrial Automation | Sri Lanka')">
    <meta property="og:description" content="@yield('meta_description', 'Your trusted partner in industrial automation. Supplying PLCs, Sensors, Inverters, and Solar Solutions across Sri Lanka.')">
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    @if(str_starts_with($resolvedOgImage, 'https://'))
    <meta property="og:image:secure_url" content="{{ $resolvedOgImage }}">
    @endif
    @if($resolvedOgImage === $defaultOgImage)
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="1024">
    <meta property="og:image:alt" content="BT Industrial Automation Sri Lanka">
    @endif

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('meta_title', 'BT Industrial Automation | Sri Lanka')">
    <meta property="twitter:description" content="@yield('meta_description', 'Your trusted partner in industrial automation. Supplying PLCs, Sensors, Inverters, and Solar Solutions across Sri Lanka.')">
    <meta property="twitter:image" content="{{ $resolvedOgImage }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('logo-monogram.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo-monogram.png') }}">

    @php
        $globalContact = $siteContact ?? \App\Models\SiteSetting::getCompanyContact();
        $localBusinessLd = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'BT Industrial Automation',
            'url' => url('/'),
            'logo' => asset('logo-monogram.png'),
            'image' => $defaultOgImage,
            'telephone' => $globalContact['phone'],
            'email' => $globalContact['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $globalContact['address'],
                'addressLocality' => 'Horana',
                'addressCountry' => 'LK',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($localBusinessLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('head')

    <!-- Google Fonts: Inter and Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        document.documentElement.removeAttribute('data-theme');
        localStorage.removeItem('bt_theme');
    </script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex flex-col antialiased">

    <!-- Header Navigation -->
    <header class="bg-brand-blue-dark/95 backdrop-blur-md border-b border-brand-blue-light/50 sticky top-0 z-50 transition-all duration-300">
        <div class="container mx-auto px-4 py-3.5 flex flex-col lg:flex-row items-center justify-between gap-3 lg:gap-5">
            
            <!-- Top Row: Logo & Mobile/Tablet Burger Toggle -->
            <div class="flex items-center justify-between w-full lg:w-auto shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                    <img src="{{ asset('logo-monogram.png') }}" alt="BT Logo" class="w-9 h-9 sm:w-10 sm:h-10 object-contain shrink-0">
                    <div class="flex flex-col min-w-0">
                        <span class="font-serif font-bold text-base sm:text-lg tracking-wide text-white leading-tight truncate block">BT INDUSTRIAL</span>
                        <p class="text-[9px] sm:text-[10px] font-sans tracking-[0.18em] sm:tracking-[0.2em] text-slate-400 font-semibold uppercase leading-none truncate">Automation Sri Lanka</p>
                    </div>
                </a>

                <!-- Mobile & Tablet Hamburger Toggle Button -->
                <button type="button" id="mobile-menu-toggle" class="lg:hidden p-2 rounded-xl bg-brand-blue-light/20 text-slate-300 hover:text-white border border-brand-blue-light/40 focus:outline-none transition-all duration-300 shrink-0" aria-label="Toggle Navigation Menu">
                    <svg id="hamburger-open-icon" class="w-6 h-6 block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg id="hamburger-close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Collapsible Menu Container -->
            <div id="mobile-menu-container" class="hidden lg:flex flex-col lg:flex-row items-stretch lg:items-center justify-between w-full gap-4 lg:gap-5 min-w-0">
                <!-- Search Bar inside menu -->
                <div class="w-full lg:max-w-xs xl:max-w-md relative mt-1 lg:mt-0 lg:mx-auto">
                    <form action="{{ route('products.index') }}" method="GET" class="relative">
                        <input id="header-search-input" type="text" name="search" placeholder="Search model, SKU, variant, brand..." 
                               value="{{ request('search') }}" autocomplete="off"
                               class="w-full bg-[#0A1224]/60 [html[data-theme='light']_&]:bg-white backdrop-blur-sm border border-brand-blue-light/60 rounded-full py-2 pl-5 pr-12 text-sm text-slate-100 [html[data-theme='light']_&]:text-slate-900 placeholder-slate-400 [html[data-theme='light']_&]:placeholder-slate-500 focus:outline-none focus:bg-[#0A1224]/90 [html[data-theme='light']_&]:focus:bg-white focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all duration-300">
                        <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-gold transition-colors duration-300">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                    
                    <!-- Autocomplete Dropdown Container -->
                    <div id="search-suggestions" class="hidden absolute top-full left-0 right-0 mt-2 bg-[#0A1224]/95 [html[data-theme='light']_&]:bg-white backdrop-blur-md border border-brand-blue-light/50 [html[data-theme='light']_&]:border-slate-200 rounded-2xl shadow-2xl z-50 overflow-hidden divide-y divide-brand-blue-light/20 [html[data-theme='light']_&]:divide-slate-100 max-h-96 overflow-y-auto">
                        <!-- Dynamic suggestions go here -->
                    </div>
                </div>

                <!-- Nav Menu Links (Single Line on Desktop, Stacked Touch Links on Mobile/Tablet) -->
                <nav class="flex flex-col lg:flex-row items-stretch lg:items-center w-full lg:w-auto gap-2 lg:gap-4 xl:gap-6 shrink-0 lg:whitespace-nowrap mt-1 lg:mt-0 border-t border-brand-blue-light/20 lg:border-none pt-3 lg:pt-0">
                    <a href="{{ route('home') }}" class="w-full md:w-auto py-1 md:py-0 text-sm font-medium tracking-wide gold-underline whitespace-nowrap {{ request()->routeIs('home') ? 'text-brand-gold font-semibold' : 'text-slate-200 hover:text-white' }}">Home</a>
                    <a href="{{ route('products.index') }}" class="w-full md:w-auto py-1 md:py-0 text-sm font-medium tracking-wide gold-underline whitespace-nowrap {{ request()->routeIs('products.index') ? 'text-brand-gold font-semibold' : 'text-slate-200 hover:text-white' }}">Products Catalog</a>
                    <a href="{{ route('vfd-repair') }}" class="w-full md:w-auto py-1 md:py-0 text-sm font-medium tracking-wide gold-underline whitespace-nowrap {{ request()->routeIs('vfd-repair') ? 'text-brand-gold font-semibold' : 'text-slate-200 hover:text-white' }}">VFD Repair</a>
                    <a href="{{ route('downloads') }}" class="w-full md:w-auto py-1 md:py-0 text-sm font-medium tracking-wide gold-underline whitespace-nowrap {{ request()->routeIs('downloads') ? 'text-brand-gold font-semibold' : 'text-slate-200 hover:text-white' }}">Software Downloads</a>
                    <a href="{{ route('contact') }}" class="w-full md:w-auto py-1 md:py-0 text-sm font-medium tracking-wide gold-underline whitespace-nowrap {{ request()->routeIs('contact') ? 'text-brand-gold font-semibold' : 'text-slate-200 hover:text-white' }}">Contact Us</a>
                </nav>
            </div>

        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Section -->
    <footer class="bg-brand-blue-dark border-t border-brand-blue-light/30 text-slate-400 pt-12 pb-6 mt-16 transition-colors duration-300">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">
            
            <!-- Column 1: Brand Info -->
            <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('logo-monogram.png') }}" alt="BT Logo" class="w-10 h-10 object-contain">
                    <span class="font-serif font-bold text-lg text-white footer-brand-title">BT Industrial Automation</span>
                </a>
                <p class="text-sm leading-relaxed text-slate-400 mt-1">
                    Your premier engineering partner in Sri Lanka for advanced PLCs, industrial sensors, solar power configurations, inverters, and custom robotic automation solutions.
                </p>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="flex flex-col gap-4 md:pl-8">
                <h3 class="text-white font-serif font-semibold text-lg">Quick Navigation</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors duration-300 flex items-center gap-2"><span>&rsaquo;</span> Home Page</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-brand-gold transition-colors duration-300 flex items-center gap-2"><span>&rsaquo;</span> Products Catalog</a></li>
                    <li><a href="{{ route('vfd-repair') }}" class="hover:text-brand-gold transition-colors duration-300 flex items-center gap-2"><span>&rsaquo;</span> VFD and Inverter Repair</a></li>
                    <li><a href="{{ route('downloads') }}" class="hover:text-brand-gold transition-colors duration-300 flex items-center gap-2"><span>&rsaquo;</span> Software and Tools Hub</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-gold transition-colors duration-300 flex items-center gap-2"><span>&rsaquo;</span> Contact Engineering Team</a></li>
                    <li><a href="{{ route('policies') }}" class="hover:text-brand-gold transition-colors duration-300 flex items-center gap-2"><span>&rsaquo;</span> Warranty and Policies</a></li>
                </ul>
            </div>

            <!-- Column 3: Contact Info -->
            <div class="flex flex-col gap-4">
                <h3 class="text-white font-serif font-semibold text-lg">Contact and Location</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-brand-gold shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>{{ $globalContact['address'] }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-brand-gold shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $globalContact['phone']) }}" class="hover:text-brand-gold transition-colors">{{ $globalContact['phone'] }}</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-brand-gold shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <a href="mailto:{{ $globalContact['email'] }}" class="hover:text-brand-gold transition-colors break-all">{{ $globalContact['email'] }}</a>
                    </li>
                    @if(!empty($globalContact['facebook_url']))
                    <li class="flex items-center gap-3 pt-1">
                        <a href="{{ $globalContact['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 group text-slate-300 hover:text-brand-gold transition-colors duration-300">
                            <svg class="w-5 h-5 text-brand-gold shrink-0 fill-current group-hover:scale-110 transition-transform duration-300" viewBox="0 0 24 24">
                                <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c4.56-.93 8-4.96 8-9.75z"/>
                            </svg>
                            <span class="font-medium group-hover:underline">{{ $globalContact['facebook_label'] }}</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

        </div>

        <div class="container mx-auto px-4 border-t border-brand-blue-light/20 footer-divider pt-6 mt-6 pb-16 md:pb-0 flex flex-col md:flex-row items-center justify-between text-xs text-center md:text-left gap-2">
            <p>&copy; {{ date('Y') }} BT Industrial Automation. All Rights Reserved.</p>
            <p class="text-slate-500">Engineered for Sri Lankan industry.</p>
        </div>
    </footer>

    <!-- Floating Quote List Pill (Visible when items added) -->
    <button type="button" id="floating-quote-pill"
            onclick="openQuoteDrawer()"
            class="hidden fixed bottom-6 left-4 sm:left-6 z-40 items-center gap-2.5 px-4 py-2.5 rounded-full bg-slate-900/95 hover:bg-slate-800 border border-brand-gold/50 text-white shadow-2xl backdrop-blur-md transition-all duration-300 cursor-pointer">
        <svg class="w-4 h-4 text-brand-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <span class="text-xs font-bold text-slate-100">Quote List</span>
        <span id="floating-quote-count" class="px-2 py-0.5 rounded-full bg-brand-gold text-slate-950 text-[11px] font-extrabold font-mono">0</span>
    </button>

    <!-- Multi-Item Quote / BOM Drawer Modal -->
    <div id="quote-drawer-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-2xl w-full shadow-2xl max-h-[90vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-[#1e293b] flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-serif font-bold text-white">Your Quote / BOM Request List</h3>
                    <p class="text-xs text-slate-400">Combine multiple components to send one fast quotation request</p>
                </div>
                <button type="button" onclick="closeQuoteDrawer()" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer" aria-label="Close Quote List">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div id="quote-drawer-items" class="p-5 sm:p-6 overflow-y-auto space-y-3 flex-1"></div>

            <!-- Inline Formal Quote Inquiry Form -->
            <form id="quote-formal-form" class="hidden px-5 sm:px-6 pb-4 pt-2 border-t border-[#1e293b] bg-slate-900/50 space-y-3">
                <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="name" placeholder="Full Name *" required class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-500">
                    <input type="email" name="email" placeholder="Email Address *" required class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-500">
                    <input type="tel" name="phone" placeholder="Phone / WhatsApp" class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>
                <textarea name="message" rows="2" placeholder="Project or delivery notes (min 10 chars)..." required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-500">Please send an official quotation for the selected BOM items.</textarea>
                <div id="quote-formal-feedback" class="hidden text-xs rounded-lg px-3 py-2"></div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="toggleFormalQuoteForm(false)" class="px-3 py-1.5 rounded-lg border border-slate-700 text-xs text-slate-300 cursor-pointer">Cancel</button>
                    <button type="submit" id="quote-formal-submit-btn" class="px-4 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs cursor-pointer">Send Formal Inquiry</button>
                </div>
            </form>

            <div class="px-5 sm:px-6 py-4 border-t border-[#1e293b] bg-slate-950/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-400">Estimated Total</div>
                    <div id="quote-drawer-subtotal" class="text-base font-mono font-bold text-brand-gold">LKR 0.00</div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="clearQuoteList()" class="px-3 py-2 rounded-lg border border-slate-700 text-xs text-slate-400 hover:text-rose-400 cursor-pointer">Clear</button>
                    <button type="button" onclick="toggleFormalQuoteForm()" class="px-3.5 py-2 rounded-xl border border-amber-500/40 text-amber-400 hover:bg-amber-500/10 text-xs font-semibold cursor-pointer">Email / Portal Quote</button>
                    <a id="quote-whatsapp-send-btn" href="#" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-gold hover:bg-amber-400 text-slate-950 text-xs font-bold shadow-lg">
                        Send via WhatsApp &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating WhatsApp Bubble -->
    <a href="https://wa.me/{{ $globalContact['whatsapp'] }}?text=Hi%20BT%20Industrial%20Automation,%20I%20have%20an%20inquiry%20about%20your%20services." 
       target="_blank" 
       rel="noopener noreferrer" 
       class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 bg-[#25D366] hover:bg-[#20BA56] text-white rounded-full shadow-2xl hover:shadow-[0_0_20px_rgba(37,211,102,0.6)] hover:scale-110 active:scale-95 transition-all duration-300 group"
       aria-label="Chat on WhatsApp">
        <!-- Pulse effect waves -->
        <span class="absolute inline-flex h-full w-full rounded-full bg-[#25D366] opacity-75 animate-ping -z-10"></span>
        
        <!-- SVG Icon -->
        <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.456L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.864.002-2.637-1.03-5.114-2.905-6.99C16.486 1.876 14.015.845 11.38.845c-5.441 0-9.868 4.423-9.872 9.869-.001 1.77.469 3.493 1.365 5.01L1.879 21.65l6.002-1.574-1.234-.731zm9.306-7.391c-.244-.122-1.45-.715-1.674-.798-.225-.082-.388-.122-.55.122-.162.245-.631.797-.773.959-.143.162-.285.183-.53.061-.243-.122-1.029-.379-1.96-1.211-.724-.646-1.213-1.444-1.355-1.689-.143-.244-.015-.376.107-.497.111-.11.244-.286.367-.428.122-.143.163-.245.244-.408.082-.162.041-.306-.02-.428-.061-.122-.55-1.326-.753-1.814-.197-.478-.397-.413-.55-.42-.143-.007-.306-.008-.469-.008-.162 0-.428.061-.653.306-.224.245-.856.837-.856 2.041 0 1.204.877 2.367 1.001 2.531.122.163 1.725 2.635 4.179 3.692.584.253 1.039.403 1.394.516.587.186 1.12.16 1.542.097.47-.071 1.45-.592 1.653-1.163.204-.572.204-1.061.142-1.163-.061-.102-.224-.163-.468-.285z"/>
        </svg>
        
        <!-- Hover Text Overlay -->
        <span class="absolute right-16 bg-slate-900 border border-brand-blue-light/50 text-white text-xs font-semibold px-3 py-1.5 rounded-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap shadow-xl">
            Chat with us
        </span>
    </a>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('header-search-input');
            const suggestionsDiv = document.getElementById('search-suggestions');
            let debounceTimer;

            if (!searchInput || !suggestionsDiv) return;

            // Handle typing event
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                const query = searchInput.value.trim();

                if (query.length < 2) {
                    suggestionsDiv.innerHTML = '';
                    suggestionsDiv.classList.add('hidden');
                    return;
                }

                // Debounce network requests by 250ms
                debounceTimer = setTimeout(() => {
                    fetch(`/api/search-suggestions?query=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length === 0) {
                                suggestionsDiv.innerHTML = `
                                    <div class="p-4 text-xs text-slate-500 text-center">
                                        No products found for "${query}"
                                    </div>
                                `;
                                suggestionsDiv.classList.remove('hidden');
                                return;
                            }

                            let html = '';
                            data.forEach(item => {
                                const imageHtml = item.image 
                                    ? `<img src="${item.image}" alt="${item.name}" class="w-10 h-10 object-contain rounded bg-slate-900 border border-brand-blue-light/40 shrink-0">`
                                    : `<div class="w-10 h-10 rounded bg-slate-950 border border-brand-blue-light/40 flex items-center justify-center text-brand-gold shrink-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg></div>`;

                                html += `
                                    <a href="${item.url}" class="flex items-center gap-3 p-3 text-left hover:bg-brand-blue-light/20 transition-all duration-300 group">
                                        ${imageHtml}
                                        <div class="flex-grow min-w-0">
                                            <h4 class="text-sm font-semibold text-white truncate group-hover:text-brand-gold transition-colors">${item.name}</h4>
                                            <span class="text-[10px] text-slate-500 uppercase tracking-wider">${item.category}</span>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="text-xs font-bold text-brand-gold">LKR ${item.price}</span>
                                        </div>
                                    </a>
                                `;
                            });

                            // Add a "view all" link at the bottom
                            html += `
                                <a href="/products?search=${encodeURIComponent(query)}" class="block p-3 text-center text-xs font-bold text-slate-400 hover:text-brand-gold bg-brand-blue-dark/50 hover:bg-brand-blue-light/10 transition-all duration-300 border-t border-brand-blue-light/20">
                                    View All Search Results &rarr;
                                </a>
                            `;

                            suggestionsDiv.innerHTML = html;
                            suggestionsDiv.classList.remove('hidden');
                        })
                        .catch(err => console.error('Error fetching suggestions:', err));
                }, 250);
            });

            // Close suggestions when clicking outside
            document.addEventListener('click', function (e) {
                if (!searchInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
                    suggestionsDiv.classList.add('hidden');
                }
            });

            // Show suggestions when clicking back inside if query exists
            searchInput.addEventListener('click', function () {
                if (searchInput.value.trim().length >= 2 && suggestionsDiv.innerHTML !== '') {
                    suggestionsDiv.classList.remove('hidden');
                }
            });
        });
    </script>

    <!-- Mobile Menu Script -->
    <script>
        // Mobile Responsive Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const toggleButton = document.getElementById('mobile-menu-toggle');
            const menuContainer = document.getElementById('mobile-menu-container');
            const openIcon = document.getElementById('hamburger-open-icon');
            const closeIcon = document.getElementById('hamburger-close-icon');

            if (toggleButton && menuContainer) {
                toggleButton.addEventListener('click', function() {
                    const isHidden = menuContainer.classList.contains('hidden');
                    if (isHidden) {
                        menuContainer.classList.remove('hidden');
                        menuContainer.classList.add('flex');
                        openIcon.classList.add('hidden');
                        openIcon.classList.remove('block');
                        closeIcon.classList.remove('hidden');
                        closeIcon.classList.add('block');
                    } else {
                        menuContainer.classList.add('hidden');
                        menuContainer.classList.remove('flex');
                        openIcon.classList.remove('hidden');
                        openIcon.classList.add('block');
                        closeIcon.classList.add('hidden');
                        closeIcon.classList.remove('block');
                    }
                });
            }
        });
    </script>

    <!-- Multi-Item Quote List Script -->
    <script>
        (function () {
            const STORAGE_KEY = 'bt_quote_list';
            const WHATSAPP_NUMBER = @json($globalContact['whatsapp']);
            const CONTACT_STORE_URL = @json(route('contact.store'));
            const CSRF_TOKEN = @json(csrf_token());

            function readList() {
                try {
                    const parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
                    return Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    return [];
                }
            }

            function saveList(items) {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
                } catch (e) {}
                syncQuoteUI();
            }

            function formatLkr(num) {
                return 'LKR ' + Number(num || 0).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function buildWhatsappHref(items) {
                if (!items.length) return '#';
                let total = 0;
                let lines = items.map((item, idx) => {
                    const lineTotal = (Number(item.price) || 0) * (Number(item.qty) || 1);
                    total += lineTotal;
                    const variant = item.variant_label ? ` [${item.variant_label}]` : '';
                    const sku = item.sku ? ` (SKU: ${item.sku})` : '';
                    return `${idx + 1}. ${item.qty}x ${item.name}${variant}${sku} — ${formatLkr(lineTotal)}`;
                });
                const msg = "Hi BT Industrial Automation,\n\nPlease quote us for these components:\n" + lines.join("\n") + "\n\n*Estimated Total:* " + formatLkr(total);
                return "https://wa.me/" + WHATSAPP_NUMBER + "?text=" + encodeURIComponent(msg);
            }

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = String(text ?? '');
                return div.innerHTML;
            }

            window.syncQuoteUI = function () {
                const items = readList();
                const pill = document.getElementById('floating-quote-pill');
                const countEl = document.getElementById('floating-quote-count');
                const listEl = document.getElementById('quote-drawer-items');
                const subtotalEl = document.getElementById('quote-drawer-subtotal');
                const waBtn = document.getElementById('quote-whatsapp-send-btn');

                const totalQty = items.reduce((acc, it) => acc + Math.max(1, parseInt(it.qty || 1, 10)), 0);
                if (countEl) countEl.textContent = String(totalQty);
                if (pill) {
                    if (items.length > 0) {
                        pill.classList.remove('hidden');
                        pill.classList.add('inline-flex');
                    } else {
                        pill.classList.add('hidden');
                        pill.classList.remove('inline-flex');
                    }
                }

                let subtotal = 0;
                if (listEl) {
                    if (!items.length) {
                        listEl.innerHTML = '<div class="text-center py-8 text-sm text-slate-400">Your quote list is empty. Add components from any product page.</div>';
                    } else {
                        listEl.innerHTML = items.map((it, idx) => {
                            const qty = Math.max(1, parseInt(it.qty || 1, 10));
                            const unit = Number(it.price || 0);
                            subtotal += unit * qty;
                            return `<div class="flex items-center justify-between gap-3 bg-slate-900/70 border border-[#1e293b] rounded-xl p-3">
                                <div class="min-w-0 flex-1">
                                    <a href="${escapeHtml(it.url || '#')}" class="text-sm font-semibold text-white hover:text-amber-400 truncate block">${escapeHtml(it.name)}</a>
                                    <div class="text-[11px] text-slate-400 mt-0.5 truncate">
                                        ${it.variant_label ? escapeHtml(it.variant_label) + ' &bull; ' : ''}${it.sku ? 'SKU: ' + escapeHtml(it.sku) + ' &bull; ' : ''}${formatLkr(unit)}
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button" onclick="updateQuoteQty(${idx}, -1)" class="w-7 h-7 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 hover:border-amber-500 text-xs font-bold cursor-pointer">-</button>
                                    <span class="text-xs font-mono font-bold text-white w-6 text-center">${qty}</span>
                                    <button type="button" onclick="updateQuoteQty(${idx}, 1)" class="w-7 h-7 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 hover:border-amber-500 text-xs font-bold cursor-pointer">+</button>
                                    <button type="button" onclick="removeQuoteItem(${idx})" class="ml-1 text-slate-500 hover:text-rose-400 text-sm font-bold px-1.5 cursor-pointer" title="Remove">&times;</button>
                                </div>
                            </div>`;
                        }).join('');
                    }
                }

                if (subtotalEl) subtotalEl.textContent = formatLkr(subtotal);
                if (waBtn) {
                    waBtn.href = buildWhatsappHref(items);
                    waBtn.classList.toggle('pointer-events-none', !items.length);
                    waBtn.classList.toggle('opacity-50', !items.length);
                }
            };

            window.btAddToQuoteList = function (item) {
                if (!item || !item.name) return;
                const items = readList();
                const key = String(item.product_id || item.name) + '::' + String(item.variant_label || '') + '::' + String(item.sku || '');
                const existing = items.find(x => x.key === key);
                if (existing) {
                    existing.qty = Math.min(999, (parseInt(existing.qty || 1, 10) || 1) + Math.max(1, parseInt(item.qty || 1, 10)));
                } else {
                    items.push({
                        key: key,
                        product_id: item.product_id,
                        name: item.name,
                        sku: item.sku || '',
                        variant_label: item.variant_label || '',
                        price: Number(item.price || 0),
                        url: item.url || window.location.href,
                        qty: Math.max(1, parseInt(item.qty || 1, 10))
                    });
                }
                saveList(items);
            };

            window.updateQuoteQty = function (idx, delta) {
                const items = readList();
                if (!items[idx]) return;
                items[idx].qty = Math.max(1, Math.min(999, (parseInt(items[idx].qty || 1, 10) || 1) + delta));
                saveList(items);
            };

            window.removeQuoteItem = function (idx) {
                const items = readList();
                items.splice(idx, 1);
                saveList(items);
            };

            window.clearQuoteList = function () {
                saveList([]);
                closeQuoteDrawer();
            };

            window.openQuoteDrawer = function () {
                syncQuoteUI();
                const modal = document.getElementById('quote-drawer-modal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }
            };

            window.closeQuoteDrawer = function () {
                const modal = document.getElementById('quote-drawer-modal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            };

            window.toggleFormalQuoteForm = function (forceShow) {
                const form = document.getElementById('quote-formal-form');
                if (!form) return;
                if (typeof forceShow === 'boolean') {
                    form.classList.toggle('hidden', !forceShow);
                } else {
                    form.classList.toggle('hidden');
                }
            };

            document.addEventListener('DOMContentLoaded', function () {
                syncQuoteUI();
                const formalForm = document.getElementById('quote-formal-form');
                if (formalForm) {
                    formalForm.addEventListener('submit', async function (e) {
                        e.preventDefault();
                        const items = readList();
                        if (!items.length) return;
                        const btn = document.getElementById('quote-formal-submit-btn');
                        const fb = document.getElementById('quote-formal-feedback');
                        if (btn) btn.disabled = true;
                        try {
                            const formData = new FormData(formalForm);
                            formData.append('quote_items', JSON.stringify(items));
                            const res = await fetch(CONTACT_STORE_URL, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': CSRF_TOKEN,
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: formData
                            });
                            const data = await res.json();
                            if (fb) {
                                fb.classList.remove('hidden', 'bg-rose-950/40', 'text-rose-300', 'bg-emerald-950/40', 'text-emerald-300');
                                if (res.ok) {
                                    fb.classList.add('bg-emerald-950/40', 'text-emerald-300');
                                    fb.textContent = data.message || 'Quotation request submitted!';
                                    saveList([]);
                                    formalForm.reset();
                                } else {
                                    fb.classList.add('bg-rose-950/40', 'text-rose-300');
                                    fb.textContent = data.message || 'Please check required fields.';
                                }
                            }
                        } catch (err) {
                            if (fb) {
                                fb.classList.remove('hidden');
                                fb.classList.add('bg-rose-950/40', 'text-rose-300');
                                fb.textContent = 'Network error sending quote inquiry.';
                            }
                        } finally {
                            if (btn) btn.disabled = false;
                        }
                    });
                }
            });
        })();
    </script>

</body>
</html>
