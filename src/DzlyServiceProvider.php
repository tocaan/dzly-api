<?php

declare(strict_types=1);

namespace Dzly;

use Illuminate\Support\ServiceProvider;

class DzlyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/dzly.php',
            'dzly'
        );

        $this->app->singleton(Dzly::class, function ($app) {
            return new Dzly(
                baseUrl: config('dzly.base_url'),
                token: config('dzly.token')
            );
        });

        $this->app->alias(Dzly::class, 'dzly');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/dzly.php' => config_path('dzly.php'),
            ], 'dzly-config');
        }
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            Dzly::class,
            'dzly',
        ];
    }
}

