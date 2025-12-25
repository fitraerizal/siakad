<?php
// Extract variables
$teachers = $teachers ?? [];
$allRoles = $allRoles ?? [];
$search = $search ?? '';
$status = $status ?? '';
$role = $role ?? '';
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Manajemen Guru</h2>
        <p class="text-muted">Kelola data guru</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('teachers/import') ?>" class="btn btn-success me-2">
            <i class="bi bi-file-earmark-excel me-2"></i>Import Excel
        </a>
        <a href="<?= base_url('teachers/create') ?>" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah Guru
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

<!-- Filter & Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('teachers') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Nama, Nomor HP, Email, Role" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="">Semua Role</option>
                    <?php foreach ($allRoles as $r): ?>
                        <option value="<?= htmlspecialchars($r['nama_role']) ?>" <?= $role === $r['nama_role'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['nama_role']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua</option>
                    <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Teachers Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor HP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($teachers)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox me-2"></i>
                                Tidak ada data guru
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($teachers as $teacher): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($teacher['nomor_hp']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($teacher['nama']) ?></strong>
                                </td>
                                <td><?= htmlspecialchars($teacher['email'] ?? '-') ?></td>
                                <td>
                                    <?php if ($teacher['roles']): ?>
                                        <?php
                                        $roles = explode(', ', $teacher['roles']);
                                        foreach ($roles as $r): ?>
                                            <span class="badge bg-info me-1"><?= htmlspecialchars($r) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($teacher['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('teachers/edit/' . $teacher['id']) ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                onclick="deleteTeacher(<?= $teacher['id'] ?>)" 
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" style="display: none;">
    <?= CSRF::field() ?>
</form>

<script>
function deleteTeacher(id) {
    if (confirm('Apakah Anda yakin ingin menghapus guru ini?')) {
        const form = document.getElementById('deleteForm');
        form.action = '<?= base_url('teachers/delete/') ?>' + id;
        form.submit();
    }
}
</script>

