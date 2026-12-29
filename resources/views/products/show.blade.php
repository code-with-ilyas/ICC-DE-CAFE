@extends('layouts.auth')

@section('title', 'Product Details')

@section('content')
<div class="flex justify-center py-6 bg-white min-h-screen px-4">
    <div class="w-full max-w-md bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <h4 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-box-open text-yellow-500"></i> Product Details
            </h4>
            <a href="{{ route('products.index') }}" 
               class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md flex items-center gap-1">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <hr class="border-slate-700 my-4">

        {{-- Product Info --}}
        <div class="space-y-4">
            <div>
                <p class="text-yellow-500 font-medium mb-1">Category:</p>
                <p class="text-slate-300">{{ $product->category->name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-yellow-500 font-medium mb-1">Name:</p>
                <p class="text-white">{{ $product->name }}</p>
            </div>

            <div>
                <p class="text-yellow-500 font-medium mb-1">Description:</p>
                <p class="text-slate-400">{{ $product->description ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-yellow-500 font-medium mb-1">Price:</p>
                <p class="text-yellow-500 font-bold">Rs {{ number_format($product->price, 2) }}</p>
            </div>

            <div>
                <p class="text-yellow-500 font-medium mb-1">Status:</p>
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $product->is_available ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                    {{ $product->is_available ? 'Available' : 'Out of Stock' }}
                </span>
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