<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FasilitasRequest;
use App\Http\Requests\Admin\FotoLandingRequest;
use App\Models\Fasilitas;
use App\Support\FotoLanding;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Manager mengelola isi landing page: foto utama dan galeri fasilitas.
 * Tipe kamar & kamar dikelola di menu Kamar.
 */
class LandingController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manager');

        return view('admin.landing.index', [
            'fasilitas' => Fasilitas::query()->orderBy('id')->get(),
        ]);
    }

    public function simpanFoto(FotoLandingRequest $request, string $slot): RedirectResponse
    {
        abort_unless(array_key_exists($slot, FotoLanding::SLOT), 404);

        FotoLanding::simpan($slot, $request->file('foto'));

        return back()->with('sukses', FotoLanding::SLOT[$slot].' landing page diperbarui.');
    }

    public function hapusFoto(string $slot): RedirectResponse
    {
        Gate::authorize('manager');
        abort_unless(array_key_exists($slot, FotoLanding::SLOT), 404);

        FotoLanding::hapus($slot);

        return back()->with('sukses', FotoLanding::SLOT[$slot].' kembali ke foto bawaan.');
    }

    public function simpanFasilitas(FasilitasRequest $request): RedirectResponse
    {
        Fasilitas::create([
            ...$request->safe()->only(['nama', 'deskripsi']),
            'foto' => $request->file('foto')->store('fasilitas', 'public'),
        ]);

        return back()->with('sukses', 'Fasilitas <b>'.e($request->validated('nama')).'</b> ditambahkan ke galeri.');
    }

    public function ubahFasilitas(FasilitasRequest $request, Fasilitas $fasilitas): RedirectResponse
    {
        $data = $request->safe()->only(['nama', 'deskripsi']);

        if ($request->hasFile('foto')) {
            $this->hapusFileFasilitas($fasilitas);
            $data['foto'] = $request->file('foto')->store('fasilitas', 'public');
        }

        $fasilitas->update($data);

        return back()->with('sukses', 'Fasilitas <b>'.e($fasilitas->nama).'</b> diperbarui.');
    }

    public function hapusFasilitas(Fasilitas $fasilitas): RedirectResponse
    {
        Gate::authorize('manager');

        $this->hapusFileFasilitas($fasilitas);
        $fasilitas->delete();

        return back()->with('sukses', 'Fasilitas <b>'.e($fasilitas->nama).'</b> dihapus dari galeri.');
    }

    /** Foto bawaan di public/images tidak dihapus; hanya foto hasil unggah. */
    private function hapusFileFasilitas(Fasilitas $fasilitas): void
    {
        if ($fasilitas->foto && ! str_starts_with($fasilitas->foto, 'images/')) {
            Storage::disk('public')->delete($fasilitas->foto);
        }
    }
}
