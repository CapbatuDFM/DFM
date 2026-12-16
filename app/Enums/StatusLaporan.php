<?php

namespace App\Enums;

enum StatusLaporan: string
{
    use HasLabel;

    case Baru = 'baru';
    case Diproses = 'diproses';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Baru => 'Baru',
            self::Diproses => 'Diproses',
            self::Selesai => 'Selesai',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Baru => 'danger',
            self::Diproses => 'warning',
            self::Selesai => 'success',
        };
    }
}
