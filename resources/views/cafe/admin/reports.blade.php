@extends('layouts.auth')

@section('title', 'Sales Reports - Completed Orders')

@section('content')

<div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl border border-slate-700 p-6 mb-6">
    <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wider text-yellow-500 bg-yellow-500/20 rounded-full mb-3">
        REPORTING CENTER
    </span>

    <div class="flex items-center gap-3 mb-2">
        <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center">
            <i class="fas fa-chart-line text-slate-900 text-xl"></i>
        </div>
        <h1 class="text-3xl font-extrabold text-white tracking-tight">
            Online Orders Sales Reports
        </h1>
    </div>

    <p class="text-slate-400 text-sm">
        Monitor sales trends, revenue growth, and order performance.
    </p>
</div>

<div class="py-6 md:py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Info Alert --}}
        <div class="bg-slate-800 border-l-4 border-yellow-500 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <i class="fas fa-info-circle text-yellow-500 mr-3"></i>
                <p class="text-sm text-yellow-500">
                    <strong>Note:</strong> This report shows only <strong>COMPLETED ORDERS</strong> (orders that have been printed and moved to reports).
                </p>
            </div>
        </div>
        
        {{-- Filter Form --}}
        <div class="bg-slate-800 rounded-xl shadow-md p-4 md:p-6 mb-8 border border-slate-700">
            <form method="GET" action="{{ route('cafe.admin.reports') }}" class="flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Period</label>
                    <select name="period" id="period" class="rounded-lg border-slate-600 bg-slate-700 text-white px-3 py-2 focus:ring-2 focus:ring-yellow-500">
                        <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="yesterday" {{ $period == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                        <option value="this_week" {{ $period == 'this_week' ? 'selected' : '' }}>This Week</option>
                        <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>This Month</option>
                        <option value="this_year" {{ $period == 'this_year' ? 'selected' : '' }}>This Year</option>
                        <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Custom Range</option>
                    </select>
                </div>
                
                <div id="customDateRange" class="flex gap-4 {{ $period == 'custom' ? '' : 'hidden' }}">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border-slate-600 bg-slate-700 text-white px-3 py-2 focus:ring-2 focus:ring-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border-slate-600 bg-slate-700 text-white px-3 py-2 focus:ring-2 focus:ring-yellow-500">
                    </div>
                </div>
                
                <div>
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-slate-900 font-semibold px-6 py-2 rounded-lg transition shadow-md">
                        Generate Report
                    </button>
                </div>
                
                <div>
                    <a href="{{ route('cafe.admin.export.report', request()->all()) }}" class="bg-yellow-500 hover:bg-yellow-600 text-slate-900 font-semibold px-6 py-2 rounded-lg transition shadow-md inline-block">
                        📥 Export PDF
                    </a>
                </div>
            </form>
        </div>
        
        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-slate-800 rounded-xl shadow-md p-5 border border-slate-700 hover:border-yellow-500 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm">Total Completed Orders</p>
                        <p class="text-2xl font-bold text-white">{{ $stats['total_orders'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-500/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-yellow-500 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-slate-800 rounded-xl shadow-md p-5 border border-slate-700 hover:border-yellow-500 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm">Total Revenue</p>
                        <p class="text-2xl font-bold text-yellow-500">Rs {{ number_format($stats['total_revenue'], 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-500/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-rupee-sign text-yellow-500 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-slate-800 rounded-xl shadow-md p-5 border border-slate-700 hover:border-yellow-500 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm">Average Order Value</p>
                        <p class="text-2xl font-bold text-yellow-500">Rs {{ number_format($stats['average_order_value'], 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-500/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-chart-line text-yellow-500 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-slate-800 rounded-xl shadow-md p-5 border border-slate-700 hover:border-yellow-500 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm">Items Sold</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['total_items_sold']) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-500/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-box-open text-yellow-500 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            {{-- Daily Sales Chart --}}
            <div class="bg-slate-800 rounded-xl shadow-md p-5 border border-slate-700">
                <h3 class="font-semibold text-white mb-4">Daily Sales Trend (Completed Orders)</h3>
                <canvas id="salesChart" class="w-full h-64"></canvas>
            </div>
            
            {{-- Payment Methods Chart --}}
            <div class="bg-slate-800 rounded-xl shadow-md p-5 border border-slate-700">
                <h3 class="font-semibold text-white mb-4">Payment Methods</h3>
                <canvas id="paymentChart" class="w-full h-64"></canvas>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            {{-- Order Type Chart --}}
            <div class="bg-slate-800 rounded-xl shadow-md p-5 border border-slate-700">
                <h3 class="font-semibold text-white mb-4">Order Types (Completed)</h3>
                <canvas id="orderTypeChart" class="w-full h-64"></canvas>
            </div>
            
            {{-- Status Breakdown --}}
            <div class="bg-slate-800 rounded-xl shadow-md p-5 border border-slate-700">
                <h3 class="font-semibold text-white mb-4">Order Status Distribution</h3>
                <canvas id="statusChart" class="w-full h-64"></canvas>
            </div>
        </div>
        
        {{-- Top Product --}}
        @if($stats['top_product'])
        <div class="bg-slate-800 rounded-xl shadow-md p-5 mb-8 border border-slate-700">
            <h3 class="font-semibold text-white mb-2">🏆 Top Selling Product (Completed Orders)</h3>
            <div class="flex items-center gap-4">
                <div class="text-4xl">🏆</div>
                <div>
                    <p class="text-xl font-bold text-yellow-500">{{ $stats['top_product'] }}</p>
                    <p class="text-slate-400">{{ number_format($stats['top_product_quantity']) }} units sold</p>
                </div>
            </div>
        </div>
        @endif
        
        {{-- Daily Sales Table --}}
        <div class="bg-slate-800 rounded-xl shadow-md overflow-hidden border border-slate-700">
            <div class="px-5 py-4 border-b border-slate-700">
                <h3 class="font-semibold text-white">Daily Sales Breakdown (Completed Orders)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-700">
                    <thead class="bg-slate-900">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-400 uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-400 uppercase">Orders</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-400 uppercase">Revenue</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-400 uppercase">Avg Order</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @forelse($dailySales as $day)
                        <tr class="hover:bg-slate-700/50 transition">
                            <td class="px-4 py-3 text-sm text-slate-300">{{ \Carbon\Carbon::parse($day->date)->format('D, M d, Y') }}</td>
                            <td class="px-4 py-3 text-sm text-white">{{ $day->count }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-yellow-500">Rs {{ number_format($day->total, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-slate-300">Rs {{ number_format($day->total / $day->count, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">No completed orders found for this period</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Period toggle
        const periodSelect = document.getElementById('period');
        const customDateRange = document.getElementById('customDateRange');
        
        periodSelect.addEventListener('change', function() {
            if (this.value === 'custom') {
                customDateRange.classList.remove('hidden');
            } else {
                customDateRange.classList.add('hidden');
            }
        });
        
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: {!! $chartLabels !!},
                datasets: [{
                    label: 'Revenue from Completed Orders (Rs)',
                    data: {!! $chartData !!},
                    borderColor: 'rgb(234, 179, 8)',
                    backgroundColor: 'rgba(234, 179, 8, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: '#cbd5e1' }
                    }
                },
                scales: {
                    y: {
                        ticks: { color: '#cbd5e1' },
                        grid: { color: '#334155' }
                    },
                    x: {
                        ticks: { color: '#cbd5e1' },
                        grid: { color: '#334155' }
                    }
                }
            }
        });
        
        // Payment Chart
        const paymentCtx = document.getElementById('paymentChart').getContext('2d');
        new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Cash', 'Card', 'Online'],
                datasets: [{
                    data: [{{ $stats['payment_breakdown']['cash'] }}, {{ $stats['payment_breakdown']['card'] }}, {{ $stats['payment_breakdown']['online'] }}],
                    backgroundColor: ['#10B981', '#3B82F6', '#8B5CF6']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#cbd5e1' }
                    }
                }
            }
        });
        
        // Order Type Chart
        const typeCtx = document.getElementById('orderTypeChart').getContext('2d');
        new Chart(typeCtx, {
            type: 'bar',
            data: {
                labels: ['Dine In', 'Takeaway', 'Delivery'],
                datasets: [{
                    label: 'Number of Completed Orders',
                    data: [{{ $stats['order_type_breakdown']['dine_in'] }}, {{ $stats['order_type_breakdown']['takeaway'] }}, {{ $stats['order_type_breakdown']['delivery'] }}],
                    backgroundColor: ['#F59E0B', '#10B981', '#EF4444']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: '#cbd5e1' }
                    }
                },
                scales: {
                    y: {
                        ticks: { color: '#cbd5e1' },
                        grid: { color: '#334155' }
                    },
                    x: {
                        ticks: { color: '#cbd5e1' },
                        grid: { color: '#334155' }
                    }
                }
            }
        });
        
        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: ['Pending', 'Confirmed', 'Preparing', 'Ready', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [
                        {{ $stats['status_breakdown']['pending'] }},
                        {{ $stats['status_breakdown']['confirmed'] }},
                        {{ $stats['status_breakdown']['preparing'] }},
                        {{ $stats['status_breakdown']['ready'] }},
                        {{ $stats['status_breakdown']['completed'] }},
                        {{ $stats['status_breakdown']['cancelled'] }}
                    ],
                    backgroundColor: ['#FBBF24', '#60A5FA', '#A78BFA', '#34D399', '#6B7280', '#EF4444']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#cbd5e1' }
                    }
                }
            }
        });
    });
</script>

<style>
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb {
        background: #eab308;
        border-radius: 10px;
    }
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
</style>
@endsection