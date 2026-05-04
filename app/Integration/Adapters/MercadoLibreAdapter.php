<?php

namespace App\Integration\Adapters;

use App\Vehicle\Models\Vehicle;
use App\Integration\Models\Integration;
use App\Integration\Services\MarketplaceAdapterInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MercadoLibreAdapter implements MarketplaceAdapterInterface
{
    private function getBaseUrl(): string
    {
        return config('services.mercado_livre.base_url');
    }

    public function publish(Vehicle $vehicle, Integration $integration): string
    {
        $payload = $this->buildPayload($vehicle);

        $response = Http::withToken($integration->access_token)
            ->withHeaders(['Accept' => 'application/json'])
            ->post($this->getBaseUrl() . '/items', $payload);

        if ($response->failed()) {
            $this->handleError($response);
        }

        $data = $response->json();
        Log::channel('daily')->info('ML Publication created', [
            'vehicle_id' => $vehicle->id,
            'item_id' => $data['id'] ?? 'unknown',
        ]);

        return $data['id'] ?? throw new \RuntimeException('No item ID returned');
    }

    public function update(Vehicle $vehicle, Integration $integration, string $externalId): string
    {
        $payload = $this->buildPayload($vehicle);

        $response = Http::withToken($integration->access_token)
            ->withHeaders(['Accept' => 'application/json'])
            ->put($this->getBaseUrl() . '/items/' . $externalId, $payload);

        if ($response->failed()) {
            $this->handleError($response);
        }

        Log::channel('daily')->info('ML Publication updated', [
            'vehicle_id' => $vehicle->id,
            'external_id' => $externalId,
        ]);

        return $externalId;
    }

    public function delete(Integration $integration, string $externalId): void
    {
        $response = Http::withToken($integration->access_token)
            ->withHeaders(['Accept' => 'application/json'])
            ->put($this->getBaseUrl() . '/items/' . $externalId, ['status' => 'closed']);

        if ($response->failed()) {
            $this->handleError($response);
        }

        Log::channel('daily')->info('ML Publication deleted', [
            'external_id' => $externalId,
        ]);
    }

    private function buildPayload(Vehicle $vehicle): array
    {
        $attrRecords = $vehicle->vehicleAttributes()->get();
        $attributes = [];

        $keyMapping = [
            'YEAR' => 'VEHICLE_YEAR',
            'FUEL' => 'FUEL_TYPE',
            'TRANSMISSION' => 'TRANSMISSION',
            'COLOR' => 'COLOR',
            'BRAND' => 'BRAND',
            'MODEL' => 'MODEL',
        ];

        foreach ($attrRecords as $attr) {
            $mappedKey = $keyMapping[$attr->key] ?? $attr->key;
            $attributes[] = [
                'id' => $mappedKey,
                'value_name' => $attr->value,
            ];
        }

        $attributes = array_merge($attributes, $this->buildVehicleAttributes($vehicle));

        $payload = [
            'title' => $vehicle->title,
            'category_id' => 'MLB1744',
            'price' => (int) ($vehicle->price / 100), // Convert from cents to reais
            'currency_id' => 'BRL',
            'buying_mode' => 'classified',
            'listing_type_id' => 'free',
            'available_quantity' => 1,
            'condition' => 'used',
            'pictures' => $vehicle->images ? array_map(fn ($url) => ['source' => $url], $vehicle->images) : [],
        ];

        Log::channel('daily')->info('ML Payload', ['payload' => $payload, 'vehicle_id' => $vehicle->id]);

        if ($vehicle->description) {
            $payload['description'] = ['plain_text' => $vehicle->description];
        }

        if ($vehicle->video_url) {
            $payload['video_id'] = $this->extractVideoId($vehicle->video_url);
        }

        return $payload;
    }

    private function buildVehicleAttributes(Vehicle $vehicle): array
    {
        $attributes = [];

        if ($vehicle->brand) {
            $attributes[] = ['id' => 'BRAND', 'value_name' => $vehicle->brand];
        }
        if ($vehicle->model) {
            $attributes[] = ['id' => 'MODEL', 'value_name' => $vehicle->model];
        }
        if ($vehicle->year) {
            $attributes[] = ['id' => 'VEHICLE_YEAR', 'value_name' => (string) $vehicle->year];
        }
        if ($vehicle->color) {
            $attributes[] = ['id' => 'COLOR', 'value_name' => $vehicle->color];
        }
        if ($vehicle->fuel_type) {
            $attributes[] = ['id' => 'FUEL_TYPE', 'value_name' => $vehicle->fuel_type];
        }
        if ($vehicle->transmission) {
            $attributes[] = ['id' => 'TRANSMISSION', 'value_name' => ucfirst($vehicle->transmission)];
        }
        if ($vehicle->mileage !== null) {
            $attributes[] = ['id' => 'KILOMETERS', 'value_name' => $vehicle->mileage . ' km'];
        }
        if ($vehicle->doors) {
            $attributes[] = ['id' => 'DOORS', 'value_name' => (string) $vehicle->doors];
        }

        return $attributes;
    }

    private function extractVideoId(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        if (preg_match('/watch\?v=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function handleError($response): void
    {
        $body = $response->json();
        $message = $body['message'] ?? 'Unknown error';
        $error = $body['error'] ?? $body['cause'][0]['code'] ?? 'ML_ERROR';
        $cause = $body['cause'] ?? [];

        Log::channel('daily')->error('ML API Error', [
            'error' => $error,
            'message' => $message,
            'cause' => $cause,
            'full_response' => $body,
        ]);

        throw new \RuntimeException("ML Error [{$error}]: {$message}");
    }
}