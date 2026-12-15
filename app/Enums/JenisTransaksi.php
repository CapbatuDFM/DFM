<?php

namespace App\Enums;

enum JenisTransaksi: string
{
    use HasLabel;

    case Masuk = 'masuk';
    case Keluar = 'keluar';

    public function label(): string
    {
        return match ($this) {
            self::Masuk => 'Masuk',
            self::Keluar => 'Keluar',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Masuk => 'info',
            self::Keluar => 'neutral',
        };
    }
}
