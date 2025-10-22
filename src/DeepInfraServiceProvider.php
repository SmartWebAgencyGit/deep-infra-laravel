<?php

namespace SmartWebAgency\LaravelDeepInfra;

use Illuminate\Support\ServiceProvider;

class DeepInfraServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/deepinfra.php', 'deepinfra'
        );

        $this->app->singleton('deepinfra', function ($app) {
            $apiKey = config('deepinfra.api_key');

            if (empty($apiKey)) {
                throw new \RuntimeException(
                    'DeepInfra API key not configured. Please set DEEPINFRA_API_KEY in your .env file.'
                );
            }

            return new DeepInfraClient($apiKey);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/deepinfra.php' => config_path('deepinfra.php'),
            ], 'deepinfra-config');
        }
    }
}
