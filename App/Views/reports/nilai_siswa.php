<?php
// Extract variables
$semester = $semester ?? '1';
$tahun = $tahun ?? date('Y');
$kelas = $kelas ?? '';
$nilai = $nilai ?? [];
$export = $export ?? '';
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Laporan Nilai Siswa</h2>
        <p class="text-muted">Laporan nilai dan rapor siswa</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('reports') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('reports/nilai_siswa') ?>" class="row g-3">
            <div class="col-md-3">
                <label for="semester" class="form-label">Semester</label>
                <select class="form-select" id="semester" name="semester">
                    <option value="1" <?= $semester === '1' ? 'selected' : '' ?>>Semester 1</option>
                    <option value="2" <?= $semester === '2' ? 'selected' : '' ?>>Semester 2</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="tahun" class="form-label">Tahun Ajaran</label>
                <input type="number" class="form-control" id="tahun" name="tahun" 
                       value="<?= htmlspecialchars($tahun) ?>" min="2020" max="2100">
            </div>
            <div class="col-md-3">
                <label for="kelas" class="form-label">Kelas</label>
                <select class="form-select" id="kelas" name="kelas">
                    <option value="">Semua Kelas</option>
                    <!-- TODO: Populate dari database setelah tabel kelas dibuat -->
                    <option value="7A" <?= $kelas === '7A' ? 'selected' : '' ?>>Kelas 7A</option>
                    <option value="7B" <?= $kelas === '7B' ? 'selected' : '' ?>>Kelas 7B</option>
                    <option value="8A" <?= $kelas === '8A' ? 'selected' : '' ?>>Kelas 8A</option>
                    <option value="8B" <?= $kelas === '8B' ? 'selected' : '' ?>>Kelas 8B</option>
                    <option value="9A" <?= $kelas === '9A' ? 'selected' : '' ?>>Kelas 9A</option>
                    <option value="9B" <?= $kelas === '9B' ? 'selected' : '' ?>>Kelas 9B</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-download me-2"></i>Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('reports/nilai_siswa?semester=' . $semester . '&tahun=' . $tahun . '&kelas=' . $kelas . '&export=pdf') ?>">
                            <i class="bi bi-file-pdf me-2"></i>Export PDF
                        </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('reports/nilai_siswa?semester=' . $semester . '&tahun=' . $tahun . '&kelas=' . $kelas . '&export=excel') ?>">
                            <i class="bi bi-file-excel me-2"></i>Export Excel
                        </a></li>
                    </ul>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Laporan -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="bi bi-clipboard-data me-2"></i>Laporan Nilai Siswa
            - Semester <?= $semester ?> Tahun <?= $tahun ?>
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($nilai)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Belum ada data nilai.</strong><br>
                Data nilai akan muncul setelah tabel siswa, mata pelajaran, dan nilai dibuat dan diisi data.
            </div>
            
            <div class="alert alert-warning">
                <h6><i class="bi bi-exclamation-triangle me-2"></i>Catatan untuk Developer:</h6>
                <p class="mb-0">
                    Untuk menampilkan data nilai, pastikan tabel berikut sudah dibuat:
                </p>
                <ul class="mb-0 mt-2">
                    <li>Tabel <code>siswa</code> - Data siswa</li>
                    <li>Tabel <code>kelas</code> - Data kelas</li>
                    <li>Tabel <code>mata_pelajaran</code> - Data mata pelajaran</li>
                    <li>Tabel <code>nilai</code> - Data nilai siswa</li>
                </ul>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Nilai</th>
                            <th>Grade</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($nilai as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($item['nis'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['nama'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['kelas'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['mata_pelajaran'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['nilai'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['grade'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['keterangan'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

