<?php
/**
 * Application Configuration
 */

return [
    'name' => 'SIAKAD',
    'version' => '1.0.0',
    'description' => 'Sistem Informasi Akademik',
    
    // Timezone
    'timezone' => 'Asia/Jakarta',
    
    // Locale
    'locale' => 'id_ID',
    'charset' => 'UTF-8',
    
    // Base URL
    // Untuk testing di mobile, set IP address atau domain di sini
    // Contoh: '10.114.138.33' atau 'http://10.114.138.33/siakad'
    // Jika kosong atau null, akan menggunakan auto-detect dari HTTP_HOST
    'base_url' => 'https://localhost/siakad',
    
    // Default controller
    'default_controller' => 'Home',
    'default_method' => 'index',
    
    // Error pages
    'error_404' => 'errors/404',
    'error_500' => 'errors/500',
    
    // Pagination
    'per_page' => 10,
    
    // Date format
    'date_format' => 'd/m/Y',
    'datetime_format' => 'd/m/Y H:i:s',
    'time_format' => 'H:i:s',
];

