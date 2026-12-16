<?php

namespace App\Http\Controllers\Publik;

use App\Enums\StatusKamar;
use App\Http\Controllers\Controller;
use App\Models\DaftarTunggu;
use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\View\View;

/**
 * UC04 Lihat Info Kamar & Fasilitas (landing page, ketersediaan langsung dari sistem).
 */
class BerandaController extends Controller
{
    public function __invoke(): View
    {
        $kamar = Kamar::query()->orderBy('kode_kamar')->get();
        $antrean = DaftarTunggu::query()->berjalan()->with('calonPenghuni')->get();

        $tipe = TipeKamar::query()->orderBy('harga_bulanan')->get()->map(function (TipeKamar $t) use ($kamar, $antrean) {
            $kamarTipe = $kamar->where('tipe_kamar_id', $t->id);

            return (object) [
                'model' => $t,
                'jumlah' => $kamarTipe->count(),
                'kosong' => $kamarTipe->where('status', StatusKamar::Kosong)->values(),
                'kodeKamar' => $kamarTipe->groupBy('lantai')->map(fn ($k, $lantai) => $k->pluck('kode_kamar')->join(', ')." (lantai {$lantai})")->join(', '),
                'antre' => $antrean->filter(fn (DaftarTunggu $a) => $a->calonPenghuni->tipe_kamar_id === $t->id)->count(),
                'lantai' => $kamarTipe->pluck('lantai')->unique()->sort()->join(' dan '),
            ];
        });

        return view('publik.beranda', [
            'tipe' => $tipe,
            'totalKamar' => $kamar->count(),
            'tersedia' => $kamar->where('status', StatusKamar::Kosong)->count(),
            'jumlahAntre' => $antrean->count(),
            'fasilitas' => Fasilitas::query()->get(),
        ]);
    }
}
