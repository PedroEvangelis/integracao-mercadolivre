<?php

namespace Tests\Unit;

use App\Vehicle\Models\Vehicle;
use App\Vehicle\Services\VehicleService;
use App\Vehicle\Jobs\PublishVehicleJob;
use App\Company\Models\Company;
use App\Integration\Models\Integration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\MocksExternalServices;
use Mockery;

class VehicleServiceTest extends TestCase
{
    use RefreshDatabase, MocksExternalServices;

    private VehicleService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new VehicleService();
    }

    public function test_create_vehicle_with_attributes(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@example.com',
            'api_token' => 'token123',
        ]);

        $data = [
            'company_id' => $company->id,
            'title' => 'Honda Civic 2020',
            'description' => 'Carro em otimo estado',
            'price' => 85000,
            'currency' => 'BRL',
            'type' => 's',
            'zipcode' => '01201-000',
            'phone' => '11999999999',
            'phone_hidden' => false,
            'images' => ['https://example.com/img1.jpg'],
            'attributes' => [
                ['key' => 'BRAND', 'value' => 'Honda'],
                ['key' => 'MODEL', 'value' => 'Civic'],
                ['key' => 'YEAR', 'value' => '2020'],
            ],
        ];

        $vehicle = $this->service->create($data);

        $this->assertInstanceOf(Vehicle::class, $vehicle);
        $this->assertEquals('Honda Civic 2020', $vehicle->title);
        $this->assertEquals(85000, $vehicle->price);
        $this->assertEquals('pending', $vehicle->status);
        $this->assertCount(3, $vehicle->vehicleAttributes);
    }

    public function test_create_vehicle_with_minimal_data(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test2@example.com',
            'api_token' => 'token456',
        ]);

        $data = [
            'company_id' => $company->id,
            'title' => 'Toyota Corolla',
            'price' => 90000,
            'zipcode' => '04567-000',
            'phone' => '1188888888',
        ];

        $vehicle = $this->service->create($data);

        $this->assertInstanceOf(Vehicle::class, $vehicle);
        $this->assertEquals('BRL', $vehicle->currency);
        $this->assertEquals('s', $vehicle->type);
        $this->assertEmpty($vehicle->images);
    }

    public function test_update_vehicle(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test3@example.com',
            'api_token' => 'token789',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Original Title',
            'price' => 50000,
            'zipcode' => '01000000',
            'phone' => '1111111111',
            'status' => 'pending',
        ]);

        $vehicle->vehicleAttributes()->create(['key' => 'BRAND', 'value' => 'Ford']);

        $updateData = [
            'title' => 'Updated Title',
            'price' => 55000,
            'attributes' => [
                ['key' => 'BRAND', 'value' => 'Chevrolet'],
                ['key' => 'MODEL', 'value' => 'Onix'],
            ],
        ];

        $updated = $this->service->update($vehicle, $updateData);

        $this->assertEquals('Updated Title', $updated->title);
        $this->assertEquals(55000, $updated->price);
        $this->assertCount(2, $updated->vehicleAttributes);
    }

    public function test_publish_dispatches_job_for_active_integrations(): void
    {
        $this->mockQueue();

        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test4@example.com',
            'api_token' => 'tokenabc',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Car to Publish',
            'price' => 100000,
            'zipcode' => '02000-000',
            'phone' => '11777777777',
            'status' => 'pending',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
            'access_token' => 'fake_token',
        ]);

        $this->service->publish($vehicle);

        $this->assertQueuePushed(PublishVehicleJob::class, function ($job) use ($vehicle, $integration) {
            return $job->vehicle->id === $vehicle->id
                && $job->integration->id === $integration->id;
        });
    }

    public function test_publish_skips_inactive_integrations(): void
    {
        $this->mockQueue();

        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test5@example.com',
            'api_token' => 'tokendef',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Car to Publish',
            'price' => 100000,
            'zipcode' => '02000-000',
            'phone' => '11777777777',
            'status' => 'pending',
        ]);

        Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => false,
            'access_token' => 'fake_token',
        ]);

        $this->service->publish($vehicle);

        $this->assertQueueNotPushed(PublishVehicleJob::class);
    }

    public function test_publish_skips_integrations_without_access_token(): void
    {
        $this->mockQueue();

        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test6@example.com',
            'api_token' => 'tokenghi',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Car to Publish',
            'price' => 100000,
            'zipcode' => '02000-000',
            'phone' => '11777777777',
            'status' => 'pending',
        ]);

        Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
            'access_token' => null,
        ]);

        $this->service->publish($vehicle);

        $this->assertQueueNotPushed(PublishVehicleJob::class);
    }

    public function test_authorize_vehicle_throws_403_for_wrong_owner(): void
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

        $vehicle = Vehicle::create([
            'company_id' => $company1->id,
            'title' => 'Company 1 Vehicle',
            'price' => 50000,
            'zipcode' => '01000000',
            'phone' => '1111111111',
            'status' => 'pending',
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Unauthorized');
        $this->expectExceptionCode(403);

        $this->service->authorize($vehicle, $company2);
    }

    public function test_authorize_vehicle_passes_for_correct_owner(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@test.com',
            'password' => 'test',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Test Vehicle',
            'price' => 50000,
            'zipcode' => '01000000',
            'phone' => '1111111111',
            'status' => 'pending',
        ]);

        $result = $this->service->authorize($vehicle, $company);

        $this->assertTrue($result);
    }
}