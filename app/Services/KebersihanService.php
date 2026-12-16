<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Enums\StatusKebersihan;
use App\Models\Barang;
use App\Models\Penghuni;
use App\Models\PermintaanKebersihan;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * UC16 Minta Bersih Kamar «include» Validasi Jam Layanan, UC34 Kelola Kebersihan.
 */
class KebersihanService
{
    public function __construct(
        private NotifikasiService $notifikasi,
        private StokService $stok,
    ) {}

    /** Pilihan slot layanan, mis. ['08.00–10.30', '10.30–13.00']. @return list<string> */
    public function daftarSlot(): array
    {
        return config('renatha.kebersihan.slot');
    }

    /**
     * Validasi Jam Layanan: hanya slot resmi dalam jam 08.00–13.00, dan untuk hari ini
     * slot yang sudah lewat tidak bisa dipilih lagi.
     */
    public function slotBisaDipilih(Carbon $tanggal, string $slot, ?Carbon $sekarang = null): bool
    {
        $sekarang ??= now();

        if (! in_array($slot, $this->daftarSlot(), true)) {
            return false;
        }

        [$mulai, $selesai] = array_map(fn ($jam) => str_replace('.', ':', $jam), explode('–', $slot));

        if ($mulai < config('renatha.kebersihan.jam_mulai') || $selesai > config('renatha.kebersihan.jam_selesai')) {
            return false;
        }

        if ($tanggal->isBefore($sekarang->copy()->startOfDay())) {
            return false;
        }

        return ! $tanggal->isSameDay($sekarang) || $sekarang->format('H:i') < $selesai;
    }

    /**
     * @param  array{tanggal: string, slot: string, layanan: list<string>, boleh_masuk: bool, catatan?: string|null}  $data
     */
    public function minta(Penghuni $penghuni, array $data): PermintaanKebersihan
    {
        $tanggal = Carbon::parse($data['tanggal']);

        if (! $this->slotBisaDipilih($tanggal, $data['slot'])) {
            throw ValidationException::withMessages(['slot' => 'Layanan bersih kamar hanya pukul 08.00 sampai 13.00. Pilih slot yang belum lewat.']);
        }

        $sudahAda = $penghuni->permintaanKebersihan()
            ->whereDate('tanggal', $tanggal)
            ->where('slot', $data['slot'])
            ->where('status', '!=', StatusKebersihan::Selesai)
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages(['slot' => 'Anda sudah meminta bersih kamar di slot ini.']);
        }

        $permintaan = $penghuni->permintaanKebersihan()->create([
            'tanggal' => $tanggal->toDateString(),
            'slot' => $data['slot'],
            'layanan' => implode(', ', $data['layanan']),
            'boleh_masuk' => $data['boleh_masuk'],
            'catatan' => $data['catatan'] ?? null,
            'status' => StatusKebersihan::Diminta,
        ]);

        $kamar = $penghuni->sewaAktif?->kamar?->kode_kamar;
        $this->notifikasi->kePengelola(
            'Permintaan bersih kamar'.($kamar ? " · {$kamar}" : ''),
            "{$penghuni->user->nama}: ".tanggal($tanggal, 'l j M').', '.$permintaan->slotTampil().'.',
            'kebersihan',
            route('admin.kebersihan.index', absolute: false),
        );

        return $permintaan;
    }

    public function jadwalkan(PermintaanKebersihan $permintaan, User $petugas): void
    {
        if ($permintaan->status !== StatusKebersihan::Diminta) {
            throw ValidationException::withMessages(['permintaan' => 'Permintaan ini sudah dijadwalkan.']);
        }

        $permintaan->update(['status' => StatusKebersihan::Dijadwalkan, 'petugas_id' => $petugas->id]);

        $this->notifikasi->kirim(
            $permintaan->penghuni->user,
            'Bersih kamar dijadwalkan',
            tanggal($permintaan->tanggal, 'l j M').', '.$permintaan->slotTampil().'.',
            'kebersihan',
            route('penyewa.kebersihan', absolute: false),
        );
    }

    /**
     * Tandai selesai; barang yang terpakai dicatat keluar di inventaris (terhubung ke permintaan).
     *
     * @param  array<int, int>  $barangTerpakai  [barang_id => jumlah]
     */
    public function selesai(PermintaanKebersihan $permintaan, User $petugas, array $barangTerpakai): void
    {
        if ($permintaan->status === StatusKebersihan::Selesai) {
            throw ValidationException::withMessages(['permintaan' => 'Permintaan ini sudah selesai.']);
        }

        DB::transaction(function () use ($permintaan, $petugas, $barangTerpakai) {
            foreach (array_filter($barangTerpakai) as $barangId => $jumlah) {
                $this->stok->catat(
                    Barang::query()->findOrFail($barangId),
                    JenisTransaksi::Keluar,
                    (int) $jumlah,
                    today(),
                    'Bersih kamar '.($permintaan->penghuni->sewaAktif?->kamar?->kode_kamar ?? ''),
                    $petugas,
                    $permintaan->id,
                );
            }

            $permintaan->update([
                'status' => StatusKebersihan::Selesai,
                'petugas_id' => $petugas->id,
                'selesai_pada' => now(),
            ]);
        });

        $this->notifikasi->kirim(
            $permintaan->penghuni->user,
            'Kamar sudah dibersihkan',
            'Permintaan bersih kamar '.tanggal($permintaan->tanggal, 'l j M').' selesai.',
            'kebersihan',
            route('penyewa.kebersihan', absolute: false),
        );
    }
}
