@extends('layouts.auth')

@section('content')

<div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl border border-slate-700 p-6 mb-6">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-yellow-500 flex items-center justify-center shadow-lg">
            <i class="fas fa-mobile-alt text-slate-900 text-xl"></i>
        </div>
        <div>
            <h1 class="text-3xl font-extrabold text-white">
                Online Orders Dashboard
            </h1>
            <p class="mt-1 text-slate-400">
                Real-time overview of orders, revenue, and kitchen operations.
            </p>
        </div>
    </div>
</div>

<div class="py-6 md:py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            <div class="bg-slate-800 rounded-xl shadow-md p-4 text-center border border-slate-700 hover:border-yellow-500 transition">
                <div class="text-2xl font-bold text-yellow-500">{{ $stats['total_today'] }}</div>
                <div class="text-sm text-slate-400">Today's Orders</div>
            </div>
            <div class="bg-slate-800 rounded-xl shadow-md p-4 text-center border border-slate-700 hover:border-yellow-500 transition">
                <div class="text-2xl font-bold text-orange-500">{{ $stats['pending'] }}</div>
                <div class="text-sm text-slate-400">Pending</div>
            </div>
            <div class="bg-slate-800 rounded-xl shadow-md p-4 text-center border border-slate-700 hover:border-yellow-500 transition">
                <div class="text-2xl font-bold text-blue-500">{{ $stats['preparing'] }}</div>
                <div class="text-sm text-slate-400">Preparing</div>
            </div>
            <div class="bg-slate-800 rounded-xl shadow-md p-4 text-center border border-slate-700 hover:border-yellow-500 transition">
                <div class="text-2xl font-bold text-green-500">{{ $stats['completed_today'] }}</div>
                <div class="text-sm text-slate-400">Completed Today</div>
            </div>
            <div class="bg-slate-800 rounded-xl shadow-md p-4 text-center border border-slate-700 hover:border-yellow-500 transition">
                <div class="text-2xl font-bold text-yellow-500">Rs {{ number_format($stats['total_revenue_today'], 0) }}</div>
                <div class="text-sm text-slate-400">Revenue Today</div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="bg-slate-800 rounded-xl shadow-md p-4 mb-6 border border-slate-700">
            <div class="flex flex-wrap gap-4 items-center">
                <div>
                    <label class="text-sm text-slate-400">Filter by Status:</label>
                    <select id="statusFilter" class="ml-2 rounded-lg border-slate-600 bg-slate-700 text-white px-3 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                        <option value="all">All Orders</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="preparing">Preparing</option>
                        <option value="ready">Ready</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm text-slate-400">Date:</label>
                    <input type="date" id="dateFilter" class="ml-2 rounded-lg border-slate-600 bg-slate-700 text-white px-3 py-2 focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                </div>
                <div>
                    <button onclick="applyFilters()" class="bg-yellow-500 hover:bg-yellow-600 text-slate-900 font-semibold px-4 py-2 rounded-lg transition shadow-md">
                        Apply Filter
                    </button>
                </div>
                <div class="flex-1 text-right">
                    <button onclick="refreshOrders()" class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg transition shadow-md">
                        🔄 Refresh
                    </button>
                </div>
            </div>
        </div>

        {{-- Orders Table --}}
        <div class="bg-slate-800 rounded-xl shadow-md overflow-hidden border border-slate-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-700">
                    <thead class="bg-slate-900">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-yellow-500 uppercase">Order #</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-yellow-500 uppercase">Customer</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-yellow-500 uppercase">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-yellow-500 uppercase">Items</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-yellow-500 uppercase">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-yellow-500 uppercase">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @foreach($orders as $order)
                        <tr class="hover:bg-slate-700/50 transition cursor-pointer" onclick="viewOrder({{ $order->id }})">
                            <td class="px-4 py-3 text-sm font-mono text-yellow-500">#{{ $order->order_number }}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-white">{{ $order->customer_name }}</div>
                                <div class="text-xs text-slate-500">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-sm capitalize text-slate-300">
                                    @if($order->order_type == 'takeaway') 📦 Takeaway
                                    @elseif($order->order_type == 'dine_in') 🍽️ Dine In
                                    @else 🚚 Delivery
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-300">{{ $order->items->sum('quantity') }} items</td>
                            <td class="px-4 py-3 text-sm font-semibold text-yellow-500">Rs {{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-slate-400">{{ $order->ordered_at->format('h:i A') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-700 bg-slate-900">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- Order Details Modal --}}
<div id="orderModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4">
    <div class="bg-slate-800 rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto border border-slate-700">
        <div class="sticky top-0 bg-slate-800 border-b border-slate-700 px-6 py-4 flex justify-between items-center">
            <h3 class="text-lg font-bold text-white">Order Details</h3>
            <button onclick="closeModal()" class="text-slate-400 hover:text-yellow-500 text-2xl">&times;</button>
        </div>
        <div id="modalContent" class="p-6">
            <!-- Dynamic content -->
        </div>
    </div>
</div>

<script>
    let autoRefreshInterval;

    document.addEventListener('DOMContentLoaded', function() {
        // Start auto-refresh every 30 seconds
        autoRefreshInterval = setInterval(refreshOrders, 30000);
    });

    function applyFilters() {
        const status = document.getElementById('statusFilter').value;
        const date = document.getElementById('dateFilter').value;
        let url = '{{ route("cafe.admin.dashboard") }}';
        let params = [];

        if (status && status !== 'all') params.push(`status=${status}`);
        if (date) params.push(`date=${date}`);

        if (params.length) url += '?' + params.join('&');
        window.location.href = url;
    }

    function refreshOrders() {
        fetch('{{ route("cafe.admin.live.orders") }}')
            .then(response => response.json())
            .then(data => {
                // Update stats
                document.querySelector('.text-orange-500').textContent = data.stats.pending;
                document.querySelector('.text-blue-500').textContent = data.stats.preparing;
                document.querySelector('.text-green-500').textContent = data.stats.ready;

                // Show toast notification
                showToast('Orders refreshed at ' + data.last_updated);
            });
    }

    function updateStatus(orderId, status) {
        if (confirm('Update order status to ' + status.toUpperCase() + '?')) {
            fetch(`/admin/cafe-admin/order/${orderId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message);
                        setTimeout(() => location.reload(), 1000);
                    }
                });
        } else {
            location.reload();
        }
    }

    function viewOrder(orderId) {
        fetch(`/admin/cafe-admin/order/${orderId}`)
            .then(response => response.json())
            .then(order => {
                const modal = document.getElementById('orderModal');
                const content = document.getElementById('modalContent');

                content.innerHTML = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-slate-400">Order Number</p>
                                <p class="font-mono font-bold text-yellow-500">${order.order_number}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-400">Ordered At</p>
                                <p class="text-white">${new Date(order.ordered_at).toLocaleString()}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-400">Customer Name</p>
                                <p class="font-medium text-white">${order.customer_name}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-400">Phone</p>
                                <p class="text-white">${order.customer_phone}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-400">Order Type</p>
                                <p class="capitalize text-white">${order.order_type}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-400">Payment Method</p>
                                <p class="capitalize text-white">${order.payment_method}</p>
                            </div>
                        </div>
                        
                        ${order.delivery_address ? `
                        <div>
                            <p class="text-sm text-slate-400">Delivery Address</p>
                            <p class="text-white">${order.delivery_address}</p>
                        </div>
                        ` : ''}
                        
                        ${order.special_instructions ? `
                        <div>
                            <p class="text-sm text-slate-400">Special Instructions</p>
                            <p class="text-slate-300">${order.special_instructions}</p>
                        </div>
                        ` : ''}
                        
                        <div>
                            <p class="text-sm text-slate-400 mb-2">Order Items</p>
                            <div class="space-y-1">
                                ${order.items.map(item => `
                                    <div class="flex justify-between text-sm">
                                        <span class="text-white">${item.quantity}x ${item.product_name}</span>
                                        <span class="text-yellow-500">Rs ${(item.product_price * item.quantity).toFixed(2)}</span>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="border-t border-slate-700 mt-3 pt-2 space-y-1">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-400">Subtotal:</span>
                                    <span class="text-white">Rs ${order.subtotal.toFixed(2)}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-400">Tax (5%):</span>
                                    <span class="text-white">Rs ${order.tax.toFixed(2)}</span>
                                </div>
                                ${order.delivery_charge > 0 ? `
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-400">Delivery:</span>
                                    <span class="text-white">Rs ${order.delivery_charge.toFixed(2)}</span>
                                </div>
                                ` : ''}
                                <div class="flex justify-between font-bold text-base pt-2">
                                    <span class="text-slate-300">Total:</span>
                                    <span class="text-yellow-500">Rs ${order.total_amount.toFixed(2)}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end gap-2 pt-4">
                            <button onclick="closeModal()" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition">Close</button>
                            <a href="/admin/cafe-admin/print-order/${order.id}" target="_blank" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 font-semibold rounded-lg transition shadow-md">Print Receipt</a>
                        </div>
                    </div>
                `;

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
    }

    function closeModal() {
        const modal = document.getElementById('orderModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function showToast(message) {
        let toast = document.getElementById('customToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'customToast';
            toast.className = 'fixed bottom-5 right-5 bg-slate-800 text-white px-4 py-2 rounded-lg shadow-lg z-50 hidden border border-yellow-500';
            toast.innerHTML = '<span id="toastMessage"></span>';
            document.body.appendChild(toast);
        }

        document.getElementById('toastMessage').textContent = message;
        toast.classList.remove('hidden');

        setTimeout(() => {
            toast.classList.add('hidden');
        }, 3000);
    }

    // Auto-refresh live orders
    let lastOrderCount = {
        {
            $orders - > total()
        }
    };

    function checkNewOrders() {
        fetch('{{ route("cafe.admin.live.orders") }}')
            .then(response => response.json())
            .then(data => {
                if (data.orders.length > lastOrderCount) {
                    showToast('🔔 New order received!');
                }
                lastOrderCount = data.orders.length;
            });
    }
</script>

<style>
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

    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #eab308;
        border-radius: 10px;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
</style>
@endsection