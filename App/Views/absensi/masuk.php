<?php
// Extract variables
$user = $user ?? [];
$presensiMasuk = $presensiMasuk ?? null;
$error = $error ?? null;
$success = $success ?? null;
$schoolConfig = $schoolConfig ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Presensi Masuk</h2>
                <p class="text-muted">Lakukan presensi masuk untuk hari ini</p>
            </div>
            <div>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Form Presensi Masuk
                </h5>
            </div>
            <div class="card-body">
                <?php if ($presensiMasuk): ?>
                    <div class="alert alert-success">
                        <h5 class="alert-heading">
                            <i class="bi bi-check-circle-fill me-2"></i>Anda sudah melakukan presensi masuk
                        </h5>
                        <hr>
                        <p class="mb-2">
                            <strong>Tanggal:</strong> <?= date('d F Y') ?><br>
                            <strong>Waktu Masuk:</strong> <?= $presensiMasuk['waktu_masuk'] ?? '-' ?><br>
                            <strong>Status:</strong> 
                            <span class="badge bg-<?= ($presensiMasuk['status_masuk'] ?? '') === 'terlambat' ? 'warning' : 'success' ?>">
                                <?= ucfirst($presensiMasuk['status_masuk'] ?? 'hadir') ?>
                            </span>
                        </p>
                    </div>
                    <div class="text-center">
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="bi bi-clock-history" style="font-size: 4rem; color: #667eea;"></i>
                        </div>
                        <h4>Waktu Presensi Masuk</h4>
                        <?php
                        // Pastikan presensiConfig sudah dimuat dari controller
                        // Jika belum, load dari database
                        if (!isset($presensiConfig) || empty($presensiConfig)) {
                            $presensiConfig = Config::getPresensiConfig();
                        }
                        $masukConfig = isset($presensiConfig['masuk']) ? $presensiConfig['masuk'] : [];
                        // Pastikan nilai dari database digunakan (bukan fallback ke config file)
                        $masukMulai = isset($masukConfig['mulai']) && $masukConfig['mulai'] !== '' ? $masukConfig['mulai'] : '06:30:00';
                        $masukSelesai = isset($masukConfig['selesai']) && $masukConfig['selesai'] !== '' ? $masukConfig['selesai'] : '08:00:00';
                        $waktuMasukStr = substr($masukMulai, 0, 5) . ' - ' . substr($masukSelesai, 0, 5);
                        ?>
                        <p class="text-muted"><?= $waktuMasukStr ?> WIB</p>
                        <small class="text-info d-block mt-1">
                            <i class="bi bi-info-circle"></i> Debug: Mulai=<?= htmlspecialchars($masukMulai) ?>, Selesai=<?= htmlspecialchars($masukSelesai) ?>
                        </small>
                        <div class="alert alert-info">
                            <strong>Waktu Saat Ini:</strong> <span id="currentTime"><?= date('H:i:s') ?></span>
                        </div>
                    </div>
                    
                    <!-- Status Validasi Presensi -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="bi bi-clipboard-check me-2"></i>Status Validasi Presensi
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-clock-history me-2" style="font-size: 1.5rem;"></i>
                                        <div class="flex-grow-1">
                                            <strong>Waktu Presensi</strong>
                                            <div id="timeStatus" class="text-muted">
                                                <small>Memeriksa...</small>
                                            </div>
                                        </div>
                                        <span id="timeStatusIcon" class="badge bg-secondary">
                                            <i class="bi bi-hourglass-split"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-phone me-2" style="font-size: 1.5rem;"></i>
                                        <div class="flex-grow-1">
                                            <strong>Device Mobile</strong>
                                            <div id="deviceStatus" class="text-muted">
                                                <small>Memeriksa...</small>
                                            </div>
                                        </div>
                                        <span id="deviceStatusIcon" class="badge bg-secondary">
                                            <i class="bi bi-hourglass-split"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-geo-alt me-2" style="font-size: 1.5rem;"></i>
                                        <div class="flex-grow-1">
                                            <strong>Lokasi</strong>
                                            <div id="locationStatus" class="text-muted">
                                                <small>Mendeteksi...</small>
                                            </div>
                                        </div>
                                        <span id="locationStatusIcon" class="badge bg-secondary">
                                            <i class="bi bi-hourglass-split"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Deteksi Device Mobile -->
                    <div id="deviceCheckAlert" class="alert alert-danger" style="display: none;">
                        <i class="bi bi-phone me-2"></i>
                        <strong>Perhatian:</strong> Presensi hanya dapat dilakukan menggunakan device mobile (smartphone/tablet) untuk akurasi lokasi yang lebih baik. Silakan gunakan smartphone atau tablet untuk melakukan presensi.
                    </div>
                    
                    <!-- Debug Lokasi -->
                    <div class="card mb-3 border-info">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-geo-alt-fill me-2"></i>Debug Informasi Lokasi
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <strong>Status Lokasi:</strong>
                                    <div id="debugLocationStatus" class="text-muted">
                                        <small>Mencoba mendapatkan lokasi...</small>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Koordinat Anda:</strong>
                                    <div id="debugUserCoords" class="text-muted">
                                        <small>Latitude: <span id="debugLatitude">-</span></small><br>
                                        <small>Longitude: <span id="debugLongitude">-</span></small>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Koordinat Sekolah:</strong>
                                    <div class="text-muted">
                                        <small>Latitude: <span id="debugSchoolLatitude"><?= htmlspecialchars($schoolConfig['latitude'] ?? 'Belum disetting') ?></span></small><br>
                                        <small>Longitude: <span id="debugSchoolLongitude"><?= htmlspecialchars($schoolConfig['longitude'] ?? 'Belum disetting') ?></span></small>
                                    </div>
                                </div>
                                <div class="col-12 mb-2">
                                    <strong>Jarak dari Sekolah:</strong>
                                    <div id="debugDistance" class="text-muted">
                                        <small>-</small>
                                    </div>
                                </div>
                                <div class="col-12 mb-2">
                                    <strong>Radius Diizinkan:</strong>
                                    <div class="text-muted">
                                        <small><span id="debugRadius"><?= htmlspecialchars($schoolConfig['radius_presensi'] ?? 200) ?></span> meter</small>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <strong>Status Jangkauan:</strong>
                                    <div id="debugRangeStatus" class="text-muted">
                                        <small>-</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form method="POST" action="<?= base_url('absensi/masuk') ?>" id="presensiForm">
                        <?= CSRF::field() ?>
                        
                        <input type="hidden" id="latitude" name="latitude">
                        <input type="hidden" id="longitude" name="longitude">
                        <input type="hidden" id="is_mobile" name="is_mobile" value="0">
                        
                        <div class="alert alert-warning">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Perhatian:</strong> Pastikan Anda sudah berada di lokasi sekolah sebelum melakukan presensi.
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                <i class="bi bi-calendar-check me-2"></i>Presensi Masuk
                            </button>
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="bi bi-info-circle me-2"></i>Informasi Presensi
                </h6>
                <?php
                // Pastikan presensiConfig sudah dimuat dari controller
                if (!isset($presensiConfig) || empty($presensiConfig)) {
                    $presensiConfig = Config::getPresensiConfig();
                }
                $masukConfig = isset($presensiConfig['masuk']) ? $presensiConfig['masuk'] : [];
                // Pastikan nilai dari database digunakan
                $masukMulaiInfo = isset($masukConfig['mulai']) && $masukConfig['mulai'] !== '' ? $masukConfig['mulai'] : '06:30:00';
                $masukSelesaiInfo = isset($masukConfig['selesai']) && $masukConfig['selesai'] !== '' ? $masukConfig['selesai'] : '08:00:00';
                $batasTepatWaktuInfo = isset($masukConfig['batas_tepat_waktu']) && $masukConfig['batas_tepat_waktu'] !== '' ? $masukConfig['batas_tepat_waktu'] : '07:00:00';
                $waktuMasukStr = substr($masukMulaiInfo, 0, 5) . ' - ' . substr($masukSelesaiInfo, 0, 5);
                $batasTepatWaktuStr = substr($batasTepatWaktuInfo, 0, 5);
                ?>
                <ul class="mb-0">
                    <li>Presensi masuk dapat dilakukan antara pukul <strong><?= $waktuMasukStr ?></strong></li>
                    <li>Presensi hanya dapat dilakukan menggunakan <strong>device mobile</strong> (smartphone/tablet) untuk akurasi lokasi</li>
                    <li>Pastikan GPS pada device Anda aktif dan izinkan akses lokasi pada browser</li>
                    <li>Presensi sebelum pukul <strong><?= $batasTepatWaktuStr ?></strong> akan tercatat sebagai <strong>Tepat Waktu</strong></li>
                    <li>Presensi setelah pukul <strong><?= $batasTepatWaktuStr ?></strong> akan tercatat sebagai <strong>Terlambat</strong></li>
                    <li>Pastikan koneksi internet Anda stabil saat melakukan presensi</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
// Pastikan presensiConfig dan masukConfig tersedia untuk JavaScript
if (!isset($presensiConfig)) {
    $presensiConfig = Config::getPresensiConfig();
}
$masukConfig = $presensiConfig['masuk'] ?? [];
// Pastikan nilai dari database digunakan (bukan fallback)
$masukMulai = $masukConfig['mulai'] ?? '06:30:00';
$masukSelesai = $masukConfig['selesai'] ?? '08:00:00';
$masukBatasTepatWaktu = $masukConfig['batas_tepat_waktu'] ?? '07:00:00';
// Format untuk JavaScript (HHmm)
$startMasukJs = str_replace(':', '', substr($masukMulai, 0, 5));
$endMasukJs = str_replace(':', '', substr($masukSelesai, 0, 5));
$startMasukFormatted = substr($masukMulai, 0, 5);
$endMasukFormatted = substr($masukSelesai, 0, 5);
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Config waktu presensi dari PHP (dari database)
    const presensiConfig = {
        startMasuk: <?= !empty($startMasukJs) ? (int)$startMasukJs : 63000 ?>,
        endMasuk: <?= !empty($endMasukJs) ? (int)$endMasukJs : 80000 ?>,
        startMasukFormatted: '<?= htmlspecialchars($startMasukFormatted, ENT_QUOTES, 'UTF-8') ?>',
        endMasukFormatted: '<?= htmlspecialchars($endMasukFormatted, ENT_QUOTES, 'UTF-8') ?>'
    };
    
    // Debug: Log config untuk memastikan nilai benar
    console.log('Presensi Config dari Database:', presensiConfig);
    
    // Config sekolah dari PHP
    const schoolConfig = {
        latitude: <?php 
            if (!empty($schoolConfig['latitude']) && $schoolConfig['latitude'] !== '' && $schoolConfig['latitude'] !== null) {
                $lat = (float)$schoolConfig['latitude'];
                echo is_numeric($lat) ? $lat : 'null';
            } else {
                echo 'null';
            }
        ?>,
        longitude: <?php 
            if (!empty($schoolConfig['longitude']) && $schoolConfig['longitude'] !== '' && $schoolConfig['longitude'] !== null) {
                $lon = (float)$schoolConfig['longitude'];
                echo is_numeric($lon) ? $lon : 'null';
            } else {
                echo 'null';
            }
        ?>,
        radius: <?= !empty($schoolConfig['radius_presensi']) ? (int)$schoolConfig['radius_presensi'] : 200 ?>
    };
    
    // Function to calculate distance using Haversine formula (client-side)
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000; // Radius of the Earth in meters
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = 
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        const distance = R * c; // Distance in meters
        return distance;
    }
    
    // Function to update debug location info
    function updateDebugLocation(latitude, longitude, accuracy) {
        const debugLatitude = document.getElementById('debugLatitude');
        const debugLongitude = document.getElementById('debugLongitude');
        const debugLocationStatus = document.getElementById('debugLocationStatus');
        const debugDistance = document.getElementById('debugDistance');
        const debugRangeStatus = document.getElementById('debugRangeStatus');
        
        if (debugLatitude) debugLatitude.textContent = latitude.toFixed(8);
        if (debugLongitude) debugLongitude.textContent = longitude.toFixed(8);
        
        let isWithinRange = false;
        let distance = 0;
        
        // Pastikan koordinat sekolah tersedia sebelum menghitung jarak
        if (schoolConfig.latitude !== null && schoolConfig.longitude !== null && 
            !isNaN(schoolConfig.latitude) && !isNaN(schoolConfig.longitude)) {
            // Calculate distance
            distance = calculateDistance(
                schoolConfig.latitude,
                schoolConfig.longitude,
                latitude,
                longitude
            );
            
            // Update distance display
            if (debugDistance) {
                debugDistance.innerHTML = '<small><strong>' + distance.toFixed(2) + ' meter</strong></small>';
            }
            
            // Check if within radius - PENTING: Lokasi hanya valid jika dalam jangkauan
            isWithinRange = distance <= schoolConfig.radius;
            
            // Update range status
            if (debugRangeStatus) {
                if (isWithinRange) {
                    debugRangeStatus.innerHTML = '<small class="text-success"><strong>✓ Dalam Area Jangkauan</strong> (Jarak: ' + distance.toFixed(2) + 'm, Radius: ' + schoolConfig.radius + 'm)</small>';
                } else {
                    debugRangeStatus.innerHTML = '<small class="text-danger"><strong>✗ Di Luar Area Jangkauan</strong> (Jarak: ' + distance.toFixed(2) + 'm, Radius: ' + schoolConfig.radius + 'm)</small>';
                }
            }
            
            // Update location status di debug card - status berdasarkan jangkauan, bukan hanya deteksi GPS
            if (debugLocationStatus) {
                if (isWithinRange) {
                    debugLocationStatus.innerHTML = '<small class="text-success">Lokasi berhasil dideteksi dan dalam area jangkauan (Akurasi: ±' + Math.round(accuracy) + 'm)</small>';
                } else {
                    debugLocationStatus.innerHTML = '<small class="text-danger">Lokasi berhasil dideteksi, namun di luar area jangkauan sekolah (Akurasi: ±' + Math.round(accuracy) + 'm, Jarak: ' + distance.toFixed(2) + 'm)</small>';
                }
            }
        } else {
            // Koordinat sekolah belum disetting
            isWithinRange = false;
            if (debugDistance) {
                debugDistance.innerHTML = '<small class="text-warning">Koordinat sekolah belum disetting</small>';
            }
            if (debugRangeStatus) {
                debugRangeStatus.innerHTML = '<small class="text-warning">Tidak dapat menghitung jarak (koordinat sekolah belum disetting)</small>';
            }
            if (debugLocationStatus) {
                debugLocationStatus.innerHTML = '<small class="text-warning">Lokasi berhasil dideteksi, namun koordinat sekolah belum disetting (Akurasi: ±' + Math.round(accuracy) + 'm)</small>';
            }
        }
        
        // Update validation status based on range
        // PENTING: Lokasi hanya valid jika berhasil dideteksi DAN dalam jangkauan
        // Jika di luar jangkauan, validationStatus.location harus false (meskipun GPS berhasil)
        // CATATAN: validationStatus.location = true HANYA jika GPS berhasil DAN dalam jangkauan
        validationStatus.location = isWithinRange;
        
        // Update location status display di card "Status Validasi Presensi"
        // Status harus "No" jika di luar jangkauan, meskipun GPS berhasil mendapatkan lokasi
        // Ini adalah status final yang menentukan apakah presensi bisa dilakukan
        if (locationStatus) {
            if (isWithinRange) {
                // Dalam jangkauan - status "Yes"
                locationStatus.innerHTML = '<small class="text-success">Yes (Akurasi: ±' + Math.round(accuracy) + 'm)</small>';
            } else {
                // Di luar jangkauan - status HARUS "No" (bukan "Yes")
                if (schoolConfig.latitude !== null && schoolConfig.longitude !== null && !isNaN(schoolConfig.latitude) && !isNaN(schoolConfig.longitude)) {
                    locationStatus.innerHTML = '<small class="text-danger">No (Di luar area jangkauan, Jarak: ' + distance.toFixed(2) + 'm)</small>';
                } else {
                    locationStatus.innerHTML = '<small class="text-warning">No (Koordinat sekolah belum disetting)</small>';
                }
            }
        }
        
        if (locationStatusIcon) {
            if (isWithinRange) {
                // Dalam jangkauan - icon "Yes" (hijau)
                locationStatusIcon.className = 'badge bg-success';
                locationStatusIcon.innerHTML = '<i class="bi bi-check-circle"></i> Yes';
            } else {
                // Di luar jangkauan - icon HARUS "No" (merah)
                locationStatusIcon.className = 'badge bg-danger';
                locationStatusIcon.innerHTML = '<i class="bi bi-x-circle"></i> No';
            }
        }
        
        // Update submit button based on new validation status
        // Tombol submit HARUS disabled jika di luar jangkauan (validationStatus.location = false)
        updateSubmitButton();
        
        // Debug log untuk memastikan status benar
        console.log('Location Status Update:', {
            latitude: latitude,
            longitude: longitude,
            schoolLat: schoolConfig.latitude,
            schoolLon: schoolConfig.longitude,
            distance: distance,
            radius: schoolConfig.radius,
            isWithinRange: isWithinRange,
            validationStatusLocation: validationStatus.location,
            submitButtonDisabled: document.getElementById('submitBtn') ? document.getElementById('submitBtn').disabled : 'N/A'
        });
    }
    
    // Function to update debug location error
    function updateDebugLocationError(errorMessage) {
        const debugLocationStatus = document.getElementById('debugLocationStatus');
        const debugLatitude = document.getElementById('debugLatitude');
        const debugLongitude = document.getElementById('debugLongitude');
        const debugDistance = document.getElementById('debugDistance');
        const debugRangeStatus = document.getElementById('debugRangeStatus');
        
        if (debugLocationStatus) {
            debugLocationStatus.innerHTML = '<small class="text-danger">' + errorMessage + '</small>';
        }
        if (debugLatitude) debugLatitude.textContent = '-';
        if (debugLongitude) debugLongitude.textContent = '-';
        if (debugDistance) {
            debugDistance.innerHTML = '<small class="text-danger">Tidak dapat menghitung jarak</small>';
        }
        if (debugRangeStatus) {
            debugRangeStatus.innerHTML = '<small class="text-danger">Tidak dapat memverifikasi jangkauan</small>';
        }
    }
    
    // Helper function: convert time string (HH:mm) to seconds
    function timeToSeconds(timeStr) {
        const parts = timeStr.split(':');
        if (parts.length < 2) return 0;
        const hour = parseInt(parts[0]) || 0;
        const minute = parseInt(parts[1]) || 0;
        return (hour * 3600) + (minute * 60);
    }
    
    // Helper function: get current time in seconds
    function getCurrentTimeInSeconds() {
        const now = new Date();
        const hour = now.getHours();
        const minute = now.getMinutes();
        return (hour * 3600) + (minute * 60);
    }
    
    // Status validasi
    const validationStatus = {
        time: false,
        device: false,
        location: false
    };
    
    // Deteksi device mobile
    function isMobileDevice() {
        const userAgent = navigator.userAgent || navigator.vendor || window.opera;
        const mobileKeywords = [
            'Mobile', 'Android', 'iPhone', 'iPad', 'iPod', 'BlackBerry', 
            'Windows Phone', 'Opera Mini', 'IEMobile', 'Mobile Safari'
        ];
        
        for (let i = 0; i < mobileKeywords.length; i++) {
            if (userAgent.indexOf(mobileKeywords[i]) !== -1) {
                return true;
            }
        }
        
        // Cek juga berdasarkan lebar layar (backup method)
        return window.innerWidth <= 768;
    }
    
    // Elements
    const deviceCheckAlert = document.getElementById('deviceCheckAlert');
    const submitBtn = document.getElementById('submitBtn');
    const isMobileInput = document.getElementById('is_mobile');
    const locationStatus = document.getElementById('locationStatus');
    const locationStatusIcon = document.getElementById('locationStatusIcon');
    const timeStatus = document.getElementById('timeStatus');
    const timeStatusIcon = document.getElementById('timeStatusIcon');
    const deviceStatus = document.getElementById('deviceStatus');
    const deviceStatusIcon = document.getElementById('deviceStatusIcon');
    const form = document.getElementById('presensiForm');
    
    // Function to update submit button
    function updateSubmitButton() {
        // PENTING: Tombol submit hanya enabled jika SEMUA validasi lulus:
        // 1. Waktu presensi valid (dalam rentang waktu)
        // 2. Device mobile terdeteksi
        // 3. Lokasi dalam jangkauan (validationStatus.location = true HANYA jika dalam jangkauan)
        const allValid = validationStatus.time && validationStatus.device && validationStatus.location;
        
        if (submitBtn) {
            if (allValid) {
                // Semua validasi lulus, enable tombol
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-calendar-check me-2"></i>Presensi Masuk';
                submitBtn.classList.remove('btn-secondary');
                submitBtn.classList.add('btn-primary');
                submitBtn.title = 'Klik untuk melakukan presensi masuk';
            } else {
                // Ada validasi yang gagal, disable tombol (HARUS disabled)
                submitBtn.disabled = true;
                submitBtn.classList.remove('btn-primary');
                submitBtn.classList.add('btn-secondary');
                
                // Tampilkan pesan error sesuai dengan validasi yang gagal (prioritas: time > device > location)
                if (!validationStatus.time) {
                    submitBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Waktu Presensi Belum Tersedia';
                    submitBtn.title = 'Waktu presensi belum tersedia. Silakan tunggu sampai waktu presensi dimulai.';
                } else if (!validationStatus.device) {
                    submitBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Device Tidak Didukung';
                    submitBtn.title = 'Presensi hanya dapat dilakukan menggunakan device mobile (smartphone/tablet).';
                } else if (!validationStatus.location) {
                    // PENTING: Jika lokasi di luar jangkauan, tampilkan pesan yang jelas
                    submitBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Lokasi Di Luar Area Jangkauan';
                    submitBtn.title = 'Anda berada di luar area jangkauan sekolah. Silakan mendekat ke lokasi sekolah untuk melakukan presensi.';
                } else {
                    submitBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Validasi Belum Lengkap';
                    submitBtn.title = 'Validasi belum lengkap. Silakan tunggu sampai semua validasi selesai.';
                }
            }
            
            // Debug log untuk memastikan tombol disabled dengan benar
            console.log('Submit Button Update:', {
                allValid: allValid,
                time: validationStatus.time,
                device: validationStatus.device,
                location: validationStatus.location,
                disabled: submitBtn.disabled
            });
        }
    }
    
    // Function to check time validation
    function checkTimeValidation() {
        const currentTime = getCurrentTimeInSeconds();
        const startTime = timeToSeconds(presensiConfig.startMasukFormatted);
        const endTime = timeToSeconds(presensiConfig.endMasukFormatted);
        
        const isValid = currentTime >= startTime && currentTime < endTime;
        validationStatus.time = isValid;
        
        if (timeStatus) {
            if (isValid) {
                timeStatus.innerHTML = '<small class="text-success">Yes</small>';
                timeStatusIcon.className = 'badge bg-success';
                timeStatusIcon.innerHTML = '<i class="bi bi-check-circle"></i> Yes';
            } else {
                if (currentTime < startTime) {
                    timeStatus.innerHTML = '<small class="text-danger">Belum dimulai</small>';
                } else {
                    timeStatus.innerHTML = '<small class="text-danger">Sudah berakhir</small>';
                }
                timeStatusIcon.className = 'badge bg-danger';
                timeStatusIcon.innerHTML = '<i class="bi bi-x-circle"></i> No';
            }
        }
        
        updateSubmitButton();
    }
    
    // Check time validation setiap detik
    setInterval(checkTimeValidation, 1000);
    checkTimeValidation(); // Initial check
    
    // Check device mobile
    const isMobile = isMobileDevice();
    validationStatus.device = isMobile;
    
    if (!isMobile) {
        // Bukan mobile device
        if (deviceCheckAlert) {
            deviceCheckAlert.style.display = 'block';
        }
        if (isMobileInput) {
            isMobileInput.value = '0';
        }
        if (deviceStatus) {
            deviceStatus.innerHTML = '<small class="text-danger">No</small>';
        }
        if (deviceStatusIcon) {
            deviceStatusIcon.className = 'badge bg-danger';
            deviceStatusIcon.innerHTML = '<i class="bi bi-x-circle"></i> No';
        }
        if (locationStatus) {
            locationStatus.innerHTML = '<small class="text-danger">Device tidak didukung</small>';
        }
        if (locationStatusIcon) {
            locationStatusIcon.className = 'badge bg-danger';
            locationStatusIcon.innerHTML = '<i class="bi bi-x-circle"></i> No';
        }
        validationStatus.location = false;
        updateSubmitButton();
    } else {
        // Mobile device
        if (isMobileInput) {
            isMobileInput.value = '1';
        }
        if (deviceStatus) {
            deviceStatus.innerHTML = '<small class="text-success">Yes</small>';
        }
        if (deviceStatusIcon) {
            deviceStatusIcon.className = 'badge bg-success';
            deviceStatusIcon.innerHTML = '<i class="bi bi-check-circle"></i> Yes';
        }
        
        // Update waktu setiap detik
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const timeElement = document.getElementById('currentTime');
            if (timeElement) {
                timeElement.textContent = timeString;
            }
        }
        
        setInterval(updateTime, 1000);
        updateTime();
        
        // Get user location (wajib untuk mobile)
        if (navigator.geolocation) {
            const options = {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            };
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;
                    const accuracy = position.coords.accuracy;
                    
                    // Simpan koordinat ke form
                    document.getElementById('latitude').value = latitude;
                    document.getElementById('longitude').value = longitude;
                    
                    // PENTING: Jangan update status lokasi sebelum menghitung jarak
                    // updateDebugLocation() akan menghitung jarak dan mengupdate status berdasarkan jangkauan
                    // Status lokasi hanya "Yes" jika dalam jangkauan, "No" jika di luar jangkauan
                    updateDebugLocation(latitude, longitude, accuracy);
                    
                    // updateSubmitButton() sudah dipanggil di dalam updateDebugLocation()
                    // Tombol submit akan disabled jika di luar jangkauan (validationStatus.location = false)
                },
                function(error) {
                    console.log('Geolocation error:', error);
                    let errorMessage = 'Tidak dapat dideteksi';
                    let errorDetail = '';
                    
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = 'Izin ditolak';
                            errorDetail = 'Mohon berikan izin akses lokasi pada browser. Buka Settings browser Anda dan aktifkan izin lokasi untuk website ini.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = 'GPS tidak aktif';
                            errorDetail = 'Pastikan GPS/location services pada device Anda aktif. Buka Settings device dan aktifkan Location Services.';
                            break;
                        case error.TIMEOUT:
                            errorMessage = 'Timeout';
                            errorDetail = 'Waktu tunggu untuk mendapatkan lokasi habis. Pastikan GPS aktif dan coba refresh halaman.';
                            break;
                        default:
                            errorMessage = 'Error';
                            errorDetail = 'Terjadi kesalahan saat mendapatkan lokasi. Pastikan GPS aktif dan browser mendukung geolocation.';
                            break;
                    }
                    
                    validationStatus.location = false;
                    
                    // Update debug location error
                    updateDebugLocationError(errorMessage + '. ' + errorDetail);
                    
                    if (locationStatus) {
                        locationStatus.innerHTML = '<small class="text-danger">' + errorMessage + '</small>';
                    }
                    if (locationStatusIcon) {
                        locationStatusIcon.className = 'badge bg-danger';
                        locationStatusIcon.innerHTML = '<i class="bi bi-x-circle"></i> No';
                    }
                    
                    updateSubmitButton();
                },
                options
            );
        } else {
            validationStatus.location = false;
            if (locationStatus) {
                locationStatus.innerHTML = '<small class="text-danger">Tidak didukung</small>';
            }
            if (locationStatusIcon) {
                locationStatusIcon.className = 'badge bg-danger';
                locationStatusIcon.innerHTML = '<i class="bi bi-x-circle"></i> No';
            }
            updateSubmitButton();
        }
        
        // Confirm sebelum submit
        if (form) {
            form.addEventListener('submit', function(e) {
                if (!validationStatus.location) {
                    e.preventDefault();
                    alert('Lokasi belum dideteksi. Silakan tunggu atau refresh halaman.');
                    return false;
                }
                
                if (!validationStatus.time) {
                    e.preventDefault();
                    alert('Waktu presensi belum tersedia. Silakan cek waktu presensi yang diizinkan.');
                    return false;
                }
                
                const currentTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                if (!confirm('Apakah Anda yakin ingin melakukan presensi masuk sekarang?\n\nWaktu: ' + currentTime)) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    }
});
</script>

