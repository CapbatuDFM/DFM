<x-layouts.admin judul="Calon penghuni">
    <div class="flex flex-col gap-4" x-data="{ dp: {} }">
        <div class="bg-terracotta-tint border border-[#EBCDBF] rounded-[20px] px-[18px] py-4 text-sm">
            Pendaftaran dari landing page. Penjaga melihat jadwal survei di sini, manager memverifikasi bukti DP. Setelah DP diverifikasi, calon otomatis masuk Daftar Tunggu sesuai tanggal DP.
        </div>

        <section class="kartu">
            <div class="segmen self-start">
                <a href="{{ route('admin.calon-penghuni.index') }}" @class(['aktif' => $tab === 'proses'])>Dalam proses</a>
                <a href="{{ route('admin.calon-penghuni.index', ['tab' => 'selesai']) }}" @class(['aktif' => $tab === 'selesai'])>Antre / selesai</a>
            </div>
            <div class="overflow-x-auto">
                <table class="tabel">
                    <thead><tr><th>Nama</th><th>No. HP</th><th>Minat</th><th>Jadwal survei</th><th>Bukti DP</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($calon as $c)
                            @php
                                $survei = $c->surveiTerakhir;
                                $dp = $c->dpTerakhir;
                                [$labelStatus, $tone] = match (true) {
                                    $c->status === \App\Enums\StatusCalon::Dp && $dp?->status_verifikasi === \App\Enums\StatusVerifikasiDp::Menunggu => ['DP perlu verifikasi', 'danger'],
                                    $c->status === \App\Enums\StatusCalon::Dp => ['DP ditolak, tunggu unggah ulang', 'danger'],
                                    $c->status === \App\Enums\StatusCalon::Daftar => ['Survei terjadwal', 'warning'],
                                    $c->status === \App\Enums\StatusCalon::Survei => ['Menunggu DP', 'neutral'],
                                    $c->status === \App\Enums\StatusCalon::Antre => ['Di daftar tunggu', 'info'],
                                    default => [$c->status->label(), $c->status->tone()],
                                };
                            @endphp
                            <tr>
                                <td class="font-semibold">{{ $c->nama }}<div class="text-xs text-muted font-normal">{{ $c->kode_daftar }}</div>
                                    <div class="text-xs text-muted font-normal">{{ $c->persetujuan_data_pada ? 'Setuju data diri: '.tanggal($c->persetujuan_data_pada, 'j M Y, H.i') : 'Belum ada persetujuan data' }}</div></td>
                                <td class="whitespace-nowrap"><a href="{{ wa_link($c->no_hp) }}" target="_blank" rel="noopener" class="!text-ink no-underline hover:!text-terracotta">{{ format_hp($c->no_hp) }}</a></td>
                                <td>{{ $c->tipeKamar ? 'Kamar '.$c->tipeKamar->nama_tipe : 'Bebas' }}</td>
                                <td class="whitespace-nowrap">{{ $survei ? tanggal($survei->tanggal, 'D j M').', '.$survei->jamTampil() : '-' }}</td>
                                <td class="text-[13px] font-semibold">
                                    @if ($dp)
                                        <a href="{{ route('admin.calon-penghuni.bukti-dp', $dp) }}" target="_blank" class="no-underline">Lihat bukti</a>
                                        <div class="text-xs text-muted font-normal">{{ rupiah($dp->jumlah) }}</div>
                                    @else
                                        <span class="text-terracotta">-</span>
                                    @endif
                                </td>
                                <td><x-badge :tone="$tone">{{ $labelStatus }}</x-badge></td>
                                <td>
                                    <div class="flex gap-1.5 items-center">
                                        @if ($c->status === \App\Enums\StatusCalon::Dp && $dp?->status_verifikasi === \App\Enums\StatusVerifikasiDp::Menunggu)
                                            @can('manager')
                                                <button type="button" class="btn btn-kecil btn-gelap"
                                                        x-on:click="dp = @js(['nama' => $c->nama, 'kode' => $c->kode_daftar, 'jumlah' => rupiah($dp->jumlah), 'tanggal' => tanggal($dp->tanggal_bayar), 'bukti' => route('admin.calon-penghuni.bukti-dp', $dp), 'url' => route('admin.calon-penghuni.verifikasi-dp', $dp)]); $dispatch('buka-modal', 'verifikasi')">Verifikasi DP</button>
                                            @else
                                                <span class="text-[13px] text-muted">Menunggu manager</span>
                                            @endcan
                                        @elseif ($c->status === \App\Enums\StatusCalon::Daftar && $survei?->status === \App\Enums\StatusSurvei::Dijadwalkan)
                                            <form method="POST" action="{{ route('admin.calon-penghuni.survei-selesai', $c) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-kecil btn-gelap">Survei selesai</button>
                                            </form>
                                        @elseif ($c->status === \App\Enums\StatusCalon::Antre)
                                            <a href="{{ route('admin.daftar-tunggu.index') }}" class="btn btn-kecil btn-garis">Lihat antrean</a>
                                        @endif
                                        @if (in_array($c->status, [\App\Enums\StatusCalon::Daftar, \App\Enums\StatusCalon::Survei, \App\Enums\StatusCalon::Dp], true))
                                            <form method="POST" action="{{ route('admin.calon-penghuni.batal', $c) }}" x-on:submit="if (! confirm('Batalkan pendaftaran {{ e($c->nama) }}?')) $event.preventDefault()">
                                                @csrf
                                                <button type="submit" class="btn btn-kecil btn-garis !text-[#9A3412]" title="Batalkan pendaftaran">Batal</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-kosong>Tidak ada calon penghuni di sini.</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @can('manager')
            <x-modal name="verifikasi" judul="Verifikasi bukti DP">
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <span class="text-muted">Calon</span><b x-text="dp.nama + ' (' + dp.kode + ')'"></b>
                    <span class="text-muted">Nominal</span><b x-text="dp.jumlah"></b>
                    <span class="text-muted">Tanggal transfer</span><b x-text="dp.tanggal"></b>
                </div>
                <a :href="dp.bukti" target="_blank" class="block rounded-2xl overflow-hidden border border-line-strong bg-surface-2">
                    <img :src="dp.bukti" alt="Bukti transfer DP" class="w-full max-h-[340px] object-contain">
                </a>
                <p class="m-0 bantuan">Cocokkan dengan mutasi rekening. Jika diterima, calon otomatis masuk daftar tunggu dengan tanggal DP hari ini.</p>
                <div class="flex gap-2">
                    <form method="POST" :action="dp.url" class="flex-1">
                        @csrf
                        <input type="hidden" name="keputusan" value="tolak">
                        <button type="submit" class="btn btn-bahaya btn-blok">Tolak</button>
                    </form>
                    <form method="POST" :action="dp.url" class="flex-[2]">
                        @csrf
                        <input type="hidden" name="keputusan" value="terima">
                        <button type="submit" class="btn btn-gelap btn-blok">Terima DP</button>
                    </form>
                </div>
            </x-modal>
        @endcan
    </div>
</x-layouts.admin>
