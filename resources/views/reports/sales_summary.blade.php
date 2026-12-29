@extends('layouts.auth')

@section('content')
<div class="container mx-auto mt-6 px-2">

    {{-- Professional Header Section --}}
    <div class="mb-6">
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-xl shadow-lg p-5 border border-slate-700">
            <div class="flex justify-between items-center">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center">
                            <i class="fas fa-chart-line text-slate-900 text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Category Wise Sale Report</h2>
                    </div>
                    <p class="text-slate-400 text-sm">Track your sales performance by category and product</p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold text-yellow-500">{{ $overallProductSales->sum('total_quantity') ?? 0 }}</div>
                    <div class="text-xs text-slate-400">Total Items Sold</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Business Day Info --}}
    <div class="mb-4 p-3 bg-blue-500/10 border-l-4 border-blue-500 text-blue-400 rounded-lg shadow-sm no-print">
        <div class="flex items-center gap-2">
            <span class="text-lg">🕐</span>
            <div>
                <strong class="font-semibold">Business Day:</strong>
                <span class="text-sm">Orders from 02:00 AM to 02:00 AM are counted as the same day</span>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex flex-wrap gap-3 mb-4 no-print">
        <a href="{{ route('reports.sales_summary_pdf', array_merge(request()->query(), ['view' => 'gridView'])) }}"
            id="downloadPdfBtn"
            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
            <i class="fas fa-file-pdf mr-2"></i> Download PDF
        </a>
        
        <button onclick="printReport()"
            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
            <i class="fas fa-print mr-2"></i> Print Report
        </button>
    </div>

    {{-- YEAR / MONTH / CUSTOM DATE RANGE FILTER --}}
    <form method="GET" class="bg-slate-800 rounded-lg shadow-md p-4 mb-6 border border-slate-700 no-print" id="filterForm">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-400 mb-1">YEAR</label>
                <select name="year" id="yearSelect"
                    class="w-full px-3 py-2 text-sm text-white bg-slate-700 border border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    <option value="" class="text-slate-300">All Years</option>
                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" class="text-white" {{ request('year') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                    @endfor
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-400 mb-1">MONTH</label>
                <select name="month" id="monthSelect"
                    class="w-full px-3 py-2 text-sm text-white bg-slate-700 border border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    <option value="" class="text-slate-300">All Months</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" class="text-white" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="sm:col-span-3">
                <label class="block text-xs font-semibold text-slate-400 mb-1">START DATE</label>
                <input type="date" name="start_date" id="startDate"
                    class="w-full px-3 py-2 text-sm text-white bg-slate-700 border border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                    value="{{ request('start_date') }}">
            </div>

            <div class="sm:col-span-3">
                <label class="block text-xs font-semibold text-slate-400 mb-1">END DATE</label>
                <input type="date" name="end_date" id="endDate"
                    class="w-full px-3 py-2 text-sm text-white bg-slate-700 border border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                    value="{{ request('end_date') }}">
            </div>

            <div class="sm:col-span-2 flex items-end gap-2">
                <button type="submit"
                    class="flex-1 px-3 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 text-sm font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                    🔍 Apply
                </button>
                <button type="button" id="resetBtn"
                    class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-white text-sm font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                    🔄 Reset
                </button>
            </div>
        </div>
    </form>

    {{-- Display active filter info --}}
    @if(request('start_date') && request('end_date'))
    <div class="mb-5 p-3 bg-yellow-500/10 border-l-4 border-yellow-500 text-yellow-500 rounded-lg shadow-sm print-info">
        <div class="flex items-center gap-2">
            <span class="text-lg">📅</span>
            <div>
                <strong class="font-semibold">From:</strong>
                <span class="text-sm">{{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') }}</span>
                <strong class="font-semibold ml-2">To:</strong>
                <span class="text-sm">{{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') }}</span>
            </div>
        </div>
    </div>
    @elseif(request('year') && request('month'))
    <div class="mb-5 p-3 bg-yellow-500/10 border-l-4 border-yellow-500 text-yellow-500 rounded-lg shadow-sm print-info">
        <div class="flex items-center gap-2">
            <span class="text-lg">📅</span>
            <div>
                <strong class="font-semibold">Month:</strong>
                <span class="text-sm">{{ date('F', mktime(0,0,0,request('month'),1)) }} {{ request('year') }}</span>
            </div>
        </div>
    </div>
    @elseif(request('year'))
    <div class="mb-5 p-3 bg-yellow-500/10 border-l-4 border-yellow-500 text-yellow-500 rounded-lg shadow-sm print-info">
        <div class="flex items-center gap-2">
            <span class="text-lg">📅</span>
            <div>
                <strong class="font-semibold">Year:</strong>
                <span class="text-sm">{{ request('year') }}</span>
            </div>
        </div>
    </div>
    @endif

    {{-- Category Wise Grouped Report --}}
    @php
    // Group products by category - with null check
    $groupedProducts = [];
    if(isset($overallProductSales) && $overallProductSales->count() > 0) {
        foreach($overallProductSales as $item) {
            $categoryName = $item->product->category->name ?? 'Uncategorized';
            if (!isset($groupedProducts[$categoryName])) {
                $groupedProducts[$categoryName] = [];
            }
            $groupedProducts[$categoryName][] = $item;
        }
    }
    @endphp

    @if(count($groupedProducts) > 0)
    <div class="bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-700">
        <div class="px-4 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600">
            <h5 class="text-slate-900 font-bold text-sm flex items-center gap-2">
                📊 Category Wise Sale Report
                @if(request('start_date') && request('end_date'))
                <span class="text-xs font-normal text-slate-800 ml-2">
                    From: {{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') }} To: {{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') }}
                </span>
                @elseif(request('year') && request('month'))
                <span class="text-xs font-normal text-slate-800 ml-2">
                    {{ date('F', mktime(0,0,0,request('month'),1)) }} {{ request('year') }}
                </span>
                @endif
            </h5>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-700">
                <thead class="bg-slate-900">
                    <tr>
                        <th class="px-4 py-2.5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">S.No</th>
                        <th class="px-4 py-2.5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Category / Product</th>
                        <th class="px-4 py-2.5 text-center text-xs font-bold text-slate-400 uppercase tracking-wider">Quantity</th>
                        <th class="px-4 py-2.5 text-right text-xs font-bold text-slate-400 uppercase tracking-wider">Amount</th>
                    </tr>
                </thead>
                <tbody class="bg-slate-800">
                    @php
                    $counter = 1;
                    $grandTotalQty = 0;
                    $grandTotalAmount = 0;
                    @endphp

                    @foreach($groupedProducts as $categoryName => $products)
                        @php
                        $catQty = collect($products)->sum('total_quantity');
                        $catAmount = collect($products)->sum(function($item) { 
                            return ($item->total_quantity ?? 0) * ($item->product->price ?? 0); 
                        });
                        @endphp

                        {{-- Category Header Row - Only shows category name --}}
                        <tr class="bg-slate-700/50">
                            <td class="px-4 py-3 text-yellow-500 text-sm font-bold">{{ $counter++ }}</td>
                            <td class="px-4 py-3 text-yellow-500 text-sm font-bold" colspan="3">
                                <i class="fas fa-folder-open mr-2"></i> {{ $categoryName }}
                            </td>
                        </tr>

                        {{-- Products under this category --}}
                        @foreach($products as $item)
                        @php
                        $qty = $item->total_quantity ?? 0;
                        $price = $item->product->price ?? 0;
                        $amount = $qty * $price;
                        $grandTotalQty += $qty;
                        $grandTotalAmount += $amount;
                        @endphp
                        <tr class="hover:bg-slate-700/30 transition-colors duration-200">
                            <td class="px-4 py-2 text-slate-500 text-sm"></td>
                            <td class="px-4 py-2 text-white text-sm pl-10">
                                <i class="fas fa-chevron-right mr-2 text-slate-500 text-xs"></i>
                                {{ $item->product->name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-2 text-center text-yellow-500 text-sm font-bold">{{ $qty }}</td>
                            <td class="px-4 py-2 text-right text-green-400 text-sm font-bold">Rs. {{ number_format($amount, 2) }}</td>
                        </tr>
                        @endforeach

                        {{-- Category Subtotal Row (Bottom of category) --}}
                        <tr class="bg-slate-700/30">
                            <td colspan="2" class="px-4 py-2 text-right text-slate-300 text-sm font-bold pr-10">
                                Category Subtotal
                            </td>
                            <td class="px-4 py-2 text-center text-yellow-500 text-sm font-bold">
                                {{ $catQty }}
                            </td>
                            <td class="px-4 py-2 text-right text-yellow-500 text-sm font-bold">
                                Rs. {{ number_format($catAmount, 2) }}
                            </td>
                        </tr>

                        {{-- Add small spacing between categories --}}
                        @if(!$loop->last)
                        <tr class="bg-slate-800">
                            <td colspan="4" class="py-1"></td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-900">
                    <tr>
                        <td colspan="2" class="px-4 py-3 text-right font-bold text-white text-base">GRAND TOTAL</td>
                        <td class="px-4 py-3 text-center font-bold text-yellow-500 text-base">{{ $grandTotalQty }}</td>
                        <td class="px-4 py-3 text-right font-bold text-green-400 text-base">Rs. {{ number_format($grandTotalAmount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @else
    <div class="bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-700 p-8 text-center">
        <p class="text-slate-400 text-lg">No sales data found for the selected period.</p>
    </div>
    @endif

    {{-- Summary Cards with Discount --}}
    @if(isset($grandTotalQty) && $grandTotalQty > 0)
    <div class="mt-5 grid grid-cols-1 md:grid-cols-4 gap-3 print-info">
        <div class="p-3 bg-yellow-500/10 border border-yellow-500/30 rounded-lg text-center">
            <div class="text-xs text-slate-400">Total Items Sold</div>
            <div class="text-2xl font-bold text-yellow-500">{{ $grandTotalQty ?? 0 }}</div>
        </div>
        <div class="p-3 bg-green-500/10 border border-green-500/30 rounded-lg text-center">
            <div class="text-xs text-slate-400">Total Revenue</div>
            <div class="text-2xl font-bold text-green-500">Rs. {{ number_format($grandTotalAmount ?? 0, 2) }}</div>
        </div>
        <div class="p-3 bg-blue-500/10 border border-blue-500/30 rounded-lg text-center">
            <div class="text-xs text-slate-400">Total Categories</div>
            <div class="text-2xl font-bold text-blue-500">{{ count($groupedProducts) }}</div>
        </div>
        <div class="p-3 bg-red-500/10 border border-red-500/30 rounded-lg text-center">
            <div class="text-xs text-slate-400">Total Discount</div>
            <div class="text-2xl font-bold text-red-500">Rs. {{ number_format($periodTotalDiscount ?? 0, 2) }}</div>
        </div>
    </div>
    @endif

</div>

<script>
    // Reset button functionality
    document.getElementById('resetBtn').addEventListener('click', function() {
        document.getElementById('yearSelect').value = '';
        document.getElementById('monthSelect').value = '';
        document.getElementById('startDate').value = '';
        document.getElementById('endDate').value = '';
        document.getElementById('filterForm').submit();
    });

    // Print function
    function printReport() {
        const urlParams = new URLSearchParams(window.location.search);
        let printUrl = "{{ route('reports.sales_summary_print') }}";
        let hasParams = false;
        urlParams.forEach((value, key) => {
            if (value && value !== '') {
                if (!hasParams) {
                    printUrl += '?' + key + '=' + encodeURIComponent(value);
                    hasParams = true;
                } else {
                    printUrl += '&' + key + '=' + encodeURIComponent(value);
                }
            }
        });
        const printWindow = window.open(printUrl, '_blank', 'width=1200,height=800');
        if (printWindow) {
            printWindow.focus();
        } else {
            alert('Please allow pop-ups to print the report.');
        }
    }

    // Auto update download button with current view
    document.addEventListener('DOMContentLoaded', function() {
        const downloadBtn = document.getElementById('downloadPdfBtn');
        if (downloadBtn) {
            const url = new URL(downloadBtn.href);
            url.searchParams.set('view', 'gridView');
            downloadBtn.href = url.toString();
        }
    });
</script>

<style>
    /* Custom scrollbar for tables */
    .overflow-x-auto::-webkit-scrollbar {
        height: 4px;
    }
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 10px;
    }
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #fef08a;
        border-radius: 10px;
    }

    /* Hide print elements */
    .no-print {
        display: block;
    }

    /* Print styles */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .print-info {
            display: block !important;
        }
        
        .print-card {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        
        .print-table-container {
            page-break-inside: avoid !important;
        }
        
        .print-table {
            width: 100% !important;
        }
    }
</style>

@endsection