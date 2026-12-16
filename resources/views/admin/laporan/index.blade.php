@php
    $p = $pembayaran;
    $o = $okupansi;
    $teratas = $stok['per_barang']->take(2)->map(fn ($s) => $s['barang']->nama_barang)->join(' dan ');
    $query = ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()];
    $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $barangDipilih = $barangGrafik ? $semuaBarang->firstWhere('id', $barangGrafik) : null;
    $satuanGrafik = $barangDipilih?->satuan ?? 'unit';
    $totalTahun = array_sum($stokBulanan);
@endphp
<x-layouts.admin judul="Laporan">
    <div class="flex flex-col gap-4">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-wrap gap-2.5 items-end">
            <div class="flex flex-col gap-1">
                <label for="dari" class="text-xs font-bold text-muted">Dari</label>
                <input id="dari" name="dari" type="date" class="input !h-11 !w-[160px] !text-sm" value="{{ $dari->toDateString() }}">
            </div>
            <div class="flex flex-col gap-1">
                <label for="sampai" class="text-xs font-bold text-muted">Sampai</label>
                <input id="sampai" name="sampai" type="date" class="input !h-11 !w-[160px] !text-sm" value="{{ $sampai->toDateString() }}">
            </div>
            <button type="submit" class="btn btn-gelap !h-11">Tampilkan</button>
            <a href="{{ route('admin.laporan.pdf', $query) }}" class="btn btn-garis-primer !h-11 gap-2"><x-icon name="download" size="18" />Export PDF</a>
            <a href="{{ route('admin.laporan.excel', $query) }}" class="btn btn-garis-primer !h-11 gap-2"><x-icon name="download" size="18" />Export Excel</a>
        </form>
        <x-error for="sampai" />

        <div class="grid grid-cols-[repeat(auto-fit,minmax(260px,1fr))] gap-3.5">
            <section class="kartu !gap-2.5">
                <h2 class="m-0 text-base font-bold">Rekap pembayaran</h2>
                <div class="text-[26px] font-extrabold text-terracotta">{{ str_replace('Rp', 'Rp ', rupiah($p['pemasukan'])) }}</div>
                <div class="text-sm text-muted">{{ $p['lunas'] }} dari {{ $p['jumlah_tagihan'] }} tagihan lunas · {{ $p['belum'] }} belum bayar @if ($p['menunggu']) · {{ $p['menunggu'] }} menunggu verifikasi @endif</div>
            </section>
            <section class="kartu !gap-2.5">
                <h2 class="m-0 text-base font-bold">Rekap okupansi</h2>
                <div class="text-[26px] font-extrabold">{{ $o['persen'] }}%</div>
                <div class="text-sm text-muted">{{ $o['terisi'] }} terisi, {{ $o['kosong'] + $o['ditawarkan'] }} kosong, {{ $o['perbaikan'] }} perbaikan · {{ $o['antre'] }} orang antre @if ($keluar) · {{ $keluar }} penghuni keluar di periode ini @endif</div>
            </section>
            <section class="kartu !gap-2.5">
                <h2 class="m-0 text-base font-bold">Pemakaian stok</h2>
                <div class="text-[26px] font-extrabold">{{ $stok['total'] }} unit keluar</div>
                <div class="text-sm text-muted">{{ $teratas ? 'Terbanyak: '.$teratas : 'Belum ada barang keluar di periode ini' }}</div>
            </section>
        </div>

        <section class="kartu !gap-4">
            <div class="flex flex-wrap justify-between items-end gap-3">
                <div>
                    <h2 class="kartu-judul">Pemakaian stok per bulan {{ $tahunGrafik }}</h2>
                    <div class="text-[13px] text-muted">{{ $barangDipilih ? $barangDipilih->nama_barang : 'Semua barang' }} · {{ $totalTahun }} {{ $satuanGrafik }} keluar setahun</div>
                </div>
                <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-wrap gap-2 items-end">
                    <input type="hidden" name="dari" value="{{ $dari->toDateString() }}">
                    <input type="hidden" name="sampai" value="{{ $sampai->toDateString() }}">
                    <div class="flex flex-col gap-1">
                        <label for="grafik-barang" class="text-xs font-bold text-muted">Barang</label>
                        <select id="grafik-barang" name="barang" class="input !h-10 !w-[200px] !text-sm">
                            <option value="">Semua barang</option>
                            @foreach ($semuaBarang as $b)
                                <option value="{{ $b->id }}" @selected($barangGrafik === $b->id)>{{ $b->nama_barang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="grafik-tahun" class="text-xs font-bold text-muted">Tahun</label>
                        <input id="grafik-tahun" name="tahun" type="number" min="2000" max="2100" class="input !h-10 !w-[100px] !text-sm" value="{{ $tahunGrafik }}">
                    </div>
                    <button type="submit" class="btn btn-garis !h-10">Terapkan</button>
                </form>
            </div>
            <x-error for="barang" />
            <x-error for="tahun" />
            <div class="relative h-[240px]">
                <canvas data-grafik-stok
                        data-label='@json($namaBulan)'
                        data-nilai='@json(array_values($stokBulanan))'
                        data-satuan="{{ $satuanGrafik }}"
                        role="img"
                        aria-label="Grafik batang pemakaian stok {{ $barangDipilih ? $barangDipilih->nama_barang : 'semua barang' }} per bulan tahun {{ $tahunGrafik }}"></canvas>
            </div>
            <details>
                <summary class="cursor-pointer text-[13px] font-bold text-terracotta">Lihat sebagai tabel</summary>
                <div class="overflow-x-auto mt-2">
                    <table class="tabel">
                        <thead><tr>@foreach ($namaBulan as $nama)<th class="text-right">{{ $nama }}</th>@endforeach</tr></thead>
                        <tbody><tr>@foreach ($stokBulanan as $jumlah)<td class="text-right">{{ $jumlah }}</td>@endforeach</tr></tbody>
                    </table>
                </div>
            </details>
        </section>

        <section class="kartu">
            <h2 class="kartu-judul">Pembayaran diterima ({{ tanggal($dari, 'j M Y') }} sampai {{ tanggal($sampai, 'j M Y') }})</h2>
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead><tr><th>Tanggal</th><th>No. kuitansi</th><th>Penghuni</th><th>Kamar</th><th>Periode</th><th>Metode</th><th class="text-right">Jumlah</th></tr></thead>
                    <tbody>
                        @forelse ($p['pembayaran'] as $bayar)
                            <tr>
                                <td class="whitespace-nowrap">{{ tanggal($bayar->tanggal_bayar, 'j M Y') }}</td>
                                <td class="whitespace-nowrap">{{ $bayar->no_kuitansi }}</td>
                                <td class="font-semibold">{{ $bayar->tagihan->sewa->penghuni->user->nama }}</td>
                                <td>{{ $bayar->tagihan->sewa->kamar->kode_kamar }}</td>
                                <td>{{ $bayar->tagihan->namaPeriode() }}</td>
                                <td>{{ $bayar->metode->label() }}</td>
                                <td class="text-right whitespace-nowrap">{{ rupiah($bayar->jumlah) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-kosong>Belum ada pembayaran di periode ini.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="kartu">
            <h2 class="kartu-judul">Pemakaian stok per barang</h2>
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead><tr><th>Barang</th><th>Kategori</th><th class="text-right">Keluar</th><th class="text-right">Stok sekarang</th></tr></thead>
                    <tbody>
                        @forelse ($stok['per_barang'] as $s)
                            <tr>
                                <td class="font-semibold">{{ $s['barang']->nama_barang }}</td>
                                <td>{{ $s['barang']->kategori }}</td>
                                <td class="text-right">{{ $s['jumlah'] }} {{ $s['barang']->satuan }}</td>
                                <td class="text-right">{{ $s['barang']->stok }} {{ $s['barang']->satuan }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-kosong>Belum ada barang keluar di periode ini.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.admin>
