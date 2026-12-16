<x-layouts.publik judul="Daftar survei">
    <x-langkah-daftar :aktif="1" />
    <form method="POST" action="{{ route('daftar.simpan') }}" class="kartu !p-7 !gap-[18px]"
          x-data="{ tipe: @js((string) old('tipe_kamar_id', $data['tipe_kamar_id'] ?? ($tipe->firstWhere('nama_tipe', 'Size '.$tipeDipilih)?->id ?? ''))) }">
        @csrf
        <div>
            <h1 class="m-0 mb-1.5 text-[26px] font-bold">Data diri</h1>
            <p class="m-0 text-sm text-muted">Tidak perlu membuat akun. Kami menghubungi Anda lewat No. HP ini.</p>
        </div>
        <div class="field">
            <label for="nama" class="label">Nama lengkap</label>
            <input id="nama" name="nama" type="text" required maxlength="100" class="input" value="{{ old('nama', $data['nama'] ?? '') }}" autocomplete="name">
            <x-error for="nama" />
        </div>
        <div class="field">
            <label for="no_hp" class="label">No. HP / WhatsApp</label>
            <input id="no_hp" name="no_hp" type="tel" required class="input" value="{{ old('no_hp', isset($data['no_hp']) ? format_hp($data['no_hp']) : '') }}" placeholder="0812-xxxx-xxxx" autocomplete="tel">
            <x-error for="no_hp" />
        </div>
        <div class="flex flex-col gap-2">
            <div class="label">Tipe kamar yang diminati</div>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-2.5">
                @foreach ($tipe as $t)
                    <button type="button" x-on:click="tipe = '{{ $t->id }}'"
                            :class="tipe === '{{ $t->id }}' ? 'border-terracotta bg-terracotta-tint' : 'border-line-strong bg-white'"
                            class="flex flex-col items-start gap-0.5 p-3.5 rounded-xl cursor-pointer text-left border-2 text-ink">
                        <span class="font-extrabold text-[15px]">Kamar {{ $t->nama_tipe }} {{ str_replace(' m', '', $t->ukuran) }}</span>
                        <span class="text-xs">{{ $t->kosong_count > 0 ? $t->kosong_count.' tersedia' : 'Penuh' }} · {{ rupiah_singkat($t->harga_bulanan) }}{{ $t->kosong_count > 0 ? '' : ' · antre' }}</span>
                    </button>
                @endforeach
                <button type="button" x-on:click="tipe = ''"
                        :class="tipe === '' ? 'border-terracotta bg-terracotta-tint' : 'border-line-strong bg-white'"
                        class="flex flex-col items-start gap-0.5 p-3.5 rounded-xl cursor-pointer text-left border-2 text-ink">
                    <span class="font-extrabold text-[15px]">Bebas</span>
                    <span class="text-xs">Yang kosong lebih dulu</span>
                </button>
            </div>
            <input type="hidden" name="tipe_kamar_id" :value="tipe">
            <x-error for="tipe_kamar_id" />
        </div>
        <div class="field">
            <label for="rencana_masuk" class="label">Rencana mulai tinggal</label>
            <input id="rencana_masuk" name="rencana_masuk" type="month" required class="input" min="{{ now()->format('Y-m') }}"
                   value="{{ old('rencana_masuk', isset($data['rencana_masuk']) ? substr($data['rencana_masuk'], 0, 7) : now()->addMonth()->format('Y-m')) }}">
            <x-error for="rencana_masuk" />
        </div>
        <details @if ($errors->hasAny(['email', 'pekerjaan'])) open @endif>
            <summary class="cursor-pointer text-[13px] font-bold text-terracotta">Tambahkan email & pekerjaan (opsional)</summary>
            <div class="grid sm:grid-cols-2 gap-3 mt-3">
                <div class="field">
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" class="input" value="{{ old('email', $data['email'] ?? '') }}">
                    <x-error for="email" />
                </div>
                <div class="field">
                    <label for="pekerjaan" class="label">Pekerjaan</label>
                    <input id="pekerjaan" name="pekerjaan" type="text" maxlength="100" class="input" value="{{ old('pekerjaan', $data['pekerjaan'] ?? '') }}" placeholder="mis. mahasiswa, karyawan">
                </div>
            </div>
        </details>
        <div class="field">
            <label for="setuju" class="flex items-start gap-2.5 text-sm cursor-pointer">
                <input id="setuju" name="setuju" type="checkbox" value="1" required @checked(old('setuju')) class="mt-0.5 w-[18px] h-[18px] shrink-0 rounded border-line-strong text-terracotta focus:ring-terracotta">
                <span>Saya setuju data diri saya disimpan dan digunakan oleh Renatha Living untuk keperluan pendaftaran dan sewa kamar.</span>
            </label>
            <x-error for="setuju" />
        </div>
        <button type="submit" class="btn btn-gelap btn-besar">Lanjut pilih jadwal survei</button>
    </form>
</x-layouts.publik>
