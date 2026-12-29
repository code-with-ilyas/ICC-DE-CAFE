@extends('layouts.auth')

@section('page_title', \App\Models\CafeSetting::brandName() . ' — Executive Dashboard')

@section('content')
@php
    $currency = \App\Models\CafeSetting::get('currency_symbol', 'Rs');
    $brandName = \App\Models\CafeSetting::brandName();
    $u = auth()->user();
    $hourNow = now()->hour;
    $greeting = $hourNow < 12 ? 'Good Morning' : ($hourNow < 17 ? 'Good Afternoon' : 'Good Evening');
    $salesDelta = round((float) ($salesChange ?? 0), 1);
    $ordersDelta = round((float) ($ordersChange ?? 0), 1);
@endphp

<div class="container mx-auto px-2 sm:px-4 py-3 space-y-6">

    <!-- Executive Header Bar -->
    <div class="bg-slate-800 rounded-2xl border border-slate-700 p-5 sm:p-6 shadow-xl">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg shrink-0"
                     style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                            {{ $greeting }}, {{ $u?->name ?? 'Admin' }}
                        </h1>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Live Sync
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">
                        {{ $brandName }} Command Center &bull; Business Window:
                        <span class="text-slate-200 font-semibold">{{ $businessDayStartTime ?? '01:00 AM' }} – {{ $businessDayEndTime ?? '01:00 AM' }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($u && $u->hasPermission('orders.create'))
                    <a href="{{ route('orders.create') }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-extrabold transition shadow flex items-center gap-2 text-decoration-none hover:brightness-105"
                       style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                        <i class="fas fa-plus"></i> New POS Order
                    </a>
                @endif
                @if($u && $u->hasAnyPermission(['finance.pnl', 'reports.sales_summary']))
                    <a href="{{ route('reports.pnl') }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-slate-900 hover:bg-slate-700 text-amber-300 border border-slate-700 transition flex items-center gap-2 text-decoration-none">
                        <i class="fas fa-scale-balanced"></i> Profit &amp; Loss
                    </a>
                @endif
                <button type="button" onclick="location.reload()"
                        class="px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-slate-900 hover:bg-slate-700 text-slate-200 border border-slate-700 transition flex items-center gap-1.5">
                    <i class="fas fa-rotate-right text-amber-400"></i> Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- Primary 4 Executive KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Today's Revenue -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-5 shadow-lg hover:border-amber-400/40 transition">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Today's Revenue</span>
                    <div class="text-2xl sm:text-3xl font-black text-white mt-1.5 tracking-tight">
                        {{ $currency }} {{ number_format($todaySales ?? 0, 0) }}
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-400/15 border border-amber-400/30 flex items-center justify-center text-amber-400">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-700/80 flex items-center justify-between text-xs">
                <span class="font-bold {{ $salesDelta >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                    <i class="fas {{ $salesDelta >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} mr-1"></i>
                    {{ $salesDelta >= 0 ? '+' : '' }}{{ $salesDelta }}% vs yesterday
                </span>
                <span class="text-slate-400 font-semibold">{{ number_format($todayOrders ?? 0) }} orders</span>
            </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-5 shadow-lg hover:border-emerald-400/40 transition">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ now()->format('F') }} Revenue</span>
                    <div class="text-2xl sm:text-3xl font-black text-emerald-400 mt-1.5 tracking-tight">
                        {{ $currency }} {{ number_format($monthlySales ?? 0, 0) }}
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-700/80 flex items-center justify-between text-xs">
                <span class="text-slate-300 font-semibold">{{ number_format($monthlyOrders ?? 0) }} monthly orders</span>
                <span class="text-amber-300 font-semibold">Avg {{ $currency }} {{ number_format($todayAvgOrderValue ?? 0, 0) }}</span>
            </div>
        </div>

        <!-- All-Time Sales & Orders -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-5 shadow-lg hover:border-amber-400/40 transition">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Cumulative Sales</span>
                    <div class="text-2xl sm:text-3xl font-black text-amber-300 mt-1.5 tracking-tight">
                        {{ $currency }} {{ number_format($totalSalesOverall ?? 0, 0) }}
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-400/15 border border-amber-400/30 flex items-center justify-center text-amber-300">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-700/80 flex items-center justify-between text-xs">
                <span class="text-slate-300 font-semibold">{{ number_format($totalOrders ?? 0) }} total orders</span>
                <span class="text-slate-400 font-semibold">Avg {{ $currency }} {{ number_format($avgOrderValue ?? 0, 0) }}</span>
            </div>
        </div>

        <!-- Menu & Inventory Health -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-5 shadow-lg hover:border-emerald-400/40 transition">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Inventory Valuation</span>
                    <div class="text-2xl sm:text-3xl font-black text-white mt-1.5 tracking-tight">
                        {{ $currency }} {{ number_format($stockValue ?? 0, 0) }}
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-900 border border-slate-600 flex items-center justify-center text-amber-400">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-700/80 flex items-center justify-between text-xs">
                <span class="text-slate-300 font-semibold">{{ $totalProducts ?? 0 }} items / {{ $totalCategories ?? 0 }} cats</span>
                <span class="font-bold {{ ($lowStockCount ?? 0) > 0 ? 'text-red-400' : 'text-emerald-400' }}">
                    {{ $lowStockCount ?? 0 }} low stock
                </span>
            </div>
        </div>
    </div>

    <!-- Live Operations Quick Status Strip -->
    @if(isset($opsAlerts))
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('shifts.index') }}" class="bg-slate-800 rounded-2xl border border-slate-700 hover:border-amber-400/50 p-4 flex items-center justify-between transition text-decoration-none shadow">
            <div class="min-w-0 pr-2">
                <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Cashier Shift</div>
                <div class="text-sm font-bold truncate mt-0.5 {{ $opsAlerts['active_shift'] ? 'text-emerald-400' : 'text-amber-300' }}">
                    {{ $opsAlerts['active_shift'] ? 'Shift #' . $opsAlerts['active_shift']->id . ' Open' : 'Open a Shift' }}
                </div>
            </div>
            <div class="w-9 h-9 rounded-xl bg-slate-900 border border-slate-700 flex items-center justify-center text-amber-400 shrink-0">
                <i class="fas fa-cash-register text-sm"></i>
            </div>
        </a>

        <a href="{{ route('kds.index') }}" class="bg-slate-800 rounded-2xl border border-slate-700 hover:border-amber-400/50 p-4 flex items-center justify-between transition text-decoration-none shadow">
            <div>
                <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Kitchen Queue (KDS)</div>
                <div class="text-sm font-bold text-white mt-0.5">{{ $opsAlerts['kds_active'] }} Active Tickets</div>
            </div>
            <div class="w-9 h-9 rounded-xl bg-slate-900 border border-slate-700 flex items-center justify-center text-sky-400 shrink-0">
                <i class="fas fa-fire-burner text-sm"></i>
            </div>
        </a>

        <a href="{{ route('cafe.admin.orders') }}" class="bg-slate-800 rounded-2xl border border-slate-700 hover:border-amber-400/50 p-4 flex items-center justify-between transition text-decoration-none shadow">
            <div>
                <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Online Orders</div>
                <div class="text-sm font-bold mt-0.5 {{ $opsAlerts['online_pending'] > 0 ? 'text-amber-300' : 'text-emerald-400' }}">
                    {{ $opsAlerts['online_pending'] }} Pending Confirmation
                </div>
            </div>
            <div class="w-9 h-9 rounded-xl bg-slate-900 border border-slate-700 flex items-center justify-center text-emerald-400 shrink-0">
                <i class="fas fa-bag-shopping text-sm"></i>
            </div>
        </a>

        <a href="{{ route('admin.backups.index') }}" class="bg-slate-800 rounded-2xl border border-slate-700 hover:border-amber-400/50 p-4 flex items-center justify-between transition text-decoration-none shadow">
            <div class="min-w-0 pr-2">
                <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Latest SQL Backup</div>
                <div class="text-sm font-bold text-white truncate mt-0.5">
                    {{ $opsAlerts['last_backup_at'] ?? 'Create First Backup' }}
                </div>
            </div>
            <div class="w-9 h-9 rounded-xl bg-slate-900 border border-slate-700 flex items-center justify-center text-amber-400 shrink-0">
                <i class="fas fa-database text-sm"></i>
            </div>
        </a>
    </div>
    @endif

    <!-- Primary Charts Row: 7-Day Trend (8 cols) + Category Share (4 cols) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white">7-Day Revenue &amp; Order Volume</h2>
                    <p class="text-xs text-slate-400">Daily counter revenue alongside total orders processed</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-400/15 text-amber-300 border border-amber-400/30">
                    Weekly Pulse
                </span>
            </div>
            <div class="p-5 h-72">
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>

        <div class="xl:col-span-4 bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
                <h2 class="text-base font-bold text-white">Category Revenue Share</h2>
                <p class="text-xs text-slate-400">Distribution across active menu categories</p>
            </div>
            <div class="p-5 h-72">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Secondary Charts Row: Hourly Peak Hours + 6-Month Trajectory -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <div class="xl:col-span-6 bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
                <h2 class="text-base font-bold text-white">Hourly Sales Distribution</h2>
                <p class="text-xs text-slate-400">Peak rush hours across the cafe floor</p>
            </div>
            <div class="p-5 h-64">
                <canvas id="hourlySalesChart"></canvas>
            </div>
        </div>

        <div class="xl:col-span-6 bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
                <h2 class="text-base font-bold text-white">6-Month Revenue Trajectory</h2>
                <p class="text-xs text-slate-400">Month-over-month revenue momentum</p>
            </div>
            <div class="p-5 h-64">
                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 30-Day Revenue Curve -->
    <div class="bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
        <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-white">30-Day Revenue Overview</h2>
                <p class="text-xs text-slate-400">Rolling daily sales trajectory over the past month</p>
            </div>
            <a href="{{ route('reports.sales_summary') }}" class="text-xs font-semibold text-amber-300 hover:underline">
                Full Sales Summary <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="p-5 h-60">
            <canvas id="thirtyDayChart"></canvas>
        </div>
    </div>

    <!-- Operational Insights Grid: Top Items, Recent Orders, Stock Alerts, Top Guests -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Best Selling Products -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fas fa-trophy text-amber-400"></i> Top Selling Products
                </h2>
                <a href="{{ route('products.index') }}" class="text-xs text-amber-300 hover:underline">Menu</a>
            </div>
            <div class="p-4 space-y-2.5">
                @php
                    $maxBestQty = max(1, (int) collect($bestSelling ?? [])->max(fn($x) => (int) ($x->total_qty ?? $x->quantity ?? 0)));
                @endphp
                @forelse($bestSelling ?? [] as $index => $item)
                    @php
                        $qty = (int) ($item->total_qty ?? $item->quantity ?? 0);
                        $pct = round(($qty / $maxBestQty) * 100);
                    @endphp
                    <div class="p-3 rounded-xl bg-slate-900 border border-slate-700/80">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-bold text-white">
                                <span class="text-amber-400 mr-1.5">#{{ $index + 1 }}</span>
                                {{ $item->product->name ?? $item->name ?? 'Product' }}
                            </span>
                            <span class="font-extrabold text-amber-300">{{ number_format($qty) }} sold</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ $pct }}%; background: linear-gradient(90deg, #EAB308, #FDE047);"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">No product sales recorded yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent POS Orders -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fas fa-receipt text-amber-400"></i> Recent Counter Orders
                </h2>
                <a href="{{ route('orders.index') }}" class="text-xs text-amber-300 hover:underline">All Orders</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-slate-300">
                    <thead class="bg-slate-900/70 text-[10px] uppercase text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Order</th>
                            <th class="px-4 py-2.5 text-left">Guest / Table</th>
                            <th class="px-4 py-2.5 text-right">Amount</th>
                            <th class="px-4 py-2.5 text-center">Print</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @forelse($recentOrders ?? [] as $ro)
                            <tr class="hover:bg-slate-700/30">
                                <td class="px-4 py-2.5 font-bold text-white">
                                    #{{ $ro->id }}
                                    <div class="text-[10px] text-slate-400 font-normal">{{ $ro->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-4 py-2.5">
                                    <div class="font-semibold text-slate-200">{{ $ro->customer_name }}</div>
                                    <div class="text-[10px] text-slate-400">
                                        {{ $ro->table_number ? 'Table ' . $ro->table_number : 'Counter' }}
                                        &bull; {{ strtoupper($ro->payment_method ?? 'cash') }}
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold text-amber-300">
                                    {{ $currency }} {{ number_format($ro->total_amount, 0) }}
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <a href="{{ route('orders.print', $ro->id) }}" target="_blank"
                                       class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-600 text-amber-300 hover:border-amber-400 text-[11px]">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">No recent orders.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fas fa-triangle-exclamation text-red-400"></i> Low Stock Watchlist
                </h2>
                <a href="{{ route('stocks.index', ['stock_level' => 'low']) }}" class="text-xs text-amber-300 hover:underline">Manage Stocks</a>
            </div>
            <div class="p-4 space-y-2.5">
                @forelse($lowStocks ?? [] as $stock)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-red-500/30 text-xs">
                        <div>
                            <div class="font-bold text-white">{{ $stock->name }}</div>
                            <div class="text-[11px] text-slate-400">Unit: {{ $stock->unit ?? 'pcs' }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-red-500/20 text-red-300 font-bold">
                            {{ method_exists($stock, 'displayQuantity') ? $stock->displayQuantity() : number_format($stock->quantity ?? 0) . ' ' . ($stock->unit ?? '') }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-emerald-400 font-semibold">
                        <i class="fas fa-check-circle mr-1"></i> All kitchen stock levels are healthy.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Top Guests -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fas fa-users text-emerald-400"></i> Top Frequent Guests
                </h2>
                @if(Route::has('customers.index'))
                    <a href="{{ route('customers.index') }}" class="text-xs text-amber-300 hover:underline">Customer CRM</a>
                @endif
            </div>
            <div class="p-4 space-y-2.5">
                @forelse($topCustomers ?? [] as $tc)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-slate-700 text-xs">
                        <div>
                            <div class="font-bold text-white">{{ $tc->customer_name }}</div>
                            <div class="text-[11px] text-slate-400">{{ number_format($tc->order_count) }} orders placed</div>
                        </div>
                        <span class="font-mono font-bold text-emerald-400">{{ $currency }} {{ number_format($tc->total_spent, 0) }}</span>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">No customer data yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const CUR = @json($currency);
        const chartData = {
            salesDates: @json($salesDates ?? []),
            salesAmounts: @json($salesAmounts ?? []),
            salesOrderCounts: @json($salesOrderCounts ?? []),
            hours: @json($hours ?? []),
            hourlyAmounts: @json($hourlyAmounts ?? []),
            monthlyLabels: @json($monthlyLabels ?? []),
            monthlyValues: @json($monthlyValues ?? []),
            categoryNames: @json($categoryNames ?? []),
            categoryTotals: @json($categoryTotals ?? []),
            dailyDates: @json($dailyDates ?? []),
            dailyAmounts: @json($dailyAmounts ?? [])
        };

        const tickColor = '#97ADA5';
        const gridColor = 'rgba(234, 179, 8, 0.08)';
        const tooltipConfig = {
            backgroundColor: '#07100D',
            titleColor: '#FDE047',
            bodyColor: '#E2E8F0',
            borderColor: 'rgba(234, 179, 8, 0.3)',
            borderWidth: 1,
            padding: 12,
            cornerRadius: 10
        };

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: {
                    labels: { color: tickColor, font: { size: 11, weight: '600' }, usePointStyle: true }
                },
                tooltip: tooltipConfig
            },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: tickColor, font: { size: 10 } } },
                y: {
                    grid: { color: gridColor },
                    beginAtZero: true,
                    ticks: {
                        color: tickColor,
                        font: { size: 10 },
                        callback: v => v >= 1000 ? CUR + ' ' + (v / 1000).toFixed(1) + 'k' : CUR + ' ' + v
                    }
                }
            }
        };

        // 1. 7-Day Revenue & Orders
        if (chartData.salesDates.length) {
            const ctx1 = document.getElementById('dailySalesChart').getContext('2d');
            const g1 = ctx1.createLinearGradient(0, 0, 0, 260);
            g1.addColorStop(0, 'rgba(234, 179, 8, 0.30)');
            g1.addColorStop(1, 'rgba(234, 179, 8, 0.0)');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: chartData.salesDates,
                    datasets: [
                        {
                            label: 'Revenue (' + CUR + ')',
                            data: chartData.salesAmounts,
                            backgroundColor: g1,
                            borderColor: '#EAB308',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.38,
                            pointRadius: 4,
                            pointBackgroundColor: '#FDE047'
                        },
                        {
                            label: 'Orders',
                            data: chartData.salesOrderCounts,
                            borderColor: '#10B981',
                            borderWidth: 2,
                            borderDash: [6, 4],
                            tension: 0.38,
                            fill: false,
                            pointRadius: 3,
                            pointBackgroundColor: '#10B981',
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    ...commonOptions,
                    scales: {
                        ...commonOptions.scales,
                        y1: {
                            position: 'right',
                            beginAtZero: true,
                            grid: { drawOnChartArea: false },
                            ticks: { color: tickColor, font: { size: 10 } }
                        }
                    }
                }
            });
        }

        // 2. Category Breakdown Doughnut
        if (chartData.categoryNames.length) {
            const palette = ['#EAB308', '#10B981', '#FDE047', '#059669', '#D97706', '#34D399', '#F59E0B', '#047857'];
            new Chart(document.getElementById('categoryChart'), {
                type: 'doughnut',
                data: {
                    labels: chartData.categoryNames,
                    datasets: [{
                        data: chartData.categoryTotals,
                        backgroundColor: palette.slice(0, chartData.categoryNames.length).map(c => c + 'CC'),
                        borderColor: '#0B1613',
                        borderWidth: 2,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: tickColor, font: { size: 10 }, padding: 12, usePointStyle: true }
                        },
                        tooltip: tooltipConfig
                    }
                }
            });
        }

        // 3. Hourly Sales
        if (chartData.hours.length) {
            const ctx2 = document.getElementById('hourlySalesChart').getContext('2d');
            const g2 = ctx2.createLinearGradient(0, 0, 0, 220);
            g2.addColorStop(0, 'rgba(16, 185, 129, 0.28)');
            g2.addColorStop(1, 'rgba(16, 185, 129, 0.0)');
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: chartData.hours,
                    datasets: [{
                        label: 'Hourly Sales (' + CUR + ')',
                        data: chartData.hourlyAmounts,
                        backgroundColor: g2,
                        borderColor: '#10B981',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3
                    }]
                },
                options: {
                    ...commonOptions,
                    scales: {
                        x: { ...commonOptions.scales.x, ticks: { ...commonOptions.scales.x.ticks, maxTicksLimit: 12 } },
                        y: commonOptions.scales.y
                    }
                }
            });
        }

        // 4. 6-Month Bar Trajectory
        if (chartData.monthlyLabels.length) {
            new Chart(document.getElementById('monthlyTrendChart'), {
                type: 'bar',
                data: {
                    labels: chartData.monthlyLabels,
                    datasets: [{
                        label: 'Monthly Revenue (' + CUR + ')',
                        data: chartData.monthlyValues,
                        backgroundColor: 'rgba(234, 179, 8, 0.72)',
                        hoverBackgroundColor: '#FDE047',
                        borderRadius: 8,
                        barPercentage: 0.55
                    }]
                },
                options: {
                    ...commonOptions,
                    plugins: { ...commonOptions.plugins, legend: { display: false } }
                }
            });
        }

        // 5. 30-Day Revenue Curve
        if (chartData.dailyDates.length) {
            const ctx5 = document.getElementById('thirtyDayChart').getContext('2d');
            const g5 = ctx5.createLinearGradient(0, 0, 0, 200);
            g5.addColorStop(0, 'rgba(234, 179, 8, 0.24)');
            g5.addColorStop(1, 'rgba(234, 179, 8, 0.0)');
            new Chart(ctx5, {
                type: 'line',
                data: {
                    labels: chartData.dailyDates,
                    datasets: [{
                        label: 'Daily Revenue (' + CUR + ')',
                        data: chartData.dailyAmounts,
                        backgroundColor: g5,
                        borderColor: '#EAB308',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 2.5,
                        pointBackgroundColor: '#FDE047'
                    }]
                },
                options: {
                    ...commonOptions,
                    plugins: { ...commonOptions.plugins, legend: { display: false } },
                    scales: {
                        x: { ...commonOptions.scales.x, ticks: { ...commonOptions.scales.x.ticks, maxTicksLimit: 15 } },
                        y: commonOptions.scales.y
                    }
                }
            });
        }
    });
</script>
@endsection
