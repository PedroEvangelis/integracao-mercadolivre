<?php

namespace Tests\Unit;

use App\Http\Middleware\AuthenticateToken;
use App\Company\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\PersonalAccessToken;

class AuthenticateTokenMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_token_returns_401(): void
    {
        $request = Request::create('/api/test', 'GET');

        $middleware = new AuthenticateToken();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(401, $response->getStatusCode());
        $this->assertStringContainsString('Token required', $response->getContent());
    }

    public function test_invalid_token_returns_401(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->headers->set('Authorization', 'Bearer invalid_token');

        $middleware = new AuthenticateToken();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(401, $response->getStatusCode());
        $this->assertStringContainsString('Invalid token', $response->getContent());
    }

    public function test_third_party_token_authenticates(): void
    {
        $company = Company::create([
            'name' => 'ThirdParty Company',
            'email' => 'tp@example.com',
            'api_token' => 'token123',
            'third_party_token' => 'tp_secret_token_12345',
            'is_active' => true,
        ]);

        $request = Request::create('/api/test', 'GET');
        $request->headers->set('Authorization', 'Bearer tp_secret_token_12345');

        $middleware = new AuthenticateToken();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('thirdParty', $request->attributes->get('auth_type'));
    }

    public function test_sanctum_token_authenticates(): void
    {
        $company = Company::create([
            'name' => 'Sanctum Company',
            'email' => 'sanctum@example.com',
            'api_token' => 'token456',
            'is_active' => true,
        ]);

        $plainToken = 'test-token-secret';
        $tokenModel = $company->createToken($plainToken, ['read'])->accessToken;
        $tokenId = $tokenModel->id;

        $hashedToken = hash('sha256', $plainToken);

        \Laravel\Sanctum\PersonalAccessToken::where('id', $tokenId)->update(['token' => $hashedToken]);

        $bearerToken = "{$tokenId}|{$plainToken}";

        $request = Request::create('/api/test', 'GET');
        $request->headers->set('Authorization', "Bearer {$bearerToken}");

        $middleware = new AuthenticateToken();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('session', $request->attributes->get('auth_type'));
    }

    public function test_inactive_company_returns_403(): void
    {
        $company = Company::create([
            'name' => 'Inactive Company',
            'email' => 'inactive@example.com',
            'api_token' => 'token789',
            'third_party_token' => 'tp_inactive_token',
            'is_active' => false,
        ]);

        $request = Request::create('/api/test', 'GET');
        $request->headers->set('Authorization', 'Bearer tp_inactive_token');

        $middleware = new AuthenticateToken();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(403, $response->getStatusCode());
        $this->assertStringContainsString('inactive', $response->getContent());
    }

    public function test_malformed_sanctum_token_returns_401(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->headers->set('Authorization', 'Bearer only_one_part');

        $middleware = new AuthenticateToken();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(401, $response->getStatusCode());
        $this->assertStringContainsString('Invalid token', $response->getContent());
    }
}