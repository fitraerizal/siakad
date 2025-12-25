<?php
/**
 * Presensi Configuration
 * Pengaturan waktu presensi untuk guru/staf
 */

return [
    // Waktu presensi masuk
    'masuk' => [
        'mulai' => '06:30:00',      // Waktu mulai presensi masuk
        'selesai' => '09:00:00',    // Waktu selesai presensi masuk (diupdate dari 08:00:00)
        'batas_tepat_waktu' => '07:00:00',  // Batas waktu untuk dianggap tepat waktu
    ],
    
    // Waktu presensi pulang
    'pulang' => [
        'mulai' => '11:00:00',      // Waktu mulai presensi pulang
        'selesai' => '14:00:00',    // Waktu selesai presensi pulang
    ],
    
    // Rentang waktu presensi (overall)
    'rentang_waktu' => [
        'mulai' => '06:30:00',      // Waktu mulai presensi (masuk)
        'selesai' => '14:00:00',    // Waktu selesai presensi (pulang)
    ],
    
    // Status presensi
    'status' => [
        'masuk' => [
            'hadir' => 'hadir',
            'terlambat' => 'terlambat',
            'tidak_hadir' => 'tidak_hadir',
        ],
        'pulang' => [
            'hadir' => 'hadir',
            'tidak_hadir' => 'tidak_hadir',
        ],
    ],
    
    // Pesan status berdasarkan waktu
    'pesan' => [
        'belum_mulai' => 'Waktu absensi masuk belum dimulai. Waktu presensi: {rentang_waktu}',
        'masuk_berakhir' => 'Waktu presensi masuk sudah berakhir',
        'pulang_berakhir' => 'Waktu presensi pulang sudah berakhir',
    ],
];

