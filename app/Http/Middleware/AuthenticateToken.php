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

    $company = null;
    $isThirdParty = false;

    // 1. Try thirdParty token (fixed token)
    $company = Company::where("third_party_token", $token)->first();
    if ($company) {
      $isThirdParty = true;
    }

    // 2. If not found, try sanctum token (format: ID|secret)
    if (!$company && $token) {
      $parts = explode("|", $token);
      if (count($parts) === 2) {
        $tokenId = $parts[0];
        $tokenSecret = $parts[1];

        // Hash the secret for DB comparison
        $hashed = hash("sha256", $tokenSecret);

        $tokenModel = \Laravel\Sanctum\PersonalAccessToken::where(
          "token",
          $hashed,
        )->first();
        if ($tokenModel) {
          $company = $tokenModel->tokenable;
        }
      }
    }

    if (!$company) {
      return response()->json(["message" => "Invalid token"], 401);
    }

    if (!$company->is_active) {
      return response()->json(["message" => "Company is inactive"], 403);
    }

    $request->merge(["company" => $company]);
    $request->setUserResolver(fn() => $company);
    $request->attributes->set(
      "auth_type",
      $isThirdParty ? "thirdParty" : "session",
    );

    return $next($request);
  }
}
