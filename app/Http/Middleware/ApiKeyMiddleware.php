<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('X-API-KEY') !== 'POSYANDU123') {
            return response()->json([
                'message' => 'Invalid API Key'
            ], 401);
        }

        return $next($request);
    }
}