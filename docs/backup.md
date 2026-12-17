# Backup database Renatha Living

Backup memakai paket `spatie/laravel-backup`. Yang dibackup **hanya database** (tanpa file upload). Hasilnya berupa file `.zip` berisi dump SQL, disimpan di disk `local`:

```
storage/app/private/renatha-living/2026-12-16-01-00-00.zip
  └── db-dumps/mysql-renatha_living.sql
```

Backup disimpan **7 hari**. Backup yang lebih lama dihapus oleh `backup:clean`, tapi backup terbaru tidak pernah ikut terhapus.

## Pengaturan `.env`

```
DB_DUMP_BINARY_PATH=C:/xampp/mysql/bin   # folder mysqldump (wajib di XAMPP Windows)
BACKUP_MAIL_TO=                           # opsional: email penerima kalau backup gagal
```

Setelah `.env` diubah, jalankan `php artisan config:clear`.

## Menjalankan manual

```bash
php artisan backup:run --only-db   # buat backup sekarang
php artisan backup:list            # lihat daftar dan status backup
php artisan backup:clean           # hapus backup yang lebih dari 7 hari
```

## Jadwal otomatis

Di `routes/console.php`, `backup:clean` dan `backup:run --only-db` dijadwalkan setiap hari jam **01.00 WIB**. Jadwal hanya berjalan kalau scheduler Laravel aktif:

- **Saat pengembangan:** biarkan `php artisan schedule:work` berjalan di terminal.
- **Windows/XAMPP (Task Scheduler):** buat task yang berulang **setiap 1 menit** dengan:
  - Program: `C:\xampp\php\php.exe`
  - Argumen: `artisan schedule:run`
  - Start in: `C:\xampp\htdocs\capstone\DFM`
- **Server Linux (cron):** `* * * * * cd /path/ke/proyek && php artisan schedule:run >> /dev/null 2>&1`

Pastikan MySQL XAMPP menyala pada jam backup.

## Restore

1. Ekstrak file `.zip` yang ingin dipulihkan, lalu ambil `db-dumps/mysql-renatha_living.sql`.
2. Import ke MySQL (contoh XAMPP Windows, port sesuai `DB_PORT` di `.env`):

   ```bat
   C:\xampp\mysql\bin\mysql.exe -u root -P 3308 renatha_living < mysql-renatha_living.sql
   ```

   Lewat phpMyAdmin juga bisa: pilih database `renatha_living` → **Import** → pilih file `.sql`.
3. Jalankan `php artisan optimize:clear`.

Catatan:
- Import akan **menimpa** tabel yang ada. Kalau ragu, buat backup dulu (`php artisan backup:run --only-db`) sebelum restore.
- NIK penghuni tersimpan terenkripsi dengan `APP_KEY`. Restore harus memakai **`APP_KEY` yang sama**. Kalau `APP_KEY` berbeda, NIK tidak bisa dibaca. Simpan salinan `APP_KEY` di tempat yang aman, terpisah dari file backup.
- Folder backup ada di `storage/app/private` dan tidak ikut ke git. Untuk keamanan, salin backup secara berkala ke media lain (mis. flashdisk atau drive cloud).
