@extends('layouts.auth')

@section('title', 'Edit Order #' . $order->order_number)

@section('content')
<div class="p-6 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto">

        {{-- Edit Form - Charcoal Theme --}}
        <div class="bg-slate-800 rounded-xl shadow-xl overflow-hidden border border-slate-700">
            <form id="editOrderForm" action="{{ route('cafe.admin.update.order', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Header with Action Buttons inside form --}}
                <div class="flex items-center justify-between p-6 border-b border-slate-700 bg-slate-800">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Edit Order</h1>
                        <p class="text-sm text-slate-400">Update order #{{ $order->order_number }}</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('cafe.admin.orders') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white font-semibold rounded-lg transition shadow-sm flex items-center gap-2">
                            <i class="fas fa-times mr-1"></i> Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 font-semibold rounded-lg transition shadow-md flex items-center gap-2">
                            <i class="fas fa-save mr-1"></i> Update Order
                        </button>
                    </div>
                </div>

                <div class="p-6 space-y-6">

                    {{-- Customer Information --}}
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-700 pb-2">
                            <i class="fas fa-user mr-2 text-yellow-500"></i>Customer Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Full Name <span class="text-red-400">*</span></label>
                                <input type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}"
                                    class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Phone Number <span class="text-red-400">*</span></label>
                                <input type="text" name="customer_phone" value="{{ old('customer_phone', $order->customer_phone) }}"
                                    class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-300 mb-1">Email (Optional)</label>
                                <input type="email" name="customer_email" value="{{ old('customer_email', $order->customer_email) }}"
                                    class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition">
                            </div>
                        </div>
                    </div>

                    {{-- Order Details --}}
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-700 pb-2">
                            <i class="fas fa-truck mr-2 text-yellow-500"></i>Order Details
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Order Type</label>
                                <select name="order_type" class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition">
                                    <option value="takeaway" {{ $order->order_type == 'takeaway' ? 'selected' : '' }}>Takeaway</option>
                                    <option value="dine_in" {{ $order->order_type == 'dine_in' ? 'selected' : '' }}>Dine In</option>
                                    <option value="delivery" {{ $order->order_type == 'delivery' ? 'selected' : '' }}>Delivery</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Order Status</label>
                                <select name="order_status" class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition">
                                    <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $order->order_status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="preparing" {{ $order->order_status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                                    <option value="ready" {{ $order->order_status == 'ready' ? 'selected' : '' }}>Ready</option>
                                    <option value="completed" {{ $order->order_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Payment Method</label>
                                <select name="payment_method" class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition">
                                    <option value="cash" {{ $order->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="card" {{ $order->payment_method == 'card' ? 'selected' : '' }}>Card</option>
                                    <option value="online" {{ $order->payment_method == 'online' ? 'selected' : '' }}>Online</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Payment Status</label>
                                <select name="payment_status" class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition">
                                    <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Address & Instructions --}}
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-700 pb-2">
                            <i class="fas fa-location-dot mr-2 text-yellow-500"></i>Address & Instructions
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Delivery Address</label>
                                <textarea name="delivery_address" rows="2" class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition">{{ old('delivery_address', $order->delivery_address) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Special Instructions</label>
                                <textarea name="special_instructions" rows="2" class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition">{{ old('special_instructions', $order->special_instructions) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Amounts --}}
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-700 pb-2">
                            <i class="fas fa-calculator mr-2 text-yellow-500"></i>Order Amounts
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Subtotal (Rs)</label>
                                <input type="number" step="0.01" name="subtotal" value="{{ old('subtotal', $order->subtotal) }}"
                                    class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Delivery Charge (Rs)</label>
                                <input type="number" step="0.01" name="delivery_charge" value="{{ old('delivery_charge', $order->delivery_charge) }}"
                                    class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Total Amount (Rs)</label>
                                <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $order->total_amount) }}"
                                    class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition" required>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('editOrderForm').addEventListener('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Order updated successfully!',
                        background: '#1e293b',
                        color: '#fff'
                    }).then(() => {
                        window.location.href = '{{ route("cafe.admin.show.order", $order->id) }}';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Error updating order',
                        background: '#1e293b',
                        color: '#fff'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Error updating order. Please try again.',
                    background: '#1e293b',
                    color: '#fff'
                });
            });
    });
</script>

<style>
    input,
    select,
    textarea {
        background-color: #1e293b;
        border-color: #334155;
        color: #f1f5f9;
    }

    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #eab308;
        box-shadow: 0 0 0 2px rgba(234, 179, 8, 0.2);
    }

    ::-webkit-scrollbar {
        width: 6px;
    }

    ::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #eab308;
        border-radius: 10px;
    }

    ::placeholder {
        color: #64748b;
    }
</style>
@endsection