<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // If user is authenticated and trying to access home page, redirect to dashboard
        if (Auth::check() && $request->is('home')) {
            return redirect()->route('dashboard');
        }

        // If user is authenticated and trying to access login/register pages, redirect to dashboard
        if (Auth::check() && ($request->is('login') || $request->is('register'))) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
