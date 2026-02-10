<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if user has admin role (you can customize this logic)
        // For now, we'll check if user email contains 'admin' or has an 'is_admin' field
        $user = Auth::user();
        
        // Option 1: Check by email (temporary solution)
        if (str_contains($user->email, 'admin')) {
            return $next($request);
        }

        // Option 2: Check by user role field (uncomment when you add role system)
        // if ($user->is_admin || $user->role === 'admin') {
        //     return $next($request);
        // }

        // Option 3: Check by roles table relationship (uncomment when you add roles)
        // if ($user->hasRole('admin')) {
        //     return $next($request);
        // }

        // If user is not admin, redirect with error
        abort(403, 'Unauthorized. Admin access required.');
    }
}
