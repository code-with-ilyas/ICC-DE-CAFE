@extends('layouts.auth')

@section('title', 'Online Orders Management')

@section('content')
<div class="p-6 bg-white min-h-screen">

    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700 bg-slate-800">
            <div>
                <h2 class="text-xl font-bold text-white tracking-tight">
                    <i class="fas fa-shopping-cart mr-2 text-yellow-500"></i>
                    Online Orders Management
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Manage and track all customer online orders</p>
            </div>

            <button onclick="location.reload()"
                class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-900 
                           bg-yellow-500 hover:bg-yellow-600 
                           rounded-lg shadow-md hover:shadow-lg transition duration-200">
                <i class="fas fa-sync-alt mr-2"></i> Refresh
            </button>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 p-6 bg-slate-800 border-b border-slate-700">
            <div class="bg-slate-700 rounded-xl p-3 text-center border border-slate-600 hover:border-yellow-500 transition">
                <h5 class="text-xs text-slate-400 uppercase tracking-wide mb-1 font-semibold">Total Orders</h5>
                <h3 class="text-2xl font-bold text-yellow-500" id="totalOrders">0</h3>
            </div>
            <div class="bg-slate-700 rounded-xl p-3 text-center border border-slate-600 hover:border-yellow-500 transition">
                <h5 class="text-xs text-slate-400 uppercase tracking-wide mb-1 font-semibold">Pending</h5>
                <h3 class="text-2xl font-bold text-orange-500" id="pendingCount">0</h3>
            </div>
            <div class="bg-slate-700 rounded-xl p-3 text-center border border-slate-600 hover:border-yellow-500 transition">
                <h5 class="text-xs text-slate-400 uppercase tracking-wide mb-1 font-semibold">Confirmed</h5>
                <h3 class="text-2xl font-bold text-sky-500" id="confirmedCount">0</h3>
            </div>
            <div class="bg-slate-700 rounded-xl p-3 text-center border border-slate-600 hover:border-yellow-500 transition">
                <h5 class="text-xs text-slate-400 uppercase tracking-wide mb-1 font-semibold">Preparing</h5>
                <h3 class="text-2xl font-bold text-blue-500" id="preparingCount">0</h3>
            </div>
            <div class="bg-slate-700 rounded-xl p-3 text-center border border-slate-600 hover:border-yellow-500 transition">
                <h5 class="text-xs text-slate-400 uppercase tracking-wide mb-1 font-semibold">Ready</h5>
                <h3 class="text-2xl font-bold text-emerald-500" id="readyCount">0</h3>
            </div>
            <div class="bg-slate-700 rounded-xl p-3 text-center border border-slate-600 hover:border-yellow-500 transition">
                <h5 class="text-xs text-slate-400 uppercase tracking-wide mb-1 font-semibold">Completed</h5>
                <h3 class="text-2xl font-bold text-green-500" id="completedCount">0</h3>
            </div>
            <div class="bg-slate-700 rounded-xl p-3 text-center border border-slate-600 hover:border-yellow-500 transition">
                <h5 class="text-xs text-slate-400 uppercase tracking-wide mb-1 font-semibold">Cancelled</h5>
                <h3 class="text-2xl font-bold text-rose-500" id="cancelledCount">0</h3>
            </div>
            <div class="bg-slate-700 rounded-xl p-3 text-center border border-slate-600 hover:border-yellow-500 transition">
                <h5 class="text-xs text-slate-400 uppercase tracking-wide mb-1 font-semibold">Today's Orders</h5>
                <h3 class="text-2xl font-bold text-amber-500" id="todayCount">0</h3>
            </div>
        </div>

        {{-- Filters --}}
        <div class="px-6 py-3 border-b border-slate-700 bg-slate-800">
            <div class="flex flex-wrap gap-2 items-center">
                <label class="text-xs font-semibold text-slate-400 mr-2">Filter:</label>
                <button class="filter-btn px-3 py-1.5 text-xs font-medium rounded-full transition-all bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900" data-status="all">All Orders</button>
                <button class="filter-btn px-3 py-1.5 text-xs font-medium rounded-full transition-all bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900" data-status="pending">Pending</button>
                <button class="filter-btn px-3 py-1.5 text-xs font-medium rounded-full transition-all bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900" data-status="confirmed">Confirmed</button>
                <button class="filter-btn px-3 py-1.5 text-xs font-medium rounded-full transition-all bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900" data-status="preparing">Preparing</button>
                <button class="filter-btn px-3 py-1.5 text-xs font-medium rounded-full transition-all bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900" data-status="ready">Ready</button>
                <button class="filter-btn px-3 py-1.5 text-xs font-medium rounded-full transition-all bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900" data-status="completed">Completed</button>
                <button class="filter-btn px-3 py-1.5 text-xs font-medium rounded-full transition-all bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900" data-status="cancelled">Cancelled</button>
                <div class="ml-auto">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Search order # or customer..."
                            class="pl-10 pr-4 py-1.5 text-sm border border-slate-600 bg-slate-700 text-white rounded-xl w-64 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Orders Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-slate-300">
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left w-12">S.No</th>
                        <th class="px-4 py-3 text-left">Order #</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Phone</th>
                        <th class="px-4 py-3 text-left">Items</th>
                        <th class="px-4 py-3 text-left w-16">Qty</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Type</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Ordered At</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="ordersTableBody" class="divide-y divide-slate-700 text-[13px]">
                    <tr class="bg-slate-800">
                        <td colspan="11" class="px-4 py-10 text-center text-slate-500">
                            <i class="fas fa-spinner fa-spin text-2xl mb-2 text-yellow-500"></i>
                            <p>Loading orders...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex items-center justify-between px-6 py-3 bg-slate-900 border-t border-slate-700 text-sm">
            <div class="font-semibold text-slate-300">
                Total Orders: <span id="totalOrdersFooter" class="text-yellow-500 font-bold">0</span>
            </div>
            <div id="pagination"></div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let currentPage = 1;
    let currentStatus = 'all';
    let searchTerm = '';

    $(document).ready(function() {
        loadOrders();

        $('.filter-btn').click(function() {
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');
            currentStatus = $(this).data('status');
            currentPage = 1;
            loadOrders();
        });

        $('#searchInput').on('keyup', function() {
            searchTerm = $(this).val();
            currentPage = 1;
            loadOrders();
        });
    });

    function loadOrders() {
        $.ajax({
            url: '{{ route("cafe.admin.orders.data") }}',
            method: 'GET',
            data: {
                page: currentPage,
                status: currentStatus,
                search: searchTerm
            },
            success: function(response) {
                if (response.success) {
                    displayOrders(response.orders.data, response.orders.from);
                    updateStats(response.stats);
                    updatePagination(response.orders);
                } else {
                    showToast('Failed to load orders', 'error');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                $('#ordersTableBody').html('<tr><td colspan="11" class="px-4 py-10 text-center text-red-400">Error loading orders. Please refresh the page.</td></tr>');
            }
        });
    }

    function displayOrders(orders, startFrom) {
        if (!orders || orders.length === 0) {
            $('#ordersTableBody').html('<tr><td colspan="11" class="px-4 py-10 text-center text-slate-500">No orders found</td></tr>');
            return;
        }

        let html = '';
        let ordersWithItems = [];
        let completedRequests = 0;

        $('#ordersTableBody').html('<tr><td colspan="11" class="px-4 py-10 text-center"><i class="fas fa-spinner fa-spin text-yellow-500"></i> Loading order items...</td></tr>');

        orders.forEach((order, index) => {
            let serialNumber = startFrom ? startFrom + index : index + 1;

            if (order.items && order.items.length > 0) {
                let itemsHtml = '';
                let totalQty = 0;
                order.items.forEach(item => {
                    let productName = item.product ? item.product.name : (item.name || 'Product #' + item.product_id);
                    totalQty += item.quantity;
                    itemsHtml += `${item.quantity}x ${productName}<br>`;
                });
                html += buildOrderRow(serialNumber, order, itemsHtml, totalQty);
                if (index === orders.length - 1) {
                    $('#ordersTableBody').html(html);
                }
            } else {
                $.ajax({
                    url: '/cafe-admin/online-orders/' + order.id,
                    method: 'GET',
                    async: true,
                    success: function(fullOrder) {
                        let itemsHtml = '';
                        let totalQty = 0;
                        if (fullOrder.items && fullOrder.items.length > 0) {
                            fullOrder.items.forEach(item => {
                                let productName = item.product ? item.product.name : (item.name || 'Product #' + item.product_id);
                                totalQty += item.quantity;
                                itemsHtml += `${item.quantity}x ${productName}<br>`;
                            });
                        } else {
                            itemsHtml = '<span class="text-slate-500">No items</span>';
                        }
                        order.itemsList = itemsHtml;
                        order.totalQuantity = totalQty;
                        ordersWithItems.push({
                            serialNumber,
                            order,
                            itemsHtml,
                            totalQty
                        });
                        completedRequests++;
                        if (completedRequests === orders.length) {
                            let finalHtml = '';
                            orders.forEach((origOrder, idx) => {
                                let found = ordersWithItems.find(o => o.order.id === origOrder.id);
                                if (found) {
                                    finalHtml += buildOrderRow(found.serialNumber, found.order, found.itemsHtml, found.totalQty);
                                } else {
                                    let serial = startFrom ? startFrom + idx : idx + 1;
                                    finalHtml += buildOrderRow(serial, origOrder, '<span class="text-slate-500">Loading...</span>', 0);
                                }
                            });
                            $('#ordersTableBody').html(finalHtml);
                        }
                    },
                    error: function() {
                        order.itemsList = '<span class="text-red-400">Error loading</span>';
                        ordersWithItems.push({
                            serialNumber,
                            order,
                            itemsHtml: '<span class="text-red-400">Error</span>',
                            totalQty: 0
                        });
                        completedRequests++;
                        if (completedRequests === orders.length) {
                            let finalHtml = '';
                            orders.forEach((origOrder, idx) => {
                                let found = ordersWithItems.find(o => o.order.id === origOrder.id);
                                if (found) {
                                    finalHtml += buildOrderRow(found.serialNumber, found.order, found.itemsHtml, found.totalQty);
                                } else {
                                    let serial = startFrom ? startFrom + idx : idx + 1;
                                    finalHtml += buildOrderRow(serial, origOrder, '<span class="text-red-400">Error</span>', 0);
                                }
                            });
                            $('#ordersTableBody').html(finalHtml);
                        }
                    }
                });
            }
        });

        if (html && orders.every(o => o.items && o.items.length > 0)) {
            $('#ordersTableBody').html(html);
        }
    }

    function buildOrderRow(serialNumber, order, itemsHtml, totalQty) {
        return `
            <tr class="hover:bg-slate-700/50 transition bg-slate-800">
                <td class="px-4 py-2 font-semibold text-slate-400 text-center whitespace-nowrap">${serialNumber}</td>
                <td class="px-4 py-2 font-medium text-yellow-500 whitespace-nowrap">${escapeHtml(order.order_number)}</td>
                <td class="px-4 py-2 whitespace-nowrap text-white">${escapeHtml(order.customer_name)}</td>
                <td class="px-4 py-2 whitespace-nowrap text-slate-300">${escapeHtml(order.customer_phone)}</td>
                <td class="px-4 py-2 text-slate-300 max-w-xs">
                    <div class="space-y-0.5 text-xs leading-relaxed">${itemsHtml || '<span class="text-slate-500">No items</span>'}</div>
                </td>
                <td class="px-4 py-2 font-semibold text-center whitespace-nowrap">
                    <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-bold bg-yellow-500/20 text-yellow-500 rounded-full min-w-[40px]">${totalQty || order.items_count || 0}</span>
                </td>
                <td class="px-4 py-2 font-semibold text-yellow-500 whitespace-nowrap">Rs ${parseFloat(order.total_amount).toFixed(2)}</td>
                <td class="px-4 py-2 whitespace-nowrap"><span class="px-2 py-1 text-xs rounded-full bg-slate-700 text-slate-300">${order.order_type}</span></td>
                <td class="px-4 py-2 whitespace-nowrap">
                    <select class="status-dropdown px-2 py-1 text-xs rounded-full border border-slate-600 bg-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" 
                            data-order-id="${order.id}" onchange="updateOrderStatus(${order.id}, this.value)">
                        <option value="pending" ${order.order_status === 'pending' ? 'selected' : ''}>PENDING</option>
                        <option value="confirmed" ${order.order_status === 'confirmed' ? 'selected' : ''}>CONFIRMED</option>
                        <option value="preparing" ${order.order_status === 'preparing' ? 'selected' : ''}>PREPARING</option>
                        <option value="ready" ${order.order_status === 'ready' ? 'selected' : ''}>READY</option>
                        <option value="completed" ${order.order_status === 'completed' ? 'selected' : ''}>COMPLETED</option>
                        <option value="cancelled" ${order.order_status === 'cancelled' ? 'selected' : ''}>CANCELLED</option>
                    </select>
                </td>
                <td class="px-4 py-2 text-slate-400 text-xs whitespace-nowrap">${new Date(order.ordered_at).toLocaleString()}</td>
                <td class="px-4 py-2 text-center whitespace-nowrap">
                    <div class="flex justify-center gap-1 flex-wrap">
                        <a href="/cafe-admin/kitchen-print/${order.id}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 text-[10px] font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition shadow-sm" title="Kitchen Print">
                            <i class="fas fa-print text-[9px]"></i> Kitchen
                        </a>
                        <button onclick="printAndMoveToReports(${order.id})" class="inline-flex items-center gap-1 px-2 py-1 text-[10px] font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-sm" title="Print Receipt">
                            <i class="fas fa-receipt text-[9px]"></i> Receipt
                        </button>
                        <button onclick="window.location.href='/cafe-admin/online-orders/${order.id}/edit'" 
                            class="inline-flex items-center gap-1 px-2 py-1 text-[10px] font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition shadow-sm" 
                            title="Edit Order">
                            <i class="fas fa-edit text-[9px]"></i> Edit
                        </button>
                        <button onclick="window.location.href='/cafe-admin/online-orders/${order.id}/show'" 
                            class="inline-flex items-center gap-1 px-2 py-1 text-[10px] font-semibold text-white bg-sky-600 rounded-lg hover:bg-sky-700 transition shadow-sm" 
                            title="View Details">
                            <i class="fas fa-eye text-[9px]"></i> View
                        </button>
                        <button onclick="deleteOrder(${order.id})" class="inline-flex items-center gap-1 px-2 py-1 text-[10px] font-semibold text-white bg-red-600 rounded-lg hover:bg-red-700 transition shadow-sm" title="Delete Order">
                            <i class="fas fa-trash text-[9px]"></i> Delete
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }

    function deleteOrder(orderId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            background: '#1e293b',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/cafe-admin/online-orders/' + orderId,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message || 'Order has been deleted.', 'success');
                            loadOrders();
                        } else {
                            Swal.fire('Error!', 'Error deleting order', 'error');
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        Swal.fire('Error!', 'Error deleting order', 'error');
                    }
                });
            }
        });
    }

    function printAndMoveToReports(orderId) {
        var statusDropdown = document.querySelector(`.status-dropdown[data-order-id="${orderId}"]`);
        var selectedStatus = statusDropdown ? statusDropdown.value : 'completed';

        $.ajax({
            url: '/cafe-admin/online-orders/' + orderId + '/status',
            method: 'POST',
            data: {
                status: selectedStatus,
                _token: '{{ csrf_token() }}'
            },
            success: function(statusResponse) {
                if (statusResponse.success) {
                    $.ajax({
                        url: '/cafe-admin/online-orders/' + orderId + '/move-to-reports',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(moveResponse) {
                            if (moveResponse.success) {
                                window.open('/cafe-admin/print-order/' + orderId, '_blank');
                                showToast('Order printed successfully!');
                                loadOrders();
                            } else {
                                showToast(moveResponse.message || 'Error processing order', 'error');
                            }
                        },
                        error: function(xhr) {
                            console.error('Error:', xhr);
                            showToast('Error processing order', 'error');
                        }
                    });
                } else {
                    showToast(statusResponse.message || 'Error updating status', 'error');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                showToast('Error updating order status', 'error');
            }
        });
    }

    function updateOrderStatus(orderId, newStatus) {
        $.ajax({
            url: '/cafe-admin/online-orders/' + orderId + '/status',
            method: 'POST',
            data: {
                status: newStatus,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showToast(response.message || 'Status updated successfully');
                    loadOrders();
                } else {
                    showToast(response.message || 'Error updating status', 'error');
                    loadOrders();
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                showToast('Error updating status', 'error');
                loadOrders();
            }
        });
    }

    function updateStats(stats) {
        $('#totalOrders').text(stats.total_all || 0);
        $('#totalOrdersFooter').text(stats.total_all || 0);
        $('#pendingCount').text(stats.pending || 0);
        $('#confirmedCount').text(stats.confirmed || 0);
        $('#preparingCount').text(stats.preparing || 0);
        $('#readyCount').text(stats.ready || 0);
        $('#completedCount').text(stats.completed || 0);
        $('#cancelledCount').text(stats.cancelled || 0);
        $('#todayCount').text(stats.today_all || 0);
        $('#todayRevenue').text('Rs ' + (stats.revenue_today || 0).toFixed(2));
    }

    function updatePagination(orders) {
        if (!orders || orders.last_page <= 1) {
            $('#pagination').html('');
            return;
        }
        let html = '<nav><ul class="flex gap-1">';
        if (orders.current_page > 1) {
            html += `<li><button onclick="changePage(${orders.current_page - 1})" class="px-3 py-1 text-sm rounded-lg bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900 transition">« Prev</button></li>`;
        }
        for (let i = 1; i <= orders.last_page; i++) {
            if (i >= orders.current_page - 2 && i <= orders.current_page + 2) {
                html += `<li><button onclick="changePage(${i})" class="px-3 py-1 text-sm rounded-lg transition ${orders.current_page === i ? 'bg-yellow-500 text-slate-900' : 'bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900'}">${i}</button></li>`;
            }
        }
        if (orders.current_page < orders.last_page) {
            html += `<li><button onclick="changePage(${orders.current_page + 1})" class="px-3 py-1 text-sm rounded-lg bg-slate-700 text-slate-300 hover:bg-yellow-500 hover:text-slate-900 transition">Next »</button></li>`;
        }
        html += '</ul></nav>';
        $('#pagination').html(html);
    }

    function changePage(page) {
        currentPage = page;
        loadOrders();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function showToast(message, type = 'success') {
        let bgColor = type === 'success' ? '#10b981' : '#ef4444';
        let toastHtml = `<div class="fixed bottom-5 right-5 z-50 px-4 py-2 rounded-lg text-white text-sm shadow-lg" style="background: ${bgColor};">${message}</div>`;
        $('body').append(toastHtml);
        setTimeout(() => {
            $('.fixed.bottom-5.right-5').fadeOut(300, function() { $(this).remove(); });
        }, 3000);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>

<style>
    .filter-btn {
        background: #1e293b;
        color: #94a3b8;
    }
    .filter-btn.active {
        background: #eab308;
        color: #0f172a;
    }
    .status-dropdown {
        cursor: pointer;
        font-weight: 500;
        min-width: 100px;
    }
    .status-dropdown:hover {
        border-color: #eab308;
        background-color: #1e293b;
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
</style>

@endsection