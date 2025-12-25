<?php
// Extract variables
$class = $class ?? [];
$teachers = $teachers ?? [];
$students = $students ?? [];
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Edit Kelas</h2>
        <p class="text-muted">Edit data kelas</p>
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

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= base_url('classes/update/' . $class['id']) ?>" id="classForm">
                    <?= CSRF::field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_kelas" class="form-label">
                                Nama Kelas <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" 
                                   value="<?= htmlspecialchars($class['nama_kelas'] ?? '') ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tingkat" class="form-label">
                                Tingkat <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="tingkat" name="tingkat" required>
                                <option value="">Pilih Tingkat</option>
                                <option value="7" <?= ($class['tingkat'] ?? '') === '7' ? 'selected' : '' ?>>Kelas 7</option>
                                <option value="8" <?= ($class['tingkat'] ?? '') === '8' ? 'selected' : '' ?>>Kelas 8</option>
                                <option value="9" <?= ($class['tingkat'] ?? '') === '9' ? 'selected' : '' ?>>Kelas 9</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jurusan" class="form-label">Jurusan</label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" 
                                   value="<?= htmlspecialchars($class['jurusan'] ?? '') ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                            <select class="form-select" id="wali_kelas_id" name="wali_kelas_id">
                                <option value="">Pilih Wali Kelas</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?= $teacher['id'] ?>" 
                                            <?= ($class['wali_kelas_id'] ?? '') == $teacher['id'] ? 'selected' : '' ?>>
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
                                   value="<?= htmlspecialchars($class['kapasitas'] ?? 40) ?>" min="1" max="50">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                            <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                                   value="<?= htmlspecialchars($class['tahun_ajaran'] ?? '') ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="aktif" <?= ($class['status'] ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= ($class['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Update Kelas
                            </button>
                            <a href="<?= base_url('classes') ?>" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Siswa dalam Kelas</h5>
            </div>
            <div class="card-body">
                <?php if (empty($students)): ?>
                    <p class="text-muted mb-0">Belum ada siswa dalam kelas ini</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($students as $student): ?>
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($student['nama']) ?></strong>
                                        <br><small class="text-muted">NIS: <?= htmlspecialchars($student['nis']) ?></small>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

