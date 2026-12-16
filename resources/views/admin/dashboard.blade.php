@php
    $juta = array_map(fn ($v) => $v / 1_000_000, $pemasukan);
    $maks = max(1, max($juta));
    $bulanIni = (int) now()->format('n');
    $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $formatJuta = fn ($v) => rtrim(rtrim(number_format($v, 1, ',', '.'), '0'), ',');
    $t = $tindakan;
    $tombol = 'block text-left rounded-xl px-3.5 py-3 text-sm !text-ink no-underline border';
@endphp
<x-layouts.admin judul="Dashboard">
    <div class="flex flex-col gap-5">
        <div class="grid grid-cols-[repeat(auto-fit,minmax(170px,1fr))] gap-3.5">
            <a href="{{ route('admin.kamar.index') }}" class="stat no-underline !text-ink"><div class="stat-label">Kamar terisi</div><div class="stat-nilai">{{ $okupansi['terisi'] }}<span class="text-base text-muted font-semibold"> / {{ $okupansi['total'] }}</span></div></a>
            <a href="{{ route('admin.kamar.index') }}" class="stat no-underline !text-ink"><div class="stat-label">Kamar kosong</div><div class="stat-nilai text-terracotta">{{ $okupansi['kosong'] }}</div></a>
            <a href="{{ route('admin.daftar-tunggu.index') }}" class="stat no-underline !text-ink"><div class="stat-label">Daftar tunggu (DP)</div><div class="stat-nilai">{{ $okupansi['antre'] }}</div></a>
            <a href="{{ route('admin.pembayaran.index') }}" class="stat no-underline !text-ink"><div class="stat-label">Belum lunas {{ now()->translatedFormat('F') }}</div><div class="stat-nilai text-[#B45309]">{{ $belumLunas }}</div></a>
            <a href="{{ route('admin.inventaris.index') }}" class="stat no-underline !text-ink"><div class="stat-label">Stok menipis</div><div class="stat-nilai text-[#C2410C]">{{ $t['stok_menipis'] }}</div></a>
        </div>

        <div class="flex flex-wrap gap-5">
            <section class="kartu flex-[2_1_460px] !gap-4">
                <div class="flex justify-between items-center"><h2 class="kartu-judul">Pemasukan sewa {{ $tahun }}</h2><span class="text-[13px] text-muted">Juta rupiah</span></div>
                <div class="flex items-end gap-2.5 h-[180px] pt-2 border-b border-line-soft" role="img" aria-label="Grafik pemasukan sewa per bulan tahun {{ $tahun }}">
                    @foreach ($juta as $bulan => $nilai)
                        <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end" title="{{ $namaBulan[$bulan - 1] }}: {{ rupiah($pemasukan[$bulan]) }}">
                            @if ($bulan <= $bulanIni)
                                <div class="text-[11px] text-muted">{{ $formatJuta($nilai) }}</div>
                                <div @class(['w-full max-w-[34px] rounded-t-md', 'bg-lamp' => $bulan === $bulanIni, 'bg-terracotta' => $bulan !== $bulanIni])
                                     style="height: {{ $nilai > 0 ? max(3, round($nilai / $maks * 140)) : 0 }}px"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="flex gap-2.5">
                    @foreach ($namaBulan as $nama)
                        <div class="flex-1 text-center text-[11px] text-muted">{{ $nama }}</div>
                    @endforeach
                </div>
            </section>

            <section class="kartu flex-[1_1_300px]">
                <h2 class="kartu-judul">Perlu tindakan</h2>
                @if ($t['menunggu_verifikasi'] > 0)
                    <a href="{{ route('admin.pembayaran.index') }}" class="{{ $tombol }} border-[#F3D9A4] bg-[#FEF7E8]"><b>{{ $t['menunggu_verifikasi'] }} bukti transfer</b> menunggu verifikasi</a>
                @endif
                @if ($t['stok_menipis'] > 0)
                    <a href="{{ route('admin.inventaris.index') }}" class="{{ $tombol }} border-[#F5C9B3] bg-[#FDF0EA]"><b>{{ $t['stok_menipis'] }} barang</b> di bawah stok minimum</a>
                @endif
                @foreach ($t['tawaran'] as $kamar)
                    <a href="{{ route('admin.daftar-tunggu.index') }}" class="{{ $tombol }} border-[#EBCDBF] bg-terracotta-tint"><b>Kamar {{ $kamar->kode_kamar }} kosong</b>, tawarkan ke antrean #{{ $loop->first && $t['antrean_pertama'] ? $t['antrean_pertama']->posisi : $loop->iteration }}</a>
                @endforeach
                @if ($t['laporan_baru'] > 0)
                    <a href="{{ route('admin.laporan-kerusakan.index') }}" class="{{ $tombol }} border-line-soft bg-[#F8F8F8]"><b>{{ $t['laporan_baru'] }} laporan kerusakan</b> baru</a>
                @endif
                @if ($t['kebersihan_baru'] > 0)
                    <a href="{{ route('admin.kebersihan.index') }}" class="{{ $tombol }} border-line-soft bg-[#F8F8F8]"><b>{{ $t['kebersihan_baru'] }} permintaan bersih kamar</b> belum dijadwalkan</a>
                @endif
                @if (! $t['menunggu_verifikasi'] && ! $t['stok_menipis'] && $t['tawaran']->isEmpty() && ! $t['laporan_baru'] && ! $t['kebersihan_baru'])
                    <div class="text-sm text-muted">Tidak ada yang perlu ditindaklanjuti.</div>
                @endif
                @if ($t['kontrak_habis']->isNotEmpty())
                    <div class="text-[13px] text-muted mt-1">
                        Kontrak habis 7 hari lagi:
                        @foreach ($t['kontrak_habis'] as $sewa)
                            <a href="{{ route('admin.penghuni.show', $sewa->penghuni) }}" class="font-bold !text-ink no-underline">{{ \Illuminate\Support\Str::before($sewa->penghuni->user->nama, ' ') }} ({{ $sewa->kamar->kode_kamar }}), {{ tanggal($sewa->tanggal_berakhir, 'j M') }}</a>@if (! $loop->last), @endif
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.admin>
