@extends('layouts.auth')

@section('content')
<div class="min-h-screen bg-slate-900 flex items-center justify-center p-6">
    <div class="w-full max-w-3xl bg-slate-800 rounded-2xl shadow-xl border border-slate-700">

        {{-- Header --}}
        <div class="px-8 py-6 border-b border-slate-700 flex justify-between items-center">

            <a href="{{ route('stocks.index') }}"
                class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-arrow-left mr-1"></i> Back to Stock List
            </a>



            <button type="submit" form="stock-form"
                class="px-6 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-slate-900 text-sm font-semibold rounded-lg shadow-md transition">
                <i class="fas fa-save mr-1"></i> Create Stock
            </button>


        </div>

        {{-- Form --}}
        <form id="stock-form" action="{{ route('stocks.store') }}" method="POST" class="p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">
                        Name
                    </label>
                    <input type="text" name="name" id="name" required
                        class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>

                {{-- Quantity --}}
                <div>
                    <label for="quantity" class="block text-sm font-medium text-slate-300 mb-2">
                        Quantity
                    </label>
                    <input type="number" step="0.001" name="quantity" id="quantity" required
                        class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">

                    <p class="mt-1 text-xs text-slate-500">
                        Enter quantity in base unit (kg / pcs / liter)
                    </p>
                </div>

                {{-- Unit --}}
                <div>
                    <label for="unit" class="block text-sm font-medium text-slate-300 mb-2">
                        Unit
                    </label>
                    <input type="text" name="unit" id="unit" required
                        placeholder="e.g. kg, pcs, liters"
                        class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>

                {{-- Price --}}
                <div>
                    <label for="price" class="block text-sm font-medium text-slate-300 mb-2">
                        Total Price
                    </label>
                    <input type="number" step="0.01" name="price" id="price"
                        class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>

            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-medium text-slate-300 mb-2">
                    Description
                </label>
                <textarea name="description" id="description" rows="4"
                    class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition"></textarea>
            </div>

        </form>

    </div>
</div>

<style>
    ::-webkit-scrollbar {
        width: 6px;
    }

    ::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #eab308;
        border-radius: 10px;
    }

    ::placeholder {
        color: #64748b;
    }
</style>
@endsection