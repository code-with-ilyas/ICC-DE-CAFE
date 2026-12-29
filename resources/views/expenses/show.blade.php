@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white min-h-screen">

    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6 max-w-4xl mx-auto">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-yellow-500 flex items-center gap-2">
                <i class="fas fa-receipt"></i> Expense Details
            </h2>
            <a href="{{ route('expenses.index') }}" 
               class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-arrow-left mr-1"></i> Back to Expenses
            </a>
        </div>

        {{-- Divider --}}
        <hr class="border-slate-700 mb-6">

        {{-- Details --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-yellow-500 font-semibold mb-1">Name:</p>
                <p class="text-white">{{ $expense->name }}</p>
            </div>

            <div>
                <p class="text-yellow-500 font-semibold mb-1">Amount:</p>
                <p class="text-yellow-500 font-bold text-lg">Rs {{ number_format($expense->amount, 2) }}</p>
            </div>

            <div>
                <p class="text-yellow-500 font-semibold mb-1">Date:</p>
                <p class="text-white">{{ $expense->date }}</p>
            </div>

            <div>
                <p class="text-yellow-500 font-semibold mb-1">Created At:</p>
                <p class="text-slate-400">{{ $expense->created_at ? $expense->created_at->format('d M Y, h:i A') : '-' }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-yellow-500 font-semibold mb-1">Description:</p>
                <p class="text-slate-300">{{ $expense->description ?? 'No description provided.' }}</p>
            </div>
        </div>

    </div>

</div>

<style>
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #1e293b; border-radius: 10px; }
    ::-webkit-scrollbar-thumb { background: #eab308; border-radius: 10px; }
</style>
@endsection