<?php

namespace App\Console\Commands;

use App\Services\TagihanService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('tagihan:tandai-terlambat')]
#[Description('Tandai tagihan belum bayar yang lewat jatuh tempo sebagai terlambat')]
class TandaiTagihanTerlambat extends Command
{
    public function handle(TagihanService $service): int
    {
        $this->info($service->tandaiTerlambat().' tagihan ditandai terlambat.');

        return self::SUCCESS;
    }
}
