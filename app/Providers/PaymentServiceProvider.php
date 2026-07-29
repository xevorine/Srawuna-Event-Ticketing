<?php

namespace App\Providers;

use App\Contracts\PaymentGatewayContract;
use App\Services\Payments\MockGatewayAdapter;
use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentGatewayContract::class, function ($app) {
            // Here you can conditionally return different adapters
            // based on config, e.g., if (config('services.midtrans.enabled')) return new MidtransAdapter;
            return new MockGatewayAdapter();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
