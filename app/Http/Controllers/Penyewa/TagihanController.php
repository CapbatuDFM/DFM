<?php

namespace App\Http\Controllers\Penyewa;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Penyewa\UnggahBuktiRequest;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\KuitansiService;
use App\Services\PembayaranService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * UC08 Lihat Tagihan «extend» UC09 Unggah Bukti, UC10 Riwayat «extend» UC11 Unduh Kuitansi.
 */
class TagihanController extends Controller
{
    /** Tagihan yang perlu perhatian: belum lunas paling lama, atau tagihan terakhir. */
    public function index(Request $request): View
    {
        $tagihan = $this->tagihanSaya($request)
            ->whereIn('status', [StatusTagihan::Terlambat, StatusTagihan::BelumBayar, StatusTagihan::Menunggu])
            ->orderBy('periode')
            ->first()
            ?? $this->tagihanSaya($request)->orderByDesc('periode')->first();

        $tagihan?->load(['sewa.kamar.tipeKamar', 'pembayaranTerakhir', 'pembayaranDisetujui']);

        return view('penyewa.tagihan.index', ['tagihan' => $tagihan]);
    }

    public function bayar(Tagihan $tagihan): View|RedirectResponse
    {
        Gate::authorize('view', $tagihan);

        if (! $tagihan->bisaDibayar()) {
            return to_route('penyewa.tagihan.status', $tagihan);
        }

        return view('penyewa.tagihan.bayar', ['tagihan' => $tagihan]);
    }

    public function unggah(UnggahBuktiRequest $request, Tagihan $tagihan, PembayaranService $service): RedirectResponse
    {
        $service->unggahBukti($tagihan, $request->file('bukti_transfer'), (float) $request->validated('jumlah'), $request->validated('tanggal_bayar'));

        return to_route('penyewa.tagihan.status', $tagihan);
    }

    public function status(Tagihan $tagihan): View
    {
        Gate::authorize('view', $tagihan);

        $tagihan->load(['pembayaranTerakhir', 'pembayaranDisetujui']);

        return view('penyewa.tagihan.status', ['tagihan' => $tagihan]);
    }

    public function riwayat(Request $request): View
    {
        $semua = $this->tagihanSaya($request)
            ->with(['pembayaranDisetujui', 'pembayaranTerakhir'])
            ->orderByDesc('periode')
            ->get();

        $daftarTahun = $semua->map(fn (Tagihan $t) => substr($t->periode, 0, 4))->unique()->values();
        $tahun = in_array($request->query('tahun'), $daftarTahun->all(), true) ? $request->query('tahun') : ($daftarTahun->first() ?? now()->format('Y'));
        $tagihanTahun = $semua->filter(fn (Tagihan $t) => str_starts_with($t->periode, $tahun))->values();
        $lunas = $tagihanTahun->filter(fn (Tagihan $t) => $t->pembayaranDisetujui !== null);

        return view('penyewa.tagihan.riwayat', [
            'tahun' => $tahun,
            'daftarTahun' => $daftarTahun,
            'tagihan' => $tagihanTahun,
            'totalDibayar' => $lunas->sum(fn (Tagihan $t) => (float) $t->pembayaranDisetujui->jumlah),
            'tepatWaktu' => $lunas->filter(fn (Tagihan $t) => $t->pembayaranDisetujui->tanggal_bayar->lte($t->jatuh_tempo))->count(),
            'jumlahLunas' => $lunas->count(),
        ]);
    }

    public function kuitansi(Pembayaran $pembayaran): View
    {
        $this->pastikanKuitansiSaya($pembayaran);

        $pembayaran->load(['tagihan.sewa.kamar.tipeKamar', 'tagihan.sewa.penghuni.user', 'verifikator']);

        return view('penyewa.tagihan.kuitansi', ['pembayaran' => $pembayaran]);
    }

    public function kuitansiPdf(Pembayaran $pembayaran, KuitansiService $kuitansi): Response
    {
        $this->pastikanKuitansiSaya($pembayaran);

        return $kuitansi->pdf($pembayaran)->download($pembayaran->no_kuitansi.'.pdf');
    }

    private function pastikanKuitansiSaya(Pembayaran $pembayaran): void
    {
        Gate::authorize('view', $pembayaran->tagihan);
        abort_unless($pembayaran->status_verifikasi === StatusPembayaran::Disetujui, 404);
    }

    /** @return Builder<Tagihan> */
    private function tagihanSaya(Request $request): Builder
    {
        return Tagihan::query()->whereHas('sewa.penghuni', fn ($q) => $q->where('user_id', $request->user()->id));
    }
}
