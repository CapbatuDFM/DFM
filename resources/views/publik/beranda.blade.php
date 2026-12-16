@php
    $jamSurvei = config('renatha.jam_survei');
    $noWa = config('renatha.no_wa');
    $foto = 'w-full rounded-[18px] bg-[#E8E9EA] flex items-center justify-center text-[13px] text-muted';
@endphp
<x-layouts.dasar :judul="config('renatha.nama').', kos di '.config('renatha.kota')">
<div class="bg-[#EDEBE9] px-4 py-6 min-h-screen">
<div class="max-w-[1240px] mx-auto bg-white rounded-3xl px-7 pb-10">

    <header class="anim-masuk flex flex-wrap items-center justify-between gap-3 py-[18px]">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2 !text-ink no-underline">
            <x-logo varian="mark" class="h-[34px] w-auto shrink-0" />
            <span class="font-display font-extrabold text-lg">Renatha Living</span>
        </a>
        <nav aria-label="Menu" class="flex flex-wrap gap-[22px] text-sm font-semibold">
            <a href="#kamar" class="!text-slate no-underline">Kamar</a>
            <a href="#fasilitas" class="!text-slate no-underline">Fasilitas</a>
            <a href="#cara" class="!text-slate no-underline">Cara daftar</a>
            <a href="{{ route('cek-status') }}" class="!text-slate no-underline">Cek status</a>
        </nav>
        <div class="flex gap-2">
            <a href="{{ route('login') }}" class="h-10 px-[18px] rounded-full bg-surface-2 !text-ink text-sm font-bold no-underline inline-flex items-center">Masuk</a>
            <a href="{{ route('daftar') }}" class="h-10 px-[18px] rounded-full bg-charcoal !text-white text-sm font-bold no-underline inline-flex items-center">Daftar survei</a>
        </div>
    </header>

    <section class="bg-surface rounded-3xl p-6 flex flex-wrap gap-7 items-stretch">
        <div class="flex-[1_1_380px] flex flex-col justify-center gap-[22px] px-2 py-4">
            <span class="anim-masuk self-start inline-flex items-center gap-2.5 bg-white rounded-full py-2 pl-2 pr-4 text-[13px] shadow-[0_1px_3px_rgba(0,0,0,.06)]" style="--tunda: 100ms">
                @if ($tersedia > 0)
                    <span class="w-7 h-7 rounded-full bg-success-soft flex items-center justify-center"><span class="titik-denyut text-success w-2.5 h-2.5 rounded-full bg-success"></span></span>
                @else
                    <span class="w-7 h-7 rounded-full bg-danger-soft flex items-center justify-center"><span class="w-2.5 h-2.5 rounded-full bg-danger"></span></span>
                @endif
                <span class="flex flex-col"><b>{{ $tersedia > 0 ? $tersedia.' kamar tersedia' : 'Semua kamar terisi' }}</b><span class="text-muted text-xs">diperbarui hari ini</span></span>
            </span>
            <h1 class="anim-masuk m-0 text-[58px] leading-[1.05] font-semibold tracking-[-1.5px]" style="--tunda: 180ms">Temukan kamar kos yang pas.</h1>
            <p class="anim-masuk m-0 text-[15px] leading-[1.7] text-muted max-w-[420px]" style="--tunda: 260ms">Cek kamar kosong, harga, dan fasilitas Renatha Living langsung dari sini. Tidak perlu chat dulu, cukup pilih jadwal survei.</p>
            <div class="anim-masuk flex flex-wrap gap-2.5" style="--tunda: 340ms">
                <a href="#kamar" class="h-[46px] px-[22px] rounded-full bg-[#E8E9EA] !text-ink font-bold text-sm no-underline inline-flex items-center">Lihat kamar</a>
                <a href="{{ route('daftar') }}" class="tombol-panah h-[46px] pl-3.5 pr-[22px] rounded-full bg-charcoal !text-white font-bold text-sm no-underline inline-flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-lamp inline-flex items-center justify-center"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#2A1A10" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="M13 6l6 6-6 6"></path></svg></span>
                    Jadwalkan survei
                </a>
            </div>
            <div class="anim-masuk flex flex-wrap gap-7 pt-2" style="--tunda: 420ms">
                <div><div class="font-display text-2xl font-extrabold" data-hitung="{{ $totalKamar }}">{{ $totalKamar }}</div><div class="text-xs text-muted">Kamar</div></div>
                <div><div class="font-display text-2xl font-extrabold" data-hitung="{{ $tipe->count() }}">{{ $tipe->count() }}</div><div class="text-xs text-muted">Tipe kamar</div></div>
                <div><div class="font-display text-2xl font-extrabold" data-hitung="{{ $jumlahAntre }}">{{ $jumlahAntre }}</div><div class="text-xs text-muted">Di daftar tunggu</div></div>
            </div>
        </div>
        <div class="anim-masuk flex-[1.4_1_460px] min-h-[440px] relative rounded-[18px] overflow-hidden bg-[#E8E9EA]" style="--tunda: 150ms">
            <img src="{{ \App\Support\FotoLanding::url('hero') }}" alt="Gedung Renatha Living" class="anim-zoom absolute inset-0 w-full h-full object-cover object-[center_30%]">
        </div>
    </section>

    <section id="fasilitas" class="flex flex-wrap gap-5 pt-7">
        @foreach ($tipe as $t)
            <div class="flex-[1_1_230px] flex flex-col gap-2.5" data-muncul style="--tunda: {{ $loop->index * 90 }}ms">
                @if ($t->model->fotoUrl())
                    <div class="foto-zoom rounded-2xl"><img src="{{ $t->model->fotoUrl() }}" alt="Kamar {{ $t->model->nama_tipe }}" class="w-full aspect-[4/3] object-cover block"></div>
                @else
                    <div class="aspect-[4/3] !rounded-2xl {{ $foto }}">Foto kamar {{ strtolower($t->model->nama_tipe) }}</div>
                @endif
                <div class="flex justify-between text-[13px]"><b>Kamar {{ $t->model->nama_tipe }}</b><span class="text-muted">{{ $t->model->ukuran }} · {{ rupiah_singkat($t->model->harga_bulanan) }}</span></div>
            </div>
        @endforeach
        <div class="flex-[2_1_480px] bg-surface rounded-[18px] p-[18px] flex flex-wrap gap-[18px]" data-muncul style="--tunda: {{ $tipe->count() * 90 }}ms">
            <div class="flex-[1.6_1_300px] flex flex-col justify-between gap-4 p-1.5">
                <div>
                    <div class="text-[11px] font-bold tracking-[1.5px] text-terracotta">FASILITAS</div>
                    <ul class="list-none mt-2.5 mb-0 p-0 grid grid-cols-2 gap-x-3.5 gap-y-2 text-sm font-semibold leading-[1.35]">
                        @foreach ([
                            $totalKamar.' kamar eksklusif, '.$tipe->count().' tipe pilihan',
                            'Full furnished: kasur, lemari, meja, tirai premium',
                            'Kamar mandi dalam + wastafel & water heater',
                            'Wi-Fi cepat & Smart TV di setiap kamar',
                            'AC dalam kamar',
                            'CCTV, keycard & penjaga 24 jam',
                            'Mushola',
                            'Dapur & ruang makan bersama',
                            'Garasi mobil & parkir motor luas',
                            'Resepsionis',
                        ] as $item)
                            <li class="flex gap-2 items-baseline"><span class="w-1.5 h-1.5 rounded-full bg-terracotta shrink-0 -translate-y-0.5"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <a href="#galeri" class="text-sm font-bold !text-ink no-underline">Lihat foto fasilitas →</a>
            </div>
            <div class="foto-zoom flex-[1_1_200px] min-h-[180px] relative rounded-[14px] overflow-hidden bg-[#E8E9EA]">
                <img src="{{ \App\Support\FotoLanding::url('depan') }}" alt="Tampak depan Renatha Living" class="absolute inset-0 w-full h-full object-cover object-bottom">
            </div>
        </div>
    </section>

    @if ($fasilitas->isNotEmpty())
        <section id="galeri" class="pt-[72px] flex flex-col gap-6">
            <div class="text-center" data-muncul>
                <div class="text-xs font-bold tracking-[2px] text-muted">FASILITAS BERSAMA</div>
                <h2 class="mt-2.5 mb-0 text-[52px] font-semibold tracking-[-1.5px] leading-[1.05]">lihat sekeliling</h2>
            </div>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(260px,1fr))] gap-5">
                @foreach ($fasilitas as $f)
                    <figure class="m-0 flex flex-col gap-2.5" data-muncul style="--tunda: {{ ($loop->index % 4) * 90 }}ms">
                        @if ($f->fotoUrl())
                            <div class="foto-zoom rounded-[18px]"><img src="{{ $f->fotoUrl() }}" alt="{{ $f->nama }}" class="w-full aspect-[4/3] object-cover block"></div>
                        @else
                            <div class="aspect-[4/3] {{ $foto }}">Foto {{ strtolower($f->nama) }}</div>
                        @endif
                        <figcaption class="flex justify-between gap-2 text-[13px]"><b>{{ $f->nama }}</b><span class="text-muted text-right">{{ $f->deskripsi }}</span></figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    <section id="kamar" class="pt-[72px] flex flex-col gap-6" x-data="{ pilih: 'semua' }">
        <div class="text-center" data-muncul>
            <div class="text-xs font-bold tracking-[2px] text-muted">KETERSEDIAAN LANGSUNG DARI SISTEM</div>
            <h2 class="mt-2.5 mb-0 text-[64px] font-semibold tracking-[-2px] leading-[1.05]">pilih kamar</h2>
        </div>
        <div data-muncul role="tablist" aria-label="Tipe kamar" class="grid gap-1.5 bg-surface-2 rounded-2xl p-1.5" style="grid-template-columns: repeat({{ $tipe->count() + 1 }}, minmax(0, 1fr))">
            @foreach (['semua' => 'Semua kamar'] + $tipe->mapWithKeys(fn ($t) => [$t->model->id => 'Kamar '.$t->model->nama_tipe])->all() as $kunci => $label)
                <button type="button" role="tab" x-on:click="pilih = @js((string) $kunci)" :aria-selected="pilih === @js((string) $kunci)"
                        class="h-[46px] border-0 rounded-xl text-sm cursor-pointer"
                        :class="pilih === @js((string) $kunci) ? 'bg-white text-ink font-bold shadow-[0_1px_3px_rgba(0,0,0,.08)]' : 'bg-transparent text-muted font-semibold'">{{ $label }}</button>
            @endforeach
        </div>
        @foreach ($tipe as $t)
            @php
                $m = $t->model;
                $kosong = $t->kosong;
                $kodeTipe = trim(str_replace('Size', '', $m->nama_tipe));
            @endphp
            <div data-muncul>
            <article class="bg-surface rounded-[22px] p-4 flex flex-wrap gap-4" x-show="pilih === 'semua' || pilih === @js((string) $m->id)"
                     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="foto-zoom flex-[1_1_200px] min-h-[210px] rounded-2xl bg-[#E8E9EA] relative flex items-center justify-center text-[13px] text-muted">
                    @if ($m->fotoUrl())
                        <img src="{{ $m->fotoUrl() }}" alt="Kamar {{ $m->nama_tipe }}" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <span>Foto kamar {{ strtolower($m->nama_tipe) }}</span>
                    @endif
                    @if ($kosong->isNotEmpty())
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-[5px] rounded-full text-xs font-bold bg-success-soft text-success">{{ $kosong->count() }} tersedia</span>
                    @else
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-[5px] rounded-full text-xs font-bold bg-white text-danger">Penuh</span>
                    @endif
                </div>
                <div class="flex-[1_1_200px] flex flex-col justify-between gap-4 p-1.5">
                    <div>
                        <div class="text-[11px] font-bold tracking-[1.5px] text-terracotta">KAMAR {{ strtoupper($m->nama_tipe) }} · {{ strtoupper($m->ukuran) }}</div>
                        <div class="font-display text-xl font-semibold leading-[1.35] mt-2">{{ $m->deskripsi ?: 'Kamar full furnished dengan kamar mandi dalam.' }}</div>
                    </div>
                    <span class="text-[13px] text-muted">{{ $t->jumlah }} kamar · {{ $t->kodeKamar }}</span>
                </div>
                <div class="flex-[1_1_220px] bg-white rounded-2xl p-[18px] flex flex-col gap-2.5">
                    <div><span class="font-display text-[26px] font-extrabold">{{ str_replace('Rp', 'Rp ', rupiah($m->harga_bulanan)) }}</span><span class="text-sm text-muted"> /bulan</span></div>
                    <div class="text-xs font-bold mt-1">Info kamar</div>
                    @foreach ([
                        'Ukuran' => $m->ukuran,
                        'Kamar mandi' => 'Dalam + water heater',
                        'Akses pintu' => 'Keycard',
                        'Lantai' => 'Lantai '.$t->lantai,
                        'Daftar tunggu' => $t->antre.' orang',
                    ] as $label => $nilai)
                        <div class="flex justify-between text-[13px]"><span class="text-muted">{{ $label }}</span><span>{{ $nilai }}</span></div>
                    @endforeach
                </div>
                <div class="flex-[1_1_220px] bg-white rounded-2xl p-[18px] flex flex-col gap-3.5">
                    <div><div class="text-sm font-bold">Perabot</div><div class="text-[13px] text-muted leading-normal">Full furnished: kasur, lemari, laci, meja, kursi, tirai premium, wastafel, AC, dan Smart TV. Sama di semua kamar.</div></div>
                    <div><div class="text-sm font-bold">Kebersihan</div><div class="text-[13px] text-muted leading-normal">Area bersama dibersihkan rutin, kamar bisa diminta pukul 08.00 sampai 13.00.</div></div>
                    <a href="{{ route('daftar', ['tipe' => $kodeTipe]) }}" class="mt-auto h-[46px] rounded-full bg-charcoal !text-white font-bold text-sm no-underline flex items-center justify-center">
                        {{ $kosong->isNotEmpty() ? 'Jadwalkan survei kamar '.$kosong->pluck('kode_kamar')->join(', ') : 'Masuk daftar tunggu' }}
                    </a>
                </div>
            </article>
            </div>
        @endforeach
    </section>

    <section id="cara" class="pt-[72px] flex flex-col gap-6">
        <div class="text-center" data-muncul>
            <div class="text-xs font-bold tracking-[2px] text-muted">TANPA PERLU MEMBUAT AKUN</div>
            <h2 class="mt-2.5 mb-0 text-[52px] font-semibold tracking-[-1.5px] leading-[1.05]">cara jadi penghuni</h2>
        </div>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(220px,1fr))] gap-3.5">
            @foreach ([
                ['Isi form dan pilih jadwal survei', 'Cukup nama dan No. HP.'],
                ['Datang survei', 'Penjaga sudah melihat jadwal Anda di sistem.'],
                ['Bayar DP dan unggah bukti', 'Urutan antrian mengikuti tanggal DP diverifikasi.'],
                ['Masuk dan dapat akun', 'Akun portal penyewa dibuat setelah pelunasan.'],
            ] as $i => [$judul, $ket])
                <div class="angkat bg-surface rounded-[18px] p-5 flex flex-col gap-2" data-muncul style="--tunda: {{ $i * 100 }}ms">
                    <span class="font-display text-[30px] font-extrabold text-terracotta">{{ sprintf('%02d', $i + 1) }}</span>
                    <div class="font-extrabold">{{ $judul }}</div>
                    <div class="text-sm text-muted leading-normal">{{ $ket }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <footer data-muncul class="mt-14 bg-charcoal text-[#C9CDD1] rounded-[20px] p-7 flex flex-wrap justify-between gap-4 text-sm leading-[1.6]">
        <div><x-logo varian="putih" alt="Renatha Living" class="h-[72px] w-auto block mb-2.5" />{{ config('renatha.alamat') }}</div>
        <div>
            WhatsApp penjaga:
            @if ($noWa)
                <a href="{{ wa_link($noWa, 'Halo, saya ingin bertanya tentang kamar di Renatha Living.') }}" class="!text-white" target="_blank" rel="noopener">{{ format_hp($noWa) }}</a>
            @else
                [NO. WA]
            @endif
            <br>Jam survei: {{ $jamSurvei ? implode(', ', $jamSurvei) : '[JAM SURVEI]' }}
        </div>
    </footer>
</div>
</div>
</x-layouts.dasar>
