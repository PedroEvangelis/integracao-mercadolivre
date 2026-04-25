<?php

namespace App\Integration\Services;

use App\Vehicle\Models\Vehicle;
use App\Integration\Models\Integration;

interface MarketplaceAdapterInterface
{
    public function publish(Vehicle $vehicle, Integration $integration): string;
    public function update(Vehicle $vehicle, Integration $integration, string $externalId): string;
    public function delete(Integration $integration, string $externalId): void;
}