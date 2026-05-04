<?php

namespace App\Company\Http\Controllers\Admin;

use App\Company\Http\Requests\CompanyStoreRequest;
use App\Company\Http\Requests\CompanyUpdateRequest;
use App\Company\Models\Company;
use App\Company\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Response;

#[Group('Admin')]
class AdminCompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService
    ) {}

    #[Response(['application/json'], 200, '{"data": [...], "current_page": 1, "per_page": 20, "total": 100}')]
    public function index(Request $request): JsonResponse
    {
        $companies = $this->companyService->getCompanies(
            $request->search,
            $request->per_page ?? 20
        );

        return response()->json($companies);
    }

    #[Response(['application/json'], 201, '{"data": {"id": 1, "name": "...", "third_party_token": "..."}, "message": "Company created successfully"}')]
    public function store(CompanyStoreRequest $request): JsonResponse
    {
        $company = $this->companyService->create($request->validated());

        return response()->json([
            'data' => $company->makeVisible(['password', 'third_party_token']),
            'message' => 'Company created successfully',
        ], 201);
    }

    public function show(int $company): JsonResponse
    {
        $company = Company::with(['integrations', 'vehicles'])->findOrFail($company);

        return response()->json(['data' => $company]);
    }

    public function update(CompanyUpdateRequest $request, int $company): JsonResponse
    {
        $company = Company::findOrFail($company);

        $data = $request->only(['name', 'email', 'is_active']);
        if ($request->has('is_active')) {
            $data['is_active'] = filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN);
        }

        $company = $this->companyService->update($company, $data);

        return response()->json([
            'data' => $company,
            'message' => 'Company updated successfully',
        ]);
    }

    public function destroy(int $company): JsonResponse
    {
        $company = Company::findOrFail($company);
        $this->companyService->delete($company);

        return response()->json(['message' => 'Company deleted successfully']);
    }

    public function resetThirdPartyToken(int $company): JsonResponse
    {
        $company = Company::findOrFail($company);
        $company = $this->companyService->resetThirdPartyToken($company);

        return response()->json([
            'data' => $company->makeVisible('third_party_token'),
            'message' => 'Third-party token reset successfully',
        ]);
    }

    public function block(int $company): JsonResponse
    {
        $company = Company::findOrFail($company);
        $company = $this->companyService->block($company);

        return response()->json([
            'data' => $company,
            'message' => 'Company blocked successfully',
        ]);
    }

    public function unblock(int $company): JsonResponse
    {
        $company = Company::findOrFail($company);
        $company = $this->companyService->unblock($company);

        return response()->json([
            'data' => $company,
            'message' => 'Company unblocked successfully',
        ]);
    }
}