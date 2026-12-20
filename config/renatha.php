<?php

/**
 * Data kos Renatha Living yang belum dikonfirmasi manager.
 *
 * Nilai default sengaja berupa placeholder dalam kurung siku supaya terlihat jelas
 * di layar. Isi nilai sebenarnya lewat .env sebelum dipakai (mis. untuk uji SUS).
 */
return [
    'nama' => env('RENATHA_NAMA', 'Renatha Living'),
    'kota' => env('RENATHA_KOTA', 'Bandung'),
    'alamat' => env('RENATHA_ALAMAT', 'Jl. Baturaden III No.19, Mekarjaya, Kec. Rancasari, Kota Bandung, Jawa Barat 40292'),
    'nama_manager' => env('RENATHA_NAMA_MANAGER', '[NAMA MANAGER]'),
    /** Nomor WhatsApp Renatha Living, ditampilkan apa adanya di landing page. */
    'no_wa' => env('RENATHA_NO_WA', '+62 822-4648-1117'),

    'bank' => [
        'nama' => env('RENATHA_BANK', '[BANK]'),
        'no_rekening' => env('RENATHA_NO_REKENING', '[NO. REKENING]'),
        'atas_nama' => env('RENATHA_ATAS_NAMA', '[ATAS NAMA]'),
    ],

    /** Nominal DP dalam rupiah. 0 = belum ditentukan (tampil sebagai [NOMINAL DP]). */
    'nominal_dp' => (int) env('RENATHA_NOMINAL_DP', 0),

    /** Jam survei yang bisa dipilih calon penghuni, dipisah koma, mis. "10.00,13.00,16.00". Slot terakhir 16.00 supaya selesai sebelum 17.00. */
    'jam_survei' => array_values(array_filter(array_map('trim', explode(',', (string) env('RENATHA_JAM_SURVEI', '08.00,09.00,10.00,11.00,12.00,13.00,14.00,15.00,16.00'))))),

    /** Rentang jam survei yang ditampilkan di landing page. */
    'rentang_survei' => env('RENATHA_RENTANG_SURVEI', '08.00–17.00'),

    /** Tanggal jatuh tempo tagihan bulanan (tanggal dalam bulan). */
    'jatuh_tempo_hari' => (int) env('RENATHA_JATUH_TEMPO_HARI', 10),

    /** Layanan bersih kamar. */
    'kebersihan' => [
        'jam_mulai' => '08:00',
        'jam_selesai' => '13:00',
        'slot' => ['08.00–10.30', '10.30–13.00'],
    ],
];
