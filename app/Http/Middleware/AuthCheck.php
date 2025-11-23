<?php

namespace App\Http\Middleware;

use Closure;

class AuthCheck
{
    public function handle($request, Closure $next)
    {
        if (!session()->has('user_id')) {
            return redirect('/')->with('error', 'Please login first');
        }

        return $next($request);
    }
}
