<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusCalon;
use App\Enums\StatusSurvei;
use App\Http\Controllers\Controller;
use App\Models\CalonPenghuni;
use App\Models\PembayaranDp;
use App\Services\CalonPenghuniService;
use App\Services\DaftarTungguService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Pendaftar dari landing page: UC26 Konfirmasi Survei (penjaga), UC35 Verifikasi DP (pemilik).
 */
class CalonPenghuniController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->validate(['tab' => ['nullable', Rule::in(['proses', 'selesai'])]])['tab'] ?? 'proses';

        $status = $tab === 'proses'
            ? [StatusCalon::Daftar, StatusCalon::Survei, StatusCalon::Dp]
            : [StatusCalon::Antre, StatusCalon::JadiPenghuni, StatusCalon::Batal];

        $calon = CalonPenghuni::query()
            ->whereIn('status', $status)
            ->with(['tipeKamar', 'surveiTerakhir', 'dpTerakhir'])
            ->get()
            ->sortBy(fn (CalonPenghuni $c) => [
                $c->status === StatusCalon::Dp ? 0 : 1,
                $c->surveiTerakhir?->tanggal?->timestamp ?? PHP_INT_MAX,
            ])
            ->values();

        return view('admin.calon-penghuni.index', ['calon' => $calon, 'tab' => $tab]);
    }

    public function surveiSelesai(CalonPenghuni $calon, CalonPenghuniService $service): RedirectResponse
    {
        abort_unless($calon->status === StatusCalon::Daftar && $calon->surveiTerakhir?->status === StatusSurvei::Dijadwalkan, 422, 'Survei calon ini tidak sedang dijadwalkan.');

        $service->konfirmasiSurvei($calon);

        return back()->with('sukses', 'Survei <b>'.e($calon->nama).'</b> selesai. Calon bisa mengunggah bukti DP lewat halaman cek status ('.$calon->kode_daftar.').');
    }

    public function batal(CalonPenghuni $calon, CalonPenghuniService $service): RedirectResponse
    {
        abort_unless(in_array($calon->status, [StatusCalon::Daftar, StatusCalon::Survei, StatusCalon::Dp], true), 422);

        $service->batalkan($calon);

        return back()->with('sukses', 'Pendaftaran '.e($calon->nama).' dibatalkan.');
    }

    public function verifikasiDp(Request $request, PembayaranDp $dp, DaftarTungguService $service): RedirectResponse
    {
        Gate::authorize('pemilik');

        $data = $request->validate(['keputusan' => ['required', Rule::in(['terima', 'tolak'])]]);
        $diterima = $data['keputusan'] === 'terima';

        $service->verifikasiDp($dp, $diterima, $request->user());

        $nama = e($dp->calonPenghuni->nama);

        return back()->with('sukses', $diterima
            ? "DP <b>{$nama}</b> diterima. Calon masuk daftar tunggu urutan #".$service->posisi($dp->calonPenghuni->refresh()).'.'
            : "DP <b>{$nama}</b> ditolak. Calon diminta mengunggah ulang bukti DP.");
    }

    /** Bukti transfer DP hanya bisa dilihat pengelola. */
    public function buktiDp(PembayaranDp $dp): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($dp->bukti_transfer), 404);

        return Storage::disk('local')->response($dp->bukti_transfer);
    }
}
