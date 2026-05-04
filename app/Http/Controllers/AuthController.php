<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Company\Models\Company;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $company = Company::where('email', $credentials['email'])->first();

        if (!$company || !Hash::check($credentials['password'], $company->password)) {
            Log::warning('Login failed', ['email' => $credentials['email']]);
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if (!$company->is_active) {
            Log::warning('Login attempt on inactive company', ['email' => $credentials['email']]);
            return response()->json(['message' => 'Account is inactive'], 403);
        }

        $token = $company->createToken('auth-token')->plainTextToken;

        Log::info('Company logged in', ['company_id' => $company->id]);

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
                'email' => $company->email,
                'is_admin' => $company->is_admin,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}