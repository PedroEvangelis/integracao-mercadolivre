<?php

namespace Tests\Unit;

use App\Vehicle\Jobs\PublishVehicleJob;
use App\Vehicle\Models\Vehicle;
use App\Integration\Models\Integration;
use App\Publication\Models\Publication;
use App\Company\Models\Company;
use App\Integration\Services\MarketplaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\MocksExternalServices;
use Mockery;

class PublishVehicleJobTest extends TestCase
{
    use RefreshDatabase, MocksExternalServices;

    public function test_job_publishes_vehicle_and_updates_status(): void
    {
        $marketplaceService = $this->mock(MarketplaceService::class);
        $marketplaceService->shouldReceive('publish')
            ->once()
            ->andReturn('MLB123456789');

        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@example.com',
            'api_token' => 'token123',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
            'access_token' => 'ml_token',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Test Car',
            'price' => 50000,
            'zipcode' => '01000-000',
            'phone' => '11111111111',
            'status' => 'pending',
        ]);

        $job = new PublishVehicleJob($vehicle, $integration);
        $job->handle($marketplaceService);

        $this->assertEquals('published', $vehicle->fresh()->status);

        $publication = Publication::where('vehicle_id', $vehicle->id)
            ->where('integration_id', $integration->id)
            ->first();

        $this->assertNotNull($publication);
        $this->assertEquals('published', $publication->status);
        $this->assertEquals('MLB123456789', $publication->external_id);
    }

    public function test_job_handles_failure_and_updates_retry_count(): void
    {
        $marketplaceService = $this->mock(MarketplaceService::class);
        $marketplaceService->shouldReceive('publish')
            ->once()
            ->andThrow(new \RuntimeException('API Error'));

        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test2@example.com',
            'api_token' => 'token456',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
            'access_token' => 'ml_token',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Test Car',
            'price' => 50000,
            'zipcode' => '01000-000',
            'phone' => '11222222222',
            'status' => 'pending',
        ]);

        $publication = Publication::create([
            'vehicle_id' => $vehicle->id,
            'integration_id' => $integration->id,
            'status' => 'pending',
            'retry_count' => 0,
        ]);

        $job = new PublishVehicleJob($vehicle, $integration);

        $this->expectException(\RuntimeException::class);

        try {
            $job->handle($marketplaceService);
        } catch (\RuntimeException $e) {
            $publication->refresh();
            $this->assertEquals(1, $publication->retry_count);
            $this->assertEquals('failed', $publication->status);
            $this->assertEquals('API Error', $publication->error_message);
            throw $e;
        }
    }

    public function test_failed_method_updates_publication_status(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test3@example.com',
            'api_token' => 'token789',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
            'access_token' => 'ml_token',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Test Car',
            'price' => 50000,
            'zipcode' => '01000-000',
            'phone' => '11333333333',
            'status' => 'pending',
        ]);

        $publication = Publication::create([
            'vehicle_id' => $vehicle->id,
            'integration_id' => $integration->id,
            'status' => 'pending',
            'retry_count' => 3,
        ]);

        $exception = new \RuntimeException('Max retries exceeded');

        $job = new PublishVehicleJob($vehicle, $integration);
        $job->failed($exception);

        $publication->refresh();
        $this->assertEquals('failed', $publication->status);
        $this->assertStringContainsString('Max retries exceeded', $publication->error_message);
    }

    public function test_job_updates_existing_publication_on_retry(): void
    {
        $marketplaceService = $this->mock(MarketplaceService::class);
        $marketplaceService->shouldReceive('publish')
            ->once()
            ->andReturn('MLB987654321');

        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test4@example.com',
            'api_token' => 'tokenabc',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
            'access_token' => 'ml_token',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Test Car',
            'price' => 50000,
            'zipcode' => '01000-000',
            'phone' => '11444444444',
            'status' => 'pending',
        ]);

        $publication = Publication::create([
            'vehicle_id' => $vehicle->id,
            'integration_id' => $integration->id,
            'external_id' => 'MLBOLD123',
            'status' => 'failed',
            'retry_count' => 2,
            'error_message' => 'Previous error',
        ]);

        $job = new PublishVehicleJob($vehicle, $integration);
        $job->handle($marketplaceService);

        $publication->refresh();
        $this->assertEquals('MLB987654321', $publication->external_id);
        $this->assertEquals('published', $publication->status);
        $this->assertNull($publication->error_message);
    }

    public function test_job_configuration(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test5@example.com',
            'api_token' => 'tokendef',
        ]);

        $integration = Integration::create([
            'company_id' => $company->id,
            'provider' => 'ml',
            'is_active' => true,
            'access_token' => 'ml_token',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Test Car',
            'price' => 50000,
            'zipcode' => '01000-000',
            'phone' => '11555555555',
            'status' => 'pending',
        ]);

        $job = new PublishVehicleJob($vehicle, $integration);

        $this->assertEquals(5, $job->tries);
        $this->assertEquals(60, $job->backoff);
    }
}