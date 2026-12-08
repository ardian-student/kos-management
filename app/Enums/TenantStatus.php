<?php

namespace App\Enums;

enum TenantStatus: string
{
    case Aktif = 'aktif';
    case Keluar = 'keluar';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Keluar => 'Sudah keluar',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Aktif => 'success',
            self::Keluar => 'muted',
        };
    }
}
