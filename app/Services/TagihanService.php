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

    /**
     * Terbitkan tagihan bulan tertentu untuk semua sewa aktif yang sudah mulai
     * dan kontraknya belum berakhir sebelum bulan itu. Aman dijalankan berulang.
     *
     * @return int jumlah tagihan baru
     */
    public function terbitkanBulan(Carbon $bulan): int
    {
        $awal = $bulan->copy()->startOfMonth();
        $akhir = $bulan->copy()->endOfMonth();

        return Sewa::query()->aktif()
            ->whereDate('tanggal_masuk', '<=', $akhir)
            ->where(fn ($q) => $q->whereNull('tanggal_berakhir')->orWhereDate('tanggal_berakhir', '>=', $awal))
            ->get()
            ->filter(fn (Sewa $sewa) => $this->buatUntuk($sewa, $awal) !== null)
            ->count();
    }

    /**
     * Tagihan belum bayar yang lewat jatuh tempo ditandai terlambat.
     *
     * @return int jumlah tagihan yang ditandai
     */
    public function tandaiTerlambat(): int
    {
        return Tagihan::query()
            ->where('status', StatusTagihan::BelumBayar)
            ->whereDate('jatuh_tempo', '<', today())
            ->update(['status' => StatusTagihan::Terlambat]);
    }

    /** Status tagihan yang belum lunas sesuai jatuh temponya. */
    public function statusBelumLunas(Tagihan $tagihan): StatusTagihan
    {
        return $tagihan->jatuh_tempo->lt(today()) ? StatusTagihan::Terlambat : StatusTagihan::BelumBayar;
    }
}
