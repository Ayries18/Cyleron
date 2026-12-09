<?php

declare(strict_types=1);

namespace App\Services\Shipping;

class LocalShippingService implements ShippingServiceInterface
{
    /**
     * @var list<array{province_id: int, province: string}>
     */
    private const PROVINCES = [
        ['province_id' => 6, 'province' => 'DKI Jakarta'],
        ['province_id' => 9, 'province' => 'Jawa Barat'],
        ['province_id' => 3, 'province' => 'Banten'],
        ['province_id' => 10, 'province' => 'Jawa Tengah'],
        ['province_id' => 5, 'province' => 'DI Yogyakarta'],
        ['province_id' => 11, 'province' => 'Jawa Timur'],
        ['province_id' => 1, 'province' => 'Bali'],
        ['province_id' => 34, 'province' => 'Sumatera Utara'],
        ['province_id' => 33, 'province' => 'Sumatera Selatan'],
        ['province_id' => 28, 'province' => 'Sulawesi Selatan'],
        ['province_id' => 15, 'province' => 'Kalimantan Timur'],
    ];

    /**
     * @var list<array{city_id: int, province_id: int, type: string, city_name: string, postal_code: string, zone_multiplier: float}>
     */
    private const CITIES = [
        ['city_id' => 153, 'province_id' => 6, 'type' => 'Kota', 'city_name' => 'Jakarta Selatan', 'postal_code' => '12730', 'zone_multiplier' => 1.0],
        ['city_id' => 152, 'province_id' => 6, 'type' => 'Kota', 'city_name' => 'Jakarta Pusat', 'postal_code' => '10110', 'zone_multiplier' => 1.0],
        ['city_id' => 151, 'province_id' => 6, 'type' => 'Kota', 'city_name' => 'Jakarta Barat', 'postal_code' => '11220', 'zone_multiplier' => 1.0],
        ['city_id' => 154, 'province_id' => 6, 'type' => 'Kota', 'city_name' => 'Jakarta Timur', 'postal_code' => '13330', 'zone_multiplier' => 1.0],
        ['city_id' => 155, 'province_id' => 6, 'type' => 'Kota', 'city_name' => 'Jakarta Utara', 'postal_code' => '14140', 'zone_multiplier' => 1.0],

        ['city_id' => 23, 'province_id' => 9, 'type' => 'Kota', 'city_name' => 'Bandung', 'postal_code' => '40111', 'zone_multiplier' => 1.2],
        ['city_id' => 55, 'province_id' => 9, 'type' => 'Kota', 'city_name' => 'Bekasi', 'postal_code' => '17121', 'zone_multiplier' => 1.05],
        ['city_id' => 79, 'province_id' => 9, 'type' => 'Kota', 'city_name' => 'Bogor', 'postal_code' => '16119', 'zone_multiplier' => 1.1],
        ['city_id' => 115, 'province_id' => 9, 'type' => 'Kota', 'city_name' => 'Depok', 'postal_code' => '16416', 'zone_multiplier' => 1.05],

        ['city_id' => 456, 'province_id' => 3, 'type' => 'Kota', 'city_name' => 'Tangerang', 'postal_code' => '15111', 'zone_multiplier' => 1.05],
        ['city_id' => 457, 'province_id' => 3, 'type' => 'Kota', 'city_name' => 'Tangerang Selatan', 'postal_code' => '15411', 'zone_multiplier' => 1.05],
        ['city_id' => 402, 'province_id' => 3, 'type' => 'Kota', 'city_name' => 'Serang', 'postal_code' => '42111', 'zone_multiplier' => 1.25],

        ['city_id' => 399, 'province_id' => 10, 'type' => 'Kota', 'city_name' => 'Semarang', 'postal_code' => '50135', 'zone_multiplier' => 1.6],
        ['city_id' => 445, 'province_id' => 10, 'type' => 'Kota', 'city_name' => 'Surakarta (Solo)', 'postal_code' => '57111', 'zone_multiplier' => 1.7],

        ['city_id' => 501, 'province_id' => 5, 'type' => 'Kota', 'city_name' => 'Yogyakarta', 'postal_code' => '55111', 'zone_multiplier' => 1.7],
        ['city_id' => 419, 'province_id' => 5, 'type' => 'Kabupaten', 'city_name' => 'Sleman', 'postal_code' => '55511', 'zone_multiplier' => 1.75],

        ['city_id' => 444, 'province_id' => 11, 'type' => 'Kota', 'city_name' => 'Surabaya', 'postal_code' => '60119', 'zone_multiplier' => 1.85],
        ['city_id' => 256, 'province_id' => 11, 'type' => 'Kota', 'city_name' => 'Malang', 'postal_code' => '65112', 'zone_multiplier' => 2.0],

        ['city_id' => 114, 'province_id' => 1, 'type' => 'Kota', 'city_name' => 'Denpasar', 'postal_code' => '80111', 'zone_multiplier' => 2.4],
        ['city_id' => 278, 'province_id' => 34, 'type' => 'Kota', 'city_name' => 'Medan', 'postal_code' => '20111', 'zone_multiplier' => 2.8],
        ['city_id' => 327, 'province_id' => 33, 'type' => 'Kota', 'city_name' => 'Palembang', 'postal_code' => '30111', 'zone_multiplier' => 2.3],
        ['city_id' => 254, 'province_id' => 28, 'type' => 'Kota', 'city_name' => 'Makassar', 'postal_code' => '90111', 'zone_multiplier' => 3.2],
        ['city_id' => 19, 'province_id' => 15, 'type' => 'Kota', 'city_name' => 'Balikpapan', 'postal_code' => '76111', 'zone_multiplier' => 3.0],
    ];

    public function provinces(): array
    {
        return self::PROVINCES;
    }

    public function cities(int $provinceId): array
    {
        return array_values(array_map(
            fn (array $city): array => [
                'city_id' => $city['city_id'],
                'province_id' => $city['province_id'],
                'type' => $city['type'],
                'city_name' => $city['type'].' '.$city['city_name'],
                'postal_code' => $city['postal_code'],
            ],
            array_filter(self::CITIES, fn (array $city): bool => $city['province_id'] === $provinceId)
        ));
    }

    public function calculateRates(
        int $destinationCityId,
        int $weightGrams,
        array $couriers = ['jne', 'jnt', 'sicepat', 'anteraja', 'pos']
    ): array {
        $kg = max(1, (int) ceil(max(1, $weightGrams) / 1000));
        $multiplier = 1.8;

        foreach (self::CITIES as $city) {
            if ($city['city_id'] === $destinationCityId) {
                $multiplier = $city['zone_multiplier'];
                break;
            }
        }

        $catalog = [
            'jne' => [
                ['courier' => 'jne', 'courier_name' => 'JNE', 'service' => 'REG', 'description' => 'Layanan Reguler', 'etd' => $multiplier <= 1.2 ? '1-2 hari' : '2-4 hari', 'base' => 10000],
                ['courier' => 'jne', 'courier_name' => 'JNE', 'service' => 'YES', 'description' => 'Yakin Esok Sampai', 'etd' => '1 hari', 'base' => 18000],
            ],
            'jnt' => [
                ['courier' => 'jnt', 'courier_name' => 'J&T Express', 'service' => 'EZ', 'description' => 'Reguler Express', 'etd' => $multiplier <= 1.2 ? '1-2 hari' : '2-3 hari', 'base' => 10500],
            ],
            'sicepat' => [
                ['courier' => 'sicepat', 'courier_name' => 'SiCepat', 'service' => 'REG', 'description' => 'Layanan Reguler', 'etd' => $multiplier <= 1.2 ? '1-2 hari' : '2-3 hari', 'base' => 9500],
                ['courier' => 'sicepat', 'courier_name' => 'SiCepat', 'service' => 'BEST', 'description' => 'Besok Sampai Tujuan', 'etd' => '1 hari', 'base' => 16500],
            ],
            'anteraja' => [
                ['courier' => 'anteraja', 'courier_name' => 'AnterAja', 'service' => 'Reguler', 'description' => 'Pengiriman Reguler', 'etd' => $multiplier <= 1.2 ? '1-2 hari' : '2-4 hari', 'base' => 9000],
            ],
            'pos' => [
                ['courier' => 'pos', 'courier_name' => 'Pos Indonesia', 'service' => 'Pos Reguler', 'description' => 'Pos Kilat Khusus', 'etd' => $multiplier <= 1.2 ? '2-3 hari' : '3-5 hari', 'base' => 8500],
            ],
        ];

        $rates = [];
        foreach ($couriers as $courierCode) {
            $code = strtolower($courierCode);
            if (! isset($catalog[$code])) {
                continue;
            }
            foreach ($catalog[$code] as $svc) {
                $rawCost = (int) round($svc['base'] * $multiplier * $kg);
                $cost = (int) (ceil($rawCost / 500) * 500);
                $rates[] = [
                    'courier' => $svc['courier'],
                    'courier_name' => $svc['courier_name'],
                    'service' => $svc['service'],
                    'description' => $svc['description'],
                    'etd' => $svc['etd'],
                    'cost' => $cost,
                ];
            }
        }

        return $rates;
    }

    public function trackWaybill(string $courier, string $trackingNumber): array
    {
        return [
            'courier' => strtoupper($courier),
            'tracking_number' => $trackingNumber,
            'status' => 'ON PROCESS',
            'manifests' => [
                [
                    'date' => now()->subDays(1)->format('d M Y, H:i'),
                    'description' => 'Paket telah diserahkan ke gerai '.strtoupper($courier).' Jakarta Selatan',
                    'location' => 'Jakarta Selatan',
                ],
                [
                    'date' => now()->subHours(8)->format('d M Y, H:i'),
                    'description' => 'Paket sedang dalam perjalanan menuju hub kota tujuan',
                    'location' => 'Sortation Center',
                ],
                [
                    'date' => now()->subHours(2)->format('d M Y, H:i'),
                    'description' => 'Paket telah tiba di gudang tujuan dan siap diantar kurir',
                    'location' => 'Hub Tujuan',
                ],
            ],
        ];
    }
}
