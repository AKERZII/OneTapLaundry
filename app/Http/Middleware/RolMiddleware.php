<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RolMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('login');
        }

        $user = Auth::guard('admin')->user();

        foreach ($roles as $rol) {
            if ($rol === 'master' && $user->esMaster()) {
                return $next($request);
            }
            if ($rol === 'base' && $user->esBase()) {
                return $next($request);
            }
        }

        abort(403, 'No tienes permisos para acceder a esta página.');
    }
}