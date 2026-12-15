@php
    use App\Enums\StatusPembayaran;
    use App\Enums\StatusTagihan;
    $bayar = $tagihan->pembayaranDisetujui ?? $tagihan->pembayaranTerakhir;
    $ditolak = $bayar?->status_verifikasi === StatusPembayaran::Ditolak;
    $lunas = $tagihan->status === StatusTagihan::Lunas;
    // [judul, keterangan, keadaan: selesai|aktif|nanti]
    $langkah = [
        ['Tagihan terbit', tanggal($tagihan->created_at, 'j M Y, H.i'), 'selesai'],
        ['Bukti transfer dikirim', $bayar && ! $ditolak ? ($bayar->metode === \App\Enums\MetodeBayar::Tunai ? 'Dibayar tunai' : tanggal($bayar->created_at, 'j M Y, H.i')) : 'Belum ada bukti', $bayar && ! $ditolak ? 'selesai' : 'aktif'],
        ['Diperiksa pemilik kos', $lunas ? tanggal($bayar->updated_at, 'j M Y, H.i') : ($ditolak ? 'Ditolak, unggah ulang' : ($bayar ? 'Sedang menunggu' : '-')), $lunas ? 'selesai' : ($bayar && ! $ditolak ? 'aktif' : 'nanti')],
        ['Lunas dan kuitansi terbit', $lunas ? $bayar->no_kuitansi : 'Muncul di riwayat pembayaran', $lunas ? 'selesai' : 'nanti'],
    ];
@endphp
<x-layouts.penyewa judul="Status pembayaran" :kembali="route('penyewa.tagihan')" aktif="tagihan">
    <div class="kartu !p-[18px] items-center text-center">
        @if ($lunas)
            <div class="w-16 h-16 rounded-full bg-success-soft flex items-center justify-center"><x-icon name="check" size="32" stroke="#24633A" /></div>
            <div class="text-xl font-extrabold">Pembayaran lunas</div>
            <div class="text-sm text-muted leading-normal">Sewa {{ $tagihan->namaPeriode() }} sudah lunas. Kuitansi bisa diunduh.</div>
        @elseif ($ditolak)
            <div class="w-16 h-16 rounded-full bg-danger-soft flex items-center justify-center"><x-icon name="alert" size="32" stroke="#B42318" /></div>
            <div class="text-xl font-extrabold">Bukti ditolak</div>
            <div class="text-sm text-muted leading-normal">Alasan: {{ $bayar->alasan_tolak }}</div>
        @else
            <div class="w-16 h-16 rounded-full bg-warning-soft flex items-center justify-center"><x-icon name="clock" size="32" stroke="#7A4B00" /></div>
            <div class="text-xl font-extrabold">Bukti terkirim</div>
            <div class="text-sm text-muted leading-normal">Pemilik kos akan memeriksa bukti Anda, biasanya kurang dari 1x24 jam.</div>
        @endif
        <x-badge :status="$tagihan->status" />
    </div>

    <div class="kartu !p-[18px] !gap-4">
        <h2 class="m-0 text-base font-bold">Perjalanan pembayaran</h2>
        @foreach ($langkah as [$judul, $ket, $keadaan])
            <div class="flex gap-3 items-start">
                @if ($keadaan === 'selesai')
                    <span class="w-7 h-7 rounded-full bg-terracotta flex items-center justify-center shrink-0"><x-icon name="check" size="16" stroke="#FFFFFF" /></span>
                @elseif ($keadaan === 'aktif')
                    <span class="w-7 h-7 rounded-full bg-lamp flex items-center justify-center shrink-0"><x-icon name="clock" size="16" stroke="#2A1A10" /></span>
                @else
                    <span class="w-7 h-7 rounded-full border-2 border-[#CCCFD2] shrink-0"></span>
                @endif
                <div>
                    <div @class(['text-sm font-bold', 'text-ink' => $keadaan !== 'nanti', 'text-muted' => $keadaan === 'nanti'])>{{ $judul }}</div>
                    <div class="text-xs text-muted">{{ $ket }}</div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($lunas && $tagihan->pembayaranDisetujui)
        <a href="{{ route('penyewa.kuitansi', $tagihan->pembayaranDisetujui) }}" class="btn btn-gelap btn-besar !h-[50px] gap-2"><x-icon name="file" stroke="#FFFFFF" />Lihat kuitansi</a>
    @elseif ($tagihan->bisaDibayar())
        <a href="{{ route('penyewa.tagihan.bayar', $tagihan) }}" class="btn btn-gelap btn-besar !h-[50px] gap-2"><x-icon name="upload" stroke="#FFFFFF" />Unggah ulang bukti</a>
    @else
        <div class="bg-[#FDF0EA] border border-[#F5C9B3] rounded-[20px] px-[18px] py-4 text-[13px] leading-normal"><b>Jika ditolak</b>, alasan dari pemilik muncul di sini (misalnya nominal kurang) dan Anda bisa mengunggah ulang.</div>
    @endif
    <a href="{{ route('penyewa.beranda') }}" class="btn btn-garis-primer">Kembali ke beranda</a>
</x-layouts.penyewa>
