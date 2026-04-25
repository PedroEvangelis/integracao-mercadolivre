<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ThirdPartyOrSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $authType = $request->attributes->get('auth_type');

        if (!in_array($authType, ['thirdParty', 'session'])) {
            return response()->json([
                'message' => 'Token required',
            ], 401);
        }

        return $next($request);
    }
}