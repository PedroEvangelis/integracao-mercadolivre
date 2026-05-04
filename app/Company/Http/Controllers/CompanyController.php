<?php

namespace App\Company\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Company\Http\Requests\CompanyUpdateRequest;
use App\Company\Services\CompanyService;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Response;

#[Group('Companies')]
class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService
    ) {}

    #[Response(['application/json'], 200, '{"data": {...}}')]
    public function me(Request $request)
    {
        return response()->json([
            'data' => $request->user(),
        ]);
    }

    public function updateMe(CompanyUpdateRequest $request)
    {
        $company = $this->companyService->updateMe(
            $request->user(),
            $request->only(['name', 'email'])
        );

        return response()->json([
            'data' => $company,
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