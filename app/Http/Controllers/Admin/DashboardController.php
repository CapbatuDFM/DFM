<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTagihan;
use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Services\LaporanService;
use Illuminate\View\View;

/**
 * UC19 Lihat Dashboard: okupansi, antrean, tagihan, stok, hal yang perlu ditindaklanjuti.
 */
class DashboardController extends Controller
{
    public function __invoke(LaporanService $laporan): View
    {
        $tahun = (int) now()->format('Y');

        return view('admin.dashboard', [
            'okupansi' => $laporan->okupansi(),
            'belumLunas' => Tagihan::query()->where('periode', now()->format('Y-m'))->where('status', '!=', StatusTagihan::Lunas)->count(),
            'pemasukan' => $laporan->pemasukanBulanan($tahun),
            'tahun' => $tahun,
            'tindakan' => $laporan->perluTindakan(),
        ]);
    }
}
