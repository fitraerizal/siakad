<?php
// Extract variables
$bulan = $bulan ?? date('Y-m');
$kelas = $kelas ?? '';
$absensi = $absensi ?? [];
$export = $export ?? '';
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Laporan Absensi Siswa</h2>
        <p class="text-muted">Laporan kehadiran dan absensi siswa</p>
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
        <form method="GET" action="<?= base_url('reports/absensi_siswa') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="bulan" class="form-label">Bulan</label>
                <input type="month" class="form-control" id="bulan" name="bulan" 
                       value="<?= htmlspecialchars($bulan) ?>">
            </div>
            <div class="col-md-4">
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
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-download me-2"></i>Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('reports/absensi_siswa?bulan=' . $bulan . '&kelas=' . $kelas . '&export=pdf') ?>">
                            <i class="bi bi-file-pdf me-2"></i>Export PDF
                        </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('reports/absensi_siswa?bulan=' . $bulan . '&kelas=' . $kelas . '&export=excel') ?>">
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
            <i class="bi bi-calendar-check me-2"></i>Laporan Absensi Siswa
            <?php if ($bulan): ?>
                - <?= date('F Y', strtotime($bulan . '-01')) ?>
            <?php endif; ?>
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($absensi)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Belum ada data absensi.</strong><br>
                Data absensi akan muncul setelah tabel siswa dan absensi dibuat dan diisi data.
            </div>
            
            <div class="alert alert-warning">
                <h6><i class="bi bi-exclamation-triangle me-2"></i>Catatan untuk Developer:</h6>
                <p class="mb-0">
                    Untuk menampilkan data absensi, pastikan tabel berikut sudah dibuat:
                </p>
                <ul class="mb-0 mt-2">
                    <li>Tabel <code>siswa</code> - Data siswa</li>
                    <li>Tabel <code>kelas</code> - Data kelas</li>
                    <li>Tabel <code>absensi</code> - Data absensi siswa</li>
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
                            <th>Hadir</th>
                            <th>Sakit</th>
                            <th>Izin</th>
                            <th>Alpa</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($absensi as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($item['nis'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['nama'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['kelas'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['hadir'] ?? 0) ?></td>
                                <td><?= htmlspecialchars($item['sakit'] ?? 0) ?></td>
                                <td><?= htmlspecialchars($item['izin'] ?? 0) ?></td>
                                <td><?= htmlspecialchars($item['alpa'] ?? 0) ?></td>
                                <td><?= htmlspecialchars($item['total'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

