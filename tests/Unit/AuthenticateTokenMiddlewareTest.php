<?php

namespace Tests\Unit;

use App\Http\Middleware\AuthenticateToken;
use App\Company\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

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
            'third_party_token' => 'tp_secret_token_12345',
            'is_active' => true,
        ]);

        $request = Request::create('/api/test', 'GET');
        $request->headers->set('Authorization', 'Bearer tp_secret_token_12345');

        $middleware = new AuthenticateToken();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_inactive_company_returns_403(): void
    {
        $company = Company::create([
            'name' => 'Inactive Company',
            'email' => 'inactive@example.com',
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
}