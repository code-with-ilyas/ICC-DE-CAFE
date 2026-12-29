@extends('layouts.auth')

@section('title', 'Edit Product')

@section('content')
<div class="flex justify-center py-6 bg-white min-h-screen px-4">
    <div class="w-full max-w-2xl bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('products.index') }}" 
               class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-arrow-left mr-1"></i> Show Products List
            </a>
            <button type="submit" form="product-form" 
                    class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-save mr-1"></i> Update Product
            </button>
        </div>

        <form id="product-form" action="{{ route('products.update', $product->product_id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <hr class="border-slate-700">

            {{-- Category & Name --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-300 mb-1">Category</label>
                    <select id="category_id" name="category_id" required
                            class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->category_id }}" {{ old('category_id', $product->category_id) == $category->category_id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-1">Product Name</label>
                    <input type="text" id="name" name="name" required
                           value="{{ old('name', $product->name) }}"
                           class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                           placeholder="Enter product name (unlimited characters)">
                    @error('name')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Description & Price --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-300 mb-1">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                              placeholder="Enter description">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-slate-300 mb-1">Price</label>
                    <input type="number" step="0.01" id="price" name="price" required
                           value="{{ old('price', $product->price) }}"
                           class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    @error('price')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Product Image --}}
            <div>
                <label for="image" class="block text-sm font-medium text-slate-300 mb-1">Product Image (Optional)</label>
                <div class="flex items-center gap-4 mb-2">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-xl object-cover border border-yellow-500/40">
                    <input type="file" id="image" name="image" accept="image/*"
                           class="flex-1 bg-slate-700 border border-slate-600 text-slate-200 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-yellow-500 file:text-slate-900 file:font-semibold">
                </div>
                @error('image')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Availability --}}
            <h5 class="text-white font-semibold mt-4 mb-2">Availability</h5>
            <hr class="border-slate-700 mb-2">
            <div class="flex items-center space-x-2">
                <input type="checkbox" id="is_available" name="is_available" value="1" 
                       class="w-4 h-4 text-yellow-500 bg-slate-700 border-slate-600 rounded focus:ring-2 focus:ring-yellow-500" 
                       {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                <label for="is_available" class="text-slate-300 text-sm">Available</label>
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