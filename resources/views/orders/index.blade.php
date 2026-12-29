@extends('layouts.auth')

@section('pos_full_width', '1')

@section('content')
@php
    $oiStats = $stats ?? [
        'today_orders' => $orders->total(),
        'unprinted' => $orders->where('printed', false)->count(),
        'printed' => $orders->where('printed', true)->count(),
        'grand_total' => $orders->sum('total_amount'),
    ];
    $oiUser = auth()->user();
    $oiNav = [
        ['Dashboard', 'dashboard', null],
        ['POS Sale', 'orders.create', 'orders.create'],
        ['Orders', 'orders.index', 'orders.view'],
        ['Tables', 'tables.index', 'tables.view|orders.view'],
        ['Waiters', 'waiters.index', 'orders.view'],
        ['Products', 'products.index', 'products.view'],
        ['Stock', 'stocks.index', 'stocks.view'],
        ['Customers', 'customers.index', 'customers.view'],
    ];
@endphp
<div class="oi-page">
    <div class="oi-top">
        <div class="oi-brand">
            <div class="oi-brand-name">{{ \App\Models\CafeSetting::brandName() }}</div>
            <div class="oi-brand-sub">ORDERS &bull; DARK SLATE YELLOW</div>
        </div>
        <nav class="oi-pills" aria-label="Orders navigation">
            @foreach($oiNav as [$label, $routeName, $permission])
                @if(Route::has($routeName) && (!$permission || ($oiUser && $oiUser->hasPermission($permission))))
                    <a href="{{ route($routeName) }}" class="oi-pill {{ $routeName === 'orders.index' ? 'oi-pill-active' : '' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="oi-title-row">
        <h2 class="oi-title">Orders List</h2>
        <div class="oi-title-actions">
            @if(Route::has('dashboard'))
                <a href="{{ route('dashboard') }}" class="oi-cancel">Cancel</a>
            @endif
            @if(Route::has('orders.create') && $oiUser && $oiUser->hasPermission('orders.create'))
                <a href="{{ route('orders.create') }}" class="oi-add">+ Add Order</a>
            @endif
        </div>
    </div>

    <div class="oi-box">
    <div class="oi-stats">
        <div class="oi-stat"><span>Today Orders</span><strong>{{ number_format($oiStats['today_orders'] ?? 0) }}</strong></div>
        <div class="oi-stat"><span>Unprinted</span><strong>{{ number_format($oiStats['unprinted'] ?? 0) }}</strong></div>
        <div class="oi-stat"><span>Printed Today</span><strong>{{ number_format($oiStats['printed'] ?? 0) }}</strong></div>
        <div class="oi-stat"><span>Grand Total</span><strong class="oi-yellow">Rs {{ number_format($oiStats['grand_total'] ?? 0) }}</strong></div>
    </div>

    <form method="GET" action="{{ route('orders.index') }}" class="oi-filters">
        <div class="oi-field oi-search-field">
            <label for="oiSearch">Live Search</label>
            <input id="oiSearch" type="text" name="search" value="{{ request('search') }}"
                   data-live-filter="#ordersTableBody > tr.order-filter-row"
                   placeholder="Order #, customer, table, waiter or item..." autocomplete="off">
        </div>
        <div class="oi-field">
            <label for="oiWaiter">Waiter</label>
            <select id="oiWaiter" name="waiter" onchange="this.form.submit()">
                <option value="">All Waiters</option>
                @foreach($waiters ?? [] as $w)
                    <option value="{{ $w }}" {{ request('waiter') === $w ? 'selected' : '' }}>{{ $w }}</option>
                @endforeach
            </select>
        </div>
        <div class="oi-field">
            <label for="oiStatus">Print Status</label>
            <select id="oiStatus" name="status" onchange="this.form.submit()">
                <option value="unprinted" {{ ($status ?? 'unprinted') === 'unprinted' ? 'selected' : '' }}>Active (Unprinted)</option>
                <option value="printed" {{ ($status ?? '') === 'printed' ? 'selected' : '' }}>Printed Today</option>
                <option value="all" {{ ($status ?? '') === 'all' ? 'selected' : '' }}>All Today</option>
            </select>
        </div>
        <a href="{{ route('orders.index') }}" class="oi-reset">Reset</a>
    </form>
    </div>

    @if(session('success'))
        <div class="oi-alert oi-alert-ok">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="oi-alert oi-alert-err">{{ session('error') }}</div>
    @endif

    <div class="oi-table-card">
        <div class="oi-table-wrap">
            <table class="oi-table">
                <thead>
                    <tr>
                        <th>S.No</th><th>Customer</th><th>Table</th><th>Waiter</th>
                        <th>Products</th><th>Qty</th><th>Total</th><th>Time</th><th class="oi-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="ordersTableBody">
                    @forelse ($orders as $index => $order)
                    <tr class="order-filter-row" id="order-row-{{ $order->id }}">
                        <td class="oi-sno">{{ ($orders->firstItem() ?? 1) + $index }}</td>
                        <td class="oi-customer">
                            <strong>{{ $order->customer_name }}</strong>
                            <span>Order #{{ $order->id }}</span>
                        </td>
                        <td class="oi-strong">{{ $order->table_number ?? '-' }}</td>
                        <td class="oi-strong">{{ $order->waiter_name ?? '-' }}</td>
                        <td class="oi-products">
                            @foreach($order->items as $item)
                                <div>{{ $item->product->name ?? '-' }}</div>
                            @endforeach
                        </td>
                        <td class="oi-qty">
                            @foreach($order->items as $item)
                                <div>&times;{{ $item->quantity }}</div>
                            @endforeach
                        </td>
                        <td class="oi-total">
                            <strong>Rs {{ number_format($order->total_amount, 2) }}</strong>
                            @if(!empty($order->payment_method))
                                <span>{{ strtoupper($order->payment_method) }}@if(($order->kitchen_status ?? 'pending') !== 'pending') &bull; {{ $order->kitchen_status }}@endif</span>
                            @endif
                        </td>
                        <td class="oi-time">{{ $order->created_at->format('h:i A') }}</td>
                        <td>
                            <div class="oi-actions">
                                <a href="{{ route('orders.edit', $order) }}" class="oi-btn oi-edit">Edit</a>
                                <a href="{{ route('orders.print', $order) }}" class="oi-btn oi-receipt">Receipt</a>
                                @if($oiUser && $oiUser->hasPermission('orders.print'))
                                    <a href="{{ route('orders.kitchen.print', $order) }}" target="_blank" rel="noopener"
                                       class="oi-btn oi-kp" title="Kitchen Parchi (KP)">KP</a>
                                @endif
                                @if($oiUser && $oiUser->hasPermission('orders.delete'))
                                    <form id="delete-form-{{ $order->id }}" action="{{ route('orders.destroy', $order) }}" method="POST" class="oi-inline">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" onclick="confirmDelete({{ $order->id }})" class="oi-btn oi-delete" title="Delete" aria-label="Delete order">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="oi-empty">No Orders Found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(method_exists($orders, 'hasPages') && $orders->hasPages())
        <div class="oi-footer">
            <div class="oi-pagination">{{ $orders->appends(request()->query())->links() }}</div>
        </div>
    @endif
</div>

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
.oi-page{box-sizing:border-box;min-height:100dvh;background:#0f172a;color:#e2e8f0;padding:18px 22px 22px;font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
.oi-page *{box-sizing:border-box}
.oi-top{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap}
.oi-brand-name{font-size:24px;font-weight:800;color:#fff;line-height:1.1}
.oi-brand-sub{font-size:10px;font-weight:800;letter-spacing:.08em;color:#facc15;margin-top:3px}
.oi-pills{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}
.oi-pill{display:inline-flex;align-items:center;padding:8px 18px;border-radius:999px;background:#1e293b;border:1px solid #334155;color:#e2e8f0;font-size:12px;font-weight:700;text-decoration:none}
.oi-pill:hover{border-color:#facc15;color:#fff}
.oi-pill-active{background:#facc15;border-color:#facc15;color:#0f172a}
.oi-title-row{display:flex;align-items:center;justify-content:space-between;gap:14px;margin:14px 0 16px}
.oi-title{font-size:30px;font-weight:800;color:#fff;margin:0}
.oi-title-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.oi-cancel{display:inline-flex;align-items:center;padding:11px 28px;border-radius:10px;background:#dc2626;color:#fff;font-size:14px;font-weight:800;text-decoration:none}
.oi-cancel:hover{background:#ef4444}
.oi-add{display:inline-flex;align-items:center;padding:11px 34px;border-radius:10px;background:#facc15;color:#0f172a;font-size:14px;font-weight:800;text-decoration:none}
.oi-add:hover{background:#fde047}
.oi-box{background:#1e293b;border:1px solid #334155;border-radius:12px;padding:12px 14px;margin-bottom:14px}
.oi-stats{display:grid;grid-template-columns:repeat(4,minmax(150px,240px));gap:14px;margin-bottom:12px}
.oi-stat{background:#0f172a;border:1px solid #334155;border-top:4px solid #facc15;border-radius:10px;padding:10px 14px}
.oi-stat span{display:block;font-size:11px;font-weight:700;color:#94a3b8}
.oi-stat strong{display:block;font-size:22px;color:#fff;margin-top:2px}
.oi-stat strong.oi-yellow{color:#facc15}
.oi-filters{display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap}
.oi-field{display:flex;flex-direction:column;gap:5px;flex:0 1 210px}
.oi-search-field{flex:0 1 280px;max-width:280px}
.oi-field label{font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8}
.oi-field input,.oi-field select{height:38px;background:#020617;border:1px solid #334155;border-radius:8px;color:#e2e8f0;font-size:12px;padding:0 12px;outline:none;width:100%}
.oi-field input:focus,.oi-field select:focus{border-color:#facc15;box-shadow:0 0 0 1px #facc15}
.oi-reset{display:inline-flex;align-items:center;justify-content:center;height:38px;padding:0 34px;background:#020617;border:1px solid #334155;border-radius:8px;color:#e2e8f0;font-size:12px;font-weight:700;text-decoration:none}
.oi-reset:hover{border-color:#facc15}
.oi-alert{border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:13px}
.oi-alert-ok{background:rgba(34,197,94,.15);color:#4ade80;border-left:4px solid #22c55e}
.oi-alert-err{background:rgba(239,68,68,.15);color:#f87171;border-left:4px solid #ef4444}
.oi-table-card{background:#1e293b;border:1px solid #334155;border-radius:12px;padding:8px}
.oi-table-wrap{overflow-x:auto}
.oi-table{width:100%;border-collapse:separate;border-spacing:0 4px;font-size:12px;color:#cbd5e1;min-width:980px}
.oi-table thead th{background:#020617;color:#facc15;font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;text-align:left;padding:11px 12px}
.oi-table thead th:first-child{border-radius:8px 0 0 8px}
.oi-table thead th:last-child{border-radius:0 8px 8px 0}
.oi-table tbody td{padding:9px 12px;vertical-align:middle;background:#1e293b}
.oi-table tbody tr:nth-child(even) td{background:#243349}
.oi-table tbody td:first-child{border-radius:8px 0 0 8px}
.oi-table tbody td:last-child{border-radius:0 8px 8px 0}
.oi-center{text-align:center!important}
.oi-sno{color:#94a3b8;text-align:center}
.oi-customer strong{display:block;color:#fff;font-size:13px;white-space:nowrap}
.oi-customer span,.oi-total span{display:block;color:#94a3b8;font-size:10px;margin-top:1px}
.oi-strong{color:#fff;font-weight:700;white-space:nowrap}
.oi-products{color:#94a3b8}
.oi-qty{color:#facc15;font-weight:800}
.oi-total strong{color:#facc15;white-space:nowrap}
.oi-total span{text-transform:uppercase;font-weight:700}
.oi-time{color:#94a3b8;white-space:nowrap}
.oi-actions{display:flex;justify-content:center;align-items:center;gap:5px;white-space:nowrap}
.oi-btn{display:inline-flex;align-items:center;justify-content:center;height:28px;padding:0 10px;border:0;border-radius:7px;color:#fff;font-size:11px;font-weight:700;text-decoration:none;cursor:pointer}
.oi-edit{background:#4f46e5}.oi-receipt{background:#f59e0b}.oi-kp{background:#059669}.oi-delete{background:#dc2626;padding:0 8px}
.oi-btn:hover{filter:brightness(1.12)}
.oi-inline{display:inline}
.oi-empty{text-align:center;color:#64748b;padding:28px!important}
.oi-footer{display:flex;align-items:center;justify-content:flex-end;gap:16px;flex-wrap:wrap;margin-top:14px}
.oi-pagination .pagination{display:flex;gap:4px;margin:0;padding:0;list-style:none;flex-wrap:wrap}
.oi-pagination .pagination li a,.oi-pagination .pagination li span{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:30px;padding:0 8px;border-radius:7px;background:#020617;border:1px solid #334155;color:#cbd5e1;font-size:11px;font-weight:700;text-decoration:none}
.oi-pagination .pagination li.active span{background:#facc15;border-color:#facc15;color:#0f172a}
@media(max-width:900px){.oi-stats{grid-template-columns:repeat(2,1fr)}.oi-search-field{flex-basis:100%;max-width:none}.oi-pills{justify-content:flex-start}}
</style>
@endsection
