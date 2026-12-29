@extends('layouts.auth')

@section('content')
<div class="flex justify-center py-6 bg-white min-h-screen">

    <div class="bg-slate-800 w-full max-w-4xl p-6 rounded-xl shadow-xl border border-slate-700">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('expenses.index') }}" 
               class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-arrow-left mr-1"></i> Expenses List
            </a>

            <button type="submit" form="expenseForm" 
                    class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-save mr-1"></i> Update Expense
            </button>
        </div>

        <hr class="border-slate-700 mb-6">

        {{-- Validation Errors --}}
        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-500/20 border-l-4 border-red-500 text-red-400 rounded-lg">
            <ul class="list-disc list-inside mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Form --}}
        <form id="expenseForm" action="{{ route('expenses.update', $expense->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label for="name" class="block mb-1 font-semibold text-slate-300">Expense Name</label>
                    <input type="text" name="name" id="name" required
                           value="{{ old('name', $expense->name) }}"
                           class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>

                <div>
                    <label for="amount" class="block mb-1 font-semibold text-slate-300">Amount</label>
                    <input type="number" name="amount" id="amount" step="0.01" required
                           value="{{ old('amount', $expense->amount) }}"
                           class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>
            </div>

            <div class="mb-4">
                <label for="date" class="block mb-1 font-semibold text-slate-300">Date</label>
                <input type="date" name="date" id="date" required
                       value="{{ old('date', $expense->date) }}"
                       class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
            </div>

            <div class="mb-4">
                <label for="description" class="block mb-1 font-semibold text-slate-300">Description</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">{{ old('description', $expense->description) }}</textarea>
            </div>
        </form>

    </div>
</div>

<style>
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #1e293b; border-radius: 10px; }
    ::-webkit-scrollbar-thumb { background: #eab308; border-radius: 10px; }
    ::placeholder { color: #64748b; }
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
</style>
@endsection