# Rancangan Fitur Sistem Kos Renatha Living (Admin + Penyewa)

Ekspor dari dokumen rancangan fitur (8 Des 2026). Beberapa hal sudah diperbarui sesudahnya; kalau berbeda, yang berlaku adalah CLAUDE.md, use case (docs/usecase/Penjelasan_UseCase.md), ERD (docs/erd/), dan layar UI (docs/ui/).

## Ringkasan

Pola fitur diambil dari demo KosManager (kosmanager.com/demo), lalu disesuaikan dengan masalah di proposal capstone (Renatha Living, 12 kamar). Hasilnya: sistem dengan tiga peran (Pemilik, Penjaga Kos, Penyewa) dan beberapa modul. Yang diambil dari demo hanya pola fitur dan alurnya. Nama, tampilan, dan warna dibuat sendiri.

Perbedaan utama dari demo: demo fokus ke sewa dan keuangan untuk banyak kos. Sistem ini fokus ke satu kos, tapi menambahkan inventaris + stok minimum, daftar tunggu (waiting list) dengan DP, dan portal penyewa sesuai permintaan dosen.

## Masalah proposal dan fitur yang menjawabnya

| Rumusan masalah (Bab I.3) | Fitur |
|---|---|
| 1. Stok dicatat di buku lalu dipindah ke Excel | Modul Inventaris: catat barang masuk/keluar langsung di web |
| 2. Stok tercatat beda dengan stok asli, susah tahu kapan restock | Batas stok minimum + notifikasi stok menipis + riwayat mutasi stok |
| 3. Data penghuni lama, aktif, dan calon (DP) tidak terpusat | Modul Penghuni dengan status Calon (DP) / Aktif / Keluar |
| 4. Info kamar kosong lambat tersampaikan | Status kamar real-time + daftar tunggu urut tanggal DP + notifikasi saat kamar kosong |
| 5. Data tersebar di banyak tempat | Satu sistem untuk inventaris, penghuni, kamar, antrian, pembayaran |
| 6. Pemilik harus datang ke kos untuk memantau | Dashboard pemilik bisa dibuka dari mana saja |
| Baru, dari dosen: penyewa ikut memakai sistem | Portal Penyewa (tagihan, upload bukti bayar, lapor kerusakan, dll.) |

## Peran pengguna

| Peran | Tugas utama | Menu |
|---|---|---|
| Pemilik | Memantau dan mengambil keputusan | Semua menu Penjaga + Laporan, verifikasi keuangan, kelola akun |
| Penjaga Kos | Input data harian | Dashboard, Kamar, Penghuni, Daftar Tunggu, Pembayaran, Inventaris, Laporan Kerusakan, Calon Penghuni, Kebersihan |
| Penyewa | Melihat dan melapor | Beranda, Tagihan & Bayar, Riwayat, Kamar Saya, Lapor Kerusakan, Bersih Kamar, Notifikasi, Profil |

Pemilik bisa melakukan semua yang penjaga bisa (generalisasi aktor).

## Halaman sisi admin (Pemilik dan Penjaga)

1. Login: satu halaman login, menu muncul sesuai peran.
2. Dashboard: kartu kamar terisi / kosong / dipesan dari 12 kamar, jumlah antrian, tagihan belum lunas bulan ini, barang stok menipis, grafik pemasukan per bulan, kontrak yang habis dalam 7 hari.
3. Kamar: grid 12 kamar dengan warna status (Terisi, Kosong, Dipesan, Perbaikan), harga, fasilitas, inventaris di kamar.
4. Penghuni: tab Aktif / Calon (DP) / Riwayat. Detail: data diri, kamar, tanggal masuk dan habis, status bayar.
5. Daftar Tunggu: urut otomatis berdasarkan tanggal bayar DP. Tombol "Tawarkan kamar" ke urutan pertama saat ada kamar kosong, lalu "Jadikan penghuni".
6. Pembayaran: tagihan bulanan dibuat otomatis per penghuni, status Lunas / Belum Lunas / Menunggu Verifikasi / Terlambat. Catat bayar tunai, setujui / tolak bukti transfer. Kuitansi bisa dicetak.
7. Inventaris: daftar barang (sabun, tisu, gas, lampu, dll.) dengan stok, satuan, stok minimum. Form Barang Masuk dan Barang Keluar. Penanda jika stok di bawah minimum. Riwayat mutasi.
8. Laporan Kerusakan: keluhan dari penyewa, status Baru / Diproses / Selesai.
9. Laporan (khusus pemilik): filter periode, rekap pembayaran, okupansi, pemakaian stok; export PDF / Excel.

## Halaman portal penyewa

1. Beranda: kamar saya, tanggal kontrak habis, tagihan bulan ini dan statusnya, pengumuman.
2. Tagihan & Bayar: nominal, rekening tujuan, upload foto bukti transfer. Status "Menunggu Verifikasi" sampai disetujui.
3. Riwayat Pembayaran: pembayaran yang sudah diverifikasi dan kuitansinya.
4. Kamar Saya: fasilitas dan barang inventaris di kamar.
5. Lapor Kerusakan: form keluhan + foto, pantau statusnya.
6. Profil: ubah nomor HP, password.

## Alur utama

- Pembayaran (transfer): sistem membuat tagihan bulanan, penyewa upload bukti di portal, status "Menunggu Verifikasi", pengelola cek dan setujui (atau tolak dengan alasan), status "Lunas", kuitansi muncul di riwayat penyewa, pemasukan tercatat di laporan.
- Daftar tunggu: calon penyewa bayar DP, DP diverifikasi, otomatis masuk antrian sesuai tanggal DP. Penghuni keluar, kamar jadi Kosong, sistem memberi notifikasi dan menyorot urutan pertama, penjaga tawarkan kamar, calon dikonfirmasi menjadi Penghuni Aktif dan dibuatkan akun portal.
- Stok: penjaga catat barang keluar, stok berkurang, jika stok <= minimum muncul notifikasi di dashboard (dan email ke pemilik), penjaga catat barang masuk saat restock.

## Yang tidak diambil dari demo

- Multi-kos: proposal hanya satu kos. Rencana cabang baru hanya disebut sebagai pengembangan berikutnya.
- Tombol WhatsApp otomatis: Bab III mengecualikan integrasi platform pesan. Cukup tampilkan nomor HP atau tautan wa.me biasa.
- Akuntansi / pengeluaran lengkap: tidak perlu; cukup catat pembayaran sewa.

## Usulan FR tambahan

FR09 tagihan bulanan otomatis; FR10 penyewa upload bukti bayar; FR11 verifikasi pembayaran; FR12 penyewa melihat tagihan dan riwayat; FR13 lapor kerusakan; FR14 dashboard pemilik.

Lima modul: Inventaris, Penghuni & Kamar, Daftar Tunggu, Pembayaran, Dashboard & Laporan. Portal Penyewa adalah antarmuka untuk peran ketiga.
