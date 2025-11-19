<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{

    public function handle($request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if user has the role
        if (!Auth::user()->roles()->where('name', $role)->exists()) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
