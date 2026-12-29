<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CafeSetting;
use App\Models\CafeTable;
use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Waiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /** Selected waiter must exist (active); old order name stays valid on edit. */
    private function resolveWaiterName(?string $name, ?string $existing = null): ?string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return null;
        }
        if ($existing !== null && $name === $existing) {
            return $name;
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('waiters')
            && ! Waiter::active()->where('name', $name)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'waiter_name' => 'Selected waiter is not in the Waiters list. Pehle Waiters page se add karen.',
            ]);
        }

        return $name;
    }

    public function index(Request $request)
    {
        if ($request->has('print')) {
            $order = Order::with('items.product')->find($request->print);
            return view('orders.print', compact('order'));
        }

        $tab = $request->input('tab', 'all');
        if (! in_array($tab, ['all', 'kitchen', 'ready', 'running', 'closed'], true)) {
            $tab = 'all';
        }
        // All Orders mein sirf chalnay walay orders show hon. Paid/Close ki
        // parchi nikalne aur paisay jama hone ke baad order sirf All Orders
        // table se remove ho jata hai — Closed tab aur hisaab/reports mein
        // waisa hi rehta hai, delete nahi hota.
        // Print filter sirf tab lage jab user khud select kare.
        $status = $request->input('status', 'all');
        $query = Order::getBusinessDayOrders();

        if ($tab === 'all') {
            $query->where(function ($q) {
                $q->whereNull('kitchen_status')
                  ->orWhere('kitchen_status', '!=', 'closed');
            });
        } elseif ($tab === 'kitchen') {
            $query->where('kitchen_status', 'preparing');
        } elseif ($tab === 'ready') {
            $query->whereIn('kitchen_status', ['ready', 'served']);
        } elseif ($tab === 'running') {
            $query->where(function ($q) {
                $q->whereNull('kitchen_status')
                  ->orWhereIn('kitchen_status', ['pending', 'preparing', 'ready', 'served']);
            });
        } elseif ($tab === 'closed') {
            $query->where('kitchen_status', 'closed');
        }

        if ($status === 'unprinted') {
            $query->where('printed', false);
        } elseif ($status === 'printed') {
            $query->where('printed', true);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('customer_name', 'like', "%{$s}%")
                  ->orWhere('table_number', 'like', "%{$s}%")
                  ->orWhere('waiter_name', 'like', "%{$s}%")
                  ->orWhere('id', is_numeric($s) ? (int) $s : 0)
                  ->orWhereHas('items.product', function ($pq) use ($s) {
                      $pq->where('name', 'like', "%{$s}%");
                  });
            });
        }

        if ($request->filled('waiter')) {
            $query->where('waiter_name', $request->waiter);
        }

        $waiters = Order::getBusinessDayOrders()
            ->whereNotNull('waiter_name')
            ->where('waiter_name', '!=', '')
            ->distinct()
            ->orderBy('waiter_name')
            ->pluck('waiter_name');

        $orders = $query->with('items.product')->latest()->paginate(50)->withQueryString();

        // Real stats for the Design 2 cards (business day, unfiltered).
        $statsBase = Order::getBusinessDayOrders();
        $stats = [
            'today_orders' => (clone $statsBase)->count(),
            'unprinted' => (clone $statsBase)->where('printed', false)->count(),
            'printed' => (clone $statsBase)->where('printed', true)->count(),
            'grand_total' => (clone $statsBase)->sum('total_amount'),
        ];

        $tabCounts = [
            // All Orders count bhi sirf chalnay walay orders ka — Closed is
            // mein nahi, woh Closed tab/hisaab mein rehta hai.
            'all' => (clone $statsBase)->where(function ($q) {
                $q->whereNull('kitchen_status')
                  ->orWhere('kitchen_status', '!=', 'closed');
            })->count(),
            'kitchen' => (clone $statsBase)->where('kitchen_status', 'preparing')->count(),
            'ready' => (clone $statsBase)->whereIn('kitchen_status', ['ready', 'served'])->count(),
            'running' => (clone $statsBase)->where(function ($q) {
                $q->whereNull('kitchen_status')
                  ->orWhereIn('kitchen_status', ['pending', 'preparing', 'ready', 'served']);
            })->count(),
            'closed' => (clone $statsBase)->where('kitchen_status', 'closed')->count(),
        ];

        // Daily reset: khula Orders page bhi business day khatam honay
        // (default raat 1 baje) par khud refresh ho kar naye din ki
        // tables/stats dikhaye. Baaki logic waisi hi hai.
        $businessDayEndsAt = Order::businessDayRange()[1]->toIso8601String();

        return view('orders.index', compact('orders', 'waiters', 'status', 'stats', 'tab', 'tabCounts', 'businessDayEndsAt'));
    }

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Order Submission
        |--------------------------------------------------------------------------
        */
        $orderToken = $request->input('order_token');

        if (!$orderToken) {
            return back()->with('error', 'Invalid order request.');
        }

        // If this exact form was already submitted successfully,
        // do not create another order.
        if (session()->has('created_order_token_' . $orderToken)) {
            return redirect()->route('orders.index')
                ->with('warning', 'This order has already been created.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'waiter_name' => 'nullable|string|max:255',
            'table_number' => 'nullable|string|max:50',
            'order_type' => 'nullable|in:dine_in,takeaway,delivery',
            'payment_method' => 'nullable|in:cash,card,easypaisa,jazzcash,split,credit',
            'payment_status' => 'nullable|in:paid,unpaid,partial',
            'cash_received' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,product_id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'global_discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $validated['waiter_name'] = $this->resolveWaiterName($validated['waiter_name'] ?? null);

        return DB::transaction(function () use ($validated, $orderToken) {

            $subtotal = 0;
            $totalItemDiscount = 0;
            $items = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $itemPrice = $product->price;
                $quantity = $item['quantity'];
                $discountPercent = $item['discount_percent'] ?? 0;

                $itemTotal = $itemPrice * $quantity;
                $discountAmount = ($itemTotal * $discountPercent) / 100;
                $discountedTotal = $itemTotal - $discountAmount;

                $subtotal += $itemTotal;
                $totalItemDiscount += $discountAmount;

                $items[] = [
                    'product_id' => $product->product_id,
                    'quantity' => $quantity,
                    'price' => $itemPrice,
                    'subtotal' => $discountedTotal,
                    'discount_percent' => $discountPercent,
                    'discount_amount' => $discountAmount,
                ];
            }

            // Calculate global discount + optional centralized Tax & Service Charge
            $globalDiscountPercent = $validated['global_discount_percent'] ?? 0;
            $afterItemDiscount = $subtotal - $totalItemDiscount;
            $globalDiscountAmount = ($afterItemDiscount * $globalDiscountPercent) / 100;
            $afterDiscount = $afterItemDiscount - $globalDiscountAmount;

            $taxRate = (float) CafeSetting::get('tax_rate', 0);
            $serviceRate = (float) CafeSetting::get('service_charge_rate', 0);
            $taxAmount = round(($afterDiscount * $taxRate) / 100, 2);
            $serviceAmount = round(($afterDiscount * $serviceRate) / 100, 2);

            $grandTotal = round($afterDiscount + $taxAmount + $serviceAmount, 2);
            $totalDiscount = $totalItemDiscount + $globalDiscountAmount;

            $paymentMethod = $validated['payment_method'] ?? 'cash';
            $paymentStatus = $validated['payment_status'] ?? ($paymentMethod === 'credit' ? 'unpaid' : 'paid');
            $cashReceived = isset($validated['cash_received']) && $validated['cash_received'] !== null
                ? (float) $validated['cash_received']
                : ($paymentMethod === 'cash' ? $grandTotal : 0.0);
            $changeReturned = $paymentMethod === 'cash'
                ? round(max(0.0, $cashReceived - $grandTotal), 2)
                : 0.0;

            $activeShift = CashierShift::currentOpen();

            $order = Order::create([
                'customer_name' => $validated['customer_name'],
                'waiter_name' => $validated['waiter_name'] ?? null,
                'table_number' => $validated['table_number'] ?? null,
                'order_type' => $validated['order_type'] ?? 'dine_in',
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'service_charge_amount' => $serviceAmount,
                'total_discount' => $totalDiscount,
                'total_amount' => $grandTotal,
                'cash_received' => $cashReceived,
                'change_returned' => $changeReturned,
                'global_discount_percent' => $globalDiscountPercent,
                'discount' => $globalDiscountPercent,
                'printed' => false,
                'kitchen_status' => 'pending',
                'cashier_shift_id' => $activeShift?->id,
            ]);

            foreach ($items as $item) {
                $orderItem = $order->items()->create($item);

                // Stock deduction + ledger log
                foreach ($orderItem->product->productStocks as $ps) {
                    if (!$ps->stock) continue;

                    $deductBase = $ps->quantity * $item['quantity'];
                    if ($ps->stock->deduct($deductBase, 'g')) {
                        StockLog::create([
                            'stock_id' => $ps->stock->id,
                            'type' => 'deducted',
                            'quantity' => $deductBase,
                            'unit' => 'g',
                            'user_id' => auth()->id(),
                            'note' => "POS Order #{$order->id} ({$orderItem->product->name} x{$item['quantity']})",
                        ]);
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Mark This Form Submission As Completed
            |--------------------------------------------------------------------------
            |
            | Any second/third request using the same order_token
            | will be rejected.
            |
            */
            session()->put('created_order_token_' . $orderToken, true);

            ActivityLog::record(
                'orders',
                'created',
                "Created POS Order #{$order->id} for {$order->customer_name} (Total: Rs " . number_format($order->total_amount, 2) . ")",
                $order,
                null,
                ['total_amount' => $order->total_amount, 'table_number' => $order->table_number]
            );

            return redirect()->route('orders.index')
                ->with('success', 'Order created successfully');
        });
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'waiter_name' => 'nullable|string|max:255',
            'table_number' => 'nullable|string|max:50',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,product_id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'global_discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.is_new' => 'nullable|in:0,1',
        ]);

        $validated['waiter_name'] = $this->resolveWaiterName($validated['waiter_name'] ?? null, $order->waiter_name);

        DB::transaction(function () use ($validated, $order) {

            // Get existing item IDs before we delete them
            $existingItemIds = $order->items->pluck('id')->toArray();

            // Restore old stock
            foreach ($order->items as $oldItem) {
                foreach ($oldItem->product->productStocks as $ps) {
                    if (!$ps->stock) continue;

                    $restoreBase = $ps->quantity * $oldItem->quantity;
                    $ps->stock->add($restoreBase, 'g');
                }
            }

            // Delete old items
            $order->items()->delete();

            $subtotal = 0;
            $totalItemDiscount = 0;
            $newItemIds = [];

            foreach ($validated['items'] as $index => $item) {
                $product = Product::findOrFail($item['product_id']);
                $itemPrice = $product->price;
                $quantity = $item['quantity'];
                $discountPercent = $item['discount_percent'] ?? 0;

                $itemTotal = $itemPrice * $quantity;
                $discountAmount = ($itemTotal * $discountPercent) / 100;
                $discountedTotal = $itemTotal - $discountAmount;

                $subtotal += $itemTotal;
                $totalItemDiscount += $discountAmount;

                $orderItem = $order->items()->create([
                    'product_id' => $product->product_id,
                    'quantity' => $quantity,
                    'price' => $itemPrice,
                    'subtotal' => $discountedTotal,
                    'discount_percent' => $discountPercent,
                    'discount_amount' => $discountAmount,
                ]);

                // Check if this is a new item
                $isNew = isset($item['is_new']) && $item['is_new'] == 1;

                if ($isNew) {
                    $newItemIds[] = $orderItem->id;
                }

                // Deduct new stock
                foreach ($product->productStocks as $ps) {
                    if (!$ps->stock) continue;

                    $deductBase = $ps->quantity * $item['quantity'];
                    $ps->stock->deduct($deductBase, 'g');
                }
            }

            // Calculate global discount
            $globalDiscountPercent = $validated['global_discount_percent'] ?? 0;
            $afterItemDiscount = $subtotal - $totalItemDiscount;
            $globalDiscountAmount = ($afterItemDiscount * $globalDiscountPercent) / 100;
            $grandTotal = $afterItemDiscount - $globalDiscountAmount;
            $totalDiscount = $totalItemDiscount + $globalDiscountAmount;

            $order->update([
                'customer_name' => $validated['customer_name'],
                'waiter_name' => $validated['waiter_name'] ?? null,
                'table_number'  => $validated['table_number'],
                'subtotal'      => $subtotal,
                'total_discount' => $totalDiscount,
                'total_amount'  => $grandTotal,
                'global_discount_percent' => $globalDiscountPercent,
                'discount' => $globalDiscountPercent,
            ]);

            // Store new item IDs in session for kitchen print
            if (!empty($newItemIds)) {
                session()->put('new_items_for_order_' . $order->id, $newItemIds);
            } else {
                // If no new items, clear the session
                session()->forget('new_items_for_order_' . $order->id);
            }
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order updated successfully.');
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    public function create(Request $request)
    {
        $products = Product::all();
        $categories = Category::with(['products' => function ($q) {
            $q->where('is_available', 1)->orderBy('name');
        }])->orderBy('name')->get();
        $tables = CafeTable::where('is_active', true)->orderBy('sort_order')->get();
        $crmCustomers = Customer::orderBy('name')->get(['id', 'name', 'phone']);
        $waiters = Waiter::activeForSelect();
        $taxRate = (float) CafeSetting::get('tax_rate', 0);
        $serviceRate = (float) CafeSetting::get('service_charge_rate', 0);
        $currency = CafeSetting::get('currency_symbol', 'Rs');
        $preselectedTable = trim((string) $request->query('table', ''));

        return view('orders.create', compact(
            'products', 'categories', 'tables', 'crmCustomers', 'waiters',
            'taxRate', 'serviceRate', 'currency', 'preselectedTable'
        ));
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $products = Product::all();
        $waiters = Waiter::activeForSelect();

        return view('orders.edit', compact('order', 'products', 'waiters'));
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            // Restore stock before soft-delete
            foreach ($order->items as $item) {
                if (!$item->product) continue;
                foreach ($item->product->productStocks as $ps) {
                    if (!$ps->stock) continue;

                    $restoreBase = $ps->quantity * $item->quantity;
                    if ($ps->stock->add($restoreBase, 'g')) {
                        StockLog::create([
                            'stock_id' => $ps->stock->id,
                            'type' => 'restored',
                            'quantity' => $restoreBase,
                            'unit' => 'g',
                            'user_id' => auth()->id(),
                            'note' => "Deleted POS Order #{$order->id}",
                        ]);
                    }
                }
            }

            // Soft delete - items bhi soft delete honge
            $order->delete();

            ActivityLog::record(
                'orders',
                'deleted',
                "Soft-deleted Order #{$order->id} ({$order->customer_name}, Rs " . number_format($order->total_amount, 2) . ")",
                $order
            );
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order #' . $order->id . ' deleted successfully!');
    }

    public function applyDiscount(Request $request, $id)
    {
        try {
            $request->validate([
                'discount' => 'required|numeric|min:0|max:100',
                'discount_type' => 'required|in:percentage,fixed',
            ]);

            $order = Order::with('items')->findOrFail($id);

            // Calculate subtotal from order items
            $subtotal = 0;

            foreach ($order->items as $item) {
                $subtotal += $item->price * $item->quantity;
            }

            // Calculate item discounts
            $totalItemDiscount = 0;

            foreach ($order->items as $item) {
                $totalItemDiscount += $item->discount_amount ?? 0;
            }

            // Calculate global discount
            $discountPercent = $request->discount;
            $discountAmount = ($subtotal * $discountPercent) / 100;

            // Ensure discount doesn't exceed subtotal
            if ($discountAmount > $subtotal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Discount cannot exceed total amount.'
                ]);
            }

            // Total discount = item discounts + global discount
            $totalDiscount = $totalItemDiscount + $discountAmount;

            // Final total
            $finalTotal = $subtotal - $totalDiscount;

            // DIRECTLY UPDATE THE ORDER
            $order->subtotal = $subtotal;
            $order->discount = $discountPercent;
            $order->discount_type = $request->discount_type;
            $order->total_discount = $totalDiscount;
            $order->total_amount = $finalTotal;
            $order->save();

            ActivityLog::record(
                'orders',
                'discount',
                "Applied {$discountPercent}% discount to Order #{$order->id} (New Total: Rs " . number_format($finalTotal, 2) . ")",
                $order,
                null,
                ['discount_percent' => $discountPercent, 'total_amount' => $finalTotal]
            );

            return response()->json([
                'success' => true,
                'message' => 'Discount applied successfully',
                'discount' => $discountPercent,
                'discount_amount' => $discountAmount,
                'subtotal' => $subtotal,
                'total_discount' => $totalDiscount,
                'total' => $finalTotal
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /** Counter manual next step: KP Print -> Kitchen, Ready/Served, Paid/Close. */
    public function advanceCounterStatus(Request $request, Order $order)
    {
        $current = $order->counterStatus();

        if ($current === 'new') {
            $order->update([
                'kitchen_status' => 'preparing',
                'kitchen_started_at' => $order->kitchen_started_at ?? now(),
            ]);
            // KP parchi print khulta hai, order Kitchen mein chala gaya.
            return redirect()->route('orders.kitchen.print', $order);
        }

        if ($current === 'kitchen') {
            $order->update([
                'kitchen_status' => 'served',
                'kitchen_ready_at' => $order->kitchen_ready_at ?? now(),
            ]);
            $message = "Order #{$order->id} Ready / Served ho gaya.";
        } elseif ($current === 'ready' && ! $request->boolean('close_after_print')) {
            // Paid / Close: pehle receipt print hogi, print ke baad close hoga.
            session(['close_after_print_order' => $order->id]);

            return redirect()->route('orders.print', $order);
        } elseif ($current === 'ready') {
            // Parchi nikalne ke baad paisay hisaab mein jama: printed + paid,
            // bilkul purane Receipt button ki tarah (Printed Today / Grand Total).
            $order->update([
                'kitchen_status' => 'closed',
                'payment_status' => 'paid',
                'printed' => true,
            ]);
            $message = "Order #{$order->id} Paid / Close ho gaya, table free hai.";
        } else {
            $message = "Order #{$order->id} pehle hi Closed hai.";
        }

        return redirect()->route('orders.index', $request->only(['tab', 'status', 'waiter', 'search']))
            ->with('success', $message);
    }

    public function kitchenPrint(Order $order)
    {
        $order->load('items.product');

        // Check if there are new items to print (from session)
        $newItemIds = session()->get('new_items_for_order_' . $order->id, []);

        if (!empty($newItemIds)) {
            // Only show newly added items
            $items = $order->items()->whereIn('id', $newItemIds)->get();
            $isFirstPrint = false;

            // Clear session after printing
            session()->forget('new_items_for_order_' . $order->id);
        } else {
            // First time printing - show all items
            $items = $order->items;
            $isFirstPrint = true;
        }

        return view('orders.kitchen_print', compact('order', 'items', 'isFirstPrint'));
    }

    private function detectSizeFromName(string $name): ?string
    {
        $name = strtolower($name);

        if (str_contains($name, 'small')) return 'small';
        if (str_contains($name, 'medium')) return 'medium';
        if (str_contains($name, 'large')) return 'large';

        return null;
    }

    public function print($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        if (!$order->printed) {
            $order->printed = true;
            $order->save();
        }

        $closeAfterPrint = (int) session()->pull('close_after_print_order') === (int) $order->id
            && $order->counterStatus() === 'ready';

        return view('orders.print', compact('order', 'closeAfterPrint'));
    }

    /**
     * Display a listing of deleted orders with filters and pagination
     */
    public function deletedOrders(Request $request)
    {
        $query = Order::with('items.product')
            ->onlyTrashed()
            ->latest('deleted_at');

        // Date range filter - From Date
        if ($request->filled('from_date')) {
            $query->whereDate('deleted_at', '>=', $request->from_date);
        }

        // Date range filter - To Date
        if ($request->filled('to_date')) {
            $query->whereDate('deleted_at', '<=', $request->to_date);
        }

        // Search filter - by order ID or customer name
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                    ->orWhere('customer_name', 'LIKE', "%{$search}%")
                    ->orWhere('table_number', 'LIKE', "%{$search}%");
            });
        }

        // Paginate with 3 items per page and preserve query parameters
        $deletedOrders = $query->paginate(2)->appends($request->query());

        return view('orders.deleted', compact('deletedOrders'));
    }

    /**
     * Restore a soft-deleted order
     */
    public function restoreOrder($id)
    {
        try {
            $order = DB::transaction(function () use ($id) {
                $order = Order::with('items.product.productStocks.stock')->onlyTrashed()->findOrFail($id);

                // Restore order
                $order->restore();

                // Re-deduct stock because the restored order is active again
                foreach ($order->items as $item) {
                    if (!$item->product) continue;
                    foreach ($item->product->productStocks as $ps) {
                        if (!$ps->stock) continue;

                        $deductBase = $ps->quantity * $item->quantity;
                        $ps->stock->deduct($deductBase, 'g');
                    }
                }

                return $order;
            });

            ActivityLog::record('orders', 'restored', "Restored Order #{$order->id} ({$order->customer_name})", $order);

            return redirect()->route('orders.deleted')
                ->with('success', 'Order #' . $order->id . ' restored successfully!');

        } catch (\Exception $e) {
            return redirect()->route('orders.deleted')
                ->with('error', 'Error restoring order: ' . $e->getMessage());
        }
    }

    /**
     * Permanently delete a soft-deleted order
     */
    public function forceDeleteOrder($id)
    {
        try {
            $order = Order::with('items')->onlyTrashed()->findOrFail($id);

            $orderNumber = $order->id;
            $customerName = $order->customer_name;

            // Force delete order items first
            $order->items()->forceDelete();

            // Force delete the order
            $order->forceDelete();

            ActivityLog::record('orders', 'force_deleted', "Permanently deleted Order #{$orderNumber} ({$customerName})");

            return redirect()->route('orders.deleted')
                ->with('success', 'Order #' . $order->id . ' permanently deleted!');

        } catch (\Exception $e) {
            return redirect()->route('orders.deleted')
                ->with('error', 'Error deleting order: ' . $e->getMessage());
        }
    }
}