<?php

declare(strict_types=1);

namespace App\Enums;

enum PromoType: string
{
    case Percentage = 'percentage';
    case Fixed = 'fixed';
    case FreeShipping = 'free_shipping';
    case BuyTwoGetOne = 'buy_2_get_1';

    public function label(): string
    {
        return match ($this) {
            self::Percentage => 'Potongan Persen (%)',
            self::Fixed => 'Potongan Nominal (Rp)',
            self::FreeShipping => 'Gratis Ongkir',
            self::BuyTwoGetOne => 'Beli 2 Gratis 1',
        };
    }
}
