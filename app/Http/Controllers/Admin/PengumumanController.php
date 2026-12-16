<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengumumanRequest;
use App\Models\Kamar;
use App\Models\Pengumuman;
use App\Services\PengumumanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Kirim pengumuman ke penghuni (semua atau per lantai), mis. "Air lantai 2 sudah diisi".
 */
class PengumumanController extends Controller
{
    public function index(PengumumanService $layanan): View
    {
        $lantai = Kamar::query()->distinct()->orderBy('lantai')->pluck('lantai');

        return view('admin.pengumuman.index', [
            'lantai' => $lantai,
            'jumlahPenerima' => $lantai->mapWithKeys(fn ($l) => [$l => $layanan->penerima($l)->count()])
                ->put('semua', $layanan->penerima(null)->count()),
            'riwayat' => Pengumuman::query()->with('pengirim')->latest()->limit(30)->get(),
        ]);
    }

    public function store(PengumumanRequest $request, PengumumanService $layanan): RedirectResponse
    {
        $pengumuman = $layanan->kirim(
            $request->user(),
            $request->validated('judul'),
            $request->validated('pesan'),
            $request->lantai(),
        );

        if ($pengumuman->jumlah_penerima === 0) {
            return back()->with('gagal', 'Pengumuman tersimpan, tetapi belum ada penghuni aktif di '.strtolower($pengumuman->targetLabel()).'.');
        }

        return back()->with('sukses', 'Pengumuman terkirim ke <b>'.$pengumuman->jumlah_penerima.' penghuni</b> ('.strtolower($pengumuman->targetLabel()).').');
    }
}
