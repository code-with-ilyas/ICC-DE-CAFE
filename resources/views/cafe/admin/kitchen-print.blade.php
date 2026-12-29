<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Order #{{ $order->order_number }} | Cheezy Hut</title>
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
            .kitchen-ticket {
                box-shadow: none;
                border: 1px solid #ddd;
                margin: 0;
                max-width: 100%;
            }
        }
        
        @page {
            size: auto;
            margin: 10mm;
        }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-6 font-mono">

    <div class="max-w-md mx-auto">
        
        <!-- Print Button -->
        <div class="text-center mb-4 no-print">
            <button onclick="window.print()" class="bg-gradient-to-r from-amber-500 to-red-500 hover:from-amber-600 hover:to-red-600 text-white font-bold py-3 px-6 rounded-full shadow-lg transition-all duration-200 inline-flex items-center gap-2">
                <i class="fas fa-print"></i> Print Kitchen Ticket
            </button>
        </div>

        <!-- Kitchen Ticket -->
        <div class="kitchen-ticket bg-white rounded-xl shadow-2xl overflow-hidden border-2 border-dashed border-amber-300">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-red-700 via-amber-700 to-yellow-600 px-5 py-4 text-center">
                <div class="mb-1">
                    <i class="fas fa-utensils text-2xl text-white/80"></i>
                </div>
                <h2 class="text-lg font-black text-white tracking-tight">
                    <span class="drop-shadow-md">𝓒𝓱𝓮𝓮𝔃𝔂</span>
                    <span class="text-yellow-300 drop-shadow-md">𝓗𝓾𝓽</span>
                </h2>
                <p class="text-white/80 text-[10px] uppercase tracking-wider mt-1">KITCHEN ORDER TICKET</p>
            </div>
            
            <!-- Order Number -->
            <div class="bg-gradient-to-r from-amber-500 to-red-500 text-white text-center py-3">
                <p class="text-[10px] font-semibold tracking-wider">ORDER #</p>
                <p class="text-xl font-black tracking-wider">{{ $order->order_number }}</p>
            </div>
            
            <!-- Order Info -->
            <div class="px-4 py-3 border-b border-dashed border-amber-200 bg-amber-50/30">
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <p class="text-[10px] font-bold text-amber-600 uppercase">Order Type</p>
                        <p class="font-semibold text-gray-800">
                            @if($order->order_type == 'takeaway') 🍽️ Takeaway
                            @elseif($order->order_type == 'dine_in') 🍕 Dine In
                            @else 🛵 Delivery
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-amber-600 uppercase">Time</p>
                        <p class="font-semibold text-gray-800">{{ $order->ordered_at ? date('h:i A', strtotime($order->ordered_at)) : date('h:i A') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-amber-600 uppercase">Customer</p>
                        <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-amber-600 uppercase">Phone</p>
                        <p class="font-semibold text-gray-800">{{ $order->customer_phone }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-[10px] font-bold text-amber-600 uppercase">Status</p>
                        <p class="mt-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold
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
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="px-4 py-3">
                <div class="text-center mb-3">
                    <p class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b-2 border-amber-200 inline-block pb-1">
                        <i class="fas fa-clipboard-list mr-1 text-amber-500"></i> ORDER ITEMS
                    </p>
                </div>
                
                <div class="space-y-2">
                    @foreach($order->items as $item)
                    @php
                        $itemSubtotal = $item->price * $item->quantity;
                    @endphp
                    <div class="border-b border-dotted border-amber-100 pb-2 last:border-0">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <span class="font-bold text-gray-800 text-sm">{{ $item->product->name ?? 'Product #'.$item->product_id }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center px-2 py-0.5 bg-amber-100 text-amber-700 rounded-full text-xs font-bold min-w-[40px] text-center">
                                    x{{ $item->quantity }}
                                </span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-[10px] text-gray-400">Rs {{ number_format($item->price, 2) }} each</span>
                            <span class="text-xs font-semibold text-red-600">Rs {{ number_format($itemSubtotal, 2) }}</span>
                        </div>
                        @if($item->special_instructions)
                            <div class="mt-1 text-[10px] text-amber-600 bg-amber-50 p-1 rounded">
                                <i class="fas fa-pencil-alt mr-1"></i> {{ $item->special_instructions }}
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Totals Section - NO TAX -->
            <div class="px-4 py-3 border-t-2 border-dashed border-amber-200 bg-amber-50/50">
                <div class="space-y-1 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal:</span>
                        <span class="font-semibold text-gray-800">Rs {{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->delivery_charge > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Delivery Charge:</span>
                        <span class="font-semibold text-gray-800">Rs {{ number_format($order->delivery_charge, 2) }}</span>
                    </div>
                    @endif
                    @if($order->discount > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Discount:</span>
                        <span class="font-semibold text-red-600">- Rs {{ number_format($order->discount, 2) }}</span>
                    </div>
                    @endif
                    <div class="border-t border-dashed border-amber-200 my-2"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-bold text-gray-700">TOTAL:</span>
                        <span class="text-lg font-black text-red-600">Rs {{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Special Instructions -->
            @if($order->special_instructions)
            <div class="mx-4 mb-3 p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                <p class="text-[10px] font-bold text-yellow-700 uppercase tracking-wider">
                    <i class="fas fa-exclamation-triangle mr-1"></i> SPECIAL INSTRUCTIONS
                </p>
                <p class="text-xs text-yellow-800 mt-1">{{ $order->special_instructions }}</p>
            </div>
            @endif
            
            <!-- Table/Address Info -->
            @if($order->order_type == 'dine_in' && $order->table_number)
            <div class="mx-4 mb-3 p-2 bg-blue-50 rounded-lg text-center">
                <p class="text-[10px] font-bold text-blue-600">TABLE NUMBER</p>
                <p class="text-lg font-black text-blue-700">{{ $order->table_number }}</p>
            </div>
            @endif
            
            @if($order->order_type == 'delivery' && $order->delivery_address)
            <div class="mx-4 mb-3 p-2 bg-green-50 rounded-lg">
                <p class="text-[10px] font-bold text-green-600 uppercase">Delivery Address</p>
                <p class="text-xs text-green-700 mt-1">{{ $order->delivery_address }}</p>
            </div>
            @endif
            
            <!-- Timestamp -->
            <div class="text-center py-3 border-t border-dashed border-amber-200 bg-gray-50">
                <p class="text-[9px] text-gray-400">
                    <i class="far fa-clock mr-1"></i> Printed: {{ date('d/m/Y h:i A') }}
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-print when page loads (uncomment if needed)
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 500);
        // }
    </script>
</body>
</html>