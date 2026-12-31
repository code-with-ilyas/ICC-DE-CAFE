<?php

use App\Http\Middleware\HiddenSystemsMiddleware;
use Illuminate\Http\Request;

it('redirects hidden system urls away instead of opening them', function (string $path) {
    $response = (new HiddenSystemsMiddleware)->handle(
        Request::create($path),
        fn () => response('should not reach')
    );

    expect($response->getStatusCode())->toBe(302)
        ->and($response->headers->get('Location'))->not->toContain(trim($path, '/'));
})->with([
    '/cafe-admin/online-orders',
    '/kds',
    '/shifts',
]);

it('lets normal pages through', function () {
    $response = (new HiddenSystemsMiddleware)->handle(
        Request::create('/dashboard'),
        fn () => response('ok')
    );

    expect($response->getContent())->toBe('ok');
});

it('lets reports urls through again', function (string $path) {
    $response = (new HiddenSystemsMiddleware)->handle(
        Request::create($path),
        fn () => response('ok')
    );

    expect($response->getContent())->toBe('ok');
})->with([
    '/reports',
    '/reports/sales-summary',
    '/reports/profit-loss',
    '/purchase-reports',
]);

it('has no hidden system links in sidebar dashboard or orders list', function () {
    $layout = file_get_contents(resource_path('views/layouts/auth.blade.php'));
    $dashboard = file_get_contents(resource_path('views/dashboard.blade.php'));
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));

    foreach (['cafe.admin.orders', 'kds.index', 'shifts.index'] as $route) {
        expect($layout)->not->toContain($route)
            ->and($dashboard)->not->toContain($route);
    }
    // KP kitchen parchi button is back on orders list (owner decision),
    // while the Kitchen Display page itself stays hidden above.
    expect($orders)->toContain('orders.kitchen.print')
        // kept surfaces
        ->and($layout)->toContain("route('dashboard')")
        ->and($layout)->toContain("route('orders.index')")
        ->and($layout)->toContain("route('reports.sales_summary')")
        ->and($orders)->toContain("route('orders.print'");
});

it('preserves hidden system code and data files', function () {
    foreach ([
        app_path('Http/Controllers/CafeOnlineController.php'),
        app_path('Http/Controllers/KitchenDisplayController.php'),
        app_path('Http/Controllers/ShiftController.php'),
        app_path('Http/Controllers/ReportController.php'),
        resource_path('views/kds/index.blade.php'),
        resource_path('views/shifts/index.blade.php'),
        resource_path('views/reports/index.blade.php'),
    ] as $file) {
        expect(file_exists($file))->toBeTrue();
    }
});


it('lets the KP kitchen parchi print through', function () {
    foreach (['/orders/1/kitchen-print', '/client/orders/1/kitchen-print'] as $path) {
        $response = (new HiddenSystemsMiddleware)->handle(
            Request::create($path),
            fn () => response('ok')
        );
        expect($response->getContent())->toBe('ok');
    }
});

it('orders index is Design 2 with small search S.No and KP button', function () {
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));

    expect($orders)->toContain("@section('pos_full_width', '1')") // no sidebar
        ->and($orders)->toContain('Today Orders')
        ->and($orders)->toContain('max-width:280px') // small search option
        ->and($orders)->toContain('<th>S.No</th>')
        ->and($orders)->toContain('firstItem()')
        ->and($orders)->toContain('>KP Print</button>')
        ->and($orders)->toContain('data-live-filter')
        ->and($orders)->not->toContain('fa-search'); // no Filter button
});


it('orders index has Cancel to dashboard, filters in one box, no grand/showing footer', function () {
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));

    expect($orders)->toContain('oi-cancel')
        ->and($orders)->toContain(">Cancel</a>")
        ->and($orders)->toContain("route('dashboard')")
        // Live Search / Waiter / Print Status / Reset inside the one box area
        ->and($orders)->toContain('oi-box')
        ->and(strpos($orders, 'oi-box'))->toBeLessThan(strpos($orders, 'oi-filters'))
        ->and($orders)->toContain('Live Search')
        ->and($orders)->toContain('Print Status')
        ->and($orders)->toContain('>Reset</a>')
        // footer Grand Total + Showing removed, pagination kept
        ->and($orders)->not->toContain('oi-grand')
        ->and($orders)->not->toContain('oi-showing')
        ->and($orders)->not->toContain('Showing {{')
        ->and($orders)->toContain('oi-pagination');
});


it('orders index has no header texts or top pill navigation', function () {
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));

    expect($orders)->not->toContain('DARK SLATE YELLOW')
        ->and($orders)->not->toContain('oi-brand')
        ->and($orders)->not->toContain('oi-pill')
        ->and($orders)->not->toContain('oiNav')
        ->and($orders)->not->toContain("'POS Sale'")
        // kept: title, Cancel/Add Order, filters box, S.No, KP
        ->and($orders)->toContain('Orders List')
        ->and($orders)->toContain('oi-cancel')
        ->and($orders)->toContain('+ Add Order')
        ->and($orders)->toContain('oi-box')
        ->and($orders)->toContain('<th>S.No</th>')
        ->and($orders)->not->toContain('>KP</a>');
});

it('orders index stats and filters are one single line Design 1 bar', function () {
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));

    // one single line: box, stats and filters all nowrap flex on desktop
    expect($orders)->toContain('.oi-box{display:flex;align-items:center;gap:18px;flex-wrap:nowrap')
        ->and($orders)->toContain('.oi-stats{display:flex;align-items:center')
        ->and($orders)->toContain('.oi-filters{display:flex;align-items:center;gap:12px;flex-wrap:nowrap')
        // 4 stats then search / waiter / print status / reset, in order
        ->and(strpos($orders, 'Today Orders'))->toBeLessThan(strpos($orders, 'Unprinted'))
        ->and(strpos($orders, 'Grand Total'))->toBeLessThan(strpos($orders, 'oiSearch'))
        ->and(strpos($orders, 'oiSearch'))->toBeLessThan(strpos($orders, 'oiWaiter'))
        ->and(strpos($orders, 'oiWaiter'))->toBeLessThan(strpos($orders, 'oiStatus'))
        ->and(strpos($orders, 'oiStatus'))->toBeLessThan(strpos($orders, '>Reset</a>'))
        // kept: small live search, S.No, KP, Cancel/Add Order, no header/pills
        ->and($orders)->toContain('max-width:280px')
        ->and($orders)->toContain('data-live-filter')
        ->and($orders)->toContain('<th>S.No</th>')
        ->and($orders)->not->toContain('>KP</a>')
        ->and($orders)->not->toContain('oi-pill');
});

it('orders index has counter manual status Design 1 tabs and one next button', function () {
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));
    $controller = file_get_contents(app_path('Http/Controllers/OrderController.php'));
    $routes = file_get_contents(base_path('routes/web.php'));

    // tabs with counts
    expect($orders)->toContain('oi-tabs')
        ->and($orders)->toContain("'all' => 'All Orders'")
        ->and($orders)->toContain("'kitchen' => 'Kitchen'")
        ->and($orders)->toContain("'ready' => 'Ready'")
        ->and($orders)->toContain("'running' => 'Table Running'")
        ->and($orders)->toContain("'closed' => 'Closed'")
        ->and($orders)->toContain('tabCounts')
        // status + one next button flow
        ->and($orders)->toContain('<th>Status</th><th>Next Step</th>')
        ->and($orders)->toContain('>KP Print</button>')
        ->and($orders)->toContain('>Ready / Served</button>')
        ->and($orders)->toContain('>Paid / Close</button>')
        ->and($orders)->toContain('orders.counter-status')
        // kept: one-line bar, small search, S.No, KP/Edit/trash, Cancel
        ->and($orders)->toContain('max-width:280px')
        ->and($orders)->toContain('<th>S.No</th>')
        ->and($orders)->not->toContain('>KP</a>')
        ->and($orders)->toContain('oi-cancel')
        ->and($orders)->not->toContain('oi-pill')
        // backend flow on existing kitchen_status, no kitchen screen
        ->and($controller)->toContain('advanceCounterStatus')
        ->and($controller)->toContain("'kitchen_status' => 'preparing'")
        ->and($controller)->toContain("'kitchen_status' => 'served'")
        ->and($controller)->toContain("'kitchen_status' => 'closed'")
        ->and($controller)->toContain("'payment_status' => 'paid'")
        ->and($routes)->toContain("name('orders.counter-status')");
});

it('maps existing kitchen status to counter status', function () {
    expect((new \App\Models\Order(['kitchen_status' => 'pending']))->counterStatus())->toBe('new')
        ->and((new \App\Models\Order(['kitchen_status' => null]))->counterStatus())->toBe('new')
        ->and((new \App\Models\Order(['kitchen_status' => 'preparing']))->counterStatus())->toBe('kitchen')
        ->and((new \App\Models\Order(['kitchen_status' => 'ready']))->counterStatus())->toBe('ready')
        ->and((new \App\Models\Order(['kitchen_status' => 'served']))->counterStatus())->toBe('ready')
        ->and((new \App\Models\Order(['kitchen_status' => 'closed']))->counterStatus())->toBe('closed');
});


it('orders print is one page with single KP button no new tab', function () {
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));
    $kp = file_get_contents(resource_path('views/orders/kitchen_print.blade.php'));
    $receipt = file_get_contents(resource_path('views/orders/print.blade.php'));

    // duplicate mini KP removed, only KP Print next button, no new tab anywhere
    expect($orders)->not->toContain('>KP</a>')
        ->and($orders)->toContain('>KP Print</button>')
        ->and($orders)->not->toContain('target="_blank"')
        ->and($orders)->not->toContain('>Receipt</a>')
        // direct print dialog same page, after print/cancel back to Orders
        ->and($kp)->toContain('window.onafterprint')
        ->and($kp)->toContain("route('orders.index')")
        ->and($kp)->not->toContain('window.opener')
        ->and($kp)->not->toContain('window.close')
        ->and($receipt)->toContain('window.onafterprint')
        ->and($receipt)->toContain("route('orders.index')")
        ->and($receipt)->not->toContain('window.opener')
        ->and($receipt)->not->toContain('window.close');
});


it('paid close prints receipt first then closes, receipt button removed', function () {
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));
    $receipt = file_get_contents(resource_path('views/orders/print.blade.php'));
    $controller = file_get_contents(app_path('Http/Controllers/OrderController.php'));

    // alag Receipt button nahi, Closed mein sirf chhota reprint icon
    expect($orders)->not->toContain('>Receipt</a>')
        ->and($orders)->toContain('Reprint receipt')
        ->and($orders)->toContain('oi-mini-print')
        ->and($orders)->toContain('>Paid / Close</button>')
        ->and($orders)->not->toContain('target="_blank"')
        // Paid / Close pehle receipt print par jata hai, close print ke baad
        ->and($controller)->toContain("session(['close_after_print_order' => \$order->id])")
        ->and($controller)->toContain("redirect()->route('orders.print', \$order)")
        ->and($controller)->toContain("boolean('close_after_print')")
        ->and($controller)->toContain("'kitchen_status' => 'closed'")
        ->and($controller)->toContain("'payment_status' => 'paid'")
        // print same page, afterprint par close form submit / Orders wapas
        ->and($receipt)->toContain('closeAfterPrintForm')
        ->and($receipt)->toContain('close_after_print')
        ->and($receipt)->toContain('window.onafterprint')
        ->and($receipt)->toContain("route('orders.index')")
        ->and($receipt)->not->toContain('window.opener')
        ->and($receipt)->not->toContain('window.close');
});


it('paid close removes order from all orders only, closed and hisaab keep it', function () {
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));
    $controller = file_get_contents(app_path('Http/Controllers/OrderController.php'));

    // All Orders mein sirf chalnay walay orders — Paid/Close ke baad order
    // sirf All Orders table se remove, Closed tab/hisaab mein waisa hi rahe
    expect($controller)->toContain("\$status = \$request->input('status', 'all')")
        ->and($controller)->not->toContain("\$tab === 'all' ? 'unprinted'")
        ->and($controller)->toContain("if (\$tab === 'all')")
        ->and($controller)->toContain("->orWhere('kitchen_status', '!=', 'closed')")
        // Closed tab apne filter se closed orders dikhata rahe
        ->and($controller)->toContain("} elseif (\$tab === 'closed') {")
        ->and($controller)->toContain("\$query->where('kitchen_status', 'closed')")
        // tab badalne par purana print filter reset, order gayab na ho
        ->and($orders)->toContain("request()->except(['tab', 'page', 'status'])")
        ->and($orders)->toContain("(\$status ?? 'all') === 'all'")
        // Paid / Close parchi ke baad paisay jama: printed + paid, Grand Total hisaab mein
        ->and($controller)->toContain("'payment_status' => 'paid'")
        ->and($controller)->toContain("'printed' => true")
        ->and($controller)->toContain("'grand_total' => (clone \$statsBase)->sum('total_amount')")
        ->and($controller)->toContain("'printed' => (clone \$statsBase)->where('printed', true)->count()");
});


it('daily tables reset at 1am business day change, baaki logic same', function () {
    // Raat 12:30 baje: abhi pichla business day (subah 1 baje se raat 1 baje tak)
    [$start, $end] = \App\Models\Order::businessDayRange(1, '2026-12-30 00:30:00');
    expect($start->format('Y-m-d H:i'))->toBe('2026-12-29 01:00')
        ->and($end->format('Y-m-d H:i'))->toBe('2026-12-30 01:00');

    // Raat 1 baje: naya din, tables/stats reset
    [$start, $end] = \App\Models\Order::businessDayRange(1, '2026-12-30 01:00:00');
    expect($start->format('Y-m-d H:i'))->toBe('2026-12-30 01:00')
        ->and($end->format('Y-m-d H:i'))->toBe('2026-12-31 01:00');

    // Din ke time bhi wohi business day
    [$start] = \App\Models\Order::businessDayRange(1, '2026-12-30 20:00:00');
    expect($start->format('Y-m-d H:i'))->toBe('2026-12-30 01:00');

    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));
    $controller = file_get_contents(app_path('Http/Controllers/OrderController.php'));
    $model = file_get_contents(app_path('Models/Order.php'));

    // tabs + stats daily business day se hi atay hain, khula page 1 baje refresh
    expect($controller)->toContain('Order::getBusinessDayOrders()')
        ->and($controller)->toContain('businessDayEndsAt')
        ->and($orders)->toContain('businessDayEndsAt')
        ->and($orders)->toContain('window.location.reload()')
        ->and($model)->toContain("CafeSetting::get('business_day_cutoff_hour', 1)")
        ->and($model)->toContain("now('Asia/Karachi')")
        // baaki logic same: Paid/Close All se remove, Closed/hisaab mein rahe
        ->and($controller)->toContain("->orWhere('kitchen_status', '!=', 'closed')")
        ->and($controller)->toContain("'grand_total' => (clone \$statsBase)->sum('total_amount')");
});
