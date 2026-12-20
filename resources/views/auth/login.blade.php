<x-layouts.dasar judul="Masuk">
<div class="min-h-screen flex flex-wrap bg-white p-4 gap-4">
    <div class="flex-[1_1_520px] bg-charcoal text-white p-8 sm:p-14 rounded-[28px] flex flex-col justify-between gap-10">
        <div class="flex items-center gap-3">
            <x-logo varian="mark" class="h-11 w-auto shrink-0" />
            <div>
                <div class="font-extrabold text-xl">Renatha Living</div>
                <div class="text-[13px] text-[#C9CDD1]">Sistem Informasi Manajemen Kos</div>
            </div>
        </div>
        <div class="flex flex-col gap-5 max-w-[460px]">
            <h1 class="m-0 text-[34px] sm:text-[46px] leading-[1.08] font-semibold">Kamar, penghuni, pembayaran, dan stok dalam satu tempat.</h1>
            <p class="m-0 text-base leading-relaxed text-[#E1E3E5]">Manager memantau dari mana saja, penjaga mencatat langsung tanpa buku, dan penyewa melihat tagihan serta mengirim bukti bayar dari HP.</p>
            <div class="grid grid-cols-3 gap-3 mt-2">
                <div class="bg-charcoal-2 rounded-[18px] p-4"><div class="text-2xl font-extrabold text-lamp">12</div><div class="text-xs text-[#E1E3E5]">Kamar dipantau</div></div>
                <div class="bg-charcoal-2 rounded-[18px] p-4"><div class="text-2xl font-extrabold text-lamp">3</div><div class="text-xs text-[#E1E3E5]">Peran pengguna</div></div>
                <div class="bg-charcoal-2 rounded-[18px] p-4"><div class="text-2xl font-extrabold text-lamp">1</div><div class="text-xs text-[#E1E3E5]">Sumber data</div></div>
            </div>
        </div>
        <div class="text-xs text-[#A9AEB3]">Capstone Design Project · Sistem Informasi · Telkom University</div>
    </div>

    <div class="flex-[1_1_480px] flex items-center justify-center px-6 py-12">
        <form method="POST" action="{{ route('login.store') }}" class="w-full max-w-[400px] bg-surface rounded-[28px] p-9 flex flex-col gap-5">
            @csrf
            <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 self-start text-[13px] font-bold text-muted no-underline hover:text-terracotta">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                Kembali ke beranda
            </a>
            <x-logo varian="full" alt="Renatha Living" class="h-[72px] w-auto self-start" />
            <div>
                <h2 class="m-0 mb-1.5 text-2xl font-bold">Masuk</h2>
                <p class="m-0 text-sm text-muted">Masuk dengan akun Anda untuk melanjutkan.</p>
            </div>

            <x-flash />
            @if (session('status'))
                <div class="banner banner-hijau">{{ session('status') }}</div>
            @endif

            <div class="field">
                <label for="login" class="label">Email atau No. HP</label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus autocomplete="username"
                       class="input !h-[46px] !bg-[#FAFBFB]">
                <x-error for="login" />
            </div>
            <div class="field">
                <label for="password" class="label">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="input !h-[46px] !bg-[#FAFBFB]">
                <x-error for="password" />
            </div>
            <label class="flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" name="remember" class="rounded border-line-strong text-terracotta focus:ring-terracotta"> Ingat saya
            </label>
            <button type="submit" class="btn btn-gelap btn-blok !h-12 !text-[15px]">Masuk</button>
            <p class="m-0 text-[13px] text-center">
                <a href="{{ route('password.request') }}" class="font-bold no-underline">Lupa kata sandi?</a>
            </p>
        </form>
    </div>
</div>
</x-layouts.dasar>
