<?php
// Extract variables
$roles = $roles ?? [];
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Tambah User Baru</h2>
        <p class="text-muted">Buat user baru untuk sistem</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('users') ?>" class="btn btn-secondary">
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
        <form method="POST" action="<?= base_url('users/store') ?>" id="userForm">
            <?= CSRF::field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jenis_user" class="form-label">
                        Jenis User <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="jenis_user" name="jenis_user" required>
                        <option value="">Pilih Jenis User</option>
                        <option value="admin">Admin</option>
                        <option value="guru">Guru</option>
                        <option value="kepala_sekolah">Kepala Sekolah</option>
                        <option value="staf">Staf</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="aktif" selected>Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <!-- Admin Fields -->
            <div id="adminFields" style="display: none;">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">
                            Username <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="username" name="username" 
                               placeholder="Masukkan username">
                        <small class="text-muted">Username untuk login sebagai admin</small>
                    </div>
                </div>
            </div>
            
            <!-- User Fields -->
            <div id="userFields" style="display: none;">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nomor_hp" class="form-label">
                            Nomor HP <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" 
                               placeholder="08xxxxxxxxxx" maxlength="13">
                        <small class="text-muted">Nomor HP untuk login (hanya angka)</small>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama" name="nama" 
                           placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="email@example.com">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">
                        Password <span class="text-danger">*</span>
                    </label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Minimal 6 karakter" required minlength="6">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="confirm_password" class="form-label">
                        Konfirmasi Password <span class="text-danger">*</span>
                    </label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                           placeholder="Ulangi password" required minlength="6">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Roles</label>
                <div class="row">
                    <?php foreach ($roles as $role): ?>
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="roles[]" value="<?= $role['id'] ?>" 
                                       id="role_<?= $role['id'] ?>">
                                <label class="form-check-label" for="role_<?= $role['id'] ?>">
                                    <?= htmlspecialchars($role['deskripsi'] ?? ucfirst(str_replace('_', ' ', $role['nama_role']))) ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <small class="text-muted">Pilih role untuk user (bisa lebih dari satu)</small>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('users') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisUser = document.getElementById('jenis_user');
    const adminFields = document.getElementById('adminFields');
    const userFields = document.getElementById('userFields');
    const usernameField = document.getElementById('username');
    const nomorHpField = document.getElementById('nomor_hp');
    
    function toggleFields() {
        const value = jenisUser.value;
        
        if (value === 'admin') {
            adminFields.style.display = 'block';
            userFields.style.display = 'none';
            usernameField.required = true;
            nomorHpField.required = false;
        } else if (value) {
            adminFields.style.display = 'none';
            userFields.style.display = 'block';
            usernameField.required = false;
            nomorHpField.required = true;
        } else {
            adminFields.style.display = 'none';
            userFields.style.display = 'none';
            usernameField.required = false;
            nomorHpField.required = false;
        }
    }
    
    jenisUser.addEventListener('change', toggleFields);
    
    // Format nomor HP (hanya angka)
    if (nomorHpField) {
        nomorHpField.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });
    }
    
    // Password confirmation validation
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    
    confirmPassword.addEventListener('input', function() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Password tidak cocok');
        } else {
            confirmPassword.setCustomValidity('');
        }
    });
    
    // Form validation
    const form = document.getElementById('userForm');
    form.addEventListener('submit', function(e) {
        const jenisUserValue = jenisUser.value;
        
        if (jenisUserValue === 'admin' && !usernameField.value.trim()) {
            e.preventDefault();
            alert('Username wajib diisi untuk admin');
            return false;
        }
        
        if (jenisUserValue !== 'admin' && !nomorHpField.value.trim()) {
            e.preventDefault();
            alert('Nomor HP wajib diisi untuk user');
            return false;
        }
        
        if (password.value !== confirmPassword.value) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak cocok');
            return false;
        }
    });
});
</script>

