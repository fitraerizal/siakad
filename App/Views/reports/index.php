<?php
// Extract variables
$user = $user ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Laporan</h2>
        <p class="text-muted">Pilih jenis laporan yang ingin Anda lihat</p>
    </div>
</div>

<div class="row">
    <!-- Laporan Absensi Siswa -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-calendar-check" style="font-size: 3rem; color: #667eea;"></i>
                </div>
                <h5 class="card-title">Laporan Absensi Siswa</h5>
                <p class="card-text text-muted">Laporan kehadiran dan absensi siswa per periode</p>
                <a href="<?= base_url('reports/absensi_siswa') ?>" class="btn btn-primary">
                    <i class="bi bi-eye me-2"></i>Lihat Laporan
                </a>
            </div>
        </div>
    </div>
    
    <!-- Laporan Nilai Siswa -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-clipboard-data" style="font-size: 3rem; color: #764ba2;"></i>
                </div>
                <h5 class="card-title">Laporan Nilai Siswa</h5>
                <p class="card-text text-muted">Laporan nilai dan rapor siswa per semester</p>
                <a href="<?= base_url('reports/nilai_siswa') ?>" class="btn btn-primary">
                    <i class="bi bi-eye me-2"></i>Lihat Laporan
                </a>
            </div>
        </div>
    </div>
    
    <!-- Laporan Kehadiran Guru -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-people" style="font-size: 3rem; color: #f093fb;"></i>
                </div>
                <h5 class="card-title">Laporan Kehadiran Guru</h5>
                <p class="card-text text-muted">Laporan kehadiran dan aktivitas guru</p>
                <a href="<?= base_url('reports/kehadiran_guru') ?>" class="btn btn-primary">
                    <i class="bi bi-eye me-2"></i>Lihat Laporan
                </a>
            </div>
        </div>
    </div>
    
    <!-- Laporan Bulanan -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-calendar-month" style="font-size: 3rem; color: #4facfe;"></i>
                </div>
                <h5 class="card-title">Laporan Bulanan</h5>
                <p class="card-text text-muted">Ringkasan laporan kegiatan bulanan</p>
                <a href="<?= base_url('reports/bulanan') ?>" class="btn btn-primary">
                    <i class="bi bi-eye me-2"></i>Lihat Laporan
                </a>
            </div>
        </div>
    </div>
    
    <!-- Laporan Tahunan -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-calendar-year" style="font-size: 3rem; color: #43e97b;"></i>
                </div>
                <h5 class="card-title">Laporan Tahunan</h5>
                <p class="card-text text-muted">Ringkasan laporan kegiatan tahunan</p>
                <a href="<?= base_url('reports/tahunan') ?>" class="btn btn-primary">
                    <i class="bi bi-eye me-2"></i>Lihat Laporan
                </a>
            </div>
        </div>
    </div>
    
    <!-- Placeholder untuk laporan lainnya -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100 border-dashed">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-plus-circle" style="font-size: 3rem; color: #dee2e6;"></i>
                </div>
                <h5 class="card-title text-muted">Laporan Lainnya</h5>
                <p class="card-text text-muted">Laporan tambahan akan ditambahkan sesuai kebutuhan</p>
            </div>
        </div>
    </div>
</div>

<style>
.border-dashed {
    border: 2px dashed #dee2e6 !important;
}
</style>

