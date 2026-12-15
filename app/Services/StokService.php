<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\Role;
use App\Models\Barang;
use App\Models\TransaksiBarang;
use App\Models\User;
use App\Notifications\StokMenipis;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * UC30 Catat Barang Masuk, UC31 Catat Barang Keluar, UC32 Kirim Peringatan Stok Minimum.
 */
class StokService
{
    public function __construct(private NotifikasiService $notifikasi) {}

    /**
     * @throws ValidationException jika barang keluar melebihi stok.
     */
    public function catat(
        Barang $barang,
        JenisTransaksi $jenis,
        int $jumlah,
        Carbon|string $tanggal,
        ?string $keterangan,
        User $pencatat,
        ?int $permintaanKebersihanId = null,
    ): TransaksiBarang {
        $transaksi = DB::transaction(function () use ($barang, $jenis, $jumlah, $tanggal, $keterangan, $pencatat, $permintaanKebersihanId) {
            $barang = Barang::query()->lockForUpdate()->findOrFail($barang->id);

            if ($jenis === JenisTransaksi::Keluar && $jumlah > $barang->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$barang->nama_barang} tinggal {$barang->stok} {$barang->satuan}.",
                ]);
            }

            $barang->stok += $jenis === JenisTransaksi::Masuk ? $jumlah : -$jumlah;
            $barang->save();

            return $barang->transaksi()->create([
                'jenis' => $jenis,
                'jumlah' => $jumlah,
                'tanggal' => $tanggal,
                'keterangan' => $keterangan,
                'permintaan_kebersihan_id' => $permintaanKebersihanId,
                'dicatat_oleh' => $pencatat->id,
            ]);
        });

        $barang->refresh();

        if ($jenis === JenisTransaksi::Keluar && $barang->stokMenipis()) {
            $this->peringatkanStokMinimum($barang);
        }

        return $transaksi;
    }

    private function peringatkanStokMinimum(Barang $barang): void
    {
        $pesan = "{$barang->nama_barang} tinggal {$barang->stok} {$barang->satuan} (minimum {$barang->stok_minimum}). Segera restock.";

        $this->notifikasi->keRole(Role::Pemilik, 'Stok menipis', $pesan, 'stok', route('admin.inventaris.index', absolute: false));

        User::query()->where('role', Role::Pemilik)->where('status_aktif', true)->whereNotNull('email')->get()
            ->each(fn (User $pemilik) => $pemilik->notify(new StokMenipis($barang)));
    }
}
