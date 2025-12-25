<?php
// Extract variables
$dataMengajar = $dataMengajar ?? [];
$guruList = $guruList ?? [];
$mapelList = $mapelList ?? [];
$kelasList = $kelasList ?? [];
$tahunAjaranList = $tahunAjaranList ?? [];
$search = $search ?? '';
$guruId = $guruId ?? '';
$mapelId = $mapelId ?? '';
$kelasId = $kelasId ?? '';
$tahunAjaran = $tahunAjaran ?? '';
$success = flash('success');
$error = flash('error');
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Pengelolaan Data Mengajar Guru</h2>
        <p class="text-muted">Atur tugas mengajar guru dan tentukan siapa yang mengajar mata pelajaran apa</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('kurikulum/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Data Mengajar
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
        <form method="GET" action="<?= base_url('kurikulum') ?>" class="row g-3">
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
            <div class="col-md-3">
                <label for="guru_id" class="form-label">Guru</label>
                <select class="form-select" id="guru_id" name="guru_id">
                    <option value="">Semua Guru</option>
                    <?php foreach ($guruList as $guru): ?>
                        <option value="<?= $guru['id'] ?>" <?= $guruId == $guru['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($guru['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                <select class="form-select" id="mapel_id" name="mapel_id">
                    <option value="">Semua Mata Pelajaran</option>
                    <?php foreach ($mapelList as $mapel): ?>
                        <option value="<?= $mapel['id'] ?>" <?= $mapelId == $mapel['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($mapel['nama_mapel']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="kelas_id" class="form-label">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua Kelas</option>
                    <option value="all" <?= $kelasId === 'all' ? 'selected' : '' ?>>Semua Kelas (Global)</option>
                    <?php foreach ($kelasList as $kelas): ?>
                        <option value="<?= $kelas['id'] ?>" <?= $kelasId == $kelas['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kelas['nama_kelas']) ?> (<?= $kelas['tingkat'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="search" class="form-label">Cari</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Nama Guru, Mata Pelajaran, atau Kelas" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="<?= base_url('kurikulum') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>Data Mengajar Guru
            <span class="badge bg-primary ms-2"><?= count($dataMengajar) ?></span>
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($dataMengajar)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                Tidak ada data mengajar yang ditemukan.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($dataMengajar as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($item['nama_guru']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($item['nomor_hp']) ?></small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($item['nama_mapel']) ?></strong><br>
                                    <small class="text-muted">
                                        <span class="badge bg-info"><?= htmlspecialchars($item['kode_mapel']) ?></span>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($item['kelompok']) ?></span>
                                    </small>
                                </td>
                                <td>
                                    <?php if ($item['kelas_id'] === null): ?>
                                        <span class="badge bg-success">Semua Kelas</span>
                                    <?php else: ?>
                                        <strong><?= htmlspecialchars($item['nama_kelas']) ?></strong><br>
                                        <small class="text-muted">Kelas <?= htmlspecialchars($item['tingkat']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($item['tahun_ajaran']) ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('kurikulum/edit/' . $item['id']) ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form method="POST" action="<?= base_url('kurikulum/delete/' . $item['id']) ?>" 
                                          class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mengajar ini?');">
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

