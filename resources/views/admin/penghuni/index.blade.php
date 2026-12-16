<x-layouts.admin judul="Data penghuni">
    <section class="kartu !gap-4" x-data="{ form: @js($bukaForm || ($errors->any() && old('_form') === 'tambah')), keluar: {} }">
        <div class="flex flex-wrap gap-2 justify-between items-center">
            <div class="flex gap-1.5 bg-surface-3 p-1 rounded-full">
                @foreach (['aktif' => 'Aktif ('.$aktif->count().')', 'calon' => 'Calon / DP ('.$calon->count().')', 'riwayat' => 'Riwayat ('.$riwayat->count().')'] as $kunci => $label)
                    <a href="{{ route('admin.penghuni.index', ['tab' => $kunci]) }}" @class([
                        'h-[38px] px-3.5 rounded-full text-[13px] flex items-center no-underline',
                        'bg-white !text-charcoal font-bold shadow-[0_1px_3px_rgba(0,0,0,.1)]' => $tab === $kunci,
                        '!text-muted font-semibold' => $tab !== $kunci,
                    ])>{{ $label }}</a>
                @endforeach
            </div>
            <button type="button" class="btn btn-gelap" x-on:click="form = true" x-show="! form">+ Tambah penghuni</button>
        </div>

        {{-- Form tambah penghuni + buat akun portal (UC23 include UC24) --}}
        <form method="POST" action="{{ route('admin.penghuni.store') }}" enctype="multipart/form-data" x-show="form" x-cloak
              class="border border-[#EBCDBF] bg-[#FDF8F5] rounded-[14px] p-[18px] flex flex-col gap-3.5">
            @csrf
            <input type="hidden" name="_form" value="tambah">
            @if ($calonDipilih)
                <input type="hidden" name="calon_penghuni_id" value="{{ $calonDipilih->id }}">
            @endif
            <div class="flex justify-between items-center gap-2">
                <h2 class="kartu-judul">Tambah penghuni dan buat akun portal</h2>
                <a href="{{ route('admin.penghuni.index') }}" class="btn btn-kecil btn-garis" x-on:click.prevent="form = false">Batal</a>
            </div>
            <div class="text-[13px] text-muted">
                @if ($calonDipilih)
                    Data diambil dari daftar tunggu ({{ $calonDipilih->kode_daftar }}). Penjaga cukup memeriksa lalu menyimpan.
                @else
                    Isi data penghuni baru. Akun portal dibuat otomatis dengan No. HP sebagai username.
                @endif
            </div>
            @php
                $kamarAwal = old('kamar_id', $calonDipilih?->daftarTunggu?->kamar_ditawarkan_id);
            @endphp
            <div class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-3">
                <div class="flex flex-col gap-1">
                    <label for="nama" class="text-xs font-bold text-slate">Nama lengkap</label>
                    <input id="nama" name="nama" type="text" required maxlength="100" class="input !h-11 !text-sm" value="{{ old('nama', $calonDipilih?->nama) }}">
                    <x-error for="nama" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="no_hp" class="text-xs font-bold text-slate">No. HP (jadi username)</label>
                    <input id="no_hp" name="no_hp" type="tel" required class="input !h-11 !text-sm" value="{{ old('no_hp', $calonDipilih ? format_hp($calonDipilih->no_hp) : '') }}" placeholder="0812-xxxx-xxxx">
                    <x-error for="no_hp" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="email" class="text-xs font-bold text-slate">Email (opsional)</label>
                    <input id="email" name="email" type="email" class="input !h-11 !text-sm" value="{{ old('email', $calonDipilih?->email) }}">
                    <x-error for="email" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="kamar_id" class="text-xs font-bold text-slate">Kamar</label>
                    <select id="kamar_id" name="kamar_id" required class="input !h-11 !text-sm">
                        <option value="">Pilih kamar</option>
                        @foreach ($kamarTersedia as $k)
                            <option value="{{ $k->id }}" @selected($kamarAwal == $k->id)>{{ $k->kode_kamar }} · Kamar {{ $k->tipeKamar->nama_tipe }} ({{ strtolower($k->status->label()) }})</option>
                        @endforeach
                    </select>
                    <x-error for="kamar_id" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="tanggal_masuk" class="text-xs font-bold text-slate">Tanggal masuk</label>
                    <input id="tanggal_masuk" name="tanggal_masuk" type="date" required class="input !h-11 !text-sm" value="{{ old('tanggal_masuk', today()->toDateString()) }}">
                    <x-error for="tanggal_masuk" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="lama_bulan" class="text-xs font-bold text-slate">Lama sewa</label>
                    <select id="lama_bulan" name="lama_bulan" required class="input !h-11 !text-sm">
                        @foreach ([12, 6, 3, 1] as $bulan)
                            <option value="{{ $bulan }}" @selected(old('lama_bulan', 12) == $bulan)>{{ $bulan }} bulan</option>
                        @endforeach
                    </select>
                    <x-error for="lama_bulan" />
                </div>
            </div>
            <details class="group" @if ($errors->hasAny(['nik', 'alamat_asal', 'kontak_darurat', 'no_darurat', 'foto_ktp'])) open @endif>
                <summary class="cursor-pointer text-[13px] font-bold text-terracotta">Data tambahan (opsional): NIK, alamat asal, kontak darurat, foto KTP</summary>
                <div class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-3 mt-3">
                    <div class="flex flex-col gap-1">
                        <label for="nik" class="text-xs font-bold text-slate">NIK</label>
                        <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16" class="input !h-11 !text-sm" value="{{ old('nik') }}">
                        <x-error for="nik" />
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="alamat_asal" class="text-xs font-bold text-slate">Alamat asal</label>
                        <input id="alamat_asal" name="alamat_asal" type="text" maxlength="255" class="input !h-11 !text-sm" value="{{ old('alamat_asal') }}">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="kontak_darurat" class="text-xs font-bold text-slate">Kontak darurat</label>
                        <input id="kontak_darurat" name="kontak_darurat" type="text" maxlength="100" class="input !h-11 !text-sm" value="{{ old('kontak_darurat') }}" placeholder="mis. Ibu">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="no_darurat" class="text-xs font-bold text-slate">No. HP darurat</label>
                        <input id="no_darurat" name="no_darurat" type="tel" class="input !h-11 !text-sm" value="{{ old('no_darurat') }}">
                        <x-error for="no_darurat" />
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="foto_ktp" class="text-xs font-bold text-slate">Foto KTP</label>
                        <input id="foto_ktp" name="foto_ktp" type="file" accept="image/*" class="input-file">
                        <x-error for="foto_ktp" />
                    </div>
                </div>
            </details>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" checked disabled class="w-[18px] h-[18px] rounded text-terracotta"> Buat akun portal penyewa otomatis
            </label>
            <button type="submit" class="btn btn-gelap self-start !px-[18px]">Simpan dan buat akun</button>
        </form>

        <div class="overflow-x-auto">
            @if ($tab === 'aktif')
                <table class="tabel">
                    <thead><tr><th>Nama</th><th>Kamar</th><th>No. HP</th><th>Masuk</th><th>Kontrak habis</th><th>Status</th><th>Akun portal</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($aktif as $sewa)
                            @php $user = $sewa->penghuni->user; @endphp
                            <tr>
                                <td class="font-semibold"><a href="{{ route('admin.penghuni.show', $sewa->penghuni) }}" class="!text-ink no-underline hover:!text-terracotta">{{ $user->nama }}</a><div class="text-xs text-muted font-normal">NIK {{ $sewa->penghuni->nikTersamar() ?? '-' }}</div></td>
                                <td>{{ $sewa->kamar->kode_kamar }}</td>
                                <td>{{ format_hp($user->no_hp) }}</td>
                                <td class="whitespace-nowrap">{{ tanggal_pendek($sewa->tanggal_masuk) }}</td>
                                <td class="whitespace-nowrap">
                                    {{ tanggal_pendek($sewa->tanggal_berakhir) }}
                                    @if ($sewa->sisaHari() <= 7)
                                        <span class="block text-xs font-bold text-[#C2410C]">{{ $sewa->sisaHari() < 0 ? 'Lewat '.abs($sewa->sisaHari()).' hari' : $sewa->sisaHari().' hari lagi' }}</span>
                                    @endif
                                </td>
                                <td><x-badge tone="success">Aktif</x-badge></td>
                                <td>
                                    @if ($user->wajib_ganti_sandi)
                                        <x-badge tone="warning">Belum login</x-badge>
                                    @else
                                        <x-badge tone="success">Aktif</x-badge>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="h-[34px] px-3 border border-line-strong rounded-full bg-white text-[#9A3412] font-bold text-xs cursor-pointer whitespace-nowrap"
                                            x-on:click="keluar = @js(['nama' => $user->nama, 'kamar' => $sewa->kamar->kode_kamar, 'url' => route('admin.penghuni.keluar', $sewa->penghuni), 'min' => $sewa->tanggal_masuk->toDateString()]); $dispatch('buka-modal', 'keluar')">Penghuni keluar</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><x-kosong>Belum ada penghuni aktif.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            @elseif ($tab === 'calon')
                <table class="tabel">
                    <thead><tr><th>Nama</th><th>Kode</th><th>No. HP</th><th>Tipe diminati</th><th>Tanggal DP</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($calon as $c)
                            <tr>
                                <td class="font-semibold">{{ $c->nama }}</td>
                                <td>{{ $c->kode_daftar }}</td>
                                <td>{{ format_hp($c->no_hp) }}</td>
                                <td>{{ $c->namaTipeDiminati() }}</td>
                                <td class="whitespace-nowrap">{{ $c->daftarTunggu ? tanggal_pendek($c->daftarTunggu->tanggal_dp) : ($c->dpTerakhir ? tanggal_pendek($c->dpTerakhir->tanggal_bayar) : '-') }}</td>
                                <td><x-badge :status="$c->status" /></td>
                                <td>
                                    @if ($c->status === \App\Enums\StatusCalon::Antre)
                                        <a href="{{ route('admin.penghuni.index', ['calon' => $c->id]) }}" class="btn btn-kecil btn-garis">Jadikan penghuni</a>
                                    @else
                                        <a href="{{ route('admin.calon-penghuni.index') }}" class="btn btn-kecil btn-garis">Lihat DP</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-kosong>Tidak ada calon yang sudah membayar DP.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="tabel">
                    <thead><tr><th>Nama</th><th>Kamar</th><th>No. HP</th><th>Masuk</th><th>Keluar</th><th>Lama tinggal</th></tr></thead>
                    <tbody>
                        @forelse ($riwayat as $sewa)
                            <tr>
                                <td class="font-semibold"><a href="{{ route('admin.penghuni.show', $sewa->penghuni) }}" class="!text-ink no-underline hover:!text-terracotta">{{ $sewa->penghuni->user->nama }}</a><div class="text-xs text-muted font-normal">NIK {{ $sewa->penghuni->nikTersamar() ?? '-' }}</div></td>
                                <td>{{ $sewa->kamar->kode_kamar }}</td>
                                <td>{{ format_hp($sewa->penghuni->user->no_hp) }}</td>
                                <td class="whitespace-nowrap">{{ tanggal_pendek($sewa->tanggal_masuk) }}</td>
                                <td class="whitespace-nowrap">{{ tanggal_pendek($sewa->tanggal_keluar) }}</td>
                                <td>{{ max(1, (int) $sewa->tanggal_masuk->diffInMonths($sewa->tanggal_keluar)) }} bulan</td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-kosong>Belum ada riwayat penghuni.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        <x-modal name="keluar" judul="Catat penghuni keluar" :show="$errors->has('tanggal_keluar')">
            <form method="POST" :action="keluar.url || @js(aksi_lama())" class="flex flex-col gap-4">
                <input type="hidden" name="_aksi" :value="keluar.url || @js(aksi_lama())">
                @csrf
                <p class="m-0 text-sm leading-relaxed">
                    <b x-text="keluar.nama"></b> keluar dari kamar <b x-text="keluar.kamar"></b>. Sewa ditutup, kamar menjadi <b>kosong</b>, dan akun portal penyewa dinonaktifkan.
                </p>
                <div class="field">
                    <label for="tanggal_keluar" class="label">Tanggal keluar</label>
                    <input id="tanggal_keluar" name="tanggal_keluar" type="date" required class="input" value="{{ old('tanggal_keluar', today()->toDateString()) }}" :min="keluar.min">
                    <x-error for="tanggal_keluar" />
                </div>
                <div class="flex gap-2">
                    <button type="button" class="btn btn-garis" x-on:click="$dispatch('tutup-modal')">Batal</button>
                    <button type="submit" class="btn btn-primer flex-1">Ya, catat keluar</button>
                </div>
            </form>
        </x-modal>
    </section>
</x-layouts.admin>
