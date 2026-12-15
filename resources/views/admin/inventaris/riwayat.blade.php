<x-layouts.admin judul="Riwayat mutasi stok">
    <section class="kartu">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="field min-w-[220px]">
                <label for="barang" class="label">Barang</label>
                <select id="barang" name="barang" class="input">
                    <option value="">Semua barang</option>
                    @foreach ($semuaBarang as $b)
                        <option value="{{ $b->id }}" @selected(request('barang') == $b->id)>{{ $b->nama_barang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field min-w-[160px]">
                <label for="jenis" class="label">Jenis</label>
                <select id="jenis" name="jenis" class="input">
                    <option value="">Masuk &amp; keluar</option>
                    <option value="masuk" @selected(request('jenis') === 'masuk')>Masuk</option>
                    <option value="keluar" @selected(request('jenis') === 'keluar')>Keluar</option>
                </select>
            </div>
            <button type="submit" class="btn btn-gelap !h-12">Terapkan</button>
            <a href="{{ route('admin.inventaris.index') }}" class="btn btn-garis !h-12">Kembali ke inventaris</a>
        </form>
        <div class="overflow-x-auto">
            <table class="tabel">
                <thead><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th><th>Dicatat oleh</th></tr></thead>
                <tbody>
                    @forelse ($mutasi as $m)
                        <tr>
                            <td class="whitespace-nowrap">{{ tanggal_pendek($m->tanggal) }}</td>
                            <td class="font-semibold">{{ $m->barang->nama_barang }}</td>
                            <td><x-badge :status="$m->jenis" /></td>
                            <td class="font-bold">{{ $m->jenis->value === 'masuk' ? '+' : '−' }}{{ $m->jumlah }} {{ $m->barang->satuan }}</td>
                            <td class="text-muted">{{ $m->keterangan ?: '-' }}</td>
                            <td>{{ $m->pencatat?->nama ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-kosong>Tidak ada mutasi.</x-kosong></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $mutasi->links('pagination') }}
    </section>
</x-layouts.admin>
