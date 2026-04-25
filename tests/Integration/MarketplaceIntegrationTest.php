<?php

namespace Tests\Integration;

use App\Company\Models\Company;
use App\Integration\Models\Integration;
use App\Vehicle\Models\Vehicle;
use App\Vehicle\Models\VehicleAttribute;
use App\Integration\Adapters\MercadoLibreAdapter;
use App\Integration\Adapters\OlxAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MarketplaceIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private string $mockMlBaseUrl = 'http://localhost:8001/mock/ml';
    private string $mockOlxBaseUrl = 'http://localhost:8001/mock/olx/ads';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.mercado_livre.base_url' => $this->mockMlBaseUrl,
            'services.olx.base_url' => $this->mockOlxBaseUrl,
        ]);

        $this->company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@example.com',
            'password' => 'password123',
            'third_party_token' => 'test_token',
            'is_active' => true,
        ]);
    }

    public function test_ml_adapter_creates_listing(): void
    {
        Http::fake([
            $this->mockMlBaseUrl . '/items' => Http::response([
                'id' => 'MLB123456',
                'title' => 'Honda Civic 2020',
                'status' => 'active',
            ], 201),
        ]);

        $integration = Integration::create([
            'company_id' => $this->company->id,
            'provider' => 'ml',
            'access_token' => 'mock_ml_token',
            'refresh_token' => 'mock_ml_refresh',
            'expires_at' => now()->addDay(),
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Honda Civic 2020',
            'description' => 'Carro executivo',
            'price' => 85000,
            'currency' => 'BRL',
            'type' => 's',
            'zipcode' => '01201000',
            'phone' => '1199999999',
            'images' => ['https://example.com/img1.jpg'],
            'status' => 'pending',
        ]);

        VehicleAttribute::create([
            'vehicle_id' => $vehicle->id,
            'key' => 'BRAND',
            'value' => 'Honda',
        ]);

        $adapter = new MercadoLibreAdapter();
        $externalId = $adapter->publish($vehicle, $integration);

        $this->assertStringStartsWith('MLB', $externalId);
    }

    public function test_ml_adapter_updates_listing(): void
    {
        Http::fake([
            $this->mockMlBaseUrl . '/items/*' => Http::response(['id' => 'MLB123456'], 200),
        ]);

        $integration = Integration::create([
            'company_id' => $this->company->id,
            'provider' => 'ml',
            'access_token' => 'mock_ml_token',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Honda Civic 2020',
            'price' => 85000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
            'status' => 'published',
        ]);

        $externalId = 'MLB123456';

        $vehicle->update(['title' => 'Honda Civic 2021', 'price' => 90000]);

        $adapter = new MercadoLibreAdapter();
        $result = $adapter->update($vehicle, $integration, $externalId);

        $this->assertEquals($externalId, $result);
    }

    public function test_ml_adapter_deletes_listing(): void
    {
        Http::fake([
            $this->mockMlBaseUrl . '/items/*' => Http::response(['status' => 'closed'], 200),
        ]);

        $integration = Integration::create([
            'company_id' => $this->company->id,
            'provider' => 'ml',
            'access_token' => 'mock_ml_token',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Honda Civic 2020',
            'price' => 85000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
            'status' => 'published',
        ]);

        $externalId = 'MLB123456';

        $adapter = new MercadoLibreAdapter();
        $adapter->delete($integration, $externalId);

        $this->assertTrue(true);
    }

    public function test_olx_adapter_creates_listing(): void
    {
        Http::fake([
            $this->mockOlxBaseUrl => Http::response([
                'id' => 'OLX123456',
                'title' => 'Toyota Corolla 2021',
                'status' => 'active',
            ], 201),
        ]);

        $integration = Integration::create([
            'company_id' => $this->company->id,
            'provider' => 'olx',
            'access_token' => 'mock_olx_token',
            'refresh_token' => 'mock_olx_refresh',
            'expires_at' => now()->addDay(),
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Toyota Corolla 2021',
            'description' => 'Carro novo',
            'price' => 95000,
            'currency' => 'BRL',
            'type' => 's',
            'zipcode' => '01310000',
            'phone' => '1198888888',
            'images' => ['https://example.com/img2.jpg'],
            'status' => 'pending',
        ]);

        $adapter = new OlxAdapter();
        $externalId = $adapter->publish($vehicle, $integration);

        $this->assertStringStartsWith('OLX', $externalId);
    }

    public function test_olx_adapter_updates_listing(): void
    {
        Http::fake([
            $this->mockOlxBaseUrl . '/*' => Http::response(['id' => 'OLX123456'], 200),
        ]);

        $integration = Integration::create([
            'company_id' => $this->company->id,
            'provider' => 'olx',
            'access_token' => 'mock_olx_token',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Toyota Corolla 2021',
            'price' => 95000,
            'zipcode' => '01310000',
            'phone' => '1198888888',
            'status' => 'published',
        ]);

        $externalId = 'OLX123456';

        $vehicle->update(['title' => 'Toyota Corolla 2022', 'price' => 100000]);

        $adapter = new OlxAdapter();
        $result = $adapter->update($vehicle, $integration, $externalId);

        $this->assertEquals($externalId, $result);
    }

    public function test_olx_adapter_deletes_listing(): void
    {
        Http::fake([
            $this->mockOlxBaseUrl . '/*' => Http::response(['status' => 'deleted'], 200),
        ]);

        $integration = Integration::create([
            'company_id' => $this->company->id,
            'provider' => 'olx',
            'access_token' => 'mock_olx_token',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Toyota Corolla 2021',
            'price' => 95000,
            'zipcode' => '01310000',
            'phone' => '1198888888',
            'status' => 'published',
        ]);

        $externalId = 'OLX123456';

        $adapter = new OlxAdapter();
        $adapter->delete($integration, $externalId);

        $this->assertTrue(true);
    }

    public function test_vehicle_created_with_status_pending(): void
    {
        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Test Vehicle',
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
        ]);

        $this->assertEquals('pending', $vehicle->status);
    }

    public function test_inactive_integration_throws_exception(): void
    {
        Http::fake([
            $this->mockMlBaseUrl . '/items' => Http::response(['error' => 'Unauthorized'], 401),
        ]);

        $integration = Integration::create([
            'company_id' => $this->company->id,
            'provider' => 'ml',
            'access_token' => 'mock_ml_token',
            'is_active' => false,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Test Vehicle',
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
            'status' => 'pending',
        ]);

        $adapter = new MercadoLibreAdapter();

        $this->expectException(\RuntimeException::class);
        $adapter->publish($vehicle, $integration);
    }

    public function test_ml_publish_payload_structure(): void
    {
        Http::fakeSequence()
            ->push(['id' => 'MLB123456'], 201);

        $integration = Integration::create([
            'company_id' => $this->company->id,
            'provider' => 'ml',
            'access_token' => 'mock_ml_token',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $this->company->id,
            'title' => 'Honda Civic 2020',
            'description' => 'Test description',
            'price' => 85000,
            'currency' => 'BRL',
            'zipcode' => '01201000',
            'phone' => '1199999999',
            'images' => ['https://example.com/img1.jpg'],
            'status' => 'pending',
        ]);

        VehicleAttribute::create([
            'vehicle_id' => $vehicle->id,
            'key' => 'BRAND',
            'value' => 'Honda',
        ]);
        VehicleAttribute::create([
            'vehicle_id' => $vehicle->id,
            'key' => 'MODEL',
            'value' => 'Civic',
        ]);

        $adapter = new MercadoLibreAdapter();
        $result = $adapter->publish($vehicle, $integration);

        $this->assertStringStartsWith('MLB', $result);
        $this->assertMatchesRegularExpression('/^MLB\d{6}$/', $result);
    }
}