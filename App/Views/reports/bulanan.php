<?php
// Extract variables
$bulan = $bulan ?? date('Y-m');
$stats = $stats ?? [];
$export = $export ?? '';
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Laporan Bulanan</h2>
        <p class="text-muted">Ringkasan laporan kegiatan bulanan</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('reports') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('reports/bulanan') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="bulan" class="form-label">Bulan</label>
                <input type="month" class="form-control" id="bulan" name="bulan" 
                       value="<?= htmlspecialchars($bulan) ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-download me-2"></i>Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('reports/bulanan?bulan=' . $bulan . '&export=pdf') ?>">
                            <i class="bi bi-file-pdf me-2"></i>Export PDF
                        </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('reports/bulanan?bulan=' . $bulan . '&export=excel') ?>">
                            <i class="bi bi-file-excel me-2"></i>Export Excel
                        </a></li>
                    </ul>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Siswa</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_siswa'] ?? 0) ?></h3>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Guru</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_guru'] ?? 0) ?></h3>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Absensi</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_absensi'] ?? 0) ?></h3>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Nilai</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_nilai'] ?? 0) ?></h3>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laporan -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="bi bi-calendar-month me-2"></i>Laporan Bulanan
            <?php if ($bulan): ?>
                - <?= date('F Y', strtotime($bulan . '-01')) ?>
            <?php endif; ?>
        </h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Laporan Bulanan</strong><br>
            Ringkasan kegiatan bulanan akan ditampilkan di sini setelah data lengkap tersedia.
        </div>
        
        <div class="alert alert-warning">
            <h6><i class="bi bi-exclamation-triangle me-2"></i>Catatan untuk Developer:</h6>
            <p class="mb-0">
                Untuk menampilkan data laporan bulanan lengkap, pastikan semua tabel terkait sudah dibuat:
            </p>
            <ul class="mb-0 mt-2">
                <li>Tabel <code>siswa</code> - Data siswa</li>
                <li>Tabel <code>guru</code> - Data guru</li>
                <li>Tabel <code>absensi</code> - Data absensi</li>
                <li>Tabel <code>nilai</code> - Data nilai</li>
                <li>Tabel <code>kelas</code> - Data kelas</li>
            </ul>
        </div>
    </div>
</div>

