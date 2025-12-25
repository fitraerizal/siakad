<?php
// Extract variables
$module = $module ?? [];
$meetings = $meetings ?? [];
$assignmentId = $assignmentId ?? null;
$success = $success ?? null;
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Detail Modul Ajar</h2>
        <p class="text-muted">Kelola detail pertemuan modul ajar</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('gurumapel/kelola/' . $assignmentId) ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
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

<!-- Info Modul -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>
            <?= htmlspecialchars($module['title']) ?>
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-2">
                    <strong>ATP:</strong> <?= htmlspecialchars($module['atp_name'] ?? '') ?>
                </p>
                <p class="mb-2">
                    <strong>Kelas:</strong> 
                    <span class="badge bg-info"><?= htmlspecialchars($module['nama_kelas']) ?></span>
                </p>
                <p class="mb-2">
                    <strong>TP:</strong>
                    <?php if ($module['tp_code']): ?>
                        <span class="badge bg-secondary me-1"><?= htmlspecialchars($module['tp_code']) ?></span>
                    <?php endif; ?>
                    <?= htmlspecialchars(substr($module['tp_description'], 0, 100)) ?>...
                </p>
            </div>
            <div class="col-md-6">
                <p class="mb-2">
                    <strong>Jumlah Pertemuan:</strong> <?= $module['meeting_count'] ?>
                </p>
                <?php if ($module['jp_total']): ?>
                    <p class="mb-2">
                        <strong>JP Total:</strong> <?= $module['jp_total'] ?>
                    </p>
                <?php endif; ?>
                <p class="mb-2">
                    <strong>Status:</strong> 
                    <span class="badge bg-<?= $module['status'] === 'published' ? 'success' : 'warning' ?>">
                        <?= ucfirst($module['status']) ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Detail Pertemuan -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-calendar-week me-2"></i>
            Detail Pertemuan
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($meetings)): ?>
            <p class="text-muted text-center py-3">Belum ada detail pertemuan. Silakan tambahkan detail pertemuan.</p>
        <?php else: ?>
            <div class="accordion" id="meetingsAccordion">
                <?php foreach ($meetings as $index => $meeting): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?= $meeting['id'] ?>">
                            <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?>" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse<?= $meeting['id'] ?>">
                                Pertemuan <?= $meeting['meeting_no'] ?>
                                <?php if ($meeting['topic_focus']): ?>
                                    <span class="badge bg-info ms-2"><?= htmlspecialchars(substr($meeting['topic_focus'], 0, 30)) ?>...</span>
                                <?php endif; ?>
                            </button>
                        </h2>
                        <div id="collapse<?= $meeting['id'] ?>" 
                             class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" 
                             data-bs-parent="#meetingsAccordion">
                            <div class="accordion-body">
                                <form method="POST" action="<?= base_url('gurumapel/saveModuleMeeting') ?>">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="meeting_id" value="<?= $meeting['id'] ?>">
                                    <input type="hidden" name="module_id" value="<?= $module['id'] ?>">
                                    <input type="hidden" name="meeting_no" value="<?= $meeting['meeting_no'] ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Fokus Topik</label>
                                        <input type="text" class="form-control" name="topic_focus" 
                                               value="<?= htmlspecialchars($meeting['topic_focus'] ?? '') ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Kegiatan Pembelajaran</label>
                                        <textarea class="form-control" name="activities" rows="5"><?= htmlspecialchars($meeting['activities'] ?? '') ?></textarea>
                                        <small class="form-text text-muted">Pendahuluan / Inti / Penutup</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Rencana Asesmen</label>
                                        <textarea class="form-control" name="assessment_plan" rows="3"><?= htmlspecialchars($meeting['assessment_plan'] ?? '') ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Media dan Sumber Belajar</label>
                                        <textarea class="form-control" name="resources_media" rows="3"><?= htmlspecialchars($meeting['resources_media'] ?? '') ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Diferensiasi</label>
                                        <textarea class="form-control" name="differentiation" rows="3"><?= htmlspecialchars($meeting['differentiation'] ?? '') ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Refleksi</label>
                                        <textarea class="form-control" name="reflection" rows="3"><?= htmlspecialchars($meeting['reflection'] ?? '') ?></textarea>
                                    </div>
                                    
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-2"></i>Simpan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

