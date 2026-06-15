<?php

namespace App\Providers;

use App\Channels\OperationSystems\IOperationSystem;
use App\Channels\OperationSystems\OperationSystemService;
use App\Channels\WebServer\IWebServer;
use App\Channels\WebServer\WebServerService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(IOperationSystem::class, OperationSystemService::class);
        $this->app->singleton(IWebServer::class, WebServerService::class);
    }

    public function boot(): void
    {
        //
    }
}
