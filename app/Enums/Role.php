<?php

namespace App\Enums;

enum Role: string
{
    use HasLabel;

    case Manager = 'manager';
    case Penjaga = 'penjaga';
    case Penyewa = 'penyewa';

    public function label(): string
    {
        return match ($this) {
            self::Manager => 'Manager',
            self::Penjaga => 'Penjaga',
            self::Penyewa => 'Penyewa',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Manager => 'info',
            self::Penjaga => 'neutral',
            self::Penyewa => 'neutral',
        };
    }
}
