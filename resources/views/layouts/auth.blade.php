<!DOCTYPE html>
<html lang="en" data-admin-mode="dark">

<head>
    <meta charset="utf-8">
    <title>@yield('title', \App\Models\CafeSetting::brandName() . ' — ' . \App\Models\CafeSetting::get('site_subtitle', 'POS & Management'))</title>

    <link rel="icon" type="image/png" href="{{ \App\Models\CafeSetting::faviconUrl() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.theme_styles')

    <script>
        (function () {
            try {
                var savedMode = localStorage.getItem('icc_admin_mode') || 'dark';
                document.documentElement.setAttribute('data-admin-mode', savedMode);
                if (localStorage.getItem('icc_sidebar_collapsed') === '1' && window.innerWidth >= 1024) {
                    document.documentElement.classList.add('sidebar-is-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        :root {
            --admin-canvas: var(--t-bg, #0B1613);
            --admin-canvas-alt: var(--t-bg-alt, #0F1E1A);
            --admin-card: var(--t-surface, #12231E);
            --admin-card-2: var(--t-surface-2, #182E27);
            --admin-border: rgba(234, 179, 8, 0.18);
            --admin-topbar-bg: rgba(11, 22, 19, 0.88);
            --admin-footer-bg: rgba(8, 17, 14, 0.72);
            --admin-text: #F8FAFC;
            --admin-text-muted: #97ADA5;
        }

        html[data-admin-mode="light"] {
            --admin-canvas: #F4F1EA;
            --admin-canvas-alt: #EBE6DA;
            --admin-card: #FFFFFF;
            --admin-card-2: #F8F5EE;
            --admin-border: rgba(180, 130, 12, 0.22);
            --admin-topbar-bg: rgba(255, 255, 255, 0.92);
            --admin-footer-bg: rgba(244, 241, 234, 0.9);
            --admin-text: #111827;
            --admin-text-muted: #5B6470;
        }

        body.admin-shell-body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--admin-canvas) !important;
            color: var(--admin-text) !important;
            overflow-x: hidden;
        }

        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Emerald Forest & Champagne Gold Sidebar */
        .icc-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #07100D 0%, #0B1613 55%, #07100D 100%);
            border-right: 1px solid rgba(234, 179, 8, 0.20);
            box-shadow: 8px 0 32px rgba(0, 0, 0, 0.35);
            transition: width 0.25s ease, transform 0.25s ease;
            scrollbar-width: thin;
            scrollbar-color: rgba(234, 179, 8, 0.35) transparent;
        }
        .icc-sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .icc-sidebar::-webkit-scrollbar-thumb {
            background: rgba(234, 179, 8, 0.32);
            border-radius: 999px;
        }

        /* Desktop collapsed state */
        @media (min-width: 1024px) {
            html.sidebar-is-collapsed .icc-sidebar {
                width: 84px;
            }
            html.sidebar-is-collapsed .icc-sidebar .sidebar-label,
            html.sidebar-is-collapsed .icc-sidebar .sidebar-section-title,
            html.sidebar-is-collapsed .icc-sidebar .sidebar-user-meta,
            html.sidebar-is-collapsed .icc-sidebar .sidebar-brand-text,
            html.sidebar-is-collapsed .icc-sidebar .sidebar-search-wrap,
            html.sidebar-is-collapsed .icc-sidebar .sidebar-badge {
                display: none !important;
            }
            html.sidebar-is-collapsed .icc-sidebar .icc-nav-link {
                justify-content: center;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            html.sidebar-is-collapsed .icc-sidebar .sidebar-brand-link {
                justify-content: center;
            }
            html.sidebar-is-collapsed .icc-sidebar .sidebar-user-card {
                justify-content: center;
                padding: 0.5rem;
            }
        }

        .icc-nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 0.875rem;
            border-radius: 0.875rem;
            font-size: 0.855rem;
            font-weight: 500;
            color: #C7D7D1;
            transition: all 0.18s ease;
            text-decoration: none;
            border: 1px solid transparent;
        }
        .icc-nav-link:hover {
            background: rgba(234, 179, 8, 0.10);
            color: #FDE047;
            border-color: rgba(234, 179, 8, 0.18);
            transform: translateX(2px);
        }
        .icc-nav-link .nav-icon {
            width: 1.35rem;
            text-align: center;
            font-size: 0.98rem;
            color: #8CA59C;
            transition: color 0.18s ease;
            flex-shrink: 0;
        }
        .icc-nav-link:hover .nav-icon {
            color: #FDE047;
        }

        .icc-nav-link.nav-link-active {
            background: linear-gradient(90deg, rgba(234, 179, 8, 0.20) 0%, rgba(234, 179, 8, 0.05) 100%) !important;
            color: #FDE047 !important;
            font-weight: 700;
            border: 1px solid rgba(234, 179, 8, 0.34) !important;
            box-shadow: inset 3px 0 0 #EAB308, 0 6px 18px -10px rgba(234, 179, 8, 0.55);
        }
        .icc-nav-link.nav-link-active .nav-icon {
            color: #FDE047 !important;
        }

        .icc-nav-link.nav-link-danger {
            color: #FCA5A5;
        }
        .icc-nav-link.nav-link-danger .nav-icon {
            color: #F87171;
        }
        .icc-nav-link.nav-link-danger:hover {
            background: rgba(239, 68, 68, 0.12);
            color: #FECACA;
            border-color: rgba(239, 68, 68, 0.28);
        }
        .icc-nav-link.nav-link-active-red {
            background: linear-gradient(90deg, rgba(239, 68, 68, 0.22) 0%, rgba(239, 68, 68, 0.06) 100%) !important;
            color: #FCA5A5 !important;
            font-weight: 700;
            border: 1px solid rgba(239, 68, 68, 0.38) !important;
            box-shadow: inset 3px 0 0 #EF4444;
        }

        .icc-section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(234, 179, 8, 0.22), transparent);
            margin: 0.65rem 0.25rem;
        }

        .icc-topbar {
            background: var(--admin-topbar-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--admin-border);
        }

        .icc-main-canvas {
            background-color: var(--admin-canvas);
            min-height: 100vh;
            transition: background-color 0.2s ease;
        }

        /* Theme 5 Harmonization for Legacy Page Wrappers in Dark Mode */
        html[data-admin-mode="dark"] .icc-main-content > .bg-white,
        html[data-admin-mode="dark"] .icc-main-content > .bg-white-900,
        html[data-admin-mode="dark"] .icc-main-content > div.min-h-screen.bg-white,
        html[data-admin-mode="dark"] .icc-main-content > div.min-h-screen.bg-white-900 {
            background-color: transparent !important;
        }

        html[data-admin-mode="dark"] .icc-main-content .bg-slate-800 {
            background-color: #12231E !important;
        }
        html[data-admin-mode="dark"] .icc-main-content .bg-slate-900 {
            background-color: #0D1B17 !important;
        }
        html[data-admin-mode="dark"] .icc-main-content .border-slate-700 {
            border-color: rgba(234, 179, 8, 0.18) !important;
        }
        html[data-admin-mode="dark"] .icc-main-content .divide-slate-700 > :not([hidden]) ~ :not([hidden]) {
            border-color: rgba(234, 179, 8, 0.12) !important;
        }
        html[data-admin-mode="dark"] .icc-main-content h2.text-slate-800 {
            color: #F8FAFC !important;
        }
        html[data-admin-mode="dark"] .icc-main-content p.text-slate-500 {
            color: #97ADA5 !important;
        }

        html[data-admin-mode="light"] .icc-main-content > .bg-white,
        html[data-admin-mode="light"] .icc-main-content > .bg-white-900 {
            background-color: transparent !important;
        }

        /* Pagination harmonized with Theme 5 Gold */
        .pagination {
            --bs-pagination-color: #cbd5e1;
            --bs-pagination-bg: #0D1B17;
            --bs-pagination-border-color: rgba(234, 179, 8, 0.22);
            --bs-pagination-hover-color: #0B1613;
            --bs-pagination-hover-bg: #EAB308;
            --bs-pagination-hover-border-color: #EAB308;
            --bs-pagination-focus-color: #0B1613;
            --bs-pagination-focus-bg: #EAB308;
            --bs-pagination-focus-box-shadow: 0 0 0 0.25rem rgba(234, 179, 8, 0.25);
            --bs-pagination-active-color: #0B1613;
            --bs-pagination-active-bg: #EAB308;
            --bs-pagination-active-border-color: #EAB308;
            --bs-pagination-disabled-color: #64748b;
            --bs-pagination-disabled-bg: #12231E;
            --bs-pagination-disabled-border-color: rgba(234, 179, 8, 0.12);
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .page-link { border-radius: 0.6rem !important; margin: 0 2px; }
        .pagination-info { text-align: center; margin-top: 1rem; color: var(--admin-text-muted) !important; }
        .pagination-info i { color: #EAB308 !important; }

        @media print {
            .icc-sidebar, #sidebarBackdrop, .icc-topbar, .icc-footer,
            aside, nav:not(.print-visible), .main-sidebar, [class*="sidebar"] {
                display: none !important;
            }
            body.admin-shell-body, .icc-main-canvas, .icc-main-content {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                background: #fff !important;
                color: #000 !important;
            }
        }
    </style>
</head>

<body class="admin-shell-body">
    @php
        $u = auth()->user();
        $userInitials = 'IC';
        if ($u && $u->name) {
            $parts = preg_split('/\s+/', trim($u->name));
            $userInitials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1)));
        }
        $pendingOnlineCount = 0;
        if ($u && $u->hasPermission('online_orders.view')) {
            try {
                $pendingOnlineCount = \App\Models\OnlineOrder::where('order_status', 'pending')->count();
            } catch (\Throwable $e) {
                $pendingOnlineCount = 0;
            }
        }
        $deletedCount = 0;
        if ($u && $u->hasPermission('orders.restore')) {
            try {
                $deletedCount = \App\Models\Order::onlyTrashed()->count();
            } catch (\Throwable $e) {
                $deletedCount = 0;
            }
        }
        $cafeBrandName = \App\Models\CafeSetting::brandName();
        $cafeLogoUrl = \App\Models\CafeSetting::logoUrl();
        $cafeSubtitle = \App\Models\CafeSetting::get('site_subtitle', 'POS & Kitchen Suite');
        $footerMeta = \App\Models\FooterSetting::getInstance();
        $userAvatarUrl = $u?->avatar_url;
    @endphp

    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop"
         onclick="closeMobileSidebar()"
         class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm hidden lg:hidden"></div>

    <div class="flex min-h-screen">

        <!-- Theme 5 Permission-Based Sidebar -->
        <aside id="adminSidebar"
               class="icc-sidebar fixed lg:sticky top-0 left-0 z-50 h-screen overflow-hidden shrink-0 flex flex-col -translate-x-full lg:translate-x-0">

            <!-- Sidebar Top Fixed Header & Search -->
            <div class="p-4 pb-2 shrink-0">
                <!-- Brand Header -->
                <div class="flex items-center justify-between gap-2 mb-3">
                    <a href="{{ route('dashboard') }}" class="sidebar-brand-link flex items-center gap-3 text-decoration-none group min-w-0">
                        <div class="w-11 h-11 rounded-2xl p-0.5 shrink-0 shadow-lg transition-transform duration-300 group-hover:scale-105"
                             style="background: linear-gradient(135deg, #FDE047, #EAB308);">
                            <img src="{{ $cafeLogoUrl }}"
                                 alt="{{ $cafeBrandName }}"
                                 class="w-full h-full rounded-[14px] object-cover bg-[#07100D]">
                        </div>
                        <div class="sidebar-brand-text min-w-0">
                            <div class="font-display text-lg font-extrabold text-white tracking-tight truncate leading-tight">
                                {{ $cafeBrandName }}
                            </div>
                            <div class="flex items-center gap-1.5 text-[10px] uppercase tracking-widest text-amber-300/80 font-semibold truncate">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                                {{ $cafeSubtitle }}
                            </div>
                        </div>
                    </a>

                    <button type="button" onclick="closeMobileSidebar()"
                            class="lg:hidden w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10">
                        <i class="fas fa-xmark"></i>
                    </button>
                </div>

                <!-- Quick Menu Filter -->
                <div class="sidebar-search-wrap mb-2 relative">
                    <i class="fas fa-search text-[11px] text-amber-400/60 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text"
                           id="sidebarMenuFilter"
                           placeholder="Quick filter menu..."
                           autocomplete="off"
                           class="w-full pl-8 pr-3 py-1.5 rounded-xl text-xs text-white placeholder-[#7B958C] focus:outline-none focus:ring-1 focus:ring-amber-400/50 transition"
                           style="background: #08110E; border: 1px solid rgba(234, 179, 8, 0.16);">
                </div>

                <div class="icc-section-divider mb-0"></div>
            </div>

            <!-- Scrollable Navigation List -->
            <div class="flex-1 overflow-y-auto px-4 pb-4" style="scrollbar-width: thin; scrollbar-color: rgba(234, 179, 8, 0.35) transparent;">
                <nav class="mt-1" id="sidebarNavList">
                    <ul class="flex flex-col w-full space-y-1 p-0 m-0 list-none">

                        @if($u && $u->isStaff())
                            <li class="sidebar-group-header px-3 pt-1 pb-1">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-compass text-[11px] text-amber-400"></i>
                                    <span class="sidebar-section-title text-[10px] font-bold uppercase tracking-widest text-[#7E9A90]">Overview</span>
                                </div>
                            </li>

                            <li class="sidebar-nav-item" data-nav-label="public website home online">
                                <a href="{{ route('home') }}" title="Public Website"
                                   class="icc-nav-link {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">
                                    <i class="fas fa-globe-asia nav-icon"></i>
                                    <span class="sidebar-label truncate">Public Website</span>
                                </a>
                            </li>

                            @if($u->hasAnyPermission(['dashboard.view', 'orders.view', 'online_orders.view']))
                                <li class="sidebar-nav-item" data-nav-label="dashboard analytics overview">
                                    <a href="{{ route('dashboard') }}" title="Dashboard"
                                       class="icc-nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-chart-line nav-icon"></i>
                                        <span class="sidebar-label truncate">Dashboard</span>
                                    </a>
                                </li>
                            @endif

                            {{-- POS & SALES --}}
                            @if($u->hasAnyPermission(['orders.view', 'online_orders.view', 'reports.sales_summary', 'reports.view', 'purchases.view']))
                                <li class="sidebar-group-sep pt-1"><div class="icc-section-divider"></div></li>
                                <li class="sidebar-group-header px-3 py-1">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-cash-register text-[11px] text-amber-400"></i>
                                        <span class="sidebar-section-title text-[10px] font-bold uppercase tracking-widest text-[#7E9A90]">POS &amp; Sales</span>
                                    </div>
                                </li>
                            @endif

                            @if($u->hasPermission('orders.view'))
                                <li class="sidebar-nav-item" data-nav-label="pos orders billing hot counter">
                                    <a href="{{ route('orders.index') }}" title="POS (HOT)"
                                       class="icc-nav-link {{ request()->routeIs('orders.index', 'orders.create', 'orders.edit', 'orders.show') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-cart-plus nav-icon"></i>
                                        <span class="sidebar-label truncate">POS (HOT)</span>
                                        <span class="sidebar-badge ml-auto text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-amber-400/20 text-amber-300 border border-amber-400/30">Live</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('online_orders.view'))
                                <li class="sidebar-nav-item" data-nav-label="online orders web delivery">
                                    <a href="{{ route('cafe.admin.orders') }}" title="Online Orders"
                                       class="icc-nav-link {{ request()->routeIs('cafe.admin.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-bag-shopping nav-icon"></i>
                                        <span class="sidebar-label truncate">Online Orders</span>
                                        @if($pendingOnlineCount > 0)
                                            <span class="sidebar-badge ml-auto bg-emerald-500/25 text-emerald-300 border border-emerald-400/30 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                                {{ $pendingOnlineCount }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endif

                            @if(Route::has('kds.index') && $u->hasAnyPermission(['kds.view', 'orders.view', 'orders.print']))
                                <li class="sidebar-nav-item" data-nav-label="kds kitchen display screen queue cooking">
                                    <a href="{{ route('kds.index') }}" title="Kitchen Display (KDS)"
                                       class="icc-nav-link {{ request()->routeIs('kds.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-fire-burner nav-icon"></i>
                                        <span class="sidebar-label truncate">Kitchen Display</span>
                                        <span class="sidebar-badge ml-auto text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">KDS</span>
                                    </a>
                                </li>
                            @endif

                            @if(Route::has('tables.index') && $u->hasAnyPermission(['tables.view', 'orders.view']))
                                <li class="sidebar-nav-item" data-nav-label="tables floor board dine in occupancy">
                                    <a href="{{ route('tables.index') }}" title="Table Status Board"
                                       class="icc-nav-link {{ request()->routeIs('tables.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-chair nav-icon"></i>
                                        <span class="sidebar-label truncate">Table Board</span>
                                    </a>
                                </li>
                            @endif

                            @if(Route::has('shifts.index') && $u->hasAnyPermission(['shifts.view', 'shifts.manage', 'reports.sales_summary']))
                                <li class="sidebar-nav-item" data-nav-label="cashier shift z report cash drawer closing">
                                    <a href="{{ route('shifts.index') }}" title="Cashier Shifts &amp; Z-Report"
                                       class="icc-nav-link {{ request()->routeIs('shifts.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-cash-register nav-icon"></i>
                                        <span class="sidebar-label truncate">Shifts &amp; Z-Report</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('reports.sales_summary'))
                                <li class="sidebar-nav-item" data-nav-label="sales summary revenue">
                                    <a href="{{ route('reports.sales_summary') }}" title="Sales Summary"
                                       class="icc-nav-link {{ request()->routeIs('reports.sales_summary') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-chart-simple nav-icon"></i>
                                        <span class="sidebar-label truncate">Sales Summary</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('reports.view'))
                                <li class="sidebar-nav-item" data-nav-label="reports analytics">
                                    <a href="{{ route('reports.index') }}" title="Reports"
                                       class="icc-nav-link {{ request()->routeIs('reports.index') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-chart-bar nav-icon"></i>
                                        <span class="sidebar-label truncate">Reports</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('purchases.view'))
                                <li class="sidebar-nav-item" data-nav-label="purchases suppliers stock in">
                                    <a href="{{ route('purchases.index') }}" title="Purchases"
                                       class="icc-nav-link {{ request()->routeIs('purchases.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-receipt nav-icon"></i>
                                        <span class="sidebar-label truncate">Purchases</span>
                                    </a>
                                </li>
                            @endif

                            {{-- MENU & INVENTORY --}}
                            @if($u->hasAnyPermission(['categories.view', 'products.view', 'stocks.view', 'recipes.view', 'dashboard.stocks', 'reports.ingredients']))
                                <li class="sidebar-group-sep pt-1"><div class="icc-section-divider"></div></li>
                                <li class="sidebar-group-header px-3 py-1">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-boxes-stacked text-[11px] text-amber-400"></i>
                                        <span class="sidebar-section-title text-[10px] font-bold uppercase tracking-widest text-[#7E9A90]">Menu &amp; Inventory</span>
                                    </div>
                                </li>
                            @endif

                            @if($u->hasPermission('categories.view'))
                                <li class="sidebar-nav-item" data-nav-label="categories menu groups">
                                    <a href="{{ route('categories.index') }}" title="Categories"
                                       class="icc-nav-link {{ request()->routeIs('categories.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-tags nav-icon"></i>
                                        <span class="sidebar-label truncate">Categories</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('products.view'))
                                <li class="sidebar-nav-item" data-nav-label="products menu food items">
                                    <a href="{{ route('products.index') }}" title="Products"
                                       class="icc-nav-link {{ request()->routeIs('products.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-utensils nav-icon"></i>
                                        <span class="sidebar-label truncate">Products</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('reports.ingredients'))
                                <li class="sidebar-nav-item" data-nav-label="ingredient calculation calc">
                                    <a href="{{ route('ingredient_calculations.index') }}" title="Ingredient Calc"
                                       class="icc-nav-link {{ request()->routeIs('ingredient_calculations.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-calculator nav-icon"></i>
                                        <span class="sidebar-label truncate">Ingredient Calc</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('stocks.view'))
                                <li class="sidebar-nav-item" data-nav-label="stocks warehouse ingredients">
                                    <a href="{{ route('stocks.index') }}" title="Stocks"
                                       class="icc-nav-link {{ request()->routeIs('stocks.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-warehouse nav-icon"></i>
                                        <span class="sidebar-label truncate">Stocks</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('recipes.view'))
                                <li class="sidebar-nav-item" data-nav-label="product stock recipes bom">
                                    <a href="{{ route('product-stock.index') }}" title="Product Stock"
                                       class="icc-nav-link {{ request()->routeIs('product-stock.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-boxes nav-icon"></i>
                                        <span class="sidebar-label truncate">Product Stock</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasAnyPermission(['dashboard.stocks', 'stocks.view']))
                                <li class="sidebar-nav-item" data-nav-label="stock dashboard alerts">
                                    <a href="{{ route('dashboard.stocks') }}" title="Stock Dashboard"
                                       class="icc-nav-link {{ request()->routeIs('dashboard.stocks') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-chart-pie nav-icon"></i>
                                        <span class="sidebar-label truncate">Stock Dashboard</span>
                                    </a>
                                </li>
                            @endif

                            {{-- FINANCE & CRM --}}
                            @if($u->hasAnyPermission(['expenses.view', 'finance.pnl', 'customers.view', 'suppliers.view']))
                                <li class="sidebar-group-sep pt-1"><div class="icc-section-divider"></div></li>
                                <li class="sidebar-group-header px-3 py-1">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-wallet text-[11px] text-amber-400"></i>
                                        <span class="sidebar-section-title text-[10px] font-bold uppercase tracking-widest text-[#7E9A90]">Finance &amp; CRM</span>
                                    </div>
                                </li>
                                @if($u->hasAnyPermission(['finance.pnl', 'reports.sales_summary']) && Route::has('reports.pnl'))
                                    <li class="sidebar-nav-item" data-nav-label="profit loss pnl financial statement export">
                                        <a href="{{ route('reports.pnl') }}" title="Profit &amp; Loss (P&amp;L)"
                                           class="icc-nav-link {{ request()->routeIs('reports.pnl*') ? 'nav-link-active' : '' }}">
                                            <i class="fas fa-scale-balanced nav-icon"></i>
                                            <span class="sidebar-label truncate">Profit &amp; Loss (P&amp;L)</span>
                                        </a>
                                    </li>
                                @endif
                                @if($u->hasPermission('expenses.view'))
                                    <li class="sidebar-nav-item" data-nav-label="expenses accounts bills">
                                        <a href="{{ route('expenses.index') }}" title="Expenses"
                                           class="icc-nav-link {{ request()->routeIs('expenses.*') ? 'nav-link-active' : '' }}">
                                            <i class="fas fa-coins nav-icon"></i>
                                            <span class="sidebar-label truncate">Expenses</span>
                                        </a>
                                    </li>
                                @endif
                                @if($u->hasPermission('customers.view') && Route::has('customers.index'))
                                    <li class="sidebar-nav-item" data-nav-label="customers crm loyalty credit ledger">
                                        <a href="{{ route('customers.index') }}" title="Customers &amp; CRM"
                                           class="icc-nav-link {{ request()->routeIs('customers.*') ? 'nav-link-active' : '' }}">
                                            <i class="fas fa-address-book nav-icon"></i>
                                            <span class="sidebar-label truncate">Customers &amp; CRM</span>
                                        </a>
                                    </li>
                                @endif
                                @if($u->hasPermission('suppliers.view') && Route::has('suppliers.index'))
                                    <li class="sidebar-nav-item" data-nav-label="suppliers vendor ledger due reorder">
                                        <a href="{{ route('suppliers.index') }}" title="Suppliers Ledger"
                                           class="icc-nav-link {{ request()->routeIs('suppliers.*') ? 'nav-link-active' : '' }}">
                                            <i class="fas fa-truck-field nav-icon"></i>
                                            <span class="sidebar-label truncate">Suppliers Ledger</span>
                                        </a>
                                    </li>
                                @endif
                            @endif

                            {{-- ADMIN & SECURITY --}}
                            @if($u->hasAnyPermission(['users.view', 'roles.view', 'audit_logs.view', 'backups.view', 'settings.manage']))
                                <li class="sidebar-group-sep pt-1"><div class="icc-section-divider"></div></li>
                                <li class="sidebar-group-header px-3 py-1">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-shield-halved text-[11px] text-amber-400"></i>
                                        <span class="sidebar-section-title text-[10px] font-bold uppercase tracking-widest text-[#7E9A90]">Admin &amp; Security</span>
                                    </div>
                                </li>
                            @endif

                            @if($u->hasPermission('users.view'))
                                <li class="sidebar-nav-item" data-nav-label="staff users accounts">
                                    <a href="{{ route('admin.users.index') }}" title="Staff Users"
                                       class="icc-nav-link {{ request()->routeIs('admin.users.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-users-cog nav-icon"></i>
                                        <span class="sidebar-label truncate">Staff Users</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('roles.view'))
                                <li class="sidebar-nav-item" data-nav-label="role permissions access rbac">
                                    <a href="{{ route('admin.roles.index') }}" title="Role Permissions"
                                       class="icc-nav-link {{ request()->routeIs('admin.roles.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-user-shield nav-icon"></i>
                                        <span class="sidebar-label truncate">Role Permissions</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('settings.manage') && Route::has('admin.settings.index'))
                                <li class="sidebar-nav-item" data-nav-label="cafe pos settings tax receipt currency">
                                    <a href="{{ route('admin.settings.index') }}" title="Cafe & POS Settings"
                                       class="icc-nav-link {{ request()->routeIs('admin.settings.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-sliders nav-icon"></i>
                                        <span class="sidebar-label truncate">Cafe &amp; POS Settings</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('audit_logs.view'))
                                <li class="sidebar-nav-item" data-nav-label="activity logs audit trail">
                                    <a href="{{ route('admin.activity-logs.index') }}" title="Activity Logs"
                                       class="icc-nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-clipboard-list nav-icon"></i>
                                        <span class="sidebar-label truncate">Activity Logs</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('backups.view'))
                                <li class="sidebar-nav-item" data-nav-label="database backups sql restore">
                                    <a href="{{ route('admin.backups.index') }}" title="DB Backups"
                                       class="icc-nav-link {{ request()->routeIs('admin.backups.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-database nav-icon"></i>
                                        <span class="sidebar-label truncate">DB Backups</span>
                                    </a>
                                </li>
                            @endif

                            @if($u->hasPermission('settings.manage'))
                                <li class="sidebar-nav-item" data-nav-label="site brand footer settings logo favicon contact">
                                    <a href="{{ route('admin.footer-settings.index') }}" title="Site &amp; Brand Settings"
                                       class="icc-nav-link {{ request()->routeIs('admin.footer-settings.*', 'admin.site-settings.*') ? 'nav-link-active' : '' }}">
                                        <i class="fas fa-globe nav-icon"></i>
                                        <span class="sidebar-label truncate">Site &amp; Brand Settings</span>
                                    </a>
                                </li>
                            @endif

                            {{-- DANGER ZONE --}}
                            @if($u->hasPermission('orders.restore'))
                                <li class="sidebar-group-sep pt-1"><div class="icc-section-divider"></div></li>
                                <li class="sidebar-group-header px-3 py-1">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-triangle-exclamation text-[11px] text-red-400"></i>
                                        <span class="sidebar-section-title text-[10px] font-bold uppercase tracking-widest text-red-400">Danger Zone</span>
                                    </div>
                                </li>
                                <li class="sidebar-nav-item" data-nav-label="deleted orders trash restore">
                                    <a href="{{ route('orders.deleted') }}" title="Deleted Orders"
                                       class="icc-nav-link nav-link-danger {{ request()->routeIs('orders.deleted') ? 'nav-link-active-red' : '' }}">
                                        <i class="fas fa-trash-alt nav-icon"></i>
                                        <span class="sidebar-label truncate">Deleted Orders</span>
                                        @if($deletedCount > 0)
                                            <span class="sidebar-badge ml-auto bg-red-500/25 text-red-300 border border-red-500/30 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                                {{ $deletedCount }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endif
                        @endif

                        <!-- Logout -->
                        <li class="pt-2"><div class="icc-section-divider"></div></li>
                        <li>
                            <a href="{{ route('logout') }}" title="Logout"
                               class="icc-nav-link nav-link-danger"
                               style="border: 1px solid rgba(239, 68, 68, 0.22);"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-right-from-bracket nav-icon"></i>
                                <span class="sidebar-label truncate font-semibold">Logout</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Sticky User Profile Card at End of Sidebar -->
            @if($u)
                <div class="shrink-0 p-3 sticky bottom-0 z-10" style="background: #07100D; border-top: 1px solid rgba(234, 179, 8, 0.20);">
                    <a href="{{ route('profile.edit') }}"
                       title="{{ $u->name }} ({{ $u->role_display_name }})"
                       class="sidebar-user-card flex items-center gap-3 p-2.5 rounded-2xl text-decoration-none transition hover:border-amber-400/45"
                       style="background: rgba(18, 35, 30, 0.92); border: 1px solid rgba(234, 179, 8, 0.20);">
                        @if($userAvatarUrl)
                            <img src="{{ $userAvatarUrl }}" alt="{{ $u->name }}"
                                 class="w-9 h-9 rounded-xl object-cover shrink-0 shadow border border-amber-400/40">
                        @else
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center font-extrabold text-xs shrink-0 shadow"
                                 style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                                {{ $userInitials }}
                            </div>
                        @endif
                        <div class="sidebar-user-meta min-w-0 flex-1">
                            <div class="text-xs font-bold text-white truncate">{{ $u->name }}</div>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider bg-amber-400/15 text-amber-300 border border-amber-400/30 truncate">
                                    {{ $u->role_display_name }}
                                </span>
                            </div>
                        </div>
                        <i class="sidebar-user-meta fas fa-chevron-right text-[10px] text-amber-400/60"></i>
                    </a>
                </div>
            @endif
        </aside>

        <!-- Main Workspace Wrapper -->
        <div class="flex-1 min-w-0 flex flex-col icc-main-canvas">

            <!-- Sticky Theme 5 Top Bar -->
            <header class="icc-topbar sticky top-0 z-30 px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Mobile Drawer Button -->
                    <button type="button" onclick="openMobileSidebar()" aria-label="Open menu"
                            class="lg:hidden w-10 h-10 rounded-xl flex items-center justify-center transition"
                            style="background: var(--admin-card); border: 1px solid var(--admin-border); color: var(--admin-text);">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Desktop Collapse Toggle -->
                    <button type="button" onclick="toggleDesktopSidebar()" aria-label="Toggle sidebar"
                            class="hidden lg:inline-flex w-9 h-9 rounded-xl items-center justify-center transition hover:scale-105"
                            style="background: var(--admin-card); border: 1px solid var(--admin-border); color: #EAB308;">
                        <i class="fas fa-bars-staggered text-sm"></i>
                    </button>

                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-sm sm:text-base font-bold truncate" style="color: var(--admin-text);">
                                @yield('page_title', $cafeBrandName . ' Workspace')
                            </span>
                        </div>
                        <div class="hidden sm:block text-[11px]" style="color: var(--admin-text-muted);">
                            <i class="far fa-calendar text-amber-400 mr-1"></i>{{ now()->format('D, d M Y') }}
                            <span class="mx-1.5 opacity-40">&bull;</span>
                            <span id="topbarLiveClock">{{ now()->format('h:i A') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Toolbar Actions -->
                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    @if($u && $u->hasPermission('orders.create'))
                        <a href="{{ route('orders.create') }}"
                           class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-xl text-xs font-extrabold transition shadow text-decoration-none hover:brightness-105"
                           style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                            <i class="fas fa-plus"></i>
                            <span class="hidden sm:inline">New POS Order</span>
                        </a>
                    @endif

                    @if($u && $u->hasPermission('online_orders.view'))
                        <a href="{{ route('cafe.admin.orders') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold transition text-decoration-none"
                           style="background: var(--admin-card); border: 1px solid var(--admin-border); color: var(--admin-text);">
                            <i class="fas fa-bell text-amber-400"></i>
                            <span class="hidden md:inline">Online</span>
                            @if($pendingOnlineCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500 text-white">{{ $pendingOnlineCount }}</span>
                            @endif
                        </a>
                    @endif

                    <!-- Admin Light/Dark Mode Toggle -->
                    <button type="button" onclick="toggleAdminMode()" id="adminModeBtn" title="Switch Dark / Light Workspace"
                            class="w-9 h-9 rounded-xl flex items-center justify-center transition"
                            style="background: var(--admin-card); border: 1px solid var(--admin-border); color: #EAB308;">
                        <i class="fas fa-sun text-sm" id="adminModeIcon"></i>
                    </button>

                    @if($u)
                        <div class="relative" id="userDropdownWrapper">
                            <button type="button"
                                    id="userDropdownBtn"
                                    onclick="toggleUserDropdown()"
                                    aria-expanded="false"
                                    aria-haspopup="true"
                                    class="inline-flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl text-xs font-semibold transition focus:outline-none hover:border-amber-400/50"
                                    style="background: var(--admin-card); border: 1px solid var(--admin-border); color: var(--admin-text);">
                                @if($userAvatarUrl)
                                    <img src="{{ $userAvatarUrl }}" alt="{{ $u->name }}"
                                         class="w-7 h-7 rounded-lg object-cover shadow-sm shrink-0 border border-amber-400/40">
                                @else
                                    <span class="w-7 h-7 rounded-lg flex items-center justify-center font-extrabold text-[11px] shadow-sm shrink-0"
                                          style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                                        {{ $userInitials }}
                                    </span>
                                @endif
                                <span class="hidden md:flex flex-col items-start leading-tight text-left min-w-0">
                                    <span class="max-w-[120px] truncate font-bold" style="color: var(--admin-text);">{{ $u->name }}</span>
                                    <span class="text-[10px] text-amber-400 font-semibold truncate">{{ $u->role_display_name }}</span>
                                </span>
                                <i id="userDropdownChevron" class="fas fa-chevron-down text-[10px] opacity-70 transition-transform duration-200"></i>
                            </button>

                            <!-- Top-Right Account Dropdown -->
                            <div id="userDropdownMenu"
                                 class="hidden absolute right-0 mt-2.5 w-64 rounded-2xl shadow-2xl overflow-hidden z-50"
                                 style="background: var(--admin-card); border: 1px solid rgba(234, 179, 8, 0.28);">

                                <!-- Account Header -->
                                <div class="px-4 py-3.5 border-b" style="border-color: var(--admin-border); background: var(--admin-card-2);">
                                    <div class="flex items-center gap-3">
                                        @if($userAvatarUrl)
                                            <img src="{{ $userAvatarUrl }}" alt="{{ $u->name }}"
                                                 class="w-10 h-10 rounded-xl object-cover shrink-0 shadow border border-amber-400/40">
                                        @else
                                            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-extrabold text-sm shrink-0 shadow"
                                                 style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                                                {{ $userInitials }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="text-sm font-bold truncate" style="color: var(--admin-text);">{{ $u->name }}</div>
                                            <div class="text-[11px] truncate" style="color: var(--admin-text-muted);">{{ $u->email }}</div>
                                            <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider bg-amber-400/15 text-amber-400 border border-amber-400/30">
                                                {{ $u->role_display_name }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quick Links -->
                                <div class="p-2 space-y-1">
                                    <a href="{{ route('profile.edit') }}"
                                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition text-decoration-none {{ request()->routeIs('profile.*') ? 'bg-amber-400/15 text-amber-400' : 'hover:bg-amber-400/10' }}"
                                       style="{{ request()->routeIs('profile.*') ? '' : 'color: var(--admin-text);' }}">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center bg-amber-400/15 text-amber-400 shrink-0">
                                            <i class="fas fa-user-circle"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div>My Profile</div>
                                            <div class="text-[10px]" style="color: var(--admin-text-muted);">Account details &amp; password</div>
                                        </div>
                                    </a>

                                    <a href="{{ route('home') }}"
                                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition text-decoration-none hover:bg-amber-400/10"
                                       style="color: var(--admin-text);">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center bg-emerald-500/15 text-emerald-400 shrink-0">
                                            <i class="fas fa-home"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div>Home Website</div>
                                            <div class="text-[10px]" style="color: var(--admin-text-muted);">Visit public cafe page</div>
                                        </div>
                                    </a>

                                    @if($u->hasAnyPermission(['dashboard.view', 'orders.view', 'online_orders.view']))
                                        <a href="{{ route('dashboard') }}"
                                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition text-decoration-none hover:bg-amber-400/10"
                                           style="color: var(--admin-text);">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center bg-sky-500/15 text-sky-400 shrink-0">
                                                <i class="fas fa-chart-line"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <div>Dashboard</div>
                                                <div class="text-[10px]" style="color: var(--admin-text-muted);">Live sales &amp; overview</div>
                                            </div>
                                        </a>
                                    @endif

                                    @if($u->hasPermission('settings.manage') && Route::has('admin.settings.index'))
                                        <a href="{{ route('admin.settings.index') }}"
                                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition text-decoration-none hover:bg-amber-400/10"
                                           style="color: var(--admin-text);">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center bg-amber-500/15 text-amber-400 shrink-0">
                                                <i class="fas fa-sliders"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <div>Cafe &amp; POS Settings</div>
                                                <div class="text-[10px]" style="color: var(--admin-text-muted);">Tax, currency &amp; receipts</div>
                                            </div>
                                        </a>
                                    @endif
                                </div>

                                <!-- Logout -->
                                <div class="p-2 border-t" style="border-color: var(--admin-border);">
                                    <a href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-red-400 hover:bg-red-500/15 transition text-decoration-none">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center bg-red-500/15 text-red-400 shrink-0">
                                            <i class="fas fa-right-from-bracket"></i>
                                        </span>
                                        <span>Sign Out</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </header>

            <!-- Main Content Yield -->
            <main class="flex-1 p-4 sm:p-6 icc-main-content">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="icc-footer text-center py-4 px-4 mt-auto" style="background: var(--admin-footer-bg); border-top: 1px solid var(--admin-border);">
                <small style="color: var(--admin-text-muted);">
                    &copy; {{ $cafeBrandName }} {{ date('Y') }} &bull; Developed with
                    <i class="fas fa-heart text-red-500 mx-0.5"></i> by
                    <strong class="text-amber-400">{{ $footerMeta->developer_name ?? 'MUHAMMAD ILYAS' }}</strong>
                </small>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script>
        function openMobileSidebar() {
            const sb = document.getElementById('adminSidebar');
            const bd = document.getElementById('sidebarBackdrop');
            if (sb) sb.classList.remove('-translate-x-full');
            if (bd) bd.classList.remove('hidden');
        }

        function closeMobileSidebar() {
            const sb = document.getElementById('adminSidebar');
            const bd = document.getElementById('sidebarBackdrop');
            if (sb) sb.classList.add('-translate-x-full');
            if (bd) bd.classList.add('hidden');
        }

        function toggleDesktopSidebar() {
            document.documentElement.classList.toggle('sidebar-is-collapsed');
            try {
                localStorage.setItem(
                    'icc_sidebar_collapsed',
                    document.documentElement.classList.contains('sidebar-is-collapsed') ? '1' : '0'
                );
            } catch (e) {}
        }

        function updateModeIcon() {
            const mode = document.documentElement.getAttribute('data-admin-mode') || 'dark';
            const icon = document.getElementById('adminModeIcon');
            if (!icon) return;
            icon.className = mode === 'dark' ? 'fas fa-sun text-sm' : 'fas fa-moon text-sm';
        }

        function toggleAdminMode() {
            const current = document.documentElement.getAttribute('data-admin-mode') || 'dark';
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-admin-mode', next);
            try { localStorage.setItem('icc_admin_mode', next); } catch (e) {}
            updateModeIcon();
        }

        function toggleUserDropdown() {
            const menu = document.getElementById('userDropdownMenu');
            const btn = document.getElementById('userDropdownBtn');
            const chevron = document.getElementById('userDropdownChevron');
            if (!menu) return;
            const isHidden = menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !isHidden);
            if (btn) btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            if (chevron) chevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
        }

        function closeUserDropdown() {
            const menu = document.getElementById('userDropdownMenu');
            const btn = document.getElementById('userDropdownBtn');
            const chevron = document.getElementById('userDropdownChevron');
            if (menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateModeIcon();

            // Sidebar quick filter
            const filterInput = document.getElementById('sidebarMenuFilter');
            if (filterInput) {
                filterInput.addEventListener('input', function () {
                    const q = this.value.trim().toLowerCase();
                    document.querySelectorAll('.sidebar-nav-item').forEach(function (item) {
                        const text = (item.getAttribute('data-nav-label') || '') + ' ' + item.textContent.toLowerCase();
                        item.style.display = (!q || text.includes(q)) ? '' : 'none';
                    });
                    document.querySelectorAll('.sidebar-group-header, .sidebar-group-sep').forEach(function (el) {
                        el.style.display = q ? 'none' : '';
                    });
                });
            }

            // Live clock update
            const clockEl = document.getElementById('topbarLiveClock');
            if (clockEl) {
                setInterval(function () {
                    clockEl.textContent = new Date().toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: true
                    });
                }, 30000);
            }

            document.addEventListener('click', function (e) {
                const wrap = document.getElementById('userDropdownWrapper');
                if (wrap && !wrap.contains(e.target)) {
                    closeUserDropdown();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeMobileSidebar();
                    closeUserDropdown();
                }
            });

            // Shared live client-side filter helper for index tables/cards
            document.querySelectorAll('[data-live-filter]').forEach(function (input) {
                const targetSelector = input.getAttribute('data-live-filter');
                if (!targetSelector) return;
                input.addEventListener('input', function () {
                    const q = this.value.trim().toLowerCase();
                    document.querySelectorAll(targetSelector).forEach(function (el) {
                        const haystack = (el.getAttribute('data-search-text') || el.textContent || '').toLowerCase();
                        el.style.display = (!q || haystack.includes(q)) ? '' : 'none';
                    });
                });
            });
        });
    </script>
</body>

</html>
