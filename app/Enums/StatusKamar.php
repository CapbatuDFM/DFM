<?php

namespace App\Enums;

enum StatusKamar: string
{
    use HasLabel;

    case Kosong = 'kosong';
    case Terisi = 'terisi';
    case Ditawarkan = 'ditawarkan';
    case Perbaikan = 'perbaikan';

    public function label(): string
    {
        return match ($this) {
            self::Kosong => 'Kosong',
            self::Terisi => 'Terisi',
            self::Ditawarkan => 'Ditawarkan',
            self::Perbaikan => 'Perbaikan',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Kosong => 'info',
            self::Terisi => 'neutral',
            self::Ditawarkan => 'warning',
            self::Perbaikan => 'danger',
        };
    }
}
