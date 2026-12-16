@props(['judul', 'kembali' => null, 'navigasi' => true, 'aktif' => null])
{{-- Portal penyewa: kolom mobile 390 px, header + konten + bottom nav. --}}
<x-layouts.dasar :judul="$judul" class="bg-surface-2">
<div class="mx-auto w-full max-w-[430px] min-h-screen flex flex-col bg-white sm:shadow-[0_0_0_1px_#E4E5E6]">
    @isset($header)
        {{ $header }}
    @else
        <header class="sticky top-0 z-10 bg-white text-ink px-5 pt-[22px] pb-2 flex items-center gap-3">
            @if ($kembali)
                <a href="{{ $kembali }}" aria-label="Kembali" class="w-11 h-11 rounded-full bg-surface-2 flex items-center justify-center shrink-0">
                    <x-icon name="back" stroke="#23262A" />
                </a>
            @endif
            <div class="text-[28px] font-semibold tracking-[-0.02em] font-display leading-tight">{{ $judul }}</div>
            {{ $headerKanan ?? '' }}
        </header>
    @endisset

    <div class="flex-1 p-4 flex flex-col gap-3.5">
        <x-flash class="!rounded-2xl" />
        {{ $slot }}
    </div>

    @if ($navigasi)
        @php
            $nav = [
                ['penyewa.beranda', 'beranda', 'home', 'Beranda'],
                ['penyewa.tagihan', 'tagihan', 'tagihan', 'Tagihan'],
                ['penyewa.kamar', 'kamar', 'kamar', 'Kamar'],
                ['penyewa.lapor', 'lapor', 'lapor', 'Lapor'],
                ['penyewa.profil', 'profil', 'user', 'Profil'],
            ];
        @endphp
        <nav aria-label="Navigasi penyewa" class="sticky bottom-0 grid grid-cols-5 bg-white border-t border-line-soft px-1 pt-0.5 pb-3">
            @foreach ($nav as [$route, $kunci, $ikon, $label])
                @php $ini = $aktif === $kunci; @endphp
                <a href="{{ route($route) }}" @class(['flex flex-col items-center justify-center gap-[3px] min-h-[54px] no-underline text-[11px] font-bold', '!text-terracotta' => $ini, '!text-muted' => ! $ini]) @if($ini) aria-current="page" @endif>
                    <span @class(['w-6 h-[3px] rounded-sm', 'bg-terracotta' => $ini])></span>
                    <x-icon :name="$ikon" size="22" />
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
    @endif
</div>
</x-layouts.dasar>
