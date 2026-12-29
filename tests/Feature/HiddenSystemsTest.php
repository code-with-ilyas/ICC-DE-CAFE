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
    '/reports',
    '/reports/sales-summary',
    '/reports/profit-loss',
    '/purchase-reports',
    '/orders/1/kitchen-print',
]);

it('lets normal pages through', function () {
    $response = (new HiddenSystemsMiddleware)->handle(
        Request::create('/dashboard'),
        fn () => response('ok')
    );

    expect($response->getContent())->toBe('ok');
});

it('has no hidden system links in sidebar dashboard or orders list', function () {
    $layout = file_get_contents(resource_path('views/layouts/auth.blade.php'));
    $dashboard = file_get_contents(resource_path('views/dashboard.blade.php'));
    $orders = file_get_contents(resource_path('views/orders/index.blade.php'));

    foreach (['cafe.admin.orders', 'kds.index', 'shifts.index', 'reports.sales_summary', 'reports.index', 'reports.pnl'] as $route) {
        expect($layout)->not->toContain($route)
            ->and($dashboard)->not->toContain($route);
    }
    expect($orders)->not->toContain('orders.kitchen.print')
        // kept surfaces
        ->and($layout)->toContain("route('dashboard')")
        ->and($layout)->toContain("route('orders.index')")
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
