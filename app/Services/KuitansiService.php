<?php

namespace App\Services;

use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class KuitansiService
{
    /** Nomor kuitansi berurutan per bulan, mis. "KW-202612-0007". */
    public function nomorBaru(?Carbon $tanggal = null): string
    {
        $awalan = 'KW-'.($tanggal ?? now())->format('Ym').'-';

        $terakhir = Pembayaran::query()
            ->where('no_kuitansi', 'like', $awalan.'%')
            ->orderByDesc('no_kuitansi')
            ->value('no_kuitansi');

        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $awalan.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    /** Kuitansi PDF (A5) untuk pembayaran yang sudah disetujui. */
    public function pdf(Pembayaran $pembayaran): \Barryvdh\DomPDF\PDF
    {
        $pembayaran->loadMissing(['tagihan.sewa.penghuni.user', 'tagihan.sewa.kamar.tipeKamar', 'verifikator']);

        $logo = public_path('images/logo-full.png');

        return Pdf::loadView('kuitansi.pdf', [
            'pembayaran' => $pembayaran,
            'logo' => is_file($logo) ? 'data:image/png;base64,'.base64_encode((string) file_get_contents($logo)) : null,
        ])->setPaper('a5', 'portrait');
    }
}
