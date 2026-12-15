@php $user = $penghuni->user; $sewa = $penghuni->sewaAktif; @endphp
<x-layouts.admin :judul="$user->nama" :subjudul="$sewa ? 'Penghuni kamar '.$sewa->kamar->kode_kamar : 'Penghuni lama'">
    <x-slot:aksi>
        <a href="{{ route('admin.penghuni.index') }}" class="btn btn-garis">← Data penghuni</a>
    </x-slot:aksi>

    <x-akun-baru :user="$user" />

    <div class="flex flex-wrap gap-5 items-start">
        <form method="POST" action="{{ route('admin.penghuni.update', $penghuni) }}" enctype="multipart/form-data" class="kartu flex-[2_1_460px] !gap-4">
            @csrf
            @method('PUT')
            <h2 class="kartu-judul">Data diri</h2>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-3">
                <div class="field"><label class="label" for="nama">Nama lengkap</label><input id="nama" name="nama" class="input" required value="{{ old('nama', $user->nama) }}"><x-error for="nama" /></div>
                <div class="field"><label class="label" for="no_hp">No. HP (username)</label><input id="no_hp" name="no_hp" type="tel" class="input" required value="{{ old('no_hp', format_hp($user->no_hp)) }}"><x-error for="no_hp" /></div>
                <div class="field"><label class="label" for="email">Email</label><input id="email" name="email" type="email" class="input" value="{{ old('email', $user->email) }}"><x-error for="email" /></div>
                <div class="field"><label class="label" for="nik">NIK</label><input id="nik" name="nik" inputmode="numeric" maxlength="16" class="input" value="{{ old('nik', $penghuni->nik) }}"><x-error for="nik" /></div>
                <div class="field"><label class="label" for="alamat_asal">Alamat asal</label><input id="alamat_asal" name="alamat_asal" class="input" value="{{ old('alamat_asal', $penghuni->alamat_asal) }}"></div>
                <div class="field"><label class="label" for="kontak_darurat">Kontak darurat</label><input id="kontak_darurat" name="kontak_darurat" class="input" value="{{ old('kontak_darurat', $penghuni->kontak_darurat) }}"></div>
                <div class="field"><label class="label" for="no_darurat">No. HP darurat</label><input id="no_darurat" name="no_darurat" type="tel" class="input" value="{{ old('no_darurat', $penghuni->no_darurat ? format_hp($penghuni->no_darurat) : '') }}"><x-error for="no_darurat" /></div>
                @if ($sewa)
                    <div class="field"><label class="label" for="tanggal_berakhir">Kontrak habis</label><input id="tanggal_berakhir" name="tanggal_berakhir" type="date" class="input" required value="{{ old('tanggal_berakhir', $sewa->tanggal_berakhir->toDateString()) }}"><x-error for="tanggal_berakhir" /></div>
                @endif
            </div>
            <div class="field">
                <span class="label">Foto KTP</span>
                <div class="flex flex-wrap items-center gap-3">
                    @if ($penghuni->foto_ktp)
                        <a href="{{ route('admin.penghuni.ktp', $penghuni) }}" target="_blank" class="btn btn-kecil btn-garis"><x-icon name="eye" size="16" /> Lihat KTP</a>
                    @else
                        <span class="text-sm text-muted">Belum ada</span>
                    @endif
                    <input name="foto_ktp" type="file" accept="image/*" class="input-file">
                </div>
                <x-error for="foto_ktp" />
            </div>
            <button type="submit" class="btn btn-gelap self-start">Simpan perubahan</button>
        </form>

        <div class="flex-[1_1_300px] flex flex-col gap-5">
            <section class="kartu">
                <h2 class="kartu-judul">Sewa</h2>
                @if ($sewa)
                    <div class="baris"><span class="text-muted">Kamar</span><b>{{ $sewa->kamar->kode_kamar }} · {{ $sewa->kamar->tipeKamar->nama_tipe }}</b></div>
                    <div class="baris"><span class="text-muted">Harga</span><b>{{ rupiah($sewa->harga_sewa) }}/bulan</b></div>
                    <div class="baris"><span class="text-muted">Masuk</span><span>{{ tanggal($sewa->tanggal_masuk) }}</span></div>
                    <div class="baris"><span class="text-muted">Kontrak habis</span><span>{{ tanggal($sewa->tanggal_berakhir) }}</span></div>
                    <div class="h-2 rounded bg-line-soft overflow-hidden"><div class="h-full bg-terracotta" style="width: {{ $sewa->persenBerjalan() }}%"></div></div>
                @else
                    <p class="m-0 text-sm text-muted">Tidak ada sewa aktif.</p>
                @endif
                @foreach ($penghuni->sewa->where('status', \App\Enums\StatusSewa::Selesai) as $lama)
                    <div class="baris text-[13px]"><span>Riwayat {{ $lama->kamar->kode_kamar }}</span><span class="text-muted">{{ tanggal_pendek($lama->tanggal_masuk) }} – {{ tanggal_pendek($lama->tanggal_keluar) }}</span></div>
                @endforeach
            </section>

            <section class="kartu">
                <h2 class="kartu-judul">Akun portal</h2>
                <div class="baris"><span class="text-muted">Username</span><b>{{ format_hp($user->no_hp) }}</b></div>
                <div class="baris"><span class="text-muted">Status</span>
                    @if (! $user->status_aktif) <x-badge tone="neutral">Nonaktif</x-badge>
                    @elseif ($user->wajib_ganti_sandi) <x-badge tone="warning">Belum ganti sandi awal</x-badge>
                    @else <x-badge tone="success">Aktif</x-badge> @endif
                </div>
                @if ($user->status_aktif)
                    <form method="POST" action="{{ route('admin.penghuni.reset-sandi', $penghuni) }}" x-data x-on:submit="if (! confirm('Buat sandi sementara baru untuk {{ e($user->nama) }}? Sandi lama tidak berlaku lagi.')) $event.preventDefault()">
                        @csrf
                        <button type="submit" class="btn btn-garis btn-blok"><x-icon name="key" size="18" /> Reset sandi penyewa</button>
                    </form>
                    <a href="{{ wa_link($user->no_hp) }}" target="_blank" rel="noopener" class="btn btn-garis btn-blok"><x-icon name="chat" size="18" /> Hubungi lewat WhatsApp</a>
                @endif
            </section>

            @if ($tagihan->isNotEmpty())
                <section class="kartu !gap-2">
                    <h2 class="kartu-judul">Tagihan terakhir</h2>
                    @foreach ($tagihan as $t)
                        <div class="baris items-center"><span>{{ $t->namaPeriode() }}</span><x-badge :status="$t->status" /></div>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
</x-layouts.admin>
