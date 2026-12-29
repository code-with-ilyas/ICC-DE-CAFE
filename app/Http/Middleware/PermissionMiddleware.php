<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request. Supports pipe-separated permissions: permission:a.view|b.view
     */
    public function handle(Request $request, Closure $next, string $permissions): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!($user->is_active ?? true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Your account has been deactivated. Contact an administrator.');
        }

        $required = array_filter(array_map('trim', explode('|', $permissions)));

        if (!$user->hasAnyPermission($required)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to perform this action.',
                ], 403);
            }

            if (!$user->isStaff()) {
                return redirect()->route('cafe.menu')
                    ->with('error', 'You do not have permission to access workspace pages.');
            }

            abort(403, 'Unauthorized. Missing required permission.');
        }

        return $next($request);
    }
}
