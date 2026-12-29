@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white min-h-screen">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">
                Product Categories
            </h2>
            <p class="text-slate-500 text-sm mt-1">Click on any category to view its products</p>
        </div>

        <a href="{{ route('products.create') }}"
           class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-900 
                  bg-yellow-500 hover:bg-yellow-600 
                  rounded-lg shadow hover:shadow-md transition duration-200">
            <i class="fas fa-plus mr-2"></i> Add Product
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="mb-6 px-4 py-3 text-sm bg-green-500/20 border-l-4 border-green-500 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    {{-- Live Search & Smart Filter --}}
    <div class="bg-slate-800 rounded-2xl p-4 border border-slate-700 mb-6">
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[220px]">
                <label class="block text-xs text-slate-400 mb-1">Live Search Category or Product</label>
                <input type="text" name="search" value="{{ $search ?? request('search') }}"
                       data-live-filter=".product-cat-card"
                       placeholder="Search pizza, burger, beverage, or category..."
                       class="t-input w-full px-3.5 py-2 rounded-xl text-sm">
            </div>
            <div class="w-48">
                <label class="block text-xs text-slate-400 mb-1">Availability</label>
                <select name="availability" class="t-input w-full px-3.5 py-2 rounded-xl text-sm">
                    <option value="">All Products</option>
                    <option value="available" {{ ($availability ?? '') === 'available' ? 'selected' : '' }}>Available Only</option>
                    <option value="unavailable" {{ ($availability ?? '') === 'unavailable' ? 'selected' : '' }}>Unavailable Only</option>
                </select>
            </div>
            <button type="submit" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm transition">
                <i class="fas fa-search mr-1"></i> Search
            </button>
            <a href="{{ route('products.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-xl text-sm transition">Reset</a>
        </form>
    </div>

    @if(isset($matchedProducts) && $matchedProducts->count() > 0)
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-5 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fas fa-utensils text-yellow-500"></i>
                    Matching Menu Items ({{ $matchedProducts->count() }})
                </h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($matchedProducts as $prod)
                    <div class="bg-slate-900 border border-slate-700 rounded-xl p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-bold text-white text-sm truncate">{{ $prod->name }}</div>
                            <div class="text-xs text-slate-400">
                                {{ $prod->category->name ?? 'Category' }} &bull;
                                <span class="text-yellow-400 font-semibold">Rs {{ number_format($prod->price, 0) }}</span>
                                &bull;
                                <span class="{{ $prod->is_available ? 'text-emerald-400' : 'text-red-400' }}">
                                    {{ $prod->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('products.edit', $prod) }}" class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold">Edit</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Categories Grid --}}
    @if($categories->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($categories as $category)
                <a href="{{ route('products.by-category', $category->category_id) }}" 
                   data-search-text="{{ $category->name }} {{ $category->description }} {{ $category->products->pluck('name')->implode(' ') }}"
                   class="product-cat-card group block bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden hover:border-yellow-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    
                    {{-- Category Card Content --}}
                    <div class="p-6">
                        {{-- Icon/Image Placeholder --}}
                        <div class="w-16 h-16 rounded-full bg-yellow-500/20 flex items-center justify-center mx-auto mb-4 group-hover:bg-yellow-500/30 transition-colors duration-300">
                            <span class="text-2xl font-bold text-yellow-500">
                                {{ substr($category->name, 0, 2) }}
                            </span>
                        </div>

                        {{-- Category Name --}}
                        <h3 class="text-lg font-bold text-white text-center group-hover:text-yellow-500 transition-colors duration-300">
                            {{ $category->name }}
                        </h3>

                        {{-- Category Description --}}
                        @if($category->description)
                            <p class="text-sm text-slate-400 text-center mt-2 line-clamp-2">
                                {{ $category->description }}
                            </p>
                        @endif

                        {{-- Stats --}}
                        <div class="flex items-center justify-center gap-4 mt-4 pt-4 border-t border-slate-700">
                            <div class="text-center">
                                <span class="block text-2xl font-bold text-yellow-500">
                                    {{ $category->products->count() }}
                                </span>
                                <span class="text-xs text-slate-400">Products</span>
                            </div>
                            <div class="text-center">
                                <span class="block text-2xl font-bold text-green-500">
                                    {{ $category->products->where('is_available', 1)->count() }}
                                </span>
                                <span class="text-xs text-slate-400">Available</span>
                            </div>
                        </div>

                        {{-- View Button --}}
                        <div class="mt-4 text-center">
                            <span class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg group-hover:bg-yellow-600 transition-all duration-300">
                                View Products
                                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-slate-800 rounded-2xl border border-slate-700">
            <i class="fas fa-folder-open text-5xl text-slate-600 mb-4 block"></i>
            <h3 class="text-xl font-semibold text-slate-300 mb-2">No Categories Found</h3>
            <p class="text-slate-400">Please add some categories to get started.</p>
            <a href="{{ route('categories.create') }}" class="inline-block mt-4 px-6 py-2 bg-yellow-500 text-slate-900 rounded-lg font-semibold hover:bg-yellow-600 transition">
                Create Category
            </a>
        </div>
    @endif
</div>

<style>
    /* Line clamp for description */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Custom scrollbar */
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
    
    ::-webkit-scrollbar-thumb:hover {
        background: #ca8a04;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection