@extends('layouts.auth')

@section('content')
<div class="flex justify-center py-6 px-4 bg-white min-h-screen">
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 w-full max-w-4xl overflow-hidden">

        {{-- Header --}}
        <div class="flex justify-between items-center px-6 py-4 border-b border-slate-700 bg-slate-800">
            <h4 class="text-white text-lg font-bold">Category Details</h4>
            <a href="{{ route('categories.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-yellow-500 text-slate-900 text-sm font-semibold rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-arrow-left mr-1"></i> Back to List
            </a>
        </div>

        {{-- Category Info --}}
        <div class="px-6 py-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h5 class="text-yellow-500 font-semibold mb-1">Category Name:</h5>
                    <p class="text-white">{{ $category->name }}</p>
                </div>
                <div>
                    <h5 class="text-yellow-500 font-semibold mb-1">Description:</h5>
                    <p class="text-slate-300">{{ $category->description ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        {{-- Products Table --}}
        @if($category->products->count() > 0)
        <div class="overflow-x-auto px-6 pb-6">
            <h5 class="text-yellow-500 font-semibold mb-3">Products in this Category:</h5>
            <table class="min-w-full bg-slate-800 border border-slate-700 rounded-lg">
                <thead class="bg-slate-900 text-yellow-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left">S.No</th>
                        <th class="px-4 py-3 text-left">Product Name</th>
                        <th class="px-4 py-3 text-left">Price</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @foreach($category->products as $product)
                    <tr class="hover:bg-slate-700/50 transition">
                        <td class="px-4 py-2 text-sm text-slate-400">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 text-sm text-white">{{ $product->name }}</td>
                        <td class="px-4 py-2 text-sm text-yellow-500">Rs {{ number_format($product->price, 2) }}</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                         {{ $product->is_available ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                                {{ $product->is_available ? 'Available' : 'Out of Stock' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="px-6 py-4 text-center text-slate-500">
            No products found for this category.
        </div>
        @endif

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
</style>
@endsection