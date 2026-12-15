@php
    $tagihan = $pembayaran->tagihan;
    $sewa = $tagihan->sewa;
    $baris = [
        'No. kuitansi' => $pembayaran->no_kuitansi,
        'Nama penyewa' => $sewa->penghuni->user->nama,
        'Kamar' => $sewa->kamar->kode_kamar.' · '.$sewa->kamar->tipeKamar->nama_tipe,
        'Periode' => $tagihan->namaPeriode(),
        'Metode' => $pembayaran->metode === \App\Enums\MetodeBayar::Transfer ? 'Transfer bank' : 'Tunai',
        'Tanggal bayar' => tanggal($pembayaran->tanggal_bayar, 'j M Y'),
        'Diverifikasi' => tanggal($pembayaran->updated_at, 'j M Y').($pembayaran->verifikator ? ' oleh '.strtolower($pembayaran->verifikator->role->label()) : ''),
    ];
    $teksBagikan = "Kuitansi {$pembayaran->no_kuitansi} Renatha Living: sewa kamar {$sewa->kamar->kode_kamar} {$tagihan->namaPeriode()} ".rupiah($pembayaran->jumlah).', lunas '.tanggal($pembayaran->tanggal_bayar).'.';
@endphp
<x-layouts.penyewa judul="Kuitansi" :kembali="route('penyewa.riwayat')" aktif="tagihan">
    <div class="kartu !p-[18px] !gap-3.5">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2"><x-logo varian="mark" class="h-[34px] w-auto shrink-0" /><b class="text-[15px]">Renatha Living</b></div>
            <x-badge tone="success">Lunas</x-badge>
        </div>
        <div class="text-center py-2 border-y border-dashed border-[#CCCFD2]">
            <div class="text-xs text-muted">Jumlah dibayar</div>
            <div class="text-[28px] font-extrabold">{{ str_replace('Rp', 'Rp ', rupiah($pembayaran->jumlah)) }}</div>
        </div>
        @foreach ($baris as $label => $nilai)
            <div class="flex justify-between gap-3 text-sm"><span class="text-muted">{{ $label }}</span><span class="font-semibold text-right">{{ $nilai }}</span></div>
        @endforeach
    </div>
    <a href="{{ route('penyewa.kuitansi.pdf', $pembayaran) }}" class="btn btn-gelap btn-besar !h-[50px] gap-2"><x-icon name="file" stroke="#FFFFFF" />Unduh PDF</a>
    <a href="https://wa.me/?text={{ rawurlencode($teksBagikan) }}" target="_blank" rel="noopener" class="btn btn-garis-primer">Bagikan kuitansi</a>
</x-layouts.penyewa>
