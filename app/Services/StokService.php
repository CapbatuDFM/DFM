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

        if ($jenis === JenisTransaksi::Keluar) {
            $this->periksaStokMinimum($barang);
        }

        return $transaksi;
    }

    /**
     * UC32: jika stok ≤ stok minimum, beri tahu manager dan penjaga aktif (notifikasi sistem + email bila ada).
     *
     * @return bool true jika peringatan dikirim.
     */
    public function periksaStokMinimum(Barang $barang): bool
    {
        if (! $barang->stokMenipis()) {
            return false;
        }

        $pesan = "{$barang->nama_barang} tinggal {$barang->stok} {$barang->satuan} (minimum {$barang->stok_minimum}). Segera restock.";

        $this->notifikasi->kePengelola('Stok menipis', $pesan, 'stok', route('admin.inventaris.index', absolute: false));

        User::query()
            ->whereIn('role', [Role::Manager, Role::Penjaga])
            ->where('status_aktif', true)
            ->whereNotNull('email')
            ->get()
            ->each(fn (User $pengelola) => $pengelola->notify(new StokMenipis($barang)));

        return true;
    }
}
