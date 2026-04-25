<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ThirdPartyOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $authType = $request->attributes->get('auth_type');

        if ($authType !== 'thirdParty') {
            return response()->json([
                'message' => 'This endpoint is only accessible via thirdParty token',
            ], 403);
        }

        return $next($request);
    }
}
