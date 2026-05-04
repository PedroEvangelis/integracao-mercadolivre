<?php

namespace App\Company\Services;

use App\Company\Models\Company;
use Illuminate\Support\Facades\Log;

class CompanyService
{
    public function getCompanies(?string $search, int $perPage = 20)
    {
        $query = Company::query()
            ->select(['id', 'name', 'email', 'is_active', 'is_admin', 'created_at', 'updated_at'])
            ->selectRaw('CASE WHEN third_party_token IS NOT NULL AND third_party_token != "" THEN 1 ELSE 0 END as has_token');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function create(array $data): Company
    {
        $data['third_party_token'] = bin2hex(random_bytes(32));
        $data['is_active'] = true;

        Log::channel('daily')->info('Company created', ['email' => $data['email']]);

        return Company::create($data);
    }

    public function update(Company $company, array $data): Company
    {
        $company->update($data);

        Log::channel('daily')->info('Company updated', ['company_id' => $company->id]);

        return $company->fresh();
    }

    public function delete(Company $company): void
    {
        Log::channel('daily')->info('Company deleted', ['company_id' => $company->id]);
        $company->delete();
    }

    public function resetThirdPartyToken(Company $company): Company
    {
        $company->generateThirdPartyToken();

        Log::channel('daily')->info('Third-party token reset', ['company_id' => $company->id]);

        return $company->fresh();
    }

    public function block(Company $company): Company
    {
        $company->update(['is_active' => false]);

        Log::channel('daily')->info('Company blocked', ['company_id' => $company->id]);

        return $company->fresh();
    }

    public function unblock(Company $company): Company
    {
        $company->update(['is_active' => true]);

        Log::channel('daily')->info('Company unblocked', ['company_id' => $company->id]);

        return $company->fresh();
    }

    public function updateMe($user, array $data): Company
    {
        $user->update($data);

        Log::channel('daily')->info('Company profile updated', ['company_id' => $user->id]);

        return $user->fresh();
    }

    public function getPublications(Company $company)
    {
        return $company->vehicles()->with(['publications'])->get()
            ->flatMap->publications;
    }
}