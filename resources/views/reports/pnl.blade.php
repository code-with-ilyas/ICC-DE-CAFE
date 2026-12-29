@extends('layouts.auth')

@section('page_title', 'Profit & Loss (P&L) Analytics')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Header & Export Controls -->
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow"
                     style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-chart-pie text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Profit &amp; Loss (P&amp;L) Financial Analytics</h1>
                    <p class="text-slate-400 text-xs sm:text-sm">
                        Period: <strong class="text-amber-300">{{ $range['from_date'] }}</strong> to <strong class="text-amber-300">{{ $range['to_date'] }}</strong>
                        &bull; Live POS + Online Revenue vs Purchases &amp; Expenses
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 no-print">
                @if(auth()->user()->hasPermission('finance.export'))
                    <a href="{{ route('reports.pnl.export', request()->query()) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white transition flex items-center gap-1.5">
                        <i class="fas fa-file-csv"></i> Export CSV
                    </a>
                @endif
                <button type="button" onclick="window.print()"
                        class="px-4 py-2 rounded-xl text-xs font-extrabold transition shadow flex items-center gap-1.5"
                        style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-print"></i> Print Statement
                </button>
            </div>
        </div>

        <!-- Filter Presets & Date Range -->
        <form method="GET" action="{{ route('reports.pnl') }}" class="mt-5 pt-4 border-t border-slate-700 flex flex-wrap items-end gap-3 no-print">
            <div class="flex flex-wrap gap-1.5">
                @foreach([
                    'today' => 'Today',
                    'last_7_days' => '7 Days',
                    'this_month' => 'This Month',
                    'last_month' => 'Last Month',
                    'this_year' => 'This Year',
                ] as $pKey => $pLabel)
                    <button type="submit" name="preset" value="{{ $pKey }}"
                            class="px-3 py-2 rounded-xl text-xs font-bold transition {{ ($range['preset'] ?? '') === $pKey ? 'bg-yellow-500 text-slate-900' : 'bg-slate-900 text-slate-300 border border-slate-700 hover:border-amber-400/40' }}">
                        {{ $pLabel }}
                    </button>
                @endforeach
            </div>

            <div class="flex items-end gap-2 ml-auto flex-wrap">
                <div>
                    <label class="block text-[10px] uppercase tracking-wider text-slate-400 mb-1">From</label>
                    <input type="date" name="from_date" value="{{ $range['from_date'] }}" class="t-input px-3 py-1.5 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-wider text-slate-400 mb-1">To</label>
                    <input type="date" name="to_date" value="{{ $range['to_date'] }}" class="t-input px-3 py-1.5 rounded-xl text-xs">
                </div>
                <button type="submit" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-xs">
                    Apply Range
                </button>
            </div>
        </form>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-slate-800 rounded-2xl border border-emerald-500/30 p-5 shadow-xl">
            <div class="text-xs text-slate-400 uppercase font-bold tracking-wider">Total Gross Revenue</div>
            <div class="text-2xl font-black text-emerald-400 mt-1">{{ $currency }} {{ number_format($pnl['totalRevenue'], 0) }}</div>
            <div class="text-xs text-slate-400 mt-2">
                POS: {{ number_format($pnl['posCount']) }} ({{ $currency }} {{ number_format($pnl['posRevenue'], 0) }}) &bull;
                Online: {{ number_format($pnl['onlineCount']) }}
            </div>
        </div>

        <div class="bg-slate-800 rounded-2xl border border-red-500/30 p-5 shadow-xl">
            <div class="text-xs text-slate-400 uppercase font-bold tracking-wider">Total Outflows &amp; Costs</div>
            <div class="text-2xl font-black text-red-400 mt-1">{{ $currency }} {{ number_format($pnl['totalCost'], 0) }}</div>
            <div class="text-xs text-slate-400 mt-2">
                Purchases: {{ $currency }} {{ number_format($pnl['purchasesNet'] + $pnl['stockPurchasesTotal'], 0) }} &bull;
                Expenses: {{ $currency }} {{ number_format($pnl['expensesTotal'], 0) }}
            </div>
        </div>

        <div class="bg-slate-800 rounded-2xl border {{ $pnl['netProfit'] >= 0 ? 'border-amber-400/50' : 'border-red-500/60' }} p-5 shadow-xl">
            <div class="text-xs text-amber-300 uppercase font-bold tracking-wider">Net Profit / Loss</div>
            <div class="text-2xl font-black {{ $pnl['netProfit'] >= 0 ? 'text-amber-400' : 'text-red-400' }} mt-1">
                {{ $pnl['netProfit'] >= 0 ? '+' : '' }}{{ $currency }} {{ number_format($pnl['netProfit'], 0) }}
            </div>
            <div class="text-xs text-slate-300 mt-2 font-semibold">
                Net Margin: <span class="{{ $pnl['profitMargin'] >= 0 ? 'text-emerald-400' : 'text-red-400' }}">{{ $pnl['profitMargin'] }}%</span>
            </div>
        </div>

        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-5 shadow-xl">
            <div class="text-xs text-slate-400 uppercase font-bold tracking-wider">Discounts &amp; Unpaid Dues</div>
            <div class="text-2xl font-black text-white mt-1">{{ $currency }} {{ number_format($pnl['posDiscount'], 0) }}</div>
            <div class="text-xs text-slate-400 mt-2">
                POS Credit Due: <span class="text-amber-300 font-semibold">{{ $currency }} {{ number_format($pnl['creditDue'], 0) }}</span> &bull;
                PO Due: <span class="text-red-400 font-semibold">{{ $currency }} {{ number_format($pnl['purchasesDue'], 0) }}</span>
            </div>
        </div>
    </div>

    <!-- Chart + Statement Breakdown -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Daily Revenue vs Outflows Chart -->
        <div class="xl:col-span-7 bg-slate-800 rounded-2xl border border-slate-700 p-6 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-bar text-amber-400"></i> Daily Revenue vs Costs
                </h2>
            </div>
            @if(count($pnl['chartLabels']) > 0)
                <div class="h-72">
                    <canvas id="pnlChart"></canvas>
                </div>
            @else
                <div class="h-64 flex items-center justify-center text-slate-400 text-xs">
                    Select a range of up to 60 days to view daily Revenue vs Cost bars.
                </div>
            @endif
        </div>

        <!-- Financial Breakdown Ledger -->
        <div class="xl:col-span-5 bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
                <h2 class="text-base font-bold text-white">Income &amp; Cost Breakdown</h2>
            </div>
            <div class="p-6 space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-slate-700">
                    <span class="text-slate-300">Counter POS Sales ({{ number_format($pnl['posCount']) }})</span>
                    <span class="font-bold text-emerald-400">{{ $currency }} {{ number_format($pnl['posRevenue'], 2) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-700">
                    <span class="text-slate-300">Online Orders Sales ({{ number_format($pnl['onlineCount']) }})</span>
                    <span class="font-bold text-emerald-400">{{ $currency }} {{ number_format($pnl['onlineRevenue'], 2) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-700">
                    <span class="text-slate-400">Tax &amp; Service Collected</span>
                    <span class="font-semibold text-white">{{ $currency }} {{ number_format($pnl['posTax'] + $pnl['posService'], 2) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-700">
                    <span class="text-slate-300">Purchase Orders (Net)</span>
                    <span class="font-bold text-red-400">- {{ $currency }} {{ number_format($pnl['purchasesNet'], 2) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-700">
                    <span class="text-slate-300">Raw Stock Purchases</span>
                    <span class="font-bold text-red-400">- {{ $currency }} {{ number_format($pnl['stockPurchasesTotal'], 2) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-700">
                    <span class="text-slate-300">Operating Expenses</span>
                    <span class="font-bold text-red-400">- {{ $currency }} {{ number_format($pnl['expensesTotal'], 2) }}</span>
                </div>
                <div class="flex justify-between pt-2 text-base">
                    <span class="font-extrabold text-white">NET PROFIT / LOSS</span>
                    <span class="font-black {{ $pnl['netProfit'] >= 0 ? 'text-amber-400' : 'text-red-400' }}">
                        {{ $currency }} {{ number_format($pnl['netProfit'], 2) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products + Top Expenses + Payment Mix -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
                <h2 class="text-base font-bold text-white">Top 10 Revenue Generating Menu Items</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-slate-300">
                    <thead class="bg-slate-900 text-[11px] uppercase text-yellow-500">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Product</th>
                            <th class="px-4 py-3 text-right">Qty Sold</th>
                            <th class="px-4 py-3 text-right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @forelse($pnl['topProducts'] as $idx => $tp)
                            <tr class="hover:bg-slate-700/40">
                                <td class="px-4 py-2.5 text-slate-400">{{ $idx + 1 }}</td>
                                <td class="px-4 py-2.5 font-semibold text-white">{{ $tp->name }}</td>
                                <td class="px-4 py-2.5 text-right font-mono">{{ number_format($tp->qty_sold, 0) }}</td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold text-amber-400">{{ $currency }} {{ number_format($tp->revenue, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">No item sales in this range.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
                <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
                    <h2 class="text-base font-bold text-white">Payment Methods Mix</h2>
                </div>
                <div class="p-4 space-y-2.5 text-sm">
                    @forelse($pnl['byPayment'] as $pm)
                        <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-slate-900 border border-slate-700">
                            <span class="uppercase text-xs font-bold text-amber-300">{{ $pm->method }} ({{ $pm->cnt }})</span>
                            <span class="font-bold text-white">{{ $currency }} {{ number_format($pm->total, 0) }}</span>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 text-center py-4">No POS transactions in this period.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
                <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
                    <h2 class="text-base font-bold text-white">Top Expense Categories</h2>
                </div>
                <div class="p-4 space-y-2 text-sm">
                    @forelse($pnl['topExpenses'] as $ex)
                        <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-slate-900 border border-slate-700">
                            <span class="text-slate-200 font-semibold truncate">{{ $ex->name }} ({{ $ex->entries }})</span>
                            <span class="font-bold text-red-400 shrink-0">{{ $currency }} {{ number_format($ex->total, 0) }}</span>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 text-center py-4">No expenses recorded in this period.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@if(count($pnl['chartLabels']) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('pnlChart');
        if (!ctx) return;
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($pnl['chartLabels']),
                datasets: [
                    {
                        label: 'Revenue ({{ $currency }})',
                        data: @json($pnl['chartRevenue']),
                        backgroundColor: 'rgba(16, 185, 129, 0.78)',
                        borderRadius: 6
                    },
                    {
                        label: 'Costs ({{ $currency }})',
                        data: @json($pnl['chartOutflow']),
                        backgroundColor: 'rgba(239, 68, 68, 0.75)',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#CBD5E1' } } },
                scales: {
                    x: { ticks: { color: '#94A3B8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { ticks: { color: '#94A3B8' }, grid: { color: 'rgba(255,255,255,0.06)' } }
                }
            }
        });
    });
</script>
@endif
@endsection
