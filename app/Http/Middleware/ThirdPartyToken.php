<?php

namespace App\Http\Middleware;

use App\Company\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ThirdPartyToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        Log::channel('daily')->debug('ThirdPartyToken middleware', [
            'token_received' => $token,
            'token_length' => $token ? strlen($token) : 0,
            'headers' => $request->headers->all(),
        ]);

        if (!$token) {
            return response()->json(['message' => 'thirdParty token required'], 401);
        }

        $company = Company::where('third_party_token', $token)->first();

        if (!$company) {
            return response()->json(['message' => 'Invalid thirdParty token'], 401);
        }

        if (!$company->is_active) {
            return response()->json(['message' => 'Company is inactive'], 403);
        }

        $request->merge(['company' => $company]);
        $request->setUserResolver(fn() => $company);

        return $next($request);
    }
}