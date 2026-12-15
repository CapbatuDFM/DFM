@php
    $ikon = ['tagihan' => 'tagihan', 'pembayaran' => 'tagihan', 'laporan' => 'lapor', 'kebersihan' => 'bersih', 'akun' => 'user'];
@endphp
<x-layouts.penyewa judul="Notifikasi" :kembali="route('penyewa.beranda')" aktif="beranda">
    <div class="bg-surface rounded-3xl overflow-hidden">
        @forelse ($notifikasi as $n)
            <a href="{{ $n->tautan ?: '#' }}" @class(['flex gap-3 items-start p-3.5 border-b border-surface-3 last:border-0 no-underline !text-ink', 'bg-[#FCF5F1]' => ! $n->sudah_dibaca, 'bg-white' => $n->sudah_dibaca])>
                <span class="w-10 h-10 rounded-xl bg-terracotta-soft flex items-center justify-center shrink-0"><x-icon :name="$ikon[$n->jenis] ?? 'bell'" size="20" stroke="#9C4A33" /></span>
                <div class="flex-auto">
                    <div class="text-sm font-bold">{{ $n->judul }}</div>
                    <div class="text-[13px] text-muted">{{ $n->pesan }}</div>
                    <div class="text-xs text-muted mt-0.5">{{ tanggal($n->created_at, 'j M') }}</div>
                </div>
                @if (! $n->sudah_dibaca)
                    <span class="w-2 h-2 rounded-full bg-[#C2410C] shrink-0 mt-1.5"></span>
                @else
                    <span class="w-2 shrink-0"></span>
                @endif
            </a>
        @empty
            <div class="p-4"><x-kosong>Belum ada notifikasi.</x-kosong></div>
        @endforelse
    </div>
</x-layouts.penyewa>
