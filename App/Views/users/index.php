<?php
// Extract variables
$users = $users ?? [];
$search = $search ?? '';
$jenis_user = $jenis_user ?? '';
$status = $status ?? '';
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Manajemen User</h2>
        <p class="text-muted">Kelola data user sistem</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('users/create') ?>" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah User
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
        <form method="GET" action="<?= base_url('users') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Nama, Username, Nomor HP, Email" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label for="jenis_user" class="form-label">Jenis User</label>
                <select class="form-select" id="jenis_user" name="jenis_user">
                    <option value="">Semua</option>
                    <option value="admin" <?= $jenis_user === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="guru" <?= $jenis_user === 'guru' ? 'selected' : '' ?>>Guru</option>
                    <option value="kepala_sekolah" <?= $jenis_user === 'kepala_sekolah' ? 'selected' : '' ?>>Kepala Sekolah</option>
                    <option value="staf" <?= $jenis_user === 'staf' ? 'selected' : '' ?>>Staf</option>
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

<!-- Users Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username/Nomor HP</th>
                        <th>Email</th>
                        <th>Jenis User</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2">Tidak ada data user</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($users as $u): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($u['nama']) ?></strong>
                                </td>
                                <td>
                                    <?php if ($u['jenis_user'] === 'admin'): ?>
                                        <i class="bi bi-person-badge text-primary me-1"></i>
                                        <?= htmlspecialchars($u['username'] ?? '-') ?>
                                    <?php else: ?>
                                        <i class="bi bi-phone text-success me-1"></i>
                                        <?= htmlspecialchars($u['nomor_hp'] ?? '-') ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= ucfirst(str_replace('_', ' ', $u['jenis_user'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($u['roles'])): ?>
                                        <?php foreach ($u['roles'] as $role): ?>
                                            <span class="badge bg-secondary me-1">
                                                <?= ucfirst(str_replace('_', ' ', $role)) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($u['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('users/edit/' . $u['id']) ?>" 
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($u['id'] != Auth::id()): ?>
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    onclick="deleteUser(<?= $u['id'] ?>, '<?= htmlspecialchars($u['nama']) ?>')"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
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
function deleteUser(id, name) {
    if (confirm('Apakah Anda yakin ingin menghapus user "' + name + '"?\n\nTindakan ini tidak dapat dibatalkan!')) {
        const form = document.getElementById('deleteForm');
        form.action = '<?= base_url('users/delete/') ?>' + id;
        form.submit();
    }
}
</script>

