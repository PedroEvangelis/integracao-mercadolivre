<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function share(Request $request): array
    {
        $company = $request->user();

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $company ? [
                    'id' => $company->id,
                    'name' => $company->name,
                    'email' => $company->email,
                    'is_admin' => $company->is_admin,
                    'third_party_token' => $company->third_party_token,
                ] : null,
            ],
        ]);
    }
}