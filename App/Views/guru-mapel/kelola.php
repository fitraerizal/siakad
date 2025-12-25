<?php
// Extract variables
$assignment = $assignment ?? [];
$phases = $phases ?? [];
$elements = $elements ?? [];
$cps = $cps ?? [];
$tps = $tps ?? [];
$atps = $atps ?? [];
$modules = $modules ?? [];
$success = $success ?? null;
$error = $error ?? null;

// Helper untuk group data
$cpsByElement = [];
foreach ($cps as $cp) {
    $elementId = $cp['element_id'];
    if (!isset($cpsByElement[$elementId])) {
        $cpsByElement[$elementId] = [];
    }
    $cpsByElement[$elementId][] = $cp;
}

$tpsByCP = [];
foreach ($tps as $tp) {
    $cpId = $tp['cp_id'];
    if (!isset($tpsByCP[$cpId])) {
        $tpsByCP[$cpId] = [];
    }
    $tpsByCP[$cpId][] = $tp;
}
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Perangkat Pembelajaran</h2>
        <p class="text-muted">Kelola Elemen, CP, TP, ATP, dan Modul Ajar</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('gurumapel') ?>" class="btn btn-secondary">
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

<!-- Info Penugasan -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="bi bi-book me-2"></i>
            <?= htmlspecialchars($assignment['nama_mapel'] ?? '') ?>
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-2">
                    <strong>Kode Mapel:</strong> 
                    <span class="badge bg-primary"><?= htmlspecialchars($assignment['kode_mapel'] ?? '') ?></span>
                </p>
                <p class="mb-2">
                    <strong>Kelas:</strong> 
                    <span class="badge bg-info"><?= htmlspecialchars($assignment['nama_kelas'] ?? '') ?></span>
                </p>
            </div>
            <div class="col-md-6">
                <p class="mb-2">
                    <strong>Tahun Ajaran:</strong> 
                    <?= htmlspecialchars($assignment['school_year'] ?? '') ?>
                </p>
                <p class="mb-2">
                    <strong>Semester:</strong> 
                    <?= $assignment['semester'] ?? '' ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="perangkatTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="elemen-tab" data-bs-toggle="tab" data-bs-target="#elemen" type="button">
            <i class="bi bi-list-ul me-2"></i>Elemen
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="cp-tab" data-bs-toggle="tab" data-bs-target="#cp" type="button">
            <i class="bi bi-bullseye me-2"></i>CP
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tp-tab" data-bs-toggle="tab" data-bs-target="#tp" type="button">
            <i class="bi bi-target me-2"></i>TP
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="atp-tab" data-bs-toggle="tab" data-bs-target="#atp" type="button">
            <i class="bi bi-diagram-3 me-2"></i>ATP
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="modul-tab" data-bs-toggle="tab" data-bs-target="#modul" type="button">
            <i class="bi bi-file-earmark-text me-2"></i>Modul Ajar
        </button>
    </li>
</ul>

<div class="tab-content" id="perangkatTabContent">
    <!-- TAB ELEMEN -->
    <div class="tab-pane fade show active" id="elemen" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Elemen</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalElement" onclick="resetElementForm()">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Elemen
                </button>
            </div>
            <div class="card-body">
                <?php if (empty($elements)): ?>
                    <p class="text-muted text-center py-3">Belum ada elemen. Silakan tambahkan elemen terlebih dahulu.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Fase</th>
                                    <th width="15%">Kode</th>
                                    <th>Nama Elemen</th>
                                    <th>Deskripsi</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($elements as $element): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><span class="badge bg-info"><?= htmlspecialchars($element['fase_name']) ?></span></td>
                                        <td><?= htmlspecialchars($element['code'] ?? '-') ?></td>
                                        <td><strong><?= htmlspecialchars($element['name']) ?></strong></td>
                                        <td><?= htmlspecialchars(substr($element['description'] ?? '', 0, 50)) ?>...</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    onclick="editElement(<?= htmlspecialchars(json_encode($element)) ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" action="<?= base_url('gurumapel/deleteElement/' . $element['id']) ?>" 
                                                  style="display: inline;" onsubmit="return confirm('Hapus elemen ini?')">
                                                <?= CSRF::field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- TAB CP -->
    <div class="tab-pane fade" id="cp" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Capaian Pembelajaran (CP)</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalCP" onclick="resetCPForm()">
                    <i class="bi bi-plus-circle me-1"></i>Tambah CP
                </button>
            </div>
            <div class="card-body">
                <?php if (empty($elements)): ?>
                    <p class="text-muted text-center py-3">Silakan buat elemen terlebih dahulu.</p>
                <?php else: ?>
                    <?php foreach ($elements as $element): ?>
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong><?= htmlspecialchars($element['name']) ?></strong>
                                <span class="badge bg-info ms-2"><?= htmlspecialchars($element['fase_name']) ?></span>
                            </div>
                            <div class="card-body">
                                <?php if (isset($cpsByElement[$element['id']])): ?>
                                    <?php foreach ($cpsByElement[$element['id']] as $cp): ?>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="flex-grow-1">
                                                    <?php if ($cp['code']): ?>
                                                        <span class="badge bg-primary mb-2"><?= htmlspecialchars($cp['code']) ?></span>
                                                    <?php endif; ?>
                                                    <p class="mb-0"><?= nl2br(htmlspecialchars($cp['description'])) ?></p>
                                                    <?php if (isset($tpsByCP[$cp['id']])): ?>
                                                        <small class="text-muted d-block mt-2">
                                                            <i class="bi bi-list-check me-1"></i>
                                                            <?= count($tpsByCP[$cp['id']]) ?> Tujuan Pembelajaran
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <button type="button" class="btn btn-sm btn-warning" 
                                                            onclick="editCP(<?= htmlspecialchars(json_encode($cp)) ?>)">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form method="POST" action="<?= base_url('gurumapel/deleteCP/' . $cp['id']) ?>" 
                                                          style="display: inline;" onsubmit="return confirm('Hapus CP ini? Semua TP yang terkait juga akan terhapus.')">
                                                        <?= CSRF::field() ?>
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted mb-0">Belum ada CP untuk elemen ini.</p>
                                <?php endif; ?>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" 
                                        onclick="addCP(<?= $element['id'] ?>, '<?= htmlspecialchars($element['name']) ?>')">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah CP
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- TAB TP -->
    <div class="tab-pane fade" id="tp" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tujuan Pembelajaran (TP)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($cps)): ?>
                    <p class="text-muted text-center py-3">Silakan buat Capaian Pembelajaran terlebih dahulu.</p>
                <?php else: ?>
                    <?php foreach ($cps as $cp): ?>
                        <?php if (isset($tpsByCP[$cp['id']])): ?>
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>CP</strong>
                                            <?php if ($cp['code']): ?>
                                                <span class="badge bg-primary ms-2"><?= htmlspecialchars($cp['code']) ?></span>
                                            <?php endif; ?>
                                            <span class="badge bg-info ms-2"><?= htmlspecialchars($cp['element_name']) ?></span>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-primary" 
                                                onclick="addTP(<?= $cp['id'] ?>, '<?= htmlspecialchars(addslashes(substr($cp['description'], 0, 100))) ?>...')">
                                            <i class="bi bi-plus-circle me-1"></i>Tambah TP
                                        </button>
                                    </div>
                                    <small class="text-muted"><?= htmlspecialchars(substr($cp['description'], 0, 150)) ?>...</small>
                                </div>
                                <div class="card-body">
                                    <ol>
                                        <?php foreach ($tpsByCP[$cp['id']] as $tp): ?>
                                            <li class="mb-2">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="flex-grow-1">
                                                        <?php if ($tp['code']): ?>
                                                            <span class="badge bg-secondary me-2"><?= htmlspecialchars($tp['code']) ?></span>
                                                        <?php endif; ?>
                                                        <span><?= nl2br(htmlspecialchars($tp['description'])) ?></span>
                                                        <?php if ($tp['success_criteria']): ?>
                                                            <div class="mt-1">
                                                                <small class="text-muted">
                                                                    <strong>Kriteria Keberhasilan:</strong> 
                                                                    <?= htmlspecialchars($tp['success_criteria']) ?>
                                                                </small>
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php if ($tp['jp_estimate_default']): ?>
                                                            <small class="text-muted d-block mt-1">
                                                                <i class="bi bi-clock me-1"></i>
                                                                Estimasi JP: <?= $tp['jp_estimate_default'] ?>
                                                            </small>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <button type="button" class="btn btn-sm btn-warning" 
                                                                onclick="editTP(<?= htmlspecialchars(json_encode($tp)) ?>, <?= $cp['id'] ?>)">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <form method="POST" action="<?= base_url('gurumapel/deleteTP/' . $tp['id']) ?>" 
                                                              style="display: inline;" onsubmit="return confirm('Hapus TP ini?')">
                                                            <?= CSRF::field() ?>
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ol>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- TAB ATP -->
    <div class="tab-pane fade" id="atp" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Alur Tujuan Pembelajaran (ATP)</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalATP" onclick="resetATPForm()">
                    <i class="bi bi-plus-circle me-1"></i>Tambah ATP
                </button>
            </div>
            <div class="card-body">
                <?php if (empty($atps)): ?>
                    <p class="text-muted text-center py-3">Belum ada ATP. Silakan tambahkan ATP terlebih dahulu.</p>
                <?php else: ?>
                    <?php foreach ($atps as $atp): ?>
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0"><?= htmlspecialchars($atp['name']) ?></h6>
                                        <small>
                                            <span class="badge bg-light text-primary me-2"><?= htmlspecialchars($atp['fase_name']) ?></span>
                                            <span class="badge bg-light text-primary me-2">
                                                <?= htmlspecialchars($atp['school_year']) ?> - Semester <?= $atp['semester'] ?>
                                            </span>
                                            <span class="badge bg-<?= $atp['status'] === 'published' ? 'success' : 'warning' ?>">
                                                <?= ucfirst($atp['status']) ?>
                                            </span>
                                        </small>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-light" 
                                                onclick="editATP(<?= htmlspecialchars(json_encode($atp)) ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-light" 
                                                onclick="manageATPItems(<?= $atp['id'] ?>, '<?= htmlspecialchars($atp['name']) ?>')">
                                            <i class="bi bi-list-ul"></i> Kelola Item
                                        </button>
                                        <form method="POST" action="<?= base_url('gurumapel/deleteATP/' . $atp['id']) ?>" 
                                              style="display: inline;" onsubmit="return confirm('Hapus ATP ini?')">
                                            <?= CSRF::field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($atp['items'])): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th width="5%">No</th>
                                                    <th width="15%">Kelas</th>
                                                    <th>TP</th>
                                                    <th width="10%">Pertemuan</th>
                                                    <th width="10%">JP</th>
                                                    <th width="15%">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = 1; foreach ($atp['items'] as $item): ?>
                                                    <tr>
                                                        <td><?= $no++ ?></td>
                                                        <td><span class="badge bg-info"><?= htmlspecialchars($item['nama_kelas']) ?></span></td>
                                                        <td>
                                                            <?php if ($item['tp_code']): ?>
                                                                <span class="badge bg-secondary me-1"><?= htmlspecialchars($item['tp_code']) ?></span>
                                                            <?php endif; ?>
                                                            <?= htmlspecialchars(substr($item['tp_description'], 0, 80)) ?>...
                                                        </td>
                                                        <td><?= $item['meeting_count'] ?></td>
                                                        <td><?= $item['jp_total'] ?? '-' ?></td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-warning" 
                                                                    onclick="editATPItem(<?= htmlspecialchars(json_encode($item)) ?>, <?= $atp['id'] ?>)">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <form method="POST" action="<?= base_url('gurumapel/deleteATPItem/' . $item['id']) ?>" 
                                                                  style="display: inline;" onsubmit="return confirm('Hapus item ini?')">
                                                                <?= CSRF::field() ?>
                                                                <button type="submit" class="btn btn-sm btn-danger">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted mb-0">Belum ada item ATP. Klik "Kelola Item" untuk menambahkan.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- TAB MODUL AJAR -->
    <div class="tab-pane fade" id="modul" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Modul Ajar</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalModule" onclick="resetModuleForm()">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Modul Ajar
                </button>
            </div>
            <div class="card-body">
                <?php if (empty($modules)): ?>
                    <p class="text-muted text-center py-3">Belum ada Modul Ajar. Silakan tambahkan Modul Ajar terlebih dahulu.</p>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($modules as $module): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title"><?= htmlspecialchars($module['title']) ?></h6>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <span class="badge bg-info"><?= htmlspecialchars($module['nama_kelas']) ?></span>
                                                <span class="badge bg-<?= $module['status'] === 'published' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst($module['status']) ?>
                                                </span>
                                            </small>
                                        </p>
                                        <p class="card-text small">
                                            <strong>TP:</strong> <?= htmlspecialchars(substr($module['tp_description'], 0, 80)) ?>...<br>
                                            <strong>Pertemuan:</strong> <?= $module['meeting_count'] ?><br>
                                            <?php if ($module['jp_total']): ?>
                                                <strong>JP:</strong> <?= $module['jp_total'] ?>
                                            <?php endif; ?>
                                        </p>
                                        <div class="d-flex gap-2">
                                            <a href="<?= base_url('gurumapel/moduleDetail/' . $module['id']) ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye me-1"></i>Detail
                                            </a>
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    onclick="editModule(<?= htmlspecialchars(json_encode($module)) ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" action="<?= base_url('gurumapel/deleteModule/' . $module['id']) ?>" 
                                                  style="display: inline;" onsubmit="return confirm('Hapus Modul Ajar ini?')">
                                                <?= CSRF::field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL ELEMENT -->
<div class="modal fade" id="modalElement" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('gurumapel/saveElement') ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="subject_id" value="<?= $assignment['subject_id'] ?>">
                <input type="hidden" name="element_id" id="element_id">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah/Edit Elemen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Fase <span class="text-danger">*</span></label>
                        <select class="form-select" name="phase_id" id="phase_id_element" required>
                            <option value="">Pilih Fase</option>
                            <?php foreach ($phases as $phase): ?>
                                <option value="<?= $phase['id'] ?>"><?= htmlspecialchars($phase['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode (Optional)</label>
                        <input type="text" class="form-control" name="code" id="code_element">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Elemen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="name_element" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" id="description_element" rows="3"></textarea>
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

<!-- MODAL CP -->
<div class="modal fade" id="modalCP" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('gurumapel/saveCP') ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="cp_id" id="cp_id">
                <input type="hidden" name="element_id" id="element_id_cp">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah/Edit Capaian Pembelajaran (CP)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info" id="element_info_cp"></div>
                    <div class="mb-3">
                        <label class="form-label">Kode (Optional)</label>
                        <input type="text" class="form-control" name="code" id="code_cp">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi CP <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="description" id="description_cp" rows="5" required></textarea>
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

<!-- MODAL TP -->
<div class="modal fade" id="modalTP" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('gurumapel/saveTP') ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="tp_id" id="tp_id">
                <input type="hidden" name="cp_id" id="cp_id_tp">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah/Edit Tujuan Pembelajaran (TP)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>CP:</strong> <span id="cp_info_tp"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode (Optional)</label>
                        <input type="text" class="form-control" name="code" id="code_tp">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi TP <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="description" id="description_tp" rows="4" required></textarea>
                        <small class="form-text text-muted">Gunakan kata kerja terukur (menjelaskan, mengidentifikasi, membuat, dll.)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kriteria Keberhasilan (Optional)</label>
                        <textarea class="form-control" name="success_criteria" id="success_criteria_tp" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estimasi JP Default (Optional)</label>
                        <input type="number" class="form-control" name="jp_estimate_default" id="jp_estimate_tp" min="1">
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

<!-- MODAL ATP -->
<div class="modal fade" id="modalATP" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('gurumapel/saveATP') ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="assignment_id" value="<?= $assignment['id'] ?>">
                <input type="hidden" name="atp_id" id="atp_id">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah/Edit ATP</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Fase <span class="text-danger">*</span></label>
                        <select class="form-select" name="phase_id" id="phase_id_atp" required>
                            <option value="">Pilih Fase</option>
                            <?php foreach ($phases as $phase): ?>
                                <option value="<?= $phase['id'] ?>"><?= htmlspecialchars($phase['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama ATP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="name_atp" required
                               placeholder="Contoh: ATP Informatika Fase D Semester 1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="status_atp">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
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

<!-- MODAL ATP ITEM -->
<div class="modal fade" id="modalATPItem" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('gurumapel/saveATPItem') ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="atp_id" id="atp_id_item">
                <input type="hidden" name="atp_item_id" id="atp_item_id">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah/Edit ATP Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">TP <span class="text-danger">*</span></label>
                        <select class="form-select" name="tp_id" id="tp_id_atp_item" required>
                            <option value="">Pilih TP</option>
                            <?php foreach ($tps as $tp): ?>
                                <option value="<?= $tp['id'] ?>" 
                                        data-jp="<?= $tp['jp_estimate_default'] ?? '' ?>">
                                    <?= htmlspecialchars($tp['code'] ? $tp['code'] . ' - ' : '') ?>
                                    <?= htmlspecialchars(substr($tp['description'], 0, 80)) ?>...
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelas <span class="text-danger">*</span></label>
                        <select class="form-select" name="class_id" id="class_id_atp_item" required>
                            <option value="<?= $assignment['class_id'] ?>"><?= htmlspecialchars($assignment['nama_kelas']) ?></option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Urutan <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="order_no" id="order_no_atp_item" required min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jumlah Pertemuan <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="meeting_count" id="meeting_count_atp_item" required min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">JP Total (Optional)</label>
                            <input type="number" class="form-control" name="jp_total" id="jp_total_atp_item" min="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Optional)</label>
                        <textarea class="form-control" name="notes" id="notes_atp_item" rows="2"></textarea>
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

<!-- MODAL MODULE -->
<div class="modal fade" id="modalModule" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('gurumapel/saveModule') ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="module_id" id="module_id">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah/Edit Modul Ajar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ATP Item <span class="text-danger">*</span></label>
                        <select class="form-select" name="atp_item_id" id="atp_item_id_module" required>
                            <option value="">Pilih ATP Item</option>
                            <?php foreach ($atps as $atp): ?>
                                <?php if (!empty($atp['items'])): ?>
                                    <optgroup label="<?= htmlspecialchars($atp['name']) ?>">
                                        <?php foreach ($atp['items'] as $item): ?>
                                            <option value="<?= $item['id'] ?>" 
                                                    data-meeting="<?= $item['meeting_count'] ?>"
                                                    data-jp="<?= $item['jp_total'] ?? '' ?>">
                                                <?= htmlspecialchars($item['nama_kelas']) ?> - 
                                                <?= htmlspecialchars(substr($item['tp_description'], 0, 50)) ?>...
                                                (<?= $item['meeting_count'] ?> pertemuan)
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Modul <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" id="title_module" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Pertemuan</label>
                            <input type="number" class="form-control" name="meeting_count" id="meeting_count_module" min="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">JP Total</label>
                            <input type="number" class="form-control" name="jp_total" id="jp_total_module" min="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="status_module">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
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

<script>
// Element Functions
function resetElementForm() {
    document.getElementById('element_id').value = '';
    document.getElementById('phase_id_element').value = '';
    document.getElementById('code_element').value = '';
    document.getElementById('name_element').value = '';
    document.getElementById('description_element').value = '';
}

function editElement(element) {
    document.getElementById('element_id').value = element.id;
    document.getElementById('phase_id_element').value = element.phase_id;
    document.getElementById('code_element').value = element.code || '';
    document.getElementById('name_element').value = element.name;
    document.getElementById('description_element').value = element.description || '';
    new bootstrap.Modal(document.getElementById('modalElement')).show();
}

// CP Functions
function resetCPForm() {
    document.getElementById('cp_id').value = '';
    document.getElementById('element_id_cp').value = '';
    document.getElementById('code_cp').value = '';
    document.getElementById('description_cp').value = '';
    document.getElementById('element_info_cp').textContent = '';
}

function addCP(elementId, elementName) {
    document.getElementById('cp_id').value = '';
    document.getElementById('element_id_cp').value = elementId;
    document.getElementById('element_info_cp').textContent = 'Elemen: ' + elementName;
    document.getElementById('code_cp').value = '';
    document.getElementById('description_cp').value = '';
    new bootstrap.Modal(document.getElementById('modalCP')).show();
}

function editCP(cp) {
    document.getElementById('cp_id').value = cp.id;
    document.getElementById('element_id_cp').value = cp.element_id;
    document.getElementById('code_cp').value = cp.code || '';
    document.getElementById('description_cp').value = cp.description;
    document.getElementById('element_info_cp').textContent = 'Elemen: ' + cp.element_name;
    new bootstrap.Modal(document.getElementById('modalCP')).show();
}

// TP Functions
function addTP(cpId, cpDescription) {
    document.getElementById('tp_id').value = '';
    document.getElementById('cp_id_tp').value = cpId;
    document.getElementById('cp_info_tp').textContent = cpDescription;
    document.getElementById('code_tp').value = '';
    document.getElementById('description_tp').value = '';
    document.getElementById('success_criteria_tp').value = '';
    document.getElementById('jp_estimate_tp').value = '';
    new bootstrap.Modal(document.getElementById('modalTP')).show();
}

function editTP(tp, cpId) {
    document.getElementById('tp_id').value = tp.id;
    document.getElementById('cp_id_tp').value = cpId;
    document.getElementById('code_tp').value = tp.code || '';
    document.getElementById('description_tp').value = tp.description;
    document.getElementById('success_criteria_tp').value = tp.success_criteria || '';
    document.getElementById('jp_estimate_tp').value = tp.jp_estimate_default || '';
    // Get CP info
    <?php foreach ($cps as $cp): ?>
        if (<?= $cp['id'] ?> == cpId) {
            document.getElementById('cp_info_tp').textContent = '<?= addslashes(substr($cp['description'], 0, 100)) ?>...';
        }
    <?php endforeach; ?>
    new bootstrap.Modal(document.getElementById('modalTP')).show();
}

// ATP Functions
function resetATPForm() {
    document.getElementById('atp_id').value = '';
    document.getElementById('phase_id_atp').value = '';
    document.getElementById('name_atp').value = '';
    document.getElementById('status_atp').value = 'draft';
}

function editATP(atp) {
    document.getElementById('atp_id').value = atp.id;
    document.getElementById('phase_id_atp').value = atp.phase_id;
    document.getElementById('name_atp').value = atp.name;
    document.getElementById('status_atp').value = atp.status;
    new bootstrap.Modal(document.getElementById('modalATP')).show();
}

function manageATPItems(atpId, atpName) {
    // Redirect to ATP items management page or show modal
    // For now, show modal to add item
    document.getElementById('atp_id_item').value = atpId;
    document.getElementById('atp_item_id').value = '';
    document.getElementById('tp_id_atp_item').value = '';
    document.getElementById('order_no_atp_item').value = '';
    document.getElementById('meeting_count_atp_item').value = '1';
    document.getElementById('jp_total_atp_item').value = '';
    document.getElementById('notes_atp_item').value = '';
    new bootstrap.Modal(document.getElementById('modalATPItem')).show();
}

function editATPItem(item, atpId) {
    document.getElementById('atp_id_item').value = atpId;
    document.getElementById('atp_item_id').value = item.id;
    document.getElementById('tp_id_atp_item').value = item.tp_id;
    document.getElementById('order_no_atp_item').value = item.order_no;
    document.getElementById('meeting_count_atp_item').value = item.meeting_count;
    document.getElementById('jp_total_atp_item').value = item.jp_total || '';
    document.getElementById('notes_atp_item').value = item.notes || '';
    new bootstrap.Modal(document.getElementById('modalATPItem')).show();
}

// Module Functions
function resetModuleForm() {
    document.getElementById('module_id').value = '';
    document.getElementById('atp_item_id_module').value = '';
    document.getElementById('title_module').value = '';
    document.getElementById('meeting_count_module').value = '';
    document.getElementById('jp_total_module').value = '';
    document.getElementById('status_module').value = 'draft';
}

function editModule(module) {
    document.getElementById('module_id').value = module.id;
    document.getElementById('atp_item_id_module').value = module.atp_item_id;
    document.getElementById('title_module').value = module.title;
    document.getElementById('meeting_count_module').value = module.meeting_count;
    document.getElementById('jp_total_module').value = module.jp_total || '';
    document.getElementById('status_module').value = module.status;
    new bootstrap.Modal(document.getElementById('modalModule')).show();
}

// Auto-fill meeting_count and jp_total from ATP Item
document.getElementById('atp_item_id_module')?.addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    if (option.value) {
        const meetingCount = option.getAttribute('data-meeting');
        const jpTotal = option.getAttribute('data-jp');
        if (meetingCount) {
            document.getElementById('meeting_count_module').value = meetingCount;
        }
        if (jpTotal) {
            document.getElementById('jp_total_module').value = jpTotal;
        }
    }
});

// Auto-fill jp_total from TP
document.getElementById('tp_id_atp_item')?.addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    if (option.value) {
        const jpEstimate = option.getAttribute('data-jp');
        if (jpEstimate && !document.getElementById('jp_total_atp_item').value) {
            document.getElementById('jp_total_atp_item').value = jpEstimate;
        }
    }
});
</script>
