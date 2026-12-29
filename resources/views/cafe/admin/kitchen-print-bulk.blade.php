<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Kitchen Orders</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            background: #f0f0f0;
            padding: 20px;
        }
        
        .bulk-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        
        .kitchen-ticket {
            width: 280px;
            background: white;
            border: 1px dashed #ccc;
            border-radius: 8px;
            overflow: hidden;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        .ticket-header {
            background: #1a1a2e;
            color: white;
            padding: 10px;
            text-align: center;
        }
        
        .ticket-header h3 {
            font-size: 14px;
        }
        
        .order-number {
            background: #ff6b35;
            color: white;
            text-align: center;
            padding: 8px;
            font-size: 16px;
            font-weight: bold;
        }
        
        .order-info {
            padding: 10px;
            font-size: 11px;
            border-bottom: 1px dashed #ddd;
        }
        
        .items-section {
            padding: 10px;
        }
        
        .kitchen-item {
            padding: 5px 0;
            font-size: 12px;
            border-bottom: 1px dotted #eee;
        }
        
        .item-row {
            display: flex;
            justify-content: space-between;
        }
        
        .item-instruction {
            font-size: 9px;
            color: #888;
            margin-top: 3px;
        }
        
        .special-instructions {
            padding: 8px;
            background: #fff9e6;
            font-size: 10px;
            margin-top: 5px;
        }
        
        .print-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
        }
        
        @media print {
            .print-button {
                display: none;
            }
            .kitchen-ticket {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="bulk-container">
        @foreach($orders as $order)
            <div class="kitchen-ticket">
                <div class="ticket-header">
                    <h3>ICC DE CAFE - KITCHEN</h3>
                </div>
                <div class="order-number">#{{ $order->order_number }}</div>
                <div class="order-info">
                    <div>Type: {{ strtoupper($order->order_type) }}</div>
                    <div>Time: {{ $order->ordered_at ? date('h:i A', strtotime($order->ordered_at)) : date('h:i A') }}</div>
                </div>
                <div class="items-section">
                    @foreach($order->items as $item)
                        <div class="kitchen-item">
                            <div class="item-row">
                                <span>{{ $item->product->name ?? 'Product #'.$item->product_id }}</span>
                                <span><strong>x{{ $item->quantity }}</strong></span>
                            </div>
                            @if($item->special_instructions)
                                <div class="item-instruction">📝 {{ $item->special_instructions }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @if($order->special_instructions)
                    <div class="special-instructions">
                        ⚠️ {{ $order->special_instructions }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
    
    <button class="print-button" onclick="window.print()">🖨️ Print All</button>
</body>
</html>