<?php
// Extract variables
$guruList = $guruList ?? [];
$hariList = $hariList ?? [];
$tahunAjaran = $tahunAjaran ?? '';
$error = flash('error');
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Tambah Jadwal Piket Guru</h2>
        <p class="text-muted">Tambahkan jadwal piket guru baru</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('piket') ?>" class="btn btn-secondary">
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
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-plus-circle-fill me-2"></i>Form Tambah Jadwal Piket</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('piket/store') ?>">
            <?= CSRF::field() ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tahun_ajaran" class="form-label">
                        Tahun Ajaran <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                           value="<?= htmlspecialchars($tahunAjaran) ?>" 
                           pattern="\d{4}/\d{4}" 
                           placeholder="2024/2025" required>
                    <small class="text-muted">Format: YYYY/YYYY (contoh: 2024/2025)</small>
                </div>
                
                <div class="col-md-6">
                    <label for="semester" class="form-label">
                        Semester <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="semester" name="semester" required>
                        <option value="1" selected>Semester 1</option>
                        <option value="2">Semester 2</option>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="guru_id" class="form-label">
                        Guru <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="guru_id" name="guru_id" required>
                        <option value="">Pilih Guru</option>
                        <?php foreach ($guruList as $guru): ?>
                            <option value="<?= $guru['id'] ?>">
                                <?= htmlspecialchars($guru['nama']) ?>
                                <?php if (!empty($guru['nomor_hp'])): ?>
                                    - <?= htmlspecialchars($guru['nomor_hp']) ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="hari" class="form-label">
                        Hari <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="hari" name="hari" required>
                        <option value="">Pilih Hari</option>
                        <?php foreach ($hariList as $h): ?>
                            <option value="<?= htmlspecialchars($h) ?>"><?= htmlspecialchars($h) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="aktif" selected>Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Catatan:</strong>
                <ul class="mb-0">
                    <li>Sistem akan memeriksa duplikasi jadwal piket (guru yang sama pada hari yang sama untuk tahun ajaran dan semester yang sama)</li>
                    <li>Setiap guru hanya bisa memiliki 1 jadwal piket per hari untuk setiap tahun ajaran dan semester</li>
                    <li>Jadwal piket dapat diatur untuk semester 1 atau semester 2</li>
                </ul>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="<?= base_url('piket') ?>" class="btn btn-secondary me-2">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

