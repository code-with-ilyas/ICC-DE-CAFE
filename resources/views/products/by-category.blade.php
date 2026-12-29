@extends('layouts.auth')

@section('content')
<div class="p-6 bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen">

    {{-- Header with Gradient and Back Button --}}
    <div class="relative overflow-hidden bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl shadow-2xl mb-8 border border-white/10">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 -right-20 w-96 h-96 bg-yellow-500 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-blue-500 rounded-full blur-3xl animate-pulse delay-1000"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-purple-500 rounded-full blur-3xl opacity-30"></div>
        </div>
        
        <div class="relative px-8 py-7">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    {{-- Back Button --}}
                    <a href="{{ route('products.index') }}" 
                       class="group inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-xl backdrop-blur-sm border border-white/10 hover:border-white/20 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                        <i class="fas fa-arrow-left text-sm group-hover:-translate-x-1 transition-transform duration-300"></i>
                        <span>Back to Categories</span>
                    </a>
                    
                    <div class="hidden sm:block w-px h-10 bg-gradient-to-b from-transparent via-white/20 to-transparent"></div>
                    
                    {{-- Category Info --}}
                    <div class="flex items-center gap-4">
                        <div class="relative w-14 h-14 rounded-2xl bg-gradient-to-br from-yellow-500/30 to-yellow-600/10 flex items-center justify-center border border-yellow-500/30 shadow-lg shadow-yellow-500/10">
                            <i class="fas fa-tag text-yellow-400 text-2xl"></i>
                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-yellow-500 rounded-full animate-ping opacity-75"></div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-2">
                                {{ $category->name }}
                                <span class="text-xs font-normal text-slate-400 bg-white/5 px-2 py-0.5 rounded-full border border-white/5">
                                    ID: {{ $category->category_id }}
                                </span>
                            </h2>
                            <p class="text-slate-400 text-sm flex items-center gap-2">
                                <i class="fas fa-box text-xs"></i> 
                                <span>{{ $category->products->count() }} products</span>
                                <span class="w-1 h-1 bg-slate-600 rounded-full"></span>
                                <i class="fas fa-user text-xs"></i>
                                <span>Active</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Stats & Actions --}}
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Available Count --}}
                    <div class="flex items-center gap-2.5 px-4 py-2.5 bg-emerald-500/10 rounded-xl backdrop-blur-sm border border-emerald-500/20 hover:border-emerald-500/40 transition-all duration-300">
                        <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>
                        <span class="text-sm font-semibold text-emerald-400">
                            {{ $category->products->where('is_available', 1)->count() }} Available
                        </span>
                    </div>

                    {{-- Add Product Button --}}
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-slate-900 
                              bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-400
                              rounded-xl shadow-lg hover:shadow-yellow-500/30 transition-all duration-300 hover:scale-105 active:scale-95">
                        <i class="fas fa-plus text-xs"></i> 
                        <span>Add Product</span>
                    </a>
                </div>
            </div>

            {{-- Breadcrumb --}}
            <div class="mt-4 pt-4 border-t border-white/5 flex items-center gap-2 text-xs text-slate-500">
                <span class="text-slate-400">Home</span>
                <i class="fas fa-chevron-right text-[10px] text-slate-600"></i>
                <a href="{{ route('products.index') }}" class="text-slate-400 hover:text-yellow-400 transition-colors">Categories</a>
                <i class="fas fa-chevron-right text-[10px] text-slate-600"></i>
                <span class="text-yellow-400 font-medium">{{ $category->name }}</span>
            </div>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="mb-6 px-6 py-4 bg-emerald-500/10 border-l-4 border-emerald-500 rounded-xl backdrop-blur-sm flex items-center gap-3 animate-fadeIn">
        <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
        <span class="text-emerald-400 font-medium">{{ session('success') }}</span>
        <button onclick="this.parentElement.style.display='none'" class="ml-auto text-emerald-400/50 hover:text-emerald-400 transition-colors">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    {{-- Category Description --}}
    @if($category->description)
        <div class="mb-6 px-6 py-4 bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-yellow-500/10 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-info-circle text-yellow-500"></i>
                </div>
                <div>
                    <p class="text-slate-600 leading-relaxed">{{ $category->description }}</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Products Grid --}}
    @if($category->products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($category->products as $product)
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-2xl border border-slate-200 hover:border-yellow-300 transition-all duration-500 hover:-translate-y-2 overflow-hidden">
                    
                    {{-- Product Image with Gradient Overlay --}}
                    <div class="relative h-52 bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center overflow-hidden">
                        <!-- Animated background pattern -->
                        <div class="absolute inset-0 opacity-5">
                            <div class="absolute inset-0" style="background-image: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 50%)"></div>
                        </div>
                        
                        <i class="fas fa-box-open text-7xl text-white/10 group-hover:text-white/20 transition-all duration-700 group-hover:scale-110"></i>
                        
                        {{-- Status Badge --}}
                        <div class="absolute top-4 right-4">
                            @if($product->is_available)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold bg-emerald-500/90 text-white rounded-full shadow-lg backdrop-blur-sm border border-emerald-400/20">
                                    <i class="fas fa-circle text-[6px]"></i> In Stock
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold bg-rose-500/90 text-white rounded-full shadow-lg backdrop-blur-sm border border-rose-400/20">
                                    <i class="fas fa-circle text-[6px]"></i> Out of Stock
                                </span>
                            @endif
                        </div>

                        {{-- Product ID --}}
                        <div class="absolute bottom-4 left-4 text-xs text-white/30 font-mono bg-black/20 px-3 py-1 rounded-full backdrop-blur-sm">
                            #{{ $product->product_id }}
                        </div>

                        {{-- Hover Overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>

                    {{-- Product Details --}}
                    <div class="p-5">
                        <div class="mb-3">
                            <h3 class="text-lg font-bold text-slate-800 leading-tight group-hover:text-yellow-600 transition-colors duration-300">
                                {{ $product->name }}
                            </h3>
                            @if($product->description)
                                <p class="text-sm text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
                                    {{ $product->description }}
                                </p>
                            @endif
                        </div>

                        {{-- Price & Meta --}}
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <div>
                                <span class="text-2xl font-extrabold text-yellow-600">
                                    Rs {{ number_format($product->price, 2) }}
                                </span>
                                <span class="text-xs text-slate-400 ml-2">/ unit</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-slate-400">
                                <i class="far fa-calendar-alt"></i>
                                <span>{{ $product->updated_at->format('M d, Y') }}</span>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="mt-4 grid grid-cols-3 gap-2">
                            <a href="{{ route('products.show', $product->product_id) }}"
                               class="flex items-center justify-center gap-1.5 px-3 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-blue-600/30 hover:scale-105 active:scale-95">
                                <i class="fas fa-eye text-xs"></i>
                                <span>View</span>
                            </a>
                            <a href="{{ route('products.edit', $product->product_id) }}"
                               class="flex items-center justify-center gap-1.5 px-3 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-indigo-600/30 hover:scale-105 active:scale-95">
                                <i class="fas fa-edit text-xs"></i>
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('products.destroy', $product->product_id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');"
                                  class="block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full flex items-center justify-center gap-1.5 px-3 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-rose-600/30 hover:scale-105 active:scale-95">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                    <span>Delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Empty State --}}
        <div class="text-center py-20 bg-white rounded-2xl border border-slate-200 shadow-sm">
            <div class="relative inline-block">
                <div class="w-28 h-28 bg-gradient-to-br from-slate-100 to-slate-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-box-open text-5xl text-slate-400"></i>
                </div>
                <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-plus text-white text-xs"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-slate-700 mb-2">No Products in This Category</h3>
            <p class="text-slate-500 mb-6 max-w-md mx-auto">Start adding products to this category. Your products will appear here once you create them.</p>
            <a href="{{ route('products.create') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-400 text-slate-900 font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-yellow-500/30 hover:scale-105 active:scale-95">
                <i class="fas fa-plus"></i> Add Your First Product
            </a>
        </div>
    @endif

    {{-- Footer Stats --}}
    @if($category->products->count() > 0)
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center">
                    <i class="fas fa-box text-blue-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Total Products</p>
                    <p class="text-xl font-bold text-slate-800">{{ $category->products->count() }}</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                    <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Available</p>
                    <p class="text-xl font-bold text-emerald-600">{{ $category->products->where('is_available', 1)->count() }}</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-rose-500/10 flex items-center justify-center">
                    <i class="fas fa-times-circle text-rose-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Out of Stock</p>
                    <p class="text-xl font-bold text-rose-600">{{ $category->products->where('is_available', 0)->count() }}</p>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fadeIn {
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    .delay-1000 {
        animation-delay: 1s;
    }

    /* Line clamp for description */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Card hover effects */
    .group {
        transform: translateY(0);
    }

    /* Responsive */
    @media (max-width: 640px) {
        .grid {
            grid-template-columns: 1fr;
        }
        
        .flex-wrap {
            flex-wrap: wrap;
        }
        
        .grid-cols-3 {
            grid-template-columns: 1fr 1fr;
        }
        
        .grid-cols-3 form:last-child {
            grid-column: span 2;
        }
        
        .hidden\:sm\:block {
            display: none;
        }
    }
</style>
@endsection