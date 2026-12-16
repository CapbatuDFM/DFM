<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusAntrean;
use App\Enums\StatusKamar;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KamarRequest;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * UC20 Kelola Status Kamar.
 */
class KamarController extends Controller
{
    public function index(): View
    {
        $kamar = Kamar::query()
            ->with(['tipeKamar', 'sewaAktif.penghuni.user'])
            ->orderBy('kode_kamar')
            ->get();

        $tawaran = DaftarTunggu::query()
            ->where('status', StatusAntrean::Ditawarkan)
            ->with('calonPenghuni')
            ->get()
            ->keyBy('kamar_ditawarkan_id');

        return view('admin.kamar.index', [
            'kamar' => $kamar,
            'tawaran' => $tawaran,
            'tipeKamar' => TipeKamar::query()->withCount('kamar')->orderBy('harga_bulanan')->get(),
        ]);
    }

    /** Manager menambah kamar baru; status awal kosong sehingga langsung tampil tersedia di landing page. */
    public function store(KamarRequest $request): RedirectResponse
    {
        $kamar = Kamar::create([...$request->validated(), 'status' => StatusKamar::Kosong]);

        return back()->with('sukses', 'Kamar <b>'.e($kamar->kode_kamar).'</b> ditambahkan dan tampil tersedia di landing page.');
    }

    /** Manager mengubah nomor, lantai, atau tipe kamar. Harga sewa yang sedang berjalan tidak berubah. */
    public function ubahData(KamarRequest $request, Kamar $kamar): RedirectResponse
    {
        $kamar->update($request->validated());

        return back()->with('sukses', 'Data kamar <b>'.e($kamar->kode_kamar).'</b> diperbarui.'
            .($kamar->sewaAktif()->exists() ? ' Tagihan penghuni yang sekarang tetap memakai harga kontraknya.' : ''));
    }

    /** Kamar yang pernah disewa atau ditawarkan tidak bisa dihapus supaya riwayat & tagihan tetap utuh. */
    public function destroy(Kamar $kamar): RedirectResponse
    {
        Gate::authorize('manager');

        if ($kamar->sewa()->exists() || DaftarTunggu::query()->where('kamar_ditawarkan_id', $kamar->id)->exists()) {
            return back()->with('gagal', "Kamar {$kamar->kode_kamar} punya riwayat sewa atau tawaran, jadi tidak bisa dihapus. Ubah statusnya ke Perbaikan bila tidak dipakai.");
        }

        $kamar->delete();

        return back()->with('sukses', 'Kamar <b>'.e($kamar->kode_kamar).'</b> dihapus.');
    }

    /** Status manual hanya kosong ↔ perbaikan. Terisi/ditawarkan diatur lewat alur penghuni & daftar tunggu. */
    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([StatusKamar::Kosong->value, StatusKamar::Perbaikan->value])],
            'catatan' => ['nullable', 'required_if:status,perbaikan', 'string', 'max:255'],
        ], ['catatan.required_if' => 'Tulis apa yang sedang diperbaiki.']);

        if ($kamar->sewaAktif()->exists() || $kamar->status === StatusKamar::Ditawarkan) {
            return back()->with('gagal', "Kamar {$kamar->kode_kamar} sedang {$kamar->status->label()}, statusnya tidak bisa diubah manual.");
        }

        $kamar->update([
            'status' => $data['status'],
            'catatan' => $data['status'] === StatusKamar::Perbaikan->value ? $data['catatan'] : null,
        ]);

        return back()->with('sukses', "Status kamar <b>{$kamar->kode_kamar}</b> sekarang {$kamar->status->label()}.");
    }
}
