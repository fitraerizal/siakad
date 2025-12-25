<?php
// Extract variables
$roles = $roles ?? [];
$search = $search ?? '';
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Manajemen Role</h2>
        <p class="text-muted">Kelola role dan permission sistem</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('roles/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Role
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

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('roles') ?>" class="row g-3">
            <div class="col-md-10">
                <label for="search" class="form-label">Cari Role</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Nama role atau deskripsi" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Roles Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Role</th>
                        <th>Deskripsi</th>
                        <th>Total Users</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($roles)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2">Tidak ada data role</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($roles as $role): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong>
                                        <i class="bi bi-shield-check text-primary me-2"></i>
                                        <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $role['nama_role']))) ?>
                                    </strong>
                                </td>
                                <td><?= htmlspecialchars($role['deskripsi'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= number_format($role['total_users'] ?? 0) ?> user(s)
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= $role['created_at'] ? format_date($role['created_at']) : '-' ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('roles/edit/' . $role['id']) ?>" 
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if (($role['total_users'] ?? 0) == 0): ?>
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    onclick="deleteRole(<?= $role['id'] ?>, '<?= htmlspecialchars($role['nama_role']) ?>')"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <button type="button" 
                                                    class="btn btn-outline-secondary" 
                                                    disabled
                                                    title="Tidak dapat dihapus karena masih digunakan">
                                                <i class="bi bi-lock"></i>
                                            </button>
                                        <?php endif; ?>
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
function deleteRole(id, name) {
    if (confirm('Apakah Anda yakin ingin menghapus role "' + name + '"?\n\nTindakan ini tidak dapat dibatalkan!')) {
        const form = document.getElementById('deleteForm');
        form.action = '<?= base_url('roles/delete/') ?>' + id;
        form.submit();
    }
}
</script>

