<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }} | Cheezy Hut</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .print-button {
                display: none;
            }
            .no-print {
                display: none;
            }
            .invoice-container {
                box-shadow: none;
                border-radius: 0;
                margin: 0;
                padding: 0;
            }
        }
        
        @page {
            size: A4;
            margin: 0;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-red-50 p-4 md:p-8 font-sans">

    <div class="max-w-4xl mx-auto">
        <!-- Print Button -->
        <div class="text-right mb-4 no-print">
            <button onclick="window.print()" class="bg-gradient-to-r from-amber-500 to-red-500 hover:from-amber-600 hover:to-red-600 text-white font-bold py-3 px-6 rounded-full shadow-lg transition-all duration-200 inline-flex items-center gap-2">
                <i class="fas fa-print"></i> Print / Save as PDF
            </button>
        </div>

        <!-- Invoice Container -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-amber-100">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-red-700 via-amber-700 to-yellow-600 px-6 md:px-8 py-8 text-center">
                <div class="mb-2">
                    <i class="fas fa-utensils text-5xl text-white/80 mb-2"></i>
                </div>
                <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">
                    <span class="drop-shadow-md">𝓒𝓱𝓮𝓮𝔃𝔂</span>
                    <span class="text-yellow-300 drop-shadow-md">𝓗𝓾𝓽</span>
                </h1>
                <p class="text-white/80 text-sm mt-2">Fresh & Delicious Food</p>
                <p class="text-white/60 text-xs mt-3">
                    <i class="fas fa-map-marker-alt mr-1"></i> 123 Food Street, Colombo, Sri Lanka
                </p>
                <p class="text-white/60 text-xs">
                    <i class="fas fa-phone mr-1"></i> +94 11 234 5678 | 
                    <i class="fas fa-envelope mr-1"></i> info@cheezyhut.com
                </p>
                <div class="mt-4 pt-2 border-t border-white/20">
                    <h2 class="text-xl font-bold text-white">TAX INVOICE / RECEIPT</h2>
                </div>
            </div>
            
            <!-- Body -->
            <div class="p-6 md:p-8">
                
                <!-- Order Info Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6 pb-4 border-b-2 border-amber-100">
                    <div class="bg-amber-50 rounded-xl p-3 text-center">
                        <p class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Order Number</p>
                        <p class="text-sm font-bold text-gray-800 mt-1">{{ $order->order_number }}</p>
                    </div>
                    <div class="bg-amber-50 rounded-xl p-3 text-center">
                        <p class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Order Date</p>
                        <p class="text-sm font-bold text-gray-800 mt-1">{{ $order->ordered_at ? date('d/m/Y h:i A', strtotime($order->ordered_at)) : date('d/m/Y h:i A') }}</p>
                    </div>
                    <div class="bg-amber-50 rounded-xl p-3 text-center">
                        <p class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Order Status</p>
                        <p class="mt-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                                @if($order->order_status == 'pending') bg-yellow-100 text-yellow-700
                                @elseif($order->order_status == 'confirmed') bg-blue-100 text-blue-700
                                @elseif($order->order_status == 'preparing') bg-indigo-100 text-indigo-700
                                @elseif($order->order_status == 'ready') bg-green-100 text-green-700
                                @elseif($order->order_status == 'completed') bg-gray-100 text-gray-700
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ strtoupper($order->order_status) }}
                            </span>
                        </p>
                    </div>
                    <div class="bg-amber-50 rounded-xl p-3 text-center">
                        <p class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Payment Method</p>
                        <p class="text-sm font-bold text-gray-800 mt-1">
                            @if($order->payment_method == 'cash') 💵 Cash
                            @elseif($order->payment_method == 'card') 💳 Card
                            @else 📱 Online
                            @endif
                        </p>
                    </div>
                </div>
                
                <!-- Customer Details -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 border-l-4 border-amber-500 pl-3 mb-3">
                        <i class="fas fa-user mr-2 text-amber-500"></i>Customer Details
                    </h3>
                    <div class="bg-amber-50/50 rounded-xl p-4 border border-amber-100">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs text-gray-500">Full Name</p>
                                <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Phone Number</p>
                                <p class="font-semibold text-gray-800">{{ $order->customer_phone }}</p>
                            </div>
                            @if($order->customer_email)
                            <div>
                                <p class="text-xs text-gray-500">Email</p>
                                <p class="font-semibold text-gray-800">{{ $order->customer_email }}</p>
                            </div>
                            @endif
                            @if($order->order_type == 'delivery' && $order->delivery_address)
                            <div>
                                <p class="text-xs text-gray-500">Delivery Address</p>
                                <p class="font-semibold text-gray-800">{{ $order->delivery_address }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-xs text-gray-500">Order Type</p>
                                <p class="font-semibold text-gray-800">
                                    @if($order->order_type == 'takeaway') 🍽️ Takeaway
                                    @elseif($order->order_type == 'dine_in') 🍕 Dine In
                                    @else 🛵 Delivery
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Items Table -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 border-l-4 border-amber-500 pl-3 mb-3">
                        <i class="fas fa-shopping-bag mr-2 text-amber-500"></i>Order Items
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gradient-to-r from-amber-50 to-red-50 border-b-2 border-amber-200">
                                    <th class="px-3 py-2 text-left text-xs font-bold text-gray-600 w-12">#</th>
                                    <th class="px-3 py-2 text-left text-xs font-bold text-gray-600">Item</th>
                                    <th class="px-3 py-2 text-center text-xs font-bold text-gray-600 w-20">Qty</th>
                                    <th class="px-3 py-2 text-right text-xs font-bold text-gray-600 w-28">Unit Price</th>
                                    <th class="px-3 py-2 text-right text-xs font-bold text-gray-600 w-28">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-amber-100">
                                @foreach($order->items as $index => $item)
                                <tr class="hover:bg-amber-50/30 transition">
                                    <td class="px-3 py-2 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2">
                                        <span class="font-semibold text-gray-800">{{ $item->product->name ?? 'Product #'.$item->product_id }}</span>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 bg-amber-100 text-amber-700 rounded-full text-xs font-bold min-w-[40px]">
                                            {{ $item->quantity }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-right text-gray-600">Rs {{ number_format($item->price, 2) }}</td>
                                    <td class="px-3 py-2 text-right font-semibold text-red-600">Rs {{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Totals -->
                <div class="border-t-2 border-amber-200 pt-4 mt-4">
                    <div class="flex justify-end">
                        <div class="w-full md:w-72 space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Subtotal:</span>
                                <span class="font-semibold text-gray-800">Rs {{ number_format($subtotal, 2) }}</span>
                            </div>
                            @if($deliveryCharge > 0)
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Delivery Charge:</span>
                                <span class="font-semibold text-gray-800">Rs {{ number_format($deliveryCharge, 2) }}</span>
                            </div>
                            @endif
                            <div class="border-t border-amber-200 my-2"></div>
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-gray-800">TOTAL:</span>
                                <span class="text-2xl font-black text-red-600">Rs {{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Special Instructions -->
                @if($order->special_instructions)
                <div class="mt-6 p-4 bg-amber-50 rounded-xl border-l-4 border-amber-500">
                    <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">Special Instructions</p>
                    <p class="text-sm text-gray-700 mt-1">{{ $order->special_instructions }}</p>
                </div>
                @endif
                
            </div>
            
            <!-- Footer -->
            <div class="bg-gradient-to-r from-gray-50 to-amber-50 px-6 py-4 text-center border-t border-amber-100">
                <p class="text-xs text-gray-500">
                    <i class="fas fa-heart text-red-500 mr-1"></i> Thank you for ordering from Cheezy Hut!
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    For inquiries, please call us at +94 11 234 5678
                </p>
                <p class="text-[10px] text-gray-400 mt-2">
                    This is a computer generated invoice - no signature required
                </p>
            </div>
        </div>
    </div>

</body>
</html>