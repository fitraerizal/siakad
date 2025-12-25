<?php
// Extract variables
$assignments = $assignments ?? [];
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="mb-0">Tugas Mengajar Saya</h2>
        <p class="text-muted">Daftar penugasan mata pelajaran yang aktif</p>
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

<?php if (empty($assignments)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox display-4 text-muted mb-3"></i>
            <p class="text-muted mb-0">Anda belum memiliki penugasan mengajar yang aktif</p>
            <small class="text-muted">Silakan hubungi admin untuk mendapatkan penugasan</small>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($assignments as $subjectGroup): ?>
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <span class="badge bg-light text-primary me-2"><?= htmlspecialchars($subjectGroup['kode_mapel']) ?></span>
                    <?= htmlspecialchars($subjectGroup['nama_mapel']) ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($subjectGroup['assignments'] as $assignment): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-people me-2"></i>
                                        <?= htmlspecialchars($assignment['nama_kelas']) ?>
                                    </h6>
                                    <p class="card-text mb-2">
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            Tahun Ajaran: <?= htmlspecialchars($assignment['school_year']) ?>
                                        </small><br>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            Semester: <?= $assignment['semester'] ?>
                                        </small>
                                    </p>
                                    <div class="d-grid">
                                        <a href="<?= base_url('gurumapel/kelola/' . $assignment['id']) ?>" 
                                           class="btn btn-primary btn-sm">
                                            <i class="bi bi-gear me-2"></i>Kelola Perangkat Pembelajaran
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
