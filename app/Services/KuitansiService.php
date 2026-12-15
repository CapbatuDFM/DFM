<?php

namespace App\Services;

use App\Models\Pembayaran;
use Illuminate\Support\Carbon;

class KuitansiService
{
    /** Nomor kuitansi berurutan per bulan, mis. "KW-202612-0007". */
    public function nomorBaru(?Carbon $tanggal = null): string
    {
        $awalan = 'KW-'.($tanggal ?? now())->format('Ym').'-';

        $terakhir = Pembayaran::query()
            ->where('no_kuitansi', 'like', $awalan.'%')
            ->orderByDesc('no_kuitansi')
            ->value('no_kuitansi');

        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $awalan.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
