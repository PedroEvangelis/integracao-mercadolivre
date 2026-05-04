<?php

namespace App\Company\Services;

use App\Company\Models\Company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthService
{
    public function login(string $email, string $password): array
    {
        $company = Company::where('email', $email)->first();

        if (!$company || !Hash::check($password, $company->password)) {
            Log::channel('daily')->warning('Login failed', ['email' => $email]);
            throw new \Exception('Invalid credentials', 401);
        }

        if (!$company->is_admin) {
            Log::channel('daily')->warning('Non-admin login attempt', ['email' => $email]);
            throw new \Exception('Only admins can login via API', 403);
        }

        if (!$company->is_active) {
            Log::channel('daily')->warning('Login attempt on inactive company', ['email' => $email]);
            throw new \Exception('Account is inactive', 403);
        }

        // Generate third_party_token if not exists
        if (!$company->third_party_token) {
            $company->generateThirdPartyToken();
        }

        Log::channel('daily')->info('Admin logged in', ['company_id' => $company->id]);

        return [
            'token' => $company->third_party_token,
            'token_type' => 'third_party_token',
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
                'email' => $company->email,
                'is_admin' => $company->is_admin,
            ],
        ];
    }
}