<?php

namespace App\Services;

use App\Enums\StatusLaporan;
use App\Models\LaporanKerusakan;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

/**
 * UC14 Lapor Kerusakan «extend» Unggah Foto, UC15 Lihat Status Laporan, UC33 Tindak Lanjuti Laporan.
 */
class LaporanKerusakanService
{
    public function __construct(private NotifikasiService $notifikasi) {}

    /**
     * @param  array{kategori: string, barang?: string|null, urgensi: string, deskripsi: string}  $data
     */
    public function lapor(Penghuni $penghuni, array $data, ?UploadedFile $foto): LaporanKerusakan
    {
        $sewa = $penghuni->sewaAktif;

        if (! $sewa) {
            throw ValidationException::withMessages(['deskripsi' => 'Anda tidak memiliki sewa aktif.']);
        }

        $laporan = LaporanKerusakan::create([
            'penghuni_id' => $penghuni->id,
            'kamar_id' => $sewa->kamar_id,
            'kategori' => $data['kategori'],
            'barang' => $data['barang'] ?? null,
            'urgensi' => $data['urgensi'],
            'deskripsi' => $data['deskripsi'],
            'foto' => $foto?->store('laporan', 'local'),
            'status' => StatusLaporan::Baru,
            'tanggal_lapor' => now(),
        ]);

        $this->notifikasi->kePengelola(
            ($laporan->mendesak() ? 'Laporan mendesak' : 'Laporan kerusakan baru').' · '.$sewa->kamar->kode_kamar,
            "{$penghuni->user->nama}: {$laporan->judul()}",
            'laporan',
            route('admin.laporan-kerusakan.index', absolute: false),
        );

        return $laporan;
    }

    public function proses(LaporanKerusakan $laporan, User $penangan, string $catatan): void
    {
        if ($laporan->status !== StatusLaporan::Baru) {
            throw ValidationException::withMessages(['catatan_penanganan' => 'Laporan ini sudah diproses.']);
        }

        $laporan->update([
            'status' => StatusLaporan::Diproses,
            'ditangani_oleh' => $penangan->id,
            'catatan_penanganan' => $catatan,
        ]);

        $this->kabariPenyewa($laporan, "Laporan \"{$laporan->judul()}\" diproses", $catatan);
    }

    public function selesai(LaporanKerusakan $laporan, User $penangan, ?string $catatan): void
    {
        if ($laporan->status === StatusLaporan::Selesai) {
            throw ValidationException::withMessages(['catatan_penanganan' => 'Laporan ini sudah selesai.']);
        }

        $laporan->update([
            'status' => StatusLaporan::Selesai,
            'ditangani_oleh' => $laporan->ditangani_oleh ?? $penangan->id,
            'catatan_penanganan' => $catatan ?: $laporan->catatan_penanganan,
            'tanggal_selesai' => now(),
        ]);

        $this->kabariPenyewa($laporan, "Laporan \"{$laporan->judul()}\" selesai", $catatan ?: 'Perbaikan sudah selesai.');
    }

    private function kabariPenyewa(LaporanKerusakan $laporan, string $judul, string $pesan): void
    {
        $this->notifikasi->kirim(
            $laporan->penghuni->user,
            $judul,
            $pesan,
            'laporan',
            route('penyewa.laporan.show', $laporan, false),
        );
    }
}
