<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\StatusAntrean;
use App\Enums\StatusCalon;
use App\Enums\StatusKamar;
use App\Enums\StatusSewa;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * UC23 Tambah Penghuni «include» UC24 Buat Akun Portal Penyewa,
 * UC22 Catat Penghuni Keluar, UC25/UC44 Reset Sandi.
 */
class PenghuniService
{
    public function __construct(
        private TagihanService $tagihan,
        private NotifikasiService $notifikasi,
        private DaftarTungguService $daftarTunggu,
    ) {}

    /**
     * @param  array{nama: string, no_hp: string, email?: ?string, kamar_id: int, tanggal_masuk: string, lama_bulan: int, nik?: ?string, alamat_asal?: ?string, kontak_darurat?: ?string, no_darurat?: ?string, foto_ktp?: ?string}  $data
     * @return array{penghuni: Penghuni, sandi: string}
     */
    public function tambah(array $data, ?CalonPenghuni $calon = null): array
    {
        $sandi = $this->sandiSementara();

        $penghuni = DB::transaction(function () use ($data, $calon, $sandi) {
            $kamar = Kamar::query()->lockForUpdate()->findOrFail($data['kamar_id']);

            if (! in_array($kamar->status, [StatusKamar::Kosong, StatusKamar::Ditawarkan], true) || $kamar->sewaAktif()->exists()) {
                throw ValidationException::withMessages(['kamar_id' => "Kamar {$kamar->kode_kamar} tidak kosong."]);
            }

            $user = User::create([
                'nama' => $data['nama'],
                'no_hp' => User::normalisasiNoHp($data['no_hp']),
                'email' => filled($data['email'] ?? null) ? Str::lower($data['email']) : null,
                'password' => $sandi,
                'role' => Role::Penyewa,
                'wajib_ganti_sandi' => true,
            ]);

            $penghuni = Penghuni::create([
                'user_id' => $user->id,
                'calon_penghuni_id' => $calon?->id,
                'nik' => $data['nik'] ?? null,
                'alamat_asal' => $data['alamat_asal'] ?? null,
                'kontak_darurat' => $data['kontak_darurat'] ?? null,
                'no_darurat' => User::normalisasiNoHp($data['no_darurat'] ?? null),
                'foto_ktp' => $data['foto_ktp'] ?? null,
            ]);

            $masuk = Carbon::parse($data['tanggal_masuk'])->startOfDay();
            $sewa = $penghuni->sewa()->create([
                'kamar_id' => $kamar->id,
                'tanggal_masuk' => $masuk,
                'tanggal_berakhir' => $masuk->copy()->addMonthsNoOverflow((int) $data['lama_bulan'])->subDay(),
                'harga_sewa' => $kamar->tipeKamar->harga_bulanan,
                'status' => StatusSewa::Aktif,
            ]);

            $kamar->update(['status' => StatusKamar::Terisi, 'catatan' => null]);

            if ($calon) {
                $calon->update(['status' => StatusCalon::JadiPenghuni]);
                $calon->daftarTunggu?->update(['status' => StatusAntrean::Diterima, 'kamar_ditawarkan_id' => $kamar->id]);
            }

            // Kamar yang sempat ditawarkan ke antrean lain dikembalikan.
            DaftarTunggu::query()
                ->where('kamar_ditawarkan_id', $kamar->id)
                ->where('status', StatusAntrean::Ditawarkan)
                ->update(['status' => StatusAntrean::Menunggu, 'kamar_ditawarkan_id' => null, 'ditawarkan_pada' => null]);

            if ($masuk->lte(now()->endOfMonth())) {
                $this->tagihan->buatUntuk($sewa, $masuk->copy()->startOfMonth());
            }

            if ($calon) {
                $this->daftarTunggu->susunUlangPosisi();
            }

            return $penghuni;
        });

        return ['penghuni' => $penghuni, 'sandi' => $sandi];
    }

    /** UC22: sewa selesai, kamar kosong, akun portal dinonaktifkan, antrean #1 disorot. */
    public function keluar(Sewa $sewa, Carbon $tanggal): void
    {
        DB::transaction(function () use ($sewa, $tanggal) {
            $sewa->update(['status' => StatusSewa::Selesai, 'tanggal_keluar' => $tanggal]);
            $sewa->kamar->update(['status' => StatusKamar::Kosong]);
            $sewa->penghuni->user->update(['status_aktif' => false]);
        });

        $antreanPertama = DaftarTunggu::query()->berjalan()->where('status', StatusAntrean::Menunggu)->with('calonPenghuni')->first();
        $kode = $sewa->kamar->kode_kamar;

        $this->notifikasi->kePengelola(
            "Kamar {$kode} kosong",
            $antreanPertama
                ? "{$sewa->penghuni->user->nama} keluar dari kamar {$kode}. Tawarkan ke antrean #1: {$antreanPertama->calonPenghuni->nama}."
                : "{$sewa->penghuni->user->nama} keluar dari kamar {$kode}. Belum ada antrean daftar tunggu.",
            'kamar',
            route('admin.daftar-tunggu.index', absolute: false),
        );
    }

    /** UC25/UC44: sandi sementara baru, wajib diganti saat login berikutnya. */
    public function resetSandi(User $user): string
    {
        $sandi = $this->sandiSementara();

        $user->forceFill(['password' => $sandi, 'wajib_ganti_sandi' => true])->save();

        return $sandi;
    }

    /** Sandi awal, mis. "RNL-4821KQ". Ditampilkan sekali ke pengelola. */
    public function sandiSementara(): string
    {
        return 'RNL-'.random_int(1000, 9999).Str::upper(Str::random(2));
    }
}
