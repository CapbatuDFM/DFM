<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CatatTunaiRequest;
use App\Http\Requests\Admin\TolakPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\KuitansiService;
use App\Services\PembayaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * UC37 Kelola Tagihan Sewa (pemilik; penjaga hanya melihat).
 */
class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $periode = $request->validate(['periode' => ['nullable', 'date_format:Y-m']])['periode'] ?? now()->format('Y-m');

        $tagihan = Tagihan::query()
            ->where('periode', $periode)
            ->with(['sewa.penghuni.user', 'sewa.kamar', 'pembayaranTerakhir', 'pembayaranDisetujui'])
            ->get()
            ->sortBy(fn (Tagihan $t) => $t->sewa->kamar->kode_kamar)
            ->values();

        $daftarPeriode = Tagihan::query()->distinct()->orderByDesc('periode')->pluck('periode')
            ->push(now()->format('Y-m'))->unique()->sortDesc()->values();

        return view('admin.pembayaran.index', [
            'periode' => $periode,
            'bulan' => Carbon::createFromFormat('Y-m-d', $periode.'-01'),
            'daftarPeriode' => $daftarPeriode,
            'tagihan' => $tagihan,
            'ringkasan' => [
                'total' => $tagihan->sum('jumlah'),
                'lunas' => $tagihan->where('status', StatusTagihan::Lunas)->count(),
                'menunggu' => $tagihan->where('status', StatusTagihan::Menunggu)->count(),
                'belum' => $tagihan->whereIn('status', [StatusTagihan::BelumBayar, StatusTagihan::Terlambat])->count(),
            ],
        ]);
    }

    public function setujui(Request $request, Pembayaran $pembayaran, PembayaranService $service): RedirectResponse
    {
        Gate::authorize('pemilik');

        $service->setujui($pembayaran, $request->user());
        $pembayaran->load('tagihan.sewa.penghuni.user');

        return back()->with('sukses', 'Pembayaran <b>'.e($pembayaran->tagihan->sewa->penghuni->user->nama).'</b> disetujui. Kuitansi '.$pembayaran->no_kuitansi.' terbit. <a href="'.route('admin.pembayaran.kuitansi', $pembayaran).'" target="_blank">Cetak kuitansi</a>');
    }

    public function tolak(TolakPembayaranRequest $request, Pembayaran $pembayaran, PembayaranService $service): RedirectResponse
    {
        $service->tolak($pembayaran, $request->user(), $request->validated('alasan_tolak'));

        return back()->with('sukses', 'Bukti pembayaran ditolak. Penyewa diminta mengunggah ulang.');
    }

    public function tunai(CatatTunaiRequest $request, PembayaranService $service): RedirectResponse
    {
        $tagihan = Tagihan::query()->with('sewa.penghuni.user')->findOrFail($request->validated('tagihan_id'));
        $pembayaran = $service->catatTunai($tagihan, $request->user(), $request->validated('tanggal_bayar'));

        return to_route('admin.pembayaran.index', ['periode' => $tagihan->periode])
            ->with('sukses', 'Pembayaran tunai <b>'.e($tagihan->sewa->penghuni->user->nama).'</b> dicatat, penjaga sudah diberi tahu. <a href="'.route('admin.pembayaran.kuitansi', $pembayaran).'" target="_blank">Cetak kuitansi '.$pembayaran->no_kuitansi.'</a>');
    }

    public function pengingat(Tagihan $tagihan, PembayaranService $service): RedirectResponse
    {
        Gate::authorize('pemilik');

        $service->kirimPengingat($tagihan);
        $user = $tagihan->sewa->penghuni->user;
        $pesan = "Halo {$user->nama}, ini pengingat tagihan sewa {$tagihan->namaPeriode()} sebesar ".rupiah($tagihan->jumlah).' dengan jatuh tempo '.tanggal($tagihan->jatuh_tempo).'. Bayar dan unggah bukti lewat portal penyewa Renatha Living. Terima kasih.';

        return back()->with('sukses', 'Pengingat terkirim ke notifikasi <b>'.e($user->nama).'</b>. <a href="'.e(wa_link($user->no_hp, $pesan)).'" target="_blank" rel="noopener">Kirim juga lewat WhatsApp</a>.');
    }

    /** Bukti transfer sewa hanya bisa dilihat pengelola. */
    public function bukti(Pembayaran $pembayaran): StreamedResponse
    {
        abort_unless($pembayaran->bukti_transfer && Storage::disk('local')->exists($pembayaran->bukti_transfer), 404);

        return Storage::disk('local')->response($pembayaran->bukti_transfer);
    }

    /** UC41 Cetak Kuitansi (PDF). */
    public function kuitansi(Pembayaran $pembayaran, KuitansiService $kuitansi): Response
    {
        abort_unless($pembayaran->status_verifikasi === StatusPembayaran::Disetujui, 404);

        return $kuitansi->pdf($pembayaran)->stream($pembayaran->no_kuitansi.'.pdf');
    }
}
