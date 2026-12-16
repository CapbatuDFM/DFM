@AGENTS.md

> Catatan lingkungan: PHP XAMPP (`C:/xampp/php`, PHP 8.5, ekstensi gd + zip sudah aktif) dan MySQL XAMPP, database `renatha_living`. Test tetap memakai SQLite in-memory (phpunit.xml). Placeholder data kos dibaca dari `config/renatha.php` / `.env` (`RENATHA_*`).

> **Keputusan pengguna (15 Des 2026): peran "Pemilik" diganti "Manager"** di seluruh kode dan UI (role `manager`, gate `manager`, akun `manager@renatha.id`). Di dokumen kit (`docs/`) dan di bawah ini, baca "Pemilik" sebagai Manager.

# CLAUDE.md — Sistem Informasi Manajemen Kos Renatha Living

Proyek capstone (Sistem Informasi, Telkom University, tim 3 orang). Kasus: **Renatha Living**, kos 12 kamar di Bandung. Bahasa UI: **Bahasa Indonesia**. Pengguna proyek ini menulis dalam Bahasa Indonesia; jawab dalam Bahasa Indonesia.

Semua bahan desain sudah ada di folder `docs/`. **Jangan minta pengguna menjelaskan ulang atau membuat ulang desain UI.** Baca file di `docs/` dulu sebelum bertanya.

## Stack

- Laravel (MVC, Eloquent, Blade), Tailwind CSS, MySQL. Pakai versi Laravel stabil terbaru dan Vite.
- Auth: Laravel bawaan (session). Satu tabel `users` dengan kolom `role` (`pemilik` / `penjaga` / `penyewa`) + middleware role.
- Upload file (bukti transfer, foto kerusakan, foto KTP): `storage/app/public` + `php artisan storage:link`.
- Export laporan PDF/Excel: mis. `barryvdh/laravel-dompdf` dan `maatwebsite/excel`.
- Tanpa integrasi WhatsApp/SMS gateway (di luar scope). Cukup tautan `https://wa.me/...` biasa. Notifikasi = di dalam sistem (+ email opsional).

## Peran dan hak akses

| Peran | Akses | Layout |
|---|---|---|
| Calon Penghuni | Publik, tanpa akun: landing page, daftar & jadwal survei, cek status dengan kode pendaftaran, upload bukti DP | Desktop, `docs/ui/1-calon-penghuni/` |
| Penyewa | Portal penyewa (mobile-first): beranda, tagihan, upload bukti, status bayar, riwayat, kuitansi, kamar saya, lapor kerusakan, status laporan, bersih kamar, notifikasi, profil | Mobile 390 px, `docs/ui/5-penyewa/` |
| Penjaga | Panel pengelola: dashboard, kamar, penghuni, tambah penghuni, daftar tunggu, pembayaran, inventaris, laporan kerusakan, kebersihan, calon penghuni | Desktop 1440 px, `docs/ui/4-penjaga/` |
| Pemilik | Semua yang Penjaga bisa (generalisasi aktor) + verifikasi DP, verifikasi pembayaran sewa, catat pembayaran tunai/pelunasan, kirim pengingat tagihan, laporan + export, reset sandi penjaga | Desktop 1440 px, `docs/ui/3-pemilik/` |

Daftar use case lengkap (UC01–UC44) dan relasinya: `docs/usecase/Penjelasan_UseCase.md`. Itu acuan utama hak akses.

Keputusan yang sudah dikonfirmasi pengguna:
- **Penjaga** yang membuat akun penyewa baru lewat form **Tambah penghuni** (username = No. HP, sandi awal tampil sekali, `wajib_ganti_sandi = true`), lalu mengirim info login ke penyewa lewat WA (manual, tautan wa.me).
- **Pemilik** yang mencatat pelunasan dan memberi tahu penjaga.
- Login pertama penyewa wajib ganti sandi. Lupa sandi: pemilik reset lewat email; penyewa/penjaga minta reset ke atasannya (penjaga reset sandi penyewa, pemilik reset sandi penjaga).
- Layar Penjaga identik dengan layar Pemilik kecuali: menu **Laporan** tidak ada, dan profil "PJ · Penjaga Kos · Input harian". Tombol aksi khusus pemilik (verifikasi DP, setujui/tolak bayar, catat pelunasan) disembunyikan/dinonaktifkan untuk penjaga sesuai use case. Kalau ragu soal hak akses satu tombol, tanya pengguna.

## Data kos (untuk seeder)

- 12 kamar: **101–106 lantai 1**, **201–206 lantai 2** (digit pertama = lantai). Dikonfirmasi pengguna.
- Tipe kamar:
  - **Size M**: 3×4 m, **Rp2.000.000/bulan** (8 kamar)
  - **Size L**: 4,5×5 m, **Rp2.500.000/bulan** (4 kamar: **101, 102, 201, 202** — dikonfirmasi pengguna)
- Fasilitas kamar (semua): pintu keycard, kamar mandi dalam + wastafel + water heater, kasur, lemari, meja, kursi, laci, tirai premium, AC, Smart TV, Wi-Fi cepat.
- Fasilitas bersama: CCTV, penjaga 24 jam, resepsionis, mushola (di dalam lobby), dapur & ruang makan bersama, garasi mobil, parkir motor luas.
- Status kamar (sesuai UI dan use case): `kosong` / `terisi` / `ditawarkan` (sedang ditawarkan ke antrean nomor 1) / `perbaikan`. ERD hanya menulis kosong/terisi/perbaikan; tambahkan `ditawarkan`.
- Placeholder di desain yang belum diketahui, jadikan config/`.env`, jangan dikarang: `[KOTA]` (kemungkinan Bandung), `[ALAMAT KOS]`, `[BANK]` + rekening, `[NAMA PEMILIK]`, `[NOMINAL DP]`, `[JAM SURVEI]`.

## Aturan bisnis penting

- **Daftar tunggu** diurutkan berdasarkan **tanggal DP** (DP yang sudah diverifikasi), bukan tanggal daftar. Saat kamar kosong, sistem menyorot antrean #1 → penjaga "Tawarkan kamar" → calon diterima → "Jadikan penghuni" (Tambah penghuni, sekaligus buat akun portal).
- Alur calon penghuni: daftar (isi data) → pilih jadwal survei → dapat **kode pendaftaran** (format mis. `RL-2612-07`) → survei dikonfirmasi penjaga → upload bukti DP → DP diperiksa pemilik → masuk daftar tunggu.
- **Tagihan** dibuat per bulan per sewa aktif (`periode` = `YYYY-MM`). Status tagihan: `belum_bayar` / `menunggu` / `lunas` / `terlambat`. Pembayaran: `menunggu` / `disetujui` / `ditolak` (+ `alasan_tolak`). `no_kuitansi` diisi saat disetujui. Sediakan command terjadwal (scheduler) untuk generate tagihan bulanan dan tandai terlambat.
- **Bersih kamar**: jam layanan hanya **08.00–13.00**. Slot: `08.00–10.30` dan `10.30–13.00`. Validasi wajib di server (use case include "Validasi Jam Layanan"). Status: `diminta` / `dijadwalkan` / `selesai`. Pemakaian barang bisa dicatat sebagai transaksi barang keluar yang terhubung ke permintaan.
- **Inventaris**: barang masuk/keluar mengubah stok. Jika stok ≤ `stok_minimum` → notifikasi ke pemilik (di dashboard + tabel `notifikasi`, email opsional).
- **Laporan kerusakan**: status `baru` / `diproses` / `selesai`, foto opsional.
- Data pribadi (UU PDP): ambil field seperlunya, akses berbasis peran.

## Database

- Sumber skema: **`docs/erd/ERD-Renatha-Living.dbml`** (17 tabel). Buat migration, model Eloquent, dan relasi persis dari file ini (nama tabel & kolom Bahasa Indonesia, jangan diterjemahkan). Gambar: `docs/erd/ERD-Renatha-Living.png`.
- Tambahkan `timestamps()` standar Laravel di semua tabel; foreign key sesuai blok `Ref:` di DBML.
- Kolom status bertipe `varchar` di DBML boleh dijadikan PHP enum / konstanta model.
- Kalau butuh kolom/tabel baru, beri tahu pengguna dan sebutkan bahwa ERD di dokumen capstone ikut perlu diperbarui.
- Seeder: tipe kamar, 12 kamar, 1 akun pemilik, 1 akun penjaga, beberapa penyewa/calon/barang contoh.

## UI — implementasikan persis dari desain

Desain final ada di **`docs/ui/`** sebagai HTML statis per layar (hasil ekspor prototipe, inline style). Tugasmu: **konversi ke Blade + Tailwind dengan tampilan sama persis** (layout, jarak, warna, teks, ikon SVG). Jangan mendesain ulang.

- Buat layout Blade bersama: `layouts/public` (calon penghuni), `layouts/admin` (sidebar charcoal, dipakai pemilik & penjaga, menu sesuai role), `layouts/penyewa` (mobile, bottom nav). Ambil komponen berulang (kartu, badge status, tabel, tombol, input) jadi Blade components.
- Lebar desain: admin 1440 px, publik/login 1280 px, penyewa 390 px. Implementasi harus responsif, tapi pada lebar itu harus terlihat seperti desain.
- Gambar logo di HTML ditanam sebagai base64; gunakan file di `docs/assets/` (salin ke `public/images/`):
  - `logo-full.png` (logo lengkap, latar terang), `logo-full-white.png` (latar gelap), `logo-mark.png` (ikon dua pintu, sidebar/kecil), `logo-original.png` (logo asli dari pemilik).
- Ikon: SVG inline bergaya Lucide (stroke 2) seperti di HTML. **Tanpa emoji di UI.**
- Font: **Plus Jakarta Sans** (teks) dan **Manrope** (judul h1–h3), dari Google Fonts.

Token warna (masukkan ke `tailwind.config` / `@theme`):

| Token | Hex | Pakai untuk |
|---|---|---|
| charcoal | `#33373B` | sidebar, tombol gelap |
| ink | `#23262A` | teks utama |
| muted | `#5E6266` | teks sekunder |
| terracotta | `#9C4A33` (hover `#7E3A27`) | aksen utama, link, tombol primer, focus ring |
| lamp | `#F0924A` | aksen oranye, badge/notifikasi |
| surface | `#F6F3F1`, `#F3F3F2`, `#EFEFEF` | latar abu muda / kartu |
| line | `#E1E3E5`, `#D6D8DA`, `#E4E5E6` | border |
| success | teks `#24633A`, latar `#E1EFE3` | **hijau hanya untuk Lunas / berhasil** |
| warning | teks `#7A4B00`, latar `#FEF3D6` | menunggu |
| danger | teks `#B42318`, latar `#FCE0DE` | ditolak / terlambat / stok menipis |

### Peta layar → halaman

| File desain | Halaman |
|---|---|
| `1-calon-penghuni/01-landing-page.html` | `/` landing (info kamar M/L, fasilitas, ketersediaan) |
| `1-calon-penghuni/02..04-daftar-*.html` | `/daftar` 3 langkah: isi data → pilih jadwal survei → kode pendaftaran |
| `1-calon-penghuni/05..07-cek-status-*.html` | `/cek-status`: upload DP → DP diperiksa → masuk daftar tunggu |
| `2-login/01-login.html` | `/login` pemilik & penjaga |
| `3-pemilik/01..11` | `/admin/...`: dashboard, kamar, penghuni, tambah penghuni, daftar tunggu, pembayaran, inventaris, laporan kerusakan, kebersihan, calon penghuni, laporan |
| `4-penjaga/01..10` | sama dengan pemilik tanpa Laporan (pakai view yang sama, beda menu/aksi per role) |
| `5-penyewa/01-login.html`, `02-lupasandi`, `03-gantisandi` | login penyewa (mobile), lupa sandi, ganti sandi wajib |
| `5-penyewa/04..15` | `/penyewa/...`: beranda, tagihan, upload bukti, status bayar, riwayat, kuitansi, kamar, lapor, status keluhan, profil, notifikasi, kebersihan |

Data di HTML desain adalah data contoh; ganti dengan data dari database.

## Dokumen pendukung di `docs/`

- `docs/usecase/Penjelasan_UseCase.md` + PNG: aktor, 44 use case, include/extend. **Acuan fitur dan hak akses.**
- `docs/erd/`: DBML (sumber skema) + PNG.
- `docs/bpmn/`: BPMN As-Is dan To-Be untuk Stok dan Daftar Tunggu (alur yang harus didukung sistem).
- `docs/rancangan-fitur.md`: rancangan fitur awal, masalah proposal → fitur, alur utama.
- `docs/proposal/proposal.pdf` + `proposal.md` (ekstrak teks): latar belakang, rumusan masalah, metode. Catatan: batasan di Bab III.2 proposal (pembayaran di luar scope, penghuni tanpa akses) **sudah tidak berlaku**; dosen meminta peran Penyewa dan pembayaran masuk scope.

## Urutan pengerjaan (Iterative & Incremental)

Kerjakan per increment, masing-masing bisa didemokan ke pemilik & penjaga. Tanyakan pengguna sebelum pindah increment.

0. **Fondasi**: project Laravel, Tailwind + token warna + font, migration semua tabel dari DBML, seeder, auth + middleware role, tiga layout Blade, login (admin & penyewa), ganti sandi wajib.
1. **Inventaris** (prioritas proposal, RQ1–2): daftar barang, barang masuk/keluar, riwayat mutasi, peringatan stok minimum, notifikasi.
2. **Kamar & Penghuni**: status kamar, data penghuni (aktif/riwayat), tambah penghuni + buat akun portal, catat penghuni keluar, reset sandi.
3. **Calon Penghuni & Daftar Tunggu**: landing page, pendaftaran + jadwal survei + kode, cek status, upload & verifikasi DP, antrean urut tanggal DP, tawarkan kamar, jadikan penghuni.
4. **Pembayaran**: generate tagihan bulanan (scheduler), upload bukti (penyewa), verifikasi setujui/tolak, bayar tunai/pelunasan, kuitansi (PDF), pengingat tagihan.
5. **Portal Penyewa** lengkap: beranda, kamar saya, lapor kerusakan + foto, status laporan, bersih kamar (validasi 08.00–13.00), notifikasi, profil. Sisi admin: laporan kerusakan & kebersihan.
6. **Dashboard & Laporan**: kartu ringkasan dan grafik dashboard, laporan pembayaran/okupansi/stok per periode, export PDF/Excel.

## Konvensi

- Nama route, controller, dan model mengikuti istilah domain Indonesia (`Kamar`, `Penghuni`, `Tagihan`, `DaftarTunggu`, ...).
- Validasi pakai Form Request. Otorisasi pakai Policy/Gate per role.
- Format uang Rupiah `Rp2.000.000`, tanggal Indonesia (`8 Desember 2026`), zona waktu `Asia/Jakarta`.
- Tulis feature test (PHPUnit/Pest) untuk aturan bisnis: urutan antrean DP, validasi jam bersih kamar, stok minimum, alur verifikasi pembayaran.
