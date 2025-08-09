<?php

namespace Fereydooni\MoneyPort;

use Fereydooni\MoneyPort\Services\PaymentManager;
use Illuminate\Support\ServiceProvider;

class MoneyPortServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/money-port.php', 'money-port'
        );

        $this->app->singleton('money-port', function ($app) {
            return new PaymentManager();
        });

        $this->app->alias('money-port', PaymentManager::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/money-port.php' => config_path('money-port.php'),
            ], 'money-port-config');
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return ['money-port'];
    }
}
