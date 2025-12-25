<?php
// Extract variables
$tahun = $tahun ?? date('Y');
$stats = $stats ?? [];
$export = $export ?? '';
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Laporan Tahunan</h2>
        <p class="text-muted">Ringkasan laporan kegiatan tahunan</p>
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
        <form method="GET" action="<?= base_url('reports/tahunan') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="tahun" class="form-label">Tahun</label>
                <input type="number" class="form-control" id="tahun" name="tahun" 
                       value="<?= htmlspecialchars($tahun) ?>" min="2020" max="2100">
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
                        <li><a class="dropdown-item" href="<?= base_url('reports/tahunan?tahun=' . $tahun . '&export=pdf') ?>">
                            <i class="bi bi-file-pdf me-2"></i>Export PDF
                        </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('reports/tahunan?tahun=' . $tahun . '&export=excel') ?>">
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
                        <h6 class="card-subtitle mb-2">Total Kelas</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_kelas'] ?? 0) ?></h3>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-book"></i>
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
                        <h6 class="card-subtitle mb-2">Total Mapel</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_mata_pelajaran'] ?? 0) ?></h3>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-journal-text"></i>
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
            <i class="bi bi-calendar-year me-2"></i>Laporan Tahunan
            - Tahun <?= $tahun ?>
        </h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Laporan Tahunan</strong><br>
            Ringkasan kegiatan tahunan akan ditampilkan di sini setelah data lengkap tersedia.
        </div>
        
        <div class="alert alert-warning">
            <h6><i class="bi bi-exclamation-triangle me-2"></i>Catatan untuk Developer:</h6>
            <p class="mb-0">
                Untuk menampilkan data laporan tahunan lengkap, pastikan semua tabel terkait sudah dibuat:
            </p>
            <ul class="mb-0 mt-2">
                <li>Tabel <code>siswa</code> - Data siswa</li>
                <li>Tabel <code>guru</code> - Data guru</li>
                <li>Tabel <code>kelas</code> - Data kelas</li>
                <li>Tabel <code>mata_pelajaran</code> - Data mata pelajaran</li>
                <li>Tabel <code>absensi</code> - Data absensi</li>
                <li>Tabel <code>nilai</code> - Data nilai</li>
            </ul>
        </div>
    </div>
</div>

