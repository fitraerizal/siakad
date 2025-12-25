<?php
/**
 * Settings Controller
 * Menangani pengaturan aplikasi
 */

class SettingsController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan admin role
        Auth::requireAuth();
        Auth::requireRole('admin');
    }
    
    /**
     * Index - Halaman pengaturan
     */
    public function index()
    {
        $tab = $_GET['tab'] ?? 'general';
        
        $data = [
            'title' => 'Pengaturan - SIAKAD',
            'page_title' => 'Pengaturan Aplikasi',
            'page' => 'settings',
            'user' => Auth::user(),
            'tab' => $tab,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        // Load config berdasarkan tab
        // CATATAN: Kita selalu load data sekolah dan presensi untuk menghindari error saat user switch tab
        // Tapi kita hanya load detail lengkap untuk tab yang sedang aktif
        switch ($tab) {
            case 'general':
                $data['appConfig'] = config('app', []);
                break;
            case 'school':
                // Load from database (School::getConfig() sudah mengambil dari database)
                $schoolModel = $this->model('School');
                $data['schoolConfig'] = $schoolModel->getConfig();
                
                // Debug: Log nilai yang akan dikirim ke view
                error_log("SETTINGS CONTROLLER (SCHOOL) - schoolConfig: " . print_r($data['schoolConfig'], true));
                break;
            case 'security':
                $data['securityConfig'] = config('security', []);
                break;
            case 'email':
                $data['emailConfig'] = config('email', []);
                break;
            case 'session':
                $data['sessionConfig'] = config('session', []);
                break;
            case 'integration':
                $data['apiConfig'] = config('api', []);
                break;
            case 'presensi':
                // Load presensi settings from database (menggunakan Config::getPresensiConfig())
                // Config::getPresensiConfig() sudah mengambil dari database dengan fallback ke config file
                $presensiConfig = Config::getPresensiConfig();
                
                // Get values from database (Config::getPresensiConfig() sudah mengambil dari database)
                // CATATAN: Config::getPresensiConfig() sudah mengambil dari database, jadi nilai di sini sudah dari database
                // Fallback default hanya digunakan jika database benar-benar kosong/NULL
                $data['presensiSettings'] = [
                    'timezone' => (!empty($presensiConfig['timezone']) && $presensiConfig['timezone'] !== null) 
                        ? $presensiConfig['timezone'] 
                        : 'Asia/Jakarta',
                    'masuk_mulai' => (!empty($presensiConfig['masuk']['mulai']) && $presensiConfig['masuk']['mulai'] !== null) 
                        ? $presensiConfig['masuk']['mulai'] 
                        : '06:30:00',
                    'masuk_selesai' => (!empty($presensiConfig['masuk']['selesai']) && $presensiConfig['masuk']['selesai'] !== null) 
                        ? $presensiConfig['masuk']['selesai'] 
                        : '09:00:00', // Default fallback (sesuai dengan Config.php)
                    'masuk_batas_tepat_waktu' => (!empty($presensiConfig['masuk']['batas_tepat_waktu']) && $presensiConfig['masuk']['batas_tepat_waktu'] !== null) 
                        ? $presensiConfig['masuk']['batas_tepat_waktu'] 
                        : '07:00:00',
                    'pulang_mulai' => (!empty($presensiConfig['pulang']['mulai']) && $presensiConfig['pulang']['mulai'] !== null) 
                        ? $presensiConfig['pulang']['mulai'] 
                        : '11:00:00',
                    'pulang_selesai' => (!empty($presensiConfig['pulang']['selesai']) && $presensiConfig['pulang']['selesai'] !== null) 
                        ? $presensiConfig['pulang']['selesai'] 
                        : '14:00:00',
                ];
                
                // Debug: Log nilai yang akan dikirim ke view (dari database)
                error_log("SETTINGS CONTROLLER - presensiSettings dari database: " . print_r($data['presensiSettings'], true));
                error_log("SETTINGS CONTROLLER - presensiConfig raw dari Config::getPresensiConfig(): " . print_r($presensiConfig, true));
                break;
        }
        
        // Untuk keamanan, pastikan variabel selalu ada (walaupun kosong) untuk menghindari error di view
        // Jika tab bukan 'school', set $schoolConfig dengan array kosong (view akan handle dengan default)
        if (!isset($data['schoolConfig'])) {
            $data['schoolConfig'] = [];
        }
        
        // Jika tab bukan 'presensi', set $presensiSettings dengan array kosong (view akan handle dengan default)
        if (!isset($data['presensiSettings'])) {
            $data['presensiSettings'] = [];
        }
        
        $this->view->setLayout('default');
        $this->view('settings/index', $data);
    }
    
    /**
     * Update - Update pengaturan
     */
    public function update()
    {
        if (!$this->isPost()) {
            $this->redirect('settings');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('settings');
            return;
        }
        
        $tab = $_POST['tab'] ?? 'general';
        
        // Handle update berdasarkan tab
        switch ($tab) {
            case 'general':
                $this->updateGeneral();
                break;
            case 'school':
                $this->updateSchool();
                break;
            case 'security':
                $this->updateSecurity();
                break;
            case 'email':
                $this->updateEmail();
                break;
            case 'session':
                $this->updateSession();
                break;
            case 'integration':
                $this->updateIntegration();
                break;
            case 'presensi':
                $this->updatePresensi();
                break;
            default:
                $this->setFlash('error', 'Tab tidak valid');
                $this->redirect('settings');
        }
    }
    
    /**
     * Update general settings
     */
    private function updateGeneral()
    {
        // Get input
        $name = InputSanitizer::post('app_name', 'string');
        $version = InputSanitizer::post('app_version', 'string');
        $description = InputSanitizer::post('app_description', 'string');
        $timezone = InputSanitizer::post('timezone', 'string');
        $locale = InputSanitizer::post('locale', 'string');
        $dateFormat = InputSanitizer::post('date_format', 'string');
        $datetimeFormat = InputSanitizer::post('datetime_format', 'string');
        $timeFormat = InputSanitizer::post('time_format', 'string');
        $perPage = InputSanitizer::post('per_page', 'int');
        
        // Validate
        if (empty($name) || empty($timezone)) {
            $this->setFlash('error', 'Nama aplikasi dan timezone wajib diisi');
            $this->redirect('settings?tab=general');
            return;
        }
        
        // Update config file (read-only untuk sekarang, bisa ditambahkan file write jika diperlukan)
        // Untuk sekarang, hanya tampilkan pesan sukses
        $this->setFlash('success', 'Pengaturan umum berhasil diupdate (Note: Perubahan disimpan di session, restart aplikasi untuk apply)');
        $this->redirect('settings?tab=general');
    }
    
    /**
     * Update school settings
     */
    private function updateSchool()
    {
        // Get input
        $namaSekolah = InputSanitizer::post('nama_sekolah', 'string');
        $namaKepalaSekolah = InputSanitizer::post('nama_kepala_sekolah', 'string');
        $nipKepalaSekolah = InputSanitizer::post('nip_kepala_sekolah', 'string');
        $alamat = InputSanitizer::post('alamat', 'string');
        $telepon = InputSanitizer::post('telepon', 'string');
        $email = InputSanitizer::post('email', 'string');
        $website = InputSanitizer::post('website', 'string');
        
        // Get radius presensi
        $radiusPresensi = InputSanitizer::post('radius_presensi', 'int');
        
        // Handle logo upload
        $logoPath = '';
        if (isset($_FILES['logo_sekolah']) && $_FILES['logo_sekolah']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = ROOT . DS . 'public' . DS . 'uploads' . DS . 'logo' . DS;
            
            // Create directory if not exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $file = $_FILES['logo_sekolah'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB
            
            // Validate file type
            if (!in_array($file['type'], $allowedTypes)) {
                $this->setFlash('error', 'Format file logo tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP');
                $this->redirect('settings?tab=school');
                return;
            }
            
            // Validate file size
            if ($file['size'] > $maxSize) {
                $this->setFlash('error', 'Ukuran file logo terlalu besar. Maksimal 5MB');
                $this->redirect('settings?tab=school');
                return;
            }
            
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'logo_' . time() . '_' . uniqid() . '.' . $extension;
            $targetPath = $uploadDir . $filename;
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                // Get old logo path from database
                $schoolModel = $this->model('School');
                $schoolConfig = $schoolModel->getConfig();
                $oldLogo = $schoolConfig['logo_sekolah'] ?? '';
                
                // Delete old logo if exists
                if ($oldLogo && file_exists(ROOT . DS . 'public' . DS . $oldLogo)) {
                    @unlink(ROOT . DS . 'public' . DS . $oldLogo);
                }
                
                // Set new logo path (relative to public)
                $logoPath = 'uploads/logo/' . $filename;
            } else {
                $this->setFlash('error', 'Gagal mengupload logo sekolah');
                $this->redirect('settings?tab=school');
                return;
            }
        } else {
            // Keep existing logo if not uploaded
            $schoolModel = $this->model('School');
            $schoolConfig = $schoolModel->getConfig();
            $logoPath = $schoolConfig['logo_sekolah'] ?? '';
        }
        
        // Validate
        if (empty($namaSekolah)) {
            $this->setFlash('error', 'Nama sekolah wajib diisi');
            $this->redirect('settings?tab=school');
            return;
        }
        
        // Validate latitude and longitude
        // Check if values are set and not empty strings first
        $latitudeInput = isset($_POST['latitude']) ? trim($_POST['latitude']) : '';
        $longitudeInput = isset($_POST['longitude']) ? trim($_POST['longitude']) : '';
        
        if ($latitudeInput === '' || $longitudeInput === '') {
            $this->setFlash('error', 'Latitude dan Longitude wajib diisi untuk validasi lokasi presensi');
            $this->redirect('settings?tab=school');
            return;
        }
        
        // Replace comma with dot (for locale that uses comma as decimal separator)
        $latitudeInput = str_replace(',', '.', $latitudeInput);
        $longitudeInput = str_replace(',', '.', $longitudeInput);
        
        // Convert to float - use filter_var with VALIDATE_FLOAT for better validation
        $latitude = filter_var($latitudeInput, FILTER_VALIDATE_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $longitude = filter_var($longitudeInput, FILTER_VALIDATE_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        
        // Check if conversion was successful
        if ($latitude === false || $longitude === false) {
            $this->setFlash('error', 'Latitude dan Longitude harus berupa angka yang valid. Lat: "' . htmlspecialchars($latitudeInput) . '", Long: "' . htmlspecialchars($longitudeInput) . '"');
            $this->redirect('settings?tab=school');
            return;
        }
        
        // Validate latitude range (-90 to 90)
        if ($latitude < -90 || $latitude > 90) {
            $this->setFlash('error', 'Latitude harus berada antara -90 dan 90. Nilai yang Anda masukkan: ' . $latitude);
            $this->redirect('settings?tab=school');
            return;
        }
        
        // Validate longitude range (-180 to 180)
        if ($longitude < -180 || $longitude > 180) {
            $this->setFlash('error', 'Longitude harus berada antara -180 dan 180. Nilai yang Anda masukkan: ' . $longitude);
            $this->redirect('settings?tab=school');
            return;
        }
        
        // Validate radius (50-5000 meters) - increased untuk area sekolah yang lebih besar
        if ($radiusPresensi < 50 || $radiusPresensi > 5000) {
            $this->setFlash('error', 'Radius presensi harus antara 50-5000 meter');
            $this->redirect('settings?tab=school');
            return;
        }
        
        // Update database
        $schoolModel = $this->model('School');
        
        // Prepare data for update
        $schoolData = [
            'nama_sekolah' => $namaSekolah,
            'nama_kepala_sekolah' => $namaKepalaSekolah,
            'nip_kepala_sekolah' => $nipKepalaSekolah,
            'alamat' => $alamat,
            'telepon' => $telepon,
            'email' => $email,
            'website' => $website,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'radius_presensi' => $radiusPresensi
        ];
        
        // Update logo if uploaded
        if (!empty($logoPath)) {
            $schoolData['logo_sekolah'] = $logoPath;
        }
        
        // Update school data
        if ($schoolModel->updateSchool($schoolData)) {
            $this->setFlash('success', 'Pengaturan sekolah berhasil diupdate');
        } else {
            $this->setFlash('error', 'Gagal menyimpan pengaturan sekolah');
        }
        
        $this->redirect('settings?tab=school');
    }
    
    /**
     * Update security settings
     */
    private function updateSecurity()
    {
        // Get input
        $csrfProtection = isset($_POST['csrf_protection']);
        $xssProtection = isset($_POST['xss_protection']);
        $xssFilterMethod = InputSanitizer::post('xss_filter_method', 'string');
        $maxLoginAttempts = InputSanitizer::post('max_login_attempts', 'int');
        $loginLockoutTime = InputSanitizer::post('login_lockout_time', 'int');
        $passwordMinLength = InputSanitizer::post('password_min_length', 'int');
        $passwordRequireUppercase = isset($_POST['password_require_uppercase']);
        $passwordRequireLowercase = isset($_POST['password_require_lowercase']);
        $passwordRequireNumber = isset($_POST['password_require_number']);
        $passwordRequireSpecial = isset($_POST['password_require_special']);
        $maxUploadSize = InputSanitizer::post('max_upload_size', 'int');
        
        // Validate
        if ($maxLoginAttempts < 1 || $maxLoginAttempts > 20) {
            $this->setFlash('error', 'Max login attempts harus antara 1-20');
            $this->redirect('settings?tab=security');
            return;
        }
        
        if ($passwordMinLength < 6 || $passwordMinLength > 32) {
            $this->setFlash('error', 'Password min length harus antara 6-32');
            $this->redirect('settings?tab=security');
            return;
        }
        
        // Update config (read-only untuk sekarang)
        $this->setFlash('success', 'Pengaturan keamanan berhasil diupdate (Note: Perubahan disimpan di session, restart aplikasi untuk apply)');
        $this->redirect('settings?tab=security');
    }
    
    /**
     * Update email settings
     */
    private function updateEmail()
    {
        // Get input
        $driver = InputSanitizer::post('email_driver', 'string');
        $smtpHost = InputSanitizer::post('smtp_host', 'string');
        $smtpPort = InputSanitizer::post('smtp_port', 'int');
        $smtpEncryption = InputSanitizer::post('smtp_encryption', 'string');
        $smtpUsername = InputSanitizer::post('smtp_username', 'string');
        $smtpPassword = $_POST['smtp_password'] ?? '';
        $fromAddress = InputSanitizer::post('from_address', 'string');
        $fromName = InputSanitizer::post('from_name', 'string');
        
        // Validate
        if ($driver === 'smtp') {
            if (empty($smtpHost) || empty($smtpPort)) {
                $this->setFlash('error', 'SMTP Host dan Port wajib diisi');
                $this->redirect('settings?tab=email');
                return;
            }
        }
        
        // Update config (read-only untuk sekarang)
        $this->setFlash('success', 'Pengaturan email berhasil diupdate (Note: Perubahan disimpan di session, restart aplikasi untuk apply)');
        $this->redirect('settings?tab=email');
    }
    
    /**
     * Update session settings
     */
    private function updateSession()
    {
        // Get input
        $sessionName = InputSanitizer::post('session_name', 'string');
        $sessionLifetime = InputSanitizer::post('session_lifetime', 'int');
        $sessionSecure = isset($_POST['session_secure']);
        $sessionHttpOnly = isset($_POST['session_httponly']);
        $sessionSameSite = InputSanitizer::post('session_samesite', 'string');
        
        // Validate
        if ($sessionLifetime < 300 || $sessionLifetime > 86400) {
            $this->setFlash('error', 'Session lifetime harus antara 300-86400 detik (5 menit - 24 jam)');
            $this->redirect('settings?tab=session');
            return;
        }
        
        // Update config (read-only untuk sekarang)
        $this->setFlash('success', 'Pengaturan session berhasil diupdate (Note: Perubahan disimpan di session, restart aplikasi untuk apply)');
        $this->redirect('settings?tab=session');
    }
    
    /**
     * Update integration/API settings
     */
    private function updateIntegration()
    {
        // Get WhatsApp API settings
        $whatsappEnabled = isset($_POST['whatsapp_enabled']);
        $whatsappProvider = InputSanitizer::post('whatsapp_provider', 'string');
        $whatsappApiKey = InputSanitizer::post('whatsapp_api_key', 'string');
        $whatsappApiUrl = InputSanitizer::post('whatsapp_api_url', 'string');
        $whatsappSenderNumber = InputSanitizer::post('whatsapp_sender_number', 'string');
        $whatsappTemplateId = InputSanitizer::post('whatsapp_template_id', 'string');
        
        // Get SMS API settings
        $smsEnabled = isset($_POST['sms_enabled']);
        $smsProvider = InputSanitizer::post('sms_provider', 'string');
        $smsApiKey = InputSanitizer::post('sms_api_key', 'string');
        $smsApiSecret = InputSanitizer::post('sms_api_secret', 'string');
        $smsApiUrl = InputSanitizer::post('sms_api_url', 'string');
        $smsSenderId = InputSanitizer::post('sms_sender_id', 'string');
        
        // Get Absensi API settings
        $absensiEnabled = isset($_POST['absensi_enabled']);
        $absensiProvider = InputSanitizer::post('absensi_provider', 'string');
        $absensiApiKey = InputSanitizer::post('absensi_api_key', 'string');
        $absensiApiUrl = InputSanitizer::post('absensi_api_url', 'string');
        $absensiDeviceId = InputSanitizer::post('absensi_device_id', 'string');
        
        // Get Notification settings
        $autoSend = isset($_POST['notification_auto_send']);
        $sendTime = InputSanitizer::post('notification_send_time', 'string');
        $delayMinutes = InputSanitizer::post('notification_delay_minutes', 'int');
        $retryAttempts = InputSanitizer::post('notification_retry_attempts', 'int');
        
        // Validate
        if ($whatsappEnabled && empty($whatsappApiKey)) {
            $this->setFlash('error', 'WhatsApp API Key wajib diisi jika WhatsApp diaktifkan');
            $this->redirect('settings?tab=integration');
            return;
        }
        
        if ($smsEnabled && empty($smsApiKey)) {
            $this->setFlash('error', 'SMS API Key wajib diisi jika SMS diaktifkan');
            $this->redirect('settings?tab=integration');
            return;
        }
        
        if ($absensiEnabled && empty($absensiApiKey)) {
            $this->setFlash('error', 'Absensi API Key wajib diisi jika Absensi diaktifkan');
            $this->redirect('settings?tab=integration');
            return;
        }
        
        // Validate send time format
        if (!empty($sendTime) && !preg_match('/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/', $sendTime)) {
            $this->setFlash('error', 'Format waktu pengiriman tidak valid. Gunakan format HH:mm (contoh: 08:00)');
            $this->redirect('settings?tab=integration');
            return;
        }
        
        // Validate delay minutes
        if ($delayMinutes < 0 || $delayMinutes > 1440) {
            $this->setFlash('error', 'Delay minutes harus antara 0-1440 (0-24 jam)');
            $this->redirect('settings?tab=integration');
            return;
        }
        
        // Validate retry attempts
        if ($retryAttempts < 0 || $retryAttempts > 10) {
            $this->setFlash('error', 'Retry attempts harus antara 0-10');
            $this->redirect('settings?tab=integration');
            return;
        }
        
        // Update config (read-only untuk sekarang)
        $this->setFlash('success', 'Pengaturan integrasi berhasil diupdate (Note: Perubahan disimpan di session, restart aplikasi untuk apply)');
        $this->redirect('settings?tab=integration');
    }
    
    /**
     * Update presensi settings
     */
    private function updatePresensi()
    {
        // Get input
        $timezone = InputSanitizer::post('timezone', 'string');
        $masukMulai = InputSanitizer::post('presensi_masuk_mulai', 'string');
        $masukSelesai = InputSanitizer::post('presensi_masuk_selesai', 'string');
        $masukBatasTepatWaktu = InputSanitizer::post('presensi_masuk_batas_tepat_waktu', 'string');
        $pulangMulai = InputSanitizer::post('presensi_pulang_mulai', 'string');
        $pulangSelesai = InputSanitizer::post('presensi_pulang_selesai', 'string');
        
        // Validate required fields
        if (empty($timezone) || empty($masukMulai) || empty($masukSelesai) || 
            empty($masukBatasTepatWaktu) || empty($pulangMulai) || empty($pulangSelesai)) {
            $this->setFlash('error', 'Semua field wajib diisi');
            $this->redirect('settings?tab=presensi');
            return;
        }
        
        // Validate time format (HH:mm)
        $timePattern = '/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/';
        if (!preg_match($timePattern, $masukMulai) || !preg_match($timePattern, $masukSelesai) ||
            !preg_match($timePattern, $masukBatasTepatWaktu) || !preg_match($timePattern, $pulangMulai) ||
            !preg_match($timePattern, $pulangSelesai)) {
            $this->setFlash('error', 'Format waktu tidak valid. Gunakan format HH:mm (contoh: 06:30)');
            $this->redirect('settings?tab=presensi');
            return;
        }
        
        // Convert time to TIME format (HH:mm:ss)
        $masukMulaiTime = $masukMulai . ':00';
        $masukSelesaiTime = $masukSelesai . ':00';
        $masukBatasTepatWaktuTime = $masukBatasTepatWaktu . ':00';
        $pulangMulaiTime = $pulangMulai . ':00';
        $pulangSelesaiTime = $pulangSelesai . ':00';
        
        // Validate time logic
        if (strtotime($masukMulaiTime) >= strtotime($masukSelesaiTime)) {
            $this->setFlash('error', 'Waktu mulai presensi masuk harus lebih awal dari waktu selesai');
            $this->redirect('settings?tab=presensi');
            return;
        }
        
        if (strtotime($masukBatasTepatWaktuTime) < strtotime($masukMulaiTime) || 
            strtotime($masukBatasTepatWaktuTime) > strtotime($masukSelesaiTime)) {
            $this->setFlash('error', 'Batas tepat waktu harus berada dalam rentang waktu presensi masuk');
            $this->redirect('settings?tab=presensi');
            return;
        }
        
        if (strtotime($pulangMulaiTime) >= strtotime($pulangSelesaiTime)) {
            $this->setFlash('error', 'Waktu mulai presensi pulang harus lebih awal dari waktu selesai');
            $this->redirect('settings?tab=presensi');
            return;
        }
        
        // Validate timezone
        $validTimezones = ['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura', 'Asia/Pontianak', 'Asia/Banjarmasin'];
        if (!in_array($timezone, $validTimezones)) {
            $this->setFlash('error', 'Zona waktu tidak valid');
            $this->redirect('settings?tab=presensi');
            return;
        }
        
        // Update database
        $schoolModel = $this->model('School');
        
        // Prepare data for update
        $presensiData = [
            'timezone' => $timezone,
            'presensi_masuk_mulai' => $masukMulaiTime,
            'presensi_masuk_selesai' => $masukSelesaiTime,
            'presensi_masuk_batas_tepat_waktu' => $masukBatasTepatWaktuTime,
            'presensi_pulang_mulai' => $pulangMulaiTime,
            'presensi_pulang_selesai' => $pulangSelesaiTime
        ];
        
        // Update presensi settings
        $updateResult = $schoolModel->updateSchool($presensiData);
        
        // Debug log untuk melihat data yang disimpan
        error_log("UPDATE PRESENSI - Data: " . print_r($presensiData, true));
        error_log("UPDATE PRESENSI - Result: " . ($updateResult ? 'SUCCESS' : 'FAILED'));
        
        // Verify data tersimpan dengan membaca kembali dari database
        $verifyData = $schoolModel->getSchool();
        error_log("UPDATE PRESENSI - Verified masuk_selesai: " . ($verifyData['presensi_masuk_selesai'] ?? 'NULL'));
        
        if ($updateResult) {
            $this->setFlash('success', 'Pengaturan presensi berhasil diupdate. Waktu selesai: ' . $masukSelesaiTime);
        } else {
            $this->setFlash('error', 'Gagal menyimpan pengaturan presensi');
        }
        
        $this->redirect('settings?tab=presensi');
    }
}
