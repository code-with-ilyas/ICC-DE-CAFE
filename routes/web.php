<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\CafeSettingController;
use App\Http\Controllers\Admin\FooterSettingController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\CafeOnlineController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientCalculationController;
use App\Http\Controllers\KitchenDisplayController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PnlController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductStockController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockDashboardController;
use App\Http\Controllers\SupplierLedgerController;
use App\Http\Controllers\TableBoardController;
use App\Http\Controllers\WaiterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// ============================================
// CAFE ONLINE ORDERING ROUTES (NO AUTH REQUIRED)
// ============================================
Route::prefix('cafe')->name('cafe.')->group(function () {
    Route::get('/menu', [CafeOnlineController::class, 'menu'])->name('menu');
    Route::get('/checkout', [CafeOnlineController::class, 'checkout'])->name('checkout');
    Route::post('/place-order', [CafeOnlineController::class, 'placeOrder'])->name('place.order');
    Route::get('/order-success/{orderNumber}', [CafeOnlineController::class, 'orderSuccess'])->name('order.success');
    Route::get('/track-order', [CafeOnlineController::class, 'trackOrder'])->name('track.order');

    Route::post('/add-to-cart', [CafeOnlineController::class, 'addToCart'])->name('add.to.cart');
    Route::post('/update-cart', [CafeOnlineController::class, 'updateCart'])->name('update.cart');
    Route::post('/remove-from-cart', [CafeOnlineController::class, 'removeFromCart'])->name('remove.from.cart');
    Route::post('/clear-cart', [CafeOnlineController::class, 'clearCart'])->name('clear.cart');
    Route::get('/get-cart', [CafeOnlineController::class, 'getCart'])->name('get.cart');

    Route::get('/get-categories', [CafeOnlineController::class, 'getCategories'])->name('get.categories');
    Route::get('/get-products', [CafeOnlineController::class, 'getProducts'])->name('get.products');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ============================================
    // STAFF WORKSPACE ROUTES (ROLE + PERMISSION ENFORCED)
    // ============================================
    Route::middleware(['client'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:dashboard.view|orders.view|online_orders.view')
            ->name('dashboard');
        Route::get('/dashboard/stocks', [StockDashboardController::class, 'index'])
            ->middleware('permission:dashboard.stocks|stocks.view')
            ->name('dashboard.stocks');

        // Categories CRUD
        Route::get('/categories', [CategoryController::class, 'index'])->middleware('permission:categories.view')->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->middleware('permission:categories.create')->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->middleware('permission:categories.create')->name('categories.store');
        Route::get('/categories/{category}', [CategoryController::class, 'show'])->middleware('permission:categories.view')->name('categories.show');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->middleware('permission:categories.edit')->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->middleware('permission:categories.edit')->name('categories.update');
        Route::patch('/categories/{category}', [CategoryController::class, 'update'])->middleware('permission:categories.edit');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->middleware('permission:categories.delete')->name('categories.destroy');

        // Products CRUD
        Route::get('/products', [ProductController::class, 'index'])->middleware('permission:products.view')->name('products.index');
        Route::get('/products/category/{category}', [ProductController::class, 'byCategory'])->middleware('permission:products.view')->name('products.by-category');
        Route::get('/products/create', [ProductController::class, 'create'])->middleware('permission:products.create')->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->middleware('permission:products.create')->name('products.store');
        Route::get('/products/{product}', [ProductController::class, 'show'])->middleware('permission:products.view')->name('products.show');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->middleware('permission:products.edit')->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('permission:products.edit')->name('products.update');
        Route::patch('/products/{product}', [ProductController::class, 'update'])->middleware('permission:products.edit');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('permission:products.delete')->name('products.destroy');

        // Ingredient Calculations
        Route::get('/ingredients/pdf', [IngredientCalculationController::class, 'downloadPdf'])->middleware('permission:reports.ingredients|reports.export')->name('ingredients.pdf');
        Route::resource('ingredient_calculations', IngredientCalculationController::class)->middleware('permission:reports.ingredients');

        // Deleted / Restore / Force Delete Orders (MUST come before /orders/{order})
        Route::get('/orders/deleted', [OrderController::class, 'deletedOrders'])->middleware('permission:orders.restore')->name('orders.deleted');
        Route::post('/orders/{id}/restore', [OrderController::class, 'restoreOrder'])->middleware('permission:orders.restore')->name('orders.restore');
        Route::delete('/orders/{id}/force-delete', [OrderController::class, 'forceDeleteOrder'])->middleware('permission:orders.force_delete')->name('orders.force-delete');

        // POS & Orders CRUD + Print + Discount
        Route::post('/orders/filter', [OrderController::class, 'filter'])->middleware('permission:orders.view')->name('orders.filter');
        Route::post('/orders/{id}/apply-discount', [OrderController::class, 'applyDiscount'])->middleware('permission:orders.discount')->name('orders.applyDiscount');
        Route::get('/orders/{id}/print', [OrderController::class, 'print'])->middleware('permission:orders.print')->name('orders.print');
        Route::get('/orders/{order}/kitchen-print', [OrderController::class, 'kitchenPrint'])->middleware('permission:orders.print')->name('orders.kitchen.print');
        Route::post('/orders/{order}/counter-status', [OrderController::class, 'advanceCounterStatus'])->middleware('permission:orders.edit|orders.print')->name('orders.counter-status');
        Route::get('/orders', [OrderController::class, 'index'])->middleware('permission:orders.view')->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->middleware('permission:orders.create')->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->middleware('permission:orders.create')->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->middleware('permission:orders.view')->name('orders.show');
        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->middleware('permission:orders.edit')->name('orders.edit');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->middleware('permission:orders.edit')->name('orders.update');
        Route::patch('/orders/{order}', [OrderController::class, 'update'])->middleware('permission:orders.edit');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->middleware('permission:orders.delete')->name('orders.destroy');

        // Sales & Summary Reports
        Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
        Route::get('/reports/sales-summary', [ReportController::class, 'salesSummary'])->middleware('permission:reports.sales_summary|reports.view')->name('reports.sales_summary');
        Route::get('/reports/sales-summary-pdf', [ReportController::class, 'downloadSalesSummaryPdf'])->middleware('permission:reports.export|reports.sales_summary')->name('reports.sales_summary_pdf');
        Route::get('/reports/sales-summary-print', [ReportController::class, 'printSalesSummary'])->middleware('permission:reports.export|reports.sales_summary')->name('reports.sales_summary_print');

        // Purchases (static print-page route MUST come before resource {purchase})
        Route::get('/purchases/print-page', [PurchaseController::class, 'printPage'])->middleware('permission:purchases.view')->name('purchases.print.page');
        Route::get('/purchases/{id}/print', [PurchaseController::class, 'print'])->middleware('permission:purchases.view')->name('purchases.print');
        Route::get('/purchases/{id}/pdf', [PurchaseController::class, 'downloadPdf'])->middleware('permission:purchases.view')->name('purchases.pdf');
        Route::get('/purchases', [PurchaseController::class, 'index'])->middleware('permission:purchases.view')->name('purchases.index');
        Route::get('/purchases/create', [PurchaseController::class, 'create'])->middleware('permission:purchases.create')->name('purchases.create');
        Route::post('/purchases', [PurchaseController::class, 'store'])->middleware('permission:purchases.create')->name('purchases.store');
        Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->middleware('permission:purchases.view')->name('purchases.show');
        Route::get('/purchases/{purchase}/edit', [PurchaseController::class, 'edit'])->middleware('permission:purchases.edit')->name('purchases.edit');
        Route::put('/purchases/{purchase}', [PurchaseController::class, 'update'])->middleware('permission:purchases.edit')->name('purchases.update');
        Route::patch('/purchases/{purchase}', [PurchaseController::class, 'update'])->middleware('permission:purchases.edit');
        Route::delete('/purchases/{purchase}', [PurchaseController::class, 'destroy'])->middleware('permission:purchases.delete')->name('purchases.destroy');
        Route::get('/purchases-report', [ReportController::class, 'purchaseReport'])->middleware('permission:reports.purchases')->name('purchases.report');
        Route::get('/purchase-reports', [PurchaseReportController::class, 'index'])->middleware('permission:reports.purchases')->name('purchase.reports.index');

        // Expenses CRUD
        Route::get('/expenses', [ExpenseController::class, 'index'])->middleware('permission:expenses.view')->name('expenses.index');
        Route::get('/expenses/create', [ExpenseController::class, 'create'])->middleware('permission:expenses.create')->name('expenses.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])->middleware('permission:expenses.create')->name('expenses.store');
        Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])->middleware('permission:expenses.view')->name('expenses.show');
        Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->middleware('permission:expenses.edit')->name('expenses.edit');
        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->middleware('permission:expenses.edit')->name('expenses.update');
        Route::patch('/expenses/{expense}', [ExpenseController::class, 'update'])->middleware('permission:expenses.edit');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->middleware('permission:expenses.delete')->name('expenses.destroy');

        // Inventory Stocks & Recipes CRUD
        Route::get('/stocks', [StockController::class, 'index'])->middleware('permission:stocks.view')->name('stocks.index');
        Route::get('/stocks/create', [StockController::class, 'create'])->middleware('permission:stocks.create')->name('stocks.create');
        Route::post('/stocks', [StockController::class, 'store'])->middleware('permission:stocks.create')->name('stocks.store');
        Route::get('/stocks/{stock}', [StockController::class, 'show'])->middleware('permission:stocks.view')->name('stocks.show');
        Route::get('/stocks/{stock}/edit', [StockController::class, 'edit'])->middleware('permission:stocks.edit')->name('stocks.edit');
        Route::put('/stocks/{stock}', [StockController::class, 'update'])->middleware('permission:stocks.edit')->name('stocks.update');
        Route::patch('/stocks/{stock}', [StockController::class, 'update'])->middleware('permission:stocks.edit');
        Route::delete('/stocks/{stock}', [StockController::class, 'destroy'])->middleware('permission:stocks.delete')->name('stocks.destroy');

        Route::get('/product-stock', [ProductStockController::class, 'index'])->middleware('permission:recipes.view')->name('product-stock.index');
        Route::get('/product-stock/create', [ProductStockController::class, 'create'])->middleware('permission:recipes.create')->name('product-stock.create');
        Route::post('/product-stock', [ProductStockController::class, 'store'])->middleware('permission:recipes.create')->name('product-stock.store');
        Route::get('/product-stock/{product_stock}/edit', [ProductStockController::class, 'edit'])->middleware('permission:recipes.edit')->name('product-stock.edit');
        Route::put('/product-stock/{product_stock}', [ProductStockController::class, 'update'])->middleware('permission:recipes.edit')->name('product-stock.update');
        Route::patch('/product-stock/{product_stock}', [ProductStockController::class, 'update'])->middleware('permission:recipes.edit');
        Route::delete('/product-stock/{product_stock}', [ProductStockController::class, 'destroy'])->middleware('permission:recipes.delete')->name('product-stock.destroy');

        // Online Ordering Admin Management
        Route::prefix('cafe-admin')->name('cafe.admin.')->group(function () {
            Route::get('/dashboard', [CafeOnlineController::class, 'adminDashboard'])->middleware('permission:online_orders.view')->name('dashboard');
            Route::get('/orders-list', [CafeOnlineController::class, 'adminOrdersIndex'])->middleware('permission:online_orders.view')->name('orders.index');
            Route::get('/online-orders', [CafeOnlineController::class, 'adminOrdersIndex'])->middleware('permission:online_orders.view')->name('orders');
            Route::get('/online-orders/data', [CafeOnlineController::class, 'getOrdersData'])->middleware('permission:online_orders.view')->name('orders.data');
            Route::get('/online-orders/{id}', [CafeOnlineController::class, 'getOrder'])->middleware('permission:online_orders.view')->name('get.order');
            Route::post('/online-orders/{id}/status', [CafeOnlineController::class, 'updateOrderStatus'])->middleware('permission:online_orders.edit')->name('update.status');
            Route::get('/online-orders/{id}/show', [CafeOnlineController::class, 'showOrder'])->middleware('permission:online_orders.view')->name('show.order');
            Route::get('/online-orders/{id}/edit', [CafeOnlineController::class, 'editOrder'])->middleware('permission:online_orders.edit')->name('edit.order');
            Route::put('/online-orders/{id}', [CafeOnlineController::class, 'updateOrder'])->middleware('permission:online_orders.edit')->name('update.order');
            Route::post('/online-orders/{id}/move-to-reports', [CafeOnlineController::class, 'moveToReports'])->middleware('permission:online_orders.edit')->name('move.to.reports');
            Route::post('/online-orders/{id}/cancel', [CafeOnlineController::class, 'cancelOrder'])->middleware('permission:online_orders.delete')->name('cancel.order');
            Route::get('/print-order/{id}', [CafeOnlineController::class, 'printOnlineOrder'])->middleware('permission:online_orders.view|orders.print')->name('print.order');
            Route::get('/kitchen-print/{id}', [CafeOnlineController::class, 'kitchenPrintOnline'])->middleware('permission:online_orders.view|orders.print')->name('kitchen.print');
            Route::get('/kitchen-print-bulk', [CafeOnlineController::class, 'kitchenPrintBulkOnline'])->middleware('permission:online_orders.view|orders.print')->name('kitchen.print.bulk');
            Route::delete('/online-orders/{id}', [CafeOnlineController::class, 'deleteOrder'])->middleware('permission:online_orders.delete')->name('delete.order');
            Route::get('/reports', [CafeOnlineController::class, 'salesReports'])->middleware('permission:online_orders.reports')->name('reports');
            Route::get('/export-report', [CafeOnlineController::class, 'exportReport'])->middleware('permission:online_orders.reports')->name('export.report');
            Route::post('/orders/bulk-status', [CafeOnlineController::class, 'bulkUpdateStatus'])->middleware('permission:online_orders.edit')->name('bulk.status');
            Route::get('/live-orders', [CafeOnlineController::class, 'getLiveOrders'])->middleware('permission:online_orders.view')->name('live.orders');
        });

        // Phase 3: Kitchen Display (KDS), Table Board & Cashier Shifts / Z-Report
        Route::prefix('kds')->name('kds.')->group(function () {
            Route::get('/', [KitchenDisplayController::class, 'index'])->middleware('permission:kds.view|orders.view|orders.print')->name('index');
            Route::post('/pos/{order}/status', [KitchenDisplayController::class, 'updatePosStatus'])->middleware('permission:kds.manage|orders.edit')->name('pos.status');
            Route::post('/online/{onlineOrder}/status', [KitchenDisplayController::class, 'updateOnlineStatus'])->middleware('permission:kds.manage|online_orders.edit')->name('online.status');
        });

        Route::prefix('tables')->name('tables.')->group(function () {
            Route::get('/', [TableBoardController::class, 'index'])->middleware('permission:tables.view|orders.view')->name('index');
            Route::post('/', [TableBoardController::class, 'store'])->middleware('permission:tables.manage')->name('store');
            Route::delete('/{table}', [TableBoardController::class, 'destroy'])->middleware('permission:tables.manage')->name('destroy');
        });

        Route::prefix('shifts')->name('shifts.')->group(function () {
            Route::get('/', [ShiftController::class, 'index'])->middleware('permission:shifts.view|shifts.manage|reports.sales_summary')->name('index');
            Route::post('/open', [ShiftController::class, 'open'])->middleware('permission:shifts.manage')->name('open');
            Route::post('/{shift}/close', [ShiftController::class, 'close'])->middleware('permission:shifts.manage')->name('close');
            Route::get('/{shift}/report', [ShiftController::class, 'report'])->middleware('permission:shifts.view|shifts.manage|reports.sales_summary')->name('report');
        });

        // Phase 4: Profit & Loss (P&L), Customer CRM & Suppliers Ledger
        Route::get('/reports/profit-loss', [PnlController::class, 'index'])
            ->middleware('permission:finance.pnl|reports.sales_summary')
            ->name('reports.pnl');
        Route::get('/reports/profit-loss/export', [PnlController::class, 'exportCsv'])
            ->middleware('permission:finance.export|finance.pnl')
            ->name('reports.pnl.export');

        Route::prefix('waiters')->name('waiters.')->group(function () {
            Route::get('/', [WaiterController::class, 'index'])->middleware('permission:orders.view')->name('index');
            Route::post('/', [WaiterController::class, 'store'])->middleware('permission:orders.edit')->name('store');
            Route::put('/{waiter}', [WaiterController::class, 'update'])->middleware('permission:orders.edit')->name('update');
            Route::delete('/{waiter}', [WaiterController::class, 'destroy'])->middleware('permission:orders.edit')->name('destroy');
        });

        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('/', [CustomerController::class, 'index'])->middleware('permission:customers.view')->name('index');
            Route::post('/', [CustomerController::class, 'store'])->middleware('permission:customers.manage')->name('store');
            Route::post('/sync', [CustomerController::class, 'syncFromOrders'])->middleware('permission:customers.manage')->name('sync');
            Route::post('/orders/{order}/paid', [CustomerController::class, 'markOrderPaid'])->middleware('permission:customers.manage')->name('order.paid');
            Route::get('/{customer}', [CustomerController::class, 'show'])->middleware('permission:customers.view')->name('show');
            Route::put('/{customer}', [CustomerController::class, 'update'])->middleware('permission:customers.manage')->name('update');
            Route::delete('/{customer}', [CustomerController::class, 'destroy'])->middleware('permission:customers.manage')->name('destroy');
        });

        Route::prefix('suppliers')->name('suppliers.')->group(function () {
            Route::get('/', [SupplierLedgerController::class, 'index'])->middleware('permission:suppliers.view')->name('index');
            Route::post('/payments', [SupplierLedgerController::class, 'recordPayment'])->middleware('permission:suppliers.manage')->name('payments.store');
        });

        // Settings (Site Branding, Logos, Favicon, Footer & Contact)
        Route::get('/footer-settings', [FooterSettingController::class, 'index'])->middleware('permission:settings.manage')->name('admin.footer-settings.index');
        Route::post('/footer-settings', [FooterSettingController::class, 'update'])->middleware('permission:settings.manage')->name('admin.footer-settings.update');
        Route::get('/site-settings', [FooterSettingController::class, 'index'])->middleware('permission:settings.manage')->name('admin.site-settings.index');

        // Phase 1: Staff Users, 9-Role Permissions, Activity Logs & DB Backups
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/users', [UserRoleController::class, 'usersIndex'])->middleware('permission:users.view')->name('users.index');
            Route::post('/users', [UserRoleController::class, 'storeUser'])->middleware('permission:users.create')->name('users.store');
            Route::put('/users/{user}', [UserRoleController::class, 'updateUser'])->middleware('permission:users.edit')->name('users.update');
            Route::delete('/users/{user}', [UserRoleController::class, 'destroyUser'])->middleware('permission:users.delete')->name('users.destroy');

            Route::get('/roles', [UserRoleController::class, 'rolesIndex'])->middleware('permission:roles.view')->name('roles.index');
            Route::put('/roles/{role}/permissions', [UserRoleController::class, 'updateRolePermissions'])->middleware('permission:roles.manage')->name('roles.permissions.update');

            Route::get('/settings', [CafeSettingController::class, 'index'])->middleware('permission:settings.manage')->name('settings.index');
            Route::post('/settings', [CafeSettingController::class, 'update'])->middleware('permission:settings.manage')->name('settings.update');

            Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:audit_logs.view')->name('activity-logs.index');

            Route::get('/backups', [BackupController::class, 'index'])->middleware('permission:backups.view')->name('backups.index');
            Route::post('/backups', [BackupController::class, 'store'])->middleware('permission:backups.create')->name('backups.store');
            Route::get('/backups/{filename}/download', [BackupController::class, 'download'])->middleware('permission:backups.create')->name('backups.download');
            Route::post('/backups/{filename}/restore', [BackupController::class, 'restore'])->middleware('permission:backups.restore')->name('backups.restore');
            Route::delete('/backups/{filename}', [BackupController::class, 'destroy'])->middleware('permission:backups.delete')->name('backups.destroy');
        });
    });

    // ============================================
    // LEGACY CLIENT PREFIX ROUTES (kept for backward compatibility)
    // ============================================
    Route::middleware('client')->prefix('client')->name('client.')->group(function () {
        Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [OrderController::class, 'index'])->middleware('permission:orders.view')->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->middleware('permission:orders.create')->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->middleware('permission:orders.create')->name('orders.store');
        Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->middleware('permission:orders.edit')->name('orders.edit');
        Route::put('/orders/{id}', [OrderController::class, 'update'])->middleware('permission:orders.edit')->name('orders.update');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->middleware('permission:orders.view')->name('orders.show');
        Route::get('/orders/{id}/print', [OrderController::class, 'print'])->middleware('permission:orders.print')->name('orders.print');
        Route::get('/orders/{order}/kitchen-print', [OrderController::class, 'kitchenPrint'])->middleware('permission:orders.print')->name('orders.kitchen.print');
        Route::post('/orders/{order}/counter-status', [OrderController::class, 'advanceCounterStatus'])->middleware('permission:orders.edit|orders.print')->name('orders.counter-status');
        Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
    });
});

require __DIR__ . '/auth.php';
