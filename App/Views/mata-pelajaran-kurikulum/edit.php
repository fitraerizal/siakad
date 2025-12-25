<?php
// Extract variables
$subject = $subject ?? [];
$teachers = $teachers ?? [];
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Edit Mata Pelajaran</h2>
        <p class="text-muted">Edit data mata pelajaran</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('matapelajarankurikulum') ?>" class="btn btn-secondary">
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
                <form method="POST" action="<?= base_url('matapelajarankurikulum/update/' . $subject['id']) ?>" id="subjectForm">
                    <?= CSRF::field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kode_mapel" class="form-label">
                                Kode Mata Pelajaran <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" 
                                   value="<?= htmlspecialchars($subject['kode_mapel'] ?? '') ?>" required 
                                   style="text-transform: uppercase;">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="nama_mapel" class="form-label">
                                Nama Mata Pelajaran <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" 
                                   value="<?= htmlspecialchars($subject['nama_mapel'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="wajib" <?= ($subject['kelompok'] ?? '') === 'wajib' ? 'selected' : '' ?>>Mata Pelajaran Wajib</option>
                                <option value="pilihan" <?= ($subject['kelompok'] ?? '') === 'pilihan' ? 'selected' : '' ?>>Mata Pelajaran Pilihan</option>
                                <option value="muatan_lokal" <?= ($subject['kelompok'] ?? '') === 'muatan_lokal' ? 'selected' : '' ?>>Mata Pelajaran Muatan Lokal</option>
                            </select>
                            <small class="form-text text-muted">
                                <strong>Mata Pelajaran Wajib:</strong> Mata pelajaran yang wajib diikuti semua siswa<br>
                                <strong>Mata Pelajaran Pilihan:</strong> Mata pelajaran yang dapat dipilih siswa<br>
                                <strong>Mata Pelajaran Muatan Lokal:</strong> Mata pelajaran muatan lokal sesuai daerah
                            </small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="aktif" <?= ($subject['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= ($subject['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?= htmlspecialchars($subject['keterangan'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Update Mata Pelajaran
                            </button>
                            <a href="<?= base_url('matapelajarankurikulum') ?>" class="btn btn-secondary">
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
                <h5 class="mb-0">Guru Pengajar</h5>
            </div>
            <div class="card-body">
                <?php if (empty($teachers)): ?>
                    <p class="text-muted mb-0">Belum ada guru yang mengajar mata pelajaran ini</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($teachers as $teacher): ?>
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($teacher['nama']) ?></strong>
                                        <?php if ($teacher['nama_kelas']): ?>
                                            <br><small class="text-muted">Kelas: <?= htmlspecialchars($teacher['nama_kelas']) ?></small>
                                        <?php endif; ?>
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

<script>
document.getElementById('kode_mapel').addEventListener('input', function(e) {
    this.value = this.value.toUpperCase();
});
</script>

