<?php
// Extract variables
$roles = $roles ?? [];
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Tambah Guru Baru</h2>
        <p class="text-muted">Buat guru baru untuk sistem</p>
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
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= base_url('teachers/store') ?>" id="teacherForm">
            <?= CSRF::field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nomor_hp" class="form-label">
                        Nomor HP <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" 
                           placeholder="08xxxxxxxxxx" required>
                    <small class="form-text text-muted">Digunakan untuk login</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>
                    <input type="password" class="form-control" id="password" name="password">
                    <small class="form-text text-muted">Kosongkan untuk menggunakan password default: <strong>guru123</strong></small>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="roles" class="form-label">Roles</label>
                    <select class="form-select" id="roles" name="roles[]" multiple size="5">
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= $role['id'] ?>">
                                <?= htmlspecialchars($role['nama_role']) ?> - <?= htmlspecialchars($role['deskripsi'] ?? '') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-muted">Tekan Ctrl (Cmd di Mac) untuk memilih multiple roles</small>
                </div>
                
                <div class="col-md-6 mb-3">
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
                        <i class="bi bi-check-circle me-2"></i>Simpan Guru
                    </button>
                    <a href="<?= base_url('teachers') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

