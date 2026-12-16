<x-layouts.dasar judul="Atur ulang kata sandi">
<div class="min-h-screen flex items-center justify-center bg-white p-4">
    <form method="POST" action="{{ route('password.store') }}" class="w-full max-w-[420px] bg-surface rounded-[28px] p-9 flex flex-col gap-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-logo varian="full" alt="Renatha Living" class="h-[72px] w-auto self-start" />
        <h1 class="m-0 text-2xl font-bold">Buat kata sandi baru</h1>
        <div class="field">
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required class="input" autocomplete="username">
            <x-error for="email" />
        </div>
        <div class="field">
            <label for="password" class="label">Sandi baru</label>
            <input id="password" name="password" type="password" required class="input" autocomplete="new-password">
            <x-error for="password" />
        </div>
        <div class="field">
            <label for="password_confirmation" class="label">Ulangi sandi baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="input" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-gelap btn-blok !h-12">Simpan sandi baru</button>
    </form>
</div>
</x-layouts.dasar>
