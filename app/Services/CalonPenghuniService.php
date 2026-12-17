<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\StatusCalon;
use App\Enums\StatusSurvei;
use App\Enums\StatusVerifikasiDp;
use App\Models\CalonPenghuni;
use App\Models\JadwalSurvei;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * UC05 Daftar & Jadwalkan Survei, UC07 Unggah Bukti DP, UC26 Konfirmasi Survei.
 */
class CalonPenghuniService
{
    public function __construct(private NotifikasiService $notifikasi) {}

    /**
     * @param  array{nama: string, no_hp: string, email?: ?string, pekerjaan?: ?string, tipe_kamar_id?: ?int, rencana_masuk?: ?string, persetujuan_data_pada?: ?string}  $data
     */
    public function daftar(array $data, string $tanggal, string $jam, ?string $catatan): CalonPenghuni
    {
        $calon = DB::transaction(function () use ($data, $tanggal, $jam, $catatan) {
            if ($this->slotTerisi($tanggal, $jam)) {
                throw ValidationException::withMessages(['jam' => 'Jam ini baru saja dipesan orang lain. Pilih jam lain.']);
            }

            $calon = CalonPenghuni::create([
                ...$data,
                'no_hp' => User::normalisasiNoHp($data['no_hp']),
                'kode_daftar' => $this->kodeBaru(),
                'status' => StatusCalon::Daftar,
            ]);

            $calon->jadwalSurvei()->create([
                'tanggal' => $tanggal,
                'jam' => str_replace('.', ':', $jam),
                'catatan' => $catatan,
                'status' => StatusSurvei::Dijadwalkan,
            ]);

            return $calon;
        });

        $this->notifikasi->kePengelola(
            'Jadwal survei baru',
            "{$calon->nama} ({$calon->namaTipeDiminati()}) survei ".tanggal($tanggal, 'D j M').", {$jam}.",
            'survei',
            route('admin.calon-penghuni.index', absolute: false),
        );

        return $calon;
    }

    public function slotTerisi(string $tanggal, string $jam): bool
    {
        return JadwalSurvei::query()
            ->whereDate('tanggal', $tanggal)
            ->where('jam', 'like', str_replace('.', ':', $jam).'%')
            ->where('status', StatusSurvei::Dijadwalkan)
            ->exists();
    }

    /** Kode "RL-YYMM-NN", urut per bulan pendaftaran. */
    public function kodeBaru(?Carbon $waktu = null): string
    {
        $awalan = 'RL-'.($waktu ?? now())->format('ym').'-';
        $terakhir = CalonPenghuni::query()->where('kode_daftar', 'like', $awalan.'%')->orderByDesc('id')->value('kode_daftar');
        $urut = $terakhir ? ((int) substr($terakhir, strlen($awalan))) + 1 : 1;

        return $awalan.str_pad((string) $urut, 2, '0', STR_PAD_LEFT);
    }

    public function konfirmasiSurvei(CalonPenghuni $calon): void
    {
        DB::transaction(function () use ($calon) {
            $calon->surveiTerakhir?->update(['status' => StatusSurvei::Selesai]);
            $calon->update(['status' => StatusCalon::Survei]);
        });
    }

    public function batalkan(CalonPenghuni $calon): void
    {
        DB::transaction(function () use ($calon) {
            $calon->jadwalSurvei()->where('status', StatusSurvei::Dijadwalkan)->update(['status' => StatusSurvei::Batal]);
            $calon->update(['status' => StatusCalon::Batal]);
        });
    }

    /** Boleh unggah bukti DP setelah survei selesai, atau mengulang setelah DP ditolak. */
    public function bolehUnggahDp(CalonPenghuni $calon): bool
    {
        return $calon->status === StatusCalon::Survei
            || ($calon->status === StatusCalon::Dp && $calon->dpTerakhir?->status_verifikasi === StatusVerifikasiDp::Ditolak);
    }

    public function unggahDp(CalonPenghuni $calon, UploadedFile $bukti, float $jumlah, string $tanggalBayar): void
    {
        $path = $bukti->store('dp', 'local');

        DB::transaction(function () use ($calon, $path, $jumlah, $tanggalBayar) {
            $calon->pembayaranDp()->create([
                'jumlah' => $jumlah,
                'tanggal_bayar' => $tanggalBayar,
                'bukti_transfer' => $path,
                'status_verifikasi' => StatusVerifikasiDp::Menunggu,
            ]);
            $calon->update(['status' => StatusCalon::Dp]);
        });

        $this->notifikasi->keRole(
            Role::Manager,
            'Bukti DP perlu diverifikasi',
            "{$calon->nama} ({$calon->kode_daftar}) mengunggah bukti DP ".rupiah($jumlah).'.',
            'dp',
            route('admin.calon-penghuni.index', absolute: false),
        );
    }
}
