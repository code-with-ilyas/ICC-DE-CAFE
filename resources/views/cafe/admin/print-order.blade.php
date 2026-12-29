<!DOCTYPE html>
<html>
<head>
    <title>Order Receipt - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .order-info {
            margin-bottom: 20px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th, .items-table td {
            border-bottom: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .totals {
            border-top: 2px solid #000;
            padding-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
        @media print {
            body {
                padding: 0;
            }
            button {
                display: none;
            }
        }
        button {
            background: #4F46E5;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>☕ Your Cafe Name</h2>
        <p>Order Receipt</p>
    </div>
    
    <div class="order-info">
        <p><strong>Order #:</strong> {{ $order->order_number }}</p>
        <p><strong>Date:</strong> {{ $order->ordered_at->format('d/m/Y h:i A') }}</p>
        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
        <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
        <p><strong>Type:</strong> {{ ucfirst($order->order_type) }}</p>
        @if($order->order_type == 'delivery')
        <p><strong>Address:</strong> {{ $order->delivery_address }}</p>
        @endif
    </div>
    
    <table class="items-table">
        <thead>
            <tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rs {{ number_format($item->product_price, 2) }}</td>
                <td>Rs {{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="totals">
        <p><strong>Subtotal:</strong> Rs {{ number_format($order->subtotal, 2) }}</p>
        <p><strong>Tax (5%):</strong> Rs {{ number_format($order->tax, 2) }}</p>
        @if($order->delivery_charge > 0)
        <p><strong>Delivery:</strong> Rs {{ number_format($order->delivery_charge, 2) }}</p>
        @endif
        <p><strong>Total:</strong> Rs {{ number_format($order->total_amount, 2) }}</p>
    </div>
    
    <div class="footer">
        <p>Thank you for your order!</p>
        <p>For inquiries call: +92 XXX XXXXXXX</p>
    </div>
    
    <button onclick="window.print()">🖨️ Print Receipt</button>
</body>
</html>