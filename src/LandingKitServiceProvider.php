<?php

namespace Alxtexh\LandingKit;

use Illuminate\Support\ServiceProvider;
use Alxtexh\LandingKit\Console\InstallCommand;

class LandingKitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/landing-kit.php',
            'landing-kit'
        );
    }

    public function boot(): void
    {
        // Load views under the "landing-kit" namespace
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'landing-kit');

        // Register artisan command
        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);

            // Publish config
            $this->publishes([
                __DIR__ . '/../config/landing-kit.php' => config_path('landing-kit.php'),
            ], 'landing-kit-config');

            // Publish views (for full customisation)
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/landing-kit'),
            ], 'landing-kit-views');
        }

        // Register routes (opt-in via config)
        if (config('landing-kit.register_routes', true)) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        }
    }
}
