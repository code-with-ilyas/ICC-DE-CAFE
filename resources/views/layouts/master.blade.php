<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $siteBrandName = \App\Models\CafeSetting::brandName();
        $siteSubtitle = \App\Models\CafeSetting::get('site_subtitle', 'Fresh Kitchen & Grill');
        $siteDesc = \App\Models\CafeSetting::get('site_description', 'ICC De Cafe — Freshly crafted burgers, loaded pizzas, starters, soups, shakes & fast online ordering.');
        $siteLogoUrl = \App\Models\CafeSetting::logoUrl();
        $siteFaviconUrl = \App\Models\CafeSetting::faviconUrl();
        $siteCopyright = \App\Models\CafeSetting::get('copyright_text', 'All rights reserved.');
        $footerSettings = $footerSettings ?? \App\Models\FooterSetting::getInstance();
    @endphp
    <meta name="description" content="{{ $siteDesc }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $siteBrandName . ' | ' . $siteSubtitle)</title>

    <link rel="icon" type="image/png" href="{{ $siteFaviconUrl }}">

    <!-- Tailwind CSS v3 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--t-bg); }
        ::-webkit-scrollbar-thumb { background: var(--t-surface-2); border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--t-accent); }
    </style>
    @include('partials.theme_styles')
    @stack('styles')
</head>

<body class="min-h-screen flex flex-col t-bg t-text antialiased">

    <!-- Clean Single-Row Sticky Navbar -->
    <header id="siteHeader" class="sticky top-0 z-50 border-b t-border t-nav backdrop-blur-xl transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between gap-4">

                <!-- Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <div class="w-11 h-11 rounded-2xl p-0.5 shadow-lg transition-transform duration-300 group-hover:scale-105"
                         style="background: linear-gradient(135deg, var(--t-accent-2), var(--t-accent));">
                        <img src="{{ $siteLogoUrl }}" alt="{{ $siteBrandName }}"
                             class="w-full h-full rounded-[14px] object-cover t-bg">
                    </div>
                    <div>
                        <div class="text-xl font-extrabold tracking-tight t-text leading-none">
                            {{ $siteBrandName }}
                        </div>
                        <div class="text-[11px] font-medium tracking-widest uppercase t-text-muted mt-1">
                            {{ $siteSubtitle }}
                        </div>
                    </div>
                </a>

                <!-- Desktop Links -->
                <nav class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('home') }}#home" class="px-4 py-2 rounded-full text-sm font-medium t-text-soft hover:opacity-80 transition">Home</a>
                    <a href="{{ route('home') }}#menu" class="px-4 py-2 rounded-full text-sm font-medium t-text-soft hover:opacity-80 transition">Menu</a>
                    <a href="{{ route('home') }}#gallery" class="px-4 py-2 rounded-full text-sm font-medium t-text-soft hover:opacity-80 transition">Gallery</a>
                    <a href="{{ route('home') }}#reviews" class="px-4 py-2 rounded-full text-sm font-medium t-text-soft hover:opacity-80 transition">Reviews</a>
                    <a href="{{ route('home') }}#contact" class="px-4 py-2 rounded-full text-sm font-medium t-text-soft hover:opacity-80 transition">Contact</a>
                </nav>

                <!-- Desktop Actions -->
                <div class="hidden md:flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('cafe.track.order') }}"
                       class="t-btn-secondary inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold transition">
                        <i class="fas fa-location-dot t-accent"></i> Track Order
                    </a>
                    <a href="{{ route('cafe.menu') }}"
                       class="t-btn-primary inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-extrabold transition">
                        <i class="fas fa-bag-shopping"></i> Order Online
                    </a>
                    @guest
                        <a href="{{ route('login') }}"
                           class="t-btn-secondary inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold transition">
                            <i class="fas fa-right-to-bracket t-accent"></i> Login
                        </a>
                    @else
                        @if(in_array(auth()->user()->role, ['admin', 'client'], true))
                            <a href="{{ route('dashboard') }}"
                               class="t-btn-secondary inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold transition">
                                <i class="fas fa-gauge-high t-accent"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('cafe.menu') }}"
                               class="t-btn-secondary inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold transition">
                                <i class="fas fa-user t-accent"></i> {{ auth()->user()->name }}
                            </a>
                        @endif
                    @endguest
                </div>

                <!-- Mobile Menu Toggle -->
                <button type="button" id="mobileMenuBtn"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl t-surface-2 border t-border t-text transition"
                        aria-label="Toggle Menu">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Slide Drawer -->
        <div id="mobileMenuDrawer" class="hidden md:hidden border-t t-border t-surface px-4 py-4 space-y-2">
            <a href="{{ route('home') }}#home" class="block px-3 py-2 rounded-xl text-sm font-medium t-text-soft">Home</a>
            <a href="{{ route('home') }}#menu" class="block px-3 py-2 rounded-xl text-sm font-medium t-text-soft">Menu</a>
            <a href="{{ route('home') }}#gallery" class="block px-3 py-2 rounded-xl text-sm font-medium t-text-soft">Gallery</a>
            <a href="{{ route('home') }}#reviews" class="block px-3 py-2 rounded-xl text-sm font-medium t-text-soft">Reviews</a>
            <a href="{{ route('home') }}#contact" class="block px-3 py-2 rounded-xl text-sm font-medium t-text-soft">Contact</a>
            <div class="pt-3 border-t t-border grid grid-cols-2 gap-2">
                <a href="{{ route('cafe.menu') }}" class="t-btn-primary text-center py-2.5 rounded-xl text-xs font-bold">
                    <i class="fas fa-bag-shopping mr-1"></i> Order Online
                </a>
                <a href="{{ route('cafe.track.order') }}" class="t-btn-secondary text-center py-2.5 rounded-xl text-xs font-semibold">
                    <i class="fas fa-location-dot mr-1 t-accent"></i> Track Order
                </a>
            </div>
            @guest
                <a href="{{ route('login') }}" class="t-btn-secondary block text-center py-2.5 rounded-xl text-xs font-semibold">
                    <i class="fas fa-right-to-bracket mr-1 t-accent"></i> Staff Login
                </a>
            @else
                <a href="{{ in_array(auth()->user()->role, ['admin', 'client'], true) ? route('dashboard') : route('cafe.menu') }}"
                   class="t-btn-secondary block text-center py-2.5 rounded-xl text-xs font-semibold">
                    Dashboard
                </a>
            @endguest
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Modern Footer -->
    <footer class="t-bg-alt border-t t-border pt-14 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10 border-b t-border">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ $siteLogoUrl }}" alt="{{ $siteBrandName }}"
                             class="w-11 h-11 rounded-xl object-cover border t-border">
                        <div>
                            <div class="text-lg font-extrabold t-text">{{ $siteBrandName }}</div>
                            <div class="text-[11px] uppercase tracking-widest t-text-muted">{{ $siteSubtitle }}</div>
                        </div>
                    </div>
                    <p class="text-sm t-text-soft leading-relaxed mb-4">
                        {{ $footerSettings->footer_tagline ?? 'Fresh taste, cheesy bites, and unforgettable moments. Handcrafted pizzas, zingers, soups &amp; shakes made to order.' }}
                    </p>
                    <div class="flex gap-2.5">
                        <a href="{{ $footerSettings->footer_facebook_url ?? '#' }}" class="t-btn-secondary w-9 h-9 rounded-full flex items-center justify-center transition" aria-label="Facebook"><i class="fab fa-facebook-f text-sm"></i></a>
                        <a href="{{ $footerSettings->footer_instagram_url ?? '#' }}" class="t-btn-secondary w-9 h-9 rounded-full flex items-center justify-center transition" aria-label="Instagram"><i class="fab fa-instagram text-sm"></i></a>
                        <a href="{{ $footerSettings->footer_twitter_url ?? '#' }}" class="t-btn-secondary w-9 h-9 rounded-full flex items-center justify-center transition" aria-label="Twitter"><i class="fab fa-twitter text-sm"></i></a>
                        <a href="{{ $footerSettings->footer_whatsapp_url ?? '#' }}" class="t-btn-secondary w-9 h-9 rounded-full flex items-center justify-center transition" aria-label="WhatsApp"><i class="fab fa-whatsapp text-sm"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest t-accent mb-4">Quick Links</h4>
                    <ul class="space-y-2.5 text-sm t-text-soft">
                        <li><a href="{{ route('home') }}#home" class="hover:opacity-80 transition">Home</a></li>
                        <li><a href="{{ route('home') }}#menu" class="hover:opacity-80 transition">Featured Menu</a></li>
                        <li><a href="{{ route('cafe.menu') }}" class="hover:opacity-80 transition">Order Online</a></li>
                        <li><a href="{{ route('cafe.track.order') }}" class="hover:opacity-80 transition">Track Your Order</a></li>
                        <li><a href="{{ route('login') }}" class="hover:opacity-80 transition">Staff Login</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest t-accent mb-4">Contact Us</h4>
                    <ul class="space-y-3 text-sm t-text-soft">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-phone-alt t-accent mt-1"></i>
                            <span>{{ $footerSettings->contact_phone_1 ?? '+92 325 0206666' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-headset t-accent mt-1"></i>
                            <span>{{ $footerSettings->contact_phone_2 ?? '(0943) 480-406' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-envelope t-accent mt-1"></i>
                            <span>{{ $footerSettings->contact_email_1 ?? 'hello@cheezyhut.com' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-location-dot t-accent mt-1"></i>
                            <span>{{ $footerSettings->contact_address ?? 'Piryalo, Sindh, Pakistan' }}</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest t-accent mb-4">Opening Hours</h4>
                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between t-text-soft pb-2 border-b t-border">
                            <span>Mon – Fri</span>
                            <span class="font-semibold t-text">{{ $footerSettings->business_hours_weekdays ?? '1:00 PM – 1:00 AM' }}</span>
                        </div>
                        <div class="flex justify-between t-text-soft pb-2 border-b t-border">
                            <span>Saturday</span>
                            <span class="font-semibold t-text">{{ $footerSettings->business_hours_saturday ?? '1:00 PM – 2:00 AM' }}</span>
                        </div>
                        <div class="flex justify-between t-text-soft pb-2 border-b t-border">
                            <span>Sunday</span>
                            <span class="font-semibold t-text">{{ $footerSettings->business_hours_sunday ?? '1:00 PM – 2:00 AM' }}</span>
                        </div>
                        <div class="flex justify-between text-emerald-500 text-xs font-semibold pt-1">
                            <span>Avg. Delivery</span>
                            <span>{{ $footerSettings->delivery_time ?? '30 – 45 mins' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs t-text-muted">
                <div>
                    &copy; {{ date('Y') }} <strong class="t-text">{{ $siteBrandName }}</strong>. {{ $siteCopyright }}
                </div>
                <div>
                    Crafted with <i class="fas fa-heart text-red-500 mx-0.5"></i> by
                    <a href="{{ $footerSettings->developer_url ?? '#' }}" class="t-accent hover:underline font-semibold" target="_blank">{{ $footerSettings->developer_name ?? 'Muhammad Ilyas' }}</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobileMenuBtn');
            const drawer = document.getElementById('mobileMenuDrawer');
            if (btn && drawer) {
                btn.addEventListener('click', () => drawer.classList.toggle('hidden'));
                drawer.querySelectorAll('a').forEach(a => a.addEventListener('click', () => drawer.classList.add('hidden')));
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
