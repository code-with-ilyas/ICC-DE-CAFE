@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white min-h-screen">
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700">
            <h2 class="text-lg font-bold text-white tracking-tight">
                Purchase Orders
            </h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('purchases.print.page') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-green-600 hover:bg-green-700 rounded-lg transition">
                    🖨️ Print All
                </a>
                <a href="{{ route('purchases.create') }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-900 
                          bg-yellow-500 hover:bg-yellow-600 rounded-lg shadow hover:shadow-md transition duration-200">
                    + Add Purchase
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="bg-green-500/20 border-l-4 border-green-500 text-green-400 p-4 m-4 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        {{-- Live Search & Filter --}}
        <div class="p-4 border-b border-slate-700">
            <form method="GET" action="{{ route('purchases.index') }}" class="flex items-end gap-3 flex-wrap" id="filterForm">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs text-slate-400 mb-1">Live Search PO #, Supplier or Product</label>
                    <input type="text" name="search"
                           data-live-filter="#purchasesTableBody > tr.purchase-filter-row"
                           placeholder="PO number, supplier name, item..."
                           class="t-input w-full px-3 py-2 rounded-lg text-sm"
                           value="{{ request('search') }}">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Status</label>
                    <select name="status" class="t-input px-3 py-2 rounded-lg text-sm">
                        <option value="">All Status</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Start Date</label>
                    <input type="date" name="start_date" 
                           class="t-input px-3 py-2 rounded-lg text-sm"
                           value="{{ request('start_date') }}">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">End Date</label>
                    <input type="date" name="end_date" 
                           class="t-input px-3 py-2 rounded-lg text-sm"
                           value="{{ request('end_date') }}">
                </div>
                <div>
                    <button type="submit" 
                            class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-semibold rounded-lg text-sm transition">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                </div>
                <div>
                    <a href="{{ route('purchases.index') }}" 
                       class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg text-sm transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-300">
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">PO #</th>
                        <th class="px-4 py-3 text-left">Supplier</th>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-left">Products</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Paid</th>
                        <th class="px-4 py-3 text-left">Due</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody id="purchasesTableBody" class="divide-y divide-slate-700 text-[13px]">
                    @forelse ($purchases as $index => $purchase)
                    <tr class="purchase-filter-row hover:bg-slate-700/50 transition">
                        <td class="px-4 py-3">{{ $purchases->firstItem() + $index }}</td>
                        <td class="px-4 py-3 font-medium text-yellow-500 whitespace-nowrap">
                            {{ $purchase->purchase_number }}
                        </td>
                        <td class="px-4 py-3 text-white">
                            {{ $purchase->supplier_name ?? '-' }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            {{ Carbon\Carbon::parse($purchase->purchase_date)->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3">
                            @foreach($purchase->items as $item)
                            <div class="border-b border-slate-700 last:border-0 py-1">
                                {{ $item->product_name ?? $item->product->name ?? 'N/A' }}
                            </div>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 font-semibold text-yellow-500">
                            Rs {{ number_format($purchase->total_amount, 2) }}
                        </td>
                        <td class="px-4 py-3 text-green-400">
                            Rs {{ number_format($purchase->paid_amount, 2) }}
                        </td>
                        <td class="px-4 py-3 text-red-400">
                            Rs {{ number_format($purchase->due_amount, 2) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-[10px] font-semibold rounded-full
                                @if($purchase->status == 'completed') bg-green-500/20 text-green-400
                                @elseif($purchase->status == 'cancelled') bg-red-500/20 text-red-400
                                @else bg-yellow-500/20 text-yellow-400 @endif">
                                {{ ucfirst($purchase->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-slate-500">
                            No Purchase Orders Found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-900">
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-right font-bold text-white">TOTAL</td>
                        <td class="px-4 py-3"></td>
                        <td class="px-4 py-3 font-bold text-yellow-500">Rs {{ number_format($purchases->sum('total_amount'), 2) }}</td>
                        <td class="px-4 py-3 font-bold text-green-400">Rs {{ number_format($purchases->sum('paid_amount'), 2) }}</td>
                        <td class="px-4 py-3 font-bold text-red-400">Rs {{ number_format($purchases->sum('due_amount'), 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="flex flex-col md:flex-row items-center justify-between gap-4 px-6 py-4 bg-slate-900 border-t border-slate-700 text-sm">
            <div class="font-semibold text-slate-300">
                Total Purchases:
                <span class="text-yellow-500 font-bold">
                    Rs {{ number_format($purchases->sum('total_amount'), 2) }}
                </span>
                &nbsp;|&nbsp;
                <span class="text-green-400">
                    Paid: Rs {{ number_format($purchases->sum('paid_amount'), 2) }}
                </span>
                &nbsp;|&nbsp;
                <span class="text-red-400">
                    Due: Rs {{ number_format($purchases->sum('due_amount'), 2) }}
                </span>
            </div>
            <div>
                {{ $purchases->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .pagination { display: flex; gap: 5px; justify-content: center; flex-wrap: wrap; }
    .pagination li { list-style: none; }
    .pagination li a, .pagination li span {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 6px 12px; font-size: 12px; font-weight: 500;
        border-radius: 8px; background: #1e293b; color: #cbd5e1;
        text-decoration: none; border: 1px solid #334155;
    }
    .pagination li.active span {
        background: #eab308; color: #0f172a; border-color: #eab308; font-weight: 600;
    }
    .pagination li a:hover {
        background: #eab308; color: #0f172a; border-color: #eab308;
    }
    .pagination li.disabled span {
        background: #1e293b; color: #64748b; border-color: #334155; cursor: not-allowed;
    }
</style>
@endsection