@extends('layouts.auth')

@section('title', 'Order Details #' . $order->order_number)

@section('content')
<div class="p-6 bg-slate-400 min-h-screen">
    <div class="max-w-7xl mx-auto">

        {{-- Header Section --}}
        <div class="mb-6">
            <div class="bg-slate-800 rounded-xl p-4 border border-slate-700">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <a href="{{ route('cafe.admin.orders') }}" class="inline-flex items-center text-yellow-500 hover:text-yellow-400 transition-colors mb-2">
                            <i class="fas fa-arrow-left mr-2 text-sm"></i>
                            <span class="text-sm font-medium">Back to Orders</span>
                        </a>
                        <h1 class="text-2xl font-bold text-white">Order Details</h1>
                        <p class="text-sm text-slate-400 mt-1">Complete order information and summary</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('cafe.admin.edit.order', $order->id) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 rounded-lg transition shadow-md text-sm font-semibold">
                            <i class="fas fa-edit mr-2"></i> Edit Order
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Order Status Cards Row --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-slate-800 rounded-xl border border-slate-700 p-4">
                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Order Status</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                    @if($order->order_status == 'pending') bg-yellow-500/20 text-yellow-500
                    @elseif($order->order_status == 'confirmed') bg-blue-500/20 text-blue-500
                    @elseif($order->order_status == 'preparing') bg-indigo-500/20 text-indigo-500
                    @elseif($order->order_status == 'ready') bg-emerald-500/20 text-emerald-500
                    @elseif($order->order_status == 'completed') bg-green-500/20 text-green-500
                    @else bg-red-500/20 text-red-500
                    @endif">
                    {{ ucfirst($order->order_status) }}
                </span>
            </div>
            <div class="bg-slate-800 rounded-xl border border-slate-700 p-4">
                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Payment Status</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                    @if($order->payment_status == 'paid') bg-green-500/20 text-green-500
                    @elseif($order->payment_status == 'pending') bg-yellow-500/20 text-yellow-500
                    @else bg-red-500/20 text-red-500
                    @endif">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
            <div class="bg-slate-800 rounded-xl border border-slate-700 p-4">
                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Order Date</p>
                <p class="text-sm font-semibold text-white">{{ \Carbon\Carbon::parse($order->ordered_at)->format('d M Y, h:i A') }}</p>
            </div>
            <div class="bg-slate-800 rounded-xl border border-slate-700 p-4">
                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Order Number</p>
                <p class="text-sm font-bold text-yellow-500">#{{ $order->order_number }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left Column - Order Items --}}
            <div class="lg:col-span-2">
                <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-700 bg-slate-800">
                        <h3 class="font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-shopping-bag text-yellow-500"></i>
                            Order Items
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-900">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-400">#</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-400">Item</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-slate-400">Qty</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-slate-400">Price</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-slate-400">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700">
                                @php $counter = 1; @endphp
                                @foreach($order->items as $item)
                                <tr class="hover:bg-slate-700/50 transition">
                                    <td class="px-4 py-3 text-slate-400">{{ $counter++ }}</td>
                                    <td class="px-4 py-3">
                                        <span class="font-medium text-white">{{ $item->product->name ?? 'Product #'.$item->product_id }}</span>
                                        @if($item->special_instructions)
                                        <p class="text-xs text-slate-400 mt-1">
                                            <i class="fas fa-pencil-alt mr-1"></i> {{ \Illuminate\Support\Str::limit($item->special_instructions, 50) }}
                                        </p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[35px] px-2 py-0.5 bg-yellow-500/20 text-yellow-500 rounded-full text-xs font-semibold">
                                            {{ $item->quantity }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-300">Rs {{ number_format($item->price, 2) }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-yellow-500">Rs {{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-slate-900 border-t border-slate-700">
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-right font-semibold text-white">Subtotal:</td>
                                    <td class="px-4 py-3 text-right font-semibold text-white">Rs {{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                @if($order->delivery_charge > 0)
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-right text-slate-300">Delivery Charge:</td>
                                    <td class="px-4 py-3 text-right text-slate-300">Rs {{ number_format($order->delivery_charge, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->discount > 0)
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-right text-red-400">Discount:</td>
                                    <td class="px-4 py-3 text-right text-red-400">- Rs {{ number_format($order->discount, 2) }}</td>
                                </tr>
                                @endif
                                <tr class="bg-yellow-500/10">
                                    <td colspan="4" class="px-4 py-3 text-right font-bold text-white">Total Amount:</td>
                                    <td class="px-4 py-3 text-right font-bold text-yellow-500 text-lg">Rs {{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Right Column - Info Cards --}}
            <div class="lg:col-span-1 space-y-4">

                {{-- Customer Info --}}
                <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden">
                    <div class="px-5 py-3 bg-slate-800 border-b border-slate-700">
                        <h3 class="font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-user text-yellow-500"></i>
                            Customer Information
                        </h3>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 text-sm">Full Name</span>
                            <span class="font-medium text-white text-sm">{{ $order->customer_name }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 text-sm">Phone Number</span>
                            <span class="font-medium text-white text-sm">{{ $order->customer_phone }}</span>
                        </div>
                        @if($order->customer_email)
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 text-sm">Email</span>
                            <span class="font-medium text-white text-sm">{{ $order->customer_email }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 text-sm">Order Type</span>
                            <span class="font-medium text-white text-sm capitalize">{{ $order->order_type }}</span>
                        </div>
                        @if($order->table_number)
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 text-sm">Table Number</span>
                            <span class="font-medium text-white text-sm">{{ $order->table_number }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Payment Info --}}
                <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden">
                    <div class="px-5 py-3 bg-slate-800 border-b border-slate-700">
                        <h3 class="font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-credit-card text-yellow-500"></i>
                            Payment Information
                        </h3>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 text-sm">Payment Method</span>
                            <span class="font-medium text-white text-sm capitalize">{{ $order->payment_method }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 text-sm">Payment Status</span>
                            <span class="text-sm font-semibold capitalize
                                @if($order->payment_status == 'paid') text-green-500
                                @elseif($order->payment_status == 'pending') text-yellow-500
                                @else text-red-500
                                @endif">
                                {{ $order->payment_status }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Delivery Address --}}
                @if($order->delivery_address)
                <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden">
                    <div class="px-5 py-3 bg-slate-800 border-b border-slate-700">
                        <h3 class="font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-yellow-500"></i>
                            Delivery Address
                        </h3>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-slate-300 leading-relaxed">{{ $order->delivery_address }}</p>
                    </div>
                </div>
                @endif

                {{-- Special Instructions --}}
                @if($order->special_instructions)
                <div class="bg-slate-800  rounded-xl border-l-4 border-yellow-500 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-pencil-alt text-yellow-500 mt-0.5 text-sm"></i>
                        <div>
                            <h3 class="font-semibold text-yellow-500 text-sm mb-1">Special Instructions</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">{{ $order->special_instructions }}</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Cancellation Reason --}}
                @if($order->cancellation_reason)
                <div class="bg-red-500/10 rounded-xl border-l-4 border-red-500 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-ban text-red-500 mt-0.5 text-sm"></i>
                        <div>
                            <h3 class="font-semibold text-red-500 text-sm mb-1">Cancellation Reason</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">{{ $order->cancellation_reason }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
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