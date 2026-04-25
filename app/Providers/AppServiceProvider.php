<?php

namespace App\Providers;

use App\Integration\Models\Integration;
use App\Policies\IntegrationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Integration::class, IntegrationPolicy::class);
    }
}