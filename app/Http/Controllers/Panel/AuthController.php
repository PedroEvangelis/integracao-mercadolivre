<?php

namespace App\Http\Controllers\Panel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Company\Models\Company;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $company = Company::where('email', $request->email)->first();

        if (!$company || !$company->password || !Hash::check($request->password, $company->password)) {
            Log::channel('daily')->warning('Login failed - invalid credentials', [
                'email' => $request->email,
                'ip' => $request->ip(),
            ]);
            return back()->withErrors(['email' => 'Credenciais invalidas']);
        }

        if (!$company->is_active) {
            Log::channel('daily')->warning('Login failed - company inactive', [
                'company_id' => $company->id,
                'email' => $company->email,
                'ip' => $request->ip(),
            ]);
            return back()->withErrors(['email' => 'Conta inativa']);
        }

        Log::channel('daily')->info('Login successful', [
            'company_id' => $company->id,
            'email' => $company->email,
        ]);

        auth('company')->login($company);

        return redirect('/panel/dashboard');
    }

    public function logout(Request $request)
    {
        $company = $request->user();
        if ($company) {
            Log::channel('daily')->info('Logout', [
                'company_id' => $company->id,
            ]);
        }

        auth('company')->logout();

        return redirect('/panel/login');
    }
}