<?php

namespace App\Providers;

use App\Contracts\PaymentGatewayContract;
use App\Services\Payments\MidtransGatewayAdapter;
use App\Services\Payments\MockGatewayAdapter;
use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentGatewayContract::class, function () {
            if (config('services.payment_gateway') === 'midtrans' && config('services.midtrans.server_key')) {
                return new MidtransGatewayAdapter;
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
