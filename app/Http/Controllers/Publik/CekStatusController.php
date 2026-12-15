<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\CalonPenghuni;
use App\Models\User;
use App\Services\CalonPenghuniService;
use App\Services\DaftarTungguService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC06 Cek Status Pendaftaran «extend» UC07 Unggah Bukti DP.
 * Akses dengan kode pendaftaran + No. HP; disimpan di sesi, bukan di URL.
 */
class CekStatusController extends Controller
{
    public function show(Request $request, DaftarTungguService $daftarTunggu, CalonPenghuniService $service): View
    {
        $calon = CalonPenghuni::query()
            ->with(['surveiTerakhir', 'dpTerakhir', 'tipeKamar', 'daftarTunggu'])
            ->find($request->session()->get('cek_calon'));

        return view('publik.cek-status', [
            'calon' => $calon,
            'posisi' => $calon ? $daftarTunggu->posisi($calon) : null,
            'bolehUnggah' => $calon && $service->bolehUnggahDp($calon),
        ]);
    }

    public function cek(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode_daftar' => ['required', 'string', 'max:20'],
            'no_hp' => ['required', 'string', 'max:20'],
        ]);

        $calon = CalonPenghuni::query()
            ->where('kode_daftar', strtoupper(trim($data['kode_daftar'])))
            ->where('no_hp', User::normalisasiNoHp($data['no_hp']))
            ->first();

        if (! $calon) {
            return back()->withInput()->withErrors(['kode_daftar' => 'Kode pendaftaran dan No. HP tidak cocok.']);
        }

        $request->session()->put('cek_calon', $calon->id);

        return to_route('cek-status');
    }

    public function unggahDp(Request $request, CalonPenghuniService $service): RedirectResponse
    {
        $calon = CalonPenghuni::query()->find($request->session()->get('cek_calon'));

        abort_unless($calon && $service->bolehUnggahDp($calon), 403, 'Bukti DP belum bisa diunggah untuk pendaftaran ini.');

        $nominal = (int) config('renatha.nominal_dp');

        $data = $request->validate([
            'bukti_transfer' => ['required', 'image', 'max:4096'],
            'jumlah' => [$nominal > 0 ? 'nullable' : 'required', 'integer', 'min:10000', 'max:100000000'],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.now()->subDays(30)->toDateString()],
        ], [
            'bukti_transfer.required' => 'Pilih foto bukti transfer DP.',
            'bukti_transfer.image' => 'Bukti transfer harus berupa foto (JPG/PNG).',
        ], ['jumlah' => 'nominal DP', 'tanggal_bayar' => 'tanggal transfer']);

        $service->unggahDp($calon, $request->file('bukti_transfer'), $nominal > 0 ? $nominal : (float) $data['jumlah'], $data['tanggal_bayar']);

        return to_route('cek-status')->with('sukses', 'Bukti DP terkirim dan sedang diperiksa manager.');
    }

    public function keluar(Request $request): RedirectResponse
    {
        $request->session()->forget('cek_calon');

        return to_route('cek-status');
    }
}
