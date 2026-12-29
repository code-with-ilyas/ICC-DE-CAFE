@extends('layouts.auth')

@section('content')
<div class="container mx-auto px-4 py-6 space-y-6">

    {{-- Modern Header Section - Charcoal Theme --}}
    <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center">
                        <i class="fas fa-boxes text-slate-900 text-xl"></i>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold text-white">Stock Management</h1>
                </div>
                <p class="text-slate-400 text-sm mt-1">Monitor and manage your inventory efficiently</p>
            </div>
            <div class="flex gap-3">
                <button onclick="window.print()" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 rounded-lg transition-all duration-200 text-sm font-semibold flex items-center gap-2 shadow-md hover:shadow-lg">
                    <i class="fas fa-print"></i> Export Report
                </button>
                <button onclick="location.reload()" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition text-sm font-semibold flex items-center gap-2">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>
    </div>

    {{-- KPI CARDS - Charcoal & Yellow Theme --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        {{-- Total Stocks Card --}}
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700 rounded-xl hover:border-yellow-500 hover:shadow-lg transition-all duration-300">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center shadow-md">
                        <i class="fas fa-boxes text-slate-900 text-lg"></i>
                    </div>
                    <span class="text-xs text-yellow-500 font-semibold bg-yellow-500/20 px-2 py-1 rounded-full">Total</span>
                </div>
                <h3 class="text-2xl font-bold text-white">{{ $stocks->count() }}</h3>
                <p class="text-xs text-slate-400 mt-1">Inventory Items</p>
            </div>
        </div>

        {{-- Low Stocks Card --}}
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-red-700 rounded-xl hover:border-red-500 hover:shadow-lg transition-all duration-300">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-red-500 flex items-center justify-center shadow-md">
                        <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                    </div>
                    <span class="text-xs text-red-500 font-semibold bg-red-500/20 px-2 py-1 rounded-full">Alert</span>
                </div>
                <h3 class="text-2xl font-bold text-white">{{ $lowStocks->count() }}</h3>
                <p class="text-xs text-slate-400 mt-1">Low Stock Items</p>
            </div>
        </div>

        {{-- Inventory Value Card --}}
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700 rounded-xl hover:border-yellow-500 hover:shadow-lg transition-all duration-300">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center shadow-md">
                        <i class="fas fa-rupee-sign text-slate-900 text-lg"></i>
                    </div>
                    <span class="text-xs text-yellow-500 font-semibold bg-yellow-500/20 px-2 py-1 rounded-full">Value</span>
                </div>
                <h3 class="text-2xl font-bold text-white">Rs {{ number_format($stocks->sum('price'), 0) }}</h3>
                <p class="text-xs text-slate-400 mt-1">Total Asset Value</p>
            </div>
        </div>

        {{-- Stock Health Card --}}
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700 rounded-xl hover:border-yellow-500 hover:shadow-lg transition-all duration-300">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center shadow-md">
                        <i class="fas fa-chart-line text-slate-900 text-lg"></i>
                    </div>
                    <span class="text-xs text-yellow-500 font-semibold bg-yellow-500/20 px-2 py-1 rounded-full">Health</span>
                </div>
                <h3 class="text-2xl font-bold text-white">{{ $stocks->count() > 0 ? round(($stocks->count() - $lowStocks->count()) / $stocks->count() * 100) : 0 }}%</h3>
                <p class="text-xs text-slate-400 mt-1">Healthy Stock Rate</p>
                <div class="mt-2 w-full bg-slate-700 rounded-full h-1.5">
                    <div class="bg-yellow-500 h-1.5 rounded-full" style="width: {{ $stocks->count() > 0 ? round(($stocks->count() - $lowStocks->count()) / $stocks->count() * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Low Stock Alerts Section --}}
    <div class="bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-slate-700">
        <div class="bg-red-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-white text-xl font-bold flex items-center gap-2">
                        <i class="fas fa-bell"></i>
                        <span>Low Stock Alerts</span>
                    </h2>
                    <p class="text-red-200 text-sm mt-1">Items requiring immediate attention</p>
                </div>
                <div class="bg-white/20 rounded-lg px-3 py-1">
                    <span class="text-white text-xs font-semibold">{{ $lowStocks->count() }} Critical</span>
                </div>
            </div>
        </div>
        <div class="p-6">
            @if($lowStocks->isEmpty())
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-circle text-green-500 text-4xl"></i>
                </div>
                <p class="text-slate-300 text-lg">All stocks are at healthy levels!</p>
                <p class="text-slate-500 text-sm mt-1">No low stock alerts at the moment</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-red-500/20 border-b-2 border-red-600">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-red-400 uppercase tracking-wider">
                                <i class="fas fa-box mr-1"></i> Stock Item
                            </th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-red-400 uppercase tracking-wider">
                                <i class="fas fa-chart-line mr-1"></i> Remaining Qty
                            </th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-red-400 uppercase tracking-wider">
                                <i class="fas fa-ruler mr-1"></i> Unit
                            </th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-red-400 uppercase tracking-wider">
                                <i class="fas fa-chart-simple mr-1"></i> Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @foreach($lowStocks as $stock)
                        <tr class="hover:bg-slate-700/50 transition-colors duration-200">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                                    <span class="font-medium text-white">{{ $stock->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-24 bg-slate-700 rounded-full h-2">
                                        <div class="bg-red-500 h-2 rounded-full" style="width: {{ min(100, ($stock->quantity / 100) * 100) }}%"></div>
                                    </div>
                                    <span class="font-bold text-red-500">{{ $stock->displayQuantity() }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-slate-400">{{ $stock->unit }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs font-semibold">
                                    <i class="fas fa-exclamation-circle text-xs"></i> Critical
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Top 5 Used Ingredients Chart --}}
    <div class="bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-slate-700">
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-slate-900 text-xl font-bold flex items-center gap-2">
                        <i class="fas fa-chart-line"></i>
                        <span>Top 5 Used Ingredients</span>
                    </h2>
                    <p class="text-slate-800 text-sm mt-1">Most consumed ingredients in last 30 days</p>
                </div>
                <div class="bg-slate-900/20 rounded-lg px-3 py-1">
                    <span class="text-slate-900 text-xs font-semibold">Last 30 Days</span>
                </div>
            </div>
        </div>
        <div class="p-6">
            <canvas id="topUsedChart" class="w-full h-80"></canvas>
        </div>
    </div>

    {{-- All Stocks Table --}}
    <div class="bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-slate-700">
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-slate-900 text-xl font-bold flex items-center gap-2">
                        <i class="fas fa-database"></i>
                        <span>All Stocks Inventory</span>
                    </h2>
                    <p class="text-slate-800 text-sm mt-1">Complete inventory list with current quantities</p>
                </div>
                <div class="flex gap-2">
                    <div class="relative">
                        <input type="text" id="searchStock" placeholder="Search stocks..." class="px-4 py-2 rounded-lg text-sm bg-slate-700 text-white placeholder-slate-400 border border-slate-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                        <i class="fas fa-search absolute right-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm" id="stocksTable">
                <thead class="bg-slate-900 border-b-2 border-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <i class="fas fa-hashtag mr-1"></i> S.NO
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <i class="fas fa-tag mr-1"></i> Name
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <i class="fas fa-cubes mr-1"></i> Available Quantity
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <i class="fas fa-ruler mr-1"></i> Unit
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <i class="fas fa-tag mr-1"></i> Price per Unit
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <i class="fas fa-chart-simple mr-1"></i> Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700" id="stocksTableBody">
                    @foreach($stocks as $stock)
                    <tr class="hover:bg-slate-700/50 transition-colors duration-200 {{ $lowStocks->contains($stock) ? 'bg-red-500/10' : '' }}" data-stock-name="{{ strtolower($stock->name) }}">
                        <td class="px-4 py-3 text-slate-400">{{ $stock->id }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-yellow-500/20 flex items-center justify-center">
                                    <i class="fas fa-box text-yellow-500 text-xs"></i>
                                </div>
                                <span class="font-medium text-white">{{ $stock->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($lowStocks->contains($stock))
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-20 bg-slate-700 rounded-full h-1.5">
                                    <div class="bg-red-500 h-1.5 rounded-full" style="width: {{ min(100, ($stock->quantity / 100) * 100) }}%"></div>
                                </div>
                                <span class="font-bold text-red-500">{{ $stock->displayQuantity() }}</span>
                            </div>
                            @else
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-20 bg-slate-700 rounded-full h-1.5">
                                    <div class="bg-green-500 h-1.5 rounded-full" style="width: {{ min(100, ($stock->quantity / 100) * 100) }}%"></div>
                                </div>
                                <span class="font-medium text-slate-300">{{ $stock->displayQuantity() }}</span>
                            </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-slate-400">{{ $stock->unit }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-yellow-500">
                            Rs {{ $stock->price ? number_format($stock->price, 2) : '-' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($lowStocks->contains($stock))
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs font-semibold">
                                <i class="fas fa-exclamation-triangle text-[10px]"></i> Low Stock
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-green-500/20 text-green-400 text-xs font-semibold">
                                <i class="fas fa-check-circle text-[10px]"></i> Healthy
                            </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 bg-slate-900 border-t border-slate-700">
            <div class="flex items-center justify-between text-xs text-slate-500">
                <div>
                    <i class="fas fa-chart-simple mr-1"></i> Showing {{ $stocks->count() }} items
                </div>
                <div>
                    Last updated: {{ now()->format('d M Y, h:i A') }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@php
$topUsedJson = $topUsed->map(fn($d) => [
'label' => $d->stock->name,
'used' => $d->used
])->toJson();
@endphp

<script>
    // Chart.js configuration with Charcoal/Yellow theme
    const topUsedData = JSON.parse('{!! $topUsedJson !!}');
    const labels = topUsedData.map(i => i.label);
    const data = topUsedData.map(i => i.used);

    const ctx = document.getElementById('topUsedChart').getContext('2d');
    
    // Gradient colors for bars - Yellow theme
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(253, 224, 71, 0.8)');
    gradient.addColorStop(1, 'rgba(234, 179, 8, 0.8)');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Quantity Used (in grams)',
                data: data,
                backgroundColor: gradient,
                borderColor: 'rgba(234, 179, 8, 1)',
                borderWidth: 2,
                borderRadius: 8,
                barPercentage: 0.7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: { size: 12 },
                        color: '#cbd5e1'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return `Used: ${context.raw.toLocaleString()}g`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Quantity Used (grams)',
                        font: { size: 12, weight: 'bold' },
                        color: '#94a3b8'
                    },
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: {
                        color: '#94a3b8',
                        callback: function(value) {
                            return value.toLocaleString() + 'g';
                        }
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Ingredients',
                        font: { size: 12, weight: 'bold' },
                        color: '#94a3b8'
                    },
                    grid: { display: false },
                    ticks: {
                        color: '#cbd5e1'
                    }
                }
            }
        }
    });
    
    // Search functionality
    document.getElementById('searchStock')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#stocksTableBody tr');
        
        rows.forEach(row => {
            const stockName = row.getAttribute('data-stock-name') || '';
            if (stockName.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Hide sidebar when printing
    (function() {
        var beforePrint = function() {
            var sidebarElements = document.querySelectorAll('.sidebar, aside, nav, .navbar, .main-sidebar, .side-nav, .side-menu, .layout-sidebar, [class*="sidebar"], [class*="side-"]');
            sidebarElements.forEach(function(el) {
                if (el && !el.querySelector('.container')) {
                    el.style.display = 'none';
                    el.setAttribute('data-print-hidden', 'true');
                }
            });
        };
        
        var afterPrint = function() {
            var hiddenElements = document.querySelectorAll('[data-print-hidden="true"]');
            hiddenElements.forEach(function(el) {
                el.style.display = '';
                el.removeAttribute('data-print-hidden');
            });
        };
        
        window.onbeforeprint = beforePrint;
        window.onafterprint = afterPrint;
    })();
</script>

<style>
    /* Custom scrollbar */
    .overflow-x-auto::-webkit-scrollbar {
        height: 6px;
    }
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 10px;
    }
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #fef08a;
        border-radius: 10px;
    }
    
    /* PDF/Print Styles - Hides sidebar completely */
    @media print {
        .sidebar, aside, nav, .navbar, .main-sidebar, .side-nav, .side-menu, .layout-sidebar, .auth-sidebar,
        [class*="sidebar"], [class*="side-menu"], [class*="side-nav"], [class*="layout-sidebar"],
        .bg-slate-800, .bg-slate-900, .fixed, .fixed.left-0, .fixed.inset-y-0, .w-64, .w-72, .w-80,
        button:not(.print-button), .flex.gap-3, .relative, #searchStock, .fa-search, .no-print {
            display: none !important;
            visibility: hidden !important;
            width: 0 !important;
            height: 0 !important;
            overflow: hidden !important;
            position: absolute !important;
            left: -9999px !important;
            top: -9999px !important;
        }
        
        body, .container, .mx-auto, .px-4, .py-6, .space-y-6, .main-content, .content-wrapper {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 10px !important;
            left: 0 !important;
            right: 0 !important;
            position: relative !important;
        }
        
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }
        
        .bg-gradient-to-r, .bg-gradient-to-br {
            background: white !important;
            background-image: none !important;
        }
        
        .text-white, .text-slate-900, .text-slate-800, .text-gray-800, .text-gray-700, .text-yellow-500 {
            color: black !important;
        }
        
        .shadow-xl, .shadow-lg, .shadow-md {
            box-shadow: none !important;
        }
        
        .rounded-xl, .rounded-2xl {
            border: 1px solid #ddd !important;
        }
        
        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }
        
        th, td {
            border: 1px solid #ddd !important;
            padding: 8px !important;
        }
        
        canvas {
            max-width: 100% !important;
            height: auto !important;
        }
        
        .overflow-x-auto {
            overflow: visible !important;
        }
        
        .bg-slate-700, .bg-cyan-600, .bg-yellow-500 {
            display: none !important;
        }
    }
</style>
@endsection