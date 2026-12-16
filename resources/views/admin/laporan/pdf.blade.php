@php
    $p = $pembayaran;
    $o = $okupansi;
    $logo = public_path('images/logo-full.png');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Renatha Living</title>
<style>
    @page { margin: 32px 36px; }
    body { font-family: DejaVu Sans, sans-serif; color: #23262A; font-size: 10px; }
    h1 { font-size: 16px; margin: 14px 0 2px; }
    h2 { font-size: 12px; margin: 18px 0 6px; }
    .muted { color: #5E6266; }
    .ringkas { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 10px -8px 0; }
    .ringkas td { background: #F6F3F1; padding: 10px; width: 33%; vertical-align: top; }
    .angka { font-size: 15px; font-weight: bold; margin: 3px 0; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th { text-align: left; background: #F3F3F2; padding: 5px 6px; font-size: 9px; }
    table.data td { padding: 5px 6px; border-bottom: 1px solid #E4E5E6; }
    .kanan { text-align: right; }
</style>
</head>
<body>
    @if (is_file($logo))<img src="data:image/png;base64,{{ base64_encode((string) file_get_contents($logo)) }}" alt="Renatha Living" style="height: 36px">@endif
    <h1>Laporan Renatha Living</h1>
    <div class="muted">Periode {{ tanggal($dari) }} sampai {{ tanggal($sampai) }} · dicetak {{ tanggal(now(), 'j F Y, H.i') }}</div>

    <table class="ringkas">
        <tr>
            <td><div class="muted">Rekap pembayaran</div><div class="angka">{{ rupiah($p['pemasukan']) }}</div><div class="muted">{{ $p['lunas'] }} dari {{ $p['jumlah_tagihan'] }} tagihan lunas · {{ $p['belum'] }} belum bayar</div></td>
            <td><div class="muted">Rekap okupansi</div><div class="angka">{{ $o['persen'] }}%</div><div class="muted">{{ $o['terisi'] }} terisi, {{ $o['kosong'] + $o['ditawarkan'] }} kosong, {{ $o['perbaikan'] }} perbaikan · {{ $o['antre'] }} antre</div></td>
            <td><div class="muted">Pemakaian stok</div><div class="angka">{{ $stok['total'] }} unit keluar</div><div class="muted">{{ $stok['masuk'] }} unit masuk</div></td>
        </tr>
    </table>

    <h2>Pembayaran diterima</h2>
    <table class="data">
        <thead><tr><th>Tanggal</th><th>No. kuitansi</th><th>Penghuni</th><th>Kamar</th><th>Periode</th><th>Metode</th><th class="kanan">Jumlah</th></tr></thead>
        <tbody>
            @forelse ($p['pembayaran'] as $bayar)
                <tr>
                    <td>{{ tanggal($bayar->tanggal_bayar, 'j M Y') }}</td><td>{{ $bayar->no_kuitansi }}</td><td>{{ $bayar->tagihan->sewa->penghuni->user->nama }}</td>
                    <td>{{ $bayar->tagihan->sewa->kamar->kode_kamar }}</td><td>{{ $bayar->tagihan->namaPeriode() }}</td><td>{{ $bayar->metode->label() }}</td><td class="kanan">{{ rupiah($bayar->jumlah) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Belum ada pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Status tagihan</h2>
    <table class="data">
        <thead><tr><th>Periode</th><th>Kamar</th><th>Penghuni</th><th>Jatuh tempo</th><th class="kanan">Jumlah</th><th>Status</th></tr></thead>
        <tbody>
            @forelse ($p['tagihan'] as $t)
                <tr><td>{{ $t->namaPeriode() }}</td><td>{{ $t->sewa->kamar->kode_kamar }}</td><td>{{ $t->sewa->penghuni->user->nama }}</td><td>{{ tanggal($t->jatuh_tempo, 'j M Y') }}</td><td class="kanan">{{ rupiah($t->jumlah) }}</td><td>{{ $t->status->label() }}</td></tr>
            @empty
                <tr><td colspan="6" class="muted">Tidak ada tagihan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Pemakaian stok per barang</h2>
    <table class="data">
        <thead><tr><th>Barang</th><th>Kategori</th><th class="kanan">Keluar</th><th class="kanan">Stok sekarang</th></tr></thead>
        <tbody>
            @forelse ($stok['per_barang'] as $s)
                <tr><td>{{ $s['barang']->nama_barang }}</td><td>{{ $s['barang']->kategori }}</td><td class="kanan">{{ $s['jumlah'] }} {{ $s['barang']->satuan }}</td><td class="kanan">{{ $s['barang']->stok }} {{ $s['barang']->satuan }}</td></tr>
            @empty
                <tr><td colspan="4" class="muted">Belum ada barang keluar.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
