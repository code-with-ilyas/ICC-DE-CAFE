@extends('layouts.auth')

@section('page_title', 'Cashier Shifts & Z-Report')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Header -->
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow"
                     style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-cash-register text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Cashier Shifts &amp; Cash Drawer Z-Report</h1>
                    <p class="text-slate-400 text-xs sm:text-sm">Open counter shifts, reconcile cash vs digital sales, deduct shift expenses &amp; print Z-Reports.</p>
                </div>
            </div>

            @if($activeShift)
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-extrabold uppercase tracking-wider bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Shift #{{ $activeShift->id }} Open ({{ $activeShift->user_name }})
                </span>
            @else
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-extrabold uppercase tracking-wider bg-amber-400/15 text-amber-300 border border-amber-400/30">
                    No Active Shift
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/15 border-l-4 border-red-500 text-red-300 p-4 rounded-xl text-sm">{{ session('error') }}</div>
    @endif

    @if($activeShift && $liveSummary)
        <!-- Active Shift Dashboard + Close Form -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6 space-y-5">
                <div class="flex items-center justify-between border-b border-slate-700 pb-3">
                    <div>
                        <h2 class="text-lg font-bold text-white">Live Active Shift #{{ $activeShift->id }}</h2>
                        <p class="text-xs text-slate-400">Opened {{ $activeShift->opened_at->format('d M Y, h:i A') }} by {{ $activeShift->user_name }}</p>
                    </div>
                    <a href="{{ route('shifts.report', $activeShift) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-900 text-amber-300 border border-amber-400/30 hover:bg-slate-700 transition">
                        <i class="fas fa-print mr-1"></i> Live Z-Preview
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="bg-slate-900 border border-slate-700 rounded-xl p-3.5">
                        <div class="text-[11px] text-slate-400">Opening Float</div>
                        <div class="text-lg font-extrabold text-white mt-0.5">{{ $currency }} {{ number_format($activeShift->opening_float, 2) }}</div>
                    </div>
                    <div class="bg-slate-900 border border-slate-700 rounded-xl p-3.5">
                        <div class="text-[11px] text-slate-400">Cash Sales ({{ $liveSummary['orders_count'] }} orders)</div>
                        <div class="text-lg font-extrabold text-emerald-400 mt-0.5">{{ $currency }} {{ number_format($liveSummary['cash_sales_total'], 2) }}</div>
                    </div>
                    <div class="bg-slate-900 border border-slate-700 rounded-xl p-3.5">
                        <div class="text-[11px] text-slate-400">Card / Digital Sales</div>
                        <div class="text-lg font-extrabold text-sky-400 mt-0.5">{{ $currency }} {{ number_format($liveSummary['digital_sales_total'], 2) }}</div>
                    </div>
                    <div class="bg-slate-900 border border-slate-700 rounded-xl p-3.5">
                        <div class="text-[11px] text-slate-400">Gross Shift Sales</div>
                        <div class="text-lg font-extrabold text-amber-300 mt-0.5">{{ $currency }} {{ number_format($liveSummary['gross_sales_total'], 2) }}</div>
                    </div>
                    <div class="bg-slate-900 border border-slate-700 rounded-xl p-3.5">
                        <div class="text-[11px] text-slate-400">Shift Day Expenses</div>
                        <div class="text-lg font-extrabold text-red-400 mt-0.5">- {{ $currency }} {{ number_format($liveSummary['expenses_total'], 2) }}</div>
                    </div>
                    <div class="bg-slate-900 border border-amber-400/40 rounded-xl p-3.5">
                        <div class="text-[11px] text-amber-300 font-semibold">Expected Cash in Drawer</div>
                        <div class="text-lg font-extrabold text-amber-400 mt-0.5">{{ $currency }} {{ number_format($liveSummary['expected_cash'], 2) }}</div>
                    </div>
                </div>

                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Payment Method Breakdown</div>
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2 text-center text-xs">
                        @foreach($liveSummary['by_method'] as $mName => $mTotal)
                            <div class="bg-slate-900 border border-slate-700 rounded-lg p-2">
                                <div class="text-[10px] uppercase text-slate-400 font-bold">{{ $mName }}</div>
                                <div class="font-bold text-white mt-0.5">{{ number_format($mTotal, 0) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if(auth()->user()->hasPermission('shifts.manage'))
                <div class="lg:col-span-5 bg-slate-800 rounded-2xl shadow-xl border border-amber-400/35 p-6">
                    <h3 class="text-lg font-bold text-white mb-1 flex items-center gap-2">
                        <i class="fas fa-lock text-amber-400"></i> Close Shift &amp; Count Drawer
                    </h3>
                    <p class="text-xs text-slate-400 mb-4">Count physical cash in drawer to calculate variance before closing.</p>

                    <form method="POST" action="{{ route('shifts.close', $activeShift) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                                Actual Counted Cash ({{ $currency }}) *
                            </label>
                            <input type="number" step="0.01" min="0" name="actual_cash" id="actualCashInput" required
                                   value="{{ round($liveSummary['expected_cash'], 2) }}"
                                   class="t-input w-full px-4 py-2.5 rounded-xl text-sm font-bold">
                        </div>

                        <div class="bg-slate-900 border border-slate-700 rounded-xl p-3.5 flex items-center justify-between text-xs">
                            <span class="text-slate-400">Live Over / Short Variance:</span>
                            <span id="liveVarianceText" class="font-extrabold text-emerald-400">{{ $currency }} 0.00 (Balanced)</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Closing Notes</label>
                            <textarea name="notes" rows="2" placeholder="Optional handover or cash note..."
                                      class="t-input w-full px-3.5 py-2 rounded-xl text-sm">{{ $activeShift->notes }}</textarea>
                        </div>

                        <button type="submit"
                                onclick="return confirm('Close active Shift #{{ $activeShift->id }} and finalize Z-Report?')"
                                class="w-full py-3 rounded-xl font-extrabold text-sm shadow-lg transition hover:brightness-105"
                                style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                            <i class="fas fa-file-invoice-dollar mr-1.5"></i> Close Shift &amp; Generate Z-Report
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @elseif(auth()->user()->hasPermission('shifts.manage'))
        <!-- Open New Shift Card -->
        <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6 max-w-xl">
            <h2 class="text-lg font-bold text-white mb-1 flex items-center gap-2">
                <i class="fas fa-unlock text-emerald-400"></i> Open New Cashier Shift
            </h2>
            <p class="text-xs text-slate-400 mb-4">Enter starting cash drawer float to track all POS orders during this shift.</p>

            <form method="POST" action="{{ route('shifts.open') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Opening Cash Float ({{ $currency }}) *</label>
                    <input type="number" step="0.01" min="0" name="opening_float" required value="0"
                           class="t-input w-full px-4 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Shift Notes</label>
                    <input type="text" name="notes" placeholder="Morning / Evening counter shift..."
                           class="t-input w-full px-4 py-2.5 rounded-xl text-sm">
                </div>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl font-extrabold text-sm shadow-lg transition hover:brightness-105"
                        style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-play mr-1.5"></i> Start Shift
                </button>
            </form>
        </div>
    @endif

    <!-- Shifts History Table -->
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
        <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
            <h2 class="text-base font-bold text-white">Shift Closing History (Z-Reports)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-300">
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Shift #</th>
                        <th class="px-4 py-3 text-left">Cashier</th>
                        <th class="px-4 py-3 text-left">Opened / Closed</th>
                        <th class="px-4 py-3 text-right">Float</th>
                        <th class="px-4 py-3 text-right">Cash Sales</th>
                        <th class="px-4 py-3 text-right">Digital</th>
                        <th class="px-4 py-3 text-right">Variance</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Z-Report</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($shifts as $s)
                        <tr class="hover:bg-slate-700/40 transition">
                            <td class="px-4 py-3 font-bold text-white">#{{ $s->id }}</td>
                            <td class="px-4 py-3">{{ $s->user_name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-400">
                                <div>In: {{ $s->opened_at->format('d M, h:i A') }}</div>
                                <div>Out: {{ $s->closed_at ? $s->closed_at->format('d M, h:i A') : 'Active' }}</div>
                            </td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($s->opening_float, 0) }}</td>
                            <td class="px-4 py-3 text-right font-mono text-emerald-400">{{ number_format($s->cash_sales_total, 0) }}</td>
                            <td class="px-4 py-3 text-right font-mono text-sky-400">{{ number_format($s->digital_sales_total, 0) }}</td>
                            <td class="px-4 py-3 text-right font-mono font-bold {{ ($s->variance ?? 0) < 0 ? 'text-red-400' : 'text-emerald-400' }}">
                                {{ $s->variance !== null ? (($s->variance >= 0 ? '+' : '') . number_format($s->variance, 2)) : '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $s->status === 'open' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-700 text-slate-300' }}">
                                    {{ $s->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('shifts.report', $s) }}"
                                   class="px-3 py-1 bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-400/30 rounded-lg text-xs font-semibold transition">
                                    <i class="fas fa-print mr-1"></i> Z-Slip
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center text-slate-400">No shifts recorded yet. Open your first cashier shift above.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-700">{{ $shifts->links() }}</div>
    </div>
</div>

@if($activeShift && $liveSummary)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const expected = {{ (float) $liveSummary['expected_cash'] }};
        const cur = @json($currency);
        const inp = document.getElementById('actualCashInput');
        const out = document.getElementById('liveVarianceText');
        if (!inp || !out) return;

        inp.addEventListener('input', function () {
            const actual = parseFloat(this.value) || 0;
            const diff = actual - expected;
            const sign = diff > 0 ? '+' : '';
            const label = Math.abs(diff) < 0.01 ? '(Balanced)' : (diff > 0 ? '(Over)' : '(Short)');
            out.textContent = cur + ' ' + sign + diff.toFixed(2) + ' ' + label;
            out.className = 'font-extrabold ' + (diff < -0.01 ? 'text-red-400' : 'text-emerald-400');
        });
    });
</script>
@endif
@endsection
