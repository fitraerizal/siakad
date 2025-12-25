<?php
// Extract variables
$role = $role ?? [];
$users = $users ?? [];
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Edit Role</h2>
        <p class="text-muted">Edit data role</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('roles') ?>" class="btn btn-secondary">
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
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>Edit Role
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('roles/update/' . $role['id']) ?>" id="roleForm">
                    <?= CSRF::field() ?>
                    
                    <div class="mb-3">
                        <label for="nama_role" class="form-label">
                            Nama Role <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nama_role" name="nama_role" 
                               value="<?= htmlspecialchars($role['nama_role'] ?? '') ?>"
                               placeholder="contoh: guru_mapel, wali_kelas, dll" required minlength="3">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Gunakan format snake_case (contoh: guru_mapel, wali_kelas)
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            Deskripsi <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                  rows="4" placeholder="Masukkan deskripsi role" required minlength="5"><?= htmlspecialchars($role['deskripsi'] ?? '') ?></textarea>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Jelaskan fungsi dan tanggung jawab role ini
                        </small>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('roles') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-people-fill me-2"></i>Users dengan Role Ini
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($users)): ?>
                    <p class="text-muted mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada user dengan role ini
                    </p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($users as $user): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <strong><?= htmlspecialchars($user['nama']) ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($user['jenis_user']) ?>
                                        </small>
                                    </div>
                                    <a href="<?= base_url('users/edit/' . $user['id']) ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Edit User">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const namaRole = document.getElementById('nama_role');
    const form = document.getElementById('roleForm');
    
    // Auto format nama role ke snake_case
    namaRole.addEventListener('input', function(e) {
        let value = e.target.value;
        // Convert ke lowercase
        value = value.toLowerCase();
        // Replace spaces dengan underscore
        value = value.replace(/\s+/g, '_');
        // Remove special characters kecuali underscore
        value = value.replace(/[^a-z0-9_]/g, '');
        e.target.value = value;
    });
    
    // Form validation
    form.addEventListener('submit', function(e) {
        const namaRoleValue = namaRole.value.trim();
        
        if (namaRoleValue.length < 3) {
            e.preventDefault();
            alert('Nama role minimal 3 karakter');
            return false;
        }
        
        // Check format (harus snake_case)
        if (!/^[a-z0-9_]+$/.test(namaRoleValue)) {
            e.preventDefault();
            alert('Nama role harus menggunakan format snake_case (huruf kecil, angka, underscore)');
            return false;
        }
    });
});
</script>

