@extends('layouts.auth')

@section('page_title', 'Suppliers Ledger & Reorder Advisor')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Header -->
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow"
                     style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-truck-field text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Suppliers Payable Ledger &amp; Reorder Advisor</h1>
                    <p class="text-slate-400 text-xs sm:text-sm">Track vendor dues across POs &amp; stock purchases, record payments, and catch low-stock items early.</p>
                </div>
            </div>

            @if(auth()->user()->hasPermission('suppliers.manage'))
                <button type="button" onclick="openSupplierPayModal('')"
                        class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold shadow flex items-center gap-2"
                        style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-money-check-dollar"></i> Record Supplier Payment
                </button>
            @endif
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

    <!-- Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
            <div class="text-xs text-slate-400">Active Suppliers</div>
            <div class="text-2xl font-black text-white mt-1">{{ $totals['supplier_count'] }}</div>
        </div>
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
            <div class="text-xs text-slate-400">PO Total Billed</div>
            <div class="text-2xl font-black text-amber-300 mt-1">{{ $currency }} {{ number_format($totals['total_po_billed'], 0) }}</div>
        </div>
        <div class="bg-slate-800 rounded-2xl border border-red-500/30 p-4">
            <div class="text-xs text-slate-400">Outstanding PO Due</div>
            <div class="text-2xl font-black text-red-400 mt-1">{{ $currency }} {{ number_format($totals['total_po_due'], 0) }}</div>
        </div>
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
            <div class="text-xs text-slate-400">Direct Stock Purchases</div>
            <div class="text-2xl font-black text-emerald-400 mt-1">{{ $currency }} {{ number_format($totals['total_stock_purchases'], 0) }}</div>
        </div>
    </div>

    <!-- Search -->
    <div class="bg-slate-800 rounded-2xl p-4 border border-slate-700">
        <form method="GET" action="{{ route('suppliers.index') }}" class="flex flex-wrap gap-3 items-center">
            <div class="flex-1 min-w-[220px]">
                <input type="text" name="search" value="{{ $search }}"
                       data-live-filter="#suppliersTableBody > tr.sup-filter-row"
                       placeholder="Search supplier name or phone..."
                       class="t-input w-full px-3.5 py-2 rounded-xl text-sm">
            </div>
            <button type="submit" class="px-5 py-2 bg-yellow-500 text-slate-900 font-bold rounded-xl text-sm">Search</button>
            <a href="{{ route('suppliers.index') }}" class="px-4 py-2 bg-slate-700 text-white rounded-xl text-sm">Reset</a>
        </form>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-300">
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Supplier</th>
                        <th class="px-4 py-3 text-center">POs / Stock Bills</th>
                        <th class="px-4 py-3 text-right">PO Billed</th>
                        <th class="px-4 py-3 text-right">PO Paid</th>
                        <th class="px-4 py-3 text-right">PO Due</th>
                        <th class="px-4 py-3 text-right">Stock Spend</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="suppliersTableBody" class="divide-y divide-slate-700">
                    @forelse($suppliers as $s)
                        <tr class="sup-filter-row hover:bg-slate-700/40 transition">
                            <td class="px-4 py-3">
                                <div class="font-bold text-white">{{ $s['name'] }}</div>
                                <div class="text-xs text-slate-400">{{ $s['phone'] ?? '—' }} &bull; Last: {{ $s['last_date'] ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-3 text-center text-xs">
                                <span class="px-2 py-0.5 rounded bg-slate-900 text-amber-300 font-semibold">{{ $s['po_count'] }} PO</span>
                                <span class="px-2 py-0.5 rounded bg-slate-900 text-emerald-300 font-semibold ml-1">{{ $s['stock_count'] }} Stock</span>
                            </td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($s['po_billed'], 0) }}</td>
                            <td class="px-4 py-3 text-right font-mono text-emerald-400">{{ number_format($s['po_paid'], 0) }}</td>
                            <td class="px-4 py-3 text-right font-mono font-bold {{ $s['po_due'] > 0 ? 'text-red-400' : 'text-slate-400' }}">
                                {{ $currency }} {{ number_format($s['po_due'], 2) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono text-sky-400">{{ number_format($s['stock_total'], 0) }}</td>
                            <td class="px-4 py-3 text-center">
                                @if(auth()->user()->hasPermission('suppliers.manage') && $s['po_due'] > 0)
                                    <button type="button"
                                            onclick='openSupplierPayModal(@json($s["name"]), {{ (float) $s["po_due"] }}, @json($s["phone"] ?? ""))'
                                            class="px-3 py-1 bg-yellow-500 hover:bg-yellow-400 text-slate-900 rounded-lg text-xs font-bold">
                                        Pay Due
                                    </button>
                                @else
                                    <span class="text-xs text-slate-500">Settled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No supplier records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Grid: Low-Stock Reorder Advisor + Recent Vendor Payments -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 bg-slate-800 rounded-2xl border border-amber-400/35 overflow-hidden shadow-xl">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                <h2 class="text-base font-bold text-amber-300 flex items-center gap-2">
                    <i class="fas fa-triangle-exclamation"></i> Low-Stock Reorder Advisor (&le; {{ $threshold }})
                </h2>
                @if(auth()->user()->hasPermission('purchases.create'))
                    <a href="{{ route('purchases.create') }}" class="px-3 py-1 rounded-lg bg-yellow-500 text-slate-900 text-xs font-bold">+ Create PO</a>
                @endif
            </div>
            <div class="p-4 space-y-2 text-xs">
                @forelse($lowStocks as $ls)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-red-500/30">
                        <div>
                            <div class="font-bold text-white">{{ $ls->name }}</div>
                            <div class="text-slate-400">{{ $ls->description ?? 'Kitchen Inventory' }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-red-500/20 text-red-300 font-bold">
                            {{ $ls->displayQuantity() }}
                        </span>
                    </div>
                @empty
                    <div class="text-emerald-400 text-center py-6 font-semibold">
                        <i class="fas fa-check-circle mr-1"></i> All stock ingredients are above threshold ({{ $threshold }}).
                    </div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-6 bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700">
                <h2 class="text-base font-bold text-white">Recent Supplier Payments</h2>
            </div>
            <div class="p-4 space-y-2 text-xs">
                @forelse($recentPayments as $sp)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-slate-700">
                        <div>
                            <div class="font-bold text-white">{{ $sp->supplier_name }}</div>
                            <div class="text-slate-400">
                                {{ $sp->payment_date->format('d M Y') }} &bull; {{ strtoupper($sp->payment_method) }}
                                @if($sp->reference) &bull; Ref: {{ $sp->reference }} @endif
                            </div>
                        </div>
                        <span class="font-bold text-emerald-400 font-mono text-sm">{{ $currency }} {{ number_format($sp->amount, 2) }}</span>
                    </div>
                @empty
                    <div class="text-slate-400 text-center py-6">No supplier payments recorded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->hasPermission('suppliers.manage'))
<div id="supplierPayModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-700 mb-4">
            <h3 class="text-base font-bold text-white">Record Supplier Payment</h3>
            <button type="button" onclick="closeSupplierPayModal()" class="text-slate-400 hover:text-white text-xl">&times;</button>
        </div>
        <form method="POST" action="{{ route('suppliers.payments.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs text-slate-300 mb-1">Supplier Name *</label>
                <input type="text" id="pay_sup_name" name="supplier_name" required class="t-input w-full px-3 py-2 rounded-xl text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Amount ({{ $currency }}) *</label>
                    <input type="number" step="0.01" min="0.01" id="pay_sup_amount" name="amount" required class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Date *</label>
                    <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Method *</label>
                    <select name="payment_method" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="easypaisa">EasyPaisa</option>
                        <option value="jazzcash">JazzCash</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Reference #</label>
                    <input type="text" name="reference" placeholder="Optional slip/ref" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
            </div>
            <input type="hidden" id="pay_sup_phone" name="supplier_phone">
            <div>
                <label class="block text-xs text-slate-300 mb-1">Notes</label>
                <input type="text" name="notes" class="t-input w-full px-3 py-2 rounded-xl text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-slate-700">
                <button type="button" onclick="closeSupplierPayModal()" class="px-4 py-2 bg-slate-700 text-white rounded-xl text-xs">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-yellow-500 text-slate-900 font-bold rounded-xl text-xs">Save Payment</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openSupplierPayModal(name, amount, phone) {
        document.getElementById('pay_sup_name').value = name || '';
        document.getElementById('pay_sup_amount').value = amount ? parseFloat(amount).toFixed(2) : '';
        document.getElementById('pay_sup_phone').value = phone || '';
        document.getElementById('supplierPayModal').classList.remove('hidden');
        document.getElementById('supplierPayModal').classList.add('flex');
    }
    function closeSupplierPayModal() {
        document.getElementById('supplierPayModal').classList.add('hidden');
        document.getElementById('supplierPayModal').classList.remove('flex');
    }
</script>
@endif
@endsection
