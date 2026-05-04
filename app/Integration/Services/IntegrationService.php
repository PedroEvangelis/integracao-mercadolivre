<?php

namespace App\Integration\Services;

use App\Company\Models\Company;
use App\Integration\Models\Integration;
use Illuminate\Support\Facades\Log;

class IntegrationService
{
    public function __construct(
        private OAuthService $oauthService
    ) {}

    public function getIntegrations($user)
    {
        return $user->integrations()->paginate(20);
    }

    public function getAuthUrl(Company $company, string $provider): array
    {
        $integration = Integration::firstOrCreate(
            [
                'company_id' => $company->id,
                'provider' => $provider,
            ],
            ['is_active' => false]
        );

        $url = $this->oauthService->getAuthorizationUrl($integration);

        Log::channel('daily')->info('OAuth auth URL generated', [
            'company_id' => $company->id,
            'provider' => $provider,
            'integration_id' => $integration->id,
        ]);

        return [
            'integration' => $integration,
            'url' => $url,
        ];
    }

    public function handleCallback(Integration $integration, string $code, string $state): void
    {
        $this->oauthService->handleCallback($integration, $code, $state);

        Log::channel('daily')->info('OAuth callback processed', [
            'integration_id' => $integration->id,
            'provider' => $integration->provider,
        ]);
    }

    public function update(Integration $integration, array $data, Company $company): Integration
    {
        if ($integration->company_id !== $company->id) {
            Log::channel('daily')->warning('Unauthorized integration update attempt', [
                'company_id' => $company->id,
                'integration_id' => $integration->id,
            ]);
            throw new \Exception('Unauthorized', 403);
        }

        if (isset($data['is_active'])) {
            $integration->update([
                'is_active' => filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN),
            ]);
        }

        Log::channel('daily')->info('Integration updated', [
            'integration_id' => $integration->id,
            'company_id' => $company->id,
        ]);

        return $integration->fresh();
    }

    public function delete(Integration $integration, Company $company): void
    {
        if ($integration->company_id !== $company->id) {
            Log::channel('daily')->warning('Unauthorized integration delete attempt', [
                'company_id' => $company->id,
                'integration_id' => $integration->id,
            ]);
            throw new \Exception('Unauthorized', 403);
        }

        Log::channel('daily')->info('Integration deleted', [
            'integration_id' => $integration->id,
            'company_id' => $company->id,
        ]);

        $integration->delete();
    }
}