<?php

namespace App\Domains\Documentation\Providers;

use App\Domains\Documentation\Models\Subscribe;
use App\Domains\Documentation\Observer\DeveloperObserver;
use App\Domains\Documentation\Observer\SubScripbeObserver;
use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;
use App\Domains\Documentation\Repositories\Contracts\PackageRepositoryInterface;
use App\Domains\Documentation\Repositories\DocumentationRepository;
use App\Domains\Documentation\Repositories\PackageRepository;
use App\Domains\User\Models\Developer;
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

        $this->app->bind(
            PackageRepositoryInterface::class,
            PackageRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../routes/routes.php', 'documentation');
        Developer::observe(DeveloperObserver::class);
        Subscribe::observe(SubScripbeObserver::class);
    }
}
