<?php

namespace App\Vehicle\Services;

use App\Vehicle\Models\Vehicle;
use App\Vehicle\Jobs\PublishVehicleJob;
use App\Integration\Services\AttributeCacheService;
use Illuminate\Support\Facades\Log;

class VehicleService
{
    private const VEHICLE_FIELD_TO_ATTR = [
        'brand' => 'BRAND',
        'model' => 'MODEL',
        'year' => 'VEHICLE_YEAR',
        'color' => 'COLOR',
        'fuel_type' => 'FUEL_TYPE',
        'transmission' => 'TRANSMISSION',
        'mileage' => 'KILOMETERS',
        'doors' => 'DOORS',
    ];

    public function create(array $data): Vehicle
    {
        Log::channel('daily')->info('Vehicle creating', [
            'company_id' => $data['company_id'],
            'title' => $data['title'],
            'price' => $data['price'],
        ]);

        $vehicle = Vehicle::create([
            'company_id' => $data['company_id'],
            'external_id' => $data['external_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'currency' => $data['currency'] ?? 'BRL',
            'type' => $data['type'] ?? 's',
            'zipcode' => $data['zipcode'],
            'phone' => $data['phone'],
            'phone_hidden' => $data['phone_hidden'] ?? false,
            'images' => $data['images'] ?? [],
            'video_url' => $data['video_url'] ?? null,
            'status' => 'pending',
            'brand' => $data['brand'] ?? null,
            'model' => $data['model'] ?? null,
            'year' => $data['year'] ?? null,
            'color' => $data['color'] ?? null,
            'fuel_type' => $data['fuel_type'] ?? null,
            'transmission' => $data['transmission'] ?? null,
            'mileage' => $data['mileage'] ?? null,
            'doors' => $data['doors'] ?? null,
        ]);

        $this->saveAttributes($vehicle, $data);

        return $vehicle;
    }

    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        Log::channel('daily')->info('Vehicle updating', [
            'vehicle_id' => $vehicle->id,
            'title' => $vehicle->title,
        ]);

        $vehicle->update(array_filter([
            'external_id' => $data['external_id'] ?? null,
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'price' => $data['price'] ?? null,
            'currency' => $data['currency'] ?? null,
            'type' => $data['type'] ?? null,
            'zipcode' => $data['zipcode'] ?? null,
            'phone' => $data['phone'] ?? null,
            'phone_hidden' => $data['phone_hidden'] ?? null,
            'images' => $data['images'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'brand' => $data['brand'] ?? null,
            'model' => $data['model'] ?? null,
            'year' => $data['year'] ?? null,
            'color' => $data['color'] ?? null,
            'fuel_type' => $data['fuel_type'] ?? null,
            'transmission' => $data['transmission'] ?? null,
            'mileage' => $data['mileage'] ?? null,
            'doors' => $data['doors'] ?? null,
        ], fn($value) => $value !== null));

        $this->saveAttributes($vehicle, $data);

        return $vehicle->fresh(['vehicleAttributes']);
    }

    private function saveAttributes(Vehicle $vehicle, array $data): void
    {
        $attributesToSave = [];

        if (!empty($data['attributes'])) {
            foreach ($data['attributes'] as $attr) {
                $attributesToSave[] = [
                    'key' => strtoupper($attr['key']),
                    'value' => $attr['value'],
                ];
            }
        }

        foreach (self::VEHICLE_FIELD_TO_ATTR as $field => $attrKey) {
            if (!empty($data[$field])) {
                $attributesToSave[] = [
                    'key' => $attrKey,
                    'value' => (string) $data[$field],
                ];
            }
        }

        if (!empty($attributesToSave)) {
            $vehicle->vehicleAttributes()->delete();

            foreach ($attributesToSave as $attr) {
                $vehicle->vehicleAttributes()->create($attr);
            }
        }
    }

    public function validateAttributes(array $attributes, string $provider, ?string $categoryId = null): array
    {
        $categoryId = $categoryId ?? config("services.{$provider}.default_category");

        $cacheService = app(AttributeCacheService::class);

        $availableAttrs = match ($provider) {
            'ml', 'mercado_livre' => $cacheService->getMlAttributes($categoryId),
            'olx' => $cacheService->getOlxAttributes($categoryId),
            default => [],
        };

        if ($availableAttrs === null) {
            return ['warning' => 'Unable to validate - could not fetch attributes'];
        }

        $errors = [];

        foreach ($attributes as $attr) {
            $key = strtoupper($attr['key']);

            if (!isset($availableAttrs[$key])) {
                continue;
            }

            $attrDef = $availableAttrs[$key];

            $values = $attrDef['values'] ?? [];

            if (!empty($values)) {
                $allowedValues = array_column($values, 'name');
                $validValues = array_map('strtolower', $allowedValues);

                if (!in_array(strtolower($attr['value']), $validValues)) {
                    $errors[] = "Value '{$attr['value']}' is not valid for '{$attr['key']}'. Allowed: " . implode(', ', array_slice($allowedValues, 0, 5));
                }
            }
        }

        return $errors;
    }

    public function publish(Vehicle $vehicle, ?int $integrationId = null): array
    {
        $integrationToPublish = null;

        if ($integrationId) {
            $integrationToPublish = $vehicle->company->integrations()
                ->where('id', $integrationId)
                ->where('is_active', true)
                ->whereNotNull('access_token')
                ->first();

            if (!$integrationToPublish) {
                return ['success' => false, 'message' => 'Integration not found or inactive'];
            }
        } else {
            $integrationToPublish = $vehicle->company->integrations()
                ->where('is_active', true)
                ->whereNotNull('access_token')
                ->get();
        }

        $published = [];
        $skipped = [];

        $integrations = $integrationToPublish instanceof \Illuminate\Database\Eloquent\Collection
            ? $integrationToPublish
            : collect([$integrationToPublish]);

        foreach ($integrations as $integration) {
            $existingPublication = $vehicle->publications()
                ->where('integration_id', $integration->id)
                ->first();

            if ($existingPublication && $existingPublication->status === 'published') {
                $skipped[] = $integration->id;
                continue;
            }

            if ($existingPublication && $existingPublication->status === 'pending') {
                $skipped[] = $integration->id;
                continue;
            }

            Log::channel('daily')->info('Vehicle publish started', [
                'vehicle_id' => $vehicle->id,
                'integration_id' => $integration->id,
                'title' => $vehicle->title,
            ]);

            PublishVehicleJob::dispatch($vehicle, $integration);
            $published[] = $integration->id;
        }

        return [
            'success' => true,
            'published' => $published,
            'skipped' => $skipped,
        ];
    }

    public function authorize(Vehicle $vehicle, $company): bool
    {
        if ($vehicle->company_id !== $company->id) {
            Log::channel('daily')->warning('Vehicle authorization failed', [
                'vehicle_id' => $vehicle->id,
                'company_id' => $company->id,
                'vehicle_company_id' => $vehicle->company_id,
            ]);
            throw new \Exception('Unauthorized', 403);
        }

        return true;
    }
}