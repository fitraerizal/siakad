<?php
// Extract variables
$user = $user ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Edit Profil</h2>
                <p class="text-muted">Ubah informasi profil Anda</p>
            </div>
            <div>
                <a href="<?= base_url('profile') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>Form Edit Profil
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('profile/update') ?>">
                    <?= CSRF::field() ?>
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            <i class="bi bi-person me-1"></i>Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="nama" 
                               name="nama" 
                               value="<?= htmlspecialchars($user['nama'] ?? '') ?>" 
                               required>
                        <div class="form-text">Masukkan nama lengkap Anda</div>
                    </div>
                    
                    <?php if ($user['jenis_user'] === 'admin'): ?>
                        <div class="mb-3">
                            <label for="username" class="form-label">
                                <i class="bi bi-at me-1"></i>Username
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="username" 
                                   name="username" 
                                   value="<?= htmlspecialchars($user['username'] ?? '') ?>" 
                                   disabled>
                            <div class="form-text">Username tidak dapat diubah</div>
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label for="nomor_hp" class="form-label">
                                <i class="bi bi-phone me-1"></i>Nomor HP <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="nomor_hp" 
                                   name="nomor_hp" 
                                   value="<?= htmlspecialchars($user['nomor_hp'] ?? '') ?>" 
                                   pattern="[0-9]{10,13}" 
                                   required>
                            <div class="form-text">Masukkan nomor HP (10-13 digit)</div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope me-1"></i>Email
                        </label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                        <div class="form-text">Masukkan alamat email Anda (opsional)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-shield-check me-1"></i>Jenis User
                        </label>
                        <input type="text" 
                               class="form-control" 
                               value="<?= ucfirst(str_replace('_', ' ', $user['jenis_user'] ?? '-')) ?>" 
                               disabled>
                        <div class="form-text">Jenis user tidak dapat diubah</div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('profile') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi
                </h6>
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>Perhatian:</strong>
                </p>
                <ul class="small text-muted">
                    <li>Pastikan data yang Anda masukkan valid</li>
                    <li>Email harus dalam format yang benar</li>
                    <li>Nomor HP harus unik (tidak digunakan user lain)</li>
                    <?php if ($user['jenis_user'] === 'admin'): ?>
                        <li>Username admin tidak dapat diubah</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

