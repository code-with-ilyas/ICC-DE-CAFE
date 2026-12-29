<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CafeSetting;
use App\Models\Purchase;
use App\Models\PurchaseStock;
use App\Models\Stock;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierLedgerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $suppliers = [];

        // 1. Aggregate Purchase Orders
        $poRows = Purchase::where('status', '!=', 'cancelled')
            ->whereNotNull('supplier_name')
            ->where('supplier_name', '!=', '')
            ->select(
                'supplier_name',
                DB::raw('MAX(supplier_phone) as phone'),
                DB::raw('COUNT(*) as po_count'),
                DB::raw('SUM(total_amount - COALESCE(discount, 0)) as po_billed'),
                DB::raw('SUM(paid_amount) as po_paid'),
                DB::raw('SUM(due_amount) as po_due'),
                DB::raw('MAX(purchase_date) as last_date')
            )
            ->groupBy('supplier_name')
            ->get();

        foreach ($poRows as $r) {
            $name = trim($r->supplier_name);
            $key = strtolower($name);
            $suppliers[$key] = [
                'name' => $name,
                'phone' => $r->phone,
                'po_count' => (int) $r->po_count,
                'po_billed' => (float) $r->po_billed,
                'po_paid' => (float) $r->po_paid,
                'po_due' => (float) $r->po_due,
                'stock_count' => 0,
                'stock_total' => 0.0,
                'last_date' => $r->last_date,
            ];
        }

        // 2. Aggregate PurchaseStocks
        $psRows = PurchaseStock::whereNotNull('supplier_name')
            ->where('supplier_name', '!=', '')
            ->select(
                'supplier_name',
                DB::raw('MAX(supplier_number) as phone'),
                DB::raw('COUNT(*) as stock_count'),
                DB::raw('SUM(total_price) as stock_total'),
                DB::raw('MAX(date) as last_date')
            )
            ->groupBy('supplier_name')
            ->get();

        foreach ($psRows as $r) {
            $name = trim($r->supplier_name);
            $key = strtolower($name);
            if (! isset($suppliers[$key])) {
                $suppliers[$key] = [
                    'name' => $name,
                    'phone' => $r->phone,
                    'po_count' => 0,
                    'po_billed' => 0.0,
                    'po_paid' => 0.0,
                    'po_due' => 0.0,
                    'stock_count' => (int) $r->stock_count,
                    'stock_total' => (float) $r->stock_total,
                    'last_date' => $r->last_date,
                ];
            } else {
                $suppliers[$key]['phone'] = $suppliers[$key]['phone'] ?: $r->phone;
                $suppliers[$key]['stock_count'] = (int) $r->stock_count;
                $suppliers[$key]['stock_total'] = (float) $r->stock_total;
                if ($r->last_date && (! $suppliers[$key]['last_date'] || $r->last_date > $suppliers[$key]['last_date'])) {
                    $suppliers[$key]['last_date'] = $r->last_date;
                }
            }
        }

        if ($search !== '') {
            $suppliers = array_filter($suppliers, fn ($s) => stripos($s['name'], $search) !== false || stripos((string) ($s['phone'] ?? ''), $search) !== false);
        }

        uasort($suppliers, fn ($a, $b) => ($b['po_due'] <=> $a['po_due']) ?: (($b['po_billed'] + $b['stock_total']) <=> ($a['po_billed'] + $a['stock_total'])));

        $totals = [
            'supplier_count' => count($suppliers),
            'total_po_billed' => array_sum(array_column($suppliers, 'po_billed')),
            'total_po_due' => array_sum(array_column($suppliers, 'po_due')),
            'total_stock_purchases' => array_sum(array_column($suppliers, 'stock_total')),
        ];

        $recentPayments = SupplierPayment::orderByDesc('id')->limit(20)->get();

        $threshold = (float) CafeSetting::get('low_stock_threshold', 5);
        $lowStocks = Stock::whereRaw(
            "CASE WHEN unit IN ('kg', 'liter') THEN quantity / 1000 ELSE quantity END <= ?",
            [$threshold]
        )->orderBy('quantity')->get();

        $currency = CafeSetting::get('currency_symbol', 'Rs');

        return view('suppliers.index', compact('suppliers', 'totals', 'recentPayments', 'lowStocks', 'threshold', 'currency', 'search'));
    }

    public function recordPayment(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'supplier_phone' => 'nullable|string|max:40',
            'amount' => 'required|numeric|min:0.01|max:99999999',
            'payment_method' => 'required|in:cash,bank,easypaisa,jazzcash,cheque',
            'payment_date' => 'required|date',
            'reference' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $remaining = (float) $validated['amount'];
            $linkedPoId = null;

            // Settle unpaid POs FIFO for this supplier
            $unpaidPOs = Purchase::where('supplier_name', $validated['supplier_name'])
                ->where('status', '!=', 'cancelled')
                ->where('due_amount', '>', 0)
                ->orderBy('purchase_date')
                ->orderBy('id')
                ->get();

            foreach ($unpaidPOs as $po) {
                if ($remaining <= 0) {
                    break;
                }
                if ($linkedPoId === null) {
                    $linkedPoId = $po->id;
                }
                $apply = min($remaining, (float) $po->due_amount);
                $po->paid_amount = round((float) $po->paid_amount + $apply, 2);
                $po->due_amount = round(max(0.0, (float) $po->due_amount - $apply), 2);
                $po->save();
                $remaining -= $apply;
            }

            $payment = SupplierPayment::create([
                'supplier_name' => $validated['supplier_name'],
                'supplier_phone' => $validated['supplier_phone'] ?? null,
                'purchase_id' => $linkedPoId,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_date' => $validated['payment_date'],
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'recorded_by' => auth()->user()->name,
            ]);

            ActivityLog::record(
                'suppliers',
                'created',
                "Recorded supplier payment of Rs " . number_format($payment->amount, 2) . " to {$payment->supplier_name}",
                $payment
            );
        });

        return redirect()->route('suppliers.index')->with('success', 'Supplier payment recorded & PO dues updated.');
    }
}
