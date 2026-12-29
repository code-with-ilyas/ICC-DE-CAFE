<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FooterSetting;
use App\Models\OnlineOrder;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the public cafe homepage with live menu highlights and branding.
     */
    public function index(Request $request): View
    {
        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_available', true);
            }])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $menuProducts = Product::with('category')
            ->where('is_available', true)
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $stats = [
            'orders_served' => Order::count() + OnlineOrder::count(),
            'products_count' => $menuProducts->count(),
            'categories_count' => $categories->count(),
        ];

        $footerSettings = FooterSetting::getInstance();

        return view('home', compact('categories', 'menuProducts', 'stats', 'footerSettings'));
    }
}
