@props(['judul', 'subjudul' => null])
@php
    $user = auth()->user();
    $menu = [
        ['admin.dashboard', 'admin.dashboard', 'Dashboard', null],
        ['admin.kamar.index', 'admin.kamar.*', 'Kamar', null],
        ['admin.penghuni.index', 'admin.penghuni.*', 'Penghuni', null],
        ['admin.daftar-tunggu.index', 'admin.daftar-tunggu.*', 'Daftar Tunggu', 'daftar-tunggu'],
        ['admin.pembayaran.index', 'admin.pembayaran.*', 'Pembayaran', 'pembayaran'],
        ['admin.inventaris.index', 'admin.inventaris.*', 'Inventaris', 'inventaris'],
        ['admin.laporan-kerusakan.index', 'admin.laporan-kerusakan.*', 'Laporan Kerusakan', 'laporan-kerusakan'],
        ['admin.calon-penghuni.index', 'admin.calon-penghuni.*', 'Calon Penghuni', 'calon-penghuni'],
        ['admin.kebersihan.index', 'admin.kebersihan.*', 'Kebersihan', 'kebersihan'],
        ['admin.pengumuman.index', 'admin.pengumuman.*', 'Pengumuman', null],
    ];
    if ($user->isManager()) {
        $menu[] = ['admin.laporan.index', 'admin.laporan.*', 'Laporan', null];
        $menu[] = ['admin.kualitas-data.index', 'admin.kualitas-data.*', 'Kualitas Data', null];
        $menu[] = ['admin.landing.index', 'admin.landing.*', 'Landing Page', null];
    }
@endphp
<x-layouts.dasar :judul="$judul">
<div class="flex flex-wrap min-h-screen bg-white p-3 gap-2" x-data="{ menuHp: false }">
    <nav aria-label="Menu utama" class="basis-full lg:basis-[240px] lg:max-w-[260px] lg:min-w-[220px] lg:grow bg-charcoal text-white px-4 py-6 rounded-[28px] flex flex-col gap-6 lg:sticky lg:top-3 lg:h-[calc(100vh-24px)] lg:overflow-y-auto">
        <div class="flex items-center gap-2.5 px-2">
            <x-logo varian="mark" class="h-[38px] w-auto shrink-0" />
            <div class="flex-1">
                <div class="font-extrabold text-base">Renatha Living</div>
                <div class="text-xs text-[#C9CDD1]">Panel Pengelola</div>
            </div>
            <button type="button" class="lg:hidden w-10 h-10 rounded-full bg-charcoal-2 flex items-center justify-center" x-on:click="menuHp = !menuHp" aria-label="Buka menu">
                <x-icon name="tagihan" size="18" />
            </button>
        </div>
        <div class="flex-col gap-1 lg:flex" :class="menuHp ? 'flex' : 'hidden'">
            @foreach ($menu as [$route, $pola, $label, $badge])
                @php $aktif = request()->routeIs($pola); @endphp
                <a href="{{ route($route) }}" @class([
                    'flex justify-between items-center w-full min-h-[44px] px-3 rounded-full text-sm no-underline',
                    'bg-surface !text-charcoal font-bold' => $aktif,
                    '!text-[#E1E3E5] font-semibold hover:bg-charcoal-2' => ! $aktif,
                ]) @if($aktif) aria-current="page" @endif>
                    <span>{{ $label }}</span>
                    @if ($badge && ($badgeMenu[$badge] ?? 0) > 0)
                        <span class="min-w-[22px] h-[22px] px-1.5 rounded-[11px] bg-lamp text-charcoal text-xs font-extrabold inline-flex items-center justify-center">{{ $badgeMenu[$badge] }}</span>
                    @endif
                </a>
            @endforeach
        </div>
        <div class="mt-auto bg-charcoal-2 rounded-xl p-3.5 flex-col gap-2.5 lg:flex" :class="menuHp ? 'flex' : 'hidden'">
            <div class="text-xs text-[#C9CDD1]">Masuk sebagai</div>
            <div class="text-sm font-bold">{{ $user->nama }} · {{ $user->role->label() }}</div>
            <a href="{{ route('admin.akun') }}" class="text-[13px] !text-[#E1E3E5] no-underline font-semibold">Akun &amp; kata sandi</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-[13px] text-lamp font-semibold bg-transparent border-0 p-0 cursor-pointer">Keluar</button>
            </form>
        </div>
    </nav>

    <main class="flex-[999_1_560px] min-w-0 px-4 sm:px-8 pt-7 pb-12 flex flex-col gap-6">
        <header class="flex flex-wrap justify-between items-center gap-4">
            <div>
                <div class="text-[13px] text-muted">{{ $subjudul ?? now()->translatedFormat('l, j F Y') }}</div>
                <h1 class="mt-1 mb-0 text-[36px] font-semibold leading-[1.1]">{{ $judul }}</h1>
            </div>
            <div class="flex items-center gap-3">
                {{ $aksi ?? '' }}
                <a href="{{ route('admin.notifikasi') }}" aria-label="Notifikasi" class="relative w-11 h-11 rounded-full border border-line-strong bg-white flex items-center justify-center">
                    <x-icon name="bell" stroke="#23262A" />
                    @if ($jumlahNotifikasi > 0)
                        <span class="absolute top-2 right-[9px] w-[9px] h-[9px] rounded-[5px] bg-[#C2410C]"></span>
                    @endif
                </a>
                <div class="flex items-center gap-2.5 bg-white border border-line-strong rounded-xl py-1.5 pl-1.5 pr-3.5">
                    <div class="w-8 h-8 rounded-lg bg-terracotta-soft text-terracotta font-extrabold text-sm flex items-center justify-center">{{ $user->isManager() ? 'MK' : 'PJ' }}</div>
                    <div>
                        <div class="text-sm font-bold">{{ $user->isManager() ? 'Manager Kos' : 'Penjaga Kos' }}</div>
                        <div class="text-xs text-muted">{{ $user->isManager() ? 'Akses penuh' : 'Input harian' }}</div>
                    </div>
                </div>
            </div>
        </header>

        <x-flash />

        {{ $slot }}
    </main>
</div>
</x-layouts.dasar>
