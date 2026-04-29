<?php

namespace App\Http\Middleware;

use App\Company\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(["message" => "Token required"], 401);
        }

        $company = Company::where("third_party_token", $token)->first();

        if (!$company) {
            return response()->json(["message" => "Invalid token"], 401);
        }

        if (!$company->is_active) {
            return response()->json(["message" => "Company is inactive"], 403);
        }

        $request->merge(["company" => $company]);
        $request->setUserResolver(fn() => $company);

        return $next($request);
    }
}
