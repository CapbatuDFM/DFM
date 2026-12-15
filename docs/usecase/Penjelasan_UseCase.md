# Use Case Diagram Sistem Informasi Manajemen Kos Renatha Living

**Diagram utama: `UseCase_Renatha_Living.png` / `.svg`**. Satu diagram dan satu batas sistem untuk semua aktor. Login ada di tengah, dan use case setiap aktor mengelilinginya: Penyewa di kiri, Penjaga di kanan, Pemilik di bawah, Calon Penghuni di atas.

Sebagai pelengkap, misalnya kalau perlu diperbesar di laporan, ada juga potongan per aktor: `UC1_Calon_Penghuni`, `UC2_Penyewa`, `UC3_Penjaga`, `UC4_Pemilik`.

## Aturan relasi yang dipakai

- **«include»**: perilaku yang **selalu** dijalankan oleh use case dasar. Panah putus-putus dari use case **dasar** ke use case yang di-include.
- **«extend»**: perilaku **opsional atau bersyarat** yang menambah use case dasar hanya pada kondisi tertentu. Panah putus-putus dari use case **tambahan** ke use case **dasar**.
- **Login**: sesuai arahan dosen pembimbing, setiap use case milik Penyewa, Penjaga, dan Pemilik **«include» Login**, karena menu-menu tersebut hanya bisa diakses setelah login. Use case Calon Penghuni tidak include Login karena halaman publik.
- Use case tambahan (yang di-extend atau di-include oleh use case lain, misalnya Unggah Bukti Pembayaran) tidak ditarik ke Login lagi, karena sudah berada di dalam use case dasarnya yang meng-include Login.
- Ganti Kata Sandi dan Lupa Kata Sandi adalah «extend» dari Login.
- **Generalisasi aktor** (panah segitiga kosong): Pemilik adalah turunan Penjaga, jadi Pemilik bisa melakukan semua use case Penjaga ditambah use case khusus Pemilik.

## Aktor

| Aktor | Keterangan |
|---|---|
| Calon Penghuni | Publik tanpa akun. Mengakses landing page. |
| Penyewa | Penghuni aktif, memakai portal penyewa di HP. |
| Penjaga | Pengelola harian kos. |
| Pemilik | Mewarisi semua hak Penjaga, ditambah verifikasi keuangan dan laporan. |

## Daftar use case

| No | Use case | Aktor | Deskripsi singkat |
|---|---|---|---|
| UC01 | Login | (di-include semua use case Penyewa, Penjaga, Pemilik) | Masuk dengan username (No. HP / email) dan sandi. |
| UC02 | Ganti Kata Sandi | (extend Login) | Mengganti sandi dari menu profil, atau wajib saat login pertama. |
| UC03 | Lupa Kata Sandi | (extend Login) | Pemilik reset lewat email; Penyewa/Penjaga diarahkan minta reset ke atasannya. |
| UC04 | Lihat Info Kamar & Fasilitas | Calon Penghuni | Melihat tipe kamar Size M/L, harga, fasilitas, ketersediaan. |
| UC05 | Daftar & Jadwalkan Survei | Calon Penghuni | Mengisi data diri dan memilih jadwal survei. |
| UC06 | Cek Status Pendaftaran | Calon Penghuni | Melihat status survei, DP, dan posisi antrian. |
| UC07 | Unggah Bukti DP | (extend UC06) | Upload bukti transfer DP. |
| UC08 | Lihat Tagihan | Penyewa | Melihat tagihan sewa bulan berjalan. |
| UC09 | Unggah Bukti Pembayaran | (extend UC08) | Upload bukti transfer sewa. |
| UC10 | Lihat Riwayat Pembayaran | Penyewa | Daftar pembayaran sebelumnya. |
| UC11 | Unduh Kuitansi | (extend UC10) | Mengunduh kuitansi pembayaran. |
| UC12 | Lihat Info Kamar & Inventaris | Penyewa | Data kamar, kontrak, dan barang di kamar. |
| UC13 | Lapor Kerusakan | Penyewa | Membuat laporan kerusakan/keluhan. |
| UC14 | Lampirkan Foto Kerusakan | (extend UC13) | Menambah foto pada laporan. |
| UC15 | Lihat Status Laporan | Penyewa | Memantau status Baru / Diproses / Selesai. |
| UC16 | Ajukan Bersih Kamar | Penyewa | Meminta layanan bersih kamar. |
| UC17 | Validasi Jam Layanan (08.00-13.00) | (include UC16) | Sistem memastikan waktu yang diminta di jam layanan. |
| UC18 | Lihat Notifikasi | Penyewa | Pengingat tagihan, status verifikasi, status laporan. |
| UC19 | Lihat Dashboard | Penjaga | Ringkasan okupansi, antrian, tagihan, stok, keluhan. |
| UC20 | Kelola Status Kamar | Penjaga | Ubah status kamar: terisi, kosong, ditawarkan, perbaikan. |
| UC21 | Kelola Data Penghuni | Penjaga | Melihat dan mengubah data penghuni. |
| UC22 | Catat Penghuni Keluar | (extend UC21) | Mencatat penghuni yang keluar, kamar jadi kosong. |
| UC23 | Tambah Penghuni | Penjaga | Mendaftarkan penghuni baru (dari antrian #1). |
| UC24 | Buat Akun Portal Penyewa | (include UC23) | Membuat akun: username No. HP, sandi awal sekali tampil. |
| UC25 | Reset Sandi Penyewa | Penjaga | Mengatur ulang sandi penyewa yang lupa. |
| UC26 | Konfirmasi Survei Calon Penghuni | Penjaga | Menandai survei selesai. |
| UC27 | Kelola Daftar Tunggu | Penjaga | Melihat antrian berurut tanggal DP. |
| UC28 | Tawarkan Kamar Kosong | (extend UC27) | Menawarkan kamar ke antrian #1. |
| UC29 | Kelola Inventaris | Penjaga | Melihat stok barang operasional dan stok minimum. |
| UC30 | Catat Barang Masuk | (extend UC29) | Menambah stok. |
| UC31 | Catat Barang Keluar | (extend UC29) | Mengurangi stok. |
| UC32 | Kirim Peringatan Stok Minimum | (extend UC31) | Notifikasi ke pemilik saat stok di bawah minimum. |
| UC33 | Proses Permintaan Bersih Kamar | Penjaga | Menjadwalkan dan menyelesaikan bersih kamar. |
| UC34 | Tindak Lanjuti Laporan Kerusakan | Penjaga | Mengubah status laporan kerusakan. |
| UC35 | Verifikasi DP Calon Penghuni | Pemilik | Menyetujui bukti DP. |
| UC36 | Masukkan ke Daftar Tunggu | (include UC35) | Calon otomatis masuk antrian sesuai tanggal DP. |
| UC37 | Kelola Tagihan Sewa | Pemilik | Melihat tagihan per bulan per penghuni. |
| UC38 | Catat Pembayaran Tunai | (extend UC37) | Mencatat pembayaran tunai. |
| UC39 | Kirim Pengingat Tagihan | (extend UC37) | Mengirim pengingat ke penyewa yang belum bayar. |
| UC40 | Verifikasi Pembayaran Sewa | Pemilik | Setujui/tolak bukti transfer sewa. |
| UC41 | Cetak Kuitansi | (extend UC40) | Mencetak kuitansi pembayaran. |
| UC42 | Lihat Laporan | Pemilik | Rekap pembayaran, okupansi, pemakaian stok per periode. |
| UC43 | Export Laporan (PDF/Excel) | (extend UC42) | Mengekspor laporan. |
| UC44 | Reset Sandi Penjaga | Pemilik | Mengatur ulang sandi akun penjaga. |

## Alasan tiap «include»

| Relasi | Alasan |
|---|---|
| Semua use case Penyewa, Penjaga, dan Pemilik «include» Login | Menu-menu tersebut **selalu** butuh pengguna sudah login; sistem mengecek sesi lebih dulu. |
| Ajukan Bersih Kamar «include» Validasi Jam Layanan | Setiap permintaan **selalu** dicek apakah di jam 08.00-13.00; tanpa cek ini permintaan tidak bisa disimpan. |
| Tambah Penghuni «include» Buat Akun Portal Penyewa | Setiap penghuni baru **selalu** dibuatkan akun portal (username No. HP, sandi awal wajib diganti). |
| Proses Permintaan Bersih Kamar «include» Catat Barang Keluar | Setiap bersih kamar yang selesai **selalu** memakai perlengkapan, dan sistem otomatis mencatat stok keluar. |
| Verifikasi DP Calon Penghuni «include» Masukkan ke Daftar Tunggu | Setiap DP yang disetujui **selalu** membuat calon masuk antrian, diurutkan berdasarkan tanggal DP. |

## Alasan tiap «extend» (kondisi)

| Relasi | Kondisi berjalan |
|---|---|
| Ganti Kata Sandi «extend» Login | Hanya saat login pertama (masih memakai sandi awal). |
| Lupa Kata Sandi «extend» Login | Hanya jika pengguna lupa sandi. |
| Unggah Bukti DP «extend» Cek Status Pendaftaran | Hanya setelah survei selesai dan calon ingin membayar DP. |
| Unggah Bukti Pembayaran «extend» Lihat Tagihan | Hanya jika tagihan belum lunas dan dibayar transfer. |
| Unduh Kuitansi «extend» Lihat Riwayat Pembayaran | Hanya untuk pembayaran yang sudah lunas, dan jika penyewa memilih mengunduh. |
| Lampirkan Foto Kerusakan «extend» Lapor Kerusakan | Opsional, jika penyewa punya foto. |
| Catat Penghuni Keluar «extend» Kelola Data Penghuni | Hanya saat kontrak berakhir / penghuni pindah. |
| Tawarkan Kamar Kosong «extend» Kelola Daftar Tunggu | Hanya jika ada kamar kosong. |
| Catat Barang Masuk «extend» Kelola Inventaris | Hanya saat ada pembelian / barang datang. |
| Catat Barang Keluar «extend» Kelola Inventaris | Hanya saat barang dipakai. |
| Kirim Peringatan Stok Minimum «extend» Catat Barang Keluar | Hanya jika stok setelah keluar ≤ stok minimum. |
| Catat Pembayaran Tunai «extend» Kelola Tagihan Sewa | Hanya jika penyewa membayar tunai. |
| Kirim Pengingat Tagihan «extend» Kelola Tagihan Sewa | Hanya untuk penyewa yang belum bayar. |
| Cetak Kuitansi «extend» Verifikasi Pembayaran Sewa | Hanya jika pembayaran disetujui dan kuitansi ingin dicetak. |
| Export Laporan «extend» Lihat Laporan | Opsional, jika pemilik ingin file PDF/Excel. |
