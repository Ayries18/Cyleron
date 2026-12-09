<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PromoType;
use App\Models\CartItem;
use App\Models\Promo;
use Illuminate\Support\Collection;

class PromoService
{
    /**
     * @param  Collection<int, CartItem>  $cartItems
     * @return array{promo: Promo, discount: int, label: string}
     */
    public function validateAndCalculate(string $rawCode, Collection $cartItems, int $subtotal, int $shippingCost = 0): array
    {
        $code = strtoupper(trim($rawCode));
        if ($code === '') {
            throw new \InvalidArgumentException('Masukkan kode promo terlebih dahulu.');
        }

        $promo = Promo::query()->where('code', $code)->first();
        if (! $promo || ! $promo->is_active) {
            throw new \InvalidArgumentException('Kode promo tidak ditemukan atau sudah tidak aktif.');
        }

        $now = now();
        if ($promo->starts_at && $now->lt($promo->starts_at)) {
            throw new \InvalidArgumentException('Promo ini belum dimulai.');
        }

        if ($promo->ends_at && $now->gt($promo->ends_at)) {
            throw new \InvalidArgumentException('Kode promo sudah kedaluwarsa.');
        }

        if ($promo->usage_limit !== null && $promo->used_count >= $promo->usage_limit) {
            throw new \InvalidArgumentException('Kuota pemakaian kode promo sudah habis.');
        }

        if ($subtotal < $promo->min_purchase) {
            throw new \InvalidArgumentException(
                'Minimal belanja untuk kode ini adalah Rp'.number_format($promo->min_purchase, 0, ',', '.').'.'
            );
        }

        $discount = match ($promo->type) {
            PromoType::Percentage => $this->calculatePercentage($promo, $subtotal),
            PromoType::Fixed => min($subtotal, $promo->value),
            PromoType::FreeShipping => $shippingCost > 0
                ? ($promo->value > 0 ? min($shippingCost, $promo->value) : $shippingCost)
                : 0,
            PromoType::BuyTwoGetOne => $this->calculateBuyTwoGetOne($cartItems),
        };

        if ($promo->type === PromoType::BuyTwoGetOne && $discount <= 0) {
            throw new \InvalidArgumentException('Promo Beli 2 Gratis 1 membutuhkan minimal 3 item di keranjang.');
        }

        $label = match ($promo->type) {
            PromoType::Percentage => "Diskon {$promo->value}%",
            PromoType::Fixed => 'Potongan Rp'.number_format($discount, 0, ',', '.'),
            PromoType::FreeShipping => $shippingCost > 0 ? 'Gratis Ongkir' : 'Gratis Ongkir (dihitung saat pilih kurir)',
            PromoType::BuyTwoGetOne => 'Promo Beli 2 Gratis 1',
        };

        return [
            'promo' => $promo,
            'discount' => max(0, $discount),
            'label' => $label,
        ];
    }

    private function calculatePercentage(Promo $promo, int $subtotal): int
    {
        $discount = (int) floor(($subtotal * $promo->value) / 100);

        if ($promo->max_discount !== null && $promo->max_discount > 0) {
            $discount = min($discount, $promo->max_discount);
        }

        return min($subtotal, $discount);
    }

    /**
     * @param  Collection<int, CartItem>  $cartItems
     */
    private function calculateBuyTwoGetOne(Collection $cartItems): int
    {
        $unitPrices = [];
        foreach ($cartItems as $item) {
            $price = $item->unitPrice();
            for ($i = 0; $i < $item->quantity; $i++) {
                $unitPrices[] = $price;
            }
        }

        if (count($unitPrices) < 3) {
            return 0;
        }

        sort($unitPrices);
        $freeCount = intdiv(count($unitPrices), 3);

        return (int) array_sum(array_slice($unitPrices, 0, $freeCount));
    }
}
