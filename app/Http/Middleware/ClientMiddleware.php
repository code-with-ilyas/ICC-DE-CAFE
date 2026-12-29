<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ClientMiddleware
{
    /**
     * Allow any active staff role (all 9 roles) and block customers or inactive users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !($user->is_active ?? true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Your account is inactive.');
        }

        if (!$user || !$user->isStaff()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Staff access required.',
                ], 403);
            }

            if ($user && !$user->isStaff()) {
                return redirect()->route('cafe.menu')
                    ->with('error', 'You do not have permission to access staff pages.');
            }

            abort(403, 'Unauthorized. Staff access required.');
        }

        return $next($request);
    }
}
