<?php

namespace App\Domains\Shared\Providers;

use App\Domains\API\Repositories\Contracts\ApiKeyRepositoryInterface;
use App\Domains\Shared\Repositories\Contracts\BaseRepository;
use App\Domains\Shared\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class BaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            BaseRepositoryInterface::class,
            BaseRepository::class,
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
