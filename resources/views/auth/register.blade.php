<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account | {{ \App\Models\CafeSetting::brandName() }}</title>

    <link rel="icon" type="image/png" href="{{ \App\Models\CafeSetting::faviconUrl() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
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
    @endphp
    <div class="min-h-screen lg:h-full grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Visual -->
        <div class="hidden lg:flex lg:col-span-6 lg:h-full relative overflow-hidden bg-[#070A10] flex-col justify-between p-10 xl:p-12">
            <img src="{{ $heroUrl }}" alt="{{ $brandName }}" class="absolute inset-0 w-full h-full object-cover opacity-55">
            <div class="absolute inset-0 bg-gradient-to-tr from-black via-black/75 to-black/30"></div>

            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl p-0.5" style="background: linear-gradient(135deg, var(--t-accent-2), var(--t-accent));">
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="w-full h-full rounded-[14px] object-cover bg-black">
                    </div>
                    <div>
                        <div class="text-xl font-extrabold text-white">{{ $brandName }}</div>
                        <div class="text-[11px] uppercase tracking-widest text-slate-300">Customer Portal</div>
                    </div>
                </a>
            </div>

            <div class="relative z-10 max-w-lg">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold uppercase tracking-wider t-accent mb-3">
                    <i class="fas fa-user-plus"></i> Join ICC De Cafe
                </span>
                <h1 class="font-display text-4xl xl:text-5xl font-extrabold text-white leading-tight mb-3">
                    Order Faster &amp; Track Every <span class="t-accent">Delicious Meal</span>
                </h1>
                <p class="text-sm text-slate-200 leading-relaxed">
                    Create your customer account to browse the menu, save time at checkout, and track your live order preparation status.
                </p>
            </div>
        </div>

        <!-- Right Form -->
        <div class="lg:col-span-6 lg:h-full flex flex-col justify-between p-6 sm:p-8 xl:p-12 t-bg">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex lg:hidden items-center gap-2">
                    <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="w-9 h-9 rounded-xl object-cover border t-border">
                    <span class="font-extrabold t-text">{{ $brandName }}</span>
                </a>
                <a href="{{ route('home') }}" class="ml-auto t-btn-secondary inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold transition">
                    <i class="fas fa-arrow-left t-accent"></i> Back to Home
                </a>
            </div>

            <div class="w-full max-w-md mx-auto my-4">
                <div class="mb-5">
                    <span class="text-xs font-bold uppercase tracking-widest t-accent">New Account</span>
                    <h2 class="font-display text-3xl font-extrabold t-text mt-1">Create Account</h2>
                </div>

                @if (isset($errors) && $errors->any())
                    <div class="mb-4 rounded-2xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-xs text-red-400 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                    @csrf
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider t-text-soft mb-1">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Your full name"
                               class="t-input w-full px-4 py-2.5 rounded-2xl text-sm">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider t-text-soft mb-1">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                               class="t-input w-full px-4 py-2.5 rounded-2xl text-sm">
                    </div>
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider t-text-soft mb-1">Password</label>
                        <input id="password" type="password" name="password" required placeholder="Create password"
                               class="t-input w-full px-4 py-2.5 rounded-2xl text-sm">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider t-text-soft mb-1">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Confirm password"
                               class="t-input w-full px-4 py-2.5 rounded-2xl text-sm">
                    </div>

                    <button type="submit"
                            class="t-btn-primary w-full py-3 rounded-2xl font-extrabold text-sm transition">
                        Create Account
                    </button>
                </form>

                <div class="mt-5 pt-4 border-t t-border text-center text-xs t-text-muted">
                    Already registered? <a href="{{ route('login') }}" class="t-accent hover:underline font-semibold">Sign In</a>
                </div>
            </div>

            <div class="text-center text-xs t-text-muted">&copy; {{ date('Y') }} ICC De Cafe</div>
        </div>
    </div>
</body>

</html>
