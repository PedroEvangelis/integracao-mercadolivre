<?php

namespace Tests\Unit\Services;

use App\Company\Models\Company;
use App\Company\Services\CompanyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyServiceTest extends TestCase
{
    use RefreshDatabase;

    private CompanyService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CompanyService();
    }

    public function test_get_companies_returns_paginated_list(): void
    {
        for ($i = 0; $i < 15; $i++) {
            Company::create([
                'name' => "Company $i",
                'email' => "company$i@test.com",
                'password' => 'test',
                'is_active' => true,
            ]);
        }

        $result = $this->service->getCompanies(null, 10);

        $this->assertEquals(15, $result->total());
        $this->assertEquals(10, $result->perPage());
    }

    public function test_get_companies_with_search_filter(): void
    {
        Company::create(['name' => 'Acme Corp', 'email' => 'acme@test.com', 'password' => 'test', 'is_active' => true]);
        Company::create(['name' => 'Beta Inc', 'email' => 'beta@test.com', 'password' => 'test', 'is_active' => true]);

        $result = $this->service->getCompanies('Acme', 10);

        $this->assertEquals(1, $result->total());
        $this->assertEquals('Acme Corp', $result->first()->name);
    }

    public function test_create_company_generates_third_party_token(): void
    {
        $data = [
            'name' => 'New Company',
            'email' => 'new@test.com',
            'password' => 'password123',
        ];

        $company = $this->service->create($data);

        $this->assertNotNull($company->third_party_token);
        $this->assertEquals(64, strlen($company->third_party_token));
    }

    public function test_create_company_hashes_password(): void
    {
        $data = [
            'name' => 'New Company',
            'email' => 'new@test.com',
            'password' => 'password123',
        ];

        $company = $this->service->create($data);

        $this->assertNotEquals('password123', $company->password);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('password123', $company->password));
    }

    public function test_update_company_updates_fields(): void
    {
        $company = Company::create([
            'name' => 'Old Name',
            'email' => 'old@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $updated = $this->service->update($company, ['name' => 'New Name']);

        $this->assertEquals('New Name', $updated->name);
    }

    public function test_delete_company_removes_from_database(): void
    {
        $company = Company::create([
            'name' => 'To Delete',
            'email' => 'delete@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $this->service->delete($company);

        $this->assertNull(Company::find($company->id));
    }

    public function test_reset_third_party_token_generates_new_token(): void
    {
        $company = Company::create([
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => true,
            'third_party_token' => 'old-token',
        ]);

        $updated = $this->service->resetThirdPartyToken($company);

        $this->assertNotEquals('old-token', $updated->third_party_token);
    }

    public function test_block_company_sets_is_active_false(): void
    {
        $company = Company::create([
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $updated = $this->service->block($company);

        $this->assertFalse($updated->is_active);
    }

    public function test_unblock_company_sets_is_active_true(): void
    {
        $company = Company::create([
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => false,
        ]);

        $updated = $this->service->unblock($company);

        $this->assertTrue($updated->is_active);
    }
}