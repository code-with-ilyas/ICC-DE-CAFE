@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white min-h-screen">

    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700">
            <h2 class="text-lg font-bold text-white tracking-tight">
                Stock List
            </h2>

            <a href="{{ route('stocks.create') }}"
                class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-900 
                      bg-yellow-500 hover:bg-yellow-600 
                      rounded-lg shadow hover:shadow-md transition duration-200">
                + Add New Stock
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="mx-6 mt-4 px-4 py-3 text-sm bg-green-500/20 border-l-4 border-green-500 text-green-400 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        {{-- Live Search & Smart Filter --}}
        <div class="px-6 py-4 bg-slate-900/50 border-b border-slate-700">
            <form method="GET" action="{{ route('stocks.index') }}" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs text-slate-400 mb-1">Live Search Ingredient / Stock</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           data-live-filter="#stocksTableBody > tr.stock-filter-row"
                           placeholder="Ingredient name or description..."
                           class="t-input w-full px-3.5 py-2 rounded-xl text-sm">
                </div>
                <div class="w-36">
                    <label class="block text-xs text-slate-400 mb-1">Unit</label>
                    <select name="unit" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                        <option value="">All Units</option>
                        <option value="kg" {{ request('unit') === 'kg' ? 'selected' : '' }}>kg</option>
                        <option value="liter" {{ request('unit') === 'liter' ? 'selected' : '' }}>liter</option>
                        <option value="pcs" {{ request('unit') === 'pcs' ? 'selected' : '' }}>pcs</option>
                    </select>
                </div>
                <div class="w-44">
                    <label class="block text-xs text-slate-400 mb-1">Stock Alert</label>
                    <select name="stock_level" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                        <option value="">All Levels</option>
                        <option value="low" {{ request('stock_level') === 'low' ? 'selected' : '' }}>
                            Low Stock (&le; {{ $threshold ?? 5 }})
                        </option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm transition">
                    <i class="fas fa-search mr-1"></i> Filter
                </button>
                <a href="{{ route('stocks.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-xl text-sm transition">Reset</a>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto px-6 pb-6 pt-4">
            <table class="min-w-full text-sm text-slate-300">

                {{-- Table Head --}}
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-3 py-3 text-left">S.No</th>
                        <th class="px-3 py-3 text-left">Name</th>
                        <th class="px-3 py-3 text-left">Available Qty</th>
                        <th class="px-3 py-3 text-left">Unit</th>
                        <th class="px-3 py-3 text-left">Total Price</th>
                        <th class="px-3 py-3 text-left">Description</th>
                        <th class="px-3 py-3 text-left">Actions</th>
                    </tr>
                </thead>

                {{-- Table Body --}}
                <tbody id="stocksTableBody" class="divide-y divide-slate-700 text-[13px]">
                    @forelse($stocks as $index => $stock)
                    @php
                        $userQty = in_array($stock->unit, ['kg', 'liter']) ? ($stock->quantity / 1000) : $stock->quantity;
                        $isLowStock = $userQty <= ($threshold ?? 5);
                    @endphp
                    <tr class="stock-filter-row hover:bg-slate-700/50 transition {{ $isLowStock ? 'bg-red-500/5' : '' }}">

                        <td class="px-3 py-3 text-slate-400">
                            {{ $loop->iteration + ($stocks->currentPage() - 1) * $stocks->perPage() }}
                        </td>

                        <td class="px-3 py-3 font-semibold text-white">{{ $stock->name }}</td>

                        <td class="px-3 py-3">
                            <span class="inline-flex items-center gap-1.5 {{ $isLowStock ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-yellow-500/20 text-yellow-500' }} px-2.5 py-1 rounded-full text-xs font-semibold">
                                {{ $stock->displayQuantity() }}
                                @if($isLowStock)
                                    <span class="text-[9px] uppercase font-extrabold">LOW</span>
                                @endif
                            </span>
                        </td>

                        <td class="px-3 py-3">
                            <span class="inline-block bg-slate-700 text-slate-300 px-2 py-1 rounded-full text-xs">
                                {{ $stock->unit }}
                            </span>
                        </td>

                        <td class="px-3 py-3">
                            @if($stock->price)
                            <span class="text-yellow-500 font-semibold">Rs {{ number_format($stock->price, 2) }}</span>
                            @else
                            <span class="text-slate-500">-</span>
                            @endif
                        </td>

                        <td class="px-3 py-3 text-slate-400 max-w-[200px] truncate">{{ $stock->description ?? '-' }}</td>

                        {{-- Actions --}}
                        <td class="px-3 py-3 whitespace-nowrap">
                            <div class="flex gap-1 flex-nowrap">
                                <a href="{{ route('stocks.show', $stock->id) }}"
                                    class="px-2 py-1 text-[10px] font-semibold text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                                    View
                                </a>
                                <a href="{{ route('stocks.edit', $stock->id) }}"
                                    class="px-2 py-1 text-[10px] font-semibold text-white bg-indigo-600 rounded hover:bg-indigo-700 transition">
                                    Edit
                                </a>
                                <form action="{{ route('stocks.destroy', $stock->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this stock?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-2 py-1 text-[10px] font-semibold text-white bg-red-600 rounded hover:bg-red-700 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 py-8 text-center text-slate-500 text-sm">
                            No stock found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

            {{-- Pagination --}}
            @if(method_exists($stocks, 'links'))
            <div class="mt-6 flex justify-center">
                {{ $stocks->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
            @endif

        </div>

    </div>

</div>

<style>
    .pagination {
        display: flex;
        gap: 5px;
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
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 8px;
        background: #1e293b;
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid #334155;
    }

    .pagination li.active span {
        background: #eab308;
        color: #0f172a;
        border-color: #eab308;
        font-weight: 600;
    }

    .pagination li a:hover {
        background: #eab308;
        color: #0f172a;
        border-color: #eab308;
    }

    .pagination li.disabled span {
        background: #1e293b;
        color: #64748b;
        border-color: #334155;
        cursor: not-allowed;
    }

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
</style>

@endsection