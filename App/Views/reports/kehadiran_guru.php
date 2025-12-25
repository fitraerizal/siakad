<?php
// Extract variables
$bulan = $bulan ?? date('Y-m');
$kehadiran = $kehadiran ?? [];
$export = $export ?? '';
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Laporan Kehadiran Guru</h2>
        <p class="text-muted">Laporan kehadiran dan aktivitas guru</p>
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
        <form method="GET" action="<?= base_url('reports/kehadiran_guru') ?>" class="row g-3">
            <div class="col-md-4">
                <label for="bulan" class="form-label">Bulan</label>
                <input type="month" class="form-control" id="bulan" name="bulan" 
                       value="<?= htmlspecialchars($bulan) ?>">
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
                        <li><a class="dropdown-item" href="<?= base_url('reports/kehadiran_guru?bulan=' . $bulan . '&export=pdf') ?>">
                            <i class="bi bi-file-pdf me-2"></i>Export PDF
                        </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('reports/kehadiran_guru?bulan=' . $bulan . '&export=excel') ?>">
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
            <i class="bi bi-people me-2"></i>Laporan Kehadiran Guru
            <?php if ($bulan): ?>
                - <?= date('F Y', strtotime($bulan . '-01')) ?>
            <?php endif; ?>
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($kehadiran)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Belum ada data kehadiran guru untuk bulan ini.</strong><br>
                Data kehadiran akan muncul setelah guru melakukan login.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>Email</th>
                            <th>Nomor HP</th>
                            <th>Hari Hadir</th>
                            <th>Total Hari</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kehadiran as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($item['nama'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['email'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['nomor_hp'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($item['hari_hadir'] ?? 0) ?></td>
                                <td><?= htmlspecialchars($item['total_hari'] ?? 0) ?></td>
                                <td>
                                    <?php 
                                    $persentase = ($item['total_hari'] > 0) 
                                        ? round(($item['hari_hadir'] / $item['total_hari']) * 100, 2) 
                                        : 0;
                                    ?>
                                    <span class="badge bg-<?= $persentase >= 80 ? 'success' : ($persentase >= 60 ? 'warning' : 'danger') ?>">
                                        <?= $persentase ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

