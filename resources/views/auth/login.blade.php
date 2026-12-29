<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sign in to ICC De Cafe POS &amp; Management Platform">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In | {{ \App\Models\CafeSetting::brandName() }}</title>

    <link rel="icon" type="image/png" href="{{ \App\Models\CafeSetting::faviconUrl() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
    @include('partials.theme_styles')
</head>

<body class="min-h-screen lg:h-screen lg:overflow-hidden t-bg t-text antialiased">
    @php
        $activeKey = config('cafe_theme.active', 'theme1');
        $activeTheme = config("cafe_theme.themes.{$activeKey}") ?? config('cafe_theme.themes.theme1');
        $heroUrl = \App\Models\CafeSetting::heroUrl($activeTheme['hero_img'] ?? 'assets/imgs/7.jpg');
        $brandName = \App\Models\CafeSetting::brandName();
        $brandLogo = \App\Models\CafeSetting::logoUrl();
        $brandSubtitle = \App\Models\CafeSetting::get('site_subtitle', 'POS & Kitchen System');
    @endphp

    <div class="min-h-screen lg:h-full grid grid-cols-1 lg:grid-cols-12">

        <!-- LEFT HALF: Full-Bleed Food Photography Showcase -->
        <div class="hidden lg:flex lg:col-span-6 lg:h-full relative overflow-hidden bg-[#070A10] flex-col justify-between p-8 xl:p-12">
            <img src="{{ $heroUrl }}" alt="{{ $brandName }} Kitchen"
                 class="absolute inset-0 w-full h-full object-cover object-center opacity-55 scale-105">
            <div class="absolute inset-0 bg-gradient-to-tr from-black via-black/75 to-black/30"></div>

            <!-- Top Bar -->
            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl p-0.5 shadow-lg" style="background: linear-gradient(135deg, var(--t-accent-2), var(--t-accent));">
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}"
                             class="w-full h-full rounded-[14px] object-cover bg-black">
                    </div>
                    <div>
                        <div class="text-xl font-extrabold text-white tracking-tight">{{ $brandName }}</div>
                        <div class="text-[11px] uppercase tracking-widest text-slate-300">{{ $brandSubtitle }}</div>
                    </div>
                </a>

                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-white">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    System Online
                </span>
            </div>

            <!-- Bottom Showcase -->
            <div class="relative z-10 max-w-lg">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold uppercase tracking-wider t-accent mb-3">
                    <i class="fas fa-sparkles"></i> All-In-One Cafe Platform
                </div>

                <h1 class="font-display text-3xl xl:text-5xl font-extrabold text-white leading-[1.08] mb-3">
                    Every Order, Kitchen Ticket &amp; Report in <span class="t-accent">One Place</span>
                </h1>

                <p class="text-sm text-slate-200 leading-relaxed mb-6">
                    Fast counter billing, automated ingredient deductions, real-time sales dashboards, and seamless online order sync for {{ $brandName }}.
                </p>

                <div class="grid grid-cols-3 gap-3 mb-6">
                    <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-3">
                        <i class="fas fa-cash-register t-accent text-base mb-1.5"></i>
                        <div class="text-xs font-bold text-white">Fast POS</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Instant KOT &amp; receipts</div>
                    </div>
                    <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-3">
                        <i class="fas fa-boxes-stacked t-accent text-base mb-1.5"></i>
                        <div class="text-xs font-bold text-white">Live Stock</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Recipe auto-deduct</div>
                    </div>
                    <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-3">
                        <i class="fas fa-chart-line t-accent text-base mb-1.5"></i>
                        <div class="text-xs font-bold text-white">Analytics</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Live sales &amp; profit</div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-xs">
                    <a href="{{ route('cafe.menu') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-white font-semibold border border-white/15 transition">
                        <i class="fas fa-bag-shopping t-accent"></i> Online Ordering Menu
                    </a>
                    <a href="{{ route('cafe.track.order') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-white font-semibold border border-white/15 transition">
                        <i class="fas fa-location-dot t-accent"></i> Track Order
                    </a>
                </div>
            </div>
        </div>

        <!-- RIGHT HALF: Non-Scrolling Sign-In Studio -->
        <div class="lg:col-span-6 lg:h-full flex flex-col justify-between p-6 sm:p-8 xl:p-12 t-bg relative">
            <div class="relative z-10 flex items-center justify-between shrink-0">
                <a href="{{ route('home') }}" class="flex lg:hidden items-center gap-2.5">
                    <img src="{{ $brandLogo }}" alt="{{ $brandName }}"
                         class="w-10 h-10 rounded-xl object-cover border t-border">
                    <span class="font-extrabold text-lg t-text">{{ $brandName }}</span>
                </a>

                <a href="{{ route('home') }}"
                   class="ml-auto t-btn-secondary inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold transition">
                    <i class="fas fa-arrow-left t-accent"></i> Back to Website
                </a>
            </div>

            <div class="relative z-10 w-full max-w-md mx-auto my-4">
                <div class="mb-6">
                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest t-accent mb-1.5">
                        <i class="fas fa-shield-halved"></i> Secure Workspace Login
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold t-text tracking-tight">
                        Welcome Back
                    </h2>
                    <p class="text-sm t-text-muted mt-1.5">
                        Enter your staff or administrator credentials to continue.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-4 flex items-start gap-3 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-2.5 text-xs text-emerald-500">
                        <i class="fas fa-circle-check mt-0.5 text-sm"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 flex items-start gap-3 rounded-2xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-xs text-red-400">
                        <i class="fas fa-circle-exclamation mt-0.5 text-sm"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="mb-4 flex items-start gap-3 rounded-2xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-xs text-red-400">
                        <i class="fas fa-circle-exclamation mt-0.5 text-sm"></i>
                        <div class="space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider t-text-soft mb-1.5">
                            Email Address
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 t-text-muted">
                                <i class="fas fa-envelope text-sm"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   placeholder="admin@cheezyhut.com"
                                   class="t-input w-full pl-11 pr-4 py-3 rounded-2xl text-sm transition">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider t-text-soft">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold t-accent hover:underline">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 t-text-muted">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                   placeholder="Enter your password"
                                   class="t-input w-full pl-11 pr-12 py-3 rounded-2xl text-sm transition">
                            <button type="button" id="togglePassword" aria-label="Show password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-xl t-text-muted hover:t-accent flex items-center justify-center transition">
                                <i class="fas fa-eye-slash text-sm" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2.5 text-sm t-text-soft cursor-pointer select-none">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded" style="accent-color: var(--t-accent);">
                            <span>Keep me signed in</span>
                        </label>
                    </div>

                    <button type="submit" id="loginSubmitBtn"
                            class="t-btn-primary w-full py-3.5 px-6 rounded-2xl font-extrabold text-sm transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2.5 disabled:opacity-70 disabled:cursor-wait">
                        <i class="fas fa-right-to-bracket"></i>
                        <span id="loginBtnText">Sign In to {{ $brandName }}</span>
                    </button>
                </form>

                <div class="mt-6 pt-4 border-t t-border text-center text-xs t-text-muted">
                    Ordering food as a customer?
                    <a href="{{ route('cafe.menu') }}" class="t-accent hover:underline font-semibold ml-1">Browse Menu</a>
                    @if (Route::has('register'))
                        <span class="mx-1.5">&bull;</span>
                        <a href="{{ route('register') }}" class="t-accent hover:underline font-semibold">Create Account</a>
                    @endif
                </div>
            </div>

            <div class="relative z-10 text-center text-xs t-text-muted shrink-0">
                &copy; {{ date('Y') }} {{ $brandName }} &bull; Protected POS &amp; Management Access
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            const passwordInput = document.getElementById('password');
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');
            const btnText = document.getElementById('loginBtnText');

            if (toggleBtn && passwordInput && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
                    toggleIcon.classList.toggle('fa-eye', isHidden);
                    toggleIcon.classList.toggle('fa-eye-slash', !isHidden);
                    toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                });
            }

            if (loginForm && submitBtn && btnText) {
                loginForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    btnText.textContent = 'Signing in...';
                });
            }
        });
    </script>
</body>

</html>
