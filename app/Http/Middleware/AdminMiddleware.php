<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login first.');
        }

        // Check if user is admin (langsung cek role)
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('home')
                ->with('error', 'Access denied. Admin only.');
        }

        return $next($request);
    }
}
