<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\CQRS\CommandBus;
use App\CQRS\QueryBus;

class CQRSServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CommandBus::class, fn() => new CommandBus());
        $this->app->singleton(QueryBus::class, fn() => new QueryBus());
    }

    public function boot() {}
}
