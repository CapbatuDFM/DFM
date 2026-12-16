<x-layouts.penyewa judul="Kamar saya" :kembali="route('penyewa.beranda')" aktif="kamar">
    @if (! $sewa)
        <x-kosong>Anda tidak memiliki sewa kamar yang aktif.</x-kosong>
    @else
        @php $kamar = $sewa->kamar; @endphp
        <div class="bg-terracotta text-white rounded-3xl p-[18px] flex flex-col gap-2.5">
            <div class="flex justify-between items-end">
                <div>
                    <div class="text-[13px] text-line">Kamar {{ $kamar->tipeKamar->nama_tipe }} {{ $kamar->tipeKamar->ukuran }} · Lantai {{ $kamar->lantai }}</div>
                    <div class="text-4xl font-extrabold leading-[1.1]">{{ $kamar->kode_kamar }}</div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-line">Sewa / bulan</div>
                    <div class="text-base font-extrabold">{{ str_replace('Rp', 'Rp ', rupiah($sewa->harga_sewa)) }}</div>
                </div>
            </div>
            <div class="h-2 rounded bg-terracotta-hover overflow-hidden"><div class="h-full bg-lamp" style="width: {{ $sewa->persenBerjalan() }}%"></div></div>
            <div class="flex justify-between text-xs text-line"><span>Masuk {{ tanggal($sewa->tanggal_masuk, 'j M Y') }}</span><span>Habis {{ tanggal($sewa->tanggal_berakhir, 'j M Y') }}</span></div>
        </div>

        <div class="kartu !p-[18px]">
            <h2 class="m-0 text-base font-bold">Fasilitas</h2>
            <div class="flex flex-wrap gap-2">
                @foreach (['Full furnished', ...$barangKamar, ...$fasilitasBersama] as $f)
                    <span class="px-3 py-1.5 rounded-full bg-surface-3 text-[13px] font-semibold">{{ $f }}</span>
                @endforeach
            </div>
        </div>

        <div class="kartu !p-[18px] !gap-0">
            <h2 class="m-0 mb-1.5 text-base font-bold">Barang di kamar</h2>
            @foreach ($barangKamar as $barang)
                @php $rusak = in_array($barang, $barangRusak, true); @endphp
                <div class="flex justify-between items-center py-2.5 border-b border-surface-3">
                    <div class="text-sm font-bold">{{ $barang }}</div>
                    @if ($rusak)
                        <x-badge tone="danger">Dilaporkan rusak</x-badge>
                    @else
                        <a href="{{ route('penyewa.lapor', ['barang' => $barang]) }}" class="text-xs font-bold no-underline !text-muted">Lapor</a>
                    @endif
                </div>
            @endforeach
            <a href="{{ route('penyewa.lapor') }}" class="mt-3 text-sm font-bold no-underline">Ada yang rusak? Laporkan</a>
            <a href="{{ route('penyewa.kebersihan') }}" class="mt-2 text-sm font-bold no-underline">Minta kamar dibersihkan</a>
        </div>
    @endif
</x-layouts.penyewa>
