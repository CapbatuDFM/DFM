<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusKebersihan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SelesaiKebersihanRequest;
use App\Models\Barang;
use App\Models\PermintaanKebersihan;
use App\Services\KebersihanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC34 Kelola Kebersihan: jadwalkan dan tandai selesai (+ catat barang keluar).
 */
class KebersihanController extends Controller
{
    public function index(): View
    {
        $permintaan = PermintaanKebersihan::query()
            ->with(['penghuni.user', 'penghuni.sewaAktif.kamar', 'transaksiBarang.barang'])
            ->where(fn ($q) => $q->where('status', '!=', StatusKebersihan::Selesai)->orWhere('selesai_pada', '>=', now()->subDays(14)))
            ->orderByRaw("case status when 'diminta' then 0 when 'dijadwalkan' then 1 else 2 end")
            ->orderBy('tanggal')
            ->orderBy('slot')
            ->get();

        return view('admin.kebersihan.index', [
            'permintaan' => $permintaan,
            'barangKebersihan' => Barang::query()->where('kategori', 'Kebersihan')->orderBy('nama_barang')->get(),
        ]);
    }

    public function jadwalkan(Request $request, PermintaanKebersihan $permintaan, KebersihanService $service): RedirectResponse
    {
        $service->jadwalkan($permintaan, $request->user());

        return back()->with('sukses', 'Permintaan '.e($permintaan->penghuni->user->nama).' dijadwalkan. Penyewa sudah diberi tahu.');
    }

    public function selesai(SelesaiKebersihanRequest $request, PermintaanKebersihan $permintaan, KebersihanService $service): RedirectResponse
    {
        $barang = $request->barangTerpakai();
        $service->selesai($permintaan, $request->user(), $barang);

        return back()->with('sukses', 'Bersih kamar '.e($permintaan->penghuni->user->nama).' selesai.'.($barang ? ' Barang terpakai tercatat keluar di Inventaris.' : ''));
    }
}
