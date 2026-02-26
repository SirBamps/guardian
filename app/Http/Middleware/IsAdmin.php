<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && $request->user()->role === 'admin') {
            return $next($request);
        }

        // For API requests, return JSON
        if ($request->wantsJson()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // For web requests, redirect to login
        return redirect('/login')->with('error', 'You do not have permission to access this page');
    }
}
