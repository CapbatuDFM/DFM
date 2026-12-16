<?php

namespace App\Enums;

enum StatusAntrean: string
{
    use HasLabel;

    case Menunggu = 'menunggu';
    case Ditawarkan = 'ditawarkan';
    case Diterima = 'diterima';
    case Batal = 'batal';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu',
            self::Ditawarkan => 'Ditawarkan',
            self::Diterima => 'Diterima',
            self::Batal => 'Batal',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Menunggu => 'neutral',
            self::Ditawarkan => 'warning',
            self::Diterima => 'success',
            self::Batal => 'danger',
        };
    }
}
