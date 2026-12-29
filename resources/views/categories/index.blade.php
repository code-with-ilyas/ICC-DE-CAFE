@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white-900 min-h-screen">

    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700">
            <h2 class="text-lg font-bold text-white tracking-tight">
                Categories Management
            </h2>

            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-900 
                      bg-yellow-500 hover:bg-yellow-600 
                      rounded-lg shadow hover:shadow-md transition duration-200">
                + Add New Category
            </a>
        </div>

        {{-- Messages --}}
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 text-sm bg-green-500/20 border-l-4 border-green-500 text-green-400 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 px-4 py-3 text-sm bg-red-500/20 border-l-4 border-red-500 text-red-400 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        {{-- Live Search Bar --}}
        <div class="px-6 py-4 bg-slate-900/50 border-b border-slate-700">
            <form method="GET" action="{{ route('categories.index') }}" class="flex flex-wrap items-center gap-3">
                <div class="flex-1 min-w-[220px]">
                    <input type="text" name="search" value="{{ $search ?? request('search') }}"
                           data-live-filter="#categoriesTableBody > tr.category-filter-row"
                           placeholder="Live search category name or description..."
                           class="t-input w-full px-3.5 py-2 rounded-xl text-sm">
                </div>
                <button type="submit" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm transition">
                    <i class="fas fa-search mr-1"></i> Search
                </button>
                <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-xl text-sm transition">Reset</a>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto px-6 pb-6 pt-4">
            <table class="min-w-full text-sm text-slate-300">

                {{-- Table Head --}}
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left whitespace-nowrap">S.No</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Description</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Created</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                {{-- Table Body --}}
                <tbody id="categoriesTableBody" class="divide-y divide-slate-700 text-[13px]">
                    @forelse ($categories as $category)
                        <tr class="category-filter-row hover:bg-slate-700/50 transition">

                            <td class="px-4 py-3 text-slate-400">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-white">
                                {{ $category->name }}
                            </td>

                            <td class="px-4 py-3 text-slate-400 max-w-xs truncate">
                                {{ $category->description ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-slate-400 whitespace-nowrap">
                                {{ $category->created_at ? $category->created_at->format('M d, Y') : '-' }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex gap-2">
                                    <a href="{{ route('categories.show', $category->category_id) }}"
                                       class="px-2 py-1 text-[10px] font-semibold text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                                        View
                                    </a>

                                    <a href="{{ route('categories.edit', $category->category_id) }}"
                                       class="px-2 py-1 text-[10px] font-semibold text-white bg-indigo-600 rounded hover:bg-indigo-700 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category->category_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-2 py-1 text-[10px] font-semibold text-white bg-red-600 rounded hover:bg-red-700 transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500 text-sm">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{-- Footer Section --}}
            @if(method_exists($categories, 'links'))
                <div class="mt-6 flex flex-col md:flex-row items-center justify-between gap-4 bg-slate-900 border-t border-slate-700 px-4 py-3 rounded-b-2xl">
                    <p class="text-sm text-slate-400">
                        Showing {{ $categories->firstItem() ?? 0 }} 
                        to {{ $categories->lastItem() ?? 0 }} 
                        of {{ $categories->total() ?? count($categories) }} results
                    </p>

                    <div>
                        {{ $categories->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>

<style>
    /* Pagination styling */
    .pagination {
        display: flex;
        gap: 5px;
        margin: 0;
        padding: 0;
        justify-content: center;
        flex-wrap: wrap;
    }

    .pagination li {
        list-style: none;
    }

    .pagination li a,
    .pagination li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 8px;
        background: #1e293b;
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid #334155;
    }

    .pagination li.active span {
        background: #eab308;
        color: #0f172a;
        border-color: #eab308;
        font-weight: 600;
    }

    .pagination li a:hover {
        background: #eab308;
        color: #0f172a;
        border-color: #eab308;
    }
    
    .pagination li.disabled span {
        background: #1e293b;
        color: #64748b;
        border-color: #334155;
        cursor: not-allowed;
    }
</style>

@endsection