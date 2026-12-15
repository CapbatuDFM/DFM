<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusAntrean;
use App\Enums\StatusKamar;
use App\Http\Controllers\Controller;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('admin.kamar.index', ['kamar' => $kamar, 'tawaran' => $tawaran]);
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
