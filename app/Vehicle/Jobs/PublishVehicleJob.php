<?php

namespace App\Vehicle\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Vehicle\Models\Vehicle;
use App\Integration\Models\Integration;
use App\Publication\Models\Publication;
use App\Integration\Services\MarketplaceService;
use Illuminate\Support\Facades\Log;

class PublishVehicleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;
    public int $backoff = 60;

    public function __construct(
        public Vehicle $vehicle,
        public Integration $integration
    ) {}

    public function handle(MarketplaceService $marketplaceService): void
    {
        $publication = Publication::updateOrCreate(
            ['vehicle_id' => $this->vehicle->id, 'integration_id' => $this->integration->id],
            ['status' => 'pending', 'retry_count' => 0]
        );

        try {
            Log::info('Publishing vehicle', ['vehicle_id' => $this->vehicle->id, 'integration' => $this->integration->provider]);
            $externalId = $marketplaceService->publish($this->vehicle, $this->integration);

            $publication->update([
                'external_id' => $externalId,
                'status' => 'published',
                'error_message' => null,
            ]);

            $this->vehicle->update(['status' => 'published']);
        } catch (\Exception $e) {
            $this->handleFailure($publication, $e);
        }
    }

    private function handleFailure(Publication $publication, \Exception $e): void
    {
        $publication->increment('retry_count');
        $publication->update(['error_message' => $e->getMessage(), 'status' => 'failed']);
        throw $e;
    }

    public function failed(\Throwable $exception): void
    {
        Publication::where('vehicle_id', $this->vehicle->id)
            ->where('integration_id', $this->integration->id)
            ->update(['status' => 'failed', 'error_message' => $exception->getMessage()]);
    }
}