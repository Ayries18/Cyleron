<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentMethod: string
{
    case Midtrans = 'midtrans';
    case ManualTransfer = 'manual_transfer';
    case Cod = 'cod';

    public function label(): string
    {
        return match ($this) {
            self::Midtrans => 'QRIS / Virtual Account / E-Wallet (Midtrans)',
            self::ManualTransfer => 'Transfer Bank Manual (BCA / BRI / Mandiri)',
            self::Cod => 'COD (Bayar di Tempat)',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Midtrans => 'Midtrans',
            self::ManualTransfer => 'Transfer Manual',
            self::Cod => 'COD',
        };
    }
}
