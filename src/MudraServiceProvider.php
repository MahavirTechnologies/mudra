<?php

namespace Mahavirtech\Mudra;

use Illuminate\Support\ServiceProvider;
use Mahavirtech\Mudra\Console\Commands\MudraInstall;
use Mahavirtech\Mudra\Console\Commands\SyncStudentFeeAssignments;
use Mahavirtech\Mudra\Services\SchoolSettingsService;

class MudraServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/mudra.php',
            'mudra',
        );

        $this->app->singleton(SchoolSettingsService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'mudra');

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/mudra.php' => config_path('mudra.php'),
            ], 'mudra-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'mudra-migrations');

            $this->publishes([
                __DIR__.'/../database/seeders' => database_path('seeders'),
            ], 'mudra-seeders');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/mudra'),
            ], 'mudra-views');

            $this->commands([
                SyncStudentFeeAssignments::class,
                MudraInstall::class,
            ]);
        }
    }
}
