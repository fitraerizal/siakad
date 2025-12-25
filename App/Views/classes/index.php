<?php
// Extract variables
$classes = $classes ?? [];
$search = $search ?? '';
$tingkat = $tingkat ?? '';
$status = $status ?? '';
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Manajemen Kelas</h2>
        <p class="text-muted">Kelola data kelas</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('classes/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Kelas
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
        <form method="GET" action="<?= base_url('classes') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Nama kelas, wali kelas" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label for="tingkat" class="form-label">Tingkat</label>
                <select class="form-select" id="tingkat" name="tingkat">
                    <option value="">Semua</option>
                    <option value="7" <?= $tingkat === '7' ? 'selected' : '' ?>>Kelas 7</option>
                    <option value="8" <?= $tingkat === '8' ? 'selected' : '' ?>>Kelas 8</option>
                    <option value="9" <?= $tingkat === '9' ? 'selected' : '' ?>>Kelas 9</option>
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

<!-- Classes Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Kapasitas</th>
                        <th>Tahun Ajaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($classes)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox me-2"></i>
                                Tidak ada data kelas
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($classes as $class): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($class['nama_kelas']) ?></strong>
                                    <?php if ($class['jurusan']): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($class['jurusan']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info">Kelas <?= htmlspecialchars($class['tingkat']) ?></span>
                                </td>
                                <td>
                                    <?= $class['wali_kelas_nama'] ? htmlspecialchars($class['wali_kelas_nama']) : '<span class="text-muted">-</span>' ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= $class['total_siswa'] ?? 0 ?></span>
                                </td>
                                <td><?= htmlspecialchars($class['kapasitas']) ?></td>
                                <td><?= htmlspecialchars($class['tahun_ajaran'] ?? '-') ?></td>
                                <td>
                                    <?php if ($class['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('classes/edit/' . $class['id']) ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                onclick="deleteClass(<?= $class['id'] ?>)" 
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
function deleteClass(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kelas ini?')) {
        const form = document.getElementById('deleteForm');
        form.action = '<?= base_url('classes/delete/') ?>' + id;
        form.submit();
    }
}
</script>

