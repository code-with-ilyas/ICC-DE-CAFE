<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PurchaseStock;
use App\Models\Expense;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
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

        $query = Order::query();

        $startDate = null;
        $endDate = null;

        // ==========================
        // FIXED: DATE RANGE FILTERING WITH BUSINESS DAY LOGIC
        // ==========================
        if ($request->filled(['start_date', 'end_date'])) {
            // Convert input dates to business day ranges (2:00 AM to 2:00 AM)
            $startDate = Carbon::parse($request->start_date)->startOfDay()->addHours(1);
            $endDate = Carbon::parse($request->end_date)->addDay()->startOfDay()->addHours(1);

            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        if ($request->filled('filter')) {
            switch ($request->filter) {
                case 'today':
                    $query->whereBetween('created_at', [$todayStart, $todayEnd]);
                    break;
                case 'yesterday':
                    $yesterdayStart = $todayStart->copy()->subDay();
                    $yesterdayEnd = $todayEnd->copy()->subDay();
                    $query->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd]);
                    break;
                case 'last_7_days':
                    // For last 7 days, use business day logic
                    $sevenDaysStart = Carbon::now()->subDays(6)->startOfDay()->addHours(1);
                    $sevenDaysEnd = Carbon::now()->addDay()->startOfDay()->addHours(1);
                    $query->whereBetween('created_at', [$sevenDaysStart, $sevenDaysEnd]);
                    break;
                case 'this_month':
                    $monthStart = Carbon::now()->startOfMonth()->addHours(1);
                    $monthEnd = Carbon::now()->endOfMonth()->addDay()->startOfDay()->addHours(1);
                    $query->whereBetween('created_at', [$monthStart, $monthEnd]);
                    break;
                case 'last_month':
                    $lastMonthStart = Carbon::now()->subMonth()->startOfMonth()->addHours(1);
                    $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth()->addDay()->startOfDay()->addHours(1);
                    $query->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd]);
                    break;
                case 'this_year':
                    $yearStart = Carbon::now()->startOfYear()->addHours(1);
                    $yearEnd = Carbon::now()->endOfYear()->addDay()->startOfDay()->addHours(1);
                    $query->whereBetween('created_at', [$yearStart, $yearEnd]);
                    break;
                case 'last_year':
                    $lastYearStart = Carbon::now()->subYear()->startOfYear()->addHours(1);
                    $lastYearEnd = Carbon::now()->subYear()->endOfYear()->addDay()->startOfDay()->addHours(1);
                    $query->whereBetween('created_at', [$lastYearStart, $lastYearEnd]);
                    break;
                case 'current_financial_year':
                    $fyStart = Carbon::createFromDate(Carbon::now()->year, 7, 1);
                    $fyEnd = Carbon::createFromDate(Carbon::now()->year + 1, 6, 30);
                    if (Carbon::now()->month < 7) {
                        $fyStart = Carbon::createFromDate(Carbon::now()->year - 1, 7, 1);
                        $fyEnd = Carbon::createFromDate(Carbon::now()->year, 6, 30);
                    }
                    $fyStart = $fyStart->addHours(1);
                    $fyEnd = $fyEnd->addDay()->startOfDay()->addHours(1);
                    $query->whereBetween('created_at', [$fyStart, $fyEnd]);
                    break;
                case 'last_financial_year':
                    $fyStart = Carbon::createFromDate(Carbon::now()->year - 2, 7, 1);
                    $fyEnd = Carbon::createFromDate(Carbon::now()->year - 1, 6, 30);
                    if (Carbon::now()->month < 7) {
                        $fyStart = Carbon::createFromDate(Carbon::now()->year - 3, 7, 1);
                        $fyEnd = Carbon::createFromDate(Carbon::now()->year - 2, 6, 30);
                    }
                    $fyStart = $fyStart->addHours(1);
                    $fyEnd = $fyEnd->addDay()->startOfDay()->addHours(1);
                    $query->whereBetween('created_at', [$fyStart, $fyEnd]);
                    break;
            }
        }

        $orders = $query->with('items.product')->oldest()->paginate(120);

        $totalSalesOverall = (clone $query)->sum('total_amount');

        // ============================================
        // DISCOUNT CALCULATIONS - FIXED WITH BUSINESS DAY LOGIC
        // ============================================

        // For date range filters, use the same business day logic
        if ($request->filled(['start_date', 'end_date'])) {
            $discountStart = Carbon::parse($request->start_date)->startOfDay()->addHours(1);
            $discountEnd = Carbon::parse($request->end_date)->addDay()->startOfDay()->addHours(1);
            $totalDiscountOverall = Order::whereBetween('created_at', [$discountStart, $discountEnd])->sum('total_discount');
        } else {
            $totalDiscountOverall = (clone $query)->sum('total_discount');
        }

        // Today's Discount
        $todayDiscount = Order::whereBetween('created_at', [$todayStart, $todayEnd])->sum('total_discount');

        // Yesterday's Discount
        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();
        $yesterdayDiscount = Order::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->sum('total_discount');

        // Last 7 Days Discount - Business day logic
        $sevenDaysStart = Carbon::now()->subDays(6)->startOfDay()->addHours(1);
        $sevenDaysEnd = Carbon::now()->addDay()->startOfDay()->addHours(1);
        $last7DaysDiscount = Order::whereBetween('created_at', [$sevenDaysStart, $sevenDaysEnd])->sum('total_discount');

        // This Month Discount - Business day logic
        $monthStart = Carbon::now()->startOfMonth()->addHours(1);
        $monthEnd = Carbon::now()->endOfMonth()->addDay()->startOfDay()->addHours(1);
        $thisMonthDiscount = Order::whereBetween('created_at', [$monthStart, $monthEnd])->sum('total_discount');

        // Last Month Discount - Business day logic
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth()->addHours(1);
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth()->addDay()->startOfDay()->addHours(1);
        $lastMonthDiscount = Order::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->sum('total_discount');

        // This Year Discount - Business day logic
        $yearStart = Carbon::now()->startOfYear()->addHours(1);
        $yearEnd = Carbon::now()->endOfYear()->addDay()->startOfDay()->addHours(1);
        $thisYearDiscount = Order::whereBetween('created_at', [$yearStart, $yearEnd])->sum('total_discount');

        // Last Year Discount - Business day logic
        $lastYearStart = Carbon::now()->subYear()->startOfYear()->addHours(1);
        $lastYearEnd = Carbon::now()->subYear()->endOfYear()->addDay()->startOfDay()->addHours(1);
        $lastYearDiscount = Order::whereBetween('created_at', [$lastYearStart, $lastYearEnd])->sum('total_discount');

        // Current Financial Year Discount - Business day logic
        $fyStart = Carbon::createFromDate(Carbon::now()->year, 7, 1);
        $fyEnd = Carbon::createFromDate(Carbon::now()->year + 1, 6, 30);
        if (Carbon::now()->month < 7) {
            $fyStart = Carbon::createFromDate(Carbon::now()->year - 1, 7, 1);
            $fyEnd = Carbon::createFromDate(Carbon::now()->year, 6, 30);
        }
        $fyStart = $fyStart->addHours(1);
        $fyEnd = $fyEnd->addDay()->startOfDay()->addHours(1);
        $currentFyDiscount = Order::whereBetween('created_at', [$fyStart, $fyEnd])->sum('total_discount');

        // Last Financial Year Discount - Business day logic
        $fyStartLast = Carbon::createFromDate(Carbon::now()->year - 2, 7, 1);
        $fyEndLast = Carbon::createFromDate(Carbon::now()->year - 1, 6, 30);
        if (Carbon::now()->month < 7) {
            $fyStartLast = Carbon::createFromDate(Carbon::now()->year - 3, 7, 1);
            $fyEndLast = Carbon::createFromDate(Carbon::now()->year - 2, 6, 30);
        }
        $fyStartLast = $fyStartLast->addHours(1);
        $fyEndLast = $fyEndLast->addDay()->startOfDay()->addHours(1);
        $lastFyDiscount = Order::whereBetween('created_at', [$fyStartLast, $fyEndLast])->sum('total_discount');

        // Purchase and Expense totals with business day logic
        if ($request->filled(['start_date', 'end_date'])) {
            $purchaseStart = Carbon::parse($request->start_date)->startOfDay()->addHours(1);
            $purchaseEnd = Carbon::parse($request->end_date)->addDay()->startOfDay()->addHours(1);

            $purchaseTotal = PurchaseStock::whereBetween('date', [$purchaseStart, $purchaseEnd])->sum('total_price');
            $expenseTotal = Expense::whereBetween('created_at', [$purchaseStart, $purchaseEnd])->sum('amount');
        } else {
            $purchaseTotal = PurchaseStock::when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            })->sum('total_price');

            $expenseTotal = Expense::when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })->sum('amount');
        }

        $netTotal = $totalSalesOverall - ($purchaseTotal + $expenseTotal);

        // Items sold summary with business day logic
        $itemsSoldSummary = OrderItem::with('product')
            ->whereHas('order', function ($orderQuery) use ($request, $todayStart, $todayEnd) {
                if ($request->filled(['start_date', 'end_date'])) {
                    $start = Carbon::parse($request->start_date)->startOfDay()->addHours(1);
                    $end = Carbon::parse($request->end_date)->addDay()->startOfDay()->addHours(1);
                    $orderQuery->whereBetween('created_at', [$start, $end]);
                } elseif ($request->filled('filter')) {
                    switch ($request->filter) {
                        case 'today':
                            $orderQuery->whereBetween('created_at', [$todayStart, $todayEnd]);
                            break;
                        case 'yesterday':
                            $yesterdayStart = $todayStart->copy()->subDay();
                            $yesterdayEnd = $todayEnd->copy()->subDay();
                            $orderQuery->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd]);
                            break;
                        case 'last_7_days':
                            $sevenDaysStart = Carbon::now()->subDays(6)->startOfDay()->addHours(1);
                            $sevenDaysEnd = Carbon::now()->addDay()->startOfDay()->addHours(1);
                            $orderQuery->whereBetween('created_at', [$sevenDaysStart, $sevenDaysEnd]);
                            break;
                        case 'this_month':
                            $monthStart = Carbon::now()->startOfMonth()->addHours(1);
                            $monthEnd = Carbon::now()->endOfMonth()->addDay()->startOfDay()->addHours(1);
                            $orderQuery->whereBetween('created_at', [$monthStart, $monthEnd]);
                            break;
                        case 'last_month':
                            $lastMonthStart = Carbon::now()->subMonth()->startOfMonth()->addHours(1);
                            $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth()->addDay()->startOfDay()->addHours(1);
                            $orderQuery->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd]);
                            break;
                        case 'this_year':
                            $yearStart = Carbon::now()->startOfYear()->addHours(1);
                            $yearEnd = Carbon::now()->endOfYear()->addDay()->startOfDay()->addHours(1);
                            $orderQuery->whereBetween('created_at', [$yearStart, $yearEnd]);
                            break;
                        case 'last_year':
                            $lastYearStart = Carbon::now()->subYear()->startOfYear()->addHours(1);
                            $lastYearEnd = Carbon::now()->subYear()->endOfYear()->addDay()->startOfDay()->addHours(1);
                            $orderQuery->whereBetween('created_at', [$lastYearStart, $lastYearEnd]);
                            break;
                        case 'current_financial_year':
                            $fyStart = Carbon::createFromDate(Carbon::now()->year, 7, 1);
                            $fyEnd = Carbon::createFromDate(Carbon::now()->year + 1, 6, 30);
                            if (Carbon::now()->month < 7) {
                                $fyStart = Carbon::createFromDate(Carbon::now()->year - 1, 7, 1);
                                $fyEnd = Carbon::createFromDate(Carbon::now()->year, 6, 30);
                            }
                            $fyStart = $fyStart->addHours(1);
                            $fyEnd = $fyEnd->addDay()->startOfDay()->addHours(1);
                            $orderQuery->whereBetween('created_at', [$fyStart, $fyEnd]);
                            break;
                        case 'last_financial_year':
                            $fyStart = Carbon::createFromDate(Carbon::now()->year - 2, 7, 1);
                            $fyEnd = Carbon::createFromDate(Carbon::now()->year - 1, 6, 30);
                            if (Carbon::now()->month < 7) {
                                $fyStart = Carbon::createFromDate(Carbon::now()->year - 3, 7, 1);
                                $fyEnd = Carbon::createFromDate(Carbon::now()->year - 2, 6, 30);
                            }
                            $fyStart = $fyStart->addHours(1);
                            $fyEnd = $fyEnd->addDay()->startOfDay()->addHours(1);
                            $orderQuery->whereBetween('created_at', [$fyStart, $fyEnd]);
                            break;
                    }
                } else {
                    $orderQuery->whereBetween('created_at', [$todayStart, $todayEnd]);
                }
            })
            ->get()
            ->groupBy('product.name')
            ->map(fn($items) => $items->sum('quantity'));

        // Today Product Sales
        $todayProductSales = OrderItem::with('product')
            ->whereHas('order', function ($q) use ($todayStart, $todayEnd) {
                $q->whereBetween('created_at', [$todayStart, $todayEnd]);
            })
            ->select('product_id')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->groupBy('product_id')
            ->get();

        // Overall Product Sales - with date filter
        $overallProductSales = OrderItem::with('product')
            ->whereHas('order', function ($q) use ($request, $todayStart, $todayEnd) {
                if ($request->filled(['start_date', 'end_date'])) {
                    $start = Carbon::parse($request->start_date)->startOfDay()->addHours(1);
                    $end = Carbon::parse($request->end_date)->addDay()->startOfDay()->addHours(1);
                    $q->whereBetween('created_at', [$start, $end]);
                } else {
                    $q->whereBetween('created_at', [$todayStart, $todayEnd]);
                }
            })
            ->select('product_id')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->groupBy('product_id')
            ->get();

        // Today Category Sales
        $todayCategorySales = OrderItem::with('product.category')
            ->whereHas('order', function ($q) use ($todayStart, $todayEnd) {
                $q->whereBetween('created_at', [$todayStart, $todayEnd]);
            })
            ->get()
            ->groupBy('product.category.name')
            ->map(fn($items) => $items->sum('quantity'));

        // Overall Category Sales - with date filter
        $overallCategorySales = OrderItem::with('product.category')
            ->whereHas('order', function ($q) use ($request, $todayStart, $todayEnd) {
                if ($request->filled(['start_date', 'end_date'])) {
                    $start = Carbon::parse($request->start_date)->startOfDay()->addHours(1);
                    $end = Carbon::parse($request->end_date)->addDay()->startOfDay()->addHours(1);
                    $q->whereBetween('created_at', [$start, $end]);
                } else {
                    $q->whereBetween('created_at', [$todayStart, $todayEnd]);
                }
            })
            ->get()
            ->groupBy('product.category.name')
            ->map(fn($items) => $items->sum('quantity'));

        return view('reports.index', [
            'orders' => $orders,
            'sales' => [
                'today' => $this->calculateSalesBetween($todayStart, $todayEnd),
                'yesterday' => $this->calculateSalesBetween($yesterdayStart, $yesterdayEnd),
                'last_7_days' => $this->calculateSalesFrom($sevenDaysStart, $sevenDaysEnd),
                'this_month' => $this->calculateSalesFrom($monthStart, $monthEnd),
                'last_month' => $this->calculateSalesFrom($lastMonthStart, $lastMonthEnd),
                'this_year' => $this->calculateSalesFrom($yearStart, $yearEnd),
                'last_year' => $this->calculateSalesFrom($lastYearStart, $lastYearEnd),
                'current_financial_year' => $this->calculateSalesFrom($fyStart, $fyEnd),
                'last_financial_year' => $this->calculateSalesFrom($fyStartLast, $fyEndLast),
            ],
            'discounts' => [
                'overall' => $totalDiscountOverall,
                'today' => $todayDiscount,
                'yesterday' => $yesterdayDiscount,
                'last_7_days' => $last7DaysDiscount,
                'this_month' => $thisMonthDiscount,
                'last_month' => $lastMonthDiscount,
                'this_year' => $thisYearDiscount,
                'last_year' => $lastYearDiscount,
                'current_financial_year' => $currentFyDiscount,
                'last_financial_year' => $lastFyDiscount,
            ],
            'totalSalesOverall' => $totalSalesOverall,
            'purchaseTotal' => $purchaseTotal,
            'expenseTotal' => $expenseTotal,
            'netTotal' => $netTotal,
            'itemsSoldSummary' => $itemsSoldSummary,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'todayProductSales' => $todayProductSales,
            'overallProductSales' => $overallProductSales,
            'todayCategorySales' => $todayCategorySales,
            'overallCategorySales' => $overallCategorySales,
            'businessDayStartTime' => $todayStart->format('h:i A'),
            'businessDayEndTime' => $todayEnd->format('h:i A'),
        ]);
    }

    protected function calculateSalesFor($date)
    {
        return Order::whereDate('created_at', $date)->sum('total_amount');
    }

    protected function calculateSalesBetween($start, $end)
    {
        return Order::whereBetween('created_at', [$start, $end])->sum('total_amount');
    }

    protected function calculateSalesFrom($start, $end = null)
    {
        $end = $end ?? Carbon::now()->endOfDay();
        return Order::whereBetween('created_at', [$start, $end])->sum('total_amount');
    }

    protected function calculateSalesForFinancialYear($offset = 0)
    {
        $year = Carbon::now()->year + $offset;
        if (Carbon::now()->month < 7) {
            $year -= 1;
        }

        $start = Carbon::createFromDate($year, 7, 1)->startOfDay();
        $end = Carbon::createFromDate($year + 1, 6, 30)->endOfDay();

        return Order::whereBetween('created_at', [$start, $end])->sum('total_amount');
    }

    public function salesSummary(Request $request)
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

        $year = $request->year;
        $month = $request->month;
        $startDateInput = $request->start_date;
        $endDateInput = $request->end_date;

        $startDate = null;
        $endDate = null;
        $selectedPeriodLabel = '';

        // ==========================
        // HANDLE DATE FILTERING WITH BUSINESS DAY LOGIC
        // ==========================
        if ($startDateInput && $endDateInput) {
            // Convert input dates to business day ranges
            $startDate = Carbon::parse($startDateInput)->startOfDay()->addHours(1);
            $endDate = Carbon::parse($endDateInput)->addDay()->startOfDay()->addHours(1);
            $selectedPeriodLabel = Carbon::parse($startDateInput)->format('M d, Y') . ' - ' . Carbon::parse($endDateInput)->format('M d, Y');
        } elseif ($year && $month) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth()->addHours(1);
            $endDate = Carbon::create($year, $month, 1)->endOfMonth()->addDay()->startOfDay()->addHours(1);
            $selectedPeriodLabel = date('F', mktime(0, 0, 0, $month, 1)) . ' ' . $year;
        } elseif ($year) {
            $startDate = Carbon::create($year, 1, 1)->startOfYear()->addHours(1);
            $endDate = Carbon::create($year, 12, 31)->endOfYear()->addDay()->startOfDay()->addHours(1);
            $selectedPeriodLabel = 'Year ' . $year;
        } else {
            // Default to current month with business day logic
            $startDate = Carbon::now()->startOfMonth()->addHours(1);
            $endDate = Carbon::now()->endOfMonth()->addDay()->startOfDay()->addHours(1);
            $selectedPeriodLabel = Carbon::now()->format('F Y');
        }

        // ==========================
        // GET ALL DATA WITH BUSINESS DAY LOGIC
        // ==========================

        // 1. Selected Period Product Sales (with business day logic)
        $overallProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity, SUM(subtotal) as total_revenue')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('product_id')
            ->with('product')
            ->get();

        // 2. Today's Product Sales (business day)
        $todayProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity, SUM(subtotal) as total_revenue')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->groupBy('product_id')
            ->get();

        // 3. Yesterday's Product Sales (business day)
        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();

        $yesterdayProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity, SUM(subtotal) as total_revenue')
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->groupBy('product_id')
            ->get();

        // 4. Selected Period Product Sales (for monthly/period view)
        $monthlyProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity, SUM(subtotal) as total_revenue')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('product_id')
            ->get();

        // ==========================
        // CATEGORY SALES WITH BUSINESS DAY LOGIC
        // ==========================

        // Selected Period Category Sales (for table view)
        $categorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return (object) [
                    'category_name' => $g->first()->product->category->name ?? 'Uncategorized',
                    'total_quantity' => $g->sum('quantity'),
                    'total_amount' => $g->sum('subtotal')
                ];
            })
            ->values();

        // Selected Period Category Sales (for summary)
        $overallCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return [
                    'quantity' => $g->sum('quantity'),
                    'revenue' => $g->sum('subtotal')
                ];
            });

        // Today's Category Sales
        $todayCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return [
                    'quantity' => $g->sum('quantity'),
                    'revenue' => $g->sum('subtotal')
                ];
            });

        // Yesterday's Category Sales
        $yesterdayCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return [
                    'quantity' => $g->sum('quantity'),
                    'revenue' => $g->sum('subtotal')
                ];
            });

        // Selected Period Category Sales (for monthly/period view)
        $monthlyCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return [
                    'quantity' => $g->sum('quantity'),
                    'revenue' => $g->sum('subtotal')
                ];
            });

        // ==========================
        // GROUP PRODUCTS BY CATEGORY FOR DISPLAY
        // ==========================
        $groupedProducts = [];
        if(isset($overallProductSales) && $overallProductSales->count() > 0) {
            foreach($overallProductSales as $item) {
                $categoryName = $item->product->category->name ?? 'Uncategorized';
                if (!isset($groupedProducts[$categoryName])) {
                    $groupedProducts[$categoryName] = [];
                }
                $groupedProducts[$categoryName][] = $item;
            }
        }

        // ==========================
        // CALCULATE TOTALS FOR SELECTED PERIOD
        // ==========================
        $periodTotalQuantity = $overallProductSales->sum('total_quantity');
        $periodTotalRevenue = $overallProductSales->sum('total_revenue');
        $periodTotalOrders = Order::whereBetween('created_at', [$startDate, $endDate])->count();

        // ==========================
        // DISCOUNT CALCULATIONS FOR SELECTED PERIOD
        // ==========================
        $periodTotalDiscount = Order::whereBetween('created_at', [$startDate, $endDate])->sum('total_discount');
        
        // Today's Discount
        $todayDiscount = Order::whereBetween('created_at', [$todayStart, $todayEnd])->sum('total_discount');
        
        // Yesterday's Discount
        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();
        $yesterdayDiscount = Order::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->sum('total_discount');

        // ==========================
        // GET DAILY BREAKDOWN FOR SELECTED PERIOD
        // ==========================
        $dailyBreakdown = Order::selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total_amount) as revenue, SUM(total_discount) as discount')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // ==========================
        // RETURN VIEW WITH ALL DATA
        // ==========================
        return view('reports.sales_summary', compact(
            'overallProductSales',
            'todayProductSales',
            'yesterdayProductSales',
            'monthlyProductSales',
            'overallCategorySales',
            'todayCategorySales',
            'yesterdayCategorySales',
            'monthlyCategorySales',
            'categorySales',
            'groupedProducts',
            'year',
            'month',
            'startDateInput',
            'endDateInput',
            'startDate',
            'endDate',
            'selectedPeriodLabel',
            'periodTotalQuantity',
            'periodTotalRevenue',
            'periodTotalOrders',
            'periodTotalDiscount',
            'todayDiscount',
            'yesterdayDiscount',
            'dailyBreakdown',
            'todayStart',
            'todayEnd'
        ));
    }

    public function downloadSalesSummaryPdf(Request $request)
    {
        // Get filter parameters
        $year = $request->year;
        $month = $request->month;
        $startDateInput = $request->start_date;
        $endDateInput = $request->end_date;
        $viewType = $request->view ?? 'gridView'; // Default to grid view

        // Day logic - 2:00 AM business day
        $now = Carbon::now();
        if ($now->format('H:i') < '02:00') {
            $todayStart = Carbon::now()->subDay()->startOfDay()->addHours(1);
            $todayEnd = Carbon::now()->startOfDay()->addHours(1);
        } else {
            $todayStart = Carbon::now()->startOfDay()->addHours(1);
            $todayEnd = Carbon::now()->addDay()->startOfDay()->addHours(1);
        }

        $startDate = null;
        $endDate = null;

        // ==========================
        // IMPORTANT: Apply the same business day logic (2:00 AM to 2:00 AM)
        // ==========================
        if ($startDateInput && $endDateInput) {
            // Convert input dates to business day ranges (2:00 AM to 2:00 AM)
            $startDate = Carbon::parse($startDateInput)->startOfDay()->addHours(1);
            $endDate = Carbon::parse($endDateInput)->addDay()->startOfDay()->addHours(1);
        } elseif ($year && $month) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth()->addHours(1);
            $endDate = Carbon::create($year, $month, 1)->endOfMonth()->addDay()->startOfDay()->addHours(1);
        } elseif ($year) {
            $startDate = Carbon::create($year, 1, 1)->startOfYear()->addHours(1);
            $endDate = Carbon::create($year, 12, 31)->endOfYear()->addDay()->startOfDay()->addHours(1);
        } else {
            // Default to current month with business day logic
            $startDate = Carbon::now()->startOfMonth()->addHours(1);
            $endDate = Carbon::now()->endOfMonth()->addDay()->startOfDay()->addHours(1);
        }

        // Get data with business day logic applied
        $overallProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity, SUM(subtotal) as total_revenue')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('product_id')
            ->with('product')
            ->get();

        $todayProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->groupBy('product_id')
            ->get();

        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();

        $yesterdayProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity')
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->groupBy('product_id')
            ->get();

        $monthlyProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('product_id')
            ->get();

        $overallCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return $g->sum('quantity');
            });

        $todayCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return $g->sum('quantity');
            });

        $yesterdayCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return $g->sum('quantity');
            });

        $monthlyCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return $g->sum('quantity');
            });

        // Group products by category
        $groupedProducts = [];
        if(isset($overallProductSales) && $overallProductSales->count() > 0) {
            foreach($overallProductSales as $item) {
                $categoryName = $item->product->category->name ?? 'Uncategorized';
                if (!isset($groupedProducts[$categoryName])) {
                    $groupedProducts[$categoryName] = [];
                }
                $groupedProducts[$categoryName][] = $item;
            }
        }

        // Calculate totals for the filtered period
        $periodTotalQuantity = $overallProductSales->sum('total_quantity');
        $periodTotalRevenue = $overallProductSales->sum('total_revenue');
        $periodTotalOrders = Order::whereBetween('created_at', [$startDate, $endDate])->count();

        // Prepare data
        $data = [
            'overallProductSales' => $overallProductSales,
            'todayProductSales' => $todayProductSales,
            'yesterdayProductSales' => $yesterdayProductSales,
            'monthlyProductSales' => $monthlyProductSales,
            'overallCategorySales' => $overallCategorySales,
            'todayCategorySales' => $todayCategorySales,
            'yesterdayCategorySales' => $yesterdayCategorySales,
            'monthlyCategorySales' => $monthlyCategorySales,
            'groupedProducts' => $groupedProducts,
            'year' => $year,
            'month' => $month,
            'startDateInput' => $startDateInput,
            'endDateInput' => $endDateInput,
            'viewType' => $viewType,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'periodTotalQuantity' => $periodTotalQuantity,
            'periodTotalRevenue' => $periodTotalRevenue,
            'periodTotalOrders' => $periodTotalOrders,
        ];

        // Generate PDF
        $pdf = Pdf::loadView('reports.sales_summary_pdf', $data);
        $pdf->setPaper('a4', 'landscape');
        $pdf->setOptions([
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'dpi' => 150,
        ]);

        $viewNames = [
            'gridView' => 'grid',
            'circleView' => 'categories',
            'tableView' => 'table'
        ];

        $viewName = $viewNames[$viewType] ?? 'summary';
        $filename = 'sales-' . $viewName . '-report-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    public function printSalesSummary(Request $request)
    {
        // Get filter parameters
        $year = $request->year;
        $month = $request->month;
        $startDateInput = $request->start_date;
        $endDateInput = $request->end_date;
        $viewType = $request->view ?? 'gridView';

        // Day logic
        $now = Carbon::now();
        if ($now->format('H:i') < '02:00') {
            $todayStart = Carbon::now()->subDay()->startOfDay()->addHours(1);
            $todayEnd = Carbon::now()->startOfDay()->addHours(1);
        } else {
            $todayStart = Carbon::now()->startOfDay()->addHours(1);
            $todayEnd = Carbon::now()->addDay()->startOfDay()->addHours(1);
        }

        $startDate = null;
        $endDate = null;

        // ==========================
        // IMPORTANT: Apply the same date filtering logic as salesSummary
        // ==========================
        if ($startDateInput && $endDateInput) {
            // Convert input dates to business day ranges (2:00 AM to 2:00 AM)
            $startDate = Carbon::parse($startDateInput)->startOfDay()->addHours(1);
            $endDate = Carbon::parse($endDateInput)->addDay()->startOfDay()->addHours(1);
        } elseif ($year && $month) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth()->addHours(1);
            $endDate = Carbon::create($year, $month, 1)->endOfMonth()->addDay()->startOfDay()->addHours(1);
        } elseif ($year) {
            $startDate = Carbon::create($year, 1, 1)->startOfYear()->addHours(1);
            $endDate = Carbon::create($year, 12, 31)->endOfYear()->addDay()->startOfDay()->addHours(1);
        } else {
            // Default to current month with business day logic
            $startDate = Carbon::now()->startOfMonth()->addHours(1);
            $endDate = Carbon::now()->endOfMonth()->addDay()->startOfDay()->addHours(1);
        }

        // ==========================
        // GET DATA WITH FILTERS APPLIED
        // ==========================

        // Get product sales for the selected period (WITH FILTERS)
        $overallProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('product_id')
            ->with('product')
            ->get();

        // Today's Product Sales (business day)
        $todayProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->groupBy('product_id')
            ->get();

        // Yesterday's Product Sales (business day)
        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();

        $yesterdayProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity')
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->groupBy('product_id')
            ->get();

        // Monthly/Period Product Sales (WITH FILTERS - same as overall)
        $monthlyProductSales = OrderItem::selectRaw('product_id, SUM(quantity) as total_quantity')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('product_id')
            ->get();

        // Category Sales (WITH FILTERS)
        $overallCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return $g->sum('quantity');
            });

        $todayCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return $g->sum('quantity');
            });

        $yesterdayCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return $g->sum('quantity');
            });

        $monthlyCategorySales = OrderItem::with('product.category')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($i) {
                return $i->product->category->name ?? 'Uncategorized';
            })
            ->map(function ($g) {
                return $g->sum('quantity');
            });

        // Group products by category
        $groupedProducts = [];
        if(isset($overallProductSales) && $overallProductSales->count() > 0) {
            foreach($overallProductSales as $item) {
                $categoryName = $item->product->category->name ?? 'Uncategorized';
                if (!isset($groupedProducts[$categoryName])) {
                    $groupedProducts[$categoryName] = [];
                }
                $groupedProducts[$categoryName][] = $item;
            }
        }

        // ==========================
        // CALCULATE DISCOUNT FOR SELECTED PERIOD
        // ==========================
        $periodTotalDiscount = Order::whereBetween('created_at', [$startDate, $endDate])->sum('total_discount');

        // ==========================
        // CALCULATE TOTALS
        // ==========================
        $grandTotalQty = $overallProductSales->sum('total_quantity');
        $grandTotalAmount = 0;
        foreach($overallProductSales as $item) {
            $grandTotalAmount += ($item->total_quantity ?? 0) * ($item->product->price ?? 0);
        }

        // Prepare data for the view
        $data = [
            'overallProductSales' => $overallProductSales,
            'todayProductSales' => $todayProductSales,
            'yesterdayProductSales' => $yesterdayProductSales,
            'monthlyProductSales' => $monthlyProductSales,
            'overallCategorySales' => $overallCategorySales,
            'todayCategorySales' => $todayCategorySales,
            'yesterdayCategorySales' => $yesterdayCategorySales,
            'monthlyCategorySales' => $monthlyCategorySales,
            'groupedProducts' => $groupedProducts,
            'year' => $year,
            'month' => $month,
            'startDateInput' => $startDateInput,
            'endDateInput' => $endDateInput,
            'viewType' => $viewType,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'periodTotalDiscount' => $periodTotalDiscount,
            'grandTotalQty' => $grandTotalQty,
            'grandTotalAmount' => $grandTotalAmount,
        ];

        return view('reports.sales_summary_print', $data);
    }
}
