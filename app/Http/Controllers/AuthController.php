<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Company\Models\Company;
use App\Http\Requests\LoginRequest;
use Knuckles\Attributes\Group;

#[Group('Auth')]
class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $company = Company::where('email', $request->email)->first();

        if (!$company || !$company->password || !Hash::check($request->password, $company->password)) {
            Log::channel('daily')->warning('Login failed - invalid credentials', [
                'email' => $request->email,
                'ip' => $request->ip(),
            ]);
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if (!$company->is_active) {
            Log::channel('daily')->warning('Login failed - company inactive', [
                'company_id' => $company->id,
                'email' => $company->email,
                'ip' => $request->ip(),
            ]);
            return response()->json(['message' => 'Account is inactive'], 403);
        }

        $token = $company->createToken($request->device_name)->plainTextToken;

        Log::channel('daily')->info('Login successful', [
            'company_id' => $company->id,
            'email' => $company->email,
            'device_name' => $request->device_name,
        ]);

        return response()->json([
            'token' => $token,
            'company' => $company,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        Log::channel('daily')->info('Logout successful', [
            'company_id' => $request->user()->id,
        ]);

        return response()->json(['message' => 'Logged out successfully']);
    }
}