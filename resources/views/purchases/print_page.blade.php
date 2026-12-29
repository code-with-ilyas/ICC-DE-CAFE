<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Report</title>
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
            max-width: 1200px;
            margin: 0 auto;
        }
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
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-top: 10px;
        }
        table th {
            background: #1a1a1a;
            color: white;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #333;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }
        table td {
            padding: 6px 10px;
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
        .total-row {
            background: #f3f4f6 !important;
            font-weight: bold;
        }
        .total-row td {
            border-top: 2px solid #333;
            padding: 8px 10px;
            font-size: 13px;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-completed {
            background: #dcfce7;
            color: #166534;
        }
        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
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
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-card .value {
            font-size: 18px;
            font-weight: bold;
            color: #1a1a1a;
            margin-top: 3px;
        }
        .summary-card .value.gold {
            color: #d97706;
        }
        .summary-card .value.green {
            color: #16a34a;
        }
        .summary-card .value.red {
            color: #dc2626;
        }
        .footer {
            text-align: center;
            padding-top: 15px;
            margin-top: 20px;
            border-top: 2px solid #e5e7eb;
            font-size: 12px;
            color: #6b7280;
        }
        .footer p {
            margin: 3px 0;
        }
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
            .status-pending {
                background: #fef3c7 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .status-completed {
                background: #dcfce7 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .status-cancelled {
                background: #fee2e2 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">

        {{-- Header --}}
        <div class="report-header">
            <div class="business-name">CHEEZY HUT CAFE</div>
            <div class="address">Canal Road Back Side Gulshan Colony Afridi Gharhi Gulbahar # 5</div>
            <div class="contact">091-2263555 | Cell: 0339-1661007</div>
        </div>

        {{-- Title --}}
        <div class="report-title">Purchase Report</div>
        <div class="report-subtitle">
            @if($startDate && $endDate)
                {{ Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @elseif($startDate)
                From: {{ Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            @elseif($endDate)
                To: {{ Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @else
                All Purchases
            @endif
        </div>

        {{-- Filter Info --}}
        <div class="filter-info">
            <strong>📅 Period:</strong>
            @if($startDate && $endDate)
                <span>{{ Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
            @elseif($startDate)
                <span>From {{ Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</span>
            @elseif($endDate)
                <span>Until {{ Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
            @else
                <span>All Time</span>
            @endif
            &nbsp;&nbsp;|&nbsp;&nbsp;
            <strong>Total Orders:</strong>
            <span>{{ $purchases->count() }}</span>
            &nbsp;&nbsp;|&nbsp;&nbsp;
            <strong>Total Amount:</strong>
            <span>Rs {{ number_format($totalAmount, 2) }}</span>
        </div>

        {{-- Table --}}
        <table>
            <thead>
                <tr>
                    <th style="width:5%;">#</th>
                    <th style="width:12%;">PO #</th>
                    <th style="width:20%;">Supplier</th>
                    <th style="width:10%;">Date</th>
                    <th style="width:8%;" class="text-center">Items</th>
                    <th style="width:13%;" class="text-right">Total</th>
                    <th style="width:13%;" class="text-right">Paid</th>
                    <th style="width:13%;" class="text-right">Due</th>
                    <th style="width:10%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @php $counter = 1; @endphp
                @forelse ($purchases as $purchase)
                <tr>
                    <td>{{ $counter++ }}</td>
                    <td class="font-bold">{{ $purchase->purchase_number }}</td>
                    <td>{{ $purchase->supplier_name ?? 'N/A' }}</td>
                    <td>{{ Carbon\Carbon::parse($purchase->purchase_date)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $purchase->items->count() }}</td>
                    <td class="text-right">Rs {{ number_format($purchase->total_amount, 2) }}</td>
                    <td class="text-right text-green-600">Rs {{ number_format($purchase->paid_amount, 2) }}</td>
                    <td class="text-right text-red-600">Rs {{ number_format($purchase->due_amount, 2) }}</td>
                    <td>
                        <span class="status-badge status-{{ $purchase->status }}">
                            {{ ucfirst($purchase->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">No purchases found</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" class="text-right">Subtotal</td>
                    <td class="text-center">{{ $purchases->sum(function($p) { return $p->items->count(); }) }}</td>
                    <td class="text-right">Rs {{ number_format($totalAmount, 2) }}</td>
                    <td class="text-right">Rs {{ number_format($totalPaid, 2) }}</td>
                    <td class="text-right">Rs {{ number_format($totalDue, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        {{-- Summary Cards --}}
        <div class="summary-cards">
            <div class="summary-card">
                <div class="label">Total Orders</div>
                <div class="value gold">{{ $purchases->count() }}</div>
            </div>
            <div class="summary-card">
                <div class="label">Total Amount</div>
                <div class="value gold">Rs {{ number_format($totalAmount, 2) }}</div>
            </div>
            <div class="summary-card">
                <div class="label">Total Paid</div>
                <div class="value green">Rs {{ number_format($totalPaid, 2) }}</div>
            </div>
            <div class="summary-card">
                <div class="label">Total Due</div>
                <div class="value red">Rs {{ number_format($totalDue, 2) }}</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>This is a system-generated purchase report.</p>
            <p style="font-size:11px; color:#9ca3af; margin-top:3px;">Generated on {{ now()->format('d/m/Y h:i A') }}</p>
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