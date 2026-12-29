@extends('layouts.auth')

@section('content')
<div class="min-h-screen bg-white flex items-center justify-center p-6">
    <div class="w-full max-w-3xl bg-slate-800 rounded-2xl shadow-xl border border-slate-700">

        {{-- Header --}}
        <div class="px-8 py-6 border-b border-slate-700 flex justify-between items-center">
            <h3 class="text-2xl font-semibold text-white">
                Edit Stock
            </h3>

            <button type="submit" form="stock-form"
                    class="px-6 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-slate-900 text-sm font-semibold rounded-lg shadow-md transition">
                <i class="fas fa-save mr-1"></i> Update Stock
            </button>
        </div>

        {{-- Form --}}
        <form id="stock-form" action="{{ route('stocks.update', $stock->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">
                        Name
                    </label>
                    <input type="text" name="name" id="name"
                        value="{{ $stock->name }}" required
                        class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>

                {{-- Quantity --}}
                <div>
                    <label for="quantity" class="block text-sm font-medium text-slate-300 mb-2">
                        Quantity
                    </label>

                    <input type="number"
                        step="0.001"
                        name="quantity"
                        id="quantity"
                        value="{{ in_array($stock->unit, ['kg', 'liter']) ? $stock->quantity / 1000 : $stock->quantity }}"
                        required
                        class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>

                {{-- Unit --}}
                <div>
                    <label for="unit" class="block text-sm font-medium text-slate-300 mb-2">
                        Unit
                    </label>
                    <input type="text" name="unit" id="unit"
                        value="{{ $stock->unit }}" required
                        class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>

                {{-- Price --}}
                <div>
                    <label for="price" class="block text-sm font-medium text-slate-300 mb-2">
                        Total Price
                    </label>
                    <input type="number" step="0.01" name="price" id="price"
                        value="{{ $stock->price }}"
                        class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">
                </div>

            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-medium text-slate-300 mb-2">
                    Description
                </label>
                <textarea name="description" id="description" rows="4"
                    class="w-full rounded-lg border border-slate-600 bg-slate-700 px-4 py-2.5 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent outline-none transition">{{ $stock->description }}</textarea>
            </div>

            {{-- Cancel Button Only --}}
            <div class="flex justify-start">
                <a href="{{ route('stocks.index') }}"
                    class="px-5 py-2.5 bg-slate-700 hover:bg-slate-600 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-times mr-1"></i> Cancel
                </a>
            </div>

        </form>

    </div>
</div>

<style>
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #1e293b; border-radius: 10px; }
    ::-webkit-scrollbar-thumb { background: #eab308; border-radius: 10px; }
    ::placeholder { color: #64748b; }
</style>
@endsection