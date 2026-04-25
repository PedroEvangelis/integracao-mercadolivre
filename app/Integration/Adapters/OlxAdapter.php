<?php

namespace App\Integration\Adapters;

use App\Vehicle\Models\Vehicle;
use App\Integration\Models\Integration;
use App\Integration\Services\MarketplaceAdapterInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OlxAdapter implements MarketplaceAdapterInterface
{
    public function publish(Vehicle $vehicle, Integration $integration): string
    {
        $baseUrl = config('services.olx.base_url');
        $payload = $this->buildPayload($vehicle);

        $response = Http::withToken($integration->access_token)
            ->withHeaders(['Accept' => 'application/json'])
            ->post($baseUrl, $payload);

        if ($response->failed()) {
            $this->handleError($response);
        }

        $data = $response->json();
        Log::channel('daily')->info('OLX Publication created', [
            'vehicle_id' => $vehicle->id,
            'external_id' => $data['id'] ?? 'unknown',
        ]);

        return $data['id'] ?? throw new \RuntimeException('No item ID returned');
    }

    public function update(Vehicle $vehicle, Integration $integration, string $externalId): string
    {
        $baseUrl = config('services.olx.base_url');
        $payload = $this->buildPayload($vehicle);

        $response = Http::withToken($integration->access_token)
            ->withHeaders(['Accept' => 'application/json'])
            ->put($baseUrl . '/' . $externalId, $payload);

        if ($response->failed()) {
            $this->handleError($response);
        }

        Log::channel('daily')->info('OLX Publication updated', [
            'vehicle_id' => $vehicle->id,
            'external_id' => $externalId,
        ]);

        return $externalId;
    }

    public function delete(Integration $integration, string $externalId): void
    {
        $baseUrl = config('services.olx.base_url');

        $response = Http::withToken($integration->access_token)
            ->withHeaders(['Accept' => 'application/json'])
            ->delete($baseUrl . '/' . $externalId);

        if ($response->failed()) {
            $this->handleError($response);
        }

        Log::channel('daily')->info('OLX Publication deleted', [
            'external_id' => $externalId,
        ]);
    }

    private function buildPayload(Vehicle $vehicle): array
    {
        $payload = [
            'title' => $vehicle->title,
            'category' => config('services.olx.default_category', 'carros'),
            'price' => (int) $vehicle->price,
            'currency' => $vehicle->currency ?? 'BRL',
            'zipcode' => $vehicle->zipcode,
            'phone' => $vehicle->phone,
            'description' => $vehicle->description,
        ];

        if ($vehicle->images) {
            $payload['images'] = array_map(fn ($url) => ['url' => $url], $vehicle->images);
        }

        $olxAttributes = $this->buildOlxAttributes($vehicle);
        if (!empty($olxAttributes)) {
            $payload['attributes'] = $olxAttributes;
        }

        return $payload;
    }

    private function buildOlxAttributes(Vehicle $vehicle): array
    {
        $attributes = [];

        if ($vehicle->brand) {
            $attributes[] = ['key' => 'brand', 'value' => $vehicle->brand];
        }
        if ($vehicle->model) {
            $attributes[] = ['key' => 'model', 'value' => $vehicle->model];
        }
        if ($vehicle->year) {
            $attributes[] = ['key' => 'year', 'value' => (string) $vehicle->year];
        }
        if ($vehicle->color) {
            $attributes[] = ['key' => 'color', 'value' => $vehicle->color];
        }
        if ($vehicle->fuel_type) {
            $attributes[] = ['key' => 'fuel_type', 'value' => $vehicle->fuel_type];
        }
        if ($vehicle->transmission) {
            $attributes[] = ['key' => 'transmission', 'value' => $vehicle->transmission];
        }
        if ($vehicle->mileage !== null) {
            $attributes[] = ['key' => 'mileage', 'value' => (string) $vehicle->mileage];
        }
        if ($vehicle->doors) {
            $attributes[] = ['key' => 'doors', 'value' => (string) $vehicle->doors];
        }

        return $attributes;
    }

    private function handleError($response): void
    {
        $body = $response->json();
        $message = $body['message'] ?? 'Unknown error';
        $error = $body['error'] ?? 'OLX_ERROR';

        Log::channel('daily')->error('OLX API Error', [
            'error' => $error,
            'message' => $message,
        ]);

        throw new \RuntimeException("OLX Error [{$error}]: {$message}");
    }
}