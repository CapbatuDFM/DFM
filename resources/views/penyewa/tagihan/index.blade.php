@php
    use App\Enums\StatusTagihan;
    $bank = config('renatha.bank');
@endphp
<x-layouts.penyewa :judul="$tagihan ? 'Tagihan '.$tagihan->bulan()->translatedFormat('F') : 'Tagihan'" :kembali="route('penyewa.beranda')" aktif="tagihan">
    @if (! $tagihan)
        <x-kosong>Belum ada tagihan.</x-kosong>
    @else
        @php
            $sewa = $tagihan->sewa;
            $bayar = $tagihan->pembayaranTerakhir;
        @endphp
        <div class="kartu !p-[18px]">
            <div class="flex justify-between items-center">
                <span class="text-[13px] text-muted">No. tagihan INV-{{ $tagihan->periode }}-{{ $sewa->kamar->kode_kamar }}</span>
                <x-badge :status="$tagihan->status" />
            </div>
            <div class="text-[30px] font-extrabold">{{ str_replace('Rp', 'Rp ', rupiah($tagihan->jumlah)) }}</div>
            @foreach ([
                'Periode' => '1 sampai '.$tagihan->bulan()->endOfMonth()->translatedFormat('j M Y'),
                'Jatuh tempo' => tanggal($tagihan->jatuh_tempo, 'j M Y'),
            ] as $label => $nilai)
                <div class="flex justify-between gap-3 text-sm"><span class="text-muted">{{ $label }}</span><span class="font-semibold text-right">{{ $nilai }}</span></div>
            @endforeach
            <div class="h-px bg-surface-3"></div>
            <div class="flex justify-between gap-3 text-sm"><span class="text-muted">Sewa kamar {{ $sewa->kamar->kode_kamar }} ({{ $sewa->kamar->tipeKamar->nama_tipe }})</span><span class="font-semibold text-right">{{ str_replace('Rp', 'Rp ', rupiah($tagihan->jumlah)) }}</span></div>
            <div class="flex justify-between gap-3 text-sm"><span class="text-muted">Total</span><span class="font-extrabold text-right">{{ str_replace('Rp', 'Rp ', rupiah($tagihan->jumlah)) }}</span></div>
        </div>

        @if ($tagihan->bisaDibayar())
            @if ($bayar?->status_verifikasi === \App\Enums\StatusPembayaran::Ditolak)
                <div class="bg-[#FDF0EA] border border-[#F5C9B3] rounded-[20px] px-[18px] py-4 text-[13px] leading-normal">
                    <b>Bukti sebelumnya ditolak</b>: {{ $bayar->alasan_tolak }}. Silakan unggah ulang.
                </div>
            @endif
            <div class="kartu !p-[18px]">
                <h2 class="m-0 text-base font-bold">Transfer ke</h2>
                <div class="bg-surface-2 rounded-xl px-3.5 py-3 text-sm leading-[1.7]">
                    <div class="font-extrabold">{{ $bank['nama'] }} · {{ $bank['no_rekening'] }}</div>
                    <div>a.n. {{ placeholder($bank['atas_nama']) ? config('renatha.nama_pemilik') : $bank['atas_nama'] }}</div>
                </div>
                <div class="text-[13px] text-muted leading-normal">Setelah transfer, foto atau screenshot buktinya lalu unggah di langkah berikutnya. Bayar tunai? Serahkan ke penjaga, status akan diperbarui oleh pemilik.</div>
            </div>
            <a href="{{ route('penyewa.tagihan.bayar', $tagihan) }}" class="btn btn-gelap btn-besar !h-[50px] gap-2">
                <x-icon name="upload" stroke="#FFFFFF" />Unggah bukti transfer
            </a>
        @elseif ($tagihan->status === StatusTagihan::Menunggu)
            <a href="{{ route('penyewa.tagihan.status', $tagihan) }}" class="btn btn-gelap btn-besar !h-[50px]">Lihat status pembayaran</a>
        @elseif ($tagihan->pembayaranDisetujui)
            <div class="banner banner-hijau !rounded-[20px] text-sm">Tagihan ini sudah lunas. Terima kasih.</div>
            <a href="{{ route('penyewa.kuitansi', $tagihan->pembayaranDisetujui) }}" class="btn btn-gelap btn-besar !h-[50px] gap-2"><x-icon name="file" stroke="#FFFFFF" />Lihat kuitansi</a>
        @endif
    @endif
    <a href="{{ route('penyewa.riwayat') }}" class="btn btn-garis-primer gap-2">Riwayat pembayaran</a>
</x-layouts.penyewa>
