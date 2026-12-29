<?php

namespace Tests\Feature;

use Tests\TestCase;

class HiddenSystemsTest extends TestCase
{
    public function test_reports_and_kitchen_links_are_hidden_but_code_is_preserved(): void
    {
        $layout = file_get_contents(resource_path('views/layouts/auth.blade.php'));
        $orders = file_get_contents(resource_path('views/orders/index.blade.php'));
        $routes = file_get_contents(base_path('routes/web.php'));

        // Sidebar: no Reports / Sales Summary links for admin or client.
        $this->assertStringNotContainsString("route('reports.index')", $layout);
        $this->assertStringNotContainsString("route('reports.sales_summary')", $layout);
        $this->assertStringNotContainsString('>Reports<', $layout);

        // Orders list: Kitchen (KP) button hidden, normal Print stays.
        $this->assertStringNotContainsString("route('orders.kitchen.print'", $orders);
        $this->assertStringContainsString("route('orders.print'", $orders);

        // Direct access redirects instead of opening the hidden pages.
        $this->assertStringContainsString("'/reports', fn() => redirect()->route('dashboard')", $routes);
        $this->assertStringContainsString("'/reports/sales-summary', fn() => redirect()->route('dashboard')", $routes);
        $this->assertStringContainsString("kitchen-print', fn() => redirect()->route('orders.index')", $routes);

        // Nothing deleted: controllers/views for the hidden systems still exist.
        $this->assertFileExists(app_path('Http/Controllers/ReportController.php'));
        $this->assertFileExists(resource_path('views/reports/index.blade.php'));
        $this->assertFileExists(resource_path('views/orders/kitchen_print.blade.php'));
    }
}
