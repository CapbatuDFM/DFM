<?php

namespace Database\Seeders;

use App\Enums\JenisTransaksi;
use App\Enums\MetodeBayar;
use App\Enums\Role;
use App\Enums\StatusAntrean;
use App\Enums\StatusCalon;
use App\Enums\StatusKamar;
use App\Enums\StatusKebersihan;
use App\Enums\StatusLaporan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusSewa;
use App\Enums\StatusSurvei;
use App\Enums\StatusTagihan;
use App\Enums\StatusVerifikasiDp;
use App\Models\Barang;
use App\Models\CalonPenghuni;
use App\Models\DaftarTunggu;
use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\LaporanKerusakan;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\PermintaanKebersihan;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\TipeKamar;
use App\Models\TransaksiBarang;
use App\Models\User;
use App\Services\KuitansiService;
use App\Services\PengumumanService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Data contoh Renatha Living untuk demo & uji SUS.
 * Semua tanggal relatif terhadap hari ini supaya tampilan selalu "segar".
 *
 * Akun demo (sandi semua: renatha123):
 * - Manager : manager@renatha.id
 * - Penjaga : penjaga@renatha.id
 * - Penyewa : 0812-3301-1043 (Rizky Pratama, kamar 101)
 * - Penyewa baru (wajib ganti sandi): 0813-5521-9087, sandi awal RNL-4821
 */
class DatabaseSeeder extends Seeder
{
    public const SANDI_DEMO = 'renatha123';

    private User $manager;

    private User $penjaga;

    public function run(): void
    {
        $this->manager = User::create([
            'nama' => 'Manager', 'email' => 'manager@renatha.id', 'no_hp' => '081200000001',
            'password' => self::SANDI_DEMO, 'role' => Role::Manager,
        ]);

        $this->penjaga = User::create([
            'nama' => 'Pak Asep', 'email' => 'penjaga@renatha.id', 'no_hp' => '081200000002',
            'password' => self::SANDI_DEMO, 'role' => Role::Penjaga,
        ]);

        [$sizeM, $sizeL] = $this->tipeKamar();
        $kamar = $this->kamar($sizeM, $sizeL);
        $this->fasilitas();
        $this->penghuni($kamar);
        $this->calonPenghuni($kamar, $sizeM, $sizeL);
        $this->inventaris();
        app(PengumumanService::class)->kirim($this->penjaga, 'Air lantai 2 sudah diisi', 'Tandon air lantai 2 sudah terisi penuh. Air bisa dipakai kembali seperti biasa.', 2);
    }

    /** @return array{TipeKamar, TipeKamar} */
    private function tipeKamar(): array
    {
        $fasilitas = 'Pintu keycard, Kamar mandi dalam, Wastafel, Water heater, Kasur, Lemari, Meja, Kursi, Laci, Tirai premium, AC, Smart TV, Wi-Fi cepat';

        return [
            TipeKamar::create(['nama_tipe' => 'Size M', 'ukuran' => '3×4 m', 'harga_bulanan' => 2000000, 'deskripsi' => 'Kamar AC dengan kamar mandi dalam, pas untuk sendiri.', 'fasilitas' => $fasilitas, 'foto' => 'images/kamar/size-m.jpg']),
            TipeKamar::create(['nama_tipe' => 'Size L', 'ukuran' => '4,5×5 m', 'harga_bulanan' => 2500000, 'deskripsi' => 'Fasilitas sama, ruang lebih lega untuk kerja dan simpan barang.', 'fasilitas' => $fasilitas, 'foto' => 'images/kamar/size-l.jpg']),
        ];
    }

    /** @return array<string, Kamar> */
    private function kamar(TipeKamar $sizeM, TipeKamar $sizeL): array
    {
        $kamar = [];

        // Nomor kamar: digit pertama = lantai, dua digit terakhir = urutan (101-106, 201-206).
        foreach ([1, 2] as $lantai) {
            foreach (range(1, 6) as $nomor) {
                $kode = $lantai.sprintf('%02d', $nomor);
                $kamar[$kode] = Kamar::create([
                    'kode_kamar' => $kode,
                    // Size L: urutan 01 dan 02 di tiap lantai (101, 102, 201, 202).
                    'tipe_kamar_id' => in_array($nomor, [1, 2], true) ? $sizeL->id : $sizeM->id,
                    'lantai' => $lantai,
                    'status' => StatusKamar::Kosong,
                ]);
            }
        }

        $kamar['104']->update(['status' => StatusKamar::Perbaikan, 'catatan' => 'Perbaikan plafon']);

        return $kamar;
    }

    private function fasilitas(): void
    {
        foreach ([
            ['Garasi mobil & parkir motor', 'Garasi mobil dan area parkir motor yang luas.', 'images/fasilitas/parkir.jpg'],
            ['Dapur & ruang makan bersama', 'Dapur lengkap dan ruang makan untuk semua penghuni.', 'images/fasilitas/dapur.jpg'],
            ['Lobby & resepsionis', 'Resepsionis dan penjaga 24 jam, dilengkapi CCTV.', 'images/fasilitas/lobby.jpg'],
            ['Mushola', 'Mushola di dalam lobby.', 'images/fasilitas/mushola.jpg'],
        ] as [$nama, $deskripsi, $foto]) {
            Fasilitas::create(['nama' => $nama, 'deskripsi' => $deskripsi, 'foto' => $foto]);
        }
    }

    /** @param  array<string, Kamar>  $kamar */
    private function penghuni(array $kamar): void
    {
        $hariIni = now()->startOfDay();

        // [nama, no_hp, kamar, tanggal masuk, status tagihan bulan ini]
        $data = [
            ['Rizky Pratama', '081233011043', '101', $hariIni->copy()->subMonths(11)->subDays(13), 'belum_bayar'],
            ['Salsabila Putri', '081322450981', '102', $hariIni->copy()->subMonths(7)->subDays(3), 'lunas'],
            ['Dewi Lestari', '085711203344', '103', $hariIni->copy()->subYear()->addDays(5), 'menunggu'],
            ['Fajar Nugroho', '081298760012', '105', $hariIni->copy()->subMonths(5)->subDays(20), 'lunas'],
            ['Nadia Rahma', '082145678820', '106', $hariIni->copy()->subMonths(9), 'terlambat'],
            ['Bagas Saputra', '087812349901', '201', $hariIni->copy()->subMonths(3)->subDays(8), 'lunas'],
            ['Intan Permata', '081377712345', '203', $hariIni->copy()->subMonths(14), 'menunggu'],
            ['Hendra Wijaya', '085620981122', '205', $hariIni->copy()->subMonths(2)->subDays(1), 'belum_bayar'],
            ['Maya Anggraini', '081255509876', '206', $hariIni->copy()->subMonths(1)->subDays(2), 'lunas'],
        ];

        $penghuniRizky = null;

        foreach ($data as $i => [$nama, $noHp, $kodeKamar, $masuk, $statusBulanIni]) {
            $user = User::create([
                'nama' => $nama, 'no_hp' => $noHp, 'password' => self::SANDI_DEMO, 'role' => Role::Penyewa,
            ]);

            $penghuni = Penghuni::create([
                'user_id' => $user->id,
                'nik' => '3273'.str_pad((string) (110000000000 + $i * 7919), 12, '0', STR_PAD_LEFT),
                'alamat_asal' => ['Jakarta Selatan', 'Bekasi', 'Cirebon', 'Bogor', 'Tasikmalaya', 'Garut', 'Depok', 'Semarang', 'Surabaya'][$i],
                'kontak_darurat' => 'Orang tua',
                'no_darurat' => '0811'.str_pad((string) (1000000 + $i * 1234), 8, '0', STR_PAD_LEFT),
            ]);

            $kamarIni = $kamar[$kodeKamar];
            $sewa = Sewa::create([
                'penghuni_id' => $penghuni->id,
                'kamar_id' => $kamarIni->id,
                'tanggal_masuk' => $masuk,
                // Kontrak 12 bulan; yang sudah lewat dianggap diperpanjang. Dewi (103) habis < 7 hari lagi.
                'tanggal_berakhir' => $kodeKamar === '103'
                    ? $masuk->copy()->addYear()->subDay()
                    : $masuk->copy()->addYear()->subDay()->max($hariIni->copy()->addDays(45)),
                'harga_sewa' => $kamarIni->tipeKamar->harga_bulanan,
                'status' => StatusSewa::Aktif,
            ]);
            $kamarIni->update(['status' => StatusKamar::Terisi]);

            $this->tagihanSewa($sewa, $statusBulanIni);

            if ($kodeKamar === '101') {
                $penghuniRizky = $penghuni;
            }
        }

        // Riwayat: penghuni lama yang sudah keluar dari 204 (kamar jadi kosong).
        $userLama = User::create([
            'nama' => 'Andi Kurniawan', 'no_hp' => '081311223344', 'password' => self::SANDI_DEMO,
            'role' => Role::Penyewa, 'status_aktif' => false,
        ]);
        $penghuniLama = Penghuni::create(['user_id' => $userLama->id, 'alamat_asal' => 'Bandung', 'kontak_darurat' => 'Kakak', 'no_darurat' => '081399887766']);
        Sewa::create([
            'penghuni_id' => $penghuniLama->id, 'kamar_id' => $kamar['204']->id,
            'tanggal_masuk' => $hariIni->copy()->subMonths(13), 'tanggal_berakhir' => $hariIni->copy()->subMonth()->subDay(), 'tanggal_keluar' => $hariIni->copy()->subDays(3),
            'harga_sewa' => 2000000, 'status' => StatusSewa::Selesai,
        ]);

        $this->aktivitasPenyewa($penghuniRizky, $kamar);
    }

    private function tagihanSewa(Sewa $sewa, string $statusBulanIni): void
    {
        $bulanIni = now()->startOfMonth();
        $jatuhTempoHari = config('renatha.jatuh_tempo_hari');

        for ($mundur = 3; $mundur >= 0; $mundur--) {
            $bulan = $bulanIni->copy()->subMonths($mundur);

            if ($bulan->lt($sewa->tanggal_masuk->copy()->startOfMonth())) {
                continue;
            }

            $status = match (true) {
                $mundur > 1 => 'lunas',
                $mundur === 1 => $statusBulanIni === 'terlambat' ? 'terlambat' : 'lunas',
                default => $statusBulanIni === 'terlambat' ? 'belum_bayar' : $statusBulanIni,
            };

            $tagihan = Tagihan::create([
                'sewa_id' => $sewa->id,
                'periode' => $bulan->format('Y-m'),
                'jumlah' => $sewa->harga_sewa,
                'jatuh_tempo' => $bulan->copy()->day($jatuhTempoHari),
                'status' => StatusTagihan::from($status),
            ]);

            if ($status === 'lunas') {
                $tanggalBayar = $bulan->copy()->day(random_int(2, $jatuhTempoHari));
                Pembayaran::create([
                    'tagihan_id' => $tagihan->id,
                    'tanggal_bayar' => $tanggalBayar,
                    'jumlah' => $tagihan->jumlah,
                    'metode' => $mundur % 2 === 0 ? MetodeBayar::Transfer : MetodeBayar::Tunai,
                    'bukti_transfer' => $mundur % 2 === 0 ? $this->gambarContoh('bukti', 'Bukti transfer '.$tagihan->periode) : null,
                    'status_verifikasi' => StatusPembayaran::Disetujui,
                    'diverifikasi_oleh' => $this->manager->id,
                    'no_kuitansi' => app(KuitansiService::class)->nomorBaru($tanggalBayar),
                    'created_at' => $tanggalBayar,
                ]);
            }

            if ($status === 'menunggu') {
                Pembayaran::create([
                    'tagihan_id' => $tagihan->id,
                    'tanggal_bayar' => now()->subDays(1),
                    'jumlah' => $tagihan->jumlah,
                    'metode' => MetodeBayar::Transfer,
                    'bukti_transfer' => $this->gambarContoh('bukti', 'Bukti transfer '.$tagihan->periode),
                    'status_verifikasi' => StatusPembayaran::Menunggu,
                ]);
            }
        }
    }

    /** @param  array<string, Kamar>  $kamar */
    private function aktivitasPenyewa(Penghuni $rizky, array $kamar): void
    {
        $penghuniLain = Penghuni::query()->whereHas('sewaAktif')->where('id', '!=', $rizky->id)->with('sewaAktif')->get();

        LaporanKerusakan::create([
            'penghuni_id' => $rizky->id, 'kamar_id' => $kamar['101']->id, 'kategori' => 'Listrik',
            'deskripsi' => 'Lampu kamar mati sejak semalam, sudah coba ganti saklar tetap tidak menyala.',
            'status' => StatusLaporan::Diproses, 'ditangani_oleh' => $this->penjaga->id,
            'catatan_penanganan' => 'Teknisi dijadwalkan besok pukul 10.00.',
            'tanggal_lapor' => now()->subDay()->setTime(21, 15),
        ]);
        LaporanKerusakan::create([
            'penghuni_id' => $penghuniLain[0]->id, 'kamar_id' => $penghuniLain[0]->sewaAktif->kamar_id, 'kategori' => 'Air', 'barang' => 'Water heater', 'urgensi' => 'mendesak',
            'deskripsi' => 'Water heater tidak panas sejak pagi.',
            'status' => StatusLaporan::Baru, 'tanggal_lapor' => now()->subHours(3),
        ]);
        LaporanKerusakan::create([
            'penghuni_id' => $rizky->id, 'kamar_id' => $kamar['101']->id, 'kategori' => 'Perabot', 'barang' => 'Lemari',
            'deskripsi' => 'Engsel lemari longgar.',
            'status' => StatusLaporan::Selesai, 'ditangani_oleh' => $this->penjaga->id,
            'catatan_penanganan' => 'Engsel sudah dikencangkan.',
            'tanggal_lapor' => now()->subDays(20), 'tanggal_selesai' => now()->subDays(19),
        ]);

        PermintaanKebersihan::create([
            'penghuni_id' => $penghuniLain[1]->id, 'tanggal' => now()->addDay()->toDateString(), 'slot' => '08.00–10.30',
            'layanan' => 'Sapu dan pel, Ganti sprei', 'boleh_masuk' => true, 'catatan' => 'Tolong ganti sprei juga.', 'status' => StatusKebersihan::Diminta,
        ]);
        PermintaanKebersihan::create([
            'penghuni_id' => $penghuniLain[2]->id, 'tanggal' => now()->addDays(2)->toDateString(), 'slot' => '10.30–13.00',
            'layanan' => 'Kamar mandi', 'boleh_masuk' => false, 'status' => StatusKebersihan::Diminta,
        ]);
        PermintaanKebersihan::create([
            'penghuni_id' => $rizky->id, 'tanggal' => now()->addDays(1)->toDateString(), 'slot' => '10.30–13.00',
            'layanan' => 'Sapu dan pel, Buang sampah', 'boleh_masuk' => true, 'catatan' => 'Sampah ada di bawah meja.', 'status' => StatusKebersihan::Dijadwalkan, 'petugas_id' => $this->penjaga->id,
        ]);
        PermintaanKebersihan::create([
            'penghuni_id' => $rizky->id, 'tanggal' => now()->subDays(7)->toDateString(), 'slot' => '08.00–10.30',
            'layanan' => 'Ganti sprei, Kamar mandi', 'boleh_masuk' => true, 'status' => StatusKebersihan::Selesai, 'petugas_id' => $this->penjaga->id, 'selesai_pada' => now()->subDays(7)->setTime(10, 5),
        ]);

        $userRizky = $rizky->user;
        foreach ([
            ['Tagihan '.now()->translatedFormat('F Y'), 'Tagihan sewa bulan ini sudah terbit. Jatuh tempo tanggal '.config('renatha.jatuh_tempo_hari').'.', 'tagihan', true],
            ['Laporan diproses', 'Laporan "Lampu kamar mati" sedang diproses. Teknisi dijadwalkan besok pukul 10.00.', 'laporan', false],
            ['Bersih kamar dijadwalkan', 'Permintaan bersih kamar Anda dijadwalkan besok, slot 10.30–13.00.', 'kebersihan', false],
        ] as [$judul, $pesan, $jenis, $dibaca]) {
            Notifikasi::create(['user_id' => $userRizky->id, 'judul' => $judul, 'pesan' => $pesan, 'jenis' => $jenis, 'sudah_dibaca' => $dibaca]);
        }

        // Penyewa baru, login pertama wajib ganti sandi.
        $userBaru = User::create([
            'nama' => 'Yoga Prasetyo', 'no_hp' => '081355219087', 'password' => 'RNL-4821',
            'role' => Role::Penyewa, 'wajib_ganti_sandi' => true,
        ]);
        $penghuniBaru = Penghuni::create(['user_id' => $userBaru->id, 'alamat_asal' => 'Yogyakarta', 'kontak_darurat' => 'Ibu', 'no_darurat' => '081344556677']);
        $sewaBaru = Sewa::create([
            'penghuni_id' => $penghuniBaru->id, 'kamar_id' => $kamar['202']->id, 'tanggal_masuk' => now()->startOfDay(), 'tanggal_berakhir' => now()->startOfDay()->addYear()->subDay(),
            'harga_sewa' => 2000000, 'status' => StatusSewa::Aktif,
        ]);
        $kamar['202']->update(['status' => StatusKamar::Terisi]);
        Tagihan::create([
            'sewa_id' => $sewaBaru->id, 'periode' => now()->format('Y-m'), 'jumlah' => 2000000,
            'jatuh_tempo' => now()->addDays(7)->toDateString(), 'status' => StatusTagihan::BelumBayar,
        ]);
    }

    /** @param  array<string, Kamar>  $kamar */
    private function calonPenghuni(array $kamar, TipeKamar $sizeM, TipeKamar $sizeL): void
    {
        $nominalDp = config('renatha.nominal_dp') ?: 500000;
        $urut = 0;
        $buat = function (string $nama, string $noHp, ?TipeKamar $tipe, StatusCalon $status, int $hariLalu) use (&$urut): CalonPenghuni {
            $urut++;
            $dibuat = now()->subDays($hariLalu);

            return CalonPenghuni::create([
                'kode_daftar' => sprintf('RL-%s-%02d', $dibuat->format('ym'), $urut),
                'nama' => $nama, 'no_hp' => $noHp, 'pekerjaan' => 'Karyawan swasta',
                'tipe_kamar_id' => $tipe?->id, 'rencana_masuk' => now()->addMonth()->startOfMonth(),
                'status' => $status, 'persetujuan_data_pada' => $dibuat, 'created_at' => $dibuat,
            ]);
        };

        // Baru daftar, survei dijadwalkan.
        $c = $buat('Rina Marlina', '081377001122', $sizeM, StatusCalon::Daftar, 1);
        $c->jadwalSurvei()->create(['tanggal' => now()->addDays(2)->toDateString(), 'jam' => '09:00', 'catatan' => 'Saya datang bersama orang tua.', 'status' => StatusSurvei::Dijadwalkan]);
        $c = $buat('Taufik Hidayat', '085733445566', null, StatusCalon::Daftar, 0);
        $c->jadwalSurvei()->create(['tanggal' => now()->addDays(3)->toDateString(), 'jam' => '14:00', 'status' => StatusSurvei::Dijadwalkan]);

        // Survei selesai, belum upload DP.
        $c = $buat('Lia Kartika', '081299887700', $sizeM, StatusCalon::Survei, 6);
        $c->jadwalSurvei()->create(['tanggal' => now()->subDays(4)->toDateString(), 'jam' => '11:00', 'status' => StatusSurvei::Selesai]);

        // DP diupload, menunggu verifikasi manager.
        $c = $buat('Yusuf Maulana', '081355667788', $sizeL, StatusCalon::Dp, 10);
        $c->jadwalSurvei()->create(['tanggal' => now()->subDays(8)->toDateString(), 'jam' => '16:00', 'status' => StatusSurvei::Selesai]);
        $c->pembayaranDp()->create(['jumlah' => $nominalDp, 'tanggal_bayar' => now()->subDay()->toDateString(), 'bukti_transfer' => $this->gambarContoh('dp', 'Bukti DP '.$c->kode_daftar), 'status_verifikasi' => StatusVerifikasiDp::Menunggu]);

        // Antrean daftar tunggu (urut tanggal DP). Kamar 204 kosong → siap ditawarkan ke antrean #1.
        foreach ([
            ['Putri Ayu', '081211122233', $sizeM, 40, 30],
            ['Galih Ramadhan', '081322233344', $sizeL, 35, 21],
            ['Sinta Dewi', '085744455566', null, 25, 12],
        ] as $i => [$nama, $noHp, $tipe, $hariDaftar, $hariDp]) {
            $c = $buat($nama, $noHp, $tipe, StatusCalon::Antre, $hariDaftar);
            $c->jadwalSurvei()->create(['tanggal' => now()->subDays($hariDaftar - 2)->toDateString(), 'jam' => '10:00', 'status' => StatusSurvei::Selesai]);
            $c->pembayaranDp()->create(['jumlah' => $nominalDp, 'tanggal_bayar' => now()->subDays($hariDp)->toDateString(), 'bukti_transfer' => $this->gambarContoh('dp', 'Bukti DP '.$c->kode_daftar), 'status_verifikasi' => StatusVerifikasiDp::Diterima, 'diverifikasi_oleh' => $this->manager->id]);
            DaftarTunggu::create([
                'calon_penghuni_id' => $c->id, 'tanggal_dp' => now()->subDays($hariDp)->toDateString(), 'posisi' => $i + 1,
                'status' => StatusAntrean::Menunggu,
            ]);
        }

        // Batal.
        $buat('Dimas Arya', '087899900011', $sizeL, StatusCalon::Batal, 50);
    }

    private function inventaris(): void
    {
        $barang = [
            ['Gas LPG 3 kg', 'Dapur', 'tabung', 2, 3],
            ['Sabun cuci piring', 'Kebersihan', 'botol', 6, 4],
            ['Pewangi lantai', 'Kebersihan', 'jerigen', 1, 2],
            ['Lampu LED 12W', 'Listrik', 'buah', 8, 4],
            ['Kantong sampah', 'Kebersihan', 'pak', 3, 2],
            ['Galon air minum', 'Dapur', 'galon', 5, 3],
            ['Tisu toilet', 'Kebersihan', 'rol', 14, 10],
        ];

        foreach ($barang as [$nama, $kategori, $satuan, $stok, $minimum]) {
            $item = Barang::create(['nama_barang' => $nama, 'kategori' => $kategori, 'satuan' => $satuan, 'stok' => $stok, 'stok_minimum' => $minimum]);

            TransaksiBarang::create([
                'barang_id' => $item->id, 'jenis' => JenisTransaksi::Masuk, 'jumlah' => $stok + 2,
                'tanggal' => now()->subDays(20)->toDateString(), 'keterangan' => 'Stok awal', 'dicatat_oleh' => $this->penjaga->id,
                'created_at' => now()->subDays(20),
            ]);
            TransaksiBarang::create([
                'barang_id' => $item->id, 'jenis' => JenisTransaksi::Keluar, 'jumlah' => 2,
                'tanggal' => now()->subDays(random_int(0, 6))->toDateString(), 'keterangan' => 'Pemakaian harian', 'dicatat_oleh' => $this->penjaga->id,
            ]);
        }

        Notifikasi::create([
            'user_id' => $this->manager->id, 'judul' => 'Stok menipis',
            'pesan' => 'Gas LPG 3 kg dan Pewangi lantai di bawah stok minimum.', 'jenis' => 'stok',
            'tautan' => route('admin.inventaris.index', absolute: false),
        ]);
    }

    /** Membuat gambar PNG contoh (bukti transfer) di disk privat. */
    private function gambarContoh(string $folder, string $teks): string
    {
        $path = $folder.'/contoh-'.md5($teks.microtime()).'.png';

        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(360, 480);
            imagefill($img, 0, 0, imagecolorallocate($img, 246, 243, 241));
            $warna = imagecolorallocate($img, 156, 74, 51);
            imagefilledrectangle($img, 0, 0, 360, 70, $warna);
            imagestring($img, 5, 20, 26, 'BUKTI TRANSFER (CONTOH)', imagecolorallocate($img, 255, 255, 255));
            imagestring($img, 4, 20, 110, $teks, imagecolorallocate($img, 35, 38, 42));
            imagestring($img, 3, 20, 150, 'Data demo - bukan transaksi asli', imagecolorallocate($img, 94, 98, 102));
            ob_start();
            imagepng($img);
            Storage::disk('local')->put($path, (string) ob_get_clean());
        } else {
            Storage::disk('local')->put($path, '');
        }

        return $path;
    }
}
