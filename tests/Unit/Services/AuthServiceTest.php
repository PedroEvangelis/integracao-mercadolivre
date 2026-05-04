<?php

namespace Tests\Unit\Services;

use App\Company\Models\Company;
use App\Company\Services\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private AuthService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AuthService();
    }

    public function test_admin_login_returns_third_party_token(): void
    {
        $company = Company::create([
            'name' => 'Admin Company',
            'email' => 'admin@company.com',
            'password' => 'password123',
            'is_active' => true,
            'is_admin' => true,
        ]);

        $result = $this->service->login('admin@company.com', 'password123');

        $this->assertArrayHasKey('token', $result);
        $this->assertArrayHasKey('token_type', $result);
        $this->assertArrayHasKey('company', $result);
        $this->assertEquals('third_party_token', $result['token_type']);
        $this->assertEquals($company->id, $result['company']['id']);
        $this->assertEquals($company->id, $result['company']['id']);
        $this->assertTrue($result['company']['is_admin']);
    }

    public function test_admin_login_generates_token_if_not_exists(): void
    {
        $company = Company::create([
            'name' => 'Admin Company',
            'email' => 'admin@company.com',
            'password' => 'password123',
            'is_active' => true,
            'is_admin' => true,
            'third_party_token' => null,
        ]);

        $result = $this->service->login('admin@company.com', 'password123');

        $this->assertNotNull($result['token']);
        $this->assertNotNull($company->fresh()->third_party_token);
    }

    public function test_login_returns_401_for_invalid_password(): void
    {
        Company::create([
            'name' => 'Admin Company',
            'email' => 'admin@company.com',
            'password' => 'password123',
            'is_active' => true,
            'is_admin' => true,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid credentials');
        $this->expectExceptionCode(401);

        $this->service->login('admin@company.com', 'wrongpassword');
    }

    public function test_login_returns_401_for_nonexistent_email(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid credentials');
        $this->expectExceptionCode(401);

        $this->service->login('nonexistent@company.com', 'password123');
    }

    public function test_login_returns_403_for_non_admin(): void
    {
        Company::create([
            'name' => 'Regular Company',
            'email' => 'regular@company.com',
            'password' => 'password123',
            'is_active' => true,
            'is_admin' => false,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Only admins can login via API');
        $this->expectExceptionCode(403);

        $this->service->login('regular@company.com', 'password123');
    }

    public function test_login_returns_403_for_inactive_company(): void
    {
        Company::create([
            'name' => 'Admin Company',
            'email' => 'admin@company.com',
            'password' => 'password123',
            'is_active' => false,
            'is_admin' => true,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Account is inactive');
        $this->expectExceptionCode(403);

        $this->service->login('admin@company.com', 'password123');
    }
}