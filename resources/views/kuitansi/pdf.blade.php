@php
    $tagihan = $pembayaran->tagihan;
    $sewa = $tagihan->sewa;
    $baris = [
        'No. kuitansi' => $pembayaran->no_kuitansi,
        'Nama penyewa' => $sewa->penghuni->user->nama,
        'Kamar' => $sewa->kamar->kode_kamar.' · '.$sewa->kamar->tipeKamar->nama_tipe,
        'Periode' => $tagihan->namaPeriode(),
        'Metode' => $pembayaran->metode === \App\Enums\MetodeBayar::Transfer ? 'Transfer bank' : 'Tunai',
        'Tanggal bayar' => tanggal($pembayaran->tanggal_bayar),
        'Diverifikasi' => tanggal($pembayaran->updated_at).($pembayaran->verifikator ? ' oleh '.strtolower($pembayaran->verifikator->role->label()) : ''),
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kuitansi {{ $pembayaran->no_kuitansi }}</title>
<style>
    @page { margin: 28px 32px; }
    body { font-family: DejaVu Sans, sans-serif; color: #23262A; font-size: 11px; }
    .kepala { width: 100%; border-collapse: collapse; }
    .kepala td { vertical-align: middle; }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 10px; background: #E1EFE3; color: #24633A; font-weight: bold; font-size: 10px; }
    h1 { font-size: 16px; margin: 18px 0 4px; }
    .muted { color: #5E6266; }
    .jumlah { text-align: center; padding: 10px 0; margin: 14px 0; border-top: 1px dashed #CCCFD2; border-bottom: 1px dashed #CCCFD2; }
    .jumlah .nilai { font-size: 22px; font-weight: bold; }
    table.rincian { width: 100%; border-collapse: collapse; }
    table.rincian td { padding: 5px 0; }
    table.rincian td.kanan { text-align: right; font-weight: bold; }
    .kaki { margin-top: 26px; font-size: 9px; color: #5E6266; border-top: 1px solid #E1E3E5; padding-top: 8px; }
</style>
</head>
<body>
    <table class="kepala">
        <tr>
            <td>@if ($logo)<img src="{{ $logo }}" alt="Renatha Living" style="height: 42px">@else<b>Renatha Living</b>@endif</td>
            <td style="text-align: right"><span class="badge">Lunas</span></td>
        </tr>
    </table>

    <h1>Kuitansi pembayaran sewa</h1>
    <div class="muted">{{ config('renatha.alamat') }}</div>

    <div class="jumlah">
        <div class="muted">Jumlah dibayar</div>
        <div class="nilai">{{ rupiah($pembayaran->jumlah) }}</div>
    </div>

    <table class="rincian">
        @foreach ($baris as $label => $nilai)
            <tr><td class="muted">{{ $label }}</td><td class="kanan">{{ $nilai }}</td></tr>
        @endforeach
    </table>

    <div class="kaki">Kuitansi ini dibuat otomatis oleh Sistem Informasi Manajemen Kos Renatha Living dan sah tanpa tanda tangan.</div>
</body>
</html>
