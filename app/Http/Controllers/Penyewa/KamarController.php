<?php

namespace App\Http\Controllers\Penyewa;

use App\Enums\StatusLaporan;
use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC13 Lihat Kamar Saya: info kamar, kontrak, fasilitas, kondisi barang di kamar.
 */
class KamarController extends Controller
{
    public function __invoke(Request $request): View
    {
        $penghuni = $request->user()->penghuni;
        $sewa = $penghuni?->sewaAktif()->with('kamar.tipeKamar')->first();

        $barangRusak = $penghuni?->laporanKerusakan()
            ->whereIn('status', [StatusLaporan::Baru, StatusLaporan::Diproses])
            ->whereNotNull('barang')
            ->pluck('barang')
            ->all() ?? [];

        return view('penyewa.kamar', [
            'sewa' => $sewa,
            'barangKamar' => $sewa?->kamar->tipeKamar->daftarFasilitas() ?? [],
            'barangRusak' => $barangRusak,
            'fasilitasBersama' => Fasilitas::query()->pluck('nama'),
        ]);
    }
}
