@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white min-h-screen">

    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700">
            <h2 class="text-lg font-bold text-white tracking-tight">
                Expenses List
            </h2>

            <a href="{{ route('expenses.create') }}"
               class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-900 
                      bg-yellow-500 hover:bg-yellow-600 
                      rounded-lg shadow hover:shadow-md transition duration-200">
                + Add Expense
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="mx-6 mt-4 px-4 py-3 text-sm bg-green-500/20 border-l-4 border-green-500 text-green-400 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        {{-- Filter Form --}}
        <div class="px-6 pt-4 pb-2">
            <form method="GET" action="{{ route('expenses.index') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs text-slate-400 mb-1">Live Search Expense</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           data-live-filter="#expensesTableBody > tr.expense-filter-row"
                           placeholder="Expense name or notes..."
                           class="t-input w-full px-3 py-2 rounded-lg text-sm">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">Month</label>
                    <select name="month" class="t-input px-3 py-2 rounded-lg text-sm w-36">
                        <option value="">All Months</option>
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">Year</label>
                    <select name="year" class="t-input px-3 py-2 rounded-lg text-sm w-28">
                        <option value="">All Years</option>
                        @foreach(range(2025, now()->year + 5) as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="t-input px-3 py-2 rounded-lg text-sm">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="t-input px-3 py-2 rounded-lg text-sm">
                </div>

                <button type="submit" 
                        class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 text-sm font-semibold rounded-lg transition shadow-md">
                    <i class="fas fa-search mr-1"></i> Filter
                </button>

                <a href="{{ route('expenses.index') }}" 
                   class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white text-sm font-medium rounded-lg transition">
                    Reset
                </a>
            </form>
        </div>

        <br>

        {{-- Table --}}
        <div class="overflow-x-auto px-6 pb-6">
            <table class="min-w-full text-sm text-slate-300">

                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-3 py-3 text-left">S.No</th>
                        <th class="px-3 py-3 text-left">Name</th>
                        <th class="px-3 py-3 text-left">Description</th>
                        <th class="px-3 py-3 text-left">Amount</th>
                        <th class="px-3 py-3 text-left">Date</th>
                        <th class="px-3 py-3 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody id="expensesTableBody" class="divide-y divide-slate-700 text-[13px]">
                    @forelse($expenses as $index => $expense)
                    <tr class="expense-filter-row hover:bg-slate-700/50 transition">
                        <td class="px-3 py-3 text-slate-400">{{ $expenses->firstItem() + $index }}</td>
                        <td class="px-3 py-3 font-semibold text-white">{{ $expense->name }}</td>
                        <td class="px-3 py-3 text-slate-400 max-w-[200px] truncate">{{ $expense->description ?? '-' }}</td>
                        <td class="px-3 py-3 text-yellow-500 whitespace-nowrap">Rs {{ number_format($expense->amount, 2) }}</td>
                        <td class="px-3 py-3 text-slate-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($expense->date)->format('Y-m-d') }}</td>
                        <td class="px-3 py-3 whitespace-nowrap">
                            <div class="flex gap-1 flex-wrap">
                                <a href="{{ route('expenses.show', $expense) }}" 
                                   class="px-2 py-1 text-[10px] font-semibold text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                                    Show
                                </a>

                                <a href="{{ route('expenses.edit', $expense) }}" 
                                   class="px-2 py-1 text-[10px] font-semibold text-white bg-indigo-600 rounded hover:bg-indigo-700 transition">
                                    Edit
                                </a>

                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Delete this expense?');">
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
                        <td colspan="6" class="px-3 py-8 text-center text-slate-500">
                            No expenses found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Grand Total --}}
            <div class="mt-4 text-right">
                <span class="text-slate-300 font-semibold text-lg">Grand Total:</span>
                <span class="text-yellow-500 font-bold text-lg ml-2">Rs {{ number_format($total, 2) }}</span>
            </div>

            {{-- Pagination --}}
            @if(method_exists($expenses, 'links'))
            <div class="mt-6 flex justify-center">
                {{ $expenses->withQueryString()->links('pagination::bootstrap-5') }}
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