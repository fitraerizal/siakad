<?php
/**
 * API Configuration
 * Konfigurasi API keys untuk integrasi dengan aplikasi eksternal
 */

return [
    // WhatsApp API Configuration
    'whatsapp' => [
        'enabled' => false,
        'provider' => '', // 'wablas', 'fonnte', 'wagate', 'other'
        'api_key' => '',
        'api_url' => '',
        'sender_number' => '',
        'template_id' => '', // Template ID untuk notifikasi absensi
    ],
    
    // SMS API Configuration (alternatif jika WhatsApp tidak tersedia)
    'sms' => [
        'enabled' => false,
        'provider' => '', // 'zenziva', 'rajasms', 'other'
        'api_key' => '',
        'api_secret' => '',
        'api_url' => '',
        'sender_id' => '',
    ],
    
    // Absensi API Configuration (jika menggunakan sistem absensi eksternal)
    'absensi' => [
        'enabled' => false,
        'provider' => '', // 'fingerprint', 'rfid', 'face_recognition', 'other'
        'api_key' => '',
        'api_url' => '',
        'device_id' => '',
    ],
    
    // Notification Settings
    'notification' => [
        'auto_send' => true, // Otomatis kirim notifikasi saat absensi alpa
        'send_time' => '08:00', // Waktu pengiriman notifikasi (format: HH:mm)
        'delay_minutes' => 15, // Delay dalam menit setelah absensi ditutup
        'retry_attempts' => 3, // Jumlah percobaan ulang jika gagal
    ],
];

