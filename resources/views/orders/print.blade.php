<!DOCTYPE html>
<html>

<head>
    <title>{{ \App\Models\CafeSetting::brandName() }}</title>
    <link rel="icon" type="image/png" href="{{ \App\Models\CafeSetting::faviconUrl() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 20px;
            background-color: rgb(86, 90, 95);
            color: #000;
        }

        .receipt {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            padding: 15px;
            background: #fff;
            border: 1px solid #000;
            color: #000;
        }

        /* Header and Logo */
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .logo-wrapper {
            margin: 0;
            padding: 0;
            line-height: 0;
            text-align: center;
        }

        .brand-logo {
            display: block;
            width: auto;
            max-width: 180px;
            max-height: 75px;
            height: auto;
            margin: 0 auto;
            padding: 0;
            object-fit: contain;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .header p {
            margin: 3px 0;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.25;
        }

        .logo-wrapper+p {
            margin-top: 0;
        }

        /* Order Type Selector */
        .order-type-selector {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 10px 0 5px;
            flex-wrap: wrap;
        }

        .order-type-selector label {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border: 2px solid #000;
            background: transparent;
            color: #000;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            transition: background 0.2s;
        }

        .order-type-selector label:hover {
            background: #e0e0e0;
        }

        .order-type-selector input[type="radio"] {
            width: 14px;
            height: 14px;
            margin: 0;
            cursor: pointer;
            accent-color: #000;
        }

        .order-type-selector .selected-label {
            background: #e0e0e0;
            color: #000;
        }

        /* Delivery Address Input */
        .delivery-input-section {
            display: none;
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #000;
            background: #f9f9f9;
            text-align: left;
        }

        .delivery-input-section.active {
            display: block;
        }

        .delivery-input-section label {
            display: block;
            margin-bottom: 5px;
            color: #000;
            font-size: 13px;
            font-weight: 900;
        }

        .delivery-input-section textarea {
            display: block;
            width: 100%;
            min-height: 60px;
            padding: 8px;
            border: 2px solid #000;
            background: #fff;
            color: #000;
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            font-weight: 900;
            resize: vertical;
        }

        .delivery-input-section textarea:focus {
            outline: none;
            background: #f5f5f5;
        }

        /* Order Type Badge */
        .order-type-badge {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 12px;
            border: 2px solid #000;
            font-size: 14px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        /* Bill Information */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2px 12px;
            margin: 8px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            padding: 3px 0;
            border-bottom: 1px dotted #000;
            font-size: 12px;
            font-weight: bold;
            min-width: 0;
        }

        .info-row .label {
            color: #000;
            font-weight: 700;
            flex-shrink: 0;
        }

        .info-row .value {
            color: #000;
            font-weight: 900;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        /* Delivery Information on Receipt */
        .delivery-info {
            display: none;
            margin: 8px 0;
            padding: 8px;
            border: 1px dashed #000;
            border-radius: 3px;
            background: #f9f9f9;
        }

        .delivery-info.visible {
            display: block;
        }

        .delivery-info .delivery-label {
            display: block;
            margin-bottom: 4px;
            color: #000;
            font-size: 13px;
            font-weight: 900;
        }

        .delivery-info .delivery-address {
            color: #000;
            font-size: 12px;
            font-weight: 900;
            line-height: 1.4;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        /* Items Table */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 12px;
            font-weight: bold;
        }

        table th {
            padding: 4px 2px;
            border-bottom: 1px dashed #000;
            text-align: left;
            font-size: 12px;
            font-weight: 900;
        }

        table td {
            padding: 4px 2px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .item-name {
            width: 46%;
            text-align: left;
        }

        .item-price {
            width: 19%;
            text-align: right;
        }

        .item-qty {
            width: 12%;
            text-align: center;
        }

        .item-amount {
            width: 23%;
            text-align: right;
        }

        /* Totals */
        .totals {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px dashed #000;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 3px 0;
            font-size: 14px;
            font-weight: 900;
        }

        .total-row.discount {
            color: #000;
            font-size: 13px;
        }

        .total-row.grand-total {
            margin-top: 5px;
            padding-top: 8px;
            border-top: 2px solid #000;
            font-size: 19px;
            font-weight: 900;
        }

        /* Footer */
        .footer {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px dashed #000;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
        }

        .footer p {
            margin: 3px 0;
        }

        /* Print Button */
        .no-print {
            margin-top: 20px;
            text-align: center;
        }

        .no-print button {
            padding: 15px 50px;
            border: 3px solid #000;
            border-radius: 4px;
            background-color: rgb(241, 16, 16);
            color: #000;
            font-family: 'Courier New', Courier, monospace;
            font-size: 18px;
            font-weight: 900;
            cursor: pointer;
        }

        .no-print button:hover {
            background-color: #ff4444;
        }

        /* Responsive Layout */
        @media screen and (max-width: 420px) {
            body {
                margin: 8px;
            }

            .receipt {
                padding: 10px;
            }

            .brand-logo {
                max-width: 160px;
                max-height: 70px;
            }

            .info-grid {
                gap: 2px 8px;
            }

            .info-row {
                font-size: 11px;
            }

            .order-type-selector {
                gap: 5px;
            }

            .order-type-selector label {
                padding: 5px 7px;
                font-size: 11px;
            }
        }

        /* Printing */
        @media print {
            @page {
                margin: 3mm;
            }

            body {
                margin: 0;
                padding: 0;
                background: #fff;
                color: #000;
            }

            .receipt {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 5px;
                border: none;
                background: #fff;
                color: #000;
            }

            .no-print,
            .order-type-selector,
            .delivery-input-section {
                display: none !important;
            }

            .header {
                padding-bottom: 6px;
                margin-bottom: 6px;
            }

            .logo-wrapper {
                margin: 0;
                padding: 0;
                line-height: 0;
            }

            .brand-logo {
                max-width: 180px;
                max-height: 75px;
                margin: 0 auto;
            }

            .logo-wrapper+p {
                margin-top: 0 !important;
            }

            .header p {
                margin: 2px 0;
            }

            .delivery-info {
                display: none !important;
            }

            .delivery-info.visible {
                display: block !important;
                padding: 6px;
                border: 1px dashed #000 !important;
                background: #fff !important;
            }

            * {
                color: #000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            table {
                font-size: 12px;
            }

            .total-row.grand-total {
                font-size: 19px;
            }

            .info-row {
                font-size: 11px;
            }

            .footer {
                font-size: 12px;
            }

            tr,
            .total-row,
            .info-row {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    @php
        $receiptAddress = \App\Models\CafeSetting::get('cafe_address', 'ICC 2 Filling Station Near Lawi Sheshu Pull Tehsil Drosh District Lower Chitral');
        $receiptPhone = \App\Models\CafeSetting::get('cafe_phone', '0325-0206666');
        $receiptNote = \App\Models\CafeSetting::get('receipt_header_note', 'Customer Copy');
        $receiptFooter = \App\Models\CafeSetting::get('receipt_footer_message', 'Thank You for your kind visit.');
        $receiptPowered = \App\Models\CafeSetting::get('receipt_powered_by', 'Powered by : M.ilyas');
        $receiptPoweredContact = \App\Models\CafeSetting::get('receipt_powered_contact', 'Contact : 03497871912');
        $receiptPaperWidth = \App\Models\CafeSetting::get('receipt_paper_width', '80mm');
    @endphp
    <div class="receipt" style="{{ $receiptPaperWidth === '58mm' ? 'max-width: 280px;' : '' }}">

        <!-- Header -->
        <div class="header">

            <!-- Cafe Logo -->
            <div class="logo-wrapper">
                <img
                    src="{{ \App\Models\CafeSetting::logoUrl() }}"
                    alt="{{ \App\Models\CafeSetting::brandName() }} Logo"
                    class="brand-logo">
            </div>

            <p>
                ADDRESS: {{ $receiptAddress }}
            </p>

            <p style="font-size: 11px;">
                Contact: {{ $receiptPhone }}
            </p>

            <p style="font-size: 12px; margin-top: 5px;">
                {{ $receiptNote }}
            </p>

            <!-- Bill Info -->
            <div class="info-grid">

                <div class="info-row">
                    <span class="label">Bill #:</span>
                    <span class="value">{{ $order->id }}</span>
                </div>

                <div class="info-row">
                    <span class="label">Date:</span>
                    <span class="value">{{ $order->created_at->format('d-m-Y') }}</span>
                </div>

                <div class="info-row">
                    <span class="label">Table:</span>
                    <span class="value">{{ $order->table_number ?? 'N/A' }}</span>
                </div>

                <div class="info-row">
                    <span class="label">Time:</span>
                    <span class="value" id="currentTime"></span>
                </div>

                <div class="info-row">
                    <span class="label">Waiter:</span>
                    <span class="value">{{ $order->waiter_name ?? 'N/A' }}</span>
                </div>

                <div class="info-row">
                    <span class="label">Customer:</span>
                    <span class="value">{{ $order->customer_name }}</span>
                </div>

            </div>

            <!-- Delivery Info Display -->
            <div class="delivery-info" id="deliveryInfoDisplay">
                <span class="delivery-label">📍 DELIVERY ADDRESS:</span>
                <span class="delivery-address" id="deliveryAddressDisplay">No address provided</span>
            </div>

            <div class="divider"></div>

            <!-- Items Table -->
            <table>
                <thead>
                    <tr>
                        <th class="item-name">Description</th>
                        <th class="item-price">Price</th>
                        <th class="item-qty">Qty</th>
                        <th class="item-amount">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @php $counter = 1; @endphp

                    @foreach($order->orderItems as $item)
                    @php $subtotal = $item->price * $item->quantity; @endphp

                    <tr>
                        <td class="item-name">
                            {{ $counter++ }}) {{ $item->product->name ?? 'Unknown' }}
                        </td>

                        <td class="item-price">
                            {{ number_format($item->price, 0) }}
                        </td>

                        <td class="item-qty">
                            {{ $item->quantity }}
                        </td>

                        <td class="item-amount">
                            {{ number_format($subtotal, 0) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="divider"></div>

            <!-- Totals -->
            @php
            $subtotal_sum = $order->orderItems->sum(fn($item) => $item->price * $item->quantity);

            $discountPercent = $order->discount ?? 0;

            $discountAmount = ($subtotal_sum * $discountPercent) / 100;

            if ($discountAmount > $subtotal_sum) {
            $discountAmount = $subtotal_sum;
            }

            $totalItemDiscount = $order->orderItems->sum('discount_amount');
            $taxAmt = (float) ($order->tax_amount ?? 0);
            $serviceAmt = (float) ($order->service_charge_amount ?? 0);

            $grand_total = $subtotal_sum - $totalItemDiscount - $discountAmount + $taxAmt + $serviceAmt;
            @endphp

            <div class="totals">

                <div class="total-row">
                    <span>Subtotal</span>
                    <span>{{ number_format($subtotal_sum, 0) }}</span>
                </div>

                @if($discountAmount > 0 || $totalItemDiscount > 0)
                <div class="total-row discount">
                    <span>Discount ({{ $discountPercent }}%)</span>
                    <span>- {{ number_format($discountAmount + $totalItemDiscount, 0) }}</span>
                </div>
                @endif

                @if($taxAmt > 0)
                <div class="total-row">
                    <span>GST / Tax</span>
                    <span>+ {{ number_format($taxAmt, 0) }}</span>
                </div>
                @endif

                @if($serviceAmt > 0)
                <div class="total-row">
                    <span>Service Charge</span>
                    <span>+ {{ number_format($serviceAmt, 0) }}</span>
                </div>
                @endif

                <div class="total-row grand-total">
                    <span>Grand Total</span>
                    <span>{{ number_format($grand_total, 0) }}</span>
                </div>

                @if(!empty($order->payment_method))
                <div class="total-row" style="font-size: 11px; margin-top: 4px;">
                    <span>Payment ({{ strtoupper($order->payment_method) }})</span>
                    <span>
                        @if(($order->cash_received ?? 0) > 0)
                            Paid {{ number_format($order->cash_received, 0) }}
                            @if(($order->change_returned ?? 0) > 0)
                                | Chg {{ number_format($order->change_returned, 0) }}
                            @endif
                        @else
                            {{ strtoupper($order->payment_status ?? 'PAID') }}
                        @endif
                    </span>
                </div>
                @endif

            </div>

            <!-- Footer -->
            <div class="footer">
                <p>{{ $receiptFooter }}</p>
                @if(!empty($receiptPowered))
                    <p style="font-size: 11px; margin-top: 5px;">{{ $receiptPowered }}</p>
                @endif
                @if(!empty($receiptPoweredContact))
                    <p style="font-size: 11px;">{{ $receiptPoweredContact }}</p>
                @endif
            </div>

        </div>

        @if(session('success'))
        <p style="color: green; font-weight: bold; text-align: center; font-family: 'Courier New', Courier, monospace;">
            {{ session('success') }}
        </p>
        @endif

        @if(session('error'))
        <p style="color: red; font-weight: bold; text-align: center; font-family: 'Courier New', Courier, monospace;">
            {{ session('error') }}
        </p>
        @endif

        <!-- Print Button -->
        <div class="no-print" style="text-align: center;">
            <button onclick="printBill()">PRINT BILL</button>
        </div>

        <script>
            let deliveryAddress = '';

            function updateCurrentTime() {
                const now = new Date();

                const timeString = now.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });

                document.getElementById('currentTime').textContent = timeString;
            }

            function updateOrderType(input) {

                const labels = document.querySelectorAll('.order-option-label');

                labels.forEach(label => {
                    label.classList.remove('selected-label');
                    label.setAttribute('data-selected', '');
                });

                if (input.checked) {

                    input.parentElement.classList.add('selected-label');

                    input.parentElement.setAttribute(
                        'data-selected',
                        input.value
                    );

                    document.getElementById('orderTypeBadge').textContent =
                        input.value;

                    const deliveryInputSection =
                        document.getElementById('deliveryInputSection');

                    const deliveryInfoDisplay =
                        document.getElementById('deliveryInfoDisplay');

                    const deliveryAddressDisplay =
                        document.getElementById('deliveryAddressDisplay');

                    const deliveryAddressInput =
                        document.getElementById('deliveryAddress');

                    deliveryInfoDisplay.classList.remove('visible');

                    deliveryInfoDisplay.style.display = 'none';

                    if (input.value === 'Delivery') {

                        deliveryInputSection.classList.add('active');

                        deliveryInputSection.style.display = 'block';

                        deliveryInfoDisplay.classList.add('visible');

                        deliveryInfoDisplay.style.display = 'block';

                        deliveryAddressInput.addEventListener(
                            'input',
                            function() {

                                deliveryAddress = this.value;

                                if (this.value.trim() !== '') {

                                    deliveryAddressDisplay.textContent =
                                        this.value;

                                } else {

                                    deliveryAddressDisplay.textContent =
                                        'No address provided';
                                }
                            }
                        );

                        if (deliveryAddressInput.value.trim() !== '') {

                            deliveryAddressDisplay.textContent =
                                deliveryAddressInput.value;

                        } else {

                            deliveryAddressDisplay.textContent =
                                'No address provided';
                        }

                    } else {

                        deliveryInputSection.classList.remove('active');

                        deliveryInputSection.style.display = 'none';

                        deliveryInfoDisplay.classList.remove('visible');

                        deliveryInfoDisplay.style.display = 'none';
                    }
                }
            }

            updateCurrentTime();

            setInterval(updateCurrentTime, 60000);

            window.onload = function() {

                updateCurrentTime();

                const selectedInput =
                    document.querySelector(
                        'input[name="order_option"]:checked'
                    );

                if (selectedInput) {

                    updateOrderType(selectedInput);

                } else {

                    const defaultInput =
                        document.querySelector(
                            'input[name="order_option"][value="Dine In"]'
                        );

                    if (defaultInput) {

                        defaultInput.checked = true;

                        updateOrderType(defaultInput);
                    }
                }
            };

            function printBill() {

                const deliveryRadio =
                    document.querySelector(
                        'input[name="order_option"][value="Delivery"]'
                    );

                const deliveryInfoDisplay =
                    document.getElementById('deliveryInfoDisplay');

                if (deliveryRadio && deliveryRadio.checked) {

                    const addressInput =
                        document.getElementById('deliveryAddress');

                    if (addressInput.value.trim() === '') {

                        alert(
                            '⚠️ Please enter the delivery address before printing.'
                        );

                        addressInput.focus();

                        return;
                    }

                    deliveryInfoDisplay.classList.add('visible');

                    deliveryInfoDisplay.style.display = 'block';

                } else {

                    deliveryInfoDisplay.classList.remove('visible');

                    deliveryInfoDisplay.style.display = 'none';
                }

                window.print();
            }

            window.onafterprint = function() {
                @if(!empty($closeAfterPrint))
                    // Receipt print ho gayi, ab order Paid / Close karke Orders par wapas.
                    document.getElementById('closeAfterPrintForm').submit();
                @else
                    window.location.href = "{{ route('orders.index') }}";
                @endif
            };
            // One page print: direct dialog, print/cancel ke baad Orders par wapas.
            window.addEventListener('load', function() { setTimeout(function() { window.print(); }, 300); });
        </script>
        @if(!empty($closeAfterPrint))
            <form id="closeAfterPrintForm" method="POST" action="{{ route('orders.counter-status', $order) }}" style="display:none">
                @csrf
                <input type="hidden" name="close_after_print" value="1">
            </form>
        @endif

</body>

</html>