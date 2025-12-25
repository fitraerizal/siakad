<?php
// Extract variables
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Tambah Role Baru</h2>
        <p class="text-muted">Buat role baru untuk sistem</p>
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

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= base_url('roles/store') ?>" id="roleForm">
            <?= CSRF::field() ?>
            
            <div class="mb-3">
                <label for="nama_role" class="form-label">
                    Nama Role <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="nama_role" name="nama_role" 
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
                          rows="4" placeholder="Masukkan deskripsi role" required minlength="5"></textarea>
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Jelaskan fungsi dan tanggung jawab role ini
                </small>
            </div>
            
            <div class="alert alert-info">
                <h6><i class="bi bi-lightbulb-fill me-2"></i>Tips:</h6>
                <ul class="mb-0">
                    <li>Nama role harus unik dan tidak boleh sama dengan role yang sudah ada</li>
                    <li>Gunakan format snake_case untuk nama role (contoh: guru_mapel, wali_kelas)</li>
                    <li>Deskripsi harus jelas dan informatif</li>
                    <li>Role yang sudah digunakan oleh user tidak dapat dihapus</li>
                </ul>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('roles') ?>" class="btn btn-secondary">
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

