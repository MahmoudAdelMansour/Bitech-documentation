<?php

namespace App\Domains\User\Providers;

use App\Domains\User\Repositories\Contracts\DeveloperRepositoryInterface;
use App\Domains\User\Repositories\Contracts\PermissionRepositoryInterface;
use App\Domains\User\Repositories\Contracts\RoleRepositoryInterface;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use App\Domains\User\Repositories\DeveloperRepository;
use App\Domains\User\Repositories\PermissionRepository;
use App\Domains\User\Repositories\RoleRepository;
use App\Domains\User\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class,
        );
        $this->app->bind(
            RoleRepositoryInterface::class,
            RoleRepository::class,
        );
        $this->app->bind(
            permissionRepositoryInterface::class,
            PermissionRepository::class,
        );
        $this->app->bind(
            DeveloperRepositoryInterface::class,
            DeveloperRepository::class,
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../routes/user.php' , 'users');
    }
}
