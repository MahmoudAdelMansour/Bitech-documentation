<?php

namespace App\Domains\API\Providers;

use App\Domains\API\Repositories\ApiKeyKeyRepository;
use App\Domains\API\Repositories\Contracts\ApiKeyRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class ApiKeyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            ApiKeyRepositoryInterface::class,
            ApiKeyKeyRepository::class,
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
