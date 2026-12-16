@php
    $formatSkor = fn (float $skor) => rtrim(rtrim(number_format($skor, 1, ',', '.'), '0'), ',').'%';
@endphp
<x-layouts.admin judul="Kualitas data" :subjudul="'Diperiksa '.tanggal($hasil['diperiksa_pada'], 'l, j F Y, H.i').' WIB'">
    <x-slot:aksi>
        <a href="{{ route('admin.kualitas-data.excel') }}" class="btn btn-garis-primer gap-2"><x-icon name="download" size="18" />Export Excel</a>
    </x-slot:aksi>

    <div class="flex flex-col gap-4">
        <div class="bg-terracotta-tint border border-[#EBCDBF] rounded-[20px] px-[18px] py-4 text-sm">
            Pemeriksaan otomatis atas data di sistem berdasarkan dimensi kualitas data Wang &amp; Strong (1996). Skor = data valid ÷ total data yang diperiksa. Perbaiki data yang bermasalah lewat menu terkait, lalu buka halaman ini lagi untuk melihat skor terbaru.
        </div>

        <div class="grid grid-cols-[repeat(auto-fit,minmax(170px,1fr))] gap-3.5">
            <div class="stat">
                <div class="stat-label">Skor total</div>
                <div class="stat-nilai">{{ $formatSkor($hasil['skor']) }}</div>
                <div class="text-xs text-muted mt-1">{{ $hasil['valid'] }} dari {{ $hasil['total'] }} data valid</div>
            </div>
            @foreach ($hasil['dimensi'] as $d)
                <a href="#{{ $d['kode'] }}" class="stat no-underline !text-ink">
                    <div class="stat-label">{{ \Illuminate\Support\Str::before($d['nama'], ' (') }}</div>
                    <div class="stat-nilai">{{ $formatSkor($d['skor']) }}</div>
                    <div class="text-xs text-muted mt-1">{{ $d['bermasalah'] }} data bermasalah</div>
                </a>
            @endforeach
        </div>

        @foreach ($hasil['dimensi'] as $d)
            <section id="{{ $d['kode'] }}" class="kartu">
                <div class="flex flex-wrap justify-between items-baseline gap-2">
                    <h2 class="kartu-judul">{{ $d['nama'] }}</h2>
                    <span class="text-[13px] text-muted">{{ $d['keterangan'] }} Skor {{ $formatSkor($d['skor']) }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="tabel">
                        <thead><tr><th>Pemeriksaan</th><th class="text-right">Total data</th><th class="text-right">Bermasalah</th><th class="text-right">Skor</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach ($d['pemeriksaan'] as $p)
                                <tr>
                                    <td>
                                        <div class="font-semibold">{{ $p['judul'] }}</div>
                                        @if ($p['masalah'])
                                            <details class="mt-1">
                                                <summary class="cursor-pointer text-[13px] font-bold text-terracotta">Lihat {{ count($p['masalah']) }} data</summary>
                                                <ul class="mt-1.5 mb-0 pl-5 text-[13px] text-muted flex flex-col gap-0.5">
                                                    @foreach ($p['masalah'] as $m)
                                                        <li>{{ $m }}</li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @endif
                                    </td>
                                    <td class="text-right">{{ $p['total'] }}</td>
                                    <td class="text-right">{{ count($p['masalah']) }}</td>
                                    <td class="text-right whitespace-nowrap">{{ $formatSkor($p['skor']) }}</td>
                                    <td>
                                        @if ($p['masalah'])
                                            <x-badge tone="warning">Perlu dicek</x-badge>
                                        @else
                                            <x-badge tone="success">Bersih</x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach
    </div>
</x-layouts.admin>
