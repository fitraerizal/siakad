<?php
/**
 * Config Class
 * Menangani loading dan akses konfigurasi
 */

class Config
{
    private static $config = [];
    
    /**
     * Load semua file konfigurasi
     */
    public static function load()
    {
        $configPath = APP . DS . 'Config';
        
        if (is_dir($configPath)) {
            $files = glob($configPath . DS . '*.php');
            
            foreach ($files as $file) {
                $key = basename($file, '.php');
                self::$config[$key] = require $file;
            }
        }
    }
    
    /**
     * Get config value
     * @param string $key Key config (format: 'file.key' atau 'file.key.nested')
     * @param mixed $default Default value jika tidak ditemukan
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        $keys = explode('.', $key);
        $value = self::$config;
        
        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                return $default;
            }
        }
        
        return $value;
    }
    
    /**
     * Set config value
     * @param string $key Key config
     * @param mixed $value Value
     */
    public static function set($key, $value)
    {
        $keys = explode('.', $key);
        $config = &self::$config;
        
        foreach ($keys as $k) {
            if (!isset($config[$k]) || !is_array($config[$k])) {
                $config[$k] = [];
            }
            $config = &$config[$k];
        }
        
        $config = $value;
    }
    
    /**
     * Check jika config key exists
     * @param string $key Key config
     * @return bool
     */
    public static function has($key)
    {
        $keys = explode('.', $key);
        $value = self::$config;
        
        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Get presensi config from database or fallback to config file
     * @return array
     */
    public static function getPresensiConfig()
    {
        // Try to load from database first
        try {
            if (class_exists('Database')) {
                $db = Database::getInstance();
                $stmt = $db->query("SELECT 
                    timezone,
                    presensi_masuk_mulai,
                    presensi_masuk_selesai,
                    presensi_masuk_batas_tepat_waktu,
                    presensi_pulang_mulai,
                    presensi_pulang_selesai
                    FROM sekolah WHERE id = 1 LIMIT 1");
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Jika ada record di database (record sekolah selalu ada id=1), gunakan nilai dari database
                if ($result !== false && $result !== null) {
                    // Return config from database
                    // Gunakan nilai dari database jika ada dan tidak NULL/kosong, jika NULL/kosong gunakan fallback
                    $masukMulai = (!empty($result['presensi_masuk_mulai']) && $result['presensi_masuk_mulai'] !== null) 
                        ? trim($result['presensi_masuk_mulai']) 
                        : '06:30:00';
                    $masukSelesai = (isset($result['presensi_masuk_selesai']) && $result['presensi_masuk_selesai'] !== null && trim($result['presensi_masuk_selesai']) !== '') 
                        ? trim($result['presensi_masuk_selesai']) 
                        : '09:00:00'; // Default fallback jika database NULL atau kosong
                    $masukBatasTepatWaktu = (!empty($result['presensi_masuk_batas_tepat_waktu']) && $result['presensi_masuk_batas_tepat_waktu'] !== null) 
                        ? trim($result['presensi_masuk_batas_tepat_waktu']) 
                        : '07:00:00';
                    $pulangMulai = (!empty($result['presensi_pulang_mulai']) && $result['presensi_pulang_mulai'] !== null) 
                        ? trim($result['presensi_pulang_mulai']) 
                        : '11:00:00';
                    $pulangSelesai = (!empty($result['presensi_pulang_selesai']) && $result['presensi_pulang_selesai'] !== null) 
                        ? trim($result['presensi_pulang_selesai']) 
                        : '14:00:00';
                    $timezone = (!empty($result['timezone']) && $result['timezone'] !== null) 
                        ? trim($result['timezone']) 
                        : 'Asia/Jakarta';
                    
                    // Debug log untuk melihat nilai dari database
                    error_log("PRESENSI CONFIG DB - masuk_mulai: " . ($result['presensi_masuk_mulai'] ?? 'NULL') . ", masuk_selesai: " . ($result['presensi_masuk_selesai'] ?? 'NULL'));
                    error_log("PRESENSI CONFIG PROCESSED - masuk_mulai: {$masukMulai}, masuk_selesai: {$masukSelesai}");
                    
                    return [
                        'masuk' => [
                            'mulai' => $masukMulai,
                            'selesai' => $masukSelesai,
                            'batas_tepat_waktu' => $masukBatasTepatWaktu,
                        ],
                        'pulang' => [
                            'mulai' => $pulangMulai,
                            'selesai' => $pulangSelesai,
                        ],
                        'rentang_waktu' => [
                            'mulai' => $masukMulai,
                            'selesai' => $pulangSelesai,
                        ],
                        'timezone' => $timezone,
                        'status' => self::get('presensi.status', [
                            'masuk' => ['hadir' => 'hadir', 'terlambat' => 'terlambat', 'tidak_hadir' => 'tidak_hadir'],
                            'pulang' => ['hadir' => 'hadir', 'tidak_hadir' => 'tidak_hadir'],
                        ]),
                        'pesan' => self::get('presensi.pesan', [
                            'belum_mulai' => 'Waktu absensi masuk belum dimulai. Waktu presensi: {rentang_waktu}',
                            'masuk_berakhir' => 'Waktu presensi masuk sudah berakhir',
                            'pulang_berakhir' => 'Waktu presensi pulang sudah berakhir',
                        ]),
                    ];
                }
            }
        } catch (Exception $e) {
            // If database error, fallback to config file
        }
        
        // Fallback to config file (hanya digunakan jika database error atau record tidak ditemukan)
        return self::get('presensi', [
            'masuk' => ['mulai' => '06:30:00', 'selesai' => '09:00:00', 'batas_tepat_waktu' => '07:00:00'], // Diupdate dari 08:00:00 ke 09:00:00
            'pulang' => ['mulai' => '11:00:00', 'selesai' => '14:00:00'],
            'rentang_waktu' => ['mulai' => '06:30:00', 'selesai' => '14:00:00'],
            'timezone' => 'Asia/Jakarta',
            'status' => [
                'masuk' => ['hadir' => 'hadir', 'terlambat' => 'terlambat', 'tidak_hadir' => 'tidak_hadir'],
                'pulang' => ['hadir' => 'hadir', 'tidak_hadir' => 'tidak_hadir'],
            ],
            'pesan' => [
                'belum_mulai' => 'Waktu absensi masuk belum dimulai. Waktu presensi: {rentang_waktu}',
                'masuk_berakhir' => 'Waktu presensi masuk sudah berakhir',
                'pulang_berakhir' => 'Waktu presensi pulang sudah berakhir',
            ],
        ]);
    }
    
    /**
     * Get school config from database or fallback to config file
     * @return array
     */
    public static function getSchoolConfig()
    {
        // Try to load from database first
        try {
            if (class_exists('Database')) {
                $db = Database::getInstance();
                $stmt = $db->query("SELECT 
                    nama_sekolah,
                    logo_sekolah,
                    nama_kepala_sekolah,
                    nip_kepala_sekolah,
                    alamat,
                    telepon,
                    email,
                    website,
                    latitude,
                    longitude,
                    radius_presensi,
                    timezone,
                    presensi_masuk_mulai,
                    presensi_masuk_selesai,
                    presensi_masuk_batas_tepat_waktu,
                    presensi_pulang_mulai,
                    presensi_pulang_selesai
                    FROM sekolah WHERE id = 1 LIMIT 1");
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($result && is_array($result)) {
                    // Return config from database
                    return [
                        'nama_sekolah' => !empty($result['nama_sekolah']) ? $result['nama_sekolah'] : 'SMP Negeri 1 Wangi-Wangi Selatan',
                        'logo_sekolah' => $result['logo_sekolah'] ?? '',
                        'nama_kepala_sekolah' => $result['nama_kepala_sekolah'] ?? '',
                        'nip_kepala_sekolah' => $result['nip_kepala_sekolah'] ?? '',
                        'alamat' => $result['alamat'] ?? '',
                        'telepon' => $result['telepon'] ?? '',
                        'email' => $result['email'] ?? '',
                        'website' => $result['website'] ?? '',
                        'latitude' => $result['latitude'] ?? '',
                        'longitude' => $result['longitude'] ?? '',
                        'radius_presensi' => isset($result['radius_presensi']) && $result['radius_presensi'] !== null ? (int)$result['radius_presensi'] : 200,
                        'timezone' => !empty($result['timezone']) ? $result['timezone'] : 'Asia/Jakarta',
                        'presensi_masuk_mulai' => $result['presensi_masuk_mulai'] ?? '06:30:00',
                        'presensi_masuk_selesai' => $result['presensi_masuk_selesai'] ?? '08:00:00',
                        'presensi_masuk_batas_tepat_waktu' => $result['presensi_masuk_batas_tepat_waktu'] ?? '07:00:00',
                        'presensi_pulang_mulai' => $result['presensi_pulang_mulai'] ?? '11:00:00',
                        'presensi_pulang_selesai' => $result['presensi_pulang_selesai'] ?? '14:00:00',
                    ];
                }
            }
        } catch (Exception $e) {
            // If database error, fallback to config file
        }
        
        // Fallback to config file
        $schoolConfig = self::get('school', []);
        return array_merge([
            'nama_sekolah' => 'SMP Negeri 1 Wangi-Wangi Selatan',
            'logo_sekolah' => '',
            'nama_kepala_sekolah' => '',
            'nip_kepala_sekolah' => '',
            'alamat' => '',
            'telepon' => '',
            'email' => '',
            'website' => '',
            'latitude' => '',
            'longitude' => '',
            'radius_presensi' => 200,
            'timezone' => 'Asia/Jakarta',
        ], $schoolConfig);
    }
}

