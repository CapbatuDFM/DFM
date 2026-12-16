<x-layouts.dasar judul="Lupa kata sandi">
<div class="min-h-screen flex items-center justify-center bg-white p-4">
    <form method="POST" action="{{ route('password.email') }}" class="w-full max-w-[420px] bg-surface rounded-[28px] p-9 flex flex-col gap-5">
        @csrf
        <x-logo varian="full" alt="Renatha Living" class="h-[72px] w-auto self-start" />
        <div>
            <h1 class="m-0 mb-1.5 text-2xl font-bold">Lupa kata sandi</h1>
            <p class="m-0 text-sm text-muted leading-relaxed">Khusus <b>manager</b>: masukkan email akun, kami kirim tautan untuk membuat sandi baru.</p>
        </div>
        @if (session('status'))
            <div class="banner banner-hijau">{{ session('status') }}</div>
        @endif
        <div class="field">
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input">
            <x-error for="email" />
        </div>
        <button type="submit" class="btn btn-gelap btn-blok !h-12">Kirim tautan atur ulang</button>
        <div class="banner banner-kuning !items-start text-[13px] leading-normal">
            <x-icon name="info" size="18" stroke="#7A4B00" class="shrink-0 mt-0.5" />
            <span><b>Penjaga</b> minta manager mengatur ulang sandi. <b>Penyewa</b> minta penjaga lewat <a href="{{ route('penyewa.lupa-sandi') }}">halaman ini</a>.</span>
        </div>
        <a href="{{ route('login') }}" class="text-sm font-bold no-underline text-center">Kembali ke halaman masuk</a>
    </form>
</div>
</x-layouts.dasar>
