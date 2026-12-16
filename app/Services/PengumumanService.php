<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\StatusSewa;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Pengumuman penjaga/manager ke penghuni aktif (semua atau satu lantai),
 * disampaikan sebagai notifikasi di portal penyewa.
 */
class PengumumanService
{
    public const JENIS_NOTIFIKASI = 'pengumuman';

    public function __construct(private NotifikasiService $notifikasi) {}

    public function kirim(User $pengirim, string $judul, string $pesan, ?int $lantai): Pengumuman
    {
        return DB::transaction(function () use ($pengirim, $judul, $pesan, $lantai) {
            $penerima = $this->penerima($lantai);

            $pengumuman = Pengumuman::create([
                'user_id' => $pengirim->id,
                'judul' => $judul,
                'pesan' => $pesan,
                'lantai' => $lantai,
                'jumlah_penerima' => $penerima->count(),
            ]);

            $this->notifikasi->kirim(
                $penerima,
                'Pengumuman: '.$judul,
                $pesan,
                self::JENIS_NOTIFIKASI,
                route('penyewa.beranda'),
            );

            return $pengumuman;
        });
    }

    /**
     * Penyewa berakun aktif yang sedang menyewa (dibatasi lantai kamar bila diisi).
     *
     * @return Collection<int, User>
     */
    public function penerima(?int $lantai): Collection
    {
        return User::query()
            ->where('role', Role::Penyewa)
            ->where('status_aktif', true)
            ->whereHas('penghuni.sewa', function (Builder $sewa) use ($lantai) {
                $sewa->where('status', StatusSewa::Aktif)
                    ->when($lantai !== null, fn (Builder $q) => $q->whereHas('kamar', fn (Builder $k) => $k->where('lantai', $lantai)));
            })
            ->get();
    }
}
