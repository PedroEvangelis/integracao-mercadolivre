<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SessionOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $authType = $request->attributes->get('auth_type');

        if ($authType !== 'session') {
            return response()->json([
                'message' => 'This endpoint is only accessible via session token',
            ], 403);
        }

        return $next($request);
    }
}