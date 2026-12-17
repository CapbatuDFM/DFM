<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Tagihan sewa bulanan (jalankan `php artisan schedule:work` atau cron `schedule:run`).
*/
Schedule::command('tagihan:generate')->monthlyOn(1, '00:05')->timezone('Asia/Jakarta');
Schedule::command('tagihan:tandai-terlambat')->dailyAt('00:10')->timezone('Asia/Jakarta');

/*
| Backup database harian (spatie/laravel-backup, retensi 7 hari). Lihat docs/backup.md.
*/
Schedule::command('backup:clean')->dailyAt('01:00')->timezone('Asia/Jakarta');
Schedule::command('backup:run --only-db')->dailyAt('01:00')->timezone('Asia/Jakarta');
