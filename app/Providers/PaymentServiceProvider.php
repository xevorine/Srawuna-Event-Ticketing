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
            if (env('PAYMENT_GATEWAY') === 'midtrans' && config('services.midtrans.server_key')) {
                return new \App\Services\Payments\MidtransGatewayAdapter;
            }
            return new MockGatewayAdapter;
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
