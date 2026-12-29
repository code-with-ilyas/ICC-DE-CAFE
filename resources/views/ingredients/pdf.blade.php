<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ingredients Report - {{ $year }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            background: #0f172a;
            color: #f1f5f9;
        }

        /* Main Container */
        .container {
            padding: 20px;
        }

        /* Header Section */
        .header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .header h2 {
            color: #fef08a;
            margin: 0 0 5px 0;
            font-size: 24px;
        }

        .header p {
            color: #94a3b8;
            margin: 0;
            font-size: 12px;
        }

        /* Card Styles */
        .card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #fef08a 0%, #eab308 100%);
            color: #0f172a;
            padding: 12px 16px;
            font-weight: bold;
            font-size: 14px;
            border-bottom: 1px solid #ca8a04;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #334155;
            padding: 8px 10px;
            text-align: center;
        }

        th {
            background-color: #0f172a;
            color: #fef08a;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }

        td {
            background-color: #1e293b;
            color: #f1f5f9;
        }

        /* Badge Styles */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            min-width: 45px;
            text-align: center;
        }

        /* Type-specific badge colors */
        .small {
            background-color: #fef08a;
            color: #0f172a;
        }

        .medium {
            background-color: #eab308;
            color: #0f172a;
        }

        .large {
            background-color: #ca8a04;
            color: #0f172a;
        }

        .with_burger {
            background-color: #f59e0b;
            color: #0f172a;
        }

        .plate {
            background-color: #d97706;
            color: #0f172a;
        }

        /* Regular badge for totals */
        .badge-total {
            background-color: #fef08a;
            color: #0f172a;
            font-weight: bold;
        }

        /* Monthly Table Compact Mode */
        .monthly-table th,
        .monthly-table td {
            font-size: 9px;
            padding: 6px 4px;
        }

        .monthly-table .badge {
            font-size: 8px;
            padding: 3px 6px;
            min-width: 35px;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid #334155;
            color: #64748b;
            font-size: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    {{-- Header Section --}}
    <div class="header">
        <h2>📊 Ingredients Calculation Report</h2>
        <p>Annual Report - {{ $year }} | Generated on {{ now()->format('F j, Y') }}</p>
        <p style="font-size: 11px; margin-top: 8px; color: #818cf8;">
            <i>Confidential - Internal Use Only</i>
        </p>
    </div>

    @php
        $icons = [
            'cheese' => '🧀',
            'fries' => '🍟',
            'chicken' => '🍗'
        ];

        $displayNames = [
            'cheese' => 'Cheese Used In Each Pizza (Grams)',
            'fries' => 'French Fries Used In Orders (Grams)',
            'chicken' => 'Chicken Used In Pizzas (Grams)'
        ];

        $cheeseHeaderSequence = ['small', 'medium', 'large'];
        $monthNames = [
            1=>'Jan', 2=>'Feb', 3=>'Mar', 4=>'Apr', 5=>'May', 6=>'Jun',
            7=>'Jul', 8=>'Aug', 9=>'Sep', 10=>'Oct', 11=>'Nov', 12=>'Dec'
        ];
    @endphp

    {{-- ================= INGREDIENT TOTAL TABLES ================= --}}
    @foreach($ingredients as $ingredient => $data)
    <div class="card">
        <div class="card-header">
            {{ $icons[$ingredient] ?? '📦' }} {{ $displayNames[$ingredient] ?? ucfirst($ingredient) }} - {{ $year }}
        </div>

        <table>
            <thead>
                <tr>
                    @php
                        $subKeys = $ingredient === 'cheese'
                            ? $cheeseHeaderSequence
                            : array_filter(array_keys($data), fn($k) => $k !== 'total');
                    @endphp

                    @foreach($subKeys as $key)
                        <th>{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                    @endforeach
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    @foreach($subKeys as $key)
                        <td>
                            <span class="badge {{ $key }}">
                                {{ $data[$key] ?? 0 }}
                            </span>
                        </td>
                    @endforeach
                    <td>
                        <span class="badge badge-total">
                            {{ $data['total'] ?? 0 }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    @endforeach

    {{-- ================= MONTHLY SUMMARY TABLES ================= --}}
    @foreach(['cheese', 'fries', 'chicken'] as $ingredient)
    @if(isset($monthlySummary[1][$ingredient]))
    <div class="card">
        <div class="card-header">
            {{ $icons[$ingredient] ?? '📦' }} Monthly {{ ucfirst($ingredient) }} Usage (Grams) - {{ $year }}
        </div>

        <table class="monthly-table">
            <thead>
                <tr>
                    @foreach($monthNames as $m)
                        <th>{{ $m }}</th>
                    @endforeach
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    @php $total = 0; @endphp
                    @foreach(range(1,12) as $m)
                        @php
                            $val = $monthlySummary[$m][$ingredient]['total'] ?? 0;
                            $total += $val;
                        @endphp
                        <td>
                            <span class="badge badge-total">{{ $val }}</span>
                        </td>
                    @endforeach
                    <td>
                        <span class="badge badge-total" style="background-color: #fef08a; font-weight: bold;">
                            {{ $total }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    @endif
    @endforeach

    {{-- Footer --}}
    <div class="footer">
        <p>Business Analytics Dashboard | Ingredients Report {{ $year }}</p>
        <p>This report is system generated and does not require signature</p>
    </div>

</div>

</body>
</html>