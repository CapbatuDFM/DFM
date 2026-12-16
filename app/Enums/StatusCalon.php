<?php

namespace App\Enums;

enum StatusCalon: string
{
    use HasLabel;

    case Daftar = 'daftar';
    case Survei = 'survei';
    case Dp = 'dp';
    case Antre = 'antre';
    case JadiPenghuni = 'jadi_penghuni';
    case Batal = 'batal';

    public function label(): string
    {
        return match ($this) {
            self::Daftar => 'Baru daftar',
            self::Survei => 'Survei selesai',
            self::Dp => 'DP diperiksa',
            self::Antre => 'Daftar tunggu',
            self::JadiPenghuni => 'Jadi penghuni',
            self::Batal => 'Batal',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Daftar => 'neutral',
            self::Survei => 'info',
            self::Dp => 'warning',
            self::Antre => 'info',
            self::JadiPenghuni => 'success',
            self::Batal => 'danger',
        };
    }
}
