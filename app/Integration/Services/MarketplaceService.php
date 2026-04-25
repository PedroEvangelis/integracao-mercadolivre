<?php

namespace App\Integration\Services;

use App\Vehicle\Models\Vehicle;
use App\Integration\Models\Integration;
use App\Integration\Adapters\MercadoLibreAdapter;
use App\Integration\Adapters\OlxAdapter;

class MarketplaceService
{
    public function publish(Vehicle $vehicle, Integration $integration): string
    {
        $adapter = $this->getAdapter($integration->provider);

        return $adapter->publish($vehicle, $integration);
    }

    private function getAdapter(string $provider): MarketplaceAdapterInterface
    {
        return match ($provider) {
            'ml' => new MercadoLibreAdapter(),
            'olx' => new OlxAdapter(),
            default => throw new \InvalidArgumentException("Provider not supported: {$provider}"),
        };
    }
}