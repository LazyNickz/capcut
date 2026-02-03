<?php

namespace App\Http\Middleware;

use App\Enums\AdminRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $admin = auth()->guard('admin')->user();

        if (!$admin) {
            return redirect()->route('login');
        }

        if (!$admin->is_active) {
            auth()->guard('admin')->logout();
            return redirect()->route('login')->with('error', 'Your account has been deactivated.');
        }

        // If no roles specified, allow any authenticated admin
        if (empty($roles)) {
            return $next($request);
        }

        // Check if admin has one of the required roles
        foreach ($roles as $role) {
            if ($admin->role->value === $role) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized action.');
    }
}
