<?php

namespace Tests\Unit;

use App\Integration\Adapters\MercadoLibreAdapter;
use App\Vehicle\Models\Vehicle;
use App\Integration\Models\Integration;
use App\Company\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Mockery;
use ReflectionClass;

class MercadoLibreAdapterTest extends TestCase
{
    use RefreshDatabase;

    private MercadoLibreAdapter $adapter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adapter = new MercadoLibreAdapter();
    }

    public function test_build_payload_structure(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@example.com',
            'api_token' => 'token123',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Honda Civic 2020',
            'description' => 'Carro excelente',
            'price' => 85000,
            'currency' => 'BRL',
            'type' => 's',
            'zipcode' => '01201-000',
            'phone' => '11999999999',
            'images' => ['https://example.com/img1.jpg', 'https://example.com/img2.jpg'],
            'status' => 'pending',
        ]);

        $vehicle->vehicleAttributes()->create(['key' => 'BRAND', 'value' => 'Honda']);
        $vehicle->vehicleAttributes()->create(['key' => 'MODEL', 'value' => 'Civic']);

        $reflection = new ReflectionClass($this->adapter);
        $method = $reflection->getMethod('buildPayload');
        $method->setAccessible(true);

        $payload = $method->invoke($this->adapter, $vehicle);

        $this->assertEquals('Honda Civic 2020', $payload['title']);
        $this->assertEquals(85000, $payload['price']);
        $this->assertEquals('BRL', $payload['currency_id']);
        $this->assertEquals('MLB1744', $payload['category_id']);
        $this->assertEquals('silver', $payload['listing_type_id']);
        $this->assertCount(2, $payload['images']);
        $this->assertCount(2, $payload['attributes']);
    }

    public function test_extract_youtube_video_id_from_watch_url(): void
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test2@example.com',
            'api_token' => 'token456',
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $company->id,
            'title' => 'Car with Video',
            'price' => 50000,
            'zipcode' => '01000-000',
            'phone' => '11111111111',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'status' => 'pending',
        ]);

        $reflection = new ReflectionClass($this->adapter);
        $method = $reflection->getMethod('extractVideoId');
        $method->setAccessible(true);

        $result = $method->invoke($this->adapter, $vehicle->video_url);

        $this->assertEquals('dQw4w9WgXcQ', $result);
    }

    public function test_extract_youtube_video_id_from_standard_url(): void
    {
        $reflection = new ReflectionClass($this->adapter);
        $method = $reflection->getMethod('extractVideoId');
        $method->setAccessible(true);

        $result = $method->invoke($this->adapter, 'https://www.youtube.com/watch?v=dQw4w9WgXcQ&list=PL123');

        $this->assertEquals('dQw4w9WgXcQ', $result);
    }

    public function test_extract_video_id_returns_null_for_invalid_url(): void
    {
        $reflection = new ReflectionClass($this->adapter);
        $method = $reflection->getMethod('extractVideoId');
        $method->setAccessible(true);

        $result = $method->invoke($this->adapter, 'https://invalid-url.com/video');

        $this->assertNull($result);
    }

    public function test_extract_video_id_returns_null_for_null_url(): void
    {
        $reflection = new ReflectionClass($this->adapter);
        $method = $reflection->getMethod('extractVideoId');
        $method->setAccessible(true);

        $result = $method->invoke($this->adapter, null);

        $this->assertNull($result);
    }

    public function test_handle_error_throws_exception(): void
    {
        $reflection = new ReflectionClass($this->adapter);
        $method = $reflection->getMethod('handleError');
        $method->setAccessible(true);

        $mockResponse = Mockery::mock();
        $mockResponse->shouldReceive('json')->andReturn([
            'message' => 'Invalid token',
            'error' => 'invalid_token',
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('ML Error [invalid_token]: Invalid token');

        $method->invoke($this->adapter, $mockResponse);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}