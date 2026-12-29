<!DOCTYPE html>
<html>

<head>
    <title>{{ \App\Models\CafeSetting::brandName() }} - Kitchen Order</title>
    <link rel="icon" type="image/png" href="{{ \App\Models\CafeSetting::faviconUrl() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 10px;
            background-color: #f0f0f0;
            color: black;
        }

        .kitchen-receipt {
            max-width: 500px;
            margin: 0 auto;
            background: #ffffff;
            padding: 15px;
            border: 2px solid #000;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Additional Items Notice */
        .additional-items-notice {
            background: #fff3f3;
            border: 2px solid #ff0000;
            color: #ff0000;
            padding: 10px;
            margin: 10px 0;
            text-align: center;
            font-weight: 900;
            font-size: 14px;
            display: none;
        }

        .additional-items-notice.active {
            display: block;
        }

        .additional-items-notice .sub-text {
            font-size: 11px;
            font-weight: 700;
            display: block;
            margin-top: 3px;
        }

        /* Header - Smaller */
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #000;
        }

        .header .sub-title {
            font-size: 12px;
            font-weight: 700;
            margin: 2px 0;
            letter-spacing: 2px;
            color: #000;
        }

        .header .copy-type {
            font-size: 14px;
            font-weight: 900;
            margin-top: 5px;
            padding: 3px 15px;
            border: 2px solid #000;
            display: inline-block;
            background: transparent;
            color: #000;
            letter-spacing: 2px;
        }

        /* Order Type Display */
        .order-type-display {
            text-align: center;
            margin: 10px 0 5px 0;
            padding: 5px;
            background: transparent;
            border: 2px solid #000;
            font-weight: 900;
            font-size: 14px;
            letter-spacing: 2px;
            color: #000;
        }

        .order-type-display .selected-type {
            color: #000;
            font-weight: 900;
        }

        /* Order Type Selector */
        .order-type-selector {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 10px 0 5px 0;
            flex-wrap: wrap;
        }

        .order-type-selector label {
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            padding: 5px 12px;
            border: 2px solid #000;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
            background: transparent;
            color: #000;
        }

        .order-type-selector label:hover {
            background: #e0e0e0;
        }

        .order-type-selector input[type="radio"] {
            width: 14px;
            height: 14px;
            cursor: pointer;
        }

        .order-type-selector .selected-label {
            background: #e0e0e0 !important;
            color: #000 !important;
        }

        .order-type-selector .selected-label input[type="radio"] {
            accent-color: #000;
        }

        /* Delivery Section - Only visible for Delivery on screen */
        .delivery-section {
            margin: 8px 0;
            padding: 10px;
            border: 1px solid #000;
            background: transparent;
            display: none;
        }

        .delivery-section.active {
            display: block;
        }

        .delivery-section label {
            font-weight: 900;
            font-size: 12px;
            display: block;
            margin-bottom: 4px;
            color: #000;
        }

        .delivery-section textarea {
            width: 100%;
            padding: 6px;
            border: 2px solid #000;
            font-family: 'Courier New', Courier, monospace;
            font-weight: 700;
            background: transparent;
            color: #000;
            box-sizing: border-box;
            font-size: 12px;
            min-height: 50px;
        }

        .delivery-section textarea:focus {
            outline: none;
            background: #f5f5f5;
        }

        /* Delivery Address Display - Only shows in print for Delivery */
        .delivery-address-display {
            margin-top: 8px;
            padding: 8px;
            border: 1px dashed #000;
            background: transparent;
            font-weight: 900;
            color: #000;
            font-size: 12px;
            display: none;
        }

        .delivery-address-display.active {
            display: block;
        }

        .delivery-address-display .address-label {
            font-weight: 900;
            display: block;
            margin-bottom: 3px;
            color: #000;
        }

        .delivery-address-display .address-text {
            font-weight: 900;
            color: #000;
            font-size: 12px;
            line-height: 1.4;
        }

        /* Info Section - Side by Side */
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 15px;
            background: transparent;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #000;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 700;
            padding: 3px 0;
            border-bottom: 1px dotted #000;
        }

        .info-row:nth-child(odd) {
            border-bottom: 1px dotted #000;
        }

        .info-row .label {
            color: #000;
            font-weight: 700;
        }

        .info-row .value {
            color: #000;
            font-weight: 900;
        }

        /* Table - No Price Column, White Header */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
            font-size: 16px;
        }

        thead th {
            background: #ffffff !important;
            color: #000;
            padding: 10px 8px;
            text-align: left;
            font-weight: 900;
            font-size: 16px;
            border: 2px solid #000;
        }

        thead th:last-child {
            text-align: center;
        }

        tbody td {
            padding: 10px 8px;
            border-bottom: 1px solid #000;
            font-weight: 700;
            color: #000;
            font-size: 16px;
        }

        tbody td:last-child {
            text-align: center;
        }

        tbody tr:last-child td {
            border-bottom: 2px solid #000;
        }

        .item-number {
            width: 15%;
            font-weight: 900;
        }

        .item-name {
            width: 65%;
            font-weight: 700;
        }

        .item-qty {
            width: 20%;
            text-align: center;
            font-weight: 900;
            font-size: 20px;
        }

        /* Footer */
        .footer {
            text-align: center;
            border-top: 2px dashed #000;
            padding-top: 12px;
            margin-top: 12px;
        }

        .footer p {
            margin: 4px 0;
            font-weight: 700;
            font-size: 13px;
            color: #000;
        }

        .footer .thank-you {
            font-size: 16px;
            letter-spacing: 1px;
            color: #000;
            font-weight: 900;
        }

        .footer .powered-by {
            font-size: 11px;
            color: #000;
        }

        /* Print Button */
        .no-print {
            text-align: center;
            margin-top: 20px;
        }

        .no-print button {
            padding: 12px 50px;
            background: #000;
            color: #fff;
            border: 3px solid #000;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 900;
            font-size: 16px;
            font-family: 'Courier New', Courier, monospace;
            transition: all 0.3s;
        }

        .no-print button:hover {
            background: #fff;
            color: #000;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }

            .kitchen-receipt {
                max-width: 100%;
                border: none;
                padding: 10px;
                margin: 0;
                box-shadow: none;
            }

            .no-print {
                display: none !important;
            }

            .order-type-selector {
                display: none !important;
            }

            .order-type-display {
                display: block !important;
                background: transparent !important;
                color: #000 !important;
                border: 2px solid #000 !important;
                padding: 5px !important;
                font-size: 14px !important;
            }

            .order-type-display .selected-type {
                color: #000 !important;
            }

            .delivery-section {
                display: none !important;
            }

            /* Only show delivery address in print if Delivery is selected */
            .delivery-address-display.active {
                display: block !important;
                border: 1px dashed #000 !important;
            }

            /* Hide delivery address if not active */
            .delivery-address-display:not(.active) {
                display: none !important;
            }

            * {
                color: #000 !important;
            }

            .header .copy-type {
                background: transparent !important;
                color: #000 !important;
                border: 2px solid #000 !important;
            }

            .info-section {
                background: transparent !important;
                border: 1px solid #000 !important;
            }

            thead th {
                background: #ffffff !important;
                color: #000 !important;
                border: 2px solid #000 !important;
            }

            .info-row {
                border-bottom: 1px dotted #000 !important;
            }

            .info-row .label {
                color: #000 !important;
            }

            .info-row .value {
                color: #000 !important;
            }

            tbody td {
                border-bottom: 1px solid #000 !important;
                color: #000 !important;
            }

            tbody tr:last-child td {
                border-bottom: 2px solid #000 !important;
            }

            .footer {
                border-top: 2px dashed #000 !important;
            }

            .footer p {
                color: #000 !important;
            }

            .footer .powered-by {
                color: #000 !important;
            }
        }
    </style>
</head>

<body>
    <div class="kitchen-receipt">
        <!-- Header -->
        <div class="header">
            <h1>𝓒𝓱𝓮𝓮𝔃𝔂 𝓗𝓾𝓽</h1>
            <div class="sub-title">✦ RESTAURANT ✦</div>
            <div class="copy-type">KITCHEN COPY</div>
            
            <!-- ====== ADDITIONAL ITEMS NOTICE ====== -->
            @if(isset($isFirstPrint) && !$isFirstPrint)
            <div class="additional-items-notice active">
                ⚠️ ADDITIONAL ITEMS ONLY
                <span class="sub-text">Previously printed items are not shown</span>
            </div>
            @endif
            
            <!-- Order Type Display (visible in print) -->
            <div class="order-type-display" id="orderTypeDisplay" style="display: none;">
                ORDER TYPE: <span class="selected-type" id="selectedTypeText">SERVIS</span>
            </div>

            <!-- Order Type Selector (visible on screen) -->
            <div class="order-type-selector" id="orderTypeSelector">
                <label class="order-option-label selected-label" data-selected="Servis">
                    <input class="order-option-input" type="radio" name="order_option" value="Servis" checked onchange="updateOrderType(this)"> 
                    SERVIS
                </label>
                <label class="order-option-label" data-selected="">
                    <input class="order-option-input" type="radio" name="order_option" value="Take A Way" onchange="updateOrderType(this)"> 
                    TAKE AWAY
                </label>
                <label class="order-option-label" data-selected="">
                    <input class="order-option-input" type="radio" name="order_option" value="Delivery" onchange="updateOrderType(this)"> 
                    DELIVERY
                </label>
            </div>

            <!-- Delivery Address Input (visible on screen when Delivery is selected) -->
            <div class="delivery-section" id="deliverySection">
                <label for="deliveryAddress">📍 DELIVERY ADDRESS:</label>
                <textarea id="deliveryAddress" placeholder="Enter delivery address..." rows="2"></textarea>
                <div style="margin-top: 5px; font-size: 10px; color: #000; font-weight: 700;">
                    ⚠️ Please enter complete address with landmark
                </div>
            </div>

            <!-- Delivery Address Display (visible in print only when Delivery is selected) -->
            <div class="delivery-address-display" id="deliveryAddressDisplay">
                <span class="address-label">📍 DELIVERY ADDRESS:</span>
                <span class="address-text" id="deliveryAddressText">No address provided</span>
            </div>
        </div>

        <!-- Order Info - Side by Side -->
        <div class="info-section">
            <div class="info-row">
                <span class="label">📅 DATE</span>
                <span class="value">{{ $order->created_at->format('d-m-Y') }}</span>
            </div>
            <div class="info-row">
                <span class="label">⏰ TIME</span>
                <span class="value" id="currentTime"></span>
            </div>
            <div class="info-row">
                <span class="label">👤 CUSTOMER</span>
                <span class="value">{{ $order->customer_name }}</span>
            </div>
            <div class="info-row">
                <span class="label">🪑 TABLE</span>
                <span class="value">{{ $order->table_number ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="label">👨‍🍳 WAITER</span>
                <span class="value">{{ $order->waiter_name ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="label">🔢 ORDER #</span>
                <span class="value">{{ $order->id }}</span>
            </div>
        </div>

        <!-- ====== ITEMS TABLE - USING $items VARIABLE ====== -->
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">#</th>
                    <th style="width: 65%;">ITEM</th>
                    <th style="width: 20%; text-align: center;">QTY</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td style="font-weight: 900;">{{ $loop->iteration }}</td>
                    <td style="font-weight: 700;">{{ $item->product->name ?? 'Unknown Product' }}</td>
                    <td style="text-align: center; font-weight: 900; font-size: 20px;">× {{ $item->quantity }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; font-weight: 900; color: #999; padding: 20px;">
                        No items to display
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p class="thank-you">✦ Thank You ✦</p>
            <p style="font-size: 12px;">Please prepare with care</p>
            <p class="powered-by">Powered by : Cheezy Hut</p>
        </div>
    </div>

    <!-- Print Button -->
    <div class="no-print">
        <button onclick="printBill()">🖨 PRINT BILL</button>
    </div>

    <script>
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
                input.parentElement.setAttribute('data-selected', input.value);
                
                document.getElementById('selectedTypeText').textContent = input.value;
                document.getElementById('orderTypeDisplay').style.display = 'block';

                const deliverySection = document.getElementById('deliverySection');
                const deliveryDisplay = document.getElementById('deliveryAddressDisplay');
                
                if (input.value === 'Delivery') {
                    deliverySection.classList.add('active');
                    deliverySection.style.display = 'block';
                    deliveryDisplay.classList.add('active');
                    
                    const addressInput = document.getElementById('deliveryAddress');
                    const addressText = document.getElementById('deliveryAddressText');
                    
                    addressInput.addEventListener('input', function() {
                        if (this.value.trim() !== '') {
                            addressText.textContent = this.value;
                        } else {
                            addressText.textContent = 'No address provided';
                        }
                    });
                    
                    if (addressInput.value.trim() !== '') {
                        addressText.textContent = addressInput.value;
                    }
                } else {
                    deliverySection.classList.remove('active');
                    deliverySection.style.display = 'none';
                    deliveryDisplay.classList.remove('active');
                    deliveryDisplay.style.display = 'none';
                }
            }
        }

        updateCurrentTime();
        setInterval(updateCurrentTime, 60000);

        window.onload = function() {
            updateCurrentTime();
            const selectedInput = document.querySelector('input[name="order_option"]:checked');
            if (selectedInput) {
                updateOrderType(selectedInput);
            } else {
                const defaultInput = document.querySelector('input[name="order_option"][value="Servis"]');
                if (defaultInput) {
                    defaultInput.checked = true;
                    updateOrderType(defaultInput);
                }
            }
        };

        function printBill() {
            const deliveryRadio = document.querySelector('input[name="order_option"][value="Delivery"]');
            if (deliveryRadio && deliveryRadio.checked) {
                const addressInput = document.getElementById('deliveryAddress');
                if (addressInput.value.trim() === '') {
                    alert('⚠️ Please enter the delivery address before printing.');
                    addressInput.focus();
                    return;
                }
            }
            window.print();
        }

        window.onafterprint = function() {
                window.location.href = "{{ route('orders.index') }}";
            };
            // One page print: direct dialog, print/cancel ke baad Orders par wapas.
            window.addEventListener('load', function() { setTimeout(function() { window.print(); }, 300); });
    </script>
</body>

</html>