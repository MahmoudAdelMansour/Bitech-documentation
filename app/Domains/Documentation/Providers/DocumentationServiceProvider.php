<?php

namespace App\Domains\Documentation\Providers;

use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;
use App\Domains\Documentation\Repositories\DocumentationRepository;
use Illuminate\Support\ServiceProvider;

class DocumentationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            DocumentationRepositoryInterface::class,
            DocumentationRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../routes/routes.php', 'documentation');
    }
}
