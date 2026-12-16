<?php

namespace App\Enums;

enum MetodeBayar: string
{
    use HasLabel;

    case Transfer = 'transfer';
    case Tunai = 'tunai';

    public function label(): string
    {
        return match ($this) {
            self::Transfer => 'Transfer',
            self::Tunai => 'Tunai',
        };
    }

    /** Nada badge: success (hijau, hanya lunas/berhasil), warning, danger, info, neutral. */
    public function tone(): string
    {
        return match ($this) {
            self::Transfer => 'neutral',
            self::Tunai => 'neutral',
        };
    }
}
