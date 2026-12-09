<?php

declare(strict_types=1);

namespace App\Services\Shipping;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class RajaOngkirService implements ShippingServiceInterface
{
    public function __construct(
        private readonly LocalShippingService $fallback,
    ) {}

    public function provinces(): array
    {
        $apiKey = (string) config('cyleron.rajaongkir.api_key');
        if ($apiKey === '') {
            return $this->fallback->provinces();
        }

        return Cache::remember('rajaongkir:provinces', now()->addDays(7), function () use ($apiKey): array {
            try {
                $response = Http::withHeaders(['key' => $apiKey])
                    ->timeout(8)
                    ->get(rtrim((string) config('cyleron.rajaongkir.base_url'), '/').'/destination/province');

                if ($response->successful() && is_array($response->json('data'))) {
                    return array_values(array_map(fn (array $row): array => [
                        'province_id' => (int) ($row['id'] ?? $row['province_id'] ?? 0),
                        'province' => (string) ($row['name'] ?? $row['province'] ?? ''),
                    ], $response->json('data')));
                }
            } catch (\Throwable $e) {
                logger()->warning('RajaOngkir provinces fallback used', ['error' => $e->getMessage()]);
            }

            return $this->fallback->provinces();
        });
    }

    public function cities(int $provinceId): array
    {
        $apiKey = (string) config('cyleron.rajaongkir.api_key');
        if ($apiKey === '') {
            return $this->fallback->cities($provinceId);
        }

        return Cache::remember("rajaongkir:cities:{$provinceId}", now()->addDays(7), function () use ($apiKey, $provinceId): array {
            try {
                $response = Http::withHeaders(['key' => $apiKey])
                    ->timeout(8)
                    ->get(rtrim((string) config('cyleron.rajaongkir.base_url'), '/')."/destination/city/{$provinceId}");

                if ($response->successful() && is_array($response->json('data'))) {
                    return array_values(array_map(fn (array $row): array => [
                        'city_id' => (int) ($row['id'] ?? $row['city_id'] ?? 0),
                        'province_id' => $provinceId,
                        'type' => (string) ($row['type'] ?? ''),
                        'city_name' => (string) ($row['name'] ?? $row['city_name'] ?? ''),
                        'postal_code' => (string) ($row['postal_code'] ?? ''),
                    ], $response->json('data')));
                }
            } catch (\Throwable $e) {
                logger()->warning('RajaOngkir cities fallback used', ['error' => $e->getMessage()]);
            }

            return $this->fallback->cities($provinceId);
        });
    }

    public function calculateRates(
        int $destinationCityId,
        int $weightGrams,
        array $couriers = ['jne', 'jnt', 'sicepat', 'anteraja', 'pos']
    ): array {
        $apiKey = (string) config('cyleron.rajaongkir.api_key');
        if ($apiKey === '') {
            return $this->fallback->calculateRates($destinationCityId, $weightGrams, $couriers);
        }

        $origin = (int) config('cyleron.rajaongkir.origin_city_id', 153);
        $weight = max(1, $weightGrams);
        $cacheKey = sprintf('rajaongkir:cost:%d:%d:%d:%s', $origin, $destinationCityId, $weight, implode('-', $couriers));

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($apiKey, $origin, $destinationCityId, $weight, $couriers): array {
            try {
                $response = Http::asForm()
                    ->withHeaders(['key' => $apiKey])
                    ->timeout(10)
                    ->post(rtrim((string) config('cyleron.rajaongkir.base_url'), '/').'/calculate/domestic-cost', [
                        'origin' => $origin,
                        'destination' => $destinationCityId,
                        'weight' => $weight,
                        'courier' => implode(':', $couriers),
                    ]);

                if ($response->successful() && is_array($response->json('data'))) {
                    $rates = [];
                    foreach ($response->json('data') as $row) {
                        $rates[] = [
                            'courier' => strtolower((string) ($row['code'] ?? '')),
                            'courier_name' => (string) ($row['name'] ?? strtoupper((string) ($row['code'] ?? ''))),
                            'service' => (string) ($row['service'] ?? 'REG'),
                            'description' => (string) ($row['description'] ?? ''),
                            'etd' => (string) ($row['etd'] ?? '2-4 hari'),
                            'cost' => (int) ($row['cost'] ?? 0),
                        ];
                    }

                    if ($rates !== []) {
                        return $rates;
                    }
                }
            } catch (\Throwable $e) {
                logger()->warning('RajaOngkir rate calculation fallback used', ['error' => $e->getMessage()]);
            }

            return $this->fallback->calculateRates($destinationCityId, $weight, $couriers);
        });
    }

    public function trackWaybill(string $courier, string $trackingNumber): array
    {
        return $this->fallback->trackWaybill($courier, $trackingNumber);
    }
}
