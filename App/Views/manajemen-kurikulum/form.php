<?php
// Extract variables
$curriculum = $curriculum ?? null;
$isEdit = $curriculum !== null;
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="mb-0"><?= $isEdit ? 'Edit' : 'Tambah' ?> Kurikulum</h2>
        <p class="text-muted"><?= $isEdit ? 'Ubah' : 'Tambahkan' ?> data kurikulum yang digunakan di sekolah</p>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= base_url($isEdit ? 'manajemenkurikulum/update/' . $curriculum['id'] : 'manajemenkurikulum/store') ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Kurikulum <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control" 
                       id="name" 
                       name="name" 
                       value="<?= htmlspecialchars($curriculum['name'] ?? '') ?>" 
                       required
                       placeholder="Contoh: Kurikulum Merdeka, Kurikulum 2013">
            </div>
            
            <div class="mb-3">
                <label for="code" class="form-label">Kode Kurikulum</label>
                <input type="text" 
                       class="form-control" 
                       id="code" 
                       name="code" 
                       value="<?= htmlspecialchars($curriculum['code'] ?? '') ?>" 
                       placeholder="Contoh: KM, K13">
                <small class="form-text text-muted">Kode unik untuk identifikasi kurikulum (opsional)</small>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" 
                          id="description" 
                          name="description" 
                          rows="3"
                          placeholder="Deskripsi atau keterangan tentang kurikulum"><?= htmlspecialchars($curriculum['description'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" 
                           type="checkbox" 
                           id="is_active" 
                           name="is_active" 
                           value="1"
                           <?= ($curriculum['is_active'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">
                        Aktif
                    </label>
                </div>
                <small class="form-text text-muted">Kurikulum aktif akan ditampilkan sebagai pilihan utama</small>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('manajemenkurikulum') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

