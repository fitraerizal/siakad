<?php
// Extract variables
$jadwal = $jadwal ?? [];
$kelasList = $kelasList ?? [];
$tahunAjaranList = $tahunAjaranList ?? [];
$hariList = $hariList ?? ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$search = $search ?? '';
$kelasId = $kelasId ?? '';
$hari = $hari ?? '';
$tahunAjaran = $tahunAjaran ?? '';
$semester = $semester ?? '';
$success = flash('success');
$error = flash('error');
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Pengelolaan Jadwal Pelajaran</h2>
        <p class="text-muted">Kelola jadwal pelajaran untuk setiap kelas</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('jadwal/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Jadwal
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
        <form method="GET" action="<?= base_url('jadwal') ?>" class="row g-3">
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
            <div class="col-md-3">
                <label for="kelas_id" class="form-label">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua Kelas</option>
                    <?php 
                    $groupedKelas = [];
                    foreach ($kelasList as $k) {
                        $groupedKelas[$k['tingkat']][] = $k;
                    }
                    ?>
                    <?php foreach (['7', '8', '9'] as $tingkat): ?>
                        <?php if (isset($groupedKelas[$tingkat])): ?>
                            <optgroup label="Kelas <?= $tingkat ?>">
                                <?php foreach ($groupedKelas[$tingkat] as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= $kelasId == $k['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($k['nama_kelas']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endif; ?>
                    <?php endforeach; ?>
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
            <div class="col-md-2">
                <label for="search" class="form-label">Cari</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Kelas, Mapel, Guru" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-12 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="<?= base_url('jadwal') ?>" class="btn btn-secondary">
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
            <i class="bi bi-calendar-week me-2"></i>Daftar Jadwal Pelajaran
            <span class="badge bg-primary ms-2"><?= count($jadwal) ?></span>
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($jadwal)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                Tidak ada jadwal pelajaran yang ditemukan.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Ruangan</th>
                            <th>Semester</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($jadwal as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($item['nama_kelas']) ?></strong><br>
                                    <small class="text-muted">Kelas <?= htmlspecialchars($item['tingkat']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= htmlspecialchars($item['hari']) ?></span>
                                </td>
                                <td>
                                    <strong><?= date('H:i', strtotime($item['jam_mulai'])) ?></strong> - 
                                    <strong><?= date('H:i', strtotime($item['jam_selesai'])) ?></strong>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($item['nama_mapel']) ?></strong><br>
                                    <small class="text-muted">
                                        <span class="badge bg-secondary"><?= htmlspecialchars($item['kode_mapel']) ?></span>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($item['kelompok']) ?></span>
                                    </small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($item['nama_guru']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($item['nomor_hp']) ?></small>
                                </td>
                                <td>
                                    <?php if ($item['ruangan']): ?>
                                        <span class="badge bg-success"><?= htmlspecialchars($item['ruangan']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($item['semester']) ?></span>
                                </td>
                                <td>
                                    <?php if ($item['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('jadwal/edit/' . $item['id']) ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form method="POST" action="<?= base_url('jadwal/delete/' . $item['id']) ?>" 
                                          class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');">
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

