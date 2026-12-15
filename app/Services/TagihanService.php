<?php

namespace App\Services;

use App\Enums\StatusTagihan;
use App\Models\Sewa;
use App\Models\Tagihan;
use Illuminate\Support\Carbon;

/**
 * Tagihan sewa bulanan per sewa aktif (periode YYYY-MM).
 */
class TagihanService
{
    /** Buat tagihan satu periode untuk satu sewa jika belum ada. */
    public function buatUntuk(Sewa $sewa, Carbon $bulan): ?Tagihan
    {
        $periode = $bulan->format('Y-m');

        if ($sewa->tagihan()->where('periode', $periode)->exists()) {
            return null;
        }

        $hari = min((int) config('renatha.jatuh_tempo_hari'), $bulan->copy()->endOfMonth()->day);
        $jatuhTempo = $bulan->copy()->startOfMonth()->day($hari);

        // Penghuni yang masuk setelah tanggal jatuh tempo diberi waktu 7 hari.
        if ($sewa->tanggal_masuk->isSameMonth($bulan) && $sewa->tanggal_masuk->gte($jatuhTempo)) {
            $jatuhTempo = $sewa->tanggal_masuk->copy()->addDays(7);
        }

        return $sewa->tagihan()->create([
            'periode' => $periode,
            'jumlah' => $sewa->harga_sewa,
            'jatuh_tempo' => $jatuhTempo,
            'status' => StatusTagihan::BelumBayar,
        ]);
    }
}
