<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Check if user has admin or staff role
        if (!auth()->user()->isStaffOrAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Access restricted to hotel staff and administrators.');
        }

        return $next($request);
    }
}
