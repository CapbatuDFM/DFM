<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusCalon;
use App\Enums\StatusKamar;
use App\Enums\StatusSewa;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenghuniRequest;
use App\Models\CalonPenghuni;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Services\PenghuniService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * UC21 Kelola Data Penghuni, UC22 Catat Penghuni Keluar, UC23/24 Tambah Penghuni + akun portal,
 * UC25 Reset Sandi Penyewa.
 */
class PenghuniController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->validate(['tab' => ['nullable', Rule::in(['aktif', 'calon', 'riwayat'])]])['tab'] ?? 'aktif';

        $aktif = Sewa::query()->aktif()->with(['penghuni.user', 'kamar'])->get()->sortBy('kamar.kode_kamar')->values();
        $calon = CalonPenghuni::query()
            ->whereIn('status', [StatusCalon::Dp, StatusCalon::Antre])
            ->with(['dpTerakhir', 'daftarTunggu', 'tipeKamar'])
            ->latest()
            ->get();
        $riwayat = Sewa::query()->where('status', StatusSewa::Selesai)->with(['penghuni.user', 'kamar'])->latest('tanggal_keluar')->get();

        $calonDipilih = $request->filled('calon')
            ? CalonPenghuni::query()->where('status', StatusCalon::Antre)->with('daftarTunggu.kamarDitawarkan')->find($request->integer('calon'))
            : null;

        return view('admin.penghuni.index', [
            'tab' => $tab,
            'aktif' => $aktif,
            'calon' => $calon,
            'riwayat' => $riwayat,
            'kamarTersedia' => Kamar::query()->whereIn('status', [StatusKamar::Kosong, StatusKamar::Ditawarkan])->with('tipeKamar')->orderBy('kode_kamar')->get(),
            'calonDipilih' => $calonDipilih,
            'bukaForm' => $request->boolean('tambah') || $calonDipilih !== null,
        ]);
    }

    public function store(PenghuniRequest $request, PenghuniService $service): RedirectResponse
    {
        $data = $request->validated();
        $data['foto_ktp'] = $request->file('foto_ktp')?->store('ktp', 'local');

        $calon = isset($data['calon_penghuni_id']) ? CalonPenghuni::find($data['calon_penghuni_id']) : null;

        ['penghuni' => $penghuni, 'sandi' => $sandi] = $service->tambah($data, $calon);

        return to_route('admin.penghuni.show', $penghuni)
            ->with('akunBaru', ['sandi' => $sandi, 'judul' => 'Akun portal penyewa dibuat'])
            ->with('sukses', 'Penghuni <b>'.e($penghuni->user->nama).'</b> ditambahkan ke kamar '.$penghuni->sewaAktif->kamar->kode_kamar.'.');
    }

    public function show(Penghuni $penghuni): View
    {
        $penghuni->load(['user', 'sewa.kamar.tipeKamar', 'sewaAktif.kamar', 'calonPenghuni']);

        return view('admin.penghuni.show', [
            'penghuni' => $penghuni,
            'tagihan' => $penghuni->sewaAktif?->tagihan()->with('pembayaranTerakhir')->limit(6)->get() ?? collect(),
        ]);
    }

    public function update(PenghuniRequest $request, Penghuni $penghuni): RedirectResponse
    {
        $data = $request->validated();

        $penghuni->user->update(['nama' => $data['nama'], 'no_hp' => $data['no_hp'], 'email' => $data['email']]);

        $profil = collect($data)->only(['nik', 'alamat_asal', 'kontak_darurat', 'no_darurat'])->all();
        if ($request->hasFile('foto_ktp')) {
            if ($penghuni->foto_ktp) {
                Storage::disk('local')->delete($penghuni->foto_ktp);
            }
            $profil['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'local');
        }
        $penghuni->update($profil);

        $penghuni->sewaAktif?->update(['tanggal_berakhir' => $data['tanggal_berakhir']]);

        return back()->with('sukses', 'Data penghuni diperbarui.');
    }

    public function keluar(Request $request, Penghuni $penghuni, PenghuniService $service): RedirectResponse
    {
        $sewa = $penghuni->sewaAktif;
        abort_unless($sewa, 404);

        $data = $request->validate([
            'tanggal_keluar' => ['required', 'date', 'after_or_equal:'.$sewa->tanggal_masuk->toDateString(), 'before_or_equal:'.now()->addMonth()->toDateString()],
        ], [], ['tanggal_keluar' => 'tanggal keluar']);

        $service->keluar($sewa, Carbon::parse($data['tanggal_keluar']));

        return to_route('admin.penghuni.index')
            ->with('sukses', '<b>'.e($penghuni->user->nama).'</b> tercatat keluar. Kamar '.$sewa->kamar->kode_kamar.' sekarang kosong, <a href="'.route('admin.daftar-tunggu.index').'">tawarkan ke daftar tunggu</a>.');
    }

    public function resetSandi(Penghuni $penghuni, PenghuniService $service): RedirectResponse
    {
        $sandi = $service->resetSandi($penghuni->user);

        return back()->with('akunBaru', ['sandi' => $sandi, 'judul' => 'Sandi sementara dibuat']);
    }

    /** Foto KTP hanya untuk pengelola (UU PDP), tidak lewat URL publik. */
    public function ktp(Penghuni $penghuni): StreamedResponse
    {
        abort_unless($penghuni->foto_ktp && Storage::disk('local')->exists($penghuni->foto_ktp), 404);

        return Storage::disk('local')->response($penghuni->foto_ktp);
    }
}
