<?php

namespace App\Enums;

enum StatusTagihan: string
{
    use HasLabel;

    case BelumBayar = 'belum_bayar';
    case Menunggu = 'menunggu';
    case Lunas = 'lunas';
    case Terlambat = 'terlambat';

    public function label(): string
    {
        return match ($this) {
            self::BelumBayar => 'Belum bayar',
            self::Menunggu => 'Menunggu verifikasi',
            self::Lunas => 'Lunas',
            self::Terlambat => 'Terlambat',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::BelumBayar => 'danger',
            self::Menunggu => 'warning',
            self::Lunas => 'success',
            self::Terlambat => 'danger',
        };
    }
}
