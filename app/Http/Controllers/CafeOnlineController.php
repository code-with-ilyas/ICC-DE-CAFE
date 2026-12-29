<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Category;
use App\Models\OnlineOrder;
use App\Models\OnlineOrderStatusHistory;
use App\Models\OrderItem;
use App\Helpers\OrderHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Order;

class CafeOnlineController extends Controller
{
    // ========== ADMIN ORDERS METHODS ==========

    /**
     * Display admin orders index page
     */
    public function adminOrdersIndex()
    {
        return view('cafe.admin.orders-index');
    }

    /**
     * Get orders data for AJAX with pagination and filters
     */
    public function getOrdersData(Request $request)
    {
        try {
            $query = OnlineOrder::query();

            // For "All Orders" tab - EXCLUDE printed orders
            // For specific status tabs - SHOW ALL orders (including printed ones)

            if ($request->status == 'all' || !$request->status) {
                // "All Orders" tab - hide printed orders
                $query->where(function ($q) {
                    $q->where('is_printed', '!=', 1)->orWhereNull('is_printed');
                });
            } else {
                // Specific status tabs - show all orders (including printed)
                $query->where('order_status', $request->status);
            }

            // Search
            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('order_number', 'LIKE', "%{$request->search}%")
                        ->orWhere('customer_name', 'LIKE', "%{$request->search}%")
                        ->orWhere('customer_phone', 'LIKE', "%{$request->search}%");
                });
            }

            $orders = $query->with(['items' => function ($q) {
                $q->with('product');
            }])
                ->orderBy('id', 'desc')
                ->paginate(10);

            // Calculate totals
            foreach ($orders as $order) {
                $order->ordered_at = $order->ordered_at ?? $order->created_at;
                $totalQty = 0;
                foreach ($order->items as $item) {
                    $totalQty += $item->quantity;
                }
                $order->total_quantity = $totalQty;
            }

            // Statistics for all boxes
            $stats = [
                // Total ALL orders (including printed) - for Total Orders box
                'total_all' => OnlineOrder::count(),

                // Status wise counts (ALL orders including printed)
                'pending' => OnlineOrder::where('order_status', 'pending')->count(),
                'confirmed' => OnlineOrder::where('order_status', 'confirmed')->count(),
                'preparing' => OnlineOrder::where('order_status', 'preparing')->count(),
                'ready' => OnlineOrder::where('order_status', 'ready')->count(),
                'completed' => OnlineOrder::where('order_status', 'completed')->count(),
                'cancelled' => OnlineOrder::where('order_status', 'cancelled')->count(),

                // Today's ALL orders (including printed)
                'today_all' => OnlineOrder::whereDate('ordered_at', today())->count(),

                // Today's Revenue from completed orders only
                'revenue_today' => OnlineOrder::whereDate('ordered_at', today())
                    ->where('order_status', 'completed')
                    ->sum('total_amount'),
            ];

            return response()->json([
                'success' => true,
                'orders' => $orders,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getOrdersData: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load orders: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Get single order details with items
     */
    public function getOrder($id)
    {
        try {
            // FIXED: Load items with their products
            $order = OnlineOrder::with(['items' => function ($q) {
                $q->with('product');
            }])->findOrFail($id);

            if (!$order->ordered_at) {
                $order->ordered_at = $order->created_at;
            }

            return response()->json($order);
        } catch (\Exception $e) {
            \Log::error('Error in getOrder: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:pending,confirmed,preparing,ready,completed,cancelled'
            ]);

            $order = OnlineOrder::findOrFail($id);
            $newStatus = $request->status;

            if ($newStatus == 'completed' && $order->order_status != 'completed') {
                $order->completed_at = now();
            }

            if ($newStatus == 'cancelled' && $order->order_status != 'cancelled') {
                $order->cancelled_at = now();
            }

            $oldStatus = $order->order_status;
            $order->order_status = $newStatus;
            $order->save();

            ActivityLog::record(
                'online_orders',
                'status_updated',
                "Updated Online Order {$order->order_number} status from {$oldStatus} to {$newStatus}",
                $order,
                ['order_status' => $oldStatus],
                ['order_status' => $newStatus]
            );

            $statusCounts = OnlineOrder::select('order_status', \DB::raw('count(*) as total'))
                ->groupBy('order_status')
                ->pluck('total', 'order_status')
                ->toArray();

            $stats = [
                'total' => OnlineOrder::count(),
                'pending' => $statusCounts['pending'] ?? 0,
                'confirmed' => $statusCounts['confirmed'] ?? 0,
                'preparing' => $statusCounts['preparing'] ?? 0,
                'ready' => $statusCounts['ready'] ?? 0,
                'completed' => $statusCounts['completed'] ?? 0,
                'cancelled' => $statusCounts['cancelled'] ?? 0,
                'today' => OnlineOrder::whereDate('ordered_at', today())->count(),
                'revenue_today' => OnlineOrder::whereDate('ordered_at', today())
                    ->where('order_status', '!=', 'cancelled')
                    ->sum('total_amount'),
            ];

            return response()->json([
                'success' => true,
                'message' => "Order status updated to " . ucfirst($newStatus),
                'new_status' => $newStatus,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in updateOrderStatus: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel order with reason
     */
    public function cancelOrder(Request $request, $id)
    {
        try {
            $request->validate([
                'reason' => 'required|string|min:3|max:500'
            ]);

            $order = OnlineOrder::findOrFail($id);

            if ($order->order_status == 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot cancel a completed order'
                ], 400);
            }

            $order->cancellation_reason = $request->reason;
            $order->order_status = 'cancelled';
            $order->cancelled_at = now();
            $order->save();

            ActivityLog::record('online_orders', 'cancelled', "Cancelled Online Order {$order->order_number}: {$request->reason}", $order);

            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in cancelOrder: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update order statuses
     */
    public function bulkUpdateStatus(Request $request)
    {
        try {
            $request->validate([
                'order_ids' => 'required|array',
                'order_ids.*' => 'exists:online_orders,id',
                'status' => 'required|in:pending,confirmed,preparing,ready,completed,cancelled'
            ]);

            $count = 0;
            foreach ($request->order_ids as $orderId) {
                $order = OnlineOrder::find($orderId);
                if ($order && $order->order_status != 'completed' && $order->order_status != 'cancelled') {
                    $order->order_status = $request->status;
                    if ($request->status == 'completed') {
                        $order->completed_at = now();
                    }
                    if ($request->status == 'cancelled') {
                        $order->cancelled_at = now();
                    }
                    $order->save();
                    $count++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "{$count} orders updated successfully"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update orders: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========== CUSTOMER METHODS ==========

    public function menu()
    {
        $categories = Category::orderBy('category_id', 'asc')->get();
        return view('cafe.menu', compact('categories'));
    }

    public function getCategories()
    {
        $categories = Category::orderBy('category_id', 'asc')
            ->get(['category_id as id', 'name', 'description']);

        return response()->json([
            'success' => true,
            'categories' => $categories
        ]);
    }

    public function getProducts(Request $request)
    {
        $query = Product::with('category')->where('is_available', true);

        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        $products = $query->orderBy('product_id', 'asc')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->product_id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => (float) $product->price,
                    'category_id' => $product->category_id,
                    'category_name' => $product->category->name ?? 'Menu',
                    'image_url' => $product->image_url,
                ];
            });

        return response()->json([
            'success' => true,
            'products' => $products,
        ]);
    }

    public function getCart()
    {
        $cart = session()->get('cart', []);

        // Fix any items with null IDs
        foreach ($cart as $key => $item) {
            if (!isset($item['id']) || $item['id'] === null) {
                $cart[$key]['id'] = $key;
            }
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cart_total' => $total
        ]);
    }

    public function addToCart(Request $request)
    {
        $productId = $request->product_id;
        $quantity = $request->quantity;

        $product = Product::find($productId);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
            $cart[$productId]['image_url'] = $product->image_url;
        } else {
            $cart[$productId] = [
                'id' => $product->product_id,
                'name' => $product->name,
                'price' => (float)$product->price,
                'image_url' => $product->image_url,
                'quantity' => $quantity
            ];
        }

        session()->put('cart', $cart);
        session()->save();

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart',
            'cart' => $cart,
            'cart_total' => $total
        ]);
    }

    public function updateCart(Request $request)
    {
        $productId = $request->product_id;
        $quantity = $request->quantity;

        $cart = session()->get('cart', []);

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } elseif (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            $cart[$productId]['id'] = $productId;
        }

        session()->put('cart', $cart);
        session()->save();

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cart_total' => $total
        ]);
    }

    public function removeFromCart(Request $request)
    {
        $productId = $request->product_id;

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }

        session()->put('cart', $cart);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cart_total' => $total
        ]);
    }

    public function clearCart()
    {
        session()->forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared'
        ]);
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cafe.menu')->with('error', 'Your cart is empty');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax = 0;
        $deliveryCharge = 50;
        $total = $subtotal + $deliveryCharge;

        return view('cafe.checkout', compact('cart', 'subtotal', 'tax', 'deliveryCharge', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'error' => 'Your cart is empty']);
            }
            return redirect()->route('cafe.menu')->with('error', 'Your cart is empty');
        }

        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'order_type' => 'required|in:dine_in,takeaway,delivery',
            'table_number' => 'nullable|string|max:50',
            'delivery_address' => 'required_if:order_type,delivery|nullable|string',
            'payment_method' => 'required|in:cash,card,online',
            'special_instructions' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'error' => $validator->errors()->first()]);
            }
            return back()->withErrors($validator)->withInput();
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax = 0;
        $deliveryCharge = $request->order_type == 'delivery' ? 50 : 0;
        $total = $subtotal + $deliveryCharge;

        DB::beginTransaction();

        try {
            $order = OnlineOrder::create([
                'order_number' => OrderHelper::generateOnlineOrderNumber(),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'order_type' => $request->order_type,
                'table_number' => $request->table_number,
                'delivery_address' => $request->delivery_address,
                'special_instructions' => $request->special_instructions,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'delivery_charge' => $deliveryCharge,
                'discount' => 0,
                'total_amount' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'ordered_at' => now()
            ]);

            OrderItem::where('order_id', $order->id)->where('order_source', 'online')->delete();

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'order_source' => 'online',
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            session()->forget('cart');
            session()->save();

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'order_number' => $order->order_number,
                    'message' => 'Order placed successfully!'
                ]);
            }

            return redirect()->route('cafe.menu')->with('success', 'Order placed successfully! Order #: ' . $order->order_number);
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Order placement error: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong: ' . $e->getMessage()
                ]);
            }

            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function trackOrder(Request $request)
    {
        $queryInput = trim((string) ($request->get('order_number') ?: $request->get('query', '')));

        if ($queryInput !== '') {
            $order = OnlineOrder::with('items.product')
                ->where('order_number', $queryInput)
                ->orWhere('customer_phone', $queryInput)
                ->latest('id')
                ->first();

            return view('cafe.track-order', compact('order', 'queryInput'));
        }

        return view('cafe.track-order');
    }

    // ========== ADMIN DASHBOARD METHODS ==========

    public function adminDashboard(Request $request)
    {
        $query = OnlineOrder::query();

        if ($request->has('status') && $request->status != 'all') {
            $query->where('order_status', $request->status);
        }

        if ($request->has('date') && $request->date != '') {
            $query->whereDate('ordered_at', $request->date);
        }

        $orders = $query->latest('ordered_at')->paginate(20);

        $stats = [
            'total_today' => OnlineOrder::whereDate('ordered_at', today())->count(),
            'pending' => OnlineOrder::where('order_status', 'pending')->count(),
            'preparing' => OnlineOrder::where('order_status', 'preparing')->count(),
            'completed_today' => OnlineOrder::whereDate('completed_at', today())->count(),
            'total_revenue_today' => OnlineOrder::whereDate('ordered_at', today())
                ->where('order_status', '!=', 'cancelled')
                ->sum('total_amount'),
        ];

        $statuses = ['pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled'];

        return view('cafe.admin.dashboard', compact('orders', 'stats', 'statuses'));
    }

    public function getLiveOrders()
    {
        $orders = OnlineOrder::whereIn('order_status', ['pending', 'confirmed', 'preparing', 'ready'])
            ->latest('ordered_at')
            ->take(50)
            ->get();

        $stats = [
            'pending' => OnlineOrder::where('order_status', 'pending')->count(),
            'preparing' => OnlineOrder::where('order_status', 'preparing')->count(),
            'ready' => OnlineOrder::where('order_status', 'ready')->count(),
        ];

        return response()->json([
            'orders' => $orders,
            'stats' => $stats,
            'last_updated' => now()->format('h:i:s A')
        ]);
    }

    /**
     * Standard Order Print for Online Orders
     */
    public function printOnlineOrder($id)
    {
        $order = OnlineOrder::with('items.product')->findOrFail($id);

        $subtotal = $order->subtotal ?? $order->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $tax = 0;
        $deliveryCharge = $order->delivery_charge ?? 0;
        $total = $order->total_amount ?? $subtotal + $deliveryCharge;

        return view('cafe.admin.print', compact('order', 'subtotal', 'tax', 'deliveryCharge', 'total'));
    }

    /**
     * Kitchen Print for Online Orders
     */
    public function kitchenPrintOnline($id)
    {
        $order = OnlineOrder::with('items.product')->findOrFail($id);
        return view('cafe.admin.kitchen-print', compact('order'));
    }

    /**
     * Bulk Kitchen Print for multiple online orders
     */
    public function kitchenPrintBulkOnline(Request $request)
    {
        $orderIds = explode(',', $request->order_ids);
        $orders = OnlineOrder::with('items.product')
            ->whereIn('id', $orderIds)
            ->whereIn('order_status', ['pending', 'confirmed', 'preparing'])
            ->get();

        return view('cafe.admin.kitchen-print-bulk', compact('orders'));
    }

    // ========== SHOW & EDIT METHODS ==========

    /**
     * Show single order details page
     */
    public function showOrder($id)
    {
        $order = OnlineOrder::with(['items.product'])->findOrFail($id);
        return view('cafe.admin.order-show', compact('order'));
    }

    /**
     * Edit order page
     */
    public function editOrder($id)
    {
        $order = OnlineOrder::with(['items.product'])->findOrFail($id);
        return view('cafe.admin.order-edit', compact('order'));
    }

    /**
     * Update order from edit page
     */
    public function updateOrder(Request $request, $id)
    {
        try {
            $order = OnlineOrder::findOrFail($id);

            $order->customer_name = $request->customer_name;
            $order->customer_phone = $request->customer_phone;
            $order->customer_email = $request->customer_email;
            $order->order_type = $request->order_type;
            $order->order_status = $request->order_status;
            $order->payment_method = $request->payment_method;
            $order->payment_status = $request->payment_status;
            $order->delivery_address = $request->delivery_address;
            $order->special_instructions = $request->special_instructions;
            $order->subtotal = $request->subtotal;
            $order->delivery_charge = $request->delivery_charge;
            $order->total_amount = $request->total_amount;

            $order->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Order updated successfully'
                ]);
            }

            return redirect()->route('cafe.admin.show.order', $order->id)
                ->with('success', 'Order updated successfully');
        } catch (\Exception $e) {
            \Log::error('Error updating order: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update order: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Failed to update order');
        }
    }

    // ========== REPORT METHODS ==========

    public function salesReports(Request $request)
    {
        $period = $request->get('period', 'today');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Show ONLY printed orders (moved from index)
        $query = OnlineOrder::where('is_printed', 1);

        switch ($period) {
            case 'today':
                $query->whereDate('ordered_at', today());
                break;
            case 'yesterday':
                $query->whereDate('ordered_at', today()->subDay());
                break;
            case 'this_week':
                $query->whereBetween('ordered_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereMonth('ordered_at', now()->month);
                break;
            case 'this_year':
                $query->whereYear('ordered_at', now()->year);
                break;
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween('ordered_at', [$startDate, $endDate . ' 23:59:59']);
                }
                break;
        }

        $orders = $query->clone()->get();

        $stats = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'average_order_value' => $orders->count() > 0 ? $orders->avg('total_amount') : 0,
            'total_items_sold' => 0,
            'top_product' => null,
            'top_product_quantity' => 0,
            'payment_breakdown' => ['cash' => 0, 'card' => 0, 'online' => 0],
            'order_type_breakdown' => ['dine_in' => 0, 'takeaway' => 0, 'delivery' => 0],
            'status_breakdown' => ['pending' => 0, 'confirmed' => 0, 'preparing' => 0, 'ready' => 0, 'completed' => 0, 'cancelled' => 0],
        ];

        $productSales = [];

        foreach ($orders as $order) {
            $stats['payment_breakdown'][$order->payment_method] += $order->total_amount;
            $stats['order_type_breakdown'][$order->order_type] += 1;
            $stats['status_breakdown'][$order->order_status] += 1;

            foreach ($order->items as $item) {
                $stats['total_items_sold'] += $item->quantity;
                $productSales[$item->product->name ?? 'Product'] = ($productSales[$item->product->name ?? 'Product'] ?? 0) + $item->quantity;
            }
        }

        if (!empty($productSales)) {
            arsort($productSales);
            $stats['top_product'] = key($productSales);
            $stats['top_product_quantity'] = reset($productSales);
        }

        $dailySales = OnlineOrder::where('is_printed', 1)
            ->whereBetween('ordered_at', [$startDate ?? now()->subDays(6)->startOfDay(), $endDate ?? now()->endOfDay()])
            ->selectRaw('DATE(ordered_at) as date, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $chartLabels = $dailySales->pluck('date');
        $chartData = $dailySales->pluck('total');
        $chartCounts = $dailySales->pluck('count');

        return view('cafe.admin.reports', compact(
            'stats',
            'period',
            'startDate',
            'endDate',
            'chartLabels',
            'chartData',
            'chartCounts',
            'dailySales'
        ));
    }

    public function exportReport(Request $request)
    {
        $period = $request->get('period', 'today');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = OnlineOrder::where('order_status', '!=', 'cancelled');

        if ($period == 'custom' && $startDate && $endDate) {
            $query->whereBetween('ordered_at', [$startDate, $endDate . ' 23:59:59']);
        } elseif ($period == 'today') {
            $query->whereDate('ordered_at', today());
        } elseif ($period == 'this_month') {
            $query->whereMonth('ordered_at', now()->month);
        }

        $orders = $query->with('items.product')->get();
        $totalRevenue = $orders->sum('total_amount');
        $totalOrders = $orders->count();

        $pdf = Pdf::loadView('cafe.admin.report-pdf', compact('orders', 'totalRevenue', 'totalOrders', 'period', 'startDate', 'endDate'));

        return $pdf->download('sales-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function deleteOrder($id)
    {
        $order = OnlineOrder::findOrFail($id);
        $order->items()->delete();
        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order deleted successfully'
        ]);
    }

    public function moveToReports($id)
    {
        try {
            $order = OnlineOrder::findOrFail($id);

            // Just mark as printed - don't delete
            $order->is_printed = 1;
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Order marked as printed'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
