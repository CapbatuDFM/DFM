<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyewa\LaporanKerusakanRequest;
use App\Models\LaporanKerusakan;
use App\Services\LaporanKerusakanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * UC14 Lapor Kerusakan «extend» Unggah Foto, UC15 Lihat Status Laporan.
 */
class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $penghuni = $request->user()->penghuni;

        return view('penyewa.laporan.index', [
            'laporan' => $penghuni?->laporanKerusakan()->latest('tanggal_lapor')->get() ?? collect(),
            'barangKamar' => $penghuni?->sewaAktif?->kamar->tipeKamar->daftarFasilitas() ?? [],
            'kategori' => LaporanKerusakanRequest::KATEGORI,
            'barangDipilih' => $request->query('barang'),
        ]);
    }

    public function store(LaporanKerusakanRequest $request, LaporanKerusakanService $service): RedirectResponse
    {
        $laporan = $service->lapor($request->user()->penghuni, $request->safe()->except('foto'), $request->file('foto'));

        return to_route('penyewa.laporan.show', $laporan)->with('sukses', 'Laporan terkirim. Penjaga kos akan segera menindaklanjuti.');
    }

    public function show(Request $request, LaporanKerusakan $laporan): View
    {
        $this->pastikanMilik($request, $laporan);

        return view('penyewa.laporan.show', ['laporan' => $laporan->load('penangan')]);
    }

    public function foto(Request $request, LaporanKerusakan $laporan): StreamedResponse
    {
        $this->pastikanMilik($request, $laporan);

        abort_unless($laporan->foto && Storage::disk('local')->exists($laporan->foto), 404);

        return Storage::disk('local')->response($laporan->foto);
    }

    private function pastikanMilik(Request $request, LaporanKerusakan $laporan): void
    {
        abort_unless($laporan->penghuni_id === $request->user()->penghuni?->id, 403);
    }
}
