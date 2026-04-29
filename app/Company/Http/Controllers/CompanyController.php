<?php

namespace App\Company\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Company\Http\Requests\CompanyUpdateRequest;
use Knuckles\Attributes\Group;
use Knuckles\Attributes\Response;

#[Group('Companies')]
class CompanyController extends Controller
{
    #[Response(['application/json'], 200, '{"data": {...}}')]
    public function me(Request $request)
    {
        return response()->json([
            'data' => $request->user(),
        ]);
    }

    public function updateMe(CompanyUpdateRequest $request)
    {
        $company = $request->user();

        $data = $request->only(['name', 'email']);
        $company->update($data);

        return response()->json([
            'data' => $company->fresh(),
            'message' => 'Profile updated successfully',
        ]);
    }

    public function publications(Request $request, int $company)
    {
        $company = \App\Company\Models\Company::with(['vehicles.publications'])->findOrFail($company);

        if ($company->id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'data' => $company->vehicles->flatMap->publications,
        ]);
    }
}