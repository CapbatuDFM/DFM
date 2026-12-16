<x-layouts.penyewa :judul="$user->nama" aktif="beranda">
    <x-slot:header>
        <header class="sticky top-0 z-10 bg-white text-ink px-5 pt-[22px] pb-2 flex items-center gap-3">
            <div>
                <div class="text-[13px] text-muted">{{ $salam }}</div>
                <div class="text-[28px] font-semibold tracking-[-0.02em] font-display leading-tight">{{ $user->nama }}</div>
            </div>
            <a href="{{ route('penyewa.notifikasi') }}" aria-label="Notifikasi" class="relative w-11 h-11 rounded-full bg-surface-2 flex items-center justify-center ml-auto shrink-0">
                <x-icon name="bell" stroke="#23262A" />
                @if ($adaNotifikasi)
                    <span class="absolute top-[9px] right-2.5 w-[9px] h-[9px] rounded-full bg-lamp"></span>
                @endif
            </a>
        </header>
    </x-slot:header>

    @if ($tagihan)
        @php $sisa = (int) today()->diffInDays($tagihan->jatuh_tempo, false); @endphp
        <div class="bg-terracotta text-white rounded-3xl p-[18px] flex flex-col gap-2.5">
            <div class="flex justify-between items-center">
                <span class="text-[13px] text-line">Tagihan {{ $tagihan->namaPeriode() }}</span>
                <x-badge :status="$tagihan->status" />
            </div>
            <div class="text-[30px] font-extrabold">{{ str_replace('Rp', 'Rp ', rupiah($tagihan->jumlah)) }}</div>
            <div class="text-[13px] text-line">
                Jatuh tempo {{ tanggal($tagihan->jatuh_tempo, 'j M Y') }} ·
                {{ $sisa > 0 ? $sisa.' hari lagi' : ($sisa === 0 ? 'hari ini' : 'lewat '.abs($sisa).' hari') }}
            </div>
            @if ($tagihan->bisaDibayar())
                <a href="{{ route('penyewa.tagihan') }}" class="h-[46px] rounded-full bg-lamp !text-[#2A1A10] font-extrabold text-sm flex items-center justify-center no-underline">Bayar sekarang</a>
            @else
                <a href="{{ route('penyewa.tagihan.status', $tagihan) }}" class="h-[46px] rounded-full bg-white/15 !text-white font-bold text-sm flex items-center justify-center no-underline">Lihat status pembayaran</a>
            @endif
        </div>
    @else
        <div class="bg-terracotta text-white rounded-3xl p-[18px] flex flex-col gap-1.5">
            <span class="text-[13px] text-line">Tagihan</span>
            <div class="text-xl font-extrabold">Tidak ada tagihan yang perlu dibayar</div>
            <a href="{{ route('penyewa.riwayat') }}" class="text-[13px] font-bold !text-white">Lihat riwayat pembayaran</a>
        </div>
    @endif

    <div class="grid grid-cols-4 gap-2 py-1">
        @foreach ([
            [route('penyewa.tagihan'), 'tagihan', 'Bayar sewa'],
            [route('penyewa.riwayat'), 'file', 'Riwayat'],
            [route('penyewa.kamar'), 'kamar', 'Kamar saya'],
            [route('penyewa.kebersihan'), 'bersih', 'Bersihkan'],
        ] as [$url, $ikon, $label])
            <a href="{{ $url }}" class="flex flex-col items-center gap-1.5 no-underline !text-ink text-xs font-bold text-center">
                <span class="w-[52px] h-[52px] rounded-2xl bg-terracotta-soft flex items-center justify-center"><x-icon :name="$ikon" stroke="#9C4A33" /></span>
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($laporan)
        <a href="{{ route('penyewa.laporan.show', $laporan) }}" class="kartu !p-[18px] no-underline !text-ink">
            <div class="flex justify-between items-center">
                <span class="text-[13px] text-muted">Laporan kerusakan aktif</span>
                <x-badge :status="$laporan->status" />
            </div>
            <div class="text-[15px] font-bold">{{ $laporan->judul() }}</div>
            <div class="text-[13px] text-muted">{{ $laporan->catatan_penanganan ?: 'Menunggu ditindaklanjuti penjaga kos.' }}</div>
        </a>
    @endif

    @if ($sewa)
        <div class="kartu !p-[18px]">
            <div class="flex justify-between items-center">
                <h2 class="m-0 text-base font-bold">Kamar {{ $sewa->kamar->kode_kamar }}</h2>
                <a href="{{ route('penyewa.kamar') }}" class="text-[13px] font-bold no-underline">Detail</a>
            </div>
            <div class="h-2 rounded bg-line-soft overflow-hidden"><div class="h-full bg-terracotta" style="width: {{ $sewa->persenBerjalan() }}%"></div></div>
            <div class="text-[13px] text-muted">Kontrak berjalan {{ $sewa->bulanBerjalan() }} dari {{ $sewa->lamaBulan() }} bulan · habis {{ tanggal($sewa->tanggal_berakhir, 'j M Y') }}</div>
        </div>
    @endif

    @if ($pengumuman)
        <div class="bg-[#FEF7E8] rounded-3xl px-[18px] py-4 border border-[#F3D9A4] flex flex-col gap-1.5">
            <div class="flex justify-between items-center gap-2">
                <span class="text-[13px] font-bold text-warning">Pengumuman</span>
                <span class="text-xs text-muted">{{ tanggal($pengumuman->created_at, 'j M, H.i') }}</span>
            </div>
            <div class="text-sm leading-normal"><b>{{ \Illuminate\Support\Str::after($pengumuman->judul, 'Pengumuman: ') }}.</b> {{ $pengumuman->pesan }}</div>
        </div>
    @endif
</x-layouts.penyewa>
