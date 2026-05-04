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
        ]);

        if (!$token) {
            return response()->json(['message' => 'thirdParty token required'], 401);
        }

        $company = Company::where('third_party_token', $token)->first();

        if (!$company) {
            Log::channel('daily')->warning('Invalid thirdParty token', ['token_prefix' => substr($token, 0, 8)]);
            return response()->json(['message' => 'Invalid thirdParty token'], 401);
        }

        if (!$company->is_active) {
            Log::channel('daily')->warning('Inactive company token used', ['company_id' => $company->id]);
            return response()->json(['message' => 'Company is inactive'], 403);
        }

        // Check if route requires admin
        if ($this->isAdminRoute($request) && !$company->is_admin) {
            Log::channel('daily')->warning('Non-admin access to admin route', [
                'company_id' => $company->id,
                'route' => $request->path(),
            ]);
            return response()->json(['message' => 'Admin access required'], 403);
        }

        $request->merge(['company' => $company]);
        $request->setUserResolver(fn() => $company);

        return $next($request);
    }

    private function isAdminRoute(Request $request): bool
    {
        return str_starts_with($request->path(), 'api/admin');
    }
}