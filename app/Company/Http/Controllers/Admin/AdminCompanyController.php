<?php

namespace App\Company\Http\Controllers\Admin;

use App\Company\Http\Requests\CompanyStoreRequest;
use App\Company\Http\Requests\CompanyUpdateRequest;
use App\Company\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Knuckles\Attributes\Group;
use Knuckles\Attributes\Response;

#[Group('Admin')]
class AdminCompanyController extends Controller
{
    #[Response(['application/json'], 200, '{"data": [...], "current_page": 1, "per_page": 20, "total": 100}')]
    public function index(Request $request): JsonResponse
    {
        $query = Company::query()
            ->select(['id', 'name', 'email', 'is_active', 'is_admin', 'created_at', 'updated_at'])
            ->selectRaw('CASE WHEN third_party_token IS NOT NULL AND third_party_token != "" THEN 1 ELSE 0 END as has_token');

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $companies = $query->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 20);

        return response()->json($companies);
    }

    #[Response(['application/json'], 201, '{"data": {"id": 1, "name": "...", "third_party_token": "..."}, "message": "Company created successfully"}')]
    public function store(CompanyStoreRequest $request): JsonResponse
    {
        $company = Company::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'third_party_token' => bin2hex(random_bytes(32)),
            'is_active' => true,
        ]);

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

        $company->update($data);

        return response()->json([
            'data' => $company->fresh(),
            'message' => 'Company updated successfully',
        ]);
    }

    public function destroy(int $company): JsonResponse
    {
        $company = Company::findOrFail($company);
        $company->delete();

        return response()->json(['message' => 'Company deleted successfully']);
    }

    public function resetThirdPartyToken(int $company): JsonResponse
    {
        $company = Company::findOrFail($company);
        $newToken = $company->generateThirdPartyToken();

        return response()->json([
            'data' => $company->fresh()->makeVisible('third_party_token'),
            'message' => 'Third-party token reset successfully',
        ]);
    }

    public function block(int $company): JsonResponse
    {
        $company = Company::findOrFail($company);
        $company->update(['is_active' => false]);

        return response()->json([
            'data' => $company->fresh(),
            'message' => 'Company blocked successfully',
        ]);
    }

    public function unblock(int $company): JsonResponse
    {
        $company = Company::findOrFail($company);
        $company->update(['is_active' => true]);

        return response()->json([
            'data' => $company->fresh(),
            'message' => 'Company unblocked successfully',
        ]);
    }
}