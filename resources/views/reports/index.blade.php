@extends('layouts.auth')

@section('content')
<div class="min-h-screen bg-white-900 py-6 px-4">
    <div class="max-w-7xl mx-auto">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl p-5 mb-6 border border-slate-700">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-yellow-500 flex items-center justify-center text-slate-900 text-lg">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">Sales Reports</h2>
                    <p class="text-slate-400 text-xs">Track your sales performance and financial metrics</p>
                </div>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-slate-800 rounded-xl shadow-md p-4 text-center border border-slate-700 hover:border-yellow-500 transition-all">
                <div class="text-yellow-500 text-2xl mb-1">💰</div>
                <h6 class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Total Sale</h6>
                <h4 class="text-yellow-500 font-bold text-xl mt-1">Rs {{ number_format($totalSalesOverall ?? 0, 2) }}</h4>
            </div>
            <div class="bg-slate-800 rounded-xl shadow-md p-4 text-center border border-slate-700 hover:border-red-500 transition-all">
                <div class="text-red-500 text-2xl mb-1">💸</div>
                <h6 class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Total Expenses</h6>
                <h4 class="text-red-500 font-bold text-xl mt-1">Rs {{ number_format($expenseTotal ?? 0, 2) }}</h4>
            </div>
            <div class="bg-slate-800 rounded-xl shadow-md p-4 text-center border border-slate-700 hover:border-green-500 transition-all">
                <div class="text-green-500 text-2xl mb-1">✅</div>
                <h6 class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Cash in Hand</h6>
                <h4 class="text-green-500 font-bold text-xl mt-1">Rs {{ number_format($netTotal ?? 0, 2) }}</h4>
            </div>
        </div>

        {{-- Discount Summary --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            @foreach(['overall' => 'Total', 'today' => 'Today', 'yesterday' => 'Yesterday', 'last_7_days' => 'Last 7 Days'] as $key => $label)
            <div class="bg-slate-800 rounded-lg shadow p-2.5 text-center border border-slate-700 hover:border-red-500 transition-all">
                <h6 class="text-slate-400 text-[10px] uppercase tracking-wider font-semibold">{{ $label }} Discount</h6>
                <p class="text-red-500 font-bold text-sm mt-0.5">Rs {{ number_format($discounts[$key] ?? 0, 2) }}</p>
            </div>
            @endforeach
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            @foreach(['this_month' => 'This Month', 'last_month' => 'Last Month', 'this_year' => 'This Year', 'last_year' => 'Last Year'] as $key => $label)
            <div class="bg-slate-800 rounded-lg shadow p-2.5 text-center border border-slate-700 hover:border-red-500 transition-all">
                <h6 class="text-slate-400 text-[10px] uppercase tracking-wider font-semibold">{{ $label }} Discount</h6>
                <p class="text-red-500 font-bold text-sm mt-0.5">Rs {{ number_format($discounts[$key] ?? 0, 2) }}</p>
            </div>
            @endforeach
        </div>

        {{-- Sales Summary --}}
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
            @foreach(['today' => 'Daily', 'yesterday' => 'Yesterday', 'last_7_days' => 'Last 7 Days', 'this_month' => 'Monthly', 'last_month' => 'Last Month', 'this_year' => 'This Year'] as $key => $label)
            <div class="bg-slate-800 rounded-lg shadow p-2.5 text-center border border-slate-700 hover:border-yellow-500 transition-all">
                <h6 class="text-slate-400 text-[10px] uppercase tracking-wider font-semibold">{{ $label }} Sale</h6>
                <p class="text-yellow-500 font-bold text-sm mt-0.5">Rs {{ number_format($sales[$key] ?? 0, 0) }}</p>
            </div>
            @endforeach
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
            @foreach(['last_year' => 'Last Year', 'current_financial_year' => 'Current FY', 'last_financial_year' => 'Last FY'] as $key => $label)
            <div class="bg-slate-800 rounded-lg shadow p-2.5 text-center border border-slate-700 hover:border-yellow-500 transition-all">
                <h6 class="text-slate-400 text-[10px] uppercase tracking-wider font-semibold">{{ $label }} Sale</h6>
                <p class="text-yellow-500 font-bold text-sm mt-0.5">Rs {{ number_format($sales[$key] ?? 0, 0) }}</p>
            </div>
            @endforeach
        </div>

        {{-- Date Filter --}}
        <div class="bg-slate-800 rounded-xl shadow p-4 mb-6 border border-slate-700">
            <h5 class="text-white font-semibold text-sm mb-3">📅 Filter by Date Range</h5>
            <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-slate-400 text-xs mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $startDate) }}"
                        class="w-full border border-slate-600 bg-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div>
                    <label class="block text-slate-400 text-xs mb-1">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $endDate) }}"
                        class="w-full border border-slate-600 bg-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div class="flex items-end">
                    <button class="w-full bg-yellow-500 hover:bg-yellow-600 text-slate-900 px-4 py-2 rounded-lg font-medium text-sm transition-all">
                        Apply Filter
                    </button>
                </div>
            </form>
        </div>

        {{-- Orders Table - COMPACTED --}}
        @if($orders->count())
        <div class="bg-slate-800 rounded-xl shadow p-4 border border-slate-700 overflow-x-auto">
            <h5 class="text-white font-semibold text-sm mb-3">📋 Orders ({{ $orders->total() }})</h5>

            <table class="w-full text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-900">
                        <th class="px-2 py-2 text-left text-yellow-500 font-semibold rounded-tl-lg">#</th>
                        <th class="px-2 py-2 text-left text-yellow-500 font-semibold">Customer</th>
                        <th class="px-2 py-2 text-left text-yellow-500 font-semibold">Table</th>
                        <th class="px-2 py-2 text-left text-yellow-500 font-semibold">Items</th>
                        <th class="px-2 py-2 text-left text-yellow-500 font-semibold">Qty</th>
                        <th class="px-2 py-2 text-left text-yellow-500 font-semibold">Discount</th>
                        <th class="px-2 py-2 text-left text-yellow-500 font-semibold">Total</th>
                        <th class="px-2 py-2 text-center text-yellow-500 font-semibold rounded-tr-lg">Action</th>
                    </tr>
                </thead>
                <tbody class="text-slate-300 divide-y divide-slate-700">
                    @foreach($orders as $order)
                    <tr class="hover:bg-slate-700/50 transition-colors">
                        <td class="px-2 py-2 font-mono text-yellow-500 text-xs">#{{ $order->id }}</td>
                        <td class="px-2 py-2 text-white text-xs max-w-[80px] truncate">{{ $order->customer_name ?? 'N/A' }}</td>
                        <td class="px-2 py-2 text-xs">{{ $order->table_number ?? 'N/A' }}</td>
                        <td class="px-2 py-2">
                            @php $items = $order->items->pluck('product.name')->implode(', '); @endphp
                            <span class="text-xs text-yellow-500" title="{{ $items }}">{{ Str::limit($items, 20) }}</span>
                        </td>
                        <td class="px-2 py-2">
                            @php $qty = $order->items->pluck('quantity')->implode(', '); @endphp
                            <span class="text-xs text-yellow-500">{{ Str::limit($qty, 15) }}</span>
                        </td>
                        <td class="px-2 py-2 text-red-400 text-xs">Rs {{ number_format($order->total_discount ?? 0, 2) }}</td>
                        <td class="px-2 py-2 font-bold text-yellow-500 text-xs">Rs {{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-2 py-2 text-center">
                            <a href="{{ route('orders.print', $order) }}" target="_blank"
                                class="inline-flex items-center px-2 py-1 text-[10px] font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded transition-all">
                                <i class="fas fa-receipt mr-1"></i> Print
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex flex-wrap items-center justify-between gap-2 mt-3">
                <div class="text-slate-400 text-[11px]">
                    Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }}
                </div>
                <div class="text-xs">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection