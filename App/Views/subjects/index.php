<?php
// Extract variables
$subjects = $subjects ?? [];
$search = $search ?? '';
$kelompok = $kelompok ?? '';
$status = $status ?? '';
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Manajemen Mata Pelajaran</h2>
        <p class="text-muted">Kelola data mata pelajaran</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('subjects/create') ?>" class="btn btn-primary">
            <i class="bi bi-book-half me-2"></i>Tambah Mata Pelajaran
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
        <form method="GET" action="<?= base_url('subjects') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Kode mapel, nama mapel" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label for="kelompok" class="form-label">Kategori</label>
                <select class="form-select" id="kelompok" name="kelompok">
                    <option value="">Semua</option>
                    <option value="wajib" <?= $kelompok === 'wajib' ? 'selected' : '' ?>>Mata Pelajaran Wajib</option>
                    <option value="pilihan" <?= $kelompok === 'pilihan' ? 'selected' : '' ?>>Mata Pelajaran Pilihan</option>
                    <option value="muatan_lokal" <?= $kelompok === 'muatan_lokal' ? 'selected' : '' ?>>Mata Pelajaran Muatan Lokal</option>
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

<!-- Subjects Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Mapel</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Kelompok</th>
                        <th>Jumlah Guru</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($subjects)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox me-2"></i>
                                Tidak ada data mata pelajaran
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($subjects as $subject): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($subject['kode_mapel']) ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($subject['nama_mapel']) ?></strong>
                                    <?php if ($subject['keterangan']): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($subject['keterangan']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $kategoriLabels = [
                                        'wajib' => 'Mata Pelajaran Wajib',
                                        'pilihan' => 'Mata Pelajaran Pilihan',
                                        'muatan_lokal' => 'Mata Pelajaran Muatan Lokal'
                                    ];
                                    $kategoriColors = [
                                        'wajib' => 'bg-primary',
                                        'pilihan' => 'bg-info',
                                        'muatan_lokal' => 'bg-success'
                                    ];
                                    $kategori = $subject['kelompok'] ?? '';
                                    $label = $kategoriLabels[$kategori] ?? $kategori;
                                    $color = $kategoriColors[$kategori] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge <?= $color ?>"><?= htmlspecialchars($label) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?= $subject['total_guru'] ?? 0 ?></span>
                                </td>
                                <td>
                                    <?php if ($subject['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('subjects/edit/' . $subject['id']) ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                onclick="deleteSubject(<?= $subject['id'] ?>)" 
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
function deleteSubject(id) {
    if (confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')) {
        const form = document.getElementById('deleteForm');
        form.action = '<?= base_url('subjects/delete/') ?>' + id;
        form.submit();
    }
}
</script>

