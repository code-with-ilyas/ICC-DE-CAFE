@extends('layouts.auth')

@section('page_title', 'Waiters')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow" style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-user-tie text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Waiters</h1>
                    <p class="text-slate-400 text-xs sm:text-sm">Waiter naam add karen, order ke time select karen.</p>
                </div>
            </div>
            <form method="GET" action="{{ route('waiters.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search waiter name..."
                       class="t-input px-3.5 py-2 rounded-xl text-sm" oninput="clearTimeout(window._wst);window._wst=setTimeout(()=>this.form.submit(),500)">
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="bg-red-500/15 border-l-4 border-red-500 text-red-300 p-4 rounded-xl text-sm">
            @foreach($errors->all() as $err) <div>{{ $err }}</div> @endforeach
        </div>
    @endif

    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <h2 class="text-white font-bold mb-4"><i class="fas fa-plus text-yellow-500"></i> Add Waiter</h2>
        <form method="POST" action="{{ route('waiters.store') }}" class="flex flex-wrap items-end gap-3">
            @csrf
            <div class="flex-1 min-w-[220px]">
                <label class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">Waiter Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Ali"
                       class="w-full px-3.5 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-300 pb-2.5">
                <input type="checkbox" name="is_active" value="1" checked class="accent-amber-400"> Active
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-extrabold shadow" style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                <i class="fas fa-save"></i> Add Waiter
            </button>
        </form>
    </div>

    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-900 text-slate-300 text-left">
                        <th class="px-4 py-3">S.No</th>
                        <th class="px-4 py-3">Waiter Name</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($waiters as $i => $waiter)
                        <tr class="border-t border-slate-700 text-slate-200">
                            <td class="px-4 py-3">{{ $waiters->firstItem() + $i }}</td>
                            <td class="px-4 py-3 font-semibold text-white">{{ $waiter->name }}</td>
                            <td class="px-4 py-3">
                                @if($waiter->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">Active</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-500/15 text-slate-300 border border-slate-500/30">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <button type="button" onclick="document.getElementById('edit-waiter-{{ $waiter->id }}').classList.toggle('hidden')"
                                            class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-700 hover:bg-slate-600 text-amber-300 border border-amber-400/30">
                                        <i class="fas fa-pen"></i> Edit
                                    </button>
                                    <form method="POST" action="{{ route('waiters.destroy', $waiter) }}" onsubmit="return confirm('Delete waiter {{ $waiter->name }}? Old orders will keep this name in history.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-500/15 hover:bg-red-500/25 text-red-300 border border-red-500/30">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="edit-waiter-{{ $waiter->id }}" class="hidden border-t border-slate-700 bg-slate-900/60">
                            <td colspan="4" class="px-4 py-3">
                                <form method="POST" action="{{ route('waiters.update', $waiter) }}" class="flex flex-wrap items-end gap-3">
                                    @csrf @method('PUT')
                                    <div class="flex-1 min-w-[220px]">
                                        <label class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">Waiter Name *</label>
                                        <input type="text" name="name" value="{{ $waiter->name }}" required
                                               class="w-full px-3.5 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                    </div>
                                    <label class="inline-flex items-center gap-2 text-sm text-slate-300 pb-2.5">
                                        <input type="checkbox" name="is_active" value="1" {{ $waiter->is_active ? 'checked' : '' }} class="accent-amber-400"> Active
                                    </label>
                                    <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-extrabold shadow" style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                                        <i class="fas fa-save"></i> Save
                                    </button>
                                    <button type="button" onclick="document.getElementById('edit-waiter-{{ $waiter->id }}').classList.add('hidden')"
                                            class="px-4 py-2.5 rounded-lg text-sm font-bold bg-slate-700 text-slate-200">Cancel</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-slate-700"><td colspan="4" class="px-4 py-6 text-center text-slate-400">No waiters yet. Upar se pehla waiter add karen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($waiters->hasPages())
            <div class="px-4 py-3 border-t border-slate-700">{{ $waiters->links() }}</div>
        @endif
    </div>
</div>
@endsection
