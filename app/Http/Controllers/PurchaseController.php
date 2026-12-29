<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with('items.product');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('purchase_number', 'like', "%{$s}%")
                  ->orWhere('supplier_name', 'like', "%{$s}%")
                  ->orWhere('supplier_phone', 'like', "%{$s}%")
                  ->orWhereHas('items', function ($iq) use ($s) {
                      $iq->where('product_name', 'like', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('purchase_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('purchase_date', '<=', $request->end_date);
        }

        $purchases = $query->latest()->paginate(20)->withQueryString();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $products = Product::all();
        return view('purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'nullable|string|max:255',
            'supplier_phone' => 'nullable|string|max:20',
            'purchase_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*.product_name' => 'required|string|max:255',
            'products.*.quantity' => 'required|numeric|min:1',
            'products.*.price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'nullable|in:pending,completed,cancelled',
        ]);

        $purchaseNumber = DB::transaction(function () use ($validated) {
            $lastPurchase = Purchase::lockForUpdate()->latest('id')->first();
            $nextNumber = $lastPurchase ? intval(substr($lastPurchase->purchase_number, -6)) + 1 : 1;
            $purchaseNumber = 'PO-' . date('Ymd') . '-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

            $totalAmount = 0;
            foreach ($validated['products'] as $item) {
                $totalAmount += $item['quantity'] * $item['price'];
            }

            $discount = $validated['discount'] ?? 0;
            $paidAmount = $validated['paid_amount'] ?? 0;
            $dueAmount = max(0, ($totalAmount - $discount) - $paidAmount);

            $purchase = Purchase::create([
                'purchase_number' => $purchaseNumber,
                'supplier_name' => $validated['supplier_name'] ?? null,
                'supplier_phone' => $validated['supplier_phone'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => $totalAmount,
                'discount' => $discount,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'] ?? 'pending',
            ]);

            foreach ($validated['products'] as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_name' => $item['product_name'],
                    'product_id' => null,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);
            }

            return $purchaseNumber;
        });

        ActivityLog::record('purchases', 'created', "Created Purchase {$purchaseNumber}");

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase created successfully! PO #: ' . $purchaseNumber);
    }

    public function show($id)
    {
        $purchase = Purchase::with('items.product')->findOrFail($id);
        return view('purchases.show', compact('purchase'));
    }

    public function edit($id)
    {
        $purchase = Purchase::with('items.product')->findOrFail($id);
        $products = Product::all();
        return view('purchases.edit', compact('purchase', 'products'));
    }

    public function update(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        $validated = $request->validate([
            'supplier_name' => 'nullable|string|max:255',
            'supplier_phone' => 'nullable|string|max:20',
            'purchase_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*.product_name' => 'required|string|max:255',
            'products.*.quantity' => 'required|numeric|min:1',
            'products.*.price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'nullable|in:pending,completed,cancelled',
        ]);

        DB::transaction(function () use ($purchase, $validated) {
            $totalAmount = 0;
            foreach ($validated['products'] as $item) {
                $totalAmount += $item['quantity'] * $item['price'];
            }

            $discount = $validated['discount'] ?? 0;
            $paidAmount = $validated['paid_amount'] ?? 0;
            $dueAmount = max(0, ($totalAmount - $discount) - $paidAmount);

            $purchase->update([
                'supplier_name' => $validated['supplier_name'] ?? null,
                'supplier_phone' => $validated['supplier_phone'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => $totalAmount,
                'discount' => $discount,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'] ?? $purchase->status,
            ]);

            $purchase->items()->delete();
            foreach ($validated['products'] as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_name' => $item['product_name'],
                    'product_id' => null,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);
            }
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase updated successfully!');
    }

    public function destroy($id)
    {
        $purchase = Purchase::findOrFail($id);
        $po = $purchase->purchase_number;
        $purchase->delete();
        ActivityLog::record('purchases', 'deleted', "Deleted Purchase {$po}");
        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted successfully!');
    }

    public function print($id)
    {
        $purchase = Purchase::with('items.product')->findOrFail($id);
        return view('purchases.print', compact('purchase'));
    }

    public function downloadPdf($id)
    {
        $purchase = Purchase::with('items.product')->findOrFail($id);
        $pdf = Pdf::loadView('purchases.pdf', compact('purchase'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download('purchase-' . $purchase->purchase_number . '.pdf');
    }

    // DEBUG METHOD - Add this
    public function testPrint()
    {
        return "PurchaseController testPrint method is working! Route is accessible.";
    }

    // MAIN PRINT PAGE METHOD WITH DEBUG
    public function printPage(Request $request)
    {
        try {
            // Debug - log the request
            \Log::info('printPage method STARTED');
            \Log::info('Request URL: ' . $request->fullUrl());
            \Log::info('Request params: ', $request->all());
            
            // Check if we can access the database
            $testPurchase = Purchase::first();
            \Log::info('Test purchase found: ' . ($testPurchase ? $testPurchase->id : 'none'));
            
            $query = Purchase::with('items');

            // Apply date filters
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('purchase_date', [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay()
                ]);
            } elseif ($request->filled('start_date')) {
                $query->whereDate('purchase_date', '>=', Carbon::parse($request->start_date));
            } elseif ($request->filled('end_date')) {
                $query->whereDate('purchase_date', '<=', Carbon::parse($request->end_date));
            }

            $purchases = $query->latest()->get();
            
            \Log::info('Purchases found: ' . $purchases->count());

            // Calculate totals
            $totalAmount = $purchases->sum('total_amount');
            $totalPaid = $purchases->sum('paid_amount');
            $totalDue = $purchases->sum('due_amount');
            $totalDiscount = $purchases->sum('discount');

            $startDate = $request->start_date;
            $endDate = $request->end_date;

            // Check if view exists
            $viewPath = 'purchases.print_page';
            
            if (!view()->exists($viewPath)) {
                \Log::warning('View not found: ' . $viewPath);
                // Return simple HTML if view doesn't exist
                return $this->generateSimplePrintView($purchases, $totalAmount, $totalPaid, $totalDue, $totalDiscount, $startDate, $endDate);
            }

            \Log::info('Rendering view: ' . $viewPath);
            
            return view($viewPath, compact(
                'purchases',
                'totalAmount',
                'totalPaid',
                'totalDue',
                'totalDiscount',
                'startDate',
                'endDate'
            ));
            
        } catch (\Exception $e) {
            \Log::error('printPage error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return "ERROR: " . $e->getMessage() . "\n\nFile: " . $e->getFile() . "\nLine: " . $e->getLine();
        }
    }

    // Simple HTML fallback
    private function generateSimplePrintView($purchases, $totalAmount, $totalPaid, $totalDue, $totalDiscount, $startDate, $endDate)
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <title>Purchase Report</title>
            <style>
                body { font-family: Arial; padding: 20px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background: #333; color: white; }
                .header { text-align: center; border-bottom: 3px double #333; padding-bottom: 15px; margin-bottom: 20px; }
                .business-name { font-size: 24px; font-weight: bold; text-transform: uppercase; }
                .summary-cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-top: 20px; }
                .summary-card { background: #f8f9fa; border: 1px solid #ddd; border-radius: 6px; padding: 12px; text-align: center; }
                .summary-card .value { font-size: 18px; font-weight: bold; }
                .summary-card .value.gold { color: #d97706; }
                .summary-card .value.green { color: #16a34a; }
                .summary-card .value.red { color: #dc2626; }
                .footer { text-align: center; padding-top: 15px; margin-top: 20px; border-top: 2px solid #ddd; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="business-name">CHEEZY HUT CAFE</div>
                <div>Canal Road Back Side Gulshan Colony Afridi Gharhi Gulbahar # 5</div>
                <div>091-2263555 | Cell: 0339-1661007</div>
            </div>

            <h2 style="text-align:center;">PURCHASE REPORT</h2>
            <p style="text-align:center;">';
        
        if ($startDate && $endDate) {
            $html .= Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y');
        } elseif ($startDate) {
            $html .= 'From: ' . Carbon::parse($startDate)->format('d/m/Y');
        } elseif ($endDate) {
            $html .= 'To: ' . Carbon::parse($endDate)->format('d/m/Y');
        } else {
            $html .= 'All Purchases';
        }
        
        $html .= '</p>
            <p><strong>Total Orders:</strong> ' . $purchases->count() . ' | <strong>Total Amount:</strong> Rs ' . number_format($totalAmount, 2) . '</p>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>PO #</th>
                        <th>Supplier</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Due</th>
                    </tr>
                </thead>
                <tbody>';
        
        $counter = 1;
        foreach ($purchases as $purchase) {
            $html .= '<tr>
                        <td>' . $counter++ . '</td>
                        <td><strong>' . $purchase->purchase_number . '</strong></td>
                        <td>' . ($purchase->supplier_name ?? 'N/A') . '</td>
                        <td>' . Carbon::parse($purchase->purchase_date)->format('d/m/Y') . '</td>
                        <td style="text-align:center;">' . $purchase->items->count() . '</td>
                        <td style="text-align:right;">Rs ' . number_format($purchase->total_amount, 2) . '</td>
                        <td style="text-align:right;color:green;">Rs ' . number_format($purchase->paid_amount, 2) . '</td>
                        <td style="text-align:right;color:red;">Rs ' . number_format($purchase->due_amount, 2) . '</td>
                    </tr>';
        }
        
        $html .= '<tr style="background:#f3f4f6; font-weight:bold;">
                        <td colspan="4" style="text-align:right;">TOTAL</td>
                        <td style="text-align:center;">' . $purchases->sum(function($p) { return $p->items->count(); }) . '</td>
                        <td style="text-align:right;">Rs ' . number_format($totalAmount, 2) . '</td>
                        <td style="text-align:right;">Rs ' . number_format($totalPaid, 2) . '</td>
                        <td style="text-align:right;">Rs ' . number_format($totalDue, 2) . '</td>
                    </tr>
                </tbody>
            </table>

            <div class="summary-cards">
                <div class="summary-card">
                    <div>Total Orders</div>
                    <div class="value gold">' . $purchases->count() . '</div>
                </div>
                <div class="summary-card">
                    <div>Total Amount</div>
                    <div class="value gold">Rs ' . number_format($totalAmount, 2) . '</div>
                </div>
                <div class="summary-card">
                    <div>Total Paid</div>
                    <div class="value green">Rs ' . number_format($totalPaid, 2) . '</div>
                </div>
                <div class="summary-card">
                    <div>Total Due</div>
                    <div class="value red">Rs ' . number_format($totalDue, 2) . '</div>
                </div>
            </div>

            <div class="footer">
                <p>Generated on ' . now()->format('d/m/Y h:i A') . '</p>
            </div>

            <script>
                window.onload = function() {
                    setTimeout(function() { window.print(); }, 500);
                };
            </script>
        </body>
        </html>';
        
        return $html;
    }
}