<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hidden systems (owner decision 2026-12-29): Online Orders admin,
 * Kitchen Display (KDS), Cashier Shifts and Reports are hidden.
 * Links are removed from the UI and direct URLs redirect to the
 * dashboard. No controller, view, table or data is deleted, so
 * removing this middleware from bootstrap/app.php shows them again.
 * The public cafe menu / customer online ordering stays untouched.
 */
class HiddenSystemsMiddleware
{
    /** @var string[] */
    private array $hiddenPrefixes = [
        'cafe-admin',
        'kds',
        'shifts',
        'reports',
        'purchases-report',
        'purchase-reports',
        'client/reports',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $path = trim($request->path(), '/');

        $hidden = false;
        foreach ($this->hiddenPrefixes as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                $hidden = true;
                break;
            }
        }

        // Kitchen print belongs to the hidden Kitchen Display system.
        if (!$hidden && preg_match('#^(client/)?orders/[^/]+/kitchen-print$#', $path)) {
            $hidden = true;
        }

        if ($hidden) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'This section is hidden.'], 404);
            }

            return $request->user()
                ? redirect()->route('dashboard')
                : redirect()->route('home');
        }

        return $next($request);
    }
}
