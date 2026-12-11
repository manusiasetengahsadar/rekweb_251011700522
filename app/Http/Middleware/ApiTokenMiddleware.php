<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $validToken = (string) config('services.api.token');
        $incoming   = (string) $request->bearerToken();

        // hash_equals = perbandingan aman (tahan timing attack)
        if ($validToken === '' || $incoming === '' || ! hash_equals($validToken, $incoming)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid or missing API token',
            ], 401);
        }

        return $next($request);
    }
}