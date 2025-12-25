<?php
// Extract variables
$student = $student ?? [];
$classes = $classes ?? [];
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Edit Siswa</h2>
        <p class="text-muted">Edit data siswa</p>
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
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= base_url('students/update/' . $student['id']) ?>" id="studentForm">
            <?= CSRF::field() ?>
            
            <h5 class="mb-3">Data Pribadi</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="nis" class="form-label">
                        NIS <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nis" name="nis" 
                           value="<?= htmlspecialchars($student['nis'] ?? '') ?>" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="nisn" class="form-label">NISN</label>
                    <input type="text" class="form-control" id="nisn" name="nisn" 
                           value="<?= htmlspecialchars($student['nisn'] ?? '') ?>">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="nama" class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama" name="nama" 
                           value="<?= htmlspecialchars($student['nama'] ?? '') ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="jenis_kelamin" class="form-label">
                        Jenis Kelamin <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L" <?= ($student['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= ($student['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" 
                           value="<?= htmlspecialchars($student['tempat_lahir'] ?? '') ?>">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" 
                           value="<?= htmlspecialchars($student['tanggal_lahir'] ?? '') ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="agama" class="form-label">Agama</label>
                    <select class="form-select" id="agama" name="agama">
                        <option value="Islam" <?= ($student['agama'] ?? 'Islam') === 'Islam' ? 'selected' : '' ?>>Islam</option>
                        <option value="Kristen" <?= ($student['agama'] ?? '') === 'Kristen' ? 'selected' : '' ?>>Kristen</option>
                        <option value="Katolik" <?= ($student['agama'] ?? '') === 'Katolik' ? 'selected' : '' ?>>Katolik</option>
                        <option value="Hindu" <?= ($student['agama'] ?? '') === 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                        <option value="Budha" <?= ($student['agama'] ?? '') === 'Budha' ? 'selected' : '' ?>>Budha</option>
                        <option value="Konghucu" <?= ($student['agama'] ?? '') === 'Konghucu' ? 'selected' : '' ?>>Konghucu</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?= htmlspecialchars($student['email'] ?? '') ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= htmlspecialchars($student['alamat'] ?? '') ?></textarea>
            </div>
            
            <h5 class="mb-3 mt-4">Kontak</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nomor_hp" class="form-label">Nomor HP Siswa</label>
                    <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" 
                           value="<?= htmlspecialchars($student['nomor_hp'] ?? '') ?>" 
                           placeholder="08xxxxxxxxxx">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="nomor_hp_ortu" class="form-label">
                        Nomor HP Orang Tua <span class="text-warning">*</span>
                    </label>
                    <input type="text" class="form-control" id="nomor_hp_ortu" name="nomor_hp_ortu" 
                           value="<?= htmlspecialchars($student['nomor_hp_ortu'] ?? '') ?>" 
                           placeholder="08xxxxxxxxxx" required>
                    <small class="form-text text-muted">Digunakan untuk notifikasi WhatsApp</small>
                </div>
            </div>
            
            <h5 class="mb-3 mt-4">Data Akademik</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kelas_id" class="form-label">Kelas</label>
                    <select class="form-select" id="kelas_id" name="kelas_id">
                        <option value="">Pilih Kelas</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class['id'] ?>" 
                                    <?= ($student['kelas_id'] ?? '') == $class['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($class['nama_kelas']) ?> (Kelas <?= $class['tingkat'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3 mb-3">
                    <label for="tahun_masuk" class="form-label">Tahun Masuk</label>
                    <input type="number" class="form-control" id="tahun_masuk" name="tahun_masuk" 
                           value="<?= htmlspecialchars($student['tahun_masuk'] ?? date('Y')) ?>" min="2000" max="2100">
                </div>
                
                <div class="col-md-3 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="aktif" <?= ($student['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="lulus" <?= ($student['status'] ?? '') === 'lulus' ? 'selected' : '' ?>>Lulus</option>
                        <option value="pindah" <?= ($student['status'] ?? '') === 'pindah' ? 'selected' : '' ?>>Pindah</option>
                        <option value="keluar" <?= ($student['status'] ?? '') === 'keluar' ? 'selected' : '' ?>>Keluar</option>
                        <option value="nonaktif" <?= ($student['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Update Siswa
                    </button>
                    <a href="<?= base_url('students') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

