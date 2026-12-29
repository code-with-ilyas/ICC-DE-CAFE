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
@endphp
<div class="oi-page">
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
        <input type="hidden" name="tab" value="{{ $tab ?? 'all' }}">
        <div class="oi-field oi-search-field">
            <label for="oiSearch" class="oi-sr">Live Search</label>
            <input id="oiSearch" type="text" name="search" value="{{ request('search') }}"
                   data-live-filter="#ordersTableBody > tr.order-filter-row"
                   placeholder="Search order..." title="Order #, customer, table, waiter or item" autocomplete="off">
        </div>
        <div class="oi-field">
            <label for="oiWaiter" class="oi-sr">Waiter</label>
            <select id="oiWaiter" name="waiter" onchange="this.form.submit()">
                <option value="">All Waiters</option>
                @foreach($waiters ?? [] as $w)
                    <option value="{{ $w }}" {{ request('waiter') === $w ? 'selected' : '' }}>{{ $w }}</option>
                @endforeach
            </select>
        </div>
        <div class="oi-field">
            <label for="oiStatus" class="oi-sr">Print Status</label>
            <select id="oiStatus" name="status" onchange="this.form.submit()">
                <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>All Today</option>
                <option value="unprinted" {{ ($status ?? '') === 'unprinted' ? 'selected' : '' }}>Active (Unprinted)</option>
                <option value="printed" {{ ($status ?? '') === 'printed' ? 'selected' : '' }}>Printed Today</option>
            </select>
        </div>
        <a href="{{ route('orders.index') }}" class="oi-reset">Reset</a>
    </form>
    </div>

    <div class="oi-tabs">
        @foreach(['all' => 'All Orders', 'kitchen' => 'Kitchen', 'ready' => 'Ready', 'running' => 'Table Running', 'closed' => 'Closed'] as $tabKey => $tabLabel)
            <a href="{{ route('orders.index', array_merge(request()->except(['tab', 'page', 'status']), ['tab' => $tabKey])) }}"
               class="oi-tab {{ ($tab ?? 'all') === $tabKey ? 'oi-tab-active' : '' }}">{{ $tabLabel }}
                <span class="oi-tab-count">{{ number_format($tabCounts[$tabKey] ?? 0) }}</span></a>
        @endforeach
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
                        <th>Products</th><th>Qty</th><th>Total</th><th>Time</th><th>Status</th><th>Next Step</th>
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
                        @php $counterStatus = $order->counterStatus(); @endphp
                        <td>
                            <span class="oi-status oi-status-{{ $counterStatus }}">
                                {{ ['new' => 'New Order', 'kitchen' => 'Kitchen', 'ready' => 'Ready / Served', 'closed' => 'Closed'][$counterStatus] }}
                            </span>
                        </td>
                        <td>
                            @if($counterStatus === 'new')
                                <form method="POST" action="{{ route('orders.counter-status', $order) }}" class="oi-next-form">
                                    @csrf
                                    <button type="submit" class="oi-next oi-next-kp">KP Print</button>
                                </form>
                            @elseif($counterStatus === 'kitchen')
                                <form method="POST" action="{{ route('orders.counter-status', array_merge(['order' => $order], request()->only(['tab', 'status', 'waiter', 'search']))) }}" class="oi-next-form">
                                    @csrf
                                    <button type="submit" class="oi-next oi-next-ready">Ready / Served</button>
                                </form>
                            @elseif($counterStatus === 'ready')
                                <form method="POST" action="{{ route('orders.counter-status', array_merge(['order' => $order], request()->only(['tab', 'status', 'waiter', 'search']))) }}" class="oi-next-form">
                                    @csrf
                                    <button type="submit" class="oi-next oi-next-kp">Paid / Close</button>
                                </form>
                            @else
                                <span class="oi-next oi-next-closed">Closed</span>
                            @endif
                            <div class="oi-actions">
                                <a href="{{ route('orders.edit', $order) }}" class="oi-mini">Edit</a>
                                @if($counterStatus === 'closed')
                                    <a href="{{ route('orders.print', $order) }}" class="oi-mini oi-mini-print" title="Reprint receipt" aria-label="Reprint receipt">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V3h12v6"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                    </a>
                                @endif
                                @if($oiUser && $oiUser->hasPermission('orders.delete'))
                                    <form id="delete-form-{{ $order->id }}" action="{{ route('orders.destroy', $order) }}" method="POST" class="oi-inline">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" onclick="confirmDelete({{ $order->id }})" class="oi-mini oi-mini-delete" title="Delete" aria-label="Delete order">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="oi-empty">No Orders Found</td></tr>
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
    // Daily reset: business day khatam honay (default raat 1 baje) par
    // khula page khud refresh ho jaye taake tables/stats naye din ke hon.
    (function () {
        var resetAt = Date.parse(@json($businessDayEndsAt ?? null));
        if (!isNaN(resetAt)) {
            var wait = resetAt - Date.now() + 1000;
            if (wait > 0 && wait < 86400000) {
                setTimeout(function () { window.location.reload(); }, wait);
            }
        }
    })();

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
.oi-title-row{display:flex;align-items:center;justify-content:space-between;gap:14px;margin:0 0 16px}
.oi-title{font-size:30px;font-weight:800;color:#fff;margin:0}
.oi-title-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.oi-cancel{display:inline-flex;align-items:center;padding:11px 28px;border-radius:10px;background:#dc2626;color:#fff;font-size:14px;font-weight:800;text-decoration:none}
.oi-cancel:hover{background:#ef4444}
.oi-add{display:inline-flex;align-items:center;padding:11px 34px;border-radius:10px;background:#facc15;color:#0f172a;font-size:14px;font-weight:800;text-decoration:none}
.oi-add:hover{background:#fde047}
.oi-box{display:flex;align-items:center;gap:18px;flex-wrap:nowrap;background:#1e293b;border:1px solid #334155;border-radius:14px;padding:16px 20px;margin-bottom:14px}
.oi-stats{display:flex;align-items:center;gap:0;flex:0 0 auto}
.oi-stat{padding:0 22px;border-left:1px solid #334155;white-space:nowrap}
.oi-stat:first-child{border-left:0;padding-left:0}
.oi-stat span{display:block;font-size:12px;font-weight:600;color:#94a3b8}
.oi-stat strong{display:block;font-size:24px;color:#fff;margin-top:2px;line-height:1.15}
.oi-stat strong.oi-yellow{color:#facc15}
.oi-filters{display:flex;align-items:center;gap:12px;flex-wrap:nowrap;flex:1 1 auto;min-width:0}
.oi-field{flex:0 1 150px;min-width:118px}
.oi-search-field{flex:1 1 240px;max-width:280px;min-width:170px}
.oi-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
.oi-field input,.oi-field select{height:46px;background:#0f172a;border:1px solid #334155;border-radius:9px;color:#e2e8f0;font-size:13px;padding:0 14px;outline:none;width:100%}
.oi-search-field input{border-color:#facc15}
.oi-field input:focus,.oi-field select:focus{border-color:#facc15;box-shadow:0 0 0 1px #facc15}
.oi-reset{display:inline-flex;align-items:center;justify-content:center;height:46px;padding:0 26px;background:transparent;border:1.5px solid #facc15;border-radius:9px;color:#facc15;font-size:13px;font-weight:800;text-decoration:none;white-space:nowrap}
.oi-reset:hover{background:rgba(250,204,21,.12)}
.oi-tabs{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
.oi-tab{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:999px;background:#1e293b;border:1px solid #334155;color:#e2e8f0;font-size:13px;font-weight:800;text-decoration:none}
.oi-tab:hover{border-color:#facc15}
.oi-tab-active{background:#facc15;border-color:#facc15;color:#0f172a}
.oi-tab-count{display:inline-flex;align-items:center;justify-content:center;min-width:22px;height:22px;padding:0 6px;border-radius:999px;background:#facc15;color:#0f172a;font-size:11px;font-weight:900}
.oi-tab-active .oi-tab-count{background:#0f172a;color:#facc15}
.oi-status{display:inline-flex;padding:5px 12px;border-radius:999px;border:1.5px solid;font-size:11px;font-weight:800;white-space:nowrap}
.oi-status-new{color:#fb923c;border-color:#fb923c}
.oi-status-kitchen{color:#38bdf8;border-color:#38bdf8}
.oi-status-ready{color:#34d399;border-color:#34d399}
.oi-status-closed{color:#94a3b8;border-color:#64748b}
.oi-next-form{margin:0}
.oi-next{display:inline-flex;align-items:center;justify-content:center;min-width:138px;height:38px;padding:0 18px;border:0;border-radius:9px;font-size:13px;font-weight:900;white-space:nowrap;cursor:pointer}
.oi-next-kp{background:#facc15;color:#0f172a}
.oi-next-ready{background:#34d399;color:#06281c}
.oi-next-closed{background:#334155;color:#cbd5e1;cursor:default}
.oi-next:hover{filter:brightness(1.08)}
.oi-mini{background:none;border:0;color:#94a3b8;font-size:11px;font-weight:700;text-decoration:none;cursor:pointer;padding:0}
.oi-mini:hover{color:#facc15}
.oi-mini-delete{color:#f87171}
.oi-alert{border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:13px}
.oi-alert-ok{background:rgba(34,197,94,.15);color:#4ade80;border-left:4px solid #22c55e}
.oi-alert-err{background:rgba(239,68,68,.15);color:#f87171;border-left:4px solid #ef4444}
.oi-table-card{background:#1e293b;border:1px solid #334155;border-radius:12px;padding:8px}
.oi-table-wrap{overflow-x:auto}
.oi-table{width:100%;border-collapse:separate;border-spacing:0 4px;font-size:12px;color:#cbd5e1;min-width:1180px}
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
.oi-actions{display:flex;align-items:center;gap:10px;white-space:nowrap;margin-top:6px}
.oi-btn{display:inline-flex;align-items:center;justify-content:center;height:28px;padding:0 10px;border:0;border-radius:7px;color:#fff;font-size:11px;font-weight:700;text-decoration:none;cursor:pointer}
.oi-edit{background:#4f46e5}.oi-receipt{background:#f59e0b}.oi-kp{background:#059669}.oi-delete{background:#dc2626;padding:0 8px}
.oi-btn:hover{filter:brightness(1.12)}
.oi-inline{display:inline}
.oi-empty{text-align:center;color:#64748b;padding:28px!important}
.oi-footer{display:flex;align-items:center;justify-content:flex-end;gap:16px;flex-wrap:wrap;margin-top:14px}
.oi-pagination .pagination{display:flex;gap:4px;margin:0;padding:0;list-style:none;flex-wrap:wrap}
.oi-pagination .pagination li a,.oi-pagination .pagination li span{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:30px;padding:0 8px;border-radius:7px;background:#020617;border:1px solid #334155;color:#cbd5e1;font-size:11px;font-weight:700;text-decoration:none}
.oi-pagination .pagination li.active span{background:#facc15;border-color:#facc15;color:#0f172a}
@media(max-width:1150px){.oi-box{flex-wrap:wrap}.oi-filters{flex-wrap:wrap}.oi-search-field{flex-basis:220px}}
</style>
@endsection
