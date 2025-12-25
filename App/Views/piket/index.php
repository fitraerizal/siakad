<?php
// Extract variables
$piket = $piket ?? [];
$piketGrid = $piketGrid ?? [];
$tahunAjaranList = $tahunAjaranList ?? [];
$hariList = $hariList ?? ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$search = $search ?? '';
$hari = $hari ?? '';
$tahunAjaran = $tahunAjaran ?? '';
$semester = $semester ?? '';
$success = flash('success');
$error = flash('error');
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Pengelolaan Jadwal Piket Guru</h2>
        <p class="text-muted">Kelola jadwal piket guru berdasarkan hari dalam seminggu</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('piket/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Jadwal Piket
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
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-funnel-fill me-2"></i>Filter & Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= base_url('piket') ?>" class="row g-3">
            <div class="col-md-3">
                <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                <select class="form-select" id="tahun_ajaran" name="tahun_ajaran">
                    <option value="">Semua Tahun Ajaran</option>
                    <?php foreach ($tahunAjaranList as $ta): ?>
                        <option value="<?= htmlspecialchars($ta) ?>" <?= $tahunAjaran === $ta ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ta) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="semester" class="form-label">Semester</label>
                <select class="form-select" id="semester" name="semester">
                    <option value="">Semua</option>
                    <option value="1" <?= $semester === '1' ? 'selected' : '' ?>>Semester 1</option>
                    <option value="2" <?= $semester === '2' ? 'selected' : '' ?>>Semester 2</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="hari" class="form-label">Hari</label>
                <select class="form-select" id="hari" name="hari">
                    <option value="">Semua Hari</option>
                    <?php foreach ($hariList as $h): ?>
                        <option value="<?= htmlspecialchars($h) ?>" <?= $hari === $h ? 'selected' : '' ?>>
                            <?= htmlspecialchars($h) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="search" class="form-label">Cari Guru</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Nama, No. HP, Email" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="<?= base_url('piket') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Jadwal Piket Grid (Per Hari) -->
<?php if (!empty($tahunAjaran) && !empty($semester)): ?>
<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">
            <i class="bi bi-calendar-week me-2"></i>Jadwal Piket Guru - <?= htmlspecialchars($tahunAjaran) ?> - Semester <?= htmlspecialchars($semester) ?>
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <?php foreach ($hariList as $h): ?>
                <div class="col-md-4 mb-4">
                    <div class="card border-primary h-100">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-calendar3 me-2"></i><?= htmlspecialchars($h) ?>
                                <span class="badge bg-light text-primary ms-2">
                                    <?= isset($piketGrid[$h]) ? count($piketGrid[$h]) : 0 ?> Guru
                                </span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <?php if (empty($piketGrid[$h])): ?>
                                <div class="text-muted text-center py-3">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Tidak ada guru piket
                                </div>
                            <?php else: ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($piketGrid[$h] as $p): ?>
                                        <div class="list-group-item px-0 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong><?= htmlspecialchars($p['nama_guru']) ?></strong>
                                                    <?php if ($p['nomor_hp']): ?>
                                                        <br><small class="text-muted">
                                                            <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($p['nomor_hp']) ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-end">
                                                    <?php if ($p['status'] === 'aktif'): ?>
                                                        <span class="badge bg-success">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Nonaktif</span>
                                                    <?php endif; ?>
                                                    <div class="btn-group btn-group-sm mt-2">
                                                        <a href="<?= base_url('piket/edit/' . $p['id']) ?>" 
                                                           class="btn btn-sm btn-warning" title="Edit">
                                                            <i class="bi bi-pencil-fill"></i>
                                                        </a>
                                                        <form method="POST" action="<?= base_url('piket/delete/' . $p['id']) ?>" 
                                                              class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal piket ini?');">
                                                            <?= CSRF::field() ?>
                                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                                <i class="bi bi-trash-fill"></i>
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
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Data Table (List View) -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>Daftar Jadwal Piket Guru
            <span class="badge bg-primary ms-2"><?= count($piket) ?></span>
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($piket)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                Tidak ada jadwal piket guru yang ditemukan.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Guru</th>
                            <th>No. HP</th>
                            <th>Email</th>
                            <th>Tahun Ajaran</th>
                            <th>Semester</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($piket as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <span class="badge bg-info"><?= htmlspecialchars($item['hari']) ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($item['nama_guru']) ?></strong>
                                </td>
                                <td>
                                    <?php if ($item['nomor_hp']): ?>
                                        <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($item['nomor_hp']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($item['email']): ?>
                                        <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($item['email']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($item['tahun_ajaran']) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($item['semester']) ?></span>
                                </td>
                                <td>
                                    <?php if ($item['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('piket/edit/' . $item['id']) ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form method="POST" action="<?= base_url('piket/delete/' . $item['id']) ?>" 
                                          class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal piket ini?');">
                                        <?= CSRF::field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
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

