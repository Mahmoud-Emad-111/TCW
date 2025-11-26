<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAnyGuard
{
    /**
     * Handle an incoming request.
     *
     * Check if the user is authenticated with any of the specified guards.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Define the guards you want to check
        $guards = ['web', 'admin', 'instructor'];

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // If the user is logged in with any of these guards,
                // set this guard as the default for the current request.
                Auth::shouldUse($guard);
                return $next($request);
            }
        }

        // If the user is not logged in with any of the guards, redirect to login.
        return redirect()->route('login');
    }
}