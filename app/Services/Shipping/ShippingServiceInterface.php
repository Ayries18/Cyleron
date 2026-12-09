<?php

declare(strict_types=1);

namespace App\Services\Shipping;

interface ShippingServiceInterface
{
    /**
     * @return list<array{province_id: int, province: string}>
     */
    public function provinces(): array;

    /**
     * @return list<array{city_id: int, province_id: int, type: string, city_name: string, postal_code: string}>
     */
    public function cities(int $provinceId): array;

    /**
     * @param  list<string>  $couriers
     * @return list<array{courier: string, courier_name: string, service: string, description: string, etd: string, cost: int}>
     */
    public function calculateRates(
        int $destinationCityId,
        int $weightGrams,
        array $couriers = ['jne', 'jnt', 'sicepat', 'anteraja', 'pos']
    ): array;

    /**
     * @return array{courier: string, tracking_number: string, status: string, manifests: list<array{date: string, description: string, location: string}>}
     */
    public function trackWaybill(string $courier, string $trackingNumber): array;
}
