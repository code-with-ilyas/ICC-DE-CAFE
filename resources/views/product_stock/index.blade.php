@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white min-h-screen">

    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700">
            <h2 class="text-lg font-bold text-white tracking-tight">
                Product Stock List
            </h2>

            <a href="{{ route('product-stock.create') }}"
                class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-900 
                      bg-yellow-500 hover:bg-yellow-600 
                      rounded-lg shadow hover:shadow-md transition duration-200">
                + Add Product Stock
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="mx-6 mt-4 px-4 py-3 text-sm bg-green-500/20 border-l-4 border-green-500 text-green-400 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        <br>

        {{-- Table --}}
        <div class="overflow-x-auto px-6 pb-6">
            <table class="min-w-full text-sm text-slate-300">

                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Product</th>
                        <th class="px-4 py-3 text-left">Stock</th>
                        <th class="px-4 py-3 text-left">Quantity</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700 text-[13px]">

                    @forelse($productStocks as $ps)
                    <tr class="hover:bg-slate-700/50 transition">

                        {{-- Product --}}
                        <td class="px-4 py-3 font-medium text-white">
                            {{ $ps->product->name }}
                        </td>

                        {{-- Stock --}}
                        <td class="px-4 py-3 text-slate-300">
                            {{ $ps->stock->name }}
                            <span class="text-slate-500 text-xs">
                                ({{ $ps->stock->unit }})
                            </span>
                        </td>

                        {{-- Quantity --}}
                        <td class="px-4 py-3">
                            <span class="inline-block bg-yellow-500/20 text-yellow-500 px-2 py-1 rounded-full text-xs font-semibold">
                                @if(in_array($ps->stock->unit, ['kg', 'liter']))
                                {{ number_format($ps->quantity, 0) }} g
                                @else
                                {{ number_format($ps->quantity, 0) }} {{ $ps->stock->unit }}
                                @endif
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-1 flex-wrap">
                                <a href="{{ route('product-stock.edit', $ps->id) }}"
                                    class="px-2 py-1 text-[10px] font-semibold text-white 
                                          bg-indigo-600 rounded hover:bg-indigo-700 transition">
                                    Edit
                                </a>

                                <form action="{{ route('product-stock.destroy', $ps->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this product stock?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-2 py-1 text-[10px] font-semibold text-white 
                                                   bg-red-600 rounded hover:bg-red-700 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                            No Product Stock Found
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Footer / Pagination --}}
        @if(method_exists($productStocks, 'links'))
        <div class="flex items-center justify-center px-6 py-4 bg-slate-900 border-t border-slate-700">
            {{ $productStocks->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
        @endif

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