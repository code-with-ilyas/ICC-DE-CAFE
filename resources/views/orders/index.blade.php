@extends('layouts.auth')

@section('content')
<div class="p-4 bg-white min-h-screen">

    <div class="bg-slate-800 rounded-xl shadow-lg border border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 border-b border-slate-700">
            <h2 class="text-base font-bold text-white tracking-tight">
                Orders List
            </h2>

            <a href="{{ route('orders.create') }}"
                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-slate-900 
                      bg-yellow-500 hover:bg-yellow-600 
                      rounded-lg shadow hover:shadow-md transition duration-200">
                + Add Order
            </a>
        </div>

        {{-- Live Search & Smart Filter Bar --}}
        <div class="px-4 py-3 bg-slate-900/60 border-b border-slate-700">
            <form method="GET" action="{{ route('orders.index') }}" class="flex flex-wrap items-end gap-2.5">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[10px] uppercase tracking-wider text-slate-400 mb-1">Live Search Order / Customer / Item</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           data-live-filter="#ordersTableBody > tr.order-filter-row"
                           placeholder="Order #, customer, table, waiter or item..."
                           class="t-input w-full px-3 py-1.5 rounded-lg text-xs">
                </div>
                <div class="w-40">
                    <label class="block text-[10px] uppercase tracking-wider text-slate-400 mb-1">Waiter</label>
                    <select name="waiter" class="t-input w-full px-2.5 py-1.5 rounded-lg text-xs">
                        <option value="">All Waiters</option>
                        @foreach($waiters ?? [] as $w)
                            <option value="{{ $w }}" {{ request('waiter') === $w ? 'selected' : '' }}>{{ $w }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-40">
                    <label class="block text-[10px] uppercase tracking-wider text-slate-400 mb-1">Print Status</label>
                    <select name="status" class="t-input w-full px-2.5 py-1.5 rounded-lg text-xs">
                        <option value="unprinted" {{ ($status ?? 'unprinted') === 'unprinted' ? 'selected' : '' }}>Active (Unprinted)</option>
                        <option value="printed" {{ ($status ?? '') === 'printed' ? 'selected' : '' }}>Printed Today</option>
                        <option value="all" {{ ($status ?? '') === 'all' ? 'selected' : '' }}>All Today</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-1.5 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-lg text-xs transition">
                    <i class="fas fa-search mr-1"></i> Filter
                </button>
                <a href="{{ route('orders.index') }}" class="px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-white rounded-lg text-xs transition">
                    Reset
                </a>
            </form>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="bg-green-500/20 border-l-4 border-green-500 text-green-400 p-3 m-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
        <div class="bg-red-500/20 border-l-4 border-red-500 text-red-400 p-3 m-3 rounded-lg text-sm">
            {{ session('error') }}
        </div>
        @endif

        {{-- Table --}}
        <div>
            <table class="w-full text-xs text-slate-300">

                <thead class="bg-slate-900 text-[10px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-2 py-2 text-left">#</th>
                        <th class="px-2 py-2 text-left">Customer</th>
                        <th class="px-2 py-2 text-left">Table</th>
                        <th class="px-2 py-2 text-left">Waiter</th>
                        <th class="px-2 py-2 text-left">Products</th>
                        <th class="px-2 py-2 text-left">Qty</th>
                        <th class="px-2 py-2 text-left">Total</th>
                        <th class="px-2 py-2 text-left">Time</th>
                        <th class="px-2 py-2 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody id="ordersTableBody" class="divide-y divide-slate-700 text-xs">

                    @forelse ($orders as $index => $order)
                    <tr class="order-filter-row hover:bg-slate-700/50 transition" id="order-row-{{ $order->id }}">

                        <td class="px-2 py-1.5 whitespace-nowrap text-center">
                            {{ $orders->firstItem() + $index }}
                        </td>

                        <td class="px-2 py-1.5 font-medium text-white whitespace-nowrap">
                            {{ $order->customer_name }}
                        </td>

                        <td class="px-2 py-1.5 whitespace-nowrap">
                            {{ $order->table_number ?? '-' }}
                        </td>

                        <td class="px-2 py-1.5 font-medium text-white whitespace-nowrap">
                            {{ $order->waiter_name ?? '-' }}
                        </td>

                        {{-- Products Column - Display items one after another --}}
                        <td class="px-2 py-1.5">
                            <div class="space-y-0.5">
                                @foreach($order->items as $item)
                                    <div class="text-xs text-slate-300">
                                        {{ $item->product->name }}
                                    </div>
                                @endforeach
                            </div>
                        </td>

                        {{-- Qty Column - Display quantities one after another --}}
                        <td class="px-2 py-1.5">
                            <div class="space-y-0.5">
                                @foreach($order->items as $item)
                                    <div class="text-xs text-center text-yellow-500 font-medium">
                                        ×{{ $item->quantity }}
                                    </div>
                                @endforeach
                            </div>
                        </td>

                        <td class="px-2 py-1.5 font-semibold text-yellow-500 whitespace-nowrap">
                            <div>Rs {{ number_format($order->total_amount, 2) }}</div>
                            @if(!empty($order->payment_method))
                                <div class="text-[10px] font-bold uppercase text-slate-400">
                                    {{ $order->payment_method }}
                                    @if(($order->kitchen_status ?? 'pending') !== 'pending')
                                        &bull; <span class="text-emerald-400">{{ $order->kitchen_status }}</span>
                                    @endif
                                </div>
                            @endif
                        </td>

                        <td class="px-2 py-1.5 whitespace-nowrap text-slate-400">
                            {{ $order->created_at->format('h:i A') }}
                        </td>

                        <td class="px-2 py-1.5 text-center whitespace-nowrap">
                            <div class="flex justify-center items-center gap-0.5 whitespace-nowrap">
                                <!-- Edit Button -->
                                <a href="{{ route('orders.edit', $order) }}"
                                    class="px-1.5 py-0.5 text-[9px] font-semibold text-white bg-indigo-600 rounded hover:bg-indigo-700 transition">
                                    Edit
                                </a>

                                <!-- Kitchen Print Button -->
                                <a href="{{ route('orders.kitchen.print', $order->id) }}"
                                    class="px-1.5 py-0.5 text-[9px] font-semibold text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                                    Kitchen
                                </a>

                                <!-- Receipt Print Button -->
                                <a href="{{ route('orders.print', $order) }}"
                                    class="px-1.5 py-0.5 text-[9px] font-semibold text-white bg-amber-500 rounded hover:bg-amber-600 transition">
                                    Receipt
                                </a>

                                @if(auth()->user()->hasPermission('orders.delete'))
                                <!-- Delete Form -->
                                <form id="delete-form-{{ $order->id }}"
                                    action="{{ route('orders.destroy', $order) }}"
                                    method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                <!-- Delete Button -->
                                <button type="button"
                                    onclick="confirmDelete({{ $order->id }})"
                                    class="px-1.5 py-0.5 text-[9px] font-semibold text-white bg-red-600 rounded hover:bg-red-700 transition">
                                    Delete
                                </button>
                                @endif
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-6 text-center text-slate-500 text-sm">
                            No Orders Found
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="flex flex-col md:flex-row items-center justify-between gap-3 px-4 py-2.5 bg-slate-900 border-t border-slate-700 text-xs">
            <div class="font-semibold text-slate-300">
                Grand Total:
                <span class="text-yellow-500 font-bold">
                    Rs {{ number_format($orders->sum('total_amount'), 2) }}
                </span>
            </div>

            <div class="text-xs">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        </div>

    </div>

</div>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmDelete(orderId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            backdrop: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + orderId).submit();
            }
        });
    }
</script>

<style>
    /* Compact Pagination */
    .pagination {
        display: flex;
        gap: 3px;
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
        padding: 3px 8px;
        font-size: 10px;
        font-weight: 500;
        border-radius: 4px;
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