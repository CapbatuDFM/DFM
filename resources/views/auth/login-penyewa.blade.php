<x-layouts.penyewa judul="Masuk" :navigasi="false">
    <x-slot:header></x-slot:header>
    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-[18px] px-2 pt-6">
        @csrf
        <x-logo varian="full" alt="Renatha Living" class="h-[120px] w-auto self-start" />
        <div>
            <h1 class="m-0 mb-1.5 text-[26px] font-bold">Portal Penyewa</h1>
            <p class="m-0 text-sm leading-relaxed text-muted">Renatha Living. Masuk untuk melihat tagihan, mengirim bukti bayar, dan melapor kerusakan.</p>
        </div>
        <div class="field">
            <label for="login" class="label">No. HP</label>
            <input id="login" name="login" type="tel" inputmode="tel" value="{{ old('login') }}" required autofocus autocomplete="username" class="input" placeholder="0812-xxxx-xxxx">
            <x-error for="login" />
        </div>
        <div class="field">
            <label for="password" class="label">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
            <x-error for="password" />
        </div>
        <a href="{{ route('penyewa.lupa-sandi') }}" class="self-end text-sm font-bold no-underline">Lupa kata sandi?</a>
        <button type="submit" class="btn btn-gelap btn-blok !h-[50px] !text-[15px]">Masuk</button>
        <div class="bg-terracotta-tint rounded-xl px-3.5 py-3 text-[13px] leading-normal">Baru pertama kali masuk? Pakai sandi awal dari pengelola, lalu Anda akan diminta <b>membuat sandi baru</b>.</div>
        <p class="m-0 text-[13px] text-center text-muted">Pengelola kos? <a href="{{ route('login') }}" class="font-bold no-underline">Masuk di sini</a></p>
    </form>
</x-layouts.penyewa>
