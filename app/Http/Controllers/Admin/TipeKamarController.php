<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TipeKamarRequest;
use App\Models\TipeKamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/**
 * Manager mengelola tipe kamar (harga, ukuran, deskripsi, foto) yang tampil di landing page.
 */
class TipeKamarController extends Controller
{
    public function store(TipeKamarRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('tipe-kamar', 'public');
        }

        $tipe = TipeKamar::create($data);

        return back()->with('sukses', 'Tipe kamar <b>'.e($tipe->nama_tipe).'</b> ditambahkan.');
    }

    public function update(TipeKamarRequest $request, TipeKamar $tipeKamar): RedirectResponse
    {
        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $this->hapusFoto($tipeKamar);
            $data['foto'] = $request->file('foto')->store('tipe-kamar', 'public');
        }

        $tipeKamar->update($data);

        return back()->with('sukses', 'Tipe kamar <b>'.e($tipeKamar->nama_tipe).'</b> diperbarui. Harga baru berlaku untuk penghuni baru; sewa yang sedang berjalan tetap memakai harga kontraknya.');
    }

    public function destroy(TipeKamar $tipeKamar): RedirectResponse
    {
        Gate::authorize('manager');

        if ($tipeKamar->kamar()->exists()) {
            return back()->with('gagal', "Tipe {$tipeKamar->nama_tipe} masih dipakai kamar, pindahkan atau hapus kamarnya dulu.");
        }

        $this->hapusFoto($tipeKamar);
        $tipeKamar->delete();

        return back()->with('sukses', 'Tipe kamar <b>'.e($tipeKamar->nama_tipe).'</b> dihapus.');
    }

    private function hapusFoto(TipeKamar $tipeKamar): void
    {
        if ($tipeKamar->foto) {
            Storage::disk('public')->delete($tipeKamar->foto);
        }
    }
}
