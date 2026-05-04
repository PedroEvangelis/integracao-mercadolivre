<?php

namespace Tests\Unit\Services;

use App\Company\Models\Company;
use App\Integration\Models\Integration;
use App\Integration\Services\IntegrationService;
use App\Integration\Services\OAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IntegrationServiceTest extends TestCase
{
    use RefreshDatabase;

    private IntegrationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $oauthService = $this->createMock(OAuthService::class);
        $this->service = new IntegrationService($oauthService);
    }

    public function test_get_integrations_returns_user_integrations(): void
    {
        $company = Company::create([
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
        ]);

        $result = $this->service->getIntegrations($company);

        $this->assertEquals(1, $result->count());
    }

    public function test_get_auth_url_creates_new_integration(): void
    {
        $company = Company::create([
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $result = $this->service->getAuthUrl($company, 'ml');

        $this->assertNotNull($result['integration']);
        $this->assertNotNull($result['url']);
    }

    public function test_get_auth_url_returns_existing_integration(): void
    {
        $company = Company::create([
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => false,
        ]);

        $result = $this->service->getAuthUrl($company, 'ml');

        $this->assertEquals(1, Integration::where('company_id', $company->id)->count());
    }

    public function test_update_integration_updates_is_active(): void
    {
        $company = Company::create([
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => false,
        ]);

        $updated = $this->service->update($integration, ['is_active' => true], $company);

        $this->assertTrue($updated->is_active);
    }

    public function test_update_integration_fails_for_wrong_owner(): void
    {
        $company1 = Company::create([
            'name' => 'Company 1',
            'email' => 'company1@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $company2 = Company::create([
            'name' => 'Company 2',
            'email' => 'company2@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $integration = Integration::create([
            'company_id' => $company1->id,
            'provider' => 'ml',
            'is_active' => true,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Unauthorized');
        $this->expectExceptionCode(403);

        $this->service->update($integration, ['is_active' => false], $company2);
    }

    public function test_delete_integration_removes_from_database(): void
    {
        $company = Company::create([
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
        ]);

        $this->service->delete($integration, $company);

        $this->assertNull(Integration::find($integration->id));
    }

    public function test_delete_integration_fails_for_wrong_owner(): void
    {
        $company1 = Company::create([
            'name' => 'Company 1',
            'email' => 'company1@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $company2 = Company::create([
            'name' => 'Company 2',
            'email' => 'company2@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $integration = Integration::create([
            'company_id' => $company1->id,
            'provider' => 'ml',
            'is_active' => true,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Unauthorized');
        $this->expectExceptionCode(403);

        $this->service->delete($integration, $company2);
    }
}