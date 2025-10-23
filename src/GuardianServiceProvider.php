<?php

namespace SrDev93\LaravelGuardian;

use Illuminate\Support\ServiceProvider;
use SrDev93\LaravelGuardian\Console\{
    OptimizeCommand,
    ScanSecurityCommand,
    ReportCommand,
    WatchCommand
};

class GuardianServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/guardian.php', 'guardian');

        $this->app->singleton('guardian', function () {
            return new GuardianManager();
        });
    }

    public function boot()
    {
        // Publish config
        $this->publishes([
            __DIR__.'/../config/guardian.php' => config_path('guardian.php'),
        ], 'guardian-config');

        // Migrations
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Register commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                OptimizeCommand::class,
                ScanSecurityCommand::class,
                ReportCommand::class,
                WatchCommand::class,
            ]);
        }
    }
}
