@extends('layouts.auth')

@section('title', 'Edit Product Stock')

@section('content')
<div class="flex justify-center py-6 bg-white min-h-screen px-4">
    <div class="w-full max-w-md bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('product-stock.index') }}" 
               class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>
            <button type="submit" form="stock-form"
                    class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-save mr-1"></i> Update
            </button>
        </div>

        {{-- Form --}}
        <form id="stock-form" action="{{ route('product-stock.update', $productStock->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <hr class="border-slate-700 mb-4">

            {{-- Product --}}
            <div>
                <label for="product_id" class="block text-sm font-medium text-slate-300 mb-1">Product</label>
                <select name="product_id" id="product_id" required
                        class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->product_id }}" {{ $productStock->product_id == $product->product_id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stock --}}
            <div>
                <label for="stock_id" class="block text-sm font-medium text-slate-300 mb-1">Stock</label>
                <select name="stock_id" id="stock_id" required
                        class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    <option value="">Select Stock</option>
                    @foreach($stocks as $stock)
                        <option value="{{ $stock->id }}" {{ $productStock->stock_id == $stock->id ? 'selected' : '' }}>
                            {{ $stock->name }} ({{ $stock->unit }})
                        </option>
                    @endforeach
                </select>
                @error('stock_id')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Quantity --}}
            <div>
                <label for="quantity" class="block text-sm font-medium text-slate-300 mb-1">Quantity</label>
                <input type="number" step="0.01" name="quantity" id="quantity" value="{{ $productStock->quantity }}" required
                       class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                @error('quantity')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </form>
    </div>
</div>

<style>
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #1e293b; border-radius: 10px; }
    ::-webkit-scrollbar-thumb { background: #eab308; border-radius: 10px; }
    ::placeholder { color: #64748b; }
    select option { background-color: #1e293b; color: white; }
</style>
@endsection