<?php

namespace App\Services;

use App\Enums\MetodeBayar;
use App\Enums\Role;
use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * UC09 Unggah Bukti Pembayaran, UC38 Catat Pembayaran Tunai, UC39 Kirim Pengingat Tagihan,
 * UC40 Verifikasi Pembayaran Sewa «extend» UC41 Cetak Kuitansi.
 */
class PembayaranService
{
    public function __construct(
        private TagihanService $tagihan,
        private KuitansiService $kuitansi,
        private NotifikasiService $notifikasi,
    ) {}

    /** Penyewa mengunggah bukti transfer → menunggu verifikasi pemilik. */
    public function unggahBukti(Tagihan $tagihan, UploadedFile $bukti, float $jumlah, string $tanggalBayar): Pembayaran
    {
        if (! $tagihan->bisaDibayar()) {
            throw ValidationException::withMessages(['bukti_transfer' => 'Tagihan ini sudah dibayar atau sedang diperiksa.']);
        }

        $path = $bukti->store('bukti-bayar', 'local');

        $pembayaran = DB::transaction(function () use ($tagihan, $path, $jumlah, $tanggalBayar) {
            $tagihan->update(['status' => StatusTagihan::Menunggu]);

            return $tagihan->pembayaran()->create([
                'tanggal_bayar' => $tanggalBayar,
                'jumlah' => $jumlah,
                'metode' => MetodeBayar::Transfer,
                'bukti_transfer' => $path,
                'status_verifikasi' => StatusPembayaran::Menunggu,
            ]);
        });

        $tagihan->loadMissing('sewa.penghuni.user', 'sewa.kamar');
        $this->notifikasi->keRole(
            Role::Pemilik,
            'Bukti bayar sewa masuk',
            "{$tagihan->sewa->penghuni->user->nama} (kamar {$tagihan->sewa->kamar->kode_kamar}) mengirim bukti transfer ".rupiah($jumlah)." untuk {$tagihan->namaPeriode()}.",
            'pembayaran',
            route('admin.pembayaran.index', ['periode' => $tagihan->periode], false),
        );

        return $pembayaran;
    }

    /** Pemilik menyetujui bukti transfer: tagihan lunas dan kuitansi terbit. */
    public function setujui(Pembayaran $pembayaran, User $pemilik): void
    {
        $this->pastikanMenunggu($pembayaran);

        DB::transaction(function () use ($pembayaran, $pemilik) {
            $pembayaran->update([
                'status_verifikasi' => StatusPembayaran::Disetujui,
                'diverifikasi_oleh' => $pemilik->id,
                'no_kuitansi' => $this->kuitansi->nomorBaru(),
            ]);
            $pembayaran->tagihan->update(['status' => StatusTagihan::Lunas]);
        });

        $tagihan = $pembayaran->tagihan;
        $this->notifikasi->kirim(
            $tagihan->sewa->penghuni->user,
            'Pembayaran disetujui',
            "Pembayaran sewa {$tagihan->namaPeriode()} sudah lunas. Kuitansi {$pembayaran->no_kuitansi} bisa diunduh.",
            'pembayaran',
            route('penyewa.kuitansi', $pembayaran, false),
        );
    }

    /** Pemilik menolak bukti transfer dengan alasan; penyewa bisa mengunggah ulang. */
    public function tolak(Pembayaran $pembayaran, User $pemilik, string $alasan): void
    {
        $this->pastikanMenunggu($pembayaran);

        DB::transaction(function () use ($pembayaran, $pemilik, $alasan) {
            $pembayaran->update([
                'status_verifikasi' => StatusPembayaran::Ditolak,
                'diverifikasi_oleh' => $pemilik->id,
                'alasan_tolak' => $alasan,
            ]);
            $pembayaran->tagihan->update(['status' => $this->tagihan->statusBelumLunas($pembayaran->tagihan)]);
        });

        $tagihan = $pembayaran->tagihan;
        $this->notifikasi->kirim(
            $tagihan->sewa->penghuni->user,
            'Bukti pembayaran ditolak',
            "Bukti transfer {$tagihan->namaPeriode()} ditolak: {$alasan}. Silakan unggah ulang.",
            'pembayaran',
            route('penyewa.tagihan', absolute: false),
        );
    }

    /** UC38: pemilik mencatat pembayaran tunai / pelunasan, lalu penjaga & penyewa diberi tahu. */
    public function catatTunai(Tagihan $tagihan, User $pemilik, string $tanggalBayar): Pembayaran
    {
        if ($tagihan->sudahLunas()) {
            throw ValidationException::withMessages(['tagihan_id' => 'Tagihan ini sudah lunas.']);
        }

        $pembayaran = DB::transaction(function () use ($tagihan, $pemilik, $tanggalBayar) {
            // Bukti transfer yang masih menunggu dianggap tidak berlaku lagi.
            $tagihan->pembayaran()->where('status_verifikasi', StatusPembayaran::Menunggu)->update([
                'status_verifikasi' => StatusPembayaran::Ditolak,
                'alasan_tolak' => 'Dibayar tunai',
                'diverifikasi_oleh' => $pemilik->id,
            ]);
            $tagihan->update(['status' => StatusTagihan::Lunas]);

            return $tagihan->pembayaran()->create([
                'tanggal_bayar' => $tanggalBayar,
                'jumlah' => $tagihan->jumlah,
                'metode' => MetodeBayar::Tunai,
                'status_verifikasi' => StatusPembayaran::Disetujui,
                'diverifikasi_oleh' => $pemilik->id,
                'no_kuitansi' => $this->kuitansi->nomorBaru(),
            ]);
        });

        $tagihan->loadMissing('sewa.penghuni.user', 'sewa.kamar');
        $nama = $tagihan->sewa->penghuni->user->nama;

        $this->notifikasi->keRole(
            Role::Penjaga,
            'Pelunasan dicatat pemilik',
            "Sewa {$tagihan->namaPeriode()} {$nama} (kamar {$tagihan->sewa->kamar->kode_kamar}) sudah lunas, dibayar tunai.",
            'pembayaran',
            route('admin.pembayaran.index', ['periode' => $tagihan->periode], false),
        );
        $this->notifikasi->kirim(
            $tagihan->sewa->penghuni->user,
            'Pembayaran tunai diterima',
            "Pembayaran tunai sewa {$tagihan->namaPeriode()} sudah dicatat. Kuitansi {$pembayaran->no_kuitansi} bisa diunduh.",
            'pembayaran',
            route('penyewa.kuitansi', $pembayaran, false),
        );

        return $pembayaran;
    }

    /** UC39: pengingat di dalam sistem untuk tagihan yang belum dibayar. */
    public function kirimPengingat(Tagihan $tagihan): void
    {
        if (! $tagihan->bisaDibayar()) {
            throw ValidationException::withMessages(['tagihan_id' => 'Pengingat hanya untuk tagihan yang belum dibayar.']);
        }

        $tagihan->loadMissing('sewa.penghuni.user');
        $this->notifikasi->kirim(
            $tagihan->sewa->penghuni->user,
            'Pengingat tagihan',
            'Tagihan sewa '.$tagihan->namaPeriode().' sebesar '.rupiah($tagihan->jumlah).' jatuh tempo '.tanggal($tagihan->jatuh_tempo).'.',
            'tagihan',
            route('penyewa.tagihan', absolute: false),
        );
    }

    private function pastikanMenunggu(Pembayaran $pembayaran): void
    {
        if ($pembayaran->status_verifikasi !== StatusPembayaran::Menunggu) {
            throw ValidationException::withMessages(['pembayaran' => 'Pembayaran ini sudah diverifikasi.']);
        }
    }
}
