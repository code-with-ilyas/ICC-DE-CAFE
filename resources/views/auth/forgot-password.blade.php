<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password | {{ \App\Models\CafeSetting::brandName() }}</title>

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

<body class="min-h-screen flex items-center justify-center t-bg px-4 py-8 t-text antialiased">
    <div class="w-full max-w-md t-card rounded-3xl p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ \App\Models\CafeSetting::logoUrl() }}" alt="{{ \App\Models\CafeSetting::brandName() }}" class="w-10 h-10 rounded-xl object-cover border t-border">
                <span class="font-extrabold text-lg t-text">{{ \App\Models\CafeSetting::brandName() }}</span>
            </a>
            <a href="{{ route('login') }}" class="text-xs font-semibold t-accent hover:underline">
                <i class="fas fa-arrow-left mr-1"></i> Back to Login
            </a>
        </div>

        <h1 class="font-display text-2xl font-extrabold t-text mb-2">Forgot Password?</h1>
        <p class="text-xs t-text-muted leading-relaxed mb-6">
            Enter your email address and we will send you a password reset link.
        </p>

        @if (session('status'))
            <div class="mb-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-xs text-emerald-500">
                {{ session('status') }}
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="mb-4 rounded-2xl bg-red-500/10 border border-red-500/30 px-4 py-3 text-xs text-red-400">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider t-text-soft mb-2">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com"
                       class="t-input w-full px-4 py-3 rounded-2xl text-sm">
            </div>
            <button type="submit"
                    class="t-btn-primary w-full py-3.5 rounded-2xl font-extrabold text-sm transition">
                Send Reset Link
            </button>
        </form>
    </div>
</body>

</html>
