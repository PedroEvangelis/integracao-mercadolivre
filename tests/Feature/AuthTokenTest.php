<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_token_with_json(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'demo@mlintegration.local',
            'password' => 'demo123',
            'device_name' => 'test',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'token',
            'company' => [
                'id',
                'name',
                'email',
                'is_active',
            ],
        ]);
    }

    public function test_auth_token_with_form_data(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $response = $this->call('POST', '/api/auth/login', [
            'email' => 'demo@mlintegration.local',
            'password' => 'demo123',
            'device_name' => 'test',
        ]);

        $response->assertStatus(200);
    }

    public function test_auth_token_fails_with_invalid_credentials(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'wrong@email.com',
            'password' => 'wrongpassword',
            'device_name' => 'test',
        ]);

        $response->assertStatus(401);
    }

    public function test_auth_token_fails_without_required_fields(): void
    {
        $response = $this->postJson('/api/auth/login', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email', 'password', 'device_name']);
    }
}