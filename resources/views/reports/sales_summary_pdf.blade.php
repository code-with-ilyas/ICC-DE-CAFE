<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Item Wise Sale Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            background: white;
            color: #1a1a1a;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ===== HEADER ===== */
        .report-header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .report-header .business-name {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #1a1a1a;
        }

        .report-header .address {
            font-size: 13px;
            color: #555;
            margin-top: 3px;
        }

        .report-header .contact {
            font-size: 13px;
            color: #555;
        }

        /* ===== TITLE ===== */
        .report-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 15px 0 10px 0;
            color: #1a1a1a;
            letter-spacing: 1px;
        }

        .report-subtitle {
            text-align: center;
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }

        /* ===== FILTER INFO ===== */
        .filter-info {
            background: #f8f9fa;
            padding: 10px 15px;
            margin-bottom: 20px;
            border-left: 4px solid #d97706;
            font-size: 13px;
            border-radius: 4px;
        }

        .filter-info strong {
            color: #333;
        }

        .filter-info span {
            color: #555;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-top: 10px;
        }

        table th {
            background: #1a1a1a;
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #333;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        table td {
            padding: 8px 12px;
            border: 1px solid #ccc;
        }

        table tr:nth-child(even) {
            background: #f9fafb;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        /* ===== TOTAL ROW ===== */
        .total-row {
            background: #f3f4f6 !important;
            font-weight: bold;
        }

        .total-row td {
            border-top: 2px solid #333;
            padding: 10px 12px;
            font-size: 14px;
        }

        /* ===== SUMMARY CARDS ===== */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .summary-card {
            background: #f8f9fa;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 12px 18px;
            text-align: center;
        }

        .summary-card .label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-card .value {
            font-size: 22px;
            font-weight: bold;
            color: #1a1a1a;
            margin-top: 3px;
        }

        .summary-card .value.quantity {
            color: #d97706;
        }

        .summary-card .value.revenue {
            color: #16a34a;
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding-top: 15px;
            margin-top: 20px;
            border-top: 2px solid #e5e7eb;
            font-size: 12px;
            color: #6b7280;
        }

        /* ===== PRINT OPTIMIZATION ===== */
        @media print {
            body {
                padding: 15px;
                background: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            table th {
                background: #1a1a1a !important;
                color: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .summary-card {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .filter-info {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .total-row {
                background: #f3f4f6 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        {{-- ===== HEADER ===== --}}
        <div class="report-header">
            <div class="business-name">CHEEZY HUT CAFE</div>
        <div class="address">Canal Road Back Side Gulshan Colony Afridi Gharhi Gulbahar # 5</div>
        <div class="contact">091-2263555 | Cell: 0339-1661007</div>
        </div>

        {{-- ===== TITLE ===== --}}
        <div class="report-title">Item Wise Sale Report</div>

        <div class="report-subtitle">
            @if(isset($startDateInput) && isset($endDateInput) && $startDateInput && $endDateInput)
                From: {{ \Carbon\Carbon::parse($startDateInput)->format('d/m/Y') }} 
                To: {{ \Carbon\Carbon::parse($endDateInput)->format('d/m/Y') }}
            @elseif(isset($year) && isset($month) && $year && $month)
                {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}
            @elseif(isset($year) && $year)
                Year {{ $year }}
            @else
                {{ \Carbon\Carbon::now()->format('F Y') }}
            @endif
        </div>

        {{-- ===== FILTER INFO ===== --}}
        <div class="filter-info">
            <strong>📅 Period:</strong>
            @if(isset($startDateInput) && isset($endDateInput) && $startDateInput && $endDateInput)
                <span>{{ \Carbon\Carbon::parse($startDateInput)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDateInput)->format('d/m/Y') }}</span>
            @elseif(isset($year) && isset($month) && $year && $month)
                <span>{{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</span>
            @elseif(isset($year) && $year)
                <span>Year {{ $year }}</span>
            @else
                <span>{{ \Carbon\Carbon::now()->format('F Y') }}</span>
            @endif
            
            &nbsp;&nbsp;|&nbsp;&nbsp;
            <strong>Total Items:</strong>
            <span>{{ number_format($overallProductSales->sum('total_quantity')) }}</span>
            
            &nbsp;&nbsp;|&nbsp;&nbsp;
            <strong>Total Products:</strong>
            <span>{{ number_format($overallProductSales->count()) }}</span>
        </div>

        {{-- ===== MAIN TABLE ===== --}}
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">S#</th>
                    <th style="width: 10%;">Code</th>
                    <th style="width: 50%;">Material Description</th>
                    <th style="width: 10%;" class="text-center">Quantity</th>
                    <th style="width: 10%;" class="text-center">Sale</th>
                    <th style="width: 15%;" class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @php
                $counter = 1;
                $totalQty = 0;
                $totalAmount = 0;
                @endphp
                
                @foreach($overallProductSales as $item)
                @php
                $qty = $item->total_quantity;
                $price = $item->product->price ?? 0;
                $amount = $qty * $price;
                $totalQty += $qty;
                $totalAmount += $amount;
                $productCode = $item->product->product_id ?? $counter;
                @endphp
                <tr>
                    <td>{{ $counter++ }}</td>
                    <td>{{ $productCode }}</td>
                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                    <td class="text-center font-bold">{{ $qty }}</td>
                    <td class="text-center font-bold">{{ $qty }}</td>
                    <td class="text-right">Rs. {{ number_format($amount, 2) }}</td>
                </tr>
                @endforeach
                
                {{-- ===== TOTAL ROW ===== --}}
                <tr class="total-row">
                    <td colspan="3" class="text-right font-bold" style="font-size: 14px;">TOTAL</td>
                    <td class="text-center font-bold" style="font-size: 14px;">{{ $totalQty }}</td>
                    <td class="text-center font-bold" style="font-size: 14px;">{{ $totalQty }}</td>
                    <td class="text-right font-bold" style="font-size: 14px;">Rs. {{ number_format($totalAmount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        {{-- ===== SUMMARY CARDS ===== --}}
        <div class="summary-cards">
            <div class="summary-card">
                <div class="label">Total Items Sold</div>
                <div class="value quantity">{{ $totalQty }}</div>
            </div>
            <div class="summary-card">
                <div class="label">Total Revenue</div>
                <div class="value revenue">Rs. {{ number_format($totalAmount, 2) }}</div>
            </div>
            <div class="summary-card">
                <div class="label">Total Products</div>
                <div class="value">{{ $overallProductSales->count() }}</div>
            </div>
        </div>

        {{-- ===== FOOTER ===== --}}
        <div class="footer">
            <p>Report generated on {{ now()->format('d/m/Y h:i A') }}</p>
            <p style="font-size: 11px; color: #9ca3af; margin-top: 3px;">This is an auto-generated report from the Sales Dashboard</p>
        </div>

    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>

</body>
</html>