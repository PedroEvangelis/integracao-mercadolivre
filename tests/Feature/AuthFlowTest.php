<?php

namespace Tests\Feature;

use App\Company\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_flow_with_seed_credentials(): void
    {
        // Create seed company (password will be hashed by model mutator)
        $company = Company::create([
            'name' => 'Demo Company',
            'email' => 'demo@mlintegration.local',
            'password' => 'demo123',
            'is_active' => true,
            'is_admin' => true,
            'third_party_token' => null, // will be generated on login
        ]);

        // Step 1: Login via API to get token (admin login generates third_party_token)
        $response = $this->postJson('/api/auth/token', [
            'email' => 'demo@mlintegration.local',
            'password' => 'demo123',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'token',
            'token_type',
            'company' => ['id', 'name', 'email', 'is_admin'],
        ]);
        $this->assertEquals('third_party_token', $response->json('token_type'));

        $token = $response->json('token');

        // Step 2: Use third_party_token to access GET /api/vehicles
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/vehicles');

        $response->assertStatus(200);

        // Step 3: Use third_party_token to access POST /api/vehicles
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/vehicles', [
            'title' => 'Honda Civic 2020',
            'price' => 85000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
        ]);

        $response->assertStatus(201);

        // Step 4: Use third_party_token to access admin route
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/admin/companies');

        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        // Create non-admin company
        $company = Company::create([
            'name' => 'Regular Company',
            'email' => 'regular@company.com',
            'password' => 'demo123',
            'is_active' => true,
            'is_admin' => false,
            'third_party_token' => bin2hex(random_bytes(32)),
        ]);

        // Try to access admin route with non-admin token
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $company->third_party_token,
        ])->getJson('/api/admin/companies');

        $response->assertStatus(403);
    }
}