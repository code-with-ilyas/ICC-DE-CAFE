@extends('layouts.auth')

@section('content')
<div class="flex justify-center py-6 bg-white min-h-screen">
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6 w-full max-w-lg">

        <form id="categoryForm" action="{{ route('categories.update', $category->category_id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Header --}}
            <div class="flex justify-between items-center mb-4">
                <a href="{{ route('categories.index') }}" 
                   class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                    <i class="fas fa-arrow-left mr-1"></i> Show All Categories
                </a>
                <button type="submit" 
                        class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                    <i class="fas fa-save mr-1"></i> Update Category
                </button>
            </div>

            <hr class="mb-4 border-slate-700">

            {{-- Category Name --}}
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-slate-300 mb-1">Category Name</label>
                <input type="text" name="name" id="name" 
                       class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                       value="{{ old('name', $category->name) }}">
                @error('name')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-slate-300 mb-1">Description</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                          placeholder="Enter Description">{{ old('description', $category->description) }}</textarea>
                @error('description')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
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