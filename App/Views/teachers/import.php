<?php
// Extract variables
$error = $error ?? null;
$success = $success ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Import Guru dari Excel</h2>
        <p class="text-muted">Import data guru dari file Excel (CSV, XLS, XLSX)</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('teachers') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= $error ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Upload File Excel</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('teachers/processImport') ?>" enctype="multipart/form-data" id="importForm">
                    <?= CSRF::field() ?>
                    
                    <div class="mb-3">
                        <label for="excel_file" class="form-label">
                            Pilih File Excel <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="excel_file" name="excel_file" 
                               accept=".csv,.xls,.xlsx" required>
                        <small class="form-text text-muted">
                            Format yang didukung: CSV, XLS, XLSX (Maksimal 5MB)
                        </small>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle me-2"></i>Format File Excel:</h6>
                        <p class="mb-2">Baris pertama adalah header, data dimulai dari baris kedua.</p>
                        <p class="mb-0">Kolom yang diperlukan (urutan):</p>
                        <ol class="mb-0">
                            <li><strong>Nomor HP</strong> (wajib)</li>
                            <li><strong>Nama</strong> (wajib)</li>
                            <li>Email</li>
                            <li>Password (default: password123)</li>
                            <li>Roles (comma separated, contoh: guru_mapel,wali_kelas, default: guru_mapel)</li>
                            <li>Status (default: aktif)</li>
                        </ol>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="bi bi-exclamation-triangle me-2"></i>Catatan:</h6>
                        <ul class="mb-0">
                            <li>Nomor HP harus unik, jika sudah ada akan diabaikan</li>
                            <li>Jika role tidak ditemukan, akan diabaikan</li>
                            <li>Untuk membaca file XLS/XLSX, mohon install PhpSpreadsheet: <code>composer require phpoffice/phpspreadsheet</code></li>
                            <li>Alternatif: Gunakan format CSV yang lebih sederhana</li>
                        </ul>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-2"></i>Import Data
                    </button>
                    <a href="<?= base_url('teachers') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Roles Tersedia</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0">guru_mapel</li>
                    <li class="list-group-item px-0">guru_wali</li>
                    <li class="list-group-item px-0">wali_kelas</li>
                    <li class="list-group-item px-0">guru_bk</li>
                    <li class="list-group-item px-0">wakil_kepala_sekolah_kurikulum</li>
                    <li class="list-group-item px-0">wakil_kepala_sekolah_kesiswaan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

