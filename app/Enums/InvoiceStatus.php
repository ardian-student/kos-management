<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case BelumBayar = 'belum_bayar';
    case Sebagian = 'sebagian';
    case Lunas = 'lunas';
    case Menunggak = 'menunggak';

    public function label(): string
    {
        return match ($this) {
            self::BelumBayar => 'Belum bayar',
            self::Sebagian => 'Sebagian',
            self::Lunas => 'Lunas',
            self::Menunggak => 'Menunggak',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::BelumBayar => 'neutral',
            self::Sebagian => 'accent',
            self::Lunas => 'success',
            self::Menunggak => 'danger',
        };
    }
}
