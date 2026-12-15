<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyewa\KebersihanRequest;
use App\Services\KebersihanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC16 Minta Bersih Kamar «include» Validasi Jam Layanan (08.00–13.00).
 */
class KebersihanController extends Controller
{
    public function index(Request $request, KebersihanService $service): View
    {
        $penghuni = $request->user()->penghuni;
        $slot = $service->daftarSlot();
        $hariIni = today();

        return view('penyewa.kebersihan', [
            'permintaan' => $penghuni?->permintaanKebersihan()->orderByDesc('tanggal')->orderByDesc('id')->limit(10)->get() ?? collect(),
            'layanan' => KebersihanRequest::LAYANAN,
            'slot' => $slot,
            'slotHariIni' => array_values(array_filter($slot, fn ($s) => $service->slotBisaDipilih($hariIni, $s))),
        ]);
    }

    public function store(KebersihanRequest $request, KebersihanService $service): RedirectResponse
    {
        $service->minta($request->user()->penghuni, $request->validated());

        return to_route('penyewa.kebersihan')->with('sukses', 'Permintaan bersih kamar terkirim. Penjaga akan menjadwalkannya.');
    }
}
