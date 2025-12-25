<?php
// Extract variables
$tab = $tab ?? 'general';
$appConfig = $appConfig ?? [];
$schoolConfig = $schoolConfig ?? [];
$securityConfig = $securityConfig ?? [];
$emailConfig = $emailConfig ?? [];
$sessionConfig = $sessionConfig ?? [];
$apiConfig = $apiConfig ?? [];
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Pengaturan Aplikasi</h2>
        <p class="text-muted">Kelola konfigurasi sistem SIAKAD</p>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="settingsTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $tab === 'general' ? 'active' : '' ?>" 
                id="general-tab" data-bs-toggle="tab" data-bs-target="#general" 
                type="button" role="tab">
            <i class="bi bi-gear-fill me-2"></i>Umum
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $tab === 'school' ? 'active' : '' ?>" 
                id="school-tab" data-bs-toggle="tab" data-bs-target="#school" 
                type="button" role="tab">
            <i class="bi bi-building me-2"></i>Sekolah
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $tab === 'security' ? 'active' : '' ?>" 
                id="security-tab" data-bs-toggle="tab" data-bs-target="#security" 
                type="button" role="tab">
            <i class="bi bi-shield-lock-fill me-2"></i>Keamanan
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $tab === 'email' ? 'active' : '' ?>" 
                id="email-tab" data-bs-toggle="tab" data-bs-target="#email" 
                type="button" role="tab">
            <i class="bi bi-envelope-fill me-2"></i>Email
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $tab === 'session' ? 'active' : '' ?>" 
                id="session-tab" data-bs-toggle="tab" data-bs-target="#session" 
                type="button" role="tab">
            <i class="bi bi-clock-history me-2"></i>Session
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $tab === 'integration' ? 'active' : '' ?>" 
                id="integration-tab" data-bs-toggle="tab" data-bs-target="#integration" 
                type="button" role="tab">
            <i class="bi bi-plug-fill me-2"></i>Integrasi
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $tab === 'presensi' ? 'active' : '' ?>" 
                id="presensi-tab" data-bs-toggle="tab" data-bs-target="#presensi" 
                type="button" role="tab">
            <i class="bi bi-calendar-check me-2"></i>Presensi
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="settingsTabContent">
    <!-- General Tab -->
    <div class="tab-pane fade <?= $tab === 'general' ? 'show active' : '' ?>" 
         id="general" role="tabpanel">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-gear-fill me-2"></i>Pengaturan Umum
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('settings/update') ?>">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="tab" value="general">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="app_name" class="form-label">
                                Nama Aplikasi <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="app_name" name="app_name" 
                                   value="<?= htmlspecialchars($appConfig['name'] ?? 'SIAKAD') ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="app_version" class="form-label">Versi</label>
                            <input type="text" class="form-control" id="app_version" name="app_version" 
                                   value="<?= htmlspecialchars($appConfig['version'] ?? '1.0.0') ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="app_description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="app_description" name="app_description" 
                                  rows="3"><?= htmlspecialchars($appConfig['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="timezone" class="form-label">
                                Timezone <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="timezone" name="timezone" required>
                                <option value="Asia/Jakarta" <?= ($appConfig['timezone'] ?? '') === 'Asia/Jakarta' ? 'selected' : '' ?>>Asia/Jakarta (WIB)</option>
                                <option value="Asia/Makassar" <?= ($appConfig['timezone'] ?? '') === 'Asia/Makassar' ? 'selected' : '' ?>>Asia/Makassar (WITA)</option>
                                <option value="Asia/Jayapura" <?= ($appConfig['timezone'] ?? '') === 'Asia/Jayapura' ? 'selected' : '' ?>>Asia/Jayapura (WIT)</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="locale" class="form-label">Locale</label>
                            <select class="form-select" id="locale" name="locale">
                                <option value="id_ID" <?= ($appConfig['locale'] ?? '') === 'id_ID' ? 'selected' : '' ?>>Indonesia (id_ID)</option>
                                <option value="en_US" <?= ($appConfig['locale'] ?? '') === 'en_US' ? 'selected' : '' ?>>English (en_US)</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Format Tanggal & Waktu</h6>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="date_format" class="form-label">Format Tanggal</label>
                            <input type="text" class="form-control" id="date_format" name="date_format" 
                                   value="<?= htmlspecialchars($appConfig['date_format'] ?? 'd/m/Y') ?>"
                                   placeholder="d/m/Y">
                            <small class="text-muted">Contoh: d/m/Y = 31/12/2024</small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="datetime_format" class="form-label">Format Tanggal & Waktu</label>
                            <input type="text" class="form-control" id="datetime_format" name="datetime_format" 
                                   value="<?= htmlspecialchars($appConfig['datetime_format'] ?? 'd/m/Y H:i:s') ?>"
                                   placeholder="d/m/Y H:i:s">
                            <small class="text-muted">Contoh: d/m/Y H:i:s = 31/12/2024 23:59:59</small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="time_format" class="form-label">Format Waktu</label>
                            <input type="text" class="form-control" id="time_format" name="time_format" 
                                   value="<?= htmlspecialchars($appConfig['time_format'] ?? 'H:i:s') ?>"
                                   placeholder="H:i:s">
                            <small class="text-muted">Contoh: H:i:s = 23:59:59</small>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Pagination</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="per_page" class="form-label">Items Per Page</label>
                            <input type="number" class="form-control" id="per_page" name="per_page" 
                                   value="<?= htmlspecialchars($appConfig['per_page'] ?? 10) ?>" min="5" max="100">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- School Tab -->
    <div class="tab-pane fade <?= $tab === 'school' ? 'show active' : '' ?>" 
         id="school" role="tabpanel">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-building me-2"></i>Pengaturan Sekolah
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('settings/update') ?>" enctype="multipart/form-data">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="tab" value="school">
                    
                    <?php
                    // CATATAN: $schoolConfig sudah diisi dari database melalui SettingsController untuk tab 'school'
                    // Pastikan $schoolConfig tidak kosong (jika kosong, berarti controller belum memuat data)
                    // Jika kosong, kita set default kosong untuk menghindari error
                    if (empty($schoolConfig)) {
                        $schoolConfig = [
                            'nama_sekolah' => '',
                            'logo_sekolah' => '',
                            'nama_kepala_sekolah' => '',
                            'nip_kepala_sekolah' => '',
                            'alamat' => '',
                            'telepon' => '',
                            'email' => '',
                            'website' => '',
                            'latitude' => '',
                            'longitude' => '',
                            'radius_presensi' => 200
                        ];
                    }
                    ?>
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Informasi:</strong> Data berikut diambil dari database. Perubahan akan langsung diterapkan setelah disimpan.
                        <?php if (!empty($schoolConfig['nama_sekolah'])): ?>
                            <br><small class="text-muted">
                                <strong>Data saat ini dari database:</strong> 
                                Nama: <?= htmlspecialchars($schoolConfig['nama_sekolah']) ?>, 
                                Latitude: <?= !empty($schoolConfig['latitude']) ? htmlspecialchars($schoolConfig['latitude']) : 'Belum disetting' ?>, 
                                Longitude: <?= !empty($schoolConfig['longitude']) ? htmlspecialchars($schoolConfig['longitude']) : 'Belum disetting' ?>, 
                                Radius: <?= htmlspecialchars($schoolConfig['radius_presensi'] ?? 200) ?>m
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <h6 class="mb-3">Informasi Sekolah</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="nama_sekolah" class="form-label">
                                Nama Sekolah <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nama_sekolah" name="nama_sekolah" 
                                   value="<?= htmlspecialchars($schoolConfig['nama_sekolah'] ?? '') ?>" required>
                            <small class="text-muted">Nama sekolah akan ditampilkan di sidebar dan head</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="logo_sekolah" class="form-label">Logo Sekolah</label>
                            <input type="file" class="form-control" id="logo_sekolah" name="logo_sekolah" 
                                   accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                            <small class="text-muted">Format: JPG, PNG, GIF, WEBP. Maksimal 5MB</small>
                            
                            <?php if (!empty($schoolConfig['logo_sekolah'])): ?>
                                <div class="mt-2">
                                    <img src="<?= base_url($schoolConfig['logo_sekolah']) ?>" 
                                         alt="Logo Sekolah" 
                                         class="logo-preview" 
                                         id="logo-preview"
                                         style="display: block;">
                                    <small class="text-muted d-block mt-1">Logo saat ini</small>
                                </div>
                            <?php else: ?>
                                <img src="" alt="Logo Preview" class="logo-preview" id="logo-preview" style="display: none;">
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Informasi Kepala Sekolah</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="nama_kepala_sekolah" class="form-label">Nama Kepala Sekolah</label>
                            <input type="text" class="form-control" id="nama_kepala_sekolah" name="nama_kepala_sekolah" 
                                   value="<?= htmlspecialchars($schoolConfig['nama_kepala_sekolah'] ?? '') ?>"
                                   placeholder="Nama Lengkap Kepala Sekolah">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="nip_kepala_sekolah" class="form-label">NIP Kepala Sekolah</label>
                            <input type="text" class="form-control" id="nip_kepala_sekolah" name="nip_kepala_sekolah" 
                                   value="<?= htmlspecialchars($schoolConfig['nip_kepala_sekolah'] ?? '') ?>"
                                   placeholder="NIP Kepala Sekolah">
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Kontak Sekolah</h6>
                    <div class="row mb-4">
                        <div class="col-md-12 mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" 
                                      rows="3" placeholder="Alamat lengkap sekolah"><?= htmlspecialchars($schoolConfig['alamat'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="text" class="form-control" id="telepon" name="telepon" 
                                   value="<?= htmlspecialchars($schoolConfig['telepon'] ?? '') ?>"
                                   placeholder="Nomor telepon">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($schoolConfig['email'] ?? '') ?>"
                                   placeholder="email@sekolah.sch.id">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" class="form-control" id="website" name="website" 
                                   value="<?= htmlspecialchars($schoolConfig['website'] ?? '') ?>"
                                   placeholder="https://www.sekolah.sch.id">
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Lokasi Sekolah (Koordinat GPS)</h6>
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Informasi:</strong> Koordinat GPS digunakan untuk validasi lokasi presensi. 
                        Presensi hanya dapat dilakukan dalam radius <?= htmlspecialchars($schoolConfig['radius_presensi'] ?? 200) ?> meter dari lokasi sekolah.
                        <br><small class="text-muted">Untuk mendapatkan koordinat, gunakan Google Maps atau aplikasi GPS lainnya.</small>
                        <?php if (!empty($schoolConfig['latitude']) && !empty($schoolConfig['longitude'])): ?>
                        <br><br><strong>Koordinat saat ini dari database:</strong> 
                        Latitude: <?= htmlspecialchars($schoolConfig['latitude']) ?>, 
                        Longitude: <?= htmlspecialchars($schoolConfig['longitude']) ?>, 
                        Radius: <?= htmlspecialchars($schoolConfig['radius_presensi'] ?? 200) ?> meter
                        <br><small class="text-muted">Jika lokasi presensi masih tidak sesuai meskipun sudah berada di lingkungan sekolah, coba tingkatkan radius presensi di bawah (maksimal 5000 meter).</small>
                        <?php else: ?>
                        <br><br><small class="text-warning">
                            <strong>Peringatan:</strong> Koordinat GPS belum disetting di database. Silakan isi latitude dan longitude untuk mengaktifkan validasi lokasi presensi.
                        </small>
                        <?php endif; ?>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">
                                Latitude (Garis Lintang) <span class="text-danger">*</span>
                            </label>
                            <input type="number" step="any" class="form-control" id="latitude" name="latitude" 
                                   value="<?= htmlspecialchars($schoolConfig['latitude'] ?? '') ?>"
                                   placeholder="Contoh: -5.4869" required>
                            <small class="text-muted">Koordinat garis lintang lokasi sekolah</small>
                            <?php if (!empty($schoolConfig['latitude'])): ?>
                                <small class="text-success d-block mt-1">
                                    <i class="bi bi-check-circle"></i> Nilai dari database: <?= htmlspecialchars($schoolConfig['latitude']) ?>
                                </small>
                            <?php else: ?>
                                <small class="text-warning d-block mt-1">
                                    <i class="bi bi-info-circle"></i> Nilai dari database: kosong (wajib diisi)
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">
                                Longitude (Garis Bujur) <span class="text-danger">*</span>
                            </label>
                            <input type="number" step="any" class="form-control" id="longitude" name="longitude" 
                                   value="<?= htmlspecialchars($schoolConfig['longitude'] ?? '') ?>"
                                   placeholder="Contoh: 123.7614" required>
                            <small class="text-muted">Koordinat garis bujur lokasi sekolah</small>
                            <?php if (!empty($schoolConfig['longitude'])): ?>
                                <small class="text-success d-block mt-1">
                                    <i class="bi bi-check-circle"></i> Nilai dari database: <?= htmlspecialchars($schoolConfig['longitude']) ?>
                                </small>
                            <?php else: ?>
                                <small class="text-warning d-block mt-1">
                                    <i class="bi bi-info-circle"></i> Nilai dari database: kosong (wajib diisi)
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="radius_presensi" class="form-label">Radius Presensi (meter)</label>
                            <input type="number" class="form-control" id="radius_presensi" name="radius_presensi" 
                                   value="<?= htmlspecialchars($schoolConfig['radius_presensi'] ?? 200) ?>"
                                   min="50" max="5000" step="10">
                            <small class="text-muted">Jarak maksimal dari lokasi sekolah untuk melakukan presensi (default: 200 meter, maksimal: 5000 meter)</small>
                            <?php if (isset($schoolConfig['radius_presensi'])): ?>
                                <small class="text-success d-block mt-1">
                                    <i class="bi bi-check-circle"></i> Nilai dari database: <?= htmlspecialchars($schoolConfig['radius_presensi']) ?> meter
                                </small>
                            <?php else: ?>
                                <small class="text-info d-block mt-1">
                                    <i class="bi bi-info-circle"></i> Menggunakan nilai default: 200 meter
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cara Mendapatkan Koordinat</label>
                            <div class="alert alert-light border">
                                <small>
                                    <strong>1. Google Maps:</strong><br>
                                    - Buka Google Maps<br>
                                    - Klik kanan pada lokasi sekolah<br>
                                    - Pilih "Koordinat" atau "What's here?"<br>
                                    - Salin nilai latitude dan longitude<br><br>
                                    <strong>2. Aplikasi GPS:</strong><br>
                                    - Gunakan aplikasi GPS di smartphone<br>
                                    - Catat koordinat saat berada di lokasi sekolah
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle-fill me-2"></i>Informasi:</h6>
                        <ul class="mb-0">
                            <li>Nama sekolah dan logo akan ditampilkan di sidebar dan head aplikasi</li>
                            <li>Logo akan otomatis di-resize jika terlalu besar</li>
                            <li>Format logo yang didukung: JPG, PNG, GIF, WEBP</li>
                            <li>Maksimal ukuran file: 5MB</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Security Tab -->
    <div class="tab-pane fade <?= $tab === 'security' ? 'show active' : '' ?>" 
         id="security" role="tabpanel">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="bi bi-shield-lock-fill me-2"></i>Pengaturan Keamanan
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('settings/update') ?>">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="tab" value="security">
                    
                    <h6 class="mb-3">CSRF & XSS Protection</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="csrf_protection" 
                                       name="csrf_protection" 
                                       <?= ($securityConfig['csrf_protection'] ?? true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="csrf_protection">
                                    CSRF Protection
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="xss_protection" 
                                       name="xss_protection" 
                                       <?= ($securityConfig['xss_protection'] ?? true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="xss_protection">
                                    XSS Protection
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="xss_filter_method" class="form-label">XSS Filter Method</label>
                            <select class="form-select" id="xss_filter_method" name="xss_filter_method">
                                <option value="htmlspecialchars" <?= ($securityConfig['xss_filter_method'] ?? '') === 'htmlspecialchars' ? 'selected' : '' ?>>htmlspecialchars</option>
                                <option value="strip_tags" <?= ($securityConfig['xss_filter_method'] ?? '') === 'strip_tags' ? 'selected' : '' ?>>strip_tags</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Login Security</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="max_login_attempts" class="form-label">Max Login Attempts</label>
                            <input type="number" class="form-control" id="max_login_attempts" 
                                   name="max_login_attempts" 
                                   value="<?= htmlspecialchars($securityConfig['max_login_attempts'] ?? 5) ?>" 
                                   min="1" max="20">
                            <small class="text-muted">Maksimal percobaan login sebelum lockout</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="login_lockout_time" class="form-label">Login Lockout Time (detik)</label>
                            <input type="number" class="form-control" id="login_lockout_time" 
                                   name="login_lockout_time" 
                                   value="<?= htmlspecialchars($securityConfig['login_lockout_time'] ?? 900) ?>" 
                                   min="60" max="3600">
                            <small class="text-muted">Waktu lockout setelah max attempts (default: 900 = 15 menit)</small>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Password Requirements</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="password_min_length" class="form-label">Minimal Panjang Password</label>
                            <input type="number" class="form-control" id="password_min_length" 
                                   name="password_min_length" 
                                   value="<?= htmlspecialchars($securityConfig['password_min_length'] ?? 8) ?>" 
                                   min="6" max="32">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password Requirements</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="password_require_uppercase" 
                                       name="password_require_uppercase" 
                                       <?= ($securityConfig['password_require_uppercase'] ?? true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="password_require_uppercase">
                                    Harus mengandung huruf besar
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="password_require_lowercase" 
                                       name="password_require_lowercase" 
                                       <?= ($securityConfig['password_require_lowercase'] ?? true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="password_require_lowercase">
                                    Harus mengandung huruf kecil
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="password_require_number" 
                                       name="password_require_number" 
                                       <?= ($securityConfig['password_require_number'] ?? true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="password_require_number">
                                    Harus mengandung angka
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="password_require_special" 
                                       name="password_require_special" 
                                       <?= ($securityConfig['password_require_special'] ?? false) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="password_require_special">
                                    Harus mengandung karakter khusus
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">File Upload</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="max_upload_size" class="form-label">Max Upload Size (bytes)</label>
                            <input type="number" class="form-control" id="max_upload_size" 
                                   name="max_upload_size" 
                                   value="<?= htmlspecialchars($securityConfig['max_upload_size'] ?? 5242880) ?>" 
                                   min="1048576" max="52428800">
                            <small class="text-muted">
                                <?= number_format(($securityConfig['max_upload_size'] ?? 5242880) / 1048576, 0) ?> MB 
                                (default: 5MB = 5242880 bytes)
                            </small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Email Tab -->
    <div class="tab-pane fade <?= $tab === 'email' ? 'show active' : '' ?>" 
         id="email" role="tabpanel">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-envelope-fill me-2"></i>Pengaturan Email
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('settings/update') ?>">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="tab" value="email">
                    
                    <div class="mb-3">
                        <label for="email_driver" class="form-label">Email Driver</label>
                        <select class="form-select" id="email_driver" name="email_driver">
                            <option value="smtp" <?= ($emailConfig['driver'] ?? '') === 'smtp' ? 'selected' : '' ?>>SMTP</option>
                            <option value="sendmail" <?= ($emailConfig['driver'] ?? '') === 'sendmail' ? 'selected' : '' ?>>Sendmail</option>
                            <option value="mail" <?= ($emailConfig['driver'] ?? '') === 'mail' ? 'selected' : '' ?>>PHP Mail</option>
                        </select>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">SMTP Configuration</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="smtp_host" class="form-label">SMTP Host</label>
                            <input type="text" class="form-control" id="smtp_host" name="smtp_host" 
                                   value="<?= htmlspecialchars($emailConfig['smtp']['host'] ?? 'smtp.gmail.com') ?>"
                                   placeholder="smtp.gmail.com">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="smtp_port" class="form-label">SMTP Port</label>
                            <input type="number" class="form-control" id="smtp_port" name="smtp_port" 
                                   value="<?= htmlspecialchars($emailConfig['smtp']['port'] ?? 587) ?>"
                                   placeholder="587">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="smtp_encryption" class="form-label">Encryption</label>
                            <select class="form-select" id="smtp_encryption" name="smtp_encryption">
                                <option value="tls" <?= ($emailConfig['smtp']['encryption'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS</option>
                                <option value="ssl" <?= ($emailConfig['smtp']['encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="smtp_username" class="form-label">SMTP Username</label>
                            <input type="text" class="form-control" id="smtp_username" name="smtp_username" 
                                   value="<?= htmlspecialchars($emailConfig['smtp']['username'] ?? '') ?>"
                                   placeholder="email@example.com">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="smtp_password" class="form-label">SMTP Password</label>
                            <input type="password" class="form-control" id="smtp_password" name="smtp_password" 
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">From Address</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="from_address" class="form-label">From Address</label>
                            <input type="email" class="form-control" id="from_address" name="from_address" 
                                   value="<?= htmlspecialchars($emailConfig['from']['address'] ?? '') ?>"
                                   placeholder="noreply@siakad.local">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="from_name" class="form-label">From Name</label>
                            <input type="text" class="form-control" id="from_name" name="from_name" 
                                   value="<?= htmlspecialchars($emailConfig['from']['name'] ?? 'SIAKAD System') ?>"
                                   placeholder="SIAKAD System">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Session Tab -->
    <div class="tab-pane fade <?= $tab === 'session' ? 'show active' : '' ?>" 
         id="session" role="tabpanel">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>Pengaturan Session
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('settings/update') ?>">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="tab" value="session">
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="session_name" class="form-label">Session Name</label>
                            <input type="text" class="form-control" id="session_name" name="session_name" 
                                   value="<?= htmlspecialchars($sessionConfig['name'] ?? 'SIAKAD_SESSION') ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="session_lifetime" class="form-label">Session Lifetime (detik)</label>
                            <input type="number" class="form-control" id="session_lifetime" name="session_lifetime" 
                                   value="<?= htmlspecialchars($sessionConfig['lifetime'] ?? 7200) ?>" 
                                   min="300" max="86400">
                            <small class="text-muted">
                                <?= number_format(($sessionConfig['lifetime'] ?? 7200) / 60, 0) ?> menit 
                                (default: 7200 = 2 jam)
                            </small>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Cookie Settings</h6>
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="session_secure" 
                                       name="session_secure" 
                                       <?= ($sessionConfig['secure'] ?? false) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="session_secure">
                                    Secure (HTTPS only)
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="session_httponly" 
                                       name="session_httponly" 
                                       <?= ($sessionConfig['httponly'] ?? true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="session_httponly">
                                    HttpOnly (prevent JavaScript access)
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="session_samesite" class="form-label">SameSite</label>
                            <select class="form-select" id="session_samesite" name="session_samesite">
                                <option value="Lax" <?= ($sessionConfig['samesite'] ?? '') === 'Lax' ? 'selected' : '' ?>>Lax</option>
                                <option value="Strict" <?= ($sessionConfig['samesite'] ?? '') === 'Strict' ? 'selected' : '' ?>>Strict</option>
                                <option value="None" <?= ($sessionConfig['samesite'] ?? '') === 'None' ? 'selected' : '' ?>>None</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle-fill me-2"></i>Informasi:</h6>
                        <ul class="mb-0">
                            <li><strong>Secure:</strong> Cookie hanya dikirim melalui HTTPS</li>
                            <li><strong>HttpOnly:</strong> Cookie tidak dapat diakses melalui JavaScript (mencegah XSS)</li>
                            <li><strong>SameSite:</strong> Mengontrol kapan cookie dikirim dengan cross-site requests</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Integration Tab -->
    <div class="tab-pane fade <?= $tab === 'integration' ? 'show active' : '' ?>" 
         id="integration" role="tabpanel">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-plug-fill me-2"></i>Pengaturan Integrasi API
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('settings/update') ?>">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="tab" value="integration">
                    
                    <!-- WhatsApp API -->
                    <h6 class="mb-3">
                        <i class="bi bi-whatsapp text-success me-2"></i>WhatsApp API
                    </h6>
                    <div class="row mb-4">
                        <div class="col-md-12 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="whatsapp_enabled" 
                                       name="whatsapp_enabled" 
                                       <?= ($apiConfig['whatsapp']['enabled'] ?? false) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="whatsapp_enabled">
                                    Aktifkan WhatsApp API
                                </label>
                            </div>
                            <small class="text-muted">Gunakan untuk mengirim notifikasi absensi ke orang tua siswa</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="whatsapp_provider" class="form-label">Provider</label>
                            <select class="form-select" id="whatsapp_provider" name="whatsapp_provider">
                                <option value="">Pilih Provider</option>
                                <option value="wablas" <?= ($apiConfig['whatsapp']['provider'] ?? '') === 'wablas' ? 'selected' : '' ?>>Wablas</option>
                                <option value="fonnte" <?= ($apiConfig['whatsapp']['provider'] ?? '') === 'fonnte' ? 'selected' : '' ?>>Fonnte</option>
                                <option value="wagate" <?= ($apiConfig['whatsapp']['provider'] ?? '') === 'wagate' ? 'selected' : '' ?>>Wagate</option>
                                <option value="other" <?= ($apiConfig['whatsapp']['provider'] ?? '') === 'other' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="whatsapp_api_key" class="form-label">
                                API Key <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="whatsapp_api_key" 
                                   name="whatsapp_api_key" 
                                   value="<?= htmlspecialchars($apiConfig['whatsapp']['api_key'] ?? '') ?>"
                                   placeholder="Masukkan API Key WhatsApp">
                            <small class="text-muted">API Key dari provider WhatsApp yang digunakan</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="whatsapp_api_url" class="form-label">API URL</label>
                            <input type="url" class="form-control" id="whatsapp_api_url" 
                                   name="whatsapp_api_url" 
                                   value="<?= htmlspecialchars($apiConfig['whatsapp']['api_url'] ?? '') ?>"
                                   placeholder="https://api.wablas.com/api/send-message">
                            <small class="text-muted">URL endpoint API WhatsApp</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="whatsapp_sender_number" class="form-label">Nomor Pengirim</label>
                            <input type="text" class="form-control" id="whatsapp_sender_number" 
                                   name="whatsapp_sender_number" 
                                   value="<?= htmlspecialchars($apiConfig['whatsapp']['sender_number'] ?? '') ?>"
                                   placeholder="6281234567890">
                            <small class="text-muted">Nomor WhatsApp yang digunakan untuk mengirim pesan</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="whatsapp_template_id" class="form-label">Template ID</label>
                            <input type="text" class="form-control" id="whatsapp_template_id" 
                                   name="whatsapp_template_id" 
                                   value="<?= htmlspecialchars($apiConfig['whatsapp']['template_id'] ?? '') ?>"
                                   placeholder="Template ID untuk notifikasi absensi">
                            <small class="text-muted">ID template pesan (jika menggunakan template)</small>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- SMS API (Alternatif) -->
                    <h6 class="mb-3">
                        <i class="bi bi-chat-dots text-primary me-2"></i>SMS API (Alternatif)
                    </h6>
                    <div class="row mb-4">
                        <div class="col-md-12 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="sms_enabled" 
                                       name="sms_enabled" 
                                       <?= ($apiConfig['sms']['enabled'] ?? false) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="sms_enabled">
                                    Aktifkan SMS API
                                </label>
                            </div>
                            <small class="text-muted">Alternatif jika WhatsApp tidak tersedia</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sms_provider" class="form-label">Provider</label>
                            <select class="form-select" id="sms_provider" name="sms_provider">
                                <option value="">Pilih Provider</option>
                                <option value="zenziva" <?= ($apiConfig['sms']['provider'] ?? '') === 'zenziva' ? 'selected' : '' ?>>Zenziva</option>
                                <option value="rajasms" <?= ($apiConfig['sms']['provider'] ?? '') === 'rajasms' ? 'selected' : '' ?>>RajaSMS</option>
                                <option value="other" <?= ($apiConfig['sms']['provider'] ?? '') === 'other' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sms_api_key" class="form-label">API Key</label>
                            <input type="text" class="form-control" id="sms_api_key" 
                                   name="sms_api_key" 
                                   value="<?= htmlspecialchars($apiConfig['sms']['api_key'] ?? '') ?>"
                                   placeholder="Masukkan API Key SMS">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sms_api_secret" class="form-label">API Secret</label>
                            <input type="text" class="form-control" id="sms_api_secret" 
                                   name="sms_api_secret" 
                                   value="<?= htmlspecialchars($apiConfig['sms']['api_secret'] ?? '') ?>"
                                   placeholder="Masukkan API Secret">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sms_api_url" class="form-label">API URL</label>
                            <input type="url" class="form-control" id="sms_api_url" 
                                   name="sms_api_url" 
                                   value="<?= htmlspecialchars($apiConfig['sms']['api_url'] ?? '') ?>"
                                   placeholder="https://api.zenziva.net/v1/send">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sms_sender_id" class="form-label">Sender ID</label>
                            <input type="text" class="form-control" id="sms_sender_id" 
                                   name="sms_sender_id" 
                                   value="<?= htmlspecialchars($apiConfig['sms']['sender_id'] ?? '') ?>"
                                   placeholder="Nama pengirim SMS">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Absensi API -->
                    <h6 class="mb-3">
                        <i class="bi bi-fingerprint text-info me-2"></i>Absensi API
                    </h6>
                    <div class="row mb-4">
                        <div class="col-md-12 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="absensi_enabled" 
                                       name="absensi_enabled" 
                                       <?= ($apiConfig['absensi']['enabled'] ?? false) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="absensi_enabled">
                                    Aktifkan Absensi API
                                </label>
                            </div>
                            <small class="text-muted">Integrasi dengan sistem absensi eksternal (opsional)</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="absensi_provider" class="form-label">Provider</label>
                            <select class="form-select" id="absensi_provider" name="absensi_provider">
                                <option value="">Pilih Provider</option>
                                <option value="fingerprint" <?= ($apiConfig['absensi']['provider'] ?? '') === 'fingerprint' ? 'selected' : '' ?>>Fingerprint</option>
                                <option value="rfid" <?= ($apiConfig['absensi']['provider'] ?? '') === 'rfid' ? 'selected' : '' ?>>RFID</option>
                                <option value="face_recognition" <?= ($apiConfig['absensi']['provider'] ?? '') === 'face_recognition' ? 'selected' : '' ?>>Face Recognition</option>
                                <option value="other" <?= ($apiConfig['absensi']['provider'] ?? '') === 'other' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="absensi_api_key" class="form-label">API Key</label>
                            <input type="text" class="form-control" id="absensi_api_key" 
                                   name="absensi_api_key" 
                                   value="<?= htmlspecialchars($apiConfig['absensi']['api_key'] ?? '') ?>"
                                   placeholder="Masukkan API Key Absensi">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="absensi_api_url" class="form-label">API URL</label>
                            <input type="url" class="form-control" id="absensi_api_url" 
                                   name="absensi_api_url" 
                                   value="<?= htmlspecialchars($apiConfig['absensi']['api_url'] ?? '') ?>"
                                   placeholder="https://api.absensi.com/api/data">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="absensi_device_id" class="form-label">Device ID</label>
                            <input type="text" class="form-control" id="absensi_device_id" 
                                   name="absensi_device_id" 
                                   value="<?= htmlspecialchars($apiConfig['absensi']['device_id'] ?? '') ?>"
                                   placeholder="ID Device Absensi">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Notification Settings -->
                    <h6 class="mb-3">
                        <i class="bi bi-bell-fill text-warning me-2"></i>Pengaturan Notifikasi
                    </h6>
                    <div class="row mb-4">
                        <div class="col-md-12 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="notification_auto_send" 
                                       name="notification_auto_send" 
                                       <?= ($apiConfig['notification']['auto_send'] ?? true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="notification_auto_send">
                                    Kirim Notifikasi Otomatis
                                </label>
                            </div>
                            <small class="text-muted">Otomatis kirim notifikasi saat siswa alpa</small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="notification_send_time" class="form-label">Waktu Pengiriman</label>
                            <input type="time" class="form-control" id="notification_send_time" 
                                   name="notification_send_time" 
                                   value="<?= htmlspecialchars($apiConfig['notification']['send_time'] ?? '08:00') ?>">
                            <small class="text-muted">Waktu pengiriman notifikasi (format: HH:mm)</small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="notification_delay_minutes" class="form-label">Delay (menit)</label>
                            <input type="number" class="form-control" id="notification_delay_minutes" 
                                   name="notification_delay_minutes" 
                                   value="<?= htmlspecialchars($apiConfig['notification']['delay_minutes'] ?? 15) ?>" 
                                   min="0" max="1440">
                            <small class="text-muted">Delay setelah absensi ditutup (0-1440 menit)</small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="notification_retry_attempts" class="form-label">Retry Attempts</label>
                            <input type="number" class="form-control" id="notification_retry_attempts" 
                                   name="notification_retry_attempts" 
                                   value="<?= htmlspecialchars($apiConfig['notification']['retry_attempts'] ?? 3) ?>" 
                                   min="0" max="10">
                            <small class="text-muted">Jumlah percobaan ulang jika gagal (0-10)</small>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle-fill me-2"></i>Informasi:</h6>
                        <ul class="mb-0">
                            <li><strong>WhatsApp API:</strong> Digunakan untuk mengirim notifikasi absensi ke orang tua siswa via WhatsApp</li>
                            <li><strong>SMS API:</strong> Alternatif jika WhatsApp tidak tersedia</li>
                            <li><strong>Absensi API:</strong> Integrasi dengan sistem absensi eksternal (opsional)</li>
                            <li><strong>Notifikasi Otomatis:</strong> Sistem akan otomatis mengirim notifikasi jika siswa alpa pada hari tersebut</li>
                            <li><strong>Waktu Pengiriman:</strong> Notifikasi akan dikirim pada waktu yang ditentukan</li>
                            <li><strong>Delay:</strong> Sistem akan menunggu beberapa menit setelah absensi ditutup sebelum mengirim notifikasi</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Presensi Tab -->
    <div class="tab-pane fade <?= $tab === 'presensi' ? 'show active' : '' ?>" 
         id="presensi" role="tabpanel">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-check me-2"></i>Pengaturan Presensi
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('settings/update') ?>">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="tab" value="presensi">
                    
                    <?php
                    // Load presensi config from passed data (dari database)
                    // CATATAN: $presensiSettings sudah diisi dari database di SettingsController untuk tab 'presensi'
                    // Tapi untuk keamanan, kita juga load jika kosong (misalnya jika user langsung akses URL)
                    $presensiSettings = $presensiSettings ?? [];
                    
                    // Pastikan semua nilai diambil dari database
                    // Jika $presensiSettings kosong atau tidak lengkap, load dari Config::getPresensiConfig() sebagai fallback
                    if (empty($presensiSettings) || !isset($presensiSettings['masuk_mulai'])) {
                        // Fallback: Load dari Config::getPresensiConfig() jika $presensiSettings kosong
                        // Config::getPresensiConfig() akan mengambil dari database dengan fallback ke config file
                        $presensiConfig = Config::getPresensiConfig();
                        $timezone = $presensiConfig['timezone'] ?? 'Asia/Jakarta';
                        $masukMulai = $presensiConfig['masuk']['mulai'] ?? '06:30:00';
                        $masukSelesai = $presensiConfig['masuk']['selesai'] ?? '09:00:00'; // Default fallback konsisten dengan Config.php
                        $masukBatasTepatWaktu = $presensiConfig['masuk']['batas_tepat_waktu'] ?? '07:00:00';
                        $pulangMulai = $presensiConfig['pulang']['mulai'] ?? '11:00:00';
                        $pulangSelesai = $presensiConfig['pulang']['selesai'] ?? '14:00:00';
                    } else {
                        // Gunakan nilai dari $presensiSettings (yang sudah dari database melalui SettingsController)
                        // CATATAN: $presensiSettings sudah diisi dari database di SettingsController, jadi nilai di sini sudah dari database
                        $timezone = $presensiSettings['timezone'] ?? 'Asia/Jakarta';
                        $masukMulai = $presensiSettings['masuk_mulai'] ?? '06:30:00';
                        $masukSelesai = $presensiSettings['masuk_selesai'] ?? '09:00:00'; // Default fallback konsisten
                        $masukBatasTepatWaktu = $presensiSettings['masuk_batas_tepat_waktu'] ?? '07:00:00';
                        $pulangMulai = $presensiSettings['pulang_mulai'] ?? '11:00:00';
                        $pulangSelesai = $presensiSettings['pulang_selesai'] ?? '14:00:00';
                    }
                    
                    // Convert time format for input type="time" (HH:mm)
                    // Pastikan format waktu benar (HH:mm:ss atau HH:mm)
                    // CATATAN: Nilai dari database sudah dalam format HH:mm:ss, kita hanya perlu mengambil 5 karakter pertama (HH:mm)
                    $masukMulaiTime = !empty($masukMulai) ? substr($masukMulai, 0, 5) : '06:30';
                    $masukSelesaiTime = !empty($masukSelesai) ? substr($masukSelesai, 0, 5) : '09:00'; // Default fallback konsisten
                    $masukBatasTepatWaktuTime = !empty($masukBatasTepatWaktu) ? substr($masukBatasTepatWaktu, 0, 5) : '07:00';
                    $pulangMulaiTime = !empty($pulangMulai) ? substr($pulangMulai, 0, 5) : '11:00';
                    $pulangSelesaiTime = !empty($pulangSelesai) ? substr($pulangSelesai, 0, 5) : '14:00';
                    
                    // Debug: Log nilai yang akan ditampilkan di form
                    error_log("SETTINGS VIEW - timezone: {$timezone}, masuk_mulai: {$masukMulai} ({$masukMulaiTime}), masuk_selesai: {$masukSelesai} ({$masukSelesaiTime})");
                    ?>
                    
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Informasi:</strong> Pengaturan waktu presensi dan zona waktu untuk sistem presensi guru/staf.
                        Perubahan akan langsung diterapkan setelah disimpan.
                        <br><small class="text-muted">
                            <strong>Nilai saat ini dari database:</strong> 
                            Masuk: <?= $masukMulaiTime ?> - <?= $masukSelesaiTime ?>, 
                            Batas Tepat Waktu: <?= $masukBatasTepatWaktuTime ?>, 
                            Pulang: <?= $pulangMulaiTime ?> - <?= $pulangSelesaiTime ?>, 
                            Timezone: <?= $timezone ?>
                        </small>
                    </div>
                    
                    <h6 class="mb-3">Zona Waktu</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="timezone" class="form-label">
                                Zona Waktu <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="timezone" name="timezone" required>
                                <option value="Asia/Jakarta" <?= $timezone === 'Asia/Jakarta' ? 'selected' : '' ?>>Asia/Jakarta (WIB)</option>
                                <option value="Asia/Makassar" <?= $timezone === 'Asia/Makassar' ? 'selected' : '' ?>>Asia/Makassar (WITA)</option>
                                <option value="Asia/Jayapura" <?= $timezone === 'Asia/Jayapura' ? 'selected' : '' ?>>Asia/Jayapura (WIT)</option>
                                <option value="Asia/Pontianak" <?= $timezone === 'Asia/Pontianak' ? 'selected' : '' ?>>Asia/Pontianak (WIB)</option>
                                <option value="Asia/Banjarmasin" <?= $timezone === 'Asia/Banjarmasin' ? 'selected' : '' ?>>Asia/Banjarmasin (WITA)</option>
                            </select>
                            <small class="text-muted">Zona waktu yang digunakan untuk sistem presensi</small>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Waktu Presensi Masuk</h6>
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label for="presensi_masuk_mulai" class="form-label">
                                Waktu Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control" id="presensi_masuk_mulai" name="presensi_masuk_mulai" 
                                   value="<?= htmlspecialchars($masukMulaiTime) ?>" required>
                            <small class="text-muted">Waktu mulai presensi masuk (contoh: 06:30)</small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="presensi_masuk_selesai" class="form-label">
                                Waktu Selesai <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control" id="presensi_masuk_selesai" name="presensi_masuk_selesai" 
                                   value="<?= htmlspecialchars($masukSelesaiTime) ?>" required>
                            <small class="text-muted">Waktu selesai presensi masuk (contoh: 08:00)</small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="presensi_masuk_batas_tepat_waktu" class="form-label">
                                Batas Tepat Waktu <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control" id="presensi_masuk_batas_tepat_waktu" name="presensi_masuk_batas_tepat_waktu" 
                                   value="<?= htmlspecialchars($masukBatasTepatWaktuTime) ?>" required>
                            <small class="text-muted">Batas waktu untuk dianggap tepat waktu (contoh: 07:00)</small>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Catatan:</strong> Presensi sebelum batas tepat waktu akan tercatat sebagai <strong>Tepat Waktu</strong>, 
                        sedangkan presensi setelah batas tepat waktu akan tercatat sebagai <strong>Terlambat</strong>.
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Waktu Presensi Pulang</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="presensi_pulang_mulai" class="form-label">
                                Waktu Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control" id="presensi_pulang_mulai" name="presensi_pulang_mulai" 
                                   value="<?= htmlspecialchars($pulangMulaiTime) ?>" required>
                            <small class="text-muted">Waktu mulai presensi pulang (contoh: 11:00)</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="presensi_pulang_selesai" class="form-label">
                                Waktu Selesai <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control" id="presensi_pulang_selesai" name="presensi_pulang_selesai" 
                                   value="<?= htmlspecialchars($pulangSelesaiTime) ?>" required>
                            <small class="text-muted">Waktu selesai presensi pulang (contoh: 14:00)</small>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Rentang Waktu:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Presensi masuk dapat dilakukan antara <strong><?= $masukMulaiTime ?> - <?= $masukSelesaiTime ?></strong></li>
                            <li>Presensi pulang dapat dilakukan antara <strong><?= $pulangMulaiTime ?> - <?= $pulangSelesaiTime ?></strong></li>
                            <li>Presensi sebelum <strong><?= $masukBatasTepatWaktuTime ?></strong> akan tercatat sebagai <strong>Tepat Waktu</strong></li>
                            <li>Presensi setelah <strong><?= $masukBatasTepatWaktuTime ?></strong> akan tercatat sebagai <strong>Terlambat</strong></li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pengaturan Presensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Handle tab change dengan URL parameter
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('#settingsTab button[data-bs-toggle="tab"]');
    
    tabs.forEach(tab => {
        tab.addEventListener('shown.bs.tab', function(e) {
            const target = e.target.getAttribute('data-bs-target');
            const tabName = target.replace('#', '');
            const url = new URL(window.location);
            url.searchParams.set('tab', tabName);
            window.history.pushState({}, '', url);
        });
    });
});
</script>

