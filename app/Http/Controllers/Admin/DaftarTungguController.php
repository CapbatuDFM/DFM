<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusAntrean;
use App\Enums\StatusKamar;
use App\Http\Controllers\Controller;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Services\DaftarTungguService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * UC27 Kelola Daftar Tunggu «extend» UC28 Tawarkan Kamar Kosong.
 */
class DaftarTungguController extends Controller
{
    public function index(DaftarTungguService $service): View
    {
        return view('admin.daftar-tunggu.index', [
            'antrean' => DaftarTunggu::query()->berjalan()->with(['calonPenghuni.tipeKamar', 'calonPenghuni.pembayaranDp', 'kamarDitawarkan'])->get(),
            'tawaran' => $service->tawaranTersedia(),
            'kamarKosong' => Kamar::query()->where('status', StatusKamar::Kosong)->with(['sewa' => fn ($q) => $q->latest('tanggal_keluar')->limit(1)])->orderBy('kode_kamar')->get(),
        ]);
    }

    public function tawarkan(DaftarTunggu $antrean, Kamar $kamar, DaftarTungguService $service): RedirectResponse
    {
        $service->tawarkan($antrean, $kamar);

        $calon = $antrean->calonPenghuni;
        $pesan = "Halo {$calon->nama}, kamar {$kamar->kode_kamar} (Kamar {$kamar->tipeKamar->nama_tipe}) di Renatha Living sudah tersedia untuk Anda sebagai antrean daftar tunggu. Mohon konfirmasi apakah Anda akan mengambil kamar ini.";

        return back()->with('sukses', 'Kamar <b>'.$kamar->kode_kamar.'</b> ditawarkan ke <b>'.e($calon->nama).'</b>. <a href="'.e(wa_link($calon->no_hp, $pesan)).'" target="_blank" rel="noopener">Kabari lewat WhatsApp</a>.');
    }

    public function batalTawaran(DaftarTunggu $antrean, DaftarTungguService $service): RedirectResponse
    {
        abort_unless($antrean->status === StatusAntrean::Ditawarkan, 422);

        $service->batalkanTawaran($antrean);

        return back()->with('sukses', 'Tawaran dibatalkan. Kamar kembali kosong dan '.e($antrean->calonPenghuni->nama).' tetap di antrean.');
    }

    public function keluarkan(DaftarTunggu $antrean, DaftarTungguService $service): RedirectResponse
    {
        abort_unless(in_array($antrean->status, [StatusAntrean::Menunggu, StatusAntrean::Ditawarkan], true), 422);

        $service->keluarkan($antrean);

        return back()->with('sukses', e($antrean->calonPenghuni->nama).' dikeluarkan dari daftar tunggu.');
    }
}
