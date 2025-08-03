<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Route;
use Symfony\Component\HttpFoundation\Response;

class AdminLoginMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth('admin')->check() && ((Route::currentRouteName() != 'admin.login.form' && Route::currentRouteName() != 'admin.login.process'))) {
            return redirect()->route('admin.login.form');
        }

        if (auth('admin')->check() && (Route::currentRouteName() == 'admin.login.form' || Route::currentRouteName() == 'admin.login.process')) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
