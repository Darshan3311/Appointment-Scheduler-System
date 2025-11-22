<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user_id')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized. Please login.'
                ], 401);
            }
            return redirect('/login')->with('error', 'Please login to continue.');
        }

        if (session('user_role') !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Forbidden. Admin access required.'
                ], 403);
            }
            return redirect('/')->with('error', 'Access denied. Admin privileges required.');
        }

        return $next($request);
    }
}
