<?php

namespace App\Enums;

enum StatusSurvei: string
{
    use HasLabel;

    case Dijadwalkan = 'dijadwalkan';
    case Selesai = 'selesai';
    case Batal = 'batal';

    public function label(): string
    {
        return match ($this) {
            self::Dijadwalkan => 'Dijadwalkan',
            self::Selesai => 'Selesai',
            self::Batal => 'Batal',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Dijadwalkan => 'warning',
            self::Selesai => 'success',
            self::Batal => 'danger',
        };
    }
}
