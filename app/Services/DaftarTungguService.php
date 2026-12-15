<?php

namespace App\Services;

use App\Enums\StatusAntrean;
use App\Enums\StatusCalon;
use App\Enums\StatusKamar;
use App\Enums\StatusVerifikasiDp;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use App\Models\Kamar;
use App\Models\PembayaranDp;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * UC27 Kelola Daftar Tunggu, UC28 Tawarkan Kamar Kosong,
 * UC35 Verifikasi DP «include» UC36 Masukkan ke Daftar Tunggu.
 */
class DaftarTungguService
{
    /** UC35 + UC36: DP diterima → calon otomatis masuk antrean, urut tanggal DP diverifikasi. */
    public function verifikasiDp(PembayaranDp $dp, bool $diterima, User $pemilik): void
    {
        if ($dp->status_verifikasi !== StatusVerifikasiDp::Menunggu) {
            throw ValidationException::withMessages(['dp' => 'Bukti DP ini sudah diverifikasi.']);
        }

        DB::transaction(function () use ($dp, $diterima, $pemilik) {
            $dp->update([
                'status_verifikasi' => $diterima ? StatusVerifikasiDp::Diterima : StatusVerifikasiDp::Ditolak,
                'diverifikasi_oleh' => $pemilik->id,
            ]);

            if (! $diterima) {
                return;
            }

            $dp->calonPenghuni->update(['status' => StatusCalon::Antre]);

            DaftarTunggu::query()->updateOrCreate(
                ['calon_penghuni_id' => $dp->calon_penghuni_id],
                ['tanggal_dp' => today(), 'status' => StatusAntrean::Menunggu, 'kamar_ditawarkan_id' => null, 'ditawarkan_pada' => null],
            );

            $this->susunUlangPosisi();
        });
    }

    /** Posisi 1..n untuk antrean yang berjalan, urut tanggal DP lalu urutan masuk. */
    public function susunUlangPosisi(): void
    {
        DaftarTunggu::query()->whereNotIn('status', [StatusAntrean::Menunggu->value, StatusAntrean::Ditawarkan->value])->update(['posisi' => null]);

        foreach (DaftarTunggu::query()->berjalan()->get()->values() as $i => $antrean) {
            if ($antrean->posisi !== $i + 1) {
                $antrean->update(['posisi' => $i + 1]);
            }
        }
    }

    public function posisi(CalonPenghuni $calon): ?int
    {
        $antrean = $calon->daftarTunggu;

        if (! $antrean || ! in_array($antrean->status, [StatusAntrean::Menunggu, StatusAntrean::Ditawarkan], true)) {
            return null;
        }

        return DaftarTunggu::query()->berjalan()->pluck('id')->search($antrean->id) + 1;
    }

    /**
     * Kamar kosong yang bisa ditawarkan ke tiap antrean menunggu: untuk setiap kamar kosong,
     * antrean paling depan yang minatnya cocok (atau "Bebas") mendapat giliran.
     *
     * @return Collection<int, Kamar> [daftar_tunggu_id => kamar]
     */
    public function tawaranTersedia(): Collection
    {
        $antrean = DaftarTunggu::query()->berjalan()->where('status', StatusAntrean::Menunggu)->with('calonPenghuni')->get();
        $hasil = collect();

        Kamar::query()->where('status', StatusKamar::Kosong)->orderBy('kode_kamar')->get()
            ->each(function (Kamar $kamar) use ($antrean, $hasil) {
                $giliran = $antrean->first(fn (DaftarTunggu $a) => ! $hasil->has($a->id)
                    && in_array($a->calonPenghuni->tipe_kamar_id, [null, $kamar->tipe_kamar_id], false));

                if ($giliran) {
                    $hasil->put($giliran->id, $kamar);
                }
            });

        return $hasil;
    }

    /** UC28: kamar kosong ditawarkan ke antrean yang mendapat giliran. */
    public function tawarkan(DaftarTunggu $antrean, Kamar $kamar): void
    {
        $giliran = $this->tawaranTersedia();

        if ($giliran->get($antrean->id)?->id !== $kamar->id) {
            throw ValidationException::withMessages(['kamar' => "Kamar {$kamar->kode_kamar} bukan giliran antrean ini atau sudah tidak kosong."]);
        }

        DB::transaction(function () use ($antrean, $kamar) {
            $antrean->update(['status' => StatusAntrean::Ditawarkan, 'kamar_ditawarkan_id' => $kamar->id, 'ditawarkan_pada' => now()]);
            $kamar->update(['status' => StatusKamar::Ditawarkan]);
        });
    }

    /** Calon menolak/menunda tawaran: kamar kembali kosong, calon tetap di antrean. */
    public function batalkanTawaran(DaftarTunggu $antrean): void
    {
        DB::transaction(function () use ($antrean) {
            $antrean->kamarDitawarkan?->update(['status' => StatusKamar::Kosong]);
            $antrean->update(['status' => StatusAntrean::Menunggu, 'kamar_ditawarkan_id' => null, 'ditawarkan_pada' => null]);
        });
    }

    /** Calon mundur dari antrean. */
    public function keluarkan(DaftarTunggu $antrean): void
    {
        DB::transaction(function () use ($antrean) {
            if ($antrean->status === StatusAntrean::Ditawarkan) {
                $antrean->kamarDitawarkan?->update(['status' => StatusKamar::Kosong]);
            }
            $antrean->update(['status' => StatusAntrean::Batal, 'kamar_ditawarkan_id' => null]);
            $antrean->calonPenghuni->update(['status' => StatusCalon::Batal]);
            $this->susunUlangPosisi();
        });
    }
}
