@extends('layouts.auth')

@section('page_title', 'Customer CRM, Loyalty & Credits')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Header -->
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow"
                     style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-address-book text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Customer CRM, Loyalty &amp; Credit Ledger</h1>
                    <p class="text-slate-400 text-xs sm:text-sm">Manage regular customer profiles, loyalty points, order history &amp; credit/due settlements.</p>
                </div>
            </div>

            @if(auth()->user()->hasPermission('customers.manage'))
                <div class="flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('customers.sync') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-700 text-amber-300 border border-amber-400/30 text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fas fa-arrows-rotate"></i> Sync From Orders
                        </button>
                    </form>
                    <button type="button" onclick="openCustomerCreateModal()"
                            class="px-4 py-2 rounded-xl text-xs font-extrabold shadow flex items-center gap-1.5"
                            style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                        <i class="fas fa-user-plus"></i> Add Customer
                    </button>
                </div>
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
            <div class="text-xs text-slate-400">Saved Customers</div>
            <div class="text-2xl font-black text-white mt-1">{{ number_format($stats['total_customers']) }}</div>
        </div>
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
            <div class="text-xs text-slate-400">Total Loyalty Points</div>
            <div class="text-2xl font-black text-amber-400 mt-1">{{ number_format($stats['total_points']) }}</div>
        </div>
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
            <div class="text-xs text-slate-400">Account Credit Balances</div>
            <div class="text-2xl font-black text-red-400 mt-1">{{ $currency }} {{ number_format($stats['total_credit_balance'], 0) }}</div>
        </div>
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
            <div class="text-xs text-slate-400">Unpaid POS Credit Orders</div>
            <div class="text-2xl font-black text-amber-300 mt-1">{{ $currency }} {{ number_format($stats['unpaid_pos_credit'], 0) }}</div>
        </div>
    </div>

    <!-- Search Filter -->
    <div class="bg-slate-800 rounded-2xl p-4 border border-slate-700">
        <form method="GET" action="{{ route('customers.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-[220px]">
                <input type="text" name="search" value="{{ request('search') }}"
                       data-live-filter="#customersTableBody > tr.cust-filter-row"
                       placeholder="Search customer name, phone or email..."
                       class="t-input w-full px-3.5 py-2 rounded-xl text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer px-3 py-2 rounded-xl bg-slate-900 border border-slate-700">
                <input type="checkbox" name="credit_only" value="1" {{ request('credit_only') ? 'checked' : '' }} class="accent-amber-400">
                Credit Balance &gt; 0 Only
            </label>
            <button type="submit" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm">Filter</button>
            <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-xl text-sm">Reset</a>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-300">
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Phone &amp; Email</th>
                        <th class="px-4 py-3 text-right">Loyalty Points</th>
                        <th class="px-4 py-3 text-right">Credit Balance</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody" class="divide-y divide-slate-700">
                    @forelse($customers as $c)
                        <tr class="cust-filter-row hover:bg-slate-700/40 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('customers.show', $c) }}" class="font-bold text-white hover:text-amber-300">{{ $c->name }}</a>
                                @if($c->address)
                                    <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ $c->address }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-slate-200">{{ $c->phone ?? '—' }}</div>
                                <div class="text-xs text-slate-400">{{ $c->email ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <span class="px-2.5 py-1 rounded-full bg-amber-400/15 text-amber-300 font-bold text-xs">
                                    {{ number_format($c->loyalty_points) }} pts
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-mono font-bold {{ $c->credit_balance > 0 ? 'text-red-400' : 'text-emerald-400' }}">
                                {{ $currency }} {{ number_format($c->credit_balance, 2) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center items-center gap-1.5">
                                    <a href="{{ route('customers.show', $c) }}" class="px-2.5 py-1 bg-slate-700 hover:bg-slate-600 text-white rounded-lg text-xs">History</a>
                                    @if(auth()->user()->hasPermission('customers.manage'))
                                        <button type="button"
                                                data-update-url="{{ route('customers.update', $c) }}"
                                                data-customer="{{ json_encode($c) }}"
                                                onclick="openCustomerEditModal(this)"
                                                class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold">Edit</button>
                                        <form method="POST" action="{{ route('customers.destroy', $c) }}" onsubmit="return confirm('Delete customer {{ $c->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-red-600 hover:bg-red-500 text-white rounded-lg text-xs font-semibold">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-400">
                                No customers saved yet. Click <strong>Sync From Orders</strong> above to import from your live orders!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-700">{{ $customers->links() }}</div>
    </div>

    <!-- Unpaid POS Credit Orders -->
    @if($unpaidCreditOrders->count() > 0)
        <div class="bg-slate-800 rounded-2xl shadow-xl border border-red-500/30 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                <h2 class="text-base font-bold text-red-300">Unpaid POS Credit / Due Bills ({{ $unpaidCreditOrders->count() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-slate-300">
                    <thead class="bg-slate-900 text-[11px] uppercase text-yellow-500">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Order #</th>
                            <th class="px-4 py-2.5 text-left">Customer</th>
                            <th class="px-4 py-2.5 text-left">Date</th>
                            <th class="px-4 py-2.5 text-right">Due Amount</th>
                            <th class="px-4 py-2.5 text-center">Settle</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @foreach($unpaidCreditOrders as $uo)
                            <tr>
                                <td class="px-4 py-2.5 font-bold text-white">#{{ $uo->id }}</td>
                                <td class="px-4 py-2.5">{{ $uo->customer_name }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-400">{{ $uo->created_at->format('d M Y h:i A') }}</td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold text-red-400">{{ $currency }} {{ number_format($uo->total_amount, 2) }}</td>
                                <td class="px-4 py-2.5 text-center">
                                    @if(auth()->user()->hasPermission('customers.manage'))
                                        <form method="POST" action="{{ route('customers.order.paid', $uo) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-bold">Mark Paid</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<!-- Create / Edit Customer Modal -->
@if(auth()->user()->hasPermission('customers.manage'))
<div id="customerModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-lg p-6 shadow-2xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-700 mb-4">
            <h3 id="customerModalTitle" class="text-base font-bold text-white">Add Customer</h3>
            <button type="button" onclick="closeCustomerModal()" class="text-slate-400 hover:text-white text-xl">&times;</button>
        </div>
        <form id="customerModalForm" method="POST" action="{{ route('customers.store') }}" class="space-y-3.5">
            @csrf
            <input type="hidden" id="customerMethodSpoof" name="_method" value="POST" disabled>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Full Name *</label>
                    <input type="text" id="cust_name" name="name" required class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Phone</label>
                    <input type="text" id="cust_phone" name="phone" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Email</label>
                    <input type="email" id="cust_email" name="email" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Loyalty Points</label>
                    <input type="number" min="0" id="cust_points" name="loyalty_points" value="0" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Credit Balance</label>
                    <input type="number" step="0.01" min="0" id="cust_credit" name="credit_balance" value="0" class="t-input w-full px-3 py-2 rounded-xl text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs text-slate-300 mb-1">Address</label>
                <input type="text" id="cust_address" name="address" class="t-input w-full px-3 py-2 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-300 mb-1">Notes</label>
                <textarea id="cust_notes" name="notes" rows="2" class="t-input w-full px-3 py-2 rounded-xl text-sm"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-slate-700">
                <button type="button" onclick="closeCustomerModal()" class="px-4 py-2 bg-slate-700 text-white rounded-xl text-xs">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-yellow-500 text-slate-900 font-bold rounded-xl text-xs">Save Customer</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openCustomerCreateModal() {
        document.getElementById('customerModalTitle').textContent = 'Add Customer';
        document.getElementById('customerModalForm').action = @json(route('customers.store'));
        const spoof = document.getElementById('customerMethodSpoof');
        spoof.disabled = true; spoof.value = 'POST';
        ['cust_name','cust_phone','cust_email','cust_address','cust_notes'].forEach(id => document.getElementById(id).value = '');
        document.getElementById('cust_points').value = 0;
        document.getElementById('cust_credit').value = 0;
        document.getElementById('customerModal').classList.remove('hidden');
        document.getElementById('customerModal').classList.add('flex');
    }

    function openCustomerEditModal(btn) {
        const c = JSON.parse(btn.getAttribute('data-customer') || '{}');
        document.getElementById('customerModalTitle').textContent = 'Edit Customer';
        document.getElementById('customerModalForm').action = btn.getAttribute('data-update-url');
        const spoof = document.getElementById('customerMethodSpoof');
        spoof.disabled = false; spoof.value = 'PUT';
        document.getElementById('cust_name').value = c.name || '';
        document.getElementById('cust_phone').value = c.phone || '';
        document.getElementById('cust_email').value = c.email || '';
        document.getElementById('cust_address').value = c.address || '';
        document.getElementById('cust_notes').value = c.notes || '';
        document.getElementById('cust_points').value = c.loyalty_points || 0;
        document.getElementById('cust_credit').value = c.credit_balance || 0;
        document.getElementById('customerModal').classList.remove('hidden');
        document.getElementById('customerModal').classList.add('flex');
    }

    function closeCustomerModal() {
        document.getElementById('customerModal').classList.add('hidden');
        document.getElementById('customerModal').classList.remove('flex');
    }
</script>
@endif
@endsection
