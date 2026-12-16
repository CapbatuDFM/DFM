@php
    use App\Enums\StatusLaporan;
    $s = $laporan->status;
    $langkah = [
        ['Laporan dikirim', tanggal($laporan->tanggal_lapor, 'j M Y, H.i'), 'selesai'],
        ['Diterima penjaga kos', $s !== StatusLaporan::Baru ? tanggal($laporan->updated_at, 'j M Y, H.i') : 'Menunggu', $s !== StatusLaporan::Baru ? 'selesai' : 'aktif'],
        ['Sedang diperbaiki', $s === StatusLaporan::Diproses ? ($laporan->catatan_penanganan ?: 'Dalam penanganan') : ($s === StatusLaporan::Selesai ? 'Sudah ditangani' : '-'), $s === StatusLaporan::Selesai ? 'selesai' : ($s === StatusLaporan::Diproses ? 'aktif' : 'nanti')],
        ['Selesai', $laporan->tanggal_selesai ? tanggal($laporan->tanggal_selesai, 'j M Y, H.i') : 'Anda akan diberi tahu', $s === StatusLaporan::Selesai ? 'selesai' : 'nanti'],
    ];
@endphp
<x-layouts.penyewa judul="Status laporan" :kembali="route('penyewa.lapor')" aktif="lapor">
    <div class="kartu !p-[18px]">
        <div class="flex justify-between items-center gap-2">
            <span class="text-[13px] text-muted">{{ $laporan->kode() }} · {{ $laporan->kategori }} · {{ $laporan->mendesak() ? 'Mendesak' : 'Biasa' }}</span>
            <x-badge :status="$laporan->status" />
        </div>
        <div class="text-lg font-extrabold">{{ $laporan->judul() }}</div>
        @if ($laporan->barang)
            <div class="text-[13px] text-muted -mt-1.5">Barang: {{ $laporan->barang }}</div>
        @endif
        <div class="text-sm text-slate leading-normal">{{ $laporan->deskripsi }}</div>
        @if ($laporan->foto)
            <img src="{{ route('penyewa.laporan.foto', $laporan) }}" alt="Foto yang dikirim" class="w-full aspect-[16/7] object-cover rounded-xl bg-surface-3">
        @endif
    </div>

    <div class="kartu !p-[18px] !gap-4">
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

    @if ($laporan->catatan_penanganan)
        <div class="bg-terracotta-tint border border-[#EBCDBF] rounded-[20px] px-[18px] py-4 flex flex-col gap-1">
            <div class="text-xs font-bold text-terracotta">Pesan dari {{ $laporan->penangan ? strtolower($laporan->penangan->role->label()) : 'pengelola' }} kos</div>
            <div class="text-sm leading-normal">{{ $laporan->catatan_penanganan }}</div>
        </div>
    @endif
</x-layouts.penyewa>
