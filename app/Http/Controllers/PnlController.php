<?php

namespace App\Http\Controllers;

use App\Models\CafeSetting;
use App\Models\Expense;
use App\Models\OnlineOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Purchase;
use App\Models\PurchaseStock;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PnlController extends Controller
{
    protected function resolveDateRange(Request $request): array
    {
        $preset = $request->input('preset', '');
        $from = $request->input('from_date');
        $to = $request->input('to_date');

        if ($preset !== '') {
            $today = now();
            [$start, $end] = match ($preset) {
                'today' => [$today->copy(), $today->copy()],
                'yesterday' => [$today->copy()->subDay(), $today->copy()->subDay()],
                'last_7_days' => [$today->copy()->subDays(6), $today->copy()],
                'last_30_days' => [$today->copy()->subDays(29), $today->copy()],
                'last_month' => [$today->copy()->subMonth()->startOfMonth(), $today->copy()->subMonth()->endOfMonth()],
                'this_year' => [$today->copy()->startOfYear(), $today->copy()],
                default => [$today->copy()->startOfMonth(), $today->copy()],
            };
        } elseif ($from && $to) {
            $start = Carbon::parse($from);
            $end = Carbon::parse($to);
            if ($end->lt($start)) {
                [$start, $end] = [$end, $start];
            }
        } else {
            $preset = 'this_month';
            $start = now()->startOfMonth();
            $end = now();
        }

        $cutoff = (int) CafeSetting::get('business_day_cutoff_hour', 1);

        return [
            'preset' => $preset,
            'from_date' => $start->toDateString(),
            'to_date' => $end->toDateString(),
            'order_start' => $start->copy()->startOfDay()->addHours($cutoff),
            'order_end' => $end->copy()->addDay()->startOfDay()->addHours($cutoff),
        ];
    }

    protected function buildPnlData(array $range): array
    {
        $posQuery = Order::whereBetween('created_at', [$range['order_start'], $range['order_end']]);
        $posCount = (clone $posQuery)->count();
        $posRevenue = (float) (clone $posQuery)->sum('total_amount');
        $posDiscount = (float) (clone $posQuery)->sum('total_discount');
        $posTax = (float) (clone $posQuery)->sum('tax_amount');
        $posService = (float) (clone $posQuery)->sum('service_charge_amount');

        $byPayment = (clone $posQuery)
            ->select(DB::raw("COALESCE(NULLIF(payment_method, ''), 'cash') as method"), DB::raw('COUNT(*) as cnt'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('method')
            ->get();

        $creditDue = (float) (clone $posQuery)
            ->where(function ($q) {
                $q->where('payment_status', 'unpaid')
                  ->orWhere('payment_method', 'credit');
            })
            ->sum('total_amount');

        $onlineQuery = OnlineOrder::whereBetween('created_at', [$range['order_start'], $range['order_end']])
            ->whereNotIn('order_status', ['cancelled']);
        $onlineCount = (clone $onlineQuery)->count();
        $onlineRevenue = (float) (clone $onlineQuery)->sum('total_amount');

        $totalRevenue = round($posRevenue + $onlineRevenue, 2);

        $purchasesNet = (float) Purchase::whereDate('purchase_date', '>=', $range['from_date'])
            ->whereDate('purchase_date', '<=', $range['to_date'])
            ->where('status', '!=', 'cancelled')
            ->selectRaw('COALESCE(SUM(total_amount - COALESCE(discount, 0)), 0) as net_total')
            ->value('net_total');

        $purchasesPaid = (float) Purchase::whereDate('purchase_date', '>=', $range['from_date'])
            ->whereDate('purchase_date', '<=', $range['to_date'])
            ->where('status', '!=', 'cancelled')
            ->sum('paid_amount');

        $purchasesDue = (float) Purchase::whereDate('purchase_date', '>=', $range['from_date'])
            ->whereDate('purchase_date', '<=', $range['to_date'])
            ->where('status', '!=', 'cancelled')
            ->sum('due_amount');

        $stockPurchasesTotal = (float) PurchaseStock::whereDate('date', '>=', $range['from_date'])
            ->whereDate('date', '<=', $range['to_date'])
            ->sum('total_price');

        $expensesTotal = (float) Expense::whereDate('date', '>=', $range['from_date'])
            ->whereDate('date', '<=', $range['to_date'])
            ->sum('amount');

        $topExpenses = Expense::whereDate('date', '>=', $range['from_date'])
            ->whereDate('date', '<=', $range['to_date'])
            ->select('name', DB::raw('COUNT(*) as entries'), DB::raw('SUM(amount) as total'))
            ->groupBy('name')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $totalCost = round($purchasesNet + $stockPurchasesTotal + $expensesTotal, 2);
        $netProfit = round($totalRevenue - $totalCost, 2);
        $profitMargin = $totalRevenue > 0 ? round(($netProfit / $totalRevenue) * 100, 1) : 0.0;

        $topProducts = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.product_id')
            ->whereNull('orders.deleted_at')
            ->whereBetween('orders.created_at', [$range['order_start'], $range['order_end']])
            ->select(
                'products.name',
                DB::raw('SUM(order_items.quantity) as qty_sold'),
                DB::raw('SUM(order_items.subtotal) as revenue')
            )
            ->groupBy('products.product_id', 'products.name')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        // Daily chart series (up to 45 days cleanly)
        $dailyPos = Order::whereBetween('created_at', [$range['order_start'], $range['order_end']])
            ->select(DB::raw('DATE(created_at) as d'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('d')
            ->pluck('total', 'd')
            ->all();

        $dailyExp = Expense::whereDate('date', '>=', $range['from_date'])
            ->whereDate('date', '<=', $range['to_date'])
            ->select(DB::raw('DATE(date) as d'), DB::raw('SUM(amount) as total'))
            ->groupBy('d')
            ->pluck('total', 'd')
            ->all();

        $dailyPurch = Purchase::whereDate('purchase_date', '>=', $range['from_date'])
            ->whereDate('purchase_date', '<=', $range['to_date'])
            ->where('status', '!=', 'cancelled')
            ->select(DB::raw('DATE(purchase_date) as d'), DB::raw('SUM(total_amount - COALESCE(discount, 0)) as total'))
            ->groupBy('d')
            ->pluck('total', 'd')
            ->all();

        $chartLabels = [];
        $chartRevenue = [];
        $chartOutflow = [];
        $cursor = Carbon::parse($range['from_date']);
        $endDay = Carbon::parse($range['to_date']);
        $daysCount = $cursor->diffInDays($endDay) + 1;

        if ($daysCount <= 62) {
            while ($cursor->lte($endDay)) {
                $ds = $cursor->toDateString();
                $chartLabels[] = $cursor->format('d M');
                $chartRevenue[] = round((float) ($dailyPos[$ds] ?? 0), 2);
                $chartOutflow[] = round((float) ($dailyExp[$ds] ?? 0) + (float) ($dailyPurch[$ds] ?? 0), 2);
                $cursor->addDay();
            }
        }

        return compact(
            'posCount', 'posRevenue', 'posDiscount', 'posTax', 'posService',
            'byPayment', 'creditDue', 'onlineCount', 'onlineRevenue', 'totalRevenue',
            'purchasesNet', 'purchasesPaid', 'purchasesDue', 'stockPurchasesTotal',
            'expensesTotal', 'topExpenses', 'totalCost', 'netProfit', 'profitMargin',
            'topProducts', 'chartLabels', 'chartRevenue', 'chartOutflow'
        );
    }

    public function index(Request $request)
    {
        $range = $this->resolveDateRange($request);
        $pnl = $this->buildPnlData($range);
        $currency = CafeSetting::get('currency_symbol', 'Rs');

        return view('reports.pnl', compact('range', 'pnl', 'currency'));
    }

    public function exportCsv(Request $request)
    {
        $range = $this->resolveDateRange($request);
        $pnl = $this->buildPnlData($range);
        $currency = CafeSetting::get('currency_symbol', 'Rs');
        $brand = CafeSetting::brandName();

        $filename = 'pnl-statement-' . $range['from_date'] . '-to-' . $range['to_date'] . '.csv';

        return response()->streamDownload(function () use ($pnl, $range, $currency, $brand) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [$brand . ' — Profit & Loss Statement']);
            fputcsv($out, ['Period', $range['from_date'] . ' to ' . $range['to_date']]);
            fputcsv($out, ['Currency', $currency]);
            fputcsv($out, []);
            fputcsv($out, ['Metric', 'Amount (' . $currency . ')']);
            fputcsv($out, ['POS Orders Revenue (' . $pnl['posCount'] . ' orders)', number_format($pnl['posRevenue'], 2, '.', '')]);
            fputcsv($out, ['Online Orders Revenue (' . $pnl['onlineCount'] . ' orders)', number_format($pnl['onlineRevenue'], 2, '.', '')]);
            fputcsv($out, ['Gross Revenue', number_format($pnl['totalRevenue'], 2, '.', '')]);
            fputcsv($out, ['Discounts Given', number_format($pnl['posDiscount'], 2, '.', '')]);
            fputcsv($out, ['Purchase Orders (Net)', number_format($pnl['purchasesNet'], 2, '.', '')]);
            fputcsv($out, ['Stock Purchases', number_format($pnl['stockPurchasesTotal'], 2, '.', '')]);
            fputcsv($out, ['Operating Expenses', number_format($pnl['expensesTotal'], 2, '.', '')]);
            fputcsv($out, ['Total Outflows / Costs', number_format($pnl['totalCost'], 2, '.', '')]);
            fputcsv($out, ['Net Profit / Loss', number_format($pnl['netProfit'], 2, '.', '')]);
            fputcsv($out, ['Profit Margin (%)', $pnl['profitMargin'] . '%']);
            fputcsv($out, []);
            fputcsv($out, ['Top Selling Products', 'Qty Sold', 'Revenue (' . $currency . ')']);
            foreach ($pnl['topProducts'] as $tp) {
                fputcsv($out, [$tp->name, $tp->qty_sold, number_format((float) $tp->revenue, 2, '.', '')]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
