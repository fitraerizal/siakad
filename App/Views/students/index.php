<?php
// Extract variables
$students = $students ?? [];
$classes = $classes ?? [];
$search = $search ?? '';
$kelas_id = $kelas_id ?? '';
$status = $status ?? '';
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Manajemen Siswa</h2>
        <p class="text-muted">Kelola data siswa</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('students/import') ?>" class="btn btn-success me-2">
            <i class="bi bi-file-earmark-excel me-2"></i>Import Excel
        </a>
        <a href="<?= base_url('students/create') ?>" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah Siswa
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
        <form method="GET" action="<?= base_url('students') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="NIS, NISN, Nama, Nomor HP Ortu" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label for="kelas_id" class="form-label">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua Kelas</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= $class['id'] ?>" <?= $kelas_id == $class['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($class['nama_kelas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua</option>
                    <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="lulus" <?= $status === 'lulus' ? 'selected' : '' ?>>Lulus</option>
                    <option value="pindah" <?= $status === 'pindah' ? 'selected' : '' ?>>Pindah</option>
                    <option value="keluar" <?= $status === 'keluar' ? 'selected' : '' ?>>Keluar</option>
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

<!-- Students Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>Nomor HP Ortu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox me-2"></i>
                                Tidak ada data siswa
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($students as $student): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($student['nis']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($student['nama']) ?></strong>
                                    <?php if ($student['nisn']): ?>
                                        <br><small class="text-muted">NISN: <?= htmlspecialchars($student['nisn']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $student['jenis_kelamin'] === 'L' ? '<span class="badge bg-info">Laki-laki</span>' : '<span class="badge bg-pink">Perempuan</span>' ?>
                                </td>
                                <td>
                                    <?= $student['nama_kelas'] ? htmlspecialchars($student['nama_kelas']) : '<span class="text-muted">-</span>' ?>
                                </td>
                                <td>
                                    <?= $student['nomor_hp_ortu'] ? htmlspecialchars($student['nomor_hp_ortu']) : '<span class="text-muted">-</span>' ?>
                                </td>
                                <td>
                                    <?php
                                    $statusBadge = [
                                        'aktif' => 'bg-success',
                                        'lulus' => 'bg-primary',
                                        'pindah' => 'bg-warning',
                                        'keluar' => 'bg-danger',
                                        'nonaktif' => 'bg-secondary'
                                    ];
                                    $badgeClass = $statusBadge[$student['status']] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($student['status']) ?></span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('students/edit/' . $student['id']) ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                onclick="deleteStudent(<?= $student['id'] ?>)" 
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
function deleteStudent(id) {
    if (confirm('Apakah Anda yakin ingin menghapus siswa ini? Data absensi dan nilai siswa ini juga akan dihapus.')) {
        const form = document.getElementById('deleteForm');
        form.action = '<?= base_url('students/delete/') ?>' + id;
        form.submit();
    }
}
</script>

<style>
.bg-pink {
    background-color: #f8d7da !important;
    color: #721c24;
}
</style>

