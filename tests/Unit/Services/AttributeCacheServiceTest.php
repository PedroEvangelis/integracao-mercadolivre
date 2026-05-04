<?php

namespace Tests\Unit\Services;

use App\Integration\Services\AttributeCacheService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AttributeCacheServiceTest extends TestCase
{
    use RefreshDatabase;

    private AttributeCacheService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AttributeCacheService();
    }

    public function test_validate_ml_attributes_returns_valid_for_correct_values(): void
    {
        Cache::put('ml_category_attributes_MLB1744', [
            'BRAND' => [
                'id' => 'BRAND',
                'name' => 'Marca',
                'value_type' => 'list',
                'required' => true,
                'values' => [
                    ['id' => '1', 'name' => 'Honda'],
                    ['id' => '2', 'name' => 'Toyota'],
                ],
            ],
        ], 3600);

        $result = $this->service->validateMlAttributes('MLB1744', [
            ['key' => 'BRAND', 'value' => 'Honda'],
        ]);

        $this->assertTrue($result['valid']);
    }

    public function test_validate_ml_attributes_returns_invalid_for_wrong_values(): void
    {
        Cache::put('ml_category_attributes_MLB1744', [
            'BRAND' => [
                'id' => 'BRAND',
                'name' => 'Marca',
                'value_type' => 'list',
                'required' => true,
                'values' => [
                    ['id' => '1', 'name' => 'Honda'],
                    ['id' => '2', 'name' => 'Toyota'],
                ],
            ],
        ], 3600);

        $result = $this->service->validateMlAttributes('MLB1744', [
            ['key' => 'BRAND', 'value' => 'InvalidBrandXYZ123'],
        ]);

        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['invalid']);
        $this->assertEquals('BRAND', $result['invalid'][0]['key']);
    }
}