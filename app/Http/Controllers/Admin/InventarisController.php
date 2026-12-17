<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisTransaksi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BarangRequest;
use App\Http\Requests\Admin\TransaksiBarangRequest;
use App\Models\Barang;
use App\Models\TransaksiBarang;
use App\Services\StokService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC29 Kelola Inventaris (+ UC30/31 barang masuk/keluar, UC32 peringatan stok minimum).
 */
class InventarisController extends Controller
{
    public function index(): View
    {
        $barang = Barang::query()->orderBy('kategori')->orderBy('nama_barang')->get();

        return view('admin.inventaris.index', [
            'barang' => $barang,
            'menipis' => $barang->filter->stokMenipis(),
            'mutasi' => TransaksiBarang::query()->with('barang')->latest('tanggal')->latest('id')->limit(8)->get(),
            'kategori' => $barang->pluck('kategori')->unique()->values(),
        ]);
    }

    public function riwayat(Request $request): View
    {
        $request->validate([
            'barang' => ['nullable', 'integer'],
            'jenis' => ['nullable', 'in:masuk,keluar'],
        ]);

        $mutasi = TransaksiBarang::query()
            ->with(['barang', 'pencatat'])
            ->when($request->integer('barang'), fn ($q, $id) => $q->where('barang_id', $id))
            ->when($request->query('jenis'), fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->latest('tanggal')->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.inventaris.riwayat', [
            'mutasi' => $mutasi,
            'semuaBarang' => Barang::query()->orderBy('nama_barang')->get(['id', 'nama_barang']),
        ]);
    }

    public function store(BarangRequest $request, StokService $stok): RedirectResponse
    {
        $data = $request->validated();

        $barang = Barang::create([...$data, 'stok' => 0]);

        if ($data['stok'] > 0) {
            $stok->catat($barang, JenisTransaksi::Masuk, $data['stok'], today(), 'Stok awal', $request->user());
        }

        return to_route('admin.inventaris.index')->with('sukses', 'Barang <b>'.e($barang->nama_barang).'</b> ditambahkan.');
    }

    public function update(BarangRequest $request, Barang $barang, StokService $stok): RedirectResponse
    {
        $barang->update($request->validated());
        $pesan = 'Data <b>'.e($barang->nama_barang).'</b> diperbarui.';

        // Stok tidak bisa diubah lewat edit, jadi peringatan hanya relevan bila stok minimum berubah.
        if ($barang->wasChanged('stok_minimum') && $stok->periksaStokMinimum($barang)) {
            $pesan .= ' Stok di bawah minimum, manager dan penjaga sudah diberi tahu.';
        }

        return to_route('admin.inventaris.index')->with('sukses', $pesan);
    }

    public function transaksi(TransaksiBarangRequest $request, Barang $barang, StokService $stok): RedirectResponse
    {
        $data = $request->validated();
        $jenis = JenisTransaksi::from($data['jenis']);

        $stok->catat($barang, $jenis, $data['jumlah'], $data['tanggal'], $data['keterangan'] ?? null, $request->user());

        $barang->refresh();
        $pesan = "{$jenis->label()} {$data['jumlah']} ".e($barang->satuan).' <b>'.e($barang->nama_barang)."</b> tercatat. Stok sekarang {$barang->stok}.";

        if ($barang->stokMenipis()) {
            $pesan .= ' Stok di bawah minimum, manager dan penjaga sudah diberi tahu.';
        }

        return back()->with('sukses', $pesan);
    }
}
