<?php
// Extract variables
$curriculum = $curriculum ?? null;
$phases = $phases ?? [];
$subjects = $subjects ?? [];
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Manajemen Fase</h2>
        <p class="text-muted">Kelola fase untuk kurikulum: <strong><?= htmlspecialchars($curriculum['name']) ?></strong></p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('manajemenkurikulum') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Kurikulum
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

<!-- Form Tambah Fase -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="bi bi-plus-circle me-2"></i>Tambah Fase Baru
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('manajemenkurikulum/storeFase') ?>">
            <input type="hidden" name="curriculum_id" value="<?= $curriculum['id'] ?>">
            
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="subject_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                        <select class="form-select" id="subject_id" name="subject_id" required>
                            <option value="">Pilih Mata Pelajaran</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= $subject['id'] ?>">
                                    <?= htmlspecialchars($subject['kode_mapel']) ?> - <?= htmlspecialchars($subject['nama_mapel']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Fase <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="name" 
                               name="name" 
                               required
                               placeholder="Contoh: Fase A, Fase B, Fase D">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="grade_range" class="form-label">Rentang Kelas</label>
                        <input type="text" 
                               class="form-control" 
                               id="grade_range" 
                               name="grade_range" 
                               placeholder="Contoh: 7-9, 10-12">
                        <small class="form-text text-muted">Rentang kelas untuk fase ini</small>
                    </div>
                </div>
                
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-2"></i>Tambah
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Fase -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>Daftar Fase
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($phases)): ?>
            <div class="text-center py-4">
                <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                <p class="text-muted mb-0">Belum ada fase yang ditambahkan</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Mata Pelajaran</th>
                            <th width="20%">Nama Fase</th>
                            <th width="20%">Rentang Kelas</th>
                            <th width="20%">Tanggal Dibuat</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($phases as $index => $phase): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <?php if ($phase['nama_mapel']): ?>
                                        <strong><?= htmlspecialchars($phase['kode_mapel']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($phase['nama_mapel']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($phase['name']) ?></span>
                                </td>
                                <td>
                                    <?php if ($phase['grade_range']): ?>
                                        <?= htmlspecialchars($phase['grade_range']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= date('d/m/Y', strtotime($phase['created_at'])) ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <button type="button" 
                                                class="btn btn-sm btn-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editPhaseModal<?= $phase['id'] ?>"
                                                title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="<?= base_url('manajemenkurikulum/deleteFase/' . $phase['id']) ?>" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus fase ini?');">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editPhaseModal<?= $phase['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Fase</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="<?= base_url('manajemenkurikulum/updateFase/' . $phase['id']) ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Mata Pelajaran</label>
                                                            <input type="text" 
                                                                   class="form-control" 
                                                                   value="<?= htmlspecialchars($phase['kode_mapel'] . ' - ' . $phase['nama_mapel']) ?>" 
                                                                   disabled>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="name_<?= $phase['id'] ?>" class="form-label">Nama Fase <span class="text-danger">*</span></label>
                                                            <input type="text" 
                                                                   class="form-control" 
                                                                   id="name_<?= $phase['id'] ?>" 
                                                                   name="name" 
                                                                   value="<?= htmlspecialchars($phase['name']) ?>" 
                                                                   required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="grade_range_<?= $phase['id'] ?>" class="form-label">Rentang Kelas</label>
                                                            <input type="text" 
                                                                   class="form-control" 
                                                                   id="grade_range_<?= $phase['id'] ?>" 
                                                                   name="grade_range" 
                                                                   value="<?= htmlspecialchars($phase['grade_range'] ?? '') ?>"
                                                                   placeholder="Contoh: 7-9, 10-12">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

