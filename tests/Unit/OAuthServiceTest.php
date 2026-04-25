<?php

namespace Tests\Unit;

use App\Integration\Models\Integration;
use App\Integration\Services\OAuthService;
use App\Company\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;
use Mockery;

class OAuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private OAuthService $service;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.mercado_livre', [
            'client_id' => 'test_ml_client_id',
            'client_secret' => 'test_ml_client_secret',
            'redirect_uri' => 'http://localhost/callback',
        ]);

        Config::set('services.olx', [
            'client_id' => 'test_olx_client_id',
            'client_secret' => 'test_olx_client_secret',
            'redirect_uri' => 'http://localhost/callback',
        ]);

        $this->service = new OAuthService();
    }

    public function test_get_authorization_url_for_mercado_libre(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@example.com',
            'api_token' => 'token123',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => false,
            'access_token' => null,
        ]);

$url = $this->service->getAuthorizationUrl($integration);

        $this->assertStringStartsWith('https://auth.mercadolivre.com.br/authorization?', $url);
        $this->assertStringContainsString('client_id=test_ml_client_id', $url);
        $this->assertStringContainsString('response_type=code', $url);
        $this->assertStringContainsString('state=' . $integration->id, $url);
    }

    public function test_get_authorization_url_for_olx(): void
    {
        Config::set('services.olx.client_id', 'test_olx_client_id');

        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test2@example.com',
            'api_token' => 'token456',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'olx',
            'is_active' => false,
            'access_token' => null,
        ]);

        $url = $this->service->getAuthorizationUrl($integration);

        $this->assertStringStartsWith('https://auth.olx.com.br/oauth?', $url);
        $this->assertStringContainsString('client_id=test_olx_client_id', $url);
    }

    public function test_handle_callback_validates_state(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid state parameter');

        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test4@example.com',
            'api_token' => 'tokenabc',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => false,
            'access_token' => null,
        ]);

        $this->service->handleCallback($integration, 'auth_code_123', 'wrong_state');
    }

    public function test_refresh_token_returns_false_when_no_refresh_token(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test6@example.com',
            'api_token' => 'tokenghi',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
            'refresh_token' => null,
            'access_token' => 'some_token',
        ]);

        $result = $this->service->refreshToken($integration);

        $this->assertFalse($result);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}