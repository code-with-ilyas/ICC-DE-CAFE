<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PDFExportController extends Controller
{
    public function downloadSalesReport(Request $request)
    {
        // Get filter parameters from the request (same as your page)
        $year = $request->input('year');
        $month = $request->input('month');
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;

        // Base query for product sales (same as your dashboard)
        $productSalesQuery = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->select(
                'products.id as product_id',
                'products.name as product_name',
                'products.category_id',
                DB::raw('SUM(order_items.quantity) as total_quantity')
            );

        // Apply filters (same as your dashboard)
        if ($startDate && $endDate) {
            $productSalesQuery->whereBetween('orders.created_at', [$startDate, $endDate]);
        } elseif ($year && $month) {
            $productSalesQuery->whereYear('orders.created_at', $year)
                ->whereMonth('orders.created_at', $month);
        } elseif ($year) {
            $productSalesQuery->whereYear('orders.created_at', $year);
        }

        $overallProductSales = $productSalesQuery
            ->groupBy('products.id', 'products.name', 'products.category_id')
            ->get();

        // Load product relationships
        $productIds = $overallProductSales->pluck('product_id')->toArray();
        $products = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');
        
        foreach ($overallProductSales as $item) {
            $item->product = $products[$item->product_id] ?? null;
        }

        // Today's sales
        $today = Carbon::today();
        $todayProductSales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->whereDate('orders.created_at', $today)
            ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_quantity'))
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        // Yesterday's sales
        $yesterday = Carbon::yesterday();
        $yesterdayProductSales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->whereDate('orders.created_at', $yesterday)
            ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_quantity'))
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        // Monthly/Period sales
        if ($startDate && $endDate) {
            $monthlyProductSales = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.status', 'completed')
                ->whereBetween('orders.created_at', [$startDate, $endDate])
                ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_quantity'))
                ->groupBy('order_items.product_id')
                ->get()
                ->keyBy('product_id');
        } elseif ($year && $month) {
            $monthlyProductSales = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.status', 'completed')
                ->whereYear('orders.created_at', $year)
                ->whereMonth('orders.created_at', $month)
                ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_quantity'))
                ->groupBy('order_items.product_id')
                ->get()
                ->keyBy('product_id');
        } else {
            $monthlyProductSales = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.status', 'completed')
                ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_quantity'))
                ->groupBy('order_items.product_id')
                ->get()
                ->keyBy('product_id');
        }

        // Category sales
        $overallCategorySales = $overallProductSales->groupBy(function ($item) {
            return $item->product->category->name ?? 'Uncategorized';
        })->map->sum('total_quantity');

        // Today's category sales
        $todayCategorySales = [];
        foreach ($overallCategorySales->keys() as $category) {
            $todayCategorySales[$category] = $overallProductSales
                ->filter(function ($item) use ($category) {
                    return ($item->product->category->name ?? 'Uncategorized') === $category;
                })
                ->sum(function ($item) use ($todayProductSales) {
                    return $todayProductSales[$item->product_id]->total_quantity ?? 0;
                });
        }

        // Yesterday's category sales
        $yesterdayCategorySales = [];
        foreach ($overallCategorySales->keys() as $category) {
            $yesterdayCategorySales[$category] = $overallProductSales
                ->filter(function ($item) use ($category) {
                    return ($item->product->category->name ?? 'Uncategorized') === $category;
                })
                ->sum(function ($item) use ($yesterdayProductSales) {
                    return $yesterdayProductSales[$item->product_id]->total_quantity ?? 0;
                });
        }

        // Monthly category sales
        $monthlyCategorySales = [];
        foreach ($overallCategorySales->keys() as $category) {
            $monthlyCategorySales[$category] = $overallProductSales
                ->filter(function ($item) use ($category) {
                    return ($item->product->category->name ?? 'Uncategorized') === $category;
                })
                ->sum(function ($item) use ($monthlyProductSales) {
                    return $monthlyProductSales[$item->product_id]->total_quantity ?? 0;
                });
        }

        // Pass data to the view (exactly the same data as your page)
        $data = [
            'overallProductSales' => $overallProductSales,
            'overallCategorySales' => $overallCategorySales,
            'todayProductSales' => $todayProductSales,
            'yesterdayProductSales' => $yesterdayProductSales,
            'monthlyProductSales' => $monthlyProductSales,
            'todayCategorySales' => $todayCategorySales,
            'yesterdayCategorySales' => $yesterdayCategorySales,
            'monthlyCategorySales' => $monthlyCategorySales,
            'isPdf' => true, // This tells the view it's in PDF mode
        ];

        // Generate PDF from your view
        $pdf = Pdf::loadView('reports.sales_summary', $data);
        $pdf->setPaper('a4', 'landscape');
        $pdf->setOptions([
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'dpi' => 150,
        ]);

        $filename = 'sales-report-' . now()->format('Y-m-d_H-i-s') . '.pdf';
        return $pdf->download($filename);
    }
}