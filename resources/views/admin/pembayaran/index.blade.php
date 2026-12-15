@php
    use App\Enums\StatusPembayaran;
    use App\Enums\StatusTagihan;
    $namaBulan = $bulan->translatedFormat('F');
    $belumLunas = $tagihan->reject(fn ($t) => $t->sudahLunas());
@endphp
<x-layouts.admin judul="Pembayaran sewa">
    <div class="flex flex-col gap-4" x-data="{ tolak: {} }">
        <div class="grid grid-cols-[repeat(auto-fit,minmax(170px,1fr))] gap-3.5">
            <div class="stat !p-4"><div class="stat-label">Tagihan {{ $namaBulan }}</div><div class="font-display text-2xl font-bold mt-1">{{ str_replace('Rp', 'Rp ', rupiah($ringkasan['total'])) }}</div></div>
            <div class="stat !p-4"><div class="stat-label">Sudah lunas</div><div class="font-display text-2xl font-bold mt-1 text-terracotta">{{ $ringkasan['lunas'] }} penghuni</div></div>
            <div class="stat !p-4"><div class="stat-label">Menunggu verifikasi</div><div class="font-display text-2xl font-bold mt-1 text-[#B45309]">{{ $ringkasan['menunggu'] }}</div></div>
            <div class="stat !p-4"><div class="stat-label">Belum bayar</div><div class="font-display text-2xl font-bold mt-1 text-[#C2410C]">{{ $ringkasan['belum'] }}</div></div>
        </div>

        <section class="kartu">
            <div class="flex flex-wrap justify-between items-center gap-2">
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="kartu-judul">Tagihan sewa {{ $bulan->translatedFormat('F Y') }}</h2>
                    <form method="GET" action="{{ route('admin.pembayaran.index') }}">
                        <label for="periode" class="sr-only">Periode</label>
                        <select id="periode" name="periode" class="input !h-9 !py-0 !text-[13px] !w-auto !rounded-full" x-on:change="$el.form.submit()">
                            @foreach ($daftarPeriode as $p)
                                <option value="{{ $p }}" @selected($p === $periode)>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $p.'-01')->translatedFormat('F Y') }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                @can('pemilik')
                    <button type="button" class="btn btn-garis-primer !h-11" x-on:click="$dispatch('buka-modal', 'tunai')" @disabled($belumLunas->isEmpty())>+ Catat bayar tunai</button>
                @endcan
            </div>
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead><tr><th>Penghuni</th><th>Kamar</th><th>Nominal</th><th>Metode</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($tagihan as $t)
                            @php
                                $bayar = $t->pembayaranDisetujui ?? $t->pembayaranTerakhir;
                                $ditolak = $bayar?->status_verifikasi === StatusPembayaran::Ditolak;
                            @endphp
                            <tr>
                                <td class="font-semibold">{{ $t->sewa->penghuni->user->nama }}</td>
                                <td>{{ $t->sewa->kamar->kode_kamar }}</td>
                                <td class="whitespace-nowrap">{{ str_replace('Rp', 'Rp ', rupiah($t->jumlah)) }}</td>
                                <td>{{ $bayar && ! $ditolak ? $bayar->metode->label() : '-' }}</td>
                                <td>
                                    @if ($bayar?->bukti_transfer && ! $ditolak)
                                        <a href="{{ route('admin.pembayaran.bukti', $bayar) }}" target="_blank" class="inline-flex items-center gap-1.5 text-[13px] font-semibold no-underline">
                                            <x-icon name="image" size="16" />{{ basename($bayar->bukti_transfer) }}
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <x-badge :status="$t->status" />
                                    @if ($ditolak && $bayar->alasan_tolak)
                                        <div class="text-xs text-muted mt-1 max-w-[220px]">Bukti ditolak: {{ $bayar->alasan_tolak }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($t->status === StatusTagihan::Lunas && $t->pembayaranDisetujui)
                                        <a href="{{ route('admin.pembayaran.kuitansi', $t->pembayaranDisetujui) }}" target="_blank" class="text-[13px] font-semibold no-underline">Cetak kuitansi</a>
                                    @elseif ($t->status === StatusTagihan::Menunggu && $bayar)
                                        @can('pemilik')
                                            <div class="flex gap-1.5">
                                                <form method="POST" action="{{ route('admin.pembayaran.setujui', $bayar) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-kecil btn-gelap">Setujui</button>
                                                </form>
                                                <button type="button" class="btn btn-kecil btn-garis !text-[#9A3412]"
                                                        x-on:click="tolak = @js(['nama' => $t->sewa->penghuni->user->nama, 'url' => route('admin.pembayaran.tolak', $bayar)]); $dispatch('buka-modal', 'tolak')">Tolak</button>
                                            </div>
                                        @else
                                            <span class="text-[13px] text-muted">Menunggu pemilik</span>
                                        @endcan
                                    @elseif ($t->bisaDibayar())
                                        @can('pemilik')
                                            <form method="POST" action="{{ route('admin.pembayaran.pengingat', $t) }}">
                                                @csrf
                                                <button type="submit" class="bg-transparent border-0 p-0 cursor-pointer text-[13px] text-muted hover:text-terracotta">Kirim pengingat</button>
                                            </form>
                                        @else
                                            <span class="text-[13px] text-muted">Jatuh tempo {{ tanggal($t->jatuh_tempo, 'j M') }}</span>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-kosong>Belum ada tagihan untuk periode ini. Tagihan terbit otomatis setiap tanggal 1.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @can('pemilik')
            <x-modal name="tolak" judul="Tolak bukti pembayaran" :show="$errors->has('alasan_tolak')">
                <form method="POST" :action="tolak.url || @js(aksi_lama())" class="flex flex-col gap-3.5">
                    @csrf
                    <input type="hidden" name="_aksi" :value="tolak.url || @js(aksi_lama())">
                    <p class="m-0 text-sm">Penyewa <b x-text="tolak.nama"></b> akan melihat alasan ini dan bisa mengunggah ulang bukti.</p>
                    <div class="field">
                        <label for="alasan_tolak" class="label">Alasan penolakan</label>
                        <input id="alasan_tolak" name="alasan_tolak" type="text" required maxlength="255" class="input" value="{{ old('alasan_tolak') }}" placeholder="Mis. nominal kurang Rp 500.000">
                        <x-error for="alasan_tolak" />
                    </div>
                    <button type="submit" class="btn btn-bahaya btn-blok">Tolak bukti</button>
                </form>
            </x-modal>

            <x-modal name="tunai" judul="Catat bayar tunai" :show="$errors->hasAny(['tagihan_id', 'tanggal_bayar'])">
                <form method="POST" action="{{ route('admin.pembayaran.tunai') }}" class="flex flex-col gap-3.5">
                    @csrf
                    <div class="field">
                        <label for="tagihan_id" class="label">Tagihan</label>
                        <select id="tagihan_id" name="tagihan_id" required class="input">
                            @foreach ($belumLunas as $t)
                                <option value="{{ $t->id }}" @selected((int) old('tagihan_id') === $t->id)>{{ $t->sewa->kamar->kode_kamar }} · {{ $t->sewa->penghuni->user->nama }} · {{ rupiah($t->jumlah) }}</option>
                            @endforeach
                        </select>
                        <x-error for="tagihan_id" />
                    </div>
                    <div class="field">
                        <label for="tanggal_bayar" class="label">Tanggal diterima</label>
                        <input id="tanggal_bayar" name="tanggal_bayar" type="date" required class="input" max="{{ today()->toDateString() }}" value="{{ old('tanggal_bayar', today()->toDateString()) }}">
                        <x-error for="tanggal_bayar" />
                    </div>
                    <p class="m-0 bantuan">Tagihan langsung lunas, kuitansi terbit, dan penjaga mendapat notifikasi.</p>
                    <button type="submit" class="btn btn-gelap btn-blok">Simpan pelunasan</button>
                </form>
            </x-modal>
        @endcan
    </div>
</x-layouts.admin>
