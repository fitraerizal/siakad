<?php
// Extract variables
$curriculums = $curriculums ?? [];
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Manajemen Kurikulum</h2>
        <p class="text-muted">Kelola jenis kurikulum yang digunakan di sekolah</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('manajemenkurikulum/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Tambah Kurikulum
        </a>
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

<?php if (empty($curriculums)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-book display-4 text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada kurikulum yang terdaftar</p>
            <a href="<?= base_url('manajemenkurikulum/create') ?>" class="btn btn-primary mt-3">
                <i class="bi bi-plus-circle me-2"></i>Tambah Kurikulum Pertama
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Nama Kurikulum</th>
                            <th width="15%">Kode</th>
                            <th width="30%">Deskripsi</th>
                            <th width="10%">Jumlah Fase</th>
                            <th width="10%">Status</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($curriculums as $index => $curriculum): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($curriculum['name']) ?></strong>
                                </td>
                                <td>
                                    <?php if ($curriculum['code']): ?>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($curriculum['code']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($curriculum['description']): ?>
                                        <small class="text-muted"><?= htmlspecialchars(mb_substr($curriculum['description'], 0, 50)) ?><?= mb_strlen($curriculum['description']) > 50 ? '...' : '' ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= $curriculum['phase_count'] ?> fase</span>
                                </td>
                                <td>
                                    <?php if ($curriculum['is_active']): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('manajemenkurikulum/fase/' . $curriculum['id']) ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="Kelola Fase">
                                            <i class="bi bi-list-ul"></i>
                                        </a>
                                        <a href="<?= base_url('manajemenkurikulum/edit/' . $curriculum['id']) ?>" 
                                           class="btn btn-sm btn-warning" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= base_url('manajemenkurikulum/delete/' . $curriculum['id']) ?>" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kurikulum ini?');">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

