<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request and enforce Role-Based Access Control (RBAC).
     *
     * @param  string  ...$roles  Allowed roles (e.g., admin, employee, customer)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Please sign in to access that page.']);
        }

        $userRole = Auth::user()->role;

        if (!in_array($userRole, $roles, true)) {
            abort(403, 'Access denied. Your account role (' . strtoupper($userRole) . ') does not have permission to view this page.');
        }

        return $next($request);
    }
}
