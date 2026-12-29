<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Track Order | {{ \App\Models\CafeSetting::brandName() }}</title>
    <link rel="icon" type="image/png" href="{{ \App\Models\CafeSetting::faviconUrl() }}">

    <!-- Tailwind CSS v3 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
    @include('partials.theme_styles')
</head>

<body class="min-h-screen flex flex-col t-bg t-text antialiased">

    <!-- Unified Navbar -->
    <nav class="sticky top-0 z-50 t-nav backdrop-blur-xl border-b t-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl p-0.5 shadow-lg" style="background: linear-gradient(135deg, var(--t-accent-2), var(--t-accent));">
                    <img src="{{ \App\Models\CafeSetting::logoUrl() }}" alt="{{ \App\Models\CafeSetting::brandName() }}"
                         class="w-full h-full rounded-[14px] object-cover t-bg">
                </div>
                <div>
                    <div class="text-xl font-extrabold t-text tracking-tight leading-none">
                        {{ \App\Models\CafeSetting::brandName() }}
                    </div>
                    <div class="text-[11px] uppercase tracking-widest t-text-muted mt-1">Order Tracking Portal</div>
                </div>
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <a href="{{ route('home') }}"
                   class="t-btn-secondary inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition">
                    <i class="fas fa-home t-accent"></i> <span class="hidden sm:inline">Home</span>
                </a>
                <a href="{{ route('cafe.menu') }}"
                   class="t-btn-primary inline-flex items-center gap-2 font-extrabold px-5 py-2.5 rounded-full text-xs sm:text-sm transition">
                    <i class="fas fa-bag-shopping"></i> Order Online
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-12">
        <div class="t-card rounded-3xl p-6 sm:p-10 shadow-2xl">
            <div class="text-center mb-8">
                <span class="t-pill-badge inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                    <i class="fas fa-location-crosshairs"></i> Live Kitchen Status
                </span>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold t-text">
                    Track Your <span class="t-accent">Order</span>
                </h1>
                <p class="t-text-soft text-sm mt-2">
                    Enter your order number (e.g. ONLINE-20260429-0001) or phone number to check live status.
                </p>
            </div>

            <!-- Search Bar -->
            <form method="GET" action="{{ route('cafe.track.order') }}" class="mb-8">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 t-accent text-sm"></i>
                        <input type="text" name="order_number"
                               value="{{ $queryInput ?? request('order_number') }}"
                               placeholder="Enter Order Number or Phone Number..."
                               class="t-input w-full pl-11 pr-4 py-3.5 rounded-2xl text-sm transition">
                    </div>
                    <button type="submit"
                            class="t-btn-primary px-7 py-3.5 rounded-2xl font-extrabold text-sm transition inline-flex items-center justify-center gap-2">
                        <i class="fas fa-magnifying-glass"></i> Track Status
                    </button>
                </div>
            </form>

            @if(isset($order))
                @if($order)
                    <!-- Order Banner -->
                    <div class="rounded-2xl bg-[#0B0F17] border border-yellow-400/25 p-5 mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Order Number</div>
                            <div class="text-2xl font-extrabold text-yellow-400 mt-0.5">{{ $order->order_number }}</div>
                            <div class="text-xs text-slate-300 mt-1">
                                Placed on {{ \Carbon\Carbon::parse($order->ordered_at)->format('M d, Y h:i A') }}
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider
                                {{ $order->order_status === 'cancelled' ? 'bg-red-500/15 text-red-300 border border-red-500/30' : 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-white/10 text-slate-200 border border-white/15">
                                {{ str_replace('_', ' ', ucfirst($order->order_type)) }}
                            </span>
                        </div>
                    </div>

                    <!-- Timeline -->
                    @if($order->order_status === 'cancelled')
                        <div class="rounded-2xl bg-red-500/10 border border-red-500/30 p-5 mb-8 text-center">
                            <i class="fas fa-ban text-red-400 text-3xl mb-2"></i>
                            <div class="font-bold text-white">Order Cancelled</div>
                            @if($order->cancellation_reason)
                                <p class="text-xs text-red-200 mt-1">Reason: {{ $order->cancellation_reason }}</p>
                            @endif
                        </div>
                    @else
                        @php
                            $statuses = ['pending', 'confirmed', 'preparing', 'ready', 'completed'];
                            $statusLabels = ['Pending', 'Confirmed', 'Preparing', 'Ready', 'Completed'];
                            $statusTimes = [
                                $order->ordered_at,
                                $order->confirmed_at,
                                $order->preparing_at,
                                $order->ready_at,
                                $order->completed_at,
                            ];
                            $currentIndex = array_search($order->order_status, $statuses);
                            if ($currentIndex === false) $currentIndex = 0;
                        @endphp

                        <div class="mb-8">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-yellow-400 mb-5">Order Progress</h3>
                            <div class="grid grid-cols-5 gap-2">
                                @foreach($statuses as $index => $status)
                                    @php
                                        $isDone = $index < $currentIndex;
                                        $isActive = $index === $currentIndex;
                                    @endphp
                                    <div class="text-center relative">
                                        <div class="mx-auto w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center font-extrabold text-sm border-2 transition
                                            {{ $isDone ? 'bg-emerald-500 border-emerald-400 text-slate-950' : ($isActive ? 'bg-yellow-400 border-yellow-300 text-slate-950 ring-4 ring-yellow-400/20' : 'bg-[#0B0F17] border-white/15 text-slate-400') }}">
                                            @if($isDone)
                                                <i class="fas fa-check"></i>
                                            @else
                                                {{ $index + 1 }}
                                            @endif
                                        </div>
                                        <div class="mt-2.5 text-[11px] sm:text-xs font-bold {{ ($isDone || $isActive) ? 'text-white' : 'text-slate-400' }}">
                                            {{ $statusLabels[$index] }}
                                        </div>
                                        @if($statusTimes[$index])
                                            <div class="text-[10px] text-slate-400 mt-0.5">
                                                {{ \Carbon\Carbon::parse($statusTimes[$index])->format('h:i A') }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Details + Items -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-white/10">
                        <div class="rounded-2xl bg-[#0B0F17] border border-white/10 p-5 space-y-2.5 text-sm">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-yellow-400 mb-3">Customer &amp; Payment</h4>
                            <div class="flex justify-between"><span class="text-slate-400">Customer:</span><span class="font-semibold text-white">{{ $order->customer_name }}</span></div>
                            <div class="flex justify-between"><span class="text-slate-400">Phone:</span><span class="font-semibold text-white">{{ $order->customer_phone }}</span></div>
                            <div class="flex justify-between"><span class="text-slate-400">Method:</span><span class="font-semibold text-white">{{ ucfirst($order->payment_method) }}</span></div>
                            <div class="flex justify-between"><span class="text-slate-400">Payment:</span>
                                <span class="font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-400' : 'text-yellow-400' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                            <div class="pt-2 border-t border-white/10 flex justify-between text-base">
                                <span class="font-bold text-white">Total:</span>
                                <span class="font-extrabold text-yellow-400">Rs {{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-[#0B0F17] border border-white/10 p-5">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-yellow-400 mb-3">Ordered Items</h4>
                            <div class="space-y-2.5 max-h-48 overflow-y-auto pr-1">
                                @forelse($order->items as $item)
                                    <div class="flex items-center justify-between gap-3 text-sm pb-2 border-b border-white/5 last:border-0">
                                        <div class="min-w-0">
                                            <div class="font-semibold text-white truncate">{{ $item->product->name ?? 'Menu Item' }}</div>
                                            <div class="text-xs text-slate-400">Qty: {{ $item->quantity }} &times; Rs {{ number_format($item->price, 0) }}</div>
                                        </div>
                                        <div class="font-bold text-yellow-400 shrink-0">Rs {{ number_format($item->subtotal, 0) }}</div>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400">Item breakdown not available.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Order Not Found -->
                    <div class="text-center py-12 rounded-2xl t-surface-2 border t-border">
                        <i class="fas fa-circle-question text-5xl t-text-muted mb-3"></i>
                        <h3 class="text-lg font-bold t-text">Order Not Found</h3>
                        <p class="t-text-muted text-sm mt-1">No matching order was found for "{{ $queryInput ?? request('order_number') }}". Please double-check and try again.</p>
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="text-center py-12 rounded-2xl t-surface-2 border t-border">
                    <i class="fas fa-receipt text-5xl t-accent mb-3"></i>
                    <h3 class="text-base font-bold t-text">Ready to Track</h3>
                    <p class="t-text-muted text-sm mt-1">Enter your order number or phone number above to see live progress.</p>
                </div>
            @endif
        </div>
    </main>

    <footer class="border-t t-border py-6 text-center text-xs t-text-muted">
        &copy; {{ date('Y') }} <strong class="t-text">ICC De Cafe</strong>. All rights reserved.
    </footer>
</body>

</html>
