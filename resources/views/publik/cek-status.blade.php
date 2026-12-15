@php
    use App\Enums\StatusCalon;
    use App\Enums\StatusSurvei;
    use App\Enums\StatusVerifikasiDp;
@endphp
<x-layouts.publik judul="Cek status pendaftaran">
    <h1 class="m-0 text-[28px] font-bold">Cek status pendaftaran</h1>

    <form method="POST" action="{{ route('cek-status.cek') }}" class="flex flex-wrap gap-2.5 items-end">
        @csrf
        <div class="flex-[1_1_200px] field">
            <label for="kode_daftar" class="label">Kode pendaftaran</label>
            <input id="kode_daftar" name="kode_daftar" type="text" required class="input uppercase" value="{{ old('kode_daftar', $calon?->kode_daftar) }}" placeholder="RL-2612-07">
        </div>
        <div class="flex-[1_1_200px] field">
            <label for="no_hp" class="label">No. HP</label>
            <input id="no_hp" name="no_hp" type="tel" required class="input" value="{{ old('no_hp', $calon ? format_hp($calon->no_hp) : '') }}" placeholder="0812-xxxx-xxxx">
        </div>
        <button type="submit" class="btn btn-gelap !h-12 !px-[18px]">Cek</button>
    </form>
    <x-error for="kode_daftar" class="-mt-3" />

    @if ($calon)
        @php
            $survei = $calon->surveiTerakhir;
            $dp = $calon->dpTerakhir;
            $s = $calon->status;
            $dpDitolak = $dp?->status_verifikasi === StatusVerifikasiDp::Ditolak;
            [$label, $tone] = match (true) {
                $s === StatusCalon::Daftar => ['Survei terjadwal', 'warning'],
                $s === StatusCalon::Survei => ['Menunggu DP', 'warning'],
                $s === StatusCalon::Dp && $dpDitolak => ['DP ditolak', 'danger'],
                $s === StatusCalon::Dp => ['DP diperiksa', 'warning'],
                $s === StatusCalon::Antre => ['Di daftar tunggu', 'success'],
                $s === StatusCalon::JadiPenghuni => ['Sudah jadi penghuni', 'success'],
                default => ['Dibatalkan', 'danger'],
            };
            // [judul, keterangan, keadaan: selesai|aktif|nanti]
            $langkah = [
                ['Pendaftaran diterima', tanggal($calon->created_at, 'j M Y, H.i'), 'selesai'],
                ['Survei kamar', $survei ? tanggal($survei->tanggal, 'l j M').', '.$survei->jamTampil().($survei->status === StatusSurvei::Selesai ? ' · hadir' : '') : '-',
                    $survei?->status === StatusSurvei::Selesai ? 'selesai' : ($s === StatusCalon::Daftar ? 'aktif' : 'nanti')],
                ['Bukti DP dikirim', $dp && ! $dpDitolak ? tanggal($dp->created_at, 'j M, H.i') : 'Menunggu Anda',
                    in_array($s, [StatusCalon::Dp, StatusCalon::Antre, StatusCalon::JadiPenghuni], true) && ! $dpDitolak ? 'selesai' : ($s === StatusCalon::Survei || $dpDitolak ? 'aktif' : 'nanti')],
                ['DP diverifikasi pemilik', $dp?->status_verifikasi === StatusVerifikasiDp::Diterima ? tanggal($dp->updated_at, 'j M, H.i') : 'Setelah bukti diperiksa',
                    $dp?->status_verifikasi === StatusVerifikasiDp::Diterima ? 'selesai' : ($s === StatusCalon::Dp && ! $dpDitolak ? 'aktif' : 'nanti')],
                ['Masuk kamar dan dapat akun penyewa', 'Saat kamar tersedia dan pelunasan',
                    $s === StatusCalon::JadiPenghuni ? 'selesai' : ($s === StatusCalon::Antre ? 'aktif' : 'nanti')],
            ];
        @endphp
        <section class="kartu !p-6 !gap-4">
            <div class="flex justify-between items-center gap-2.5">
                <div>
                    <div class="text-lg font-extrabold">{{ $calon->nama }}</div>
                    <div class="text-[13px] text-muted">{{ $calon->tipeKamar ? 'Kamar '.$calon->tipeKamar->nama_tipe : 'Tipe bebas' }}@if ($survei) · survei {{ tanggal($survei->tanggal, 'l j M') }}, {{ $survei->jamTampil() }}@endif</div>
                </div>
                <x-badge :tone="$tone">{{ $label }}</x-badge>
            </div>
            @if ($s !== StatusCalon::Batal)
                @foreach ($langkah as [$judul, $ket, $keadaan])
                    <div class="flex gap-3 items-start">
                        @if ($keadaan === 'selesai')
                            <span class="w-[22px] h-[22px] rounded-full shrink-0 bg-terracotta"></span>
                        @elseif ($keadaan === 'aktif')
                            <span class="w-[22px] h-[22px] rounded-full shrink-0 bg-lamp"></span>
                        @else
                            <span class="w-[22px] h-[22px] rounded-full shrink-0 border-2 border-[#CCCFD2]"></span>
                        @endif
                        <div>
                            <div @class(['text-sm font-bold', 'text-ink' => $keadaan !== 'nanti', 'text-muted' => $keadaan === 'nanti'])>{{ $judul }}</div>
                            <div class="text-xs text-muted">{{ $ket }}</div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="m-0 text-sm text-muted">Pendaftaran ini dibatalkan. Silakan <a href="{{ route('daftar') }}">daftar ulang</a> jika masih berminat.</p>
            @endif
        </section>

        @if ($bolehUnggah)
            @php $nominal = (int) config('renatha.nominal_dp'); $bank = config('renatha.bank'); @endphp
            <form method="POST" action="{{ route('cek-status.dp') }}" enctype="multipart/form-data"
                  class="bg-white rounded-[20px] border-2 border-lamp p-6 flex flex-col gap-3.5" x-data="{ nama: '' }">
                @csrf
                <h2 class="m-0 text-lg font-bold">{{ $dpDitolak ? 'Bukti DP ditolak, unggah ulang' : 'Bayar DP untuk masuk daftar tunggu' }}</h2>
                @if ($dpDitolak)
                    <div class="banner banner-merah !py-3 text-[13px]">Bukti sebelumnya tidak bisa diverifikasi pemilik. Pastikan foto jelas dan nominal sesuai.</div>
                @endif
                <div class="bg-surface-2 rounded-xl p-3.5 text-sm leading-[1.7]">
                    <div>Nominal DP: <b>{{ $nominal > 0 ? rupiah($nominal) : '[NOMINAL DP]' }}</b></div>
                    <div>Transfer ke <b>{{ $bank['nama'] }} · {{ $bank['no_rekening'] }}</b> a.n. {{ placeholder($bank['atas_nama']) ? config('renatha.nama_pemilik') : $bank['atas_nama'] }}</div>
                </div>
                @if ($nominal === 0)
                    <div class="field">
                        <label for="jumlah" class="label">Nominal yang ditransfer (Rp)</label>
                        <input id="jumlah" name="jumlah" type="number" min="10000" step="1000" required class="input" value="{{ old('jumlah') }}">
                        <x-error for="jumlah" />
                    </div>
                @endif
                <div class="field">
                    <label for="tanggal_bayar" class="label">Tanggal transfer</label>
                    <input id="tanggal_bayar" name="tanggal_bayar" type="date" required class="input" max="{{ today()->toDateString() }}" value="{{ old('tanggal_bayar', today()->toDateString()) }}">
                    <x-error for="tanggal_bayar" />
                </div>
                <label class="h-[52px] rounded-full text-sm font-bold cursor-pointer border-2 border-dashed border-[#9EA2A6] bg-[#FAFBFB] text-slate flex items-center justify-center gap-2 px-4 text-center">
                    <x-icon name="upload" size="18" />
                    <span x-text="nama || 'Pilih foto bukti DP'">Pilih foto bukti DP</span>
                    <input type="file" name="bukti_transfer" accept="image/*" required class="sr-only" x-on:change="nama = $event.target.files[0]?.name || ''">
                </label>
                <x-error for="bukti_transfer" />
                <button type="submit" class="btn btn-besar" :class="nama ? 'btn-gelap' : 'bg-[#CCCFD2] !text-slate'">Kirim bukti DP</button>
                <div class="text-[13px] text-muted">Urutan daftar tunggu dihitung dari tanggal DP diverifikasi pemilik.</div>
            </form>
        @elseif ($s === StatusCalon::Daftar)
            <section class="bg-[#FEF7E8] rounded-[20px] border border-[#F3D9A4] p-5 text-[15px] leading-normal">
                Datang survei sesuai jadwal. Setelah survei, Anda bisa mengunggah bukti DP di halaman ini.
            </section>
        @elseif ($s === StatusCalon::Dp)
            <section class="bg-[#FEF7E8] rounded-[20px] border border-[#F3D9A4] p-5 text-[15px] leading-normal">
                Bukti DP <b>{{ rupiah($dp->jumlah) }}</b> terkirim dan sedang diperiksa pemilik.
            </section>
        @elseif ($s === StatusCalon::Antre && $posisi)
            <section class="bg-charcoal text-white rounded-[20px] p-6 flex items-center gap-5">
                <div class="text-[52px] font-extrabold text-lamp leading-none">#{{ $posisi }}</div>
                <div>
                    @if ($calon->daftarTunggu->status === \App\Enums\StatusAntrean::Ditawarkan)
                        <div class="text-[17px] font-extrabold">Kamar {{ $calon->daftarTunggu->kamarDitawarkan?->kode_kamar }} ditawarkan untuk Anda</div>
                        <div class="text-sm text-[#C9CDD1] leading-normal">Hubungi penjaga kos untuk konfirmasi dan pelunasan.</div>
                    @else
                        <div class="text-[17px] font-extrabold">Anda di urutan ke-{{ $posisi }} daftar tunggu</div>
                        <div class="text-sm text-[#C9CDD1] leading-normal">Kami kabari lewat WhatsApp saat kamar yang Anda minati kosong.</div>
                    @endif
                </div>
            </section>
        @elseif ($s === StatusCalon::JadiPenghuni)
            <section class="banner banner-hijau">Selamat datang di Renatha Living. Masuk ke <a href="{{ route('penyewa.login') }}" class="font-bold">portal penyewa</a> dengan No. HP Anda.</section>
        @endif

        <form method="POST" action="{{ route('cek-status.keluar') }}" class="text-center">
            @csrf
            <button type="submit" class="bg-transparent border-0 text-[13px] font-bold text-muted cursor-pointer">Cek kode lain</button>
        </form>
    @endif
</x-layouts.publik>
