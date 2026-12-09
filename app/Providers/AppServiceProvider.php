<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Shipping\LocalShippingService;
use App\Services\Shipping\RajaOngkirService;
use App\Services\Shipping\ShippingServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ShippingServiceInterface::class, function ($app): ShippingServiceInterface {
            $fallback = $app->make(LocalShippingService::class);
            if (! empty(config('cyleron.rajaongkir.api_key'))) {
                return new RajaOngkirService($fallback);
            }

            return $fallback;
        });
    }

    public function boot(): void
    {
        //
    }
}
