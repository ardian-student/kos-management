<?php

namespace App\Enums;

enum RoomStatus: string
{
    case Tersedia = 'tersedia';
    case Terisi = 'terisi';
    case Perawatan = 'perawatan';

    public function label(): string
    {
        return match ($this) {
            self::Tersedia => 'Tersedia',
            self::Terisi => 'Terisi',
            self::Perawatan => 'Perawatan',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Tersedia => 'success',
            self::Terisi => 'neutral',
            self::Perawatan => 'muted',
        };
    }

    public function isBookable(): bool
    {
        return $this === self::Tersedia;
    }
}
