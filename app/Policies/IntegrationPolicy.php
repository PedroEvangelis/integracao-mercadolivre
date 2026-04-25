<?php

namespace App\Policies;

use App\Company\Models\Company;
use App\Integration\Models\Integration;

class IntegrationPolicy
{
    public function view(Company $company, Integration $integration): bool
    {
        return $company->id === $integration->company_id;
    }

    public function update(Company $company, Integration $integration): bool
    {
        return $company->id === $integration->company_id;
    }

    public function delete(Company $company, Integration $integration): bool
    {
        return $company->id === $integration->company_id;
    }
}