@extends('layouts.auth')

@section('page_title', 'Kitchen Display System (KDS)')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Header + Auto-Refresh Controls -->
    <div class="bg-slate-800 rounded-2xl shadow-xl p-5 sm:p-6 border border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow"
                     style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-fire-burner text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Live Kitchen Display (KDS)</h1>
                    <p class="text-slate-400 text-xs sm:text-sm">Real-time FIFO kitchen queue synced across Counter POS &amp; Online Orders.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1.5 rounded-xl bg-amber-400/15 border border-amber-400/30 text-xs font-bold text-amber-300">
                    Pending: {{ $counts['pending'] }}
                </span>
                <span class="px-3 py-1.5 rounded-xl bg-sky-500/15 border border-sky-500/30 text-xs font-bold text-sky-300">
                    Preparing: {{ $counts['preparing'] }}
                </span>
                <span class="px-3 py-1.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-bold text-emerald-300">
                    Ready: {{ $counts['ready'] }}
                </span>

                <button type="button" id="kdsAutoRefreshBtn" onclick="toggleKdsRefresh()"
                        class="px-3.5 py-1.5 rounded-xl bg-slate-900 border border-slate-600 text-xs font-semibold text-white hover:border-amber-400 transition">
                    <i class="fas fa-rotate text-amber-400 mr-1"></i>
                    Auto Refresh (<span id="kdsCountdown">15</span>s)
                </button>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-slate-700">
            @foreach([
                'active' => 'All Active Queue',
                'pending' => 'Pending Only',
                'preparing' => 'Preparing Only',
                'ready' => 'Ready to Serve',
            ] as $key => $label)
                <a href="{{ route('kds.index', ['status' => $key]) }}"
                   class="px-4 py-1.5 rounded-xl text-xs font-bold transition {{ $statusFilter === $key ? 'bg-yellow-500 text-slate-900' : 'bg-slate-900 text-slate-300 border border-slate-700 hover:border-amber-400/40' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <!-- POS Kitchen Tickets -->
    <div>
        <h2 class="text-sm font-bold uppercase tracking-wider text-amber-300 mb-3 flex items-center gap-2">
            <i class="fas fa-receipt"></i> Counter POS Tickets ({{ $posTickets->count() }})
        </h2>

        @if($posTickets->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($posTickets as $ticket)
                    @php
                        $ks = $ticket->kitchen_status ?? 'pending';
                        $borderCls = $ks === 'ready' ? 'border-emerald-500/60' : ($ks === 'preparing' ? 'border-sky-500/60' : 'border-amber-400/50');
                        $badgeCls = $ks === 'ready' ? 'bg-emerald-500/20 text-emerald-300' : ($ks === 'preparing' ? 'bg-sky-500/20 text-sky-300' : 'bg-amber-400/20 text-amber-300');
                    @endphp
                    <div class="bg-slate-800 rounded-2xl border-2 {{ $borderCls }} shadow-xl flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="px-4 py-3 bg-slate-900 border-b border-slate-700 flex items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-extrabold text-white text-base">#{{ $ticket->id }}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-800 text-amber-300 border border-slate-600">
                                            {{ str_replace('_', ' ', $ticket->order_type ?? 'dine_in') }}
                                        </span>
                                        @if($ticket->table_number)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-400/15 text-amber-300">
                                                Table {{ $ticket->table_number }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $ticket->customer_name }}
                                        @if($ticket->waiter_name) &bull; Waiter: {{ $ticket->waiter_name }} @endif
                                        &bull; {{ $ticket->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $badgeCls }}">
                                    {{ $ks }}
                                </span>
                            </div>

                            <ul class="p-4 space-y-2 text-sm">
                                @foreach($ticket->items as $item)
                                    <li class="flex items-center justify-between border-b border-slate-700/70 pb-1.5 last:border-0 last:pb-0">
                                        <span class="text-white font-semibold">{{ $item->product->name ?? 'Item' }}</span>
                                        <span class="px-2.5 py-0.5 rounded-lg bg-slate-900 text-amber-300 font-extrabold text-xs">
                                            &times;{{ rtrim(rtrim((string)$item->quantity, '0'), '.') }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="px-4 py-3 bg-slate-900/70 border-t border-slate-700 flex flex-wrap items-center gap-2">
                            @if(auth()->user()->hasPermission('kds.manage'))
                                @if($ks === 'pending')
                                    <form method="POST" action="{{ route('kds.pos.status', $ticket) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="kitchen_status" value="preparing">
                                        <button type="submit" class="w-full py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition">
                                            <i class="fas fa-fire mr-1"></i> Start Cooking
                                        </button>
                                    </form>
                                @elseif($ks === 'preparing')
                                    <form method="POST" action="{{ route('kds.pos.status', $ticket) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="kitchen_status" value="ready">
                                        <button type="submit" class="w-full py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition">
                                            <i class="fas fa-bell mr-1"></i> Mark Ready
                                        </button>
                                    </form>
                                @elseif($ks === 'ready')
                                    <form method="POST" action="{{ route('kds.pos.status', $ticket) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="kitchen_status" value="served">
                                        <button type="submit" class="w-full py-2 rounded-xl bg-yellow-500 hover:bg-yellow-400 text-slate-900 text-xs font-extrabold transition">
                                            <i class="fas fa-check-double mr-1"></i> Mark Served
                                        </button>
                                    </form>
                                @endif
                            @endif

                            <a href="{{ route('orders.kitchen.print', $ticket) }}" target="_blank"
                               class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-600 text-xs font-semibold">
                                <i class="fas fa-print"></i> KOT
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-8 text-center text-slate-400 text-sm">
                <i class="fas fa-check-circle text-emerald-400 text-2xl mb-2 block"></i>
                No active POS kitchen tickets in this queue.
            </div>
        @endif
    </div>

    <!-- Online Order Tickets -->
    <div>
        <h2 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-3 flex items-center gap-2">
            <i class="fas fa-globe"></i> Online Order Tickets ({{ $onlineTickets->count() }})
        </h2>

        @if($onlineTickets->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($onlineTickets as $ot)
                    @php
                        $os = $ot->order_status ?? 'pending';
                        $itemsList = \App\Models\OrderItem::with('product')->where('online_order_id', $ot->id)->get();
                    @endphp
                    <div class="bg-slate-800 rounded-2xl border border-emerald-500/40 shadow-xl flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="px-4 py-3 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                                <div>
                                    <div class="font-extrabold text-white text-sm">{{ $ot->order_number }}</div>
                                    <div class="text-[11px] text-slate-400">
                                        {{ $ot->customer_name }} &bull; {{ ucfirst(str_replace('_', ' ', $ot->order_type)) }}
                                        &bull; {{ $ot->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-500/20 text-emerald-300">
                                    {{ $os }}
                                </span>
                            </div>

                            <ul class="p-4 space-y-2 text-sm">
                                @forelse($itemsList as $item)
                                    <li class="flex items-center justify-between border-b border-slate-700/70 pb-1.5 last:border-0">
                                        <span class="text-white font-semibold">{{ $item->product->name ?? 'Item' }}</span>
                                        <span class="px-2 py-0.5 rounded bg-slate-900 text-amber-300 font-bold text-xs">
                                            &times;{{ $item->quantity }}
                                        </span>
                                    </li>
                                @empty
                                    <li class="text-xs text-slate-400">Total: Rs {{ number_format($ot->total_amount, 0) }}</li>
                                @endforelse
                            </ul>
                        </div>

                        <div class="px-4 py-3 bg-slate-900/70 border-t border-slate-700 flex gap-2">
                            @if(auth()->user()->hasPermission('kds.manage'))
                                @if(in_array($os, ['pending', 'confirmed']))
                                    <form method="POST" action="{{ route('kds.online.status', $ot) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="order_status" value="preparing">
                                        <button type="submit" class="w-full py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold">Start Preparing</button>
                                    </form>
                                @elseif($os === 'preparing')
                                    <form method="POST" action="{{ route('kds.online.status', $ot) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="order_status" value="ready">
                                        <button type="submit" class="w-full py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold">Mark Ready</button>
                                    </form>
                                @elseif($os === 'ready')
                                    <form method="POST" action="{{ route('kds.online.status', $ot) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="order_status" value="completed">
                                        <button type="submit" class="w-full py-2 rounded-xl bg-yellow-500 hover:bg-yellow-400 text-slate-900 text-xs font-extrabold">Complete</button>
                                    </form>
                                @endif
                            @endif

                            <a href="{{ route('cafe.admin.kitchen.print', $ot->id) }}" target="_blank"
                               class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-600 text-xs font-semibold">
                                <i class="fas fa-print"></i> KOT
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-8 text-center text-slate-400 text-sm">
                No active online kitchen tickets right now.
            </div>
        @endif
    </div>
</div>

<script>
    let kdsPaused = false;
    let kdsSeconds = 15;

    function toggleKdsRefresh() {
        kdsPaused = !kdsPaused;
        const btn = document.getElementById('kdsAutoRefreshBtn');
        if (btn) {
            btn.classList.toggle('border-red-400', kdsPaused);
        }
    }

    setInterval(function () {
        if (kdsPaused) return;
        kdsSeconds--;
        const cd = document.getElementById('kdsCountdown');
        if (cd) cd.textContent = kdsSeconds;
        if (kdsSeconds <= 0) {
            window.location.reload();
        }
    }, 1000);
</script>
@endsection
