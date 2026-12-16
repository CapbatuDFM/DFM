<?php

namespace App\Http\Controllers\Penyewa;

use App\Enums\StatusLaporan;
use App\Enums\StatusTagihan;
use App\Http\Controllers\Controller;
use App\Services\PengumumanService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Beranda portal penyewa: tagihan berjalan, laporan aktif, kontrak kamar.
 */
class BerandaController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $penghuni = $user->penghuni;
        $sewa = $penghuni?->sewaAktif()->with('kamar.tipeKamar')->first();

        $tagihan = $sewa?->tagihan()
            ->whereIn('status', [StatusTagihan::Terlambat, StatusTagihan::BelumBayar, StatusTagihan::Menunggu])
            ->orderBy('periode')
            ->first();

        $laporan = $penghuni?->laporanKerusakan()
            ->whereIn('status', [StatusLaporan::Baru, StatusLaporan::Diproses])
            ->latest('tanggal_lapor')
            ->first();

        $jam = (int) now()->format('G');

        return view('penyewa.beranda', [
            'user' => $user,
            'salam' => match (true) {
                $jam < 11 => 'Selamat pagi,',
                $jam < 15 => 'Selamat siang,',
                $jam < 19 => 'Selamat sore,',
                default => 'Selamat malam,',
            },
            'sewa' => $sewa,
            'tagihan' => $tagihan,
            'laporan' => $laporan,
            'adaNotifikasi' => $user->notifikasi()->belumDibaca()->exists(),
            'pengumuman' => $user->notifikasi()
                ->where('jenis', PengumumanService::JENIS_NOTIFIKASI)
                ->where('created_at', '>=', now()->subDays(7))
                ->first(),
        ]);
    }
}
