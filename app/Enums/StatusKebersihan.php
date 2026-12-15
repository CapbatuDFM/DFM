<?php

namespace App\Enums;

enum StatusKebersihan: string
{
    use HasLabel;

    case Diminta = 'diminta';
    case Dijadwalkan = 'dijadwalkan';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Diminta => 'Diminta',
            self::Dijadwalkan => 'Dijadwalkan',
            self::Selesai => 'Selesai',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Diminta => 'warning',
            self::Dijadwalkan => 'info',
            self::Selesai => 'success',
        };
    }
}
