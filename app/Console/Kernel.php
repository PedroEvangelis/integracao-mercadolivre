<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            $integrations = \App\Integration\Models\Integration::where('is_active', true)
                ->where('expires_at', '<=', now()->addMinutes(10))
                ->where('expires_at', '>', now())
                ->get();

            foreach ($integrations as $integration) {
                try {
                    $result = app(\App\Integration\Services\OAuthService::class)->refreshToken($integration);

                    Log::channel('daily')->info('Token refresh scheduled', [
                        'integration_id' => $integration->id,
                        'provider' => $integration->provider,
                        'success' => $result,
                    ]);
                } catch (\Exception $e) {
                    Log::channel('daily')->error('Token refresh scheduled failed', [
                        'integration_id' => $integration->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        })->hourly();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}