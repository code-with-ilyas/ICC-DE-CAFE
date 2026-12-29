<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Wise Sale Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 20px;
            background: white;
            color: black;
        }

        .report-header {
            text-align: center;
            border-bottom: 3px double black;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .report-header .business-name {
            font-size: 28px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: black;
        }

        .report-header .address {
            font-size: 15px;
            font-weight: 700;
            color: black;
            margin-top: 3px;
        }

        .report-header .contact {
            font-size: 15px;
            font-weight: 700;
            color: black;
        }

        .report-title {
            text-align: center;
            font-size: 24px;
            font-weight: 900;
            text-transform: uppercase;
            margin: 15px 0 10px 0;
            color: black;
            letter-spacing: 2px;
        }

        .report-subtitle {
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            color: black;
            margin-bottom: 15px;
        }

        .filter-info {
            background: white;
            padding: 12px 18px;
            margin-bottom: 20px;
            border-left: 4px solid black;
            font-size: 15px;
            font-weight: 700;
            border-radius: 4px;
            border: 1px solid black;
        }

        .filter-info strong {
            color: black;
            font-weight: 900;
        }

        .filter-info span {
            color: black;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-top: 10px;
        }

        table th {
            background: white;
            color: black;
            padding: 10px 12px;
            text-align: left;
            font-weight: 900;
            border: 2px solid black;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        table td {
            padding: 8px 12px;
            border: 2px solid black;
            font-weight: 700;
            font-size: 13px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: 900;
        }

        .category-name-row {
            background: #e8e8e8 !important;
            font-weight: 900;
        }

        .category-name-row td {
            font-weight: 900;
            font-size: 14px;
            color: black;
        }

        .subtotal-row {
            background: #f0f0f0 !important;
        }

        .subtotal-row td {
            font-weight: 900;
            font-size: 13px;
            border-top: 2px solid black;
            border-bottom: 2px solid black;
            color: black;
            padding: 10px 12px;
        }

        .total-row {
            background: #d0d0d0 !important;
            font-weight: 900;
        }

        .total-row td {
            border-top: 3px solid black;
            padding: 12px 12px;
            font-weight: 900;
            font-size: 16px;
            color: black;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .summary-card {
            background: white;
            border: 2px solid black;
            border-radius: 6px;
            padding: 15px 20px;
            text-align: center;
        }

        .summary-card .label {
            font-size: 14px;
            font-weight: 700;
            color: black;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-card .value {
            font-size: 26px;
            font-weight: 900;
            color: black;
            margin-top: 5px;
        }

        .print-footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid black;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
            color: black;
        }

        .print-footer p {
            margin: 3px 0;
        }

        /* Spacing between categories */
        .category-spacing td {
            padding: 5px 0 !important;
            border: none !important;
            background: white !important;
        }

        @media print {
            body {
                padding: 15px;
            }

            table {
                font-size: 11px;
            }

            table th {
                padding: 6px 8px;
                font-size: 11px;
                background: white !important;
                color: black !important;
                border: 1px solid black !important;
                font-weight: 900 !important;
            }

            table td {
                padding: 5px 8px;
                font-size: 11px;
                border: 1px solid black !important;
                font-weight: 700 !important;
            }

            .category-name-row td {
                font-size: 12px;
                padding: 6px 8px;
            }

            .subtotal-row td {
                font-size: 11px;
                padding: 6px 8px;
            }

            .total-row td {
                font-size: 14px;
                padding: 8px 8px;
            }

            .summary-card .value {
                font-size: 20px;
            }

            .report-header .business-name {
                font-size: 24px;
            }

            .report-title {
                font-size: 20px;
            }

            .filter-info {
                font-size: 13px;
                padding: 8px 12px;
            }

            .summary-card .label {
                font-size: 12px;
            }

            .print-footer {
                font-size: 12px;
            }

            .category-spacing td {
                padding: 3px 0 !important;
                border: none !important;
                background: white !important;
            }

            /* Force all text to black on print */
            * {
                color: black !important;
            }

            .report-header .business-name {
                color: black !important;
            }
            .report-header .address {
                color: black !important;
            }
            .report-header .contact {
                color: black !important;
            }
            .report-title {
                color: black !important;
            }
            .report-subtitle {
                color: black !important;
            }

            .filter-info {
                background: white !important;
                border-color: black !important;
            }
            .filter-info strong {
                color: black !important;
            }
            .filter-info span {
                color: black !important;
            }

            table th {
                background: white !important;
                color: black !important;
                border-color: black !important;
                font-weight: 900 !important;
            }

            table td {
                border-color: black !important;
                color: black !important;
                font-weight: 700 !important;
            }

            .category-name-row {
                background: #e8e8e8 !important;
            }
            .category-name-row td {
                color: black !important;
            }

            .subtotal-row {
                background: #f0f0f0 !important;
            }
            .subtotal-row td {
                color: black !important;
            }

            .total-row {
                background: #d0d0d0 !important;
            }
            .total-row td {
                color: black !important;
            }

            .summary-card {
                border-color: black !important;
                background: white !important;
            }
            .summary-card .label {
                color: black !important;
                font-weight: 700 !important;
            }
            .summary-card .value {
                color: black !important;
                font-weight: 900 !important;
            }

            .print-footer {
                border-color: black !important;
                color: black !important;
            }
            .print-footer p {
                color: black !important;
            }

            .text-center {
                text-align: center !important;
            }
            .text-right {
                text-align: right !important;
            }
            .font-bold {
                font-weight: 900 !important;
            }
        }

        /* Print button styles */
        .no-print {
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        .no-print button {
            padding: 12px 40px;
            background: black;
            color: white;
            border: 2px solid black;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            transition: all 0.3s;
        }

        .no-print button:hover {
            background: white;
            color: black;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    {{-- Print Button --}}
    <div class="no-print">
        <button onclick="window.print()">🖨 Print Report</button>
    </div>

    {{-- Report Header --}}
    <div class="report-header">
        <div class="business-name">CHEEZY HUT CAFE</div>
        <div class="address">Canal Road Back Side Gulshan Colony Afridi Gharhi Gulbahar # 5</div>
        <div class="contact">091-2263555 | Cell: 0339-1661007</div>
    </div>

    {{-- Report Title --}}
    <div class="report-title">Category Wise Sales Report</div>

    {{-- Report Period --}}
    <div class="report-subtitle">
        From:
        @if($startDateInput && $endDateInput)
        {{ \Carbon\Carbon::parse($startDateInput)->format('d/m/Y') }}
        To: {{ \Carbon\Carbon::parse($endDateInput)->format('d/m/Y') }}
        @elseif($year && $month)
        {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}
        @elseif($year)
        Year {{ $year }}
        @else
        {{ \Carbon\Carbon::now()->format('F Y') }}
        @endif
    </div>

    {{-- Filter Info --}}
    <div class="filter-info">
        <strong>📅 Period:</strong>
        @if($startDateInput && $endDateInput)
        <span>{{ \Carbon\Carbon::parse($startDateInput)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDateInput)->format('d/m/Y') }}</span>
        @elseif($year && $month)
        <span>{{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</span>
        @elseif($year)
        <span>Year {{ $year }}</span>
        @else
        <span>{{ \Carbon\Carbon::now()->format('F Y') }}</span>
        @endif

        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Total Items:</strong>
        <span>{{ $overallProductSales->sum('total_quantity') }}</span>

        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Total Categories:</strong>
        <span>{{ count($groupedProducts) }}</span>

        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Total Discount:</strong>
        <span>Rs. {{ number_format($periodTotalDiscount ?? 0, 2) }}</span>
    </div>

    {{-- Main Report Table --}}
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">S.No</th>
                <th style="width: 55%;">Category / Product</th>
                <th style="width: 20%;" class="text-center">Quantity</th>
                <th style="width: 20%;" class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @php
            $counter = 1;
            $grandTotalQty = 0;
            $grandTotalAmount = 0;
            @endphp

            @foreach($groupedProducts as $categoryName => $products)
                @php
                $catQty = collect($products)->sum('total_quantity');
                $catAmount = collect($products)->sum(function($item) { 
                    return ($item->total_quantity ?? 0) * ($item->product->price ?? 0); 
                });
                @endphp

                {{-- Category Name Row (Header) - No totals here --}}
                <tr class="category-name-row">
                    <td class="font-bold">{{ $counter++ }}</td>
                    <td class="font-bold" colspan="3">{{ $categoryName }}</td>
                </tr>

                {{-- Products under this category --}}
                @foreach($products as $item)
                @php
                $qty = $item->total_quantity ?? 0;
                $price = $item->product->price ?? 0;
                $amount = $qty * $price;
                $grandTotalQty += $qty;
                $grandTotalAmount += $amount;
                @endphp
                <tr>
                    <td></td>
                    <td style="padding-left: 30px;">{{ $item->product->name ?? 'N/A' }}</td>
                    <td class="text-center font-bold">{{ $qty }}</td>
                    <td class="text-right font-bold">Rs. {{ number_format($amount, 2) }}</td>
                </tr>
                @endforeach

                {{-- Category Subtotal Row (Bottom of category) --}}
                <tr class="subtotal-row">
                    <td colspan="2" class="text-right font-bold" style="padding-right: 20px;">
                        Category Subtotal
                    </td>
                    <td class="text-center font-bold">{{ $catQty }}</td>
                    <td class="text-right font-bold">Rs. {{ number_format($catAmount, 2) }}</td>
                </tr>

                {{-- Spacing between categories --}}
                @if(!$loop->last)
                <tr class="category-spacing">
                    <td colspan="4"></td>
                </tr>
                @endif
            @endforeach

            {{-- Grand Total Row --}}
            <tr class="total-row">
                <td colspan="2" class="text-right font-bold" style="font-size: 16px;">GRAND TOTAL</td>
                <td class="text-center font-bold" style="font-size: 16px;">{{ $grandTotalQty }}</td>
                <td class="text-right font-bold" style="font-size: 16px;">Rs. {{ number_format($grandTotalAmount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Summary Cards with Discount --}}
    <div class="summary-cards">
        <div class="summary-card">
            <div class="label">Total Items Sold</div>
            <div class="value">{{ $grandTotalQty }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Revenue</div>
            <div class="value">Rs. {{ number_format($grandTotalAmount, 2) }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Categories</div>
            <div class="value">{{ count($groupedProducts) }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Discount</div>
            <div class="value">Rs. {{ number_format($periodTotalDiscount ?? 0, 2) }}</div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="print-footer">
        <p>Report generated on {{ now()->format('d/m/Y h:i A') }}</p>
        <p style="font-size: 12px; margin-top: 3px;">This is an auto-generated report from the Sales Dashboard</p>
    </div>

    <script>
        // Auto print after 1 second
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        };

        // After print, close the window
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>

</html>