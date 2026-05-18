<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
{
    if (!auth()->check()) {
        return redirect('/login');
    }

    $userRole = strtolower(trim(auth()->user()->role ?? ''));

    foreach ($roles as $role) {
        if ($userRole === strtolower(trim($role))) {
            return $next($request);
        }
    }

    abort(403, 'Akses Ditolak');
}
}