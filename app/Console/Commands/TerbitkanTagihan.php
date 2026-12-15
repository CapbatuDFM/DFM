<?php

namespace App\Console\Commands;

use App\Services\TagihanService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

#[Signature('tagihan:generate {--bulan= : Periode YYYY-MM, default bulan ini}')]
#[Description('Terbitkan tagihan sewa bulanan untuk semua sewa aktif')]
class TerbitkanTagihan extends Command
{
    public function handle(TagihanService $service): int
    {
        $bulan = $this->option('bulan')
            ? Carbon::createFromFormat('Y-m-d', $this->option('bulan').'-01')
            : now();

        $jumlah = $service->terbitkanBulan($bulan->startOfMonth());

        $this->info("{$jumlah} tagihan baru untuk periode {$bulan->format('Y-m')}.");

        return self::SUCCESS;
    }
}
