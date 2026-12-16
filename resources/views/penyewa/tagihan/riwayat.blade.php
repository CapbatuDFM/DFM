<x-layouts.penyewa judul="Riwayat pembayaran" :kembali="route('penyewa.tagihan')" aktif="tagihan">
    <div class="grid grid-cols-2 gap-2.5">
        <div class="stat !p-3.5"><div class="text-xs text-muted">Total dibayar {{ $tahun }}</div><div class="text-lg font-extrabold">{{ rupiah_singkat($totalDibayar) }}</div></div>
        <div class="stat !p-3.5"><div class="text-xs text-muted">Tepat waktu</div><div class="text-lg font-extrabold text-terracotta">{{ $tepatWaktu }} dari {{ $jumlahLunas }}</div></div>
    </div>
    @if ($daftarTahun->count() > 1)
        <div class="flex gap-2">
            @foreach ($daftarTahun as $t)
                <a href="{{ route('penyewa.riwayat', ['tahun' => $t]) }}" @class(['h-9 px-3.5 rounded-full text-[13px] font-bold inline-flex items-center no-underline border', 'bg-terracotta border-terracotta !text-white' => $t === $tahun, 'bg-white border-line-strong !text-slate' => $t !== $tahun])>{{ $t }}</a>
            @endforeach
        </div>
    @endif
    <div class="kartu !py-1.5 !gap-0">
        @forelse ($tagihan as $t)
            @php $bayar = $t->pembayaranDisetujui; @endphp
            <a href="{{ $bayar ? route('penyewa.kuitansi', $bayar) : route('penyewa.tagihan.status', $t) }}" class="flex justify-between items-center gap-2.5 py-3 border-b border-surface-3 last:border-0 no-underline !text-ink">
                <div>
                    <div class="text-sm font-bold">{{ $t->namaPeriode() }}</div>
                    <div class="text-xs text-muted">
                        {{ str_replace('Rp', 'Rp ', rupiah($t->jumlah)) }}@if ($bayar) · {{ $bayar->metode->label() }} · {{ tanggal($bayar->tanggal_bayar, 'j M') }}@else · jatuh tempo {{ tanggal($t->jatuh_tempo, 'j M') }}@endif
                    </div>
                </div>
                <div class="flex items-center gap-1.5">
                    <x-badge :status="$t->status" />
                    <x-icon name="next" size="18" stroke="#5E6266" />
                </div>
            </a>
        @empty
            <x-kosong>Belum ada riwayat pembayaran.</x-kosong>
        @endforelse
    </div>
</x-layouts.penyewa>
