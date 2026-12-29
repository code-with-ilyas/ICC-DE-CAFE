@extends('layouts.auth')

@section('page_title', 'Table & Floor Status Board')

@section('content')
@php
    $occupiedCount = 0;
    foreach ($tables as $t) {
        if (!empty($ordersByTable[strtolower(trim($t->code))]) || !empty($ordersByTable[strtolower(trim($t->name))])) {
            $occupiedCount++;
        }
    }
    $vacantCount = max(0, $tables->count() - $occupiedCount);
@endphp

<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Header -->
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow"
                     style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-chair text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Cafe Floor &amp; Table Status Board</h1>
                    <p class="text-slate-400 text-xs sm:text-sm">Visual live status of occupied vs vacant tables — click any vacant table to start a POS bill.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-3 py-1.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-bold text-emerald-300">
                    Vacant: {{ $vacantCount }}
                </span>
                <span class="px-3 py-1.5 rounded-xl bg-amber-400/15 border border-amber-400/30 text-xs font-bold text-amber-300">
                    Occupied: {{ $occupiedCount }}
                </span>
                @if(auth()->user()->hasPermission('tables.manage'))
                    <button type="button" onclick="openAddTableModal()"
                            class="px-4 py-2 rounded-xl text-xs font-extrabold shadow"
                            style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                        <i class="fas fa-plus mr-1"></i> Add Table
                    </button>
                @endif
            </div>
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

    <!-- Floor Grid by Section -->
    @foreach($tables->groupBy('section') as $section => $sectionTables)
        <div class="space-y-3">
            <h2 class="text-xs font-bold uppercase tracking-widest text-amber-300 flex items-center gap-2">
                <i class="fas fa-layer-group"></i> {{ $section }} ({{ $sectionTables->count() }} tables)
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($sectionTables as $table)
                    @php
                        $matched = $ordersByTable[strtolower(trim($table->code))]
                            ?? ($ordersByTable[strtolower(trim($table->name))] ?? []);
                        $isOccupied = count($matched) > 0;
                        $runningTotal = collect($matched)->sum('total_amount');
                        $firstOrder = $matched[0] ?? null;
                    @endphp

                    <div class="bg-slate-800 rounded-2xl border-2 {{ $isOccupied ? 'border-amber-400/60' : 'border-emerald-500/35' }} p-4 shadow-xl flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-lg font-extrabold text-white">{{ $table->name }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $isOccupied ? 'bg-amber-400/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300' }}">
                                    {{ $isOccupied ? 'Occupied' : 'Vacant' }}
                                </span>
                            </div>

                            <div class="text-xs text-slate-400 mb-3">
                                Code: <strong class="text-slate-200">{{ $table->code }}</strong> &bull;
                                <i class="fas fa-users text-[10px]"></i> {{ $table->capacity }} Seats
                            </div>

                            @if($isOccupied && $firstOrder)
                                <div class="bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-xs space-y-1 mb-3">
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Active Bill:</span>
                                        <span class="font-bold text-white">#{{ $firstOrder->id }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Running Total:</span>
                                        <span class="font-extrabold text-amber-400">{{ $currency }} {{ number_format($runningTotal, 0) }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-400 truncate">
                                        {{ $firstOrder->customer_name }} ({{ $firstOrder->created_at->diffForHumans() }})
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center gap-1.5 pt-2 border-t border-slate-700">
                            @if($isOccupied && $firstOrder)
                                <a href="{{ route('orders.edit', $firstOrder) }}"
                                   class="flex-1 text-center py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold">
                                    Edit Bill
                                </a>
                                <a href="{{ route('orders.print', $firstOrder->id) }}" target="_blank"
                                   class="px-2.5 py-1.5 rounded-lg bg-yellow-500 hover:bg-yellow-400 text-slate-900 text-xs font-bold">
                                    Print
                                </a>
                            @else
                                <a href="{{ route('orders.create', ['table' => $table->code]) }}"
                                   class="flex-1 text-center py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition">
                                    <i class="fas fa-plus mr-1"></i> Start Order
                                </a>
                                @if(auth()->user()->hasPermission('tables.manage'))
                                    <form method="POST" action="{{ route('tables.destroy', $table) }}" onsubmit="return confirm('Remove {{ $table->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-2 rounded-lg bg-slate-700 hover:bg-red-600 text-slate-300 hover:text-white text-xs">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

@if(auth()->user()->hasPermission('tables.manage'))
<div id="addTableModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-700 mb-4">
            <h3 class="text-base font-bold text-white">Add Cafe Table</h3>
            <button type="button" onclick="closeAddTableModal()" class="text-slate-400 hover:text-white text-xl">&times;</button>
        </div>
        <form method="POST" action="{{ route('tables.store') }}" class="space-y-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Table Code *</label>
                    <input type="text" name="code" required placeholder="e.g. 9, G-1" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Display Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Table 9" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Capacity (Seats) *</label>
                    <input type="number" name="capacity" required min="1" value="4" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Section *</label>
                    <input type="text" name="section" required value="Main Hall" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-slate-700">
                <button type="button" onclick="closeAddTableModal()" class="px-4 py-2 bg-slate-700 text-white rounded-xl text-xs">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-yellow-500 text-slate-900 font-bold rounded-xl text-xs">Save Table</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openAddTableModal() {
        document.getElementById('addTableModal').classList.remove('hidden');
        document.getElementById('addTableModal').classList.add('flex');
    }
    function closeAddTableModal() {
        document.getElementById('addTableModal').classList.add('hidden');
        document.getElementById('addTableModal').classList.remove('flex');
    }
</script>
@endif
@endsection
