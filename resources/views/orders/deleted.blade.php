@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white min-h-screen">

    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700">
            <h2 class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
                <span class="text-red-400">🗑️</span> Deleted Orders History
                <span class="ml-2 text-xs font-normal text-slate-400 bg-slate-700/50 px-2 py-1 rounded-full">
                    {{ $deletedOrders->total() }} deleted
                </span>
            </h2>

            <a href="{{ route('orders.index') }}"
                class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white 
                      bg-slate-600 hover:bg-slate-500 
                      rounded-lg shadow hover:shadow-md transition duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Orders
            </a>
        </div>

        {{-- Success/Error Messages --}}
        @if(session('success'))
        <div class="mx-4 mt-4 bg-green-500/10 border-l-4 border-green-500 text-green-400 p-4 rounded-lg flex items-center gap-3">
            <svg class="w-5 h-5 text-green-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mx-4 mt-4 bg-red-500/10 border-l-4 border-red-500 text-red-400 p-4 rounded-lg flex items-center gap-3">
            <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
        @endif

        {{-- Filter Section --}}
        <div class="px-6 py-5 bg-slate-900/50 border-b border-slate-700">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Filter by Date Range</span>
            </div>
            
            <form method="GET" action="{{ route('orders.deleted') }}" class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[160px]">
                    <label for="from_date" class="block text-xs font-medium text-slate-400 mb-1.5">From Date</label>
                    <div class="relative">
                        <input type="date" id="from_date" name="from_date" 
                               value="{{ request('from_date') }}"
                               class="w-full bg-slate-700 border border-slate-600 text-white text-sm rounded-lg focus:ring-2 focus:ring-red-500/50 focus:border-red-500 block px-3 py-2.5 transition duration-200">
                    </div>
                </div>
                
                <div class="flex-1 min-w-[160px]">
                    <label for="to_date" class="block text-xs font-medium text-slate-400 mb-1.5">To Date</label>
                    <div class="relative">
                        <input type="date" id="to_date" name="to_date" 
                               value="{{ request('to_date') }}"
                               class="w-full bg-slate-700 border border-slate-600 text-white text-sm rounded-lg focus:ring-2 focus:ring-red-500/50 focus:border-red-500 block px-3 py-2.5 transition duration-200">
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" 
                            class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition duration-200 flex items-center gap-2 shadow-lg shadow-red-600/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Apply Filter
                    </button>
                    
                    <a href="{{ route('orders.deleted') }}" 
                       class="px-5 py-2.5 bg-slate-600 hover:bg-slate-500 text-white text-sm font-medium rounded-lg transition duration-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset
                    </a>
                </div>
            </form>
            
            {{-- Active Filters Display --}}
            @if(request()->has('from_date') || request()->has('to_date'))
                <div class="mt-3 flex flex-wrap items-center gap-2 pt-3 border-t border-slate-700/50">
                    <span class="text-xs text-slate-400">Active filters:</span>
                    @if(request('from_date'))
                        <span class="inline-flex items-center gap-1 text-xs bg-slate-700 text-slate-300 px-2.5 py-1 rounded-full">
                            From: {{ request('from_date') }}
                        </span>
                    @endif
                    @if(request('to_date'))
                        <span class="inline-flex items-center gap-1 text-xs bg-slate-700 text-slate-300 px-2.5 py-1 rounded-full">
                            To: {{ request('to_date') }}
                        </span>
                    @endif
                    <span class="text-xs text-slate-500 ml-1">
                        ({{ $deletedOrders->total() }} results found)
                    </span>
                </div>
            @endif
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-300">
                <thead class="bg-slate-900/80 text-[11px] uppercase tracking-wider text-red-400">
                    <tr>
                        <th class="px-4 py-3.5 text-left font-semibold">#</th>
                        <th class="px-4 py-3.5 text-left font-semibold">Order ID</th>
                        <th class="px-4 py-3.5 text-left font-semibold">Customer</th>
                        <th class="px-4 py-3.5 text-left font-semibold">Table</th>
                        <th class="px-4 py-3.5 text-left font-semibold">Products</th>
                        <th class="px-4 py-3.5 text-left font-semibold">Qty</th>
                        <th class="px-4 py-3.5 text-left font-semibold">Total Amount</th>
                        <th class="px-4 py-3.5 text-left font-semibold">Deleted At</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700/50 text-[13px]">
                    @forelse ($deletedOrders as $index => $order)
                    <tr class="hover:bg-slate-700/30 transition duration-150 group">
                        <td class="px-4 py-3.5 whitespace-nowrap text-slate-500">
                            {{ $deletedOrders->firstItem() + $index }}
                        </td>

                        <td class="px-4 py-3.5 font-semibold text-white whitespace-nowrap">
                            <span class="bg-slate-700/50 px-2.5 py-1 rounded-lg text-xs font-mono">
                                #{{ $order->id }}
                            </span>
                        </td>

                        <td class="px-4 py-3.5 font-medium text-white whitespace-nowrap">
                            {{ $order->customer_name }}
                        </td>

                        <td class="px-4 py-3.5 whitespace-nowrap">
                            @if($order->table_number)
                                <span class="bg-slate-700/50 px-2.5 py-1 rounded-lg text-xs">
                                    {{ $order->table_number }}
                                </span>
                            @else
                                <span class="text-slate-500 text-xs">—</span>
                            @endif
                        </td>

                        <td class="px-4 py-3.5 max-w-[200px]">
                            @foreach($order->items as $item)
                            <div class="border-b border-slate-700/30 last:border-0 py-1 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400/50 flex-shrink-0"></span>
                                <span class="text-slate-300 text-xs truncate">{{ $item->product->name ?? 'Deleted Product' }}</span>
                            </div>
                            @endforeach
                        </td>

                        <td class="px-4 py-3.5">
                            @foreach($order->items as $item)
                            <div class="border-b border-slate-700/30 last:border-0 py-1 text-center text-sm">
                                <span class="bg-slate-700/30 px-2 py-0.5 rounded text-slate-300">
                                    {{ $item->quantity }}
                                </span>
                            </div>
                            @endforeach
                        </td>

                        <td class="px-4 py-3.5 font-semibold text-red-400 whitespace-nowrap">
                            <span class="bg-red-500/10 px-3 py-1.5 rounded-lg text-sm">
                                Rs {{ number_format($order->total_amount, 2) }}
                            </span>
                        </td>

                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            <div class="flex flex-col">
                                <span class="text-slate-300">{{ $order->deleted_at ? $order->deleted_at->format('d-m-Y') : '-' }}</span>
                                <span class="text-slate-500 text-[10px]">{{ $order->deleted_at ? $order->deleted_at->format('h:i A') : '-' }}</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 rounded-full bg-slate-700/30 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-slate-300">No deleted orders found</p>
                                <p class="text-xs text-slate-500">Deleted orders will appear here once you start deleting orders</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($deletedOrders->hasPages())
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 px-6 py-4 bg-slate-900/50 border-t border-slate-700">
            <div class="text-slate-400 text-xs flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Showing 
                <span class="text-white font-medium">{{ $deletedOrders->firstItem() }}</span> 
                to 
                <span class="text-white font-medium">{{ $deletedOrders->lastItem() }}</span> 
                of 
                <span class="text-white font-medium">{{ $deletedOrders->total() }}</span> 
                deleted orders
            </div>
            <div class="flex items-center gap-2">
                {{ $deletedOrders->appends(request()->query())->links() }}
            </div>
        </div>
        @endif

    </div>

</div>

<style>
    /* Enhanced Pagination Styles */
    .pagination {
        display: flex;
        gap: 4px;
        margin: 0;
        padding: 0;
        justify-content: center;
        flex-wrap: wrap;
    }

    .pagination li {
        list-style: none;
    }

    .pagination li a,
    .pagination li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        padding: 0 10px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 8px;
        background: #1e293b;
        color: #94a3b8;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid #334155;
    }

    .pagination li.active span {
        background: #eab308;
        color: #0f172a;
        border-color: #eab308;
        font-weight: 600;
        box-shadow: 0 0 20px rgba(234, 179, 8, 0.15);
    }

    .pagination li a:hover:not(.active) {
        background: #2d3a4f;
        color: #e2e8f0;
        border-color: #475569;
        transform: translateY(-1px);
    }

    .pagination li.disabled span {
        background: #1e293b;
        color: #475569;
        border-color: #1e293b;
        cursor: not-allowed;
        opacity: 0.5;
    }

    /* Custom Scrollbar for Table */
    .overflow-x-auto::-webkit-scrollbar {
        height: 6px;
    }

    .overflow-x-auto::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 3px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 3px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    /* Custom Date Input */
    input[type="date"] {
        color-scheme: dark;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
        opacity: 0.6;
        transition: opacity 0.2s;
    }

    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }

    /* Smooth Transitions */
    .group:hover {
        transition: all 0.2s ease;
    }

    /* Responsive Design */
    @media (max-width: 640px) {
        .pagination li a,
        .pagination li span {
            min-width: 28px;
            height: 28px;
            padding: 0 8px;
            font-size: 11px;
        }
    }
</style>

@endsection