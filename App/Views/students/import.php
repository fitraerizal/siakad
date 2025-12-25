<?php
// Extract variables
$classes = $classes ?? [];
$error = $error ?? null;
$success = $success ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Import Siswa dari Excel</h2>
        <p class="text-muted">Import data siswa dari file Excel (CSV, XLS, XLSX)</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('students') ?>" class="btn btn-secondary">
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
                <form method="POST" action="<?= base_url('students/processImport') ?>" enctype="multipart/form-data" id="importForm">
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
                            <li><strong>NIS</strong> (opsional, akan auto-generate jika kosong)</li>
                            <li><strong>NISN</strong> (wajib)</li>
                            <li><strong>Nama</strong> (wajib)</li>
                            <li>Jenis Kelamin (L/P, opsional, default: L)</li>
                            <li>Tempat Lahir (opsional)</li>
                            <li>Tanggal Lahir (format: YYYY-MM-DD atau DD/MM/YYYY, opsional)</li>
                            <li>Alamat (opsional)</li>
                            <li>Nomor HP (opsional)</li>
                            <li><strong>Nomor HP Ortu</strong> (wajib)</li>
                            <li>Email (opsional)</li>
                            <li>Agama (default: Islam, opsional)</li>
                            <li><strong>Kelas</strong> (nama kelas, contoh: 7A, VII-1, wajib)</li>
                            <li>Status (default: aktif, opsional)</li>
                            <li>Tahun Masuk (default: tahun sekarang, opsional)</li>
                        </ol>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="bi bi-exclamation-triangle me-2"></i>Catatan:</h6>
                        <ul class="mb-0">
                            <li><strong>Field wajib:</strong> NISN, Nama, Kelas, Nomor HP Ortu</li>
                            <li><strong>NIS:</strong> Opsional, akan auto-generate jika kosong (format: TahunMasuk + 4 digit terakhir NISN)</li>
                            <li><strong>Kelas:</strong> Harus sesuai dengan nama kelas yang ada di sistem (contoh: 7A, VII-1, 8B)</li>
                            <li>Jika kelas tidak ditemukan, import akan gagal untuk baris tersebut</li>
                            <li>Format tanggal lahir: YYYY-MM-DD atau DD/MM/YYYY</li>
                            <li>Untuk membaca file XLS/XLSX, mohon install PhpSpreadsheet: <code>composer require phpoffice/phpspreadsheet</code></li>
                            <li>Alternatif: Gunakan format CSV yang lebih sederhana</li>
                        </ul>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-2"></i>Import Data
                    </button>
                    <a href="<?= base_url('students') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Template Excel</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Download template Excel untuk memudahkan input data.</p>
                <a href="<?= base_url('students/downloadTemplate') ?>" class="btn btn-outline-primary w-100">
                    <i class="bi bi-download me-2"></i>Download Template
                </a>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Kelas Tersedia</h5>
            </div>
            <div class="card-body">
                <?php if (empty($classes)): ?>
                    <p class="text-muted mb-0">Belum ada kelas</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($classes as $class): ?>
                            <li class="list-group-item px-0">
                                <?= htmlspecialchars($class['nama_kelas']) ?> (Kelas <?= $class['tingkat'] ?>)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

