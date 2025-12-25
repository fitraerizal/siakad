<?php
// Extract variables
$user = $user ?? [];
$stats = $stats ?? [];
$page = $page ?? 'dashboard';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Dashboard</h2>
        <p class="text-muted">Selamat datang di Sistem Informasi Akademik</p>
    </div>
</div>

<!-- Statistics Cards -->
<?php if (Auth::hasRole('admin')): ?>
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-2">Total User</h6>
                        <h2 class="mb-0 text-white"><?= number_format($stats['total_users'] ?? 0) ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-2">Total Guru</h6>
                        <h2 class="mb-0 text-white"><?= number_format($stats['total_guru'] ?? 0) ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-2">Total Siswa</h6>
                        <h2 class="mb-0 text-white"><?= number_format($stats['total_siswa'] ?? 0) ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-2">Total Kelas</h6>
                        <h2 class="mb-0 text-white"><?= number_format($stats['total_kelas'] ?? 0) ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Presensi Status Alert (untuk user non-admin) -->
<?php if (isset($presensiStatus) && $presensiStatus && $user['jenis_user'] !== 'admin'): ?>
<div class="row mb-4">
    <div class="col-12">
        <?php
        $alertClass = 'info';
        $icon = 'bi-info-circle';
        
        switch ($presensiStatus['type']) {
            case 'belum_mulai':
                $alertClass = 'secondary';
                $icon = 'bi-clock';
                break;
            case 'masuk':
                $alertClass = $presensiStatus['showButton'] ? 'primary' : 'success';
                $icon = $presensiStatus['showButton'] ? 'bi-box-arrow-in-right' : 'bi-check-circle';
                break;
            case 'masuk_berakhir':
                $alertClass = 'warning';
                $icon = 'bi-exclamation-triangle';
                break;
            case 'pulang':
                $alertClass = $presensiStatus['showButton'] ? 'primary' : 'success';
                $icon = $presensiStatus['showButton'] ? 'bi-box-arrow-left' : 'bi-check-circle';
                break;
            case 'pulang_berakhir':
                $alertClass = 'warning';
                $icon = 'bi-exclamation-triangle';
                break;
        }
        ?>
        <div class="card border-<?= $alertClass ?> shadow-sm" id="presensiStatusCard">
            <div class="card-header bg-<?= $alertClass ?> text-white d-flex justify-content-between align-items-center" id="presensiStatusCardHeader">
                <div>
                    <h5 class="mb-0">
                        <i class="bi <?= $icon ?> me-2"></i>Status Presensi Hari Ini
                    </h5>
                </div>
                <div class="text-end">
                    <div class="fw-bold" style="font-size: 1.2rem;" id="dashboardCurrentTime">
                        <?= date('H:i:s') ?>
                    </div>
                    <small class="opacity-75"><?= date('d F Y') ?></small>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="bi <?= $icon ?> me-3" style="font-size: 2rem; color: var(--bs-<?= $alertClass ?>);" id="presensiStatusIcon"></i>
                    <div class="flex-grow-1">
                        <p class="mb-2 fs-5" id="presensiStatusMessage"><?= htmlspecialchars($presensiStatus['message'] ?? 'Memuat status presensi...') ?></p>
                        <a href="#" class="btn btn-primary mt-2" id="presensiStatusButton" style="display: <?= ($presensiStatus['showButton'] ?? false) ? 'inline-block' : 'none' ?>;">
                            <i class="bi bi-calendar-check me-2"></i><span id="presensiStatusButtonText"><?= htmlspecialchars($presensiStatus['buttonText'] ?? 'Presensi') ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Jadwal Pelajaran (untuk Guru) -->
<?php if (isset($user) && $user['jenis_user'] !== 'admin' && ($user['jenis_user'] === 'guru' || Auth::hasRole(['guru_mapel', 'guru_wali', 'wali_kelas']))): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-primary shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-event me-2"></i>Jadwal Pelajaran
                </h5>
            </div>
            <div class="card-body">
                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3" id="jadwalTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="hari-ini-tab" data-bs-toggle="tab" data-bs-target="#hari-ini" type="button" role="tab" aria-controls="hari-ini" aria-selected="true">
                            <i class="bi bi-calendar-day me-2"></i>Jadwal Hari Ini
                            <?php if (!empty($jadwalHariIni)): ?>
                                <span class="badge bg-primary ms-2"><?= count($jadwalHariIni) ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="semua-tab" data-bs-toggle="tab" data-bs-target="#semua" type="button" role="tab" aria-controls="semua" aria-selected="false">
                            <i class="bi bi-calendar-week me-2"></i>Jadwal Pelajaran Saya
                        </button>
                    </li>
                </ul>
                
                <!-- Tab Content -->
                <div class="tab-content" id="jadwalTabsContent">
                    <!-- Tab 1: Jadwal Hari Ini -->
                    <div class="tab-pane fade show active" id="hari-ini" role="tabpanel" aria-labelledby="hari-ini-tab">
                        <?php if (empty($jadwalHariIni)): ?>
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Tidak ada jadwal pelajaran untuk hari ini.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Jam</th>
                                            <th>Kelas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Ruangan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($jadwalHariIni as $jadwal): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= date('H:i', strtotime($jadwal['jam_mulai'])) ?></strong> - 
                                                    <strong><?= date('H:i', strtotime($jadwal['jam_selesai'])) ?></strong>
                                                </td>
                                                <td>
                                                    <strong><?= htmlspecialchars($jadwal['nama_kelas']) ?></strong><br>
                                                    <small class="text-muted">Kelas <?= htmlspecialchars($jadwal['tingkat']) ?></small>
                                                </td>
                                                <td>
                                                    <strong><?= htmlspecialchars($jadwal['nama_mapel']) ?></strong><br>
                                                    <small class="text-muted">
                                                        <span class="badge bg-secondary"><?= htmlspecialchars($jadwal['kode_mapel']) ?></span>
                                                        <span class="badge bg-secondary"><?= htmlspecialchars($jadwal['kelompok']) ?></span>
                                                    </small>
                                                </td>
                                                <td>
                                                    <?php if ($jadwal['ruangan']): ?>
                                                        <span class="badge bg-success"><?= htmlspecialchars($jadwal['ruangan']) ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="jadwal-status-badge" 
                                                          data-jam-mulai="<?= htmlspecialchars($jadwal['jam_mulai']) ?>" 
                                                          data-jam-selesai="<?= htmlspecialchars($jadwal['jam_selesai']) ?>">
                                                        <span class="badge bg-info">
                                                            <i class="bi bi-calendar-event me-1"></i>Memuat...
                                                        </span>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Tab 2: Jadwal Pelajaran Saya (Semua Hari) -->
                    <div class="tab-pane fade" id="semua" role="tabpanel" aria-labelledby="semua-tab">
                        <?php if (empty($jadwalSemua)): ?>
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Tidak ada jadwal pelajaran yang ditugaskan kepada Anda.
                            </div>
                        <?php else: ?>
                            <?php 
                            $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                            foreach ($urutanHari as $hari): 
                                if (!isset($jadwalSemua[$hari]) || empty($jadwalSemua[$hari])) continue;
                            ?>
                                <div class="mb-4">
                                    <h6 class="mb-3">
                                        <i class="bi bi-calendar3 me-2"></i>
                                        <strong><?= htmlspecialchars($hari) ?></strong>
                                        <span class="badge bg-primary ms-2"><?= count($jadwalSemua[$hari]) ?> Jadwal</span>
                                    </h6>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped table-sm">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Jam</th>
                                                    <th>Kelas</th>
                                                    <th>Mata Pelajaran</th>
                                                    <th>Ruangan</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($jadwalSemua[$hari] as $jadwal): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?= date('H:i', strtotime($jadwal['jam_mulai'])) ?></strong> - 
                                                            <strong><?= date('H:i', strtotime($jadwal['jam_selesai'])) ?></strong>
                                                        </td>
                                                        <td>
                                                            <strong><?= htmlspecialchars($jadwal['nama_kelas']) ?></strong><br>
                                                            <small class="text-muted">Kelas <?= htmlspecialchars($jadwal['tingkat']) ?></small>
                                                        </td>
                                                        <td>
                                                            <strong><?= htmlspecialchars($jadwal['nama_mapel']) ?></strong><br>
                                                            <small class="text-muted">
                                                                <span class="badge bg-secondary"><?= htmlspecialchars($jadwal['kode_mapel']) ?></span>
                                                                <span class="badge bg-secondary"><?= htmlspecialchars($jadwal['kelompok']) ?></span>
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <?php if ($jadwal['ruangan']): ?>
                                                                <span class="badge bg-success"><?= htmlspecialchars($jadwal['ruangan']) ?></span>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            // Cek status jadwal berdasarkan waktu saat ini (hanya untuk hari ini)
                                                            $hariIniView = $hariIni ?? '';
                                                            if ($hari === $hariIniView) {
                                                                // Jika hari ini, tampilkan status real-time
                                                                echo '<span class="jadwal-status-badge" 
                                                                          data-jam-mulai="' . htmlspecialchars($jadwal['jam_mulai']) . '" 
                                                                          data-jam-selesai="' . htmlspecialchars($jadwal['jam_selesai']) . '">
                                                                        <span class="badge bg-info">
                                                                            <i class="bi bi-calendar-event me-1"></i>Memuat...
                                                                        </span>
                                                                      </span>';
                                                            } else {
                                                                // Jika bukan hari ini, tampilkan badge biasa
                                                                echo '<span class="badge bg-secondary">
                                                                        <i class="bi bi-calendar-event me-1"></i>Terjadwal
                                                                      </span>';
                                                            }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Jadwal Piket Guru (untuk Guru) -->
<?php if (isset($user) && $user['jenis_user'] !== 'admin' && ($user['jenis_user'] === 'guru' || Auth::hasRole(['guru_mapel', 'guru_wali', 'wali_kelas']))): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-success shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-check me-2"></i>Jadwal Piket Guru
                </h5>
            </div>
            <div class="card-body">
                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3" id="piketTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="piket-hari-ini-tab" data-bs-toggle="tab" data-bs-target="#piket-hari-ini" type="button" role="tab" aria-controls="piket-hari-ini" aria-selected="true">
                            <i class="bi bi-calendar-day me-2"></i>Piket Hari Ini
                            <?php if (!empty($piketHariIni)): ?>
                                <span class="badge bg-success ms-2"><?= count($piketHariIni) ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="piket-saya-tab" data-bs-toggle="tab" data-bs-target="#piket-saya" type="button" role="tab" aria-controls="piket-saya" aria-selected="false">
                            <i class="bi bi-calendar-week me-2"></i>Jadwal Saya
                        </button>
                    </li>
                </ul>
                
                <!-- Tab Content -->
                <div class="tab-content" id="piketTabsContent">
                    <!-- Tab 1: Piket Hari Ini -->
                    <div class="tab-pane fade show active" id="piket-hari-ini" role="tabpanel" aria-labelledby="piket-hari-ini-tab">
                        <?php if (empty($piketHariIni)): ?>
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Tidak ada guru yang bertugas piket hari ini.
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($piketHariIni as $piket): ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-primary h-100">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                                             style="width: 50px; height: 50px; border-radius: 50%; font-size: 1.5rem; font-weight: bold;">
                                                            <?= strtoupper(substr($piket['nama_guru'], 0, 1)) ?>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="mb-1"><?= htmlspecialchars($piket['nama_guru']) ?></h6>
                                                        <?php if ($piket['nomor_hp']): ?>
                                                            <small class="text-muted">
                                                                <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($piket['nomor_hp']) ?>
                                                            </small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Tab 2: Jadwal Saya (Semua Hari) -->
                    <div class="tab-pane fade" id="piket-saya" role="tabpanel" aria-labelledby="piket-saya-tab">
                        <?php if (empty($piketSemua)): ?>
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Tidak ada jadwal piket yang tersedia.
                            </div>
                        <?php else: ?>
                            <?php 
                            $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                            foreach ($urutanHari as $hari): 
                                if (!isset($piketSemua[$hari]) || empty($piketSemua[$hari])) continue;
                            ?>
                                <div class="mb-4">
                                    <h6 class="mb-3">
                                        <i class="bi bi-calendar3 me-2"></i>
                                        <strong><?= htmlspecialchars($hari) ?></strong>
                                        <span class="badge bg-success ms-2"><?= count($piketSemua[$hari]) ?> Guru</span>
                                    </h6>
                                    <div class="row">
                                        <?php foreach ($piketSemua[$hari] as $piket): ?>
                                            <div class="col-md-4 mb-3">
                                                <div class="card border-<?= $piket['guru_id'] == $user['id'] ? 'warning' : 'secondary' ?> h-100 
                                                     <?= $piket['guru_id'] == $user['id'] ? 'shadow' : '' ?>">
                                                    <?php if ($piket['guru_id'] == $user['id']): ?>
                                                        <div class="card-header bg-warning text-dark">
                                                            <small><i class="bi bi-star-fill me-1"></i><strong>Anda</strong></small>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="card-body">
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0">
                                                                <div class="avatar-circle bg-<?= $piket['guru_id'] == $user['id'] ? 'warning' : 'secondary' ?> text-white d-flex align-items-center justify-content-center" 
                                                                     style="width: 50px; height: 50px; border-radius: 50%; font-size: 1.5rem; font-weight: bold;">
                                                                    <?= strtoupper(substr($piket['nama_guru'], 0, 1)) ?>
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">
                                                                <h6 class="mb-1">
                                                                    <?= htmlspecialchars($piket['nama_guru']) ?>
                                                                    <?php if ($piket['guru_id'] == $user['id']): ?>
                                                                        <span class="badge bg-warning text-dark ms-1">Anda</span>
                                                                    <?php endif; ?>
                                                                </h6>
                                                                <?php if ($piket['nomor_hp']): ?>
                                                                    <small class="text-muted">
                                                                        <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($piket['nomor_hp']) ?>
                                                                    </small>
                                                                <?php endif; ?>
                                                                <?php if ($piket['email']): ?>
                                                                    <br><small class="text-muted">
                                                                        <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($piket['email']) ?>
                                                                    </small>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Script untuk update status jadwal (untuk semua user dengan jadwal) -->
<?php if (!empty($jadwalHariIni) && isset($user) && $user['jenis_user'] !== 'admin'): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update status jadwal setiap menit
    function updateJadwalStatus() {
        const now = new Date();
        const currentTime = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
        
        document.querySelectorAll('.jadwal-status-badge').forEach(function(badge) {
            const jamMulai = badge.getAttribute('data-jam-mulai');
            const jamSelesai = badge.getAttribute('data-jam-selesai');
            
            if (!jamMulai || !jamSelesai) return;
            
            // Parse waktu (format: HH:MM:SS)
            const partsMulai = jamMulai.split(':');
            const partsSelesai = jamSelesai.split(':');
            const waktuMulai = parseInt(partsMulai[0]) * 3600 + parseInt(partsMulai[1]) * 60 + (parseInt(partsMulai[2]) || 0);
            const waktuSelesai = parseInt(partsSelesai[0]) * 3600 + parseInt(partsSelesai[1]) * 60 + (parseInt(partsSelesai[2]) || 0);
            
            let badgeClass = 'bg-info';
            let icon = 'bi-calendar-event';
            let text = 'Belum Dimulai';
            
            if (currentTime >= waktuMulai && currentTime <= waktuSelesai) {
                badgeClass = 'bg-warning text-dark';
                icon = 'bi-clock-fill';
                text = 'Sedang Berlangsung';
            } else if (currentTime > waktuSelesai) {
                badgeClass = 'bg-success';
                icon = 'bi-check-circle-fill';
                text = 'Selesai';
            }
            
            badge.innerHTML = `<span class="badge ${badgeClass}"><i class="bi ${icon} me-1"></i>${text}</span>`;
        });
    }
    
    // Update status jadwal saat load
    updateJadwalStatus();
    
    // Update status jadwal setiap menit
    setInterval(updateJadwalStatus, 60000); // Update setiap 60 detik (1 menit)
});
</script>
<?php endif; ?>

<script>
// Update waktu setiap detik di dashboard dan hitung status presensi berdasarkan waktu CLIENT
document.addEventListener('DOMContentLoaded', function() {
    const timeElement = document.getElementById('dashboardCurrentTime');
    
    // Config presensi dari server (dikirim dari PHP)
    // Waktu dalam detik dikonversi dari config PHP
    <?php if (isset($presensiTimeConfig) && $presensiTimeConfig && is_array($presensiTimeConfig)): ?>
    // Debug: Log nilai dari server (dari database)
    console.log('Presensi Config dari Server (Database):', {
        startMasuk: <?= isset($presensiTimeConfig['startMasuk']) ? (int)$presensiTimeConfig['startMasuk'] : 'null' ?>,
        endMasuk: <?= isset($presensiTimeConfig['endMasuk']) ? (int)$presensiTimeConfig['endMasuk'] : 'null' ?>,
        masukSelesai: '<?= isset($presensiTimeConfig['masukSelesai']) ? addslashes($presensiTimeConfig['masukSelesai']) : 'NULL' ?>'
    });
    const presensiConfig = {
        startMasuk: <?= isset($presensiTimeConfig['startMasuk']) && $presensiTimeConfig['startMasuk'] > 0 ? (int)$presensiTimeConfig['startMasuk'] : 23400 ?>,  // 06:30 = 23400 detik
        endMasuk: <?= isset($presensiTimeConfig['endMasuk']) && $presensiTimeConfig['endMasuk'] > 0 ? (int)$presensiTimeConfig['endMasuk'] : 32400 ?>,      // 09:00 = 32400 detik (harus dari database)
        startPulang: <?= isset($presensiTimeConfig['startPulang']) && $presensiTimeConfig['startPulang'] > 0 ? (int)$presensiTimeConfig['startPulang'] : 39600 ?>, // 11:00 = 39600 detik
        endPulang: <?= isset($presensiTimeConfig['endPulang']) && $presensiTimeConfig['endPulang'] > 0 ? (int)$presensiTimeConfig['endPulang'] : 50400 ?>,     // 14:00 = 50400 detik
        sudahMasuk: <?= ($sudahMasuk ?? false) ? 'true' : 'false' ?>,
        sudahPulang: <?= ($sudahPulang ?? false) ? 'true' : 'false' ?>,
        waktuMasuk: '<?= isset($presensiHariIni['waktu_masuk']) ? addslashes($presensiHariIni['waktu_masuk']) : '' ?>',
        statusMasuk: '<?= isset($presensiHariIni['status_masuk']) ? addslashes($presensiHariIni['status_masuk']) : '' ?>',
        waktuPulang: '<?= isset($presensiHariIni['waktu_pulang']) ? addslashes($presensiHariIni['waktu_pulang']) : '' ?>',
        rentangWaktu: '<?= isset($rentangWaktuStr) ? addslashes($rentangWaktuStr) : '06:30 - 14:00' ?>',
        masukMulai: '<?= isset($presensiTimeConfig['masukMulai']) ? addslashes($presensiTimeConfig['masukMulai']) : '06:30' ?>',
        masukSelesai: '<?= isset($presensiTimeConfig['masukSelesai']) ? addslashes($presensiTimeConfig['masukSelesai']) : '09:00' ?>',
        pulangMulai: '<?= isset($presensiTimeConfig['pulangMulai']) ? addslashes($presensiTimeConfig['pulangMulai']) : '11:00' ?>',
        pulangSelesai: '<?= isset($presensiTimeConfig['pulangSelesai']) ? addslashes($presensiTimeConfig['pulangSelesai']) : '14:00' ?>'
    };
    <?php else: ?>
    // Fallback jika config tidak tersedia
    const presensiConfig = {
        startMasuk: 23400,  // 06:30:00
        endMasuk: 32400,    // 09:00:00 (diupdate dari 08:00 untuk konsistensi dengan database)
        startPulang: 39600, // 11:00:00 (diupdate dari 10:00 untuk konsistensi dengan database)
        endPulang: 50400,   // 14:00:00
        sudahMasuk: <?= ($sudahMasuk ?? false) ? 'true' : 'false' ?>,
        sudahPulang: <?= ($sudahPulang ?? false) ? 'true' : 'false' ?>,
        waktuMasuk: '<?= isset($presensiHariIni['waktu_masuk']) ? addslashes($presensiHariIni['waktu_masuk']) : '' ?>',
        statusMasuk: '<?= isset($presensiHariIni['status_masuk']) ? addslashes($presensiHariIni['status_masuk']) : '' ?>',
        waktuPulang: '<?= isset($presensiHariIni['waktu_pulang']) ? addslashes($presensiHariIni['waktu_pulang']) : '' ?>',
        rentangWaktu: '<?= isset($rentangWaktuStr) ? addslashes($rentangWaktuStr) : '06:30 - 14:00' ?>',
        masukMulai: '06:30',
        masukSelesai: '09:00', // Diupdate dari 08:00
        pulangMulai: '11:00', // Diupdate dari 10:00
        pulangSelesai: '14:00'
    };
    <?php endif; ?>
    
    // Validasi dan pastikan semua nilai ada (jika undefined, gunakan default)
    // CATATAN: Fallback ini hanya digunakan jika nilai dari PHP tidak tersedia
    // Seharusnya nilai dari database (melalui PHP) selalu tersedia
    if (typeof presensiConfig.startMasuk === 'undefined' || presensiConfig.startMasuk === null || presensiConfig.startMasuk <= 0) {
        presensiConfig.startMasuk = 23400; // 06:30:00
        console.warn('presensiConfig.startMasuk menggunakan default 06:30 karena nilai dari server tidak valid');
    }
    if (typeof presensiConfig.endMasuk === 'undefined' || presensiConfig.endMasuk === null || presensiConfig.endMasuk <= 0) {
        presensiConfig.endMasuk = 32400; // 09:00:00 (default fallback)
        console.warn('presensiConfig.endMasuk menggunakan default 09:00 karena nilai dari server tidak valid. Nilai dari server: ' + (typeof presensiConfig.endMasuk !== 'undefined' ? presensiConfig.endMasuk : 'undefined'));
    } else {
        console.log('presensiConfig.endMasuk dari server: ' + presensiConfig.endMasuk + ' detik (' + presensiConfig.masukSelesai + ') - 09:00 = 32400 detik');
    }
    if (typeof presensiConfig.startPulang === 'undefined' || presensiConfig.startPulang === null || presensiConfig.startPulang <= 0) {
        presensiConfig.startPulang = 39600; // 11:00:00 (diupdate dari 10:00 untuk konsistensi dengan database)
        console.warn('presensiConfig.startPulang menggunakan default 11:00 karena nilai dari server tidak valid');
    }
    if (typeof presensiConfig.endPulang === 'undefined' || presensiConfig.endPulang === null || presensiConfig.endPulang <= 0) {
        presensiConfig.endPulang = 50400; // 14:00:00
        console.warn('presensiConfig.endPulang menggunakan default 14:00 karena nilai dari server tidak valid');
    }
    
    // Pastikan waktu format tersedia
    if (!presensiConfig.masukMulai || !presensiConfig.masukSelesai) {
        presensiConfig.masukMulai = presensiConfig.masukMulai || '06:30';
        presensiConfig.masukSelesai = presensiConfig.masukSelesai || '09:00'; // Diupdate dari 08:00
        presensiConfig.pulangMulai = presensiConfig.pulangMulai || '11:00'; // Diupdate dari 10:00
        presensiConfig.pulangSelesai = presensiConfig.pulangSelesai || '14:00';
        console.warn('presensiConfig waktu format menggunakan default karena nilai dari server tidak valid');
    }
    
    // Helper: convert time to seconds
    function timeToSeconds(hour, minute, second) {
        return (hour * 3600) + (minute * 60) + second;
    }
    
    // Helper: get current time in seconds
    function getCurrentTimeInSeconds() {
        const now = new Date();
        return timeToSeconds(now.getHours(), now.getMinutes(), now.getSeconds());
    }
    
    // Determine status based on current time (CLIENT time)
    function getPresensiStatus() {
        const timeInSeconds = getCurrentTimeInSeconds();
        const status = {
            type: '',
            message: '',
            showButton: false,
            buttonText: '',
            buttonUrl: '',
            alertClass: 'secondary',
            icon: 'bi-clock'
        };
        
        // 1. 06:30 - 08:00: Waktu presensi masuk
        if (timeInSeconds >= presensiConfig.startMasuk && timeInSeconds < presensiConfig.endMasuk) {
            if (presensiConfig.sudahMasuk) {
                status.type = 'masuk';
                const statusText = presensiConfig.statusMasuk === 'terlambat' ? ' (Terlambat)' : ' (Tepat Waktu)';
                status.message = 'Anda sudah melakukan presensi masuk pada pukul ' + presensiConfig.waktuMasuk + statusText;
                status.alertClass = 'success';
                status.icon = 'bi-check-circle';
            } else {
                status.type = 'masuk';
                status.message = 'Waktu presensi masuk: ' + presensiConfig.masukMulai + ' - ' + presensiConfig.masukSelesai;
                status.showButton = true;
                status.buttonText = 'Presensi Masuk';
                status.buttonUrl = '<?= base_url('absensi') ?>';
                status.alertClass = 'primary';
                status.icon = 'bi-box-arrow-in-right';
            }
        }
        // 2. Setelah endMasuk (biasanya 09:00) sampai startPulang (11:00): Waktu presensi masuk sudah berakhir
        else if (timeInSeconds >= presensiConfig.endMasuk && timeInSeconds < presensiConfig.startPulang) {
            status.type = 'masuk_berakhir';
            status.message = 'Waktu presensi masuk sudah berakhir';
            if (presensiConfig.sudahMasuk) {
                const statusText = presensiConfig.statusMasuk === 'terlambat' ? ' (Terlambat)' : ' (Tepat Waktu)';
                status.message += '. Anda sudah melakukan presensi masuk pada pukul ' + presensiConfig.waktuMasuk + statusText;
            }
            status.alertClass = 'warning';
            status.icon = 'bi-exclamation-triangle';
        }
        // 3. 11:00 - 14:00: Waktu presensi pulang
        else if (timeInSeconds >= presensiConfig.startPulang && timeInSeconds < presensiConfig.endPulang) {
            if (presensiConfig.sudahPulang) {
                status.type = 'pulang';
                status.message = 'Anda telah melakukan presensi pulang pada pukul ' + presensiConfig.waktuPulang;
                status.alertClass = 'success';
                status.icon = 'bi-check-circle';
            } else {
                status.type = 'pulang';
                status.message = 'Waktu presensi pulang: ' + presensiConfig.pulangMulai + ' - ' + presensiConfig.pulangSelesai;
                status.showButton = true;
                status.buttonText = 'Presensi Pulang';
                status.buttonUrl = '<?= base_url('absensi/pulang') ?>';
                status.alertClass = 'primary';
                status.icon = 'bi-box-arrow-left';
            }
        }
        // 4. 14:00 - 23:59:59: Waktu presensi pulang sudah berakhir
        else if (timeInSeconds >= presensiConfig.endPulang) {
            status.type = 'pulang_berakhir';
            status.message = 'Waktu presensi pulang sudah berakhir';
            if (presensiConfig.sudahPulang) {
                status.message += '. Anda telah melakukan presensi pulang pada pukul ' + presensiConfig.waktuPulang;
            }
            status.alertClass = 'warning';
            status.icon = 'bi-exclamation-triangle';
        }
        // 5. 00:00 - 06:30: Waktu absensi masuk belum dimulai
        else {
            status.type = 'belum_mulai';
            status.message = 'Waktu absensi masuk belum dimulai. Waktu presensi: ' + presensiConfig.rentangWaktu;
            status.alertClass = 'secondary';
            status.icon = 'bi-clock';
        }
        
        return status;
    }
    
    // Update time and status
    function updateDashboardTimeAndStatus() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
        
        if (timeElement) {
            timeElement.textContent = timeString;
        }
        
        // Update status based on CLIENT time
        const statusCard = document.getElementById('presensiStatusCard');
        const statusMessage = document.getElementById('presensiStatusMessage');
        const statusButton = document.getElementById('presensiStatusButton');
        const statusButtonText = document.getElementById('presensiStatusButtonText');
        const statusIcon = document.getElementById('presensiStatusIcon');
        const statusCardHeader = document.getElementById('presensiStatusCardHeader');
        
        if (statusCard && statusMessage) {
            const status = getPresensiStatus();
            
            // Update message
            statusMessage.textContent = status.message;
            
            // Update button
            if (statusButton && statusButtonText) {
                if (status.showButton) {
                    statusButtonText.textContent = status.buttonText;
                    statusButton.href = status.buttonUrl;
                    statusButton.style.display = 'inline-block';
                } else {
                    statusButton.style.display = 'none';
                }
            }
            
            // Update card classes
            statusCard.className = 'card border-' + status.alertClass + ' shadow-sm';
            if (statusCardHeader) {
                statusCardHeader.className = 'card-header bg-' + status.alertClass + ' text-white d-flex justify-content-between align-items-center';
            }
            
            // Update icon
            if (statusIcon) {
                statusIcon.className = 'bi ' + status.icon + ' me-3';
                statusIcon.style.fontSize = '2rem';
                statusIcon.style.color = 'var(--bs-' + status.alertClass + ')';
            }
        }
    }
    
    // Update every second
    setInterval(updateDashboardTimeAndStatus, 1000);
    updateDashboardTimeAndStatus(); // Initial update
});
</script>


<!-- User Info Card -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle me-2"></i>Informasi User
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong>Nama:</strong></td>
                        <td><?= htmlspecialchars($user['nama'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Username:</strong></td>
                        <td><?= htmlspecialchars($user['username'] ?? $user['nomor_hp'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td><?= htmlspecialchars($user['email'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Jenis User:</strong></td>
                        <td>
                            <span class="badge bg-primary">
                                <?= ucfirst(str_replace('_', ' ', $user['jenis_user'] ?? '-')) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Roles:</strong></td>
                        <td>
                            <?php if (!empty($user['roles'])): ?>
                                <?php foreach ($user['roles'] as $role): ?>
                                    <span class="badge bg-info me-1">
                                        <?= ucfirst(str_replace('_', ' ', $role)) ?>
                                    </span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>Aktivitas Terakhir
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item border-0 px-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <i class="bi bi-box-arrow-in-right text-success me-2"></i>
                                <strong>Login Terakhir</strong>
                            </div>
                            <small class="text-muted">Baru saja</small>
                        </div>
                    </div>
                    <div class="list-group-item border-0 px-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <i class="bi bi-calendar-check text-primary me-2"></i>
                                <strong>Hari Ini</strong>
                            </div>
                            <small class="text-muted"><?= date('d/m/Y') ?></small>
                        </div>
                    </div>
                    <div class="list-group-item border-0 px-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <i class="bi bi-clock text-info me-2"></i>
                                <strong>Waktu</strong>
                            </div>
                            <small class="text-muted"><?= date('H:i:s') ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<?php if (Auth::hasRole('admin')): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-lightning-fill me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('users') ?>" class="btn btn-outline-primary w-100 p-3">
                            <i class="bi bi-person-plus-fill d-block mb-2" style="font-size: 2rem;"></i>
                            <strong>Tambah User</strong>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('users') ?>" class="btn btn-outline-success w-100 p-3">
                            <i class="bi bi-people-fill d-block mb-2" style="font-size: 2rem;"></i>
                            <strong>Manajemen User</strong>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('roles') ?>" class="btn btn-outline-warning w-100 p-3">
                            <i class="bi bi-shield-check d-block mb-2" style="font-size: 2rem;"></i>
                            <strong>Manajemen Role</strong>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('settings') ?>" class="btn btn-outline-info w-100 p-3">
                            <i class="bi bi-gear-fill d-block mb-2" style="font-size: 2rem;"></i>
                            <strong>Pengaturan</strong>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

