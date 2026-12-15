@props(['judul' => null, 'kembali' => true])
{{-- Halaman publik calon penghuni (desktop 1280 px). --}}
<x-layouts.dasar :judul="$judul">
<div class="min-h-screen bg-surface-2">
    <header class="bg-white text-ink">
        <div class="max-w-[1200px] mx-auto px-6 py-4 flex items-center justify-between gap-3">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 !text-ink no-underline">
                <x-logo varian="mark" class="h-10 w-auto shrink-0" />
                <span class="font-extrabold text-lg">Renatha Living</span>
            </a>
            @if ($kembali)
                <a href="{{ route('beranda') }}" class="!text-slate text-sm font-semibold no-underline">Kembali ke beranda</a>
            @endif
        </div>
    </header>
    <main class="max-w-[640px] mx-auto px-4 pt-8 pb-14 flex flex-col gap-5">
        <x-flash />
        {{ $slot }}
    </main>
</div>
</x-layouts.dasar>
