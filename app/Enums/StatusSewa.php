<?php

namespace App\Enums;

enum StatusSewa: string
{
    use HasLabel;

    case Aktif = 'aktif';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Selesai => 'Selesai',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Aktif => 'info',
            self::Selesai => 'neutral',
        };
    }
}
