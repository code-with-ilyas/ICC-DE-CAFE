<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CafeSetting;
use App\Models\CashierShift;
use App\Models\Category;
use App\Models\OnlineOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Stock;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================
        // DAY CHANGES AT 2:00 AM
        // ==========================
        $now = Carbon::now();
        
        if ($now->format('H:i') < '02:00') {
            // 12:00 AM - 1:59 AM => Previous business day
            $todayStart = Carbon::now()->subDay()->startOfDay()->addHours(1);
            $todayEnd = Carbon::now()->startOfDay()->addHours(1);
        } else {
            // 2:00 AM onwards => Current business day
            $todayStart = Carbon::now()->startOfDay()->addHours(1);
            $todayEnd = Carbon::now()->addDay()->startOfDay()->addHours(1);
        }

        // ==========================
        // TODAY'S METRICS (2:00 AM to 2:00 AM)
        // ==========================
        $todayOrders = Order::whereBetween('created_at', [$todayStart, $todayEnd])->count();
        $todaySales = Order::whereBetween('created_at', [$todayStart, $todayEnd])->sum('total_amount');
        $todayDiscount = Order::whereBetween('created_at', [$todayStart, $todayEnd])->sum('total_discount');
        $todayItemsSold = OrderItem::whereHas('order', function($query) use ($todayStart, $todayEnd) {
            $query->whereBetween('created_at', [$todayStart, $todayEnd]);
        })->sum('quantity');

        // ==========================
        // YESTERDAY'S METRICS (For comparison)
        // ==========================
        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();
        
        $yesterdaySales = Order::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->sum('total_amount');
        $yesterdayOrders = Order::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->count();

        // Calculate percentage change
        $salesChange = $yesterdaySales > 0 ? (($todaySales - $yesterdaySales) / $yesterdaySales) * 100 : 0;
        $ordersChange = $yesterdayOrders > 0 ? (($todayOrders - $yesterdayOrders) / $yesterdayOrders) * 100 : 0;

        // ==========================
        // MONTHLY METRICS
        // ==========================
        $monthlyOrders = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        $monthlySales = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        // ==========================
        // OVERALL METRICS
        // ==========================
        $totalOrders = Order::count();
        $totalSalesOverall = Order::sum('total_amount');
        $totalProducts = Product::count();
        $totalCategories = Category::count();

        // ==========================
        // STOCK METRICS (using CafeSetting low_stock_threshold)
        // ==========================
        $threshold = (float) CafeSetting::get('low_stock_threshold', 5);
        $lowStockCount = Stock::whereRaw(
            "CASE WHEN unit IN ('kg', 'liter') THEN quantity / 1000 ELSE quantity END <= ?",
            [$threshold]
        )->count();
        $outOfStockCount = Stock::where('quantity', '<=', 0)->count();
        
        $stockValue = Stock::all()->sum(function ($stock) {
            $isLargeUnit = ($stock->unit === 'kg' || $stock->unit === 'liter');
            return ($stock->price ?? 0) * ($isLargeUnit ? $stock->quantity / 1000 : $stock->quantity);
        });

        // ==========================
        // AVERAGE ORDER VALUE
        // ==========================
        $avgOrderValue = $totalOrders > 0 ? $totalSalesOverall / $totalOrders : 0;
        $todayAvgOrderValue = $todayOrders > 0 ? $todaySales / $todayOrders : 0;

        // ==========================
        // SALES CHART (Last 7 Days - 2:00 AM to 2:00 AM)
        // ==========================
        $salesDates = [];
        $salesAmounts = [];
        $salesOrderCounts = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            
            $dayStart = $day->copy()->startOfDay()->addHours(1);
            $dayEnd = $day->copy()->addDay()->startOfDay()->addHours(1);
            
            $daySales = Order::whereBetween('created_at', [$dayStart, $dayEnd])->sum('total_amount');
            $dayOrders = Order::whereBetween('created_at', [$dayStart, $dayEnd])->count();
            
            $salesDates[] = $dayStart->format('d M');
            $salesAmounts[] = (float) $daySales;
            $salesOrderCounts[] = (int) $dayOrders;
        }

        // ==========================
        // HOURLY SALES (Today's 2:00 AM to 2:00 AM)
        // ==========================
        $hourlySales = Order::selectRaw('HOUR(created_at) as hour, SUM(total_amount) as total')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $hours = $hourlySales->pluck('hour')->map(function($hour) {
            return sprintf('%02d:00', $hour);
        });
        $hourlyAmounts = $hourlySales->pluck('total');

        // ==========================
        // BEST SELLING PRODUCTS
        // ==========================
        $bestSelling = OrderItem::select(
            'product_id', 
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('SUM(subtotal) as total_revenue')
        )
        ->with('product')
        ->groupBy('product_id')
        ->orderByDesc('total_qty')
        ->take(5)
        ->get();

        // ==========================
        // CATEGORY SALES
        // ==========================
        $categorySales = OrderItem::join('products', 'order_items.product_id', '=', 'products.product_id')
            ->join('categories', 'products.category_id', '=', 'categories.category_id')
            ->select('categories.name', DB::raw('SUM(order_items.subtotal) as total'))
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        $categoryNames = $categorySales->pluck('name');
        $categoryTotals = $categorySales->pluck('total');

        // ==========================
        // LOW STOCK ITEMS
        // ==========================
        $lowStocks = Stock::whereRaw(
            "CASE WHEN unit IN ('kg', 'liter') THEN quantity / 1000 ELSE quantity END <= ?",
            [$threshold]
        )
            ->orderBy('quantity')
            ->take(6)
            ->get();

        // ==========================
        // RECENT ORDERS
        // ==========================
        $recentOrders = Order::with('items')
            ->latest()
            ->take(5)
            ->get();

        // ==========================
        // TOP CUSTOMERS
        // ==========================
        $topCustomers = Order::select('customer_name', DB::raw('COUNT(*) as order_count'), DB::raw('SUM(total_amount) as total_spent'))
            ->whereNotNull('customer_name')
            ->groupBy('customer_name')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();

        // ==========================
        // MONTHLY SALES TREND (Last 6 Months)
        // ==========================
        $monthlyTrend = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('SUM(total_amount) as total')
        )
        ->whereDate('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
        ->groupBy('year', 'month')
        ->orderBy('year')
        ->orderBy('month')
        ->get()
        ->map(function($item) {
            $date = Carbon::createFromDate($item->year, $item->month, 1);
            return [
                'month' => $date->format('M Y'),
                'total' => $item->total
            ];
        });

        $monthlyLabels = $monthlyTrend->pluck('month');
        $monthlyValues = $monthlyTrend->pluck('total');

        // ==========================
        // WEEKLY COMPARISON
        // ==========================
        $thisWeek = Order::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->sum('total_amount');

        $lastWeek = Order::whereBetween('created_at', [
            Carbon::now()->subWeek()->startOfWeek(),
            Carbon::now()->subWeek()->endOfWeek()
        ])->sum('total_amount');

        $weekComparison = [
            'this_week' => $thisWeek,
            'last_week' => $lastWeek,
            'percentage' => $lastWeek > 0 ? (($thisWeek - $lastWeek) / $lastWeek) * 100 : 0
        ];

        // ==========================
        // DAILY SALES (Last 30 Days - 2:00 AM to 2:00 AM)
        // ==========================
        $dailyDates = [];
        $dailyAmounts = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $dayStart = $day->copy()->startOfDay()->addHours(1);
            $dayEnd = $day->copy()->addDay()->startOfDay()->addHours(1);
            
            $daySales = Order::whereBetween('created_at', [$dayStart, $dayEnd])->sum('total_amount');
            
            $dailyDates[] = $dayStart->format('d M');
            $dailyAmounts[] = (float) $daySales;
        }

        // ==========================
        // BUSINESS DAY INFO
        // ==========================
        $businessDayStartTime = $todayStart->format('h:i A');
        $businessDayEndTime = $todayEnd->format('h:i A');

        // ==========================
        // LIVE OPERATIONS ALERTS (Phase 5)
        // ==========================
        $activeShift = CashierShift::currentOpen();
        $kdsPendingCount = Order::getBusinessDayOrders()->whereIn('kitchen_status', ['pending', 'preparing'])->count();
        $pendingOnlineCount = OnlineOrder::where('order_status', 'pending')->count();

        $lastBackupName = null;
        $lastBackupAt = null;
        $bDir = storage_path('app/backups');
        if (is_dir($bDir)) {
            $latestSql = collect(File::files($bDir))
                ->filter(fn ($f) => strtolower($f->getExtension()) === 'sql')
                ->sortByDesc(fn ($f) => $f->getMTime())
                ->first();
            if ($latestSql) {
                $lastBackupName = $latestSql->getFilename();
                $lastBackupAt = Carbon::createFromTimestamp($latestSql->getMTime())->diffForHumans();
            }
        }

        $opsAlerts = [
            'active_shift' => $activeShift,
            'kds_active' => $kdsPendingCount,
            'online_pending' => $pendingOnlineCount,
            'low_stock' => $lowStockCount,
            'last_backup_name' => $lastBackupName,
            'last_backup_at' => $lastBackupAt,
        ];

        // ==========================
        // RETURN VIEW
        // ==========================
        return view('dashboard', compact(
            'todayOrders',
            'todaySales',
            'todayDiscount',
            'todayItemsSold',
            'todayAvgOrderValue',
            'monthlyOrders',
            'monthlySales',
            'totalOrders',
            'totalSalesOverall',
            'totalProducts',
            'totalCategories',
            'avgOrderValue',
            'lowStockCount',
            'outOfStockCount',
            'stockValue',
            'lowStocks',
            'salesDates',
            'salesAmounts',
            'salesOrderCounts',
            'bestSelling',
            'categoryNames',
            'categoryTotals',
            'recentOrders',
            'topCustomers',
            'monthlyLabels',
            'monthlyValues',
            'hours',
            'hourlyAmounts',
            'weekComparison',
            'dailyDates',
            'dailyAmounts',
            'businessDayStartTime',
            'businessDayEndTime',
            'yesterdaySales',
            'yesterdayOrders',
            'salesChange',
            'ordersChange',
            'opsAlerts'
        ));
    }
}
