<?php
/**
 * Absensi Controller
 * Menangani presensi untuk guru/staf
 */

class AbsensiController extends Controller
{
    private $presensiModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication (bukan admin)
        Auth::requireAuth();
        
        // Hanya untuk user non-admin
        $user = Auth::user();
        if ($user['jenis_user'] === 'admin') {
            $this->redirect('dashboard');
            return;
        }
        
        $this->presensiModel = $this->model('PresensiGuru');
    }
    
    /**
     * Index - Halaman presensi masuk
     */
    public function index()
    {
        $user = Auth::user();
        $userId = $user['id'];
        
        // Cek apakah sudah presensi masuk hari ini
        $presensiMasuk = $this->presensiModel->getPresensiMasukHariIni($userId);
        
        // Get school config untuk koordinat sekolah
        $schoolModel = $this->model('School');
        $schoolConfig = $schoolModel->getConfig();
        
        // Load config presensi untuk view (dari database atau config file)
        $presensiConfig = Config::getPresensiConfig();
        
        $data = [
            'title' => 'Presensi Masuk - SIAKAD',
            'page_title' => 'Presensi Masuk',
            'page' => 'absensi',
            'user' => $user,
            'presensiMasuk' => $presensiMasuk,
            'schoolConfig' => $schoolConfig,
            'presensiConfig' => $presensiConfig,
            'error' => $this->getFlash('error'),
            'success' => $this->getFlash('success')
        ];
        
        $this->view->setLayout('default');
        $this->view('absensi/masuk', $data);
    }
    
    /**
     * Proses presensi masuk
     */
    public function masuk()
    {
        if (!$this->isPost()) {
            $this->redirect('absensi');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('absensi');
            return;
        }
        
        // Cek apakah device adalah mobile (untuk akurasi lokasi)
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $isMobile = $this->isMobileDevice($userAgent);
        
        // Validasi device mobile (dari client-side juga)
        $clientIsMobile = isset($_POST['is_mobile']) ? filter_var($_POST['is_mobile'], FILTER_VALIDATE_BOOLEAN) : false;
        
        if (!$isMobile || !$clientIsMobile) {
            $this->setFlash('error', 'Presensi hanya dapat dilakukan menggunakan device mobile untuk akurasi lokasi yang lebih baik. Silakan gunakan smartphone atau tablet.');
            $this->redirect('absensi');
            return;
        }
        
        $user = Auth::user();
        $userId = $user['id'];
        
        // Load config presensi dari database (prioritas) atau config file (fallback)
        $presensiConfig = Config::getPresensiConfig();
        $masukConfig = $presensiConfig['masuk'] ?? [];
        
        // Helper function untuk convert time ke seconds
        $timeToSeconds = function($timeStr) {
            if (empty($timeStr)) return 0;
            $parts = explode(':', $timeStr);
            if (count($parts) < 2) return 0;
            return ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (isset($parts[2]) ? (int)$parts[2] : 0);
        };
        
        // Cek waktu presensi masuk
        $currentHour = (int)date('H');
        $currentMinute = (int)date('i');
        $currentTime = date('H:i:s');
        $timeInSeconds = ($currentHour * 3600) + ($currentMinute * 60);
        
        $startMasuk = $timeToSeconds($masukConfig['mulai'] ?? '06:30:00');
        $endMasuk = $timeToSeconds($masukConfig['selesai'] ?? '09:00:00');
        $waktuMasukStr = substr($masukConfig['mulai'] ?? '06:30:00', 0, 5) . ' - ' . substr($masukConfig['selesai'] ?? '09:00:00', 0, 5);
        
        if ($timeInSeconds < $startMasuk) {
            $this->setFlash('error', 'Waktu absensi masuk belum dimulai. Waktu presensi masuk: ' . $waktuMasukStr);
            $this->redirect('absensi');
            return;
        }
        
        if ($timeInSeconds >= $endMasuk) {
            $this->setFlash('error', 'Waktu presensi masuk sudah berakhir. Waktu presensi masuk: ' . $waktuMasukStr);
            $this->redirect('absensi');
            return;
        }
        
        // Cek apakah sudah presensi masuk hari ini
        if ($this->presensiModel->sudahPresensiMasuk($userId)) {
            $this->setFlash('error', 'Anda sudah melakukan presensi masuk hari ini');
            $this->redirect('absensi');
            return;
        }
        
        // Determine status (hadir atau terlambat)
        $batasTepatWaktu = $timeToSeconds($masukConfig['batas_tepat_waktu'] ?? '09:00:00');
        $status = ($timeInSeconds <= $batasTepatWaktu) ? 'hadir' : 'terlambat';
        
        // Get latitude dan longitude (jika ada) - wajib untuk mobile device
        $latitude = isset($_POST['latitude']) ? (float)$_POST['latitude'] : null;
        $longitude = isset($_POST['longitude']) ? (float)$_POST['longitude'] : null;
        
        // Validasi lokasi (harus ada untuk mobile device)
        if (empty($latitude) || empty($longitude)) {
            $this->setFlash('error', 'Lokasi tidak dapat dideteksi. Pastikan GPS pada device Anda aktif dan izinkan akses lokasi pada browser.');
            $this->redirect('absensi');
            return;
        }
        
        // Validasi lokasi presensi (cek radius dari lokasi sekolah)
        // Load from database first, fallback to config
        $schoolModel = $this->model('School');
        $schoolConfig = $schoolModel->getConfig();
        
        // Ensure coordinates are properly converted to float
        $schoolLatitude = null;
        $schoolLongitude = null;
        
        if (!empty($schoolConfig['latitude']) && $schoolConfig['latitude'] !== '') {
            $schoolLatitude = (float)$schoolConfig['latitude'];
        }
        if (!empty($schoolConfig['longitude']) && $schoolConfig['longitude'] !== '') {
            $schoolLongitude = (float)$schoolConfig['longitude'];
        }
        
        $radiusPresensi = isset($schoolConfig['radius_presensi']) ? (int)$schoolConfig['radius_presensi'] : 200;
        
        if ($schoolLatitude !== null && $schoolLongitude !== null && is_numeric($schoolLatitude) && is_numeric($schoolLongitude)) {
            // Hitung jarak dari lokasi sekolah
            $distance = calculateDistance($schoolLatitude, $schoolLongitude, $latitude, $longitude);
            
            // Log untuk debugging (optional, bisa dihapus di production)
            error_log("PRESENSI DEBUG - School: Lat={$schoolLatitude}, Long={$schoolLongitude} | User: Lat={$latitude}, Long={$longitude} | Distance: {$distance}m | Radius: {$radiusPresensi}m");
            
            // Cek apakah lokasi dalam radius yang diizinkan
            if ($distance > $radiusPresensi) {
                $this->setFlash('error', "Anda berada di luar radius presensi. Jarak Anda dari sekolah: " . number_format($distance, 2) . " meter. Radius maksimal: " . $radiusPresensi . " meter. Koordinat sekolah: ({$schoolLatitude}, {$schoolLongitude}). Koordinat Anda: ({$latitude}, {$longitude}). Silakan mendekat ke lokasi sekolah untuk melakukan presensi.");
                $this->redirect('absensi');
                return;
            }
        } else {
            // Jika koordinat sekolah belum disetting, log warning
            error_log("PRESENSI WARNING - Koordinat sekolah belum disetting. Latitude: " . ($schoolConfig['latitude'] ?? 'null') . ", Longitude: " . ($schoolConfig['longitude'] ?? 'null'));
        }
        
        // Simpan presensi masuk
        $presensiId = $this->presensiModel->presensiMasuk($userId, $currentTime, $status, $latitude, $longitude);
        
        if ($presensiId) {
            $statusText = $status === 'terlambat' ? 'terlambat' : 'tepat waktu';
            $this->setFlash('success', "Presensi masuk berhasil dilakukan pada pukul {$currentTime} ({$statusText})");
            $this->redirect('dashboard');
        } else {
            $this->setFlash('error', 'Gagal melakukan presensi masuk');
            $this->redirect('absensi');
        }
    }
    
    /**
     * Halaman presensi pulang
     */
    public function pulang()
    {
        $user = Auth::user();
        $userId = $user['id'];
        
        // Cek apakah sudah presensi pulang hari ini
        $presensiPulang = $this->presensiModel->getPresensiPulangHariIni($userId);
        
        // Get presensi hari ini
        $presensiHariIni = $this->presensiModel->getPresensiHariIni($userId);
        
        // Get school config untuk koordinat sekolah
        $schoolModel = $this->model('School');
        $schoolConfig = $schoolModel->getConfig();
        
        // Load config presensi untuk view (dari database atau config file)
        $presensiConfig = Config::getPresensiConfig();
        
        $data = [
            'title' => 'Presensi Pulang - SIAKAD',
            'page_title' => 'Presensi Pulang',
            'page' => 'absensi',
            'user' => $user,
            'presensiPulang' => $presensiPulang,
            'presensiHariIni' => $presensiHariIni,
            'schoolConfig' => $schoolConfig,
            'presensiConfig' => $presensiConfig,
            'error' => $this->getFlash('error'),
            'success' => $this->getFlash('success')
        ];
        
        $this->view->setLayout('default');
        $this->view('absensi/pulang', $data);
    }
    
    /**
     * Proses presensi pulang
     */
    public function processPulang()
    {
        if (!$this->isPost()) {
            $this->redirect('absensi/pulang');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('absensi/pulang');
            return;
        }
        
        // Cek apakah device adalah mobile (untuk akurasi lokasi)
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $isMobile = $this->isMobileDevice($userAgent);
        
        // Validasi device mobile (dari client-side juga)
        $clientIsMobile = isset($_POST['is_mobile']) ? filter_var($_POST['is_mobile'], FILTER_VALIDATE_BOOLEAN) : false;
        
        if (!$isMobile || !$clientIsMobile) {
            $this->setFlash('error', 'Presensi hanya dapat dilakukan menggunakan device mobile untuk akurasi lokasi yang lebih baik. Silakan gunakan smartphone atau tablet.');
            $this->redirect('absensi/pulang');
            return;
        }
        
        $user = Auth::user();
        $userId = $user['id'];
        
        // Load config presensi dari database (prioritas) atau config file (fallback)
        $presensiConfig = Config::getPresensiConfig();
        $pulangConfig = $presensiConfig['pulang'] ?? [];
        
        // Helper function untuk convert time ke seconds
        $timeToSeconds = function($timeStr) {
            list($hour, $minute, $second) = explode(':', $timeStr);
            return ((int)$hour * 3600) + ((int)$minute * 60) + ((int)$second);
        };
        
        // Cek waktu presensi pulang
        $currentHour = (int)date('H');
        $currentMinute = (int)date('i');
        $currentTime = date('H:i:s');
        $timeInSeconds = ($currentHour * 3600) + ($currentMinute * 60);
        
        $startPulang = $timeToSeconds($pulangConfig['mulai'] ?? '10:00:00');
        $endPulang = $timeToSeconds($pulangConfig['selesai'] ?? '14:00:00');
        $waktuPulangStr = substr($pulangConfig['mulai'] ?? '10:00:00', 0, 5) . ' - ' . substr($pulangConfig['selesai'] ?? '14:00:00', 0, 5);
        
        if ($timeInSeconds < $startPulang) {
            $this->setFlash('error', 'Waktu presensi pulang belum dimulai. Waktu presensi pulang: ' . $waktuPulangStr);
            $this->redirect('absensi/pulang');
            return;
        }
        
        if ($timeInSeconds >= $endPulang) {
            $this->setFlash('error', 'Waktu presensi pulang sudah berakhir. Waktu presensi pulang: ' . $waktuPulangStr);
            $this->redirect('absensi/pulang');
            return;
        }
        
        // Cek apakah sudah presensi pulang hari ini
        if ($this->presensiModel->sudahPresensiPulang($userId)) {
            $this->setFlash('error', 'Anda sudah melakukan presensi pulang hari ini');
            $this->redirect('absensi/pulang');
            return;
        }
        
        // Get latitude dan longitude (jika ada) - wajib untuk mobile device
        $latitude = isset($_POST['latitude']) ? (float)$_POST['latitude'] : null;
        $longitude = isset($_POST['longitude']) ? (float)$_POST['longitude'] : null;
        
        // Validasi lokasi (harus ada untuk mobile device)
        if (empty($latitude) || empty($longitude)) {
            $this->setFlash('error', 'Lokasi tidak dapat dideteksi. Pastikan GPS pada device Anda aktif dan izinkan akses lokasi pada browser.');
            $this->redirect('absensi/pulang');
            return;
        }
        
        // Validasi lokasi presensi (cek radius dari lokasi sekolah)
        // Load from database first, fallback to config
        $schoolModel = $this->model('School');
        $schoolConfig = $schoolModel->getConfig();
        
        // Ensure coordinates are properly converted to float
        $schoolLatitude = null;
        $schoolLongitude = null;
        
        if (!empty($schoolConfig['latitude']) && $schoolConfig['latitude'] !== '') {
            $schoolLatitude = (float)$schoolConfig['latitude'];
        }
        if (!empty($schoolConfig['longitude']) && $schoolConfig['longitude'] !== '') {
            $schoolLongitude = (float)$schoolConfig['longitude'];
        }
        
        $radiusPresensi = isset($schoolConfig['radius_presensi']) ? (int)$schoolConfig['radius_presensi'] : 200;
        
        if ($schoolLatitude !== null && $schoolLongitude !== null && is_numeric($schoolLatitude) && is_numeric($schoolLongitude)) {
            // Hitung jarak dari lokasi sekolah
            $distance = calculateDistance($schoolLatitude, $schoolLongitude, $latitude, $longitude);
            
            // Log untuk debugging (optional, bisa dihapus di production)
            error_log("PRESENSI PULANG DEBUG - School: Lat={$schoolLatitude}, Long={$schoolLongitude} | User: Lat={$latitude}, Long={$longitude} | Distance: {$distance}m | Radius: {$radiusPresensi}m");
            
            // Cek apakah lokasi dalam radius yang diizinkan
            if ($distance > $radiusPresensi) {
                $this->setFlash('error', "Anda berada di luar radius presensi. Jarak Anda dari sekolah: " . number_format($distance, 2) . " meter. Radius maksimal: " . $radiusPresensi . " meter. Koordinat sekolah: ({$schoolLatitude}, {$schoolLongitude}). Koordinat Anda: ({$latitude}, {$longitude}). Silakan mendekat ke lokasi sekolah untuk melakukan presensi.");
                $this->redirect('absensi/pulang');
                return;
            }
        } else {
            // Jika koordinat sekolah belum disetting, log warning
            error_log("PRESENSI PULANG WARNING - Koordinat sekolah belum disetting. Latitude: " . ($schoolConfig['latitude'] ?? 'null') . ", Longitude: " . ($schoolConfig['longitude'] ?? 'null'));
        }
        
        // Simpan presensi pulang (meskipun belum presensi masuk, tetap bisa presensi pulang)
        $success = $this->presensiModel->presensiPulang($userId, $currentTime, 'hadir', $latitude, $longitude);
        
        if ($success) {
            $this->setFlash('success', "Presensi pulang berhasil dilakukan pada pukul {$currentTime}");
            $this->redirect('dashboard');
        } else {
            $this->setFlash('error', 'Gagal melakukan presensi pulang');
            $this->redirect('absensi/pulang');
        }
    }
    
    /**
     * Cek apakah device adalah mobile
     * @param string $userAgent User agent string
     * @return bool
     */
    private function isMobileDevice($userAgent)
    {
        $mobileKeywords = [
            'Mobile', 'Android', 'iPhone', 'iPad', 'iPod', 'BlackBerry', 
            'Windows Phone', 'Opera Mini', 'IEMobile', 'Mobile Safari'
        ];
        
        foreach ($mobileKeywords as $keyword) {
            if (stripos($userAgent, $keyword) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Riwayat presensi
     */
    public function riwayat()
    {
        $user = Auth::user();
        $userId = $user['id'];
        
        // Get parameter
        $bulan = $_GET['bulan'] ?? date('m');
        $tahun = $_GET['tahun'] ?? date('Y');
        
        // Get riwayat presensi (ambil semua dulu, kemudian filter)
        $riwayat = $this->presensiModel->getRiwayatPresensi($userId, 365, 0);
        
        // Filter by bulan dan tahun
        if ($bulan && $tahun) {
            $riwayat = array_filter($riwayat, function($presensi) use ($bulan, $tahun) {
                $tanggal = strtotime($presensi['tanggal']);
                $presensiBulan = date('m', $tanggal);
                $presensiTahun = date('Y', $tanggal);
                return $presensiBulan == $bulan && $presensiTahun == $tahun;
            });
            // Re-index array setelah filter
            $riwayat = array_values($riwayat);
        }
        
        // Hitung total presensi bulan ini
        $totalPresensiBulanIni = count($riwayat);
        
        // Get statistics
        $totalPresensi = $this->presensiModel->getTotalPresensi($userId);
        
        $data = [
            'title' => 'Riwayat Presensi - SIAKAD',
            'page_title' => 'Riwayat Presensi',
            'page' => 'absensi',
            'user' => $user,
            'riwayat' => $riwayat,
            'totalPresensi' => $totalPresensi,
            'totalPresensiBulanIni' => $totalPresensiBulanIni,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'error' => $this->getFlash('error'),
            'success' => $this->getFlash('success')
        ];
        
        $this->view->setLayout('default');
        $this->view('absensi/riwayat', $data);
    }
}

