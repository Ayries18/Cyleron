<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case WaitingVerification = 'waiting_verification';
    case Paid = 'paid';
    case Expired = 'expired';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Belum Dibayar',
            self::WaitingVerification => 'Menunggu Verifikasi',
            self::Paid => 'Lunas',
            self::Expired => 'Kedaluwarsa',
            self::Failed => 'Gagal',
            self::Refunded => 'Dikembalikan',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Unpaid => '',
            self::WaitingVerification => 'badge--pending',
            self::Paid => 'badge--done',
            self::Expired => 'badge--cancel',
            self::Failed => 'badge--cancel',
            self::Refunded => 'badge--process',
        };
    }
}
