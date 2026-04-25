<?php

namespace Tests\Unit;

use App\Integration\Adapters\MercadoLibreAdapter;
use App\Integration\Adapters\OlxAdapter;
use App\Integration\Models\Integration;
use App\Vehicle\Models\Vehicle;
use App\Company\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdapterTest extends TestCase
{
    use RefreshDatabase;

    private $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@example.com',
            'password' => 'password123',
            'third_party_token' => 'test_token',
            'is_active' => true,
        ]);
    }

    public function test_ml_adapter_returns_id(): void
    {
        Http::fake(['*' => Http::response(['id' => 'MLB123'], 201)]);

        $integration = Integration::make([
            'company_id' => $this->company->id,
            'provider' => 'ml',
            'access_token' => 'mock_token',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::make([
            'company_id' => $this->company->id,
            'title' => 'Honda Civic',
            'price' => 85000,
            'zipcode' => '01201-000',
            'phone' => '11999999999',
        ]);

        $adapter = new MercadoLibreAdapter();
        $id = $adapter->publish($vehicle, $integration);

        $this->assertEquals('MLB123', $id);
    }

    public function test_ml_adapter_handles_error(): void
    {
        Http::fake(['*' => Http::response(['error' => 'test'], 400)]);

        $this->expectException(\RuntimeException::class);

        $integration = Integration::make([
            'company_id' => $this->company->id,
            'provider' => 'ml',
            'access_token' => 'mock_token',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::make([
            'company_id' => $this->company->id,
            'title' => 'Honda Civic',
            'price' => 85000,
            'zipcode' => '01201-000',
            'phone' => '11999999999',
        ]);

        $adapter = new MercadoLibreAdapter();
        $adapter->publish($vehicle, $integration);
    }
}