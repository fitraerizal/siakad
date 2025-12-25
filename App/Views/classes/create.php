<?php
// Extract variables
$teachers = $teachers ?? [];
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Tambah Kelas Baru</h2>
        <p class="text-muted">Buat kelas baru untuk sistem</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('classes') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= base_url('classes/store') ?>" id="classForm">
            <?= CSRF::field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_kelas" class="form-label">
                        Nama Kelas <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" 
                           placeholder="Contoh: 7A, 8B, 9C" required>
                    <small class="form-text text-muted">Contoh: 7A, 8B, 9C</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="tingkat" class="form-label">
                        Tingkat <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="tingkat" name="tingkat" required>
                        <option value="">Pilih Tingkat</option>
                        <option value="7">Kelas 7</option>
                        <option value="8">Kelas 8</option>
                        <option value="9">Kelas 9</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input type="text" class="form-control" id="jurusan" name="jurusan" 
                           placeholder="Contoh: IPA, IPS">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                    <select class="form-select" id="wali_kelas_id" name="wali_kelas_id">
                        <option value="">Pilih Wali Kelas</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?= $teacher['id'] ?>">
                                <?= htmlspecialchars($teacher['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="kapasitas" class="form-label">Kapasitas</label>
                    <input type="number" class="form-control" id="kapasitas" name="kapasitas" 
                           value="40" min="1" max="50">
                    <small class="form-text text-muted">Default: 40 siswa</small>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                    <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                           placeholder="Contoh: 2024/2025" 
                           value="<?= date('Y') . '/' . (date('Y') + 1) ?>">
                    <small class="form-text text-muted">Format: YYYY/YYYY</small>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="aktif" selected>Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Simpan Kelas
                    </button>
                    <a href="<?= base_url('classes') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

