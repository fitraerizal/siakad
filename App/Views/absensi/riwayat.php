<?php
// Extract variables
$user = $user ?? [];
$riwayat = $riwayat ?? [];
$totalPresensi = $totalPresensi ?? 0;
$totalPresensiBulanIni = $totalPresensiBulanIni ?? 0;
$bulan = $bulan ?? date('m');
$tahun = $tahun ?? date('Y');
$error = $error ?? null;
$success = $success ?? null;
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Riwayat Presensi</h2>
                <p class="text-muted">Lihat riwayat presensi Anda</p>
            </div>
            <div>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filter -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="<?= base_url('absensi/riwayat') ?>" class="row g-3">
                    <div class="col-md-4">
                        <label for="bulan" class="form-label">Bulan</label>
                        <select class="form-select" id="bulan" name="bulan">
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>" <?= $bulan == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="tahun" class="form-label">Tahun</label>
                        <select class="form-select" id="tahun" name="tahun">
                            <?php 
                            $currentYear = (int)date('Y');
                            for ($i = $currentYear; $i >= $currentYear - 2; $i--): 
                            ?>
                                <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-2"></i>Cari
                            </button>
                            <a href="<?= base_url('absensi/riwayat') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-clockwise me-2"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Presensi</h6>
                <h2 class="mb-0"><?= number_format($totalPresensi) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Presensi Bulan Ini</h6>
                <h2 class="mb-0"><?= number_format($totalPresensiBulanIni) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Tanggal Hari Ini</h6>
                <h5 class="mb-0"><?= date('d F Y') ?></h5>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-check me-2"></i>Data Presensi
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($riwayat)): ?>
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        Tidak ada data presensi untuk periode yang dipilih.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Waktu Masuk</th>
                                    <th>Status Masuk</th>
                                    <th>Waktu Pulang</th>
                                    <th>Status Pulang</th>
                                    <th>Total Jam</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $index => $presensi): ?>
                                    <?php
                                    $waktuMasuk = $presensi['waktu_masuk'] ?? null;
                                    $waktuPulang = $presensi['waktu_pulang'] ?? null;
                                    $totalJam = '-';
                                    
                                    if ($waktuMasuk && $waktuPulang) {
                                        $masuk = strtotime($waktuMasuk);
                                        $pulang = strtotime($waktuPulang);
                                        $selisih = $pulang - $masuk;
                                        $jam = floor($selisih / 3600);
                                        $menit = floor(($selisih % 3600) / 60);
                                        $totalJam = $jam . ' jam ' . $menit . ' menit';
                                    }
                                    ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($presensi['tanggal'])) ?><br>
                                            <small class="text-muted"><?= date('l', strtotime($presensi['tanggal'])) ?></small>
                                        </td>
                                        <td>
                                            <?php if ($waktuMasuk): ?>
                                                <?= date('H:i:s', strtotime($waktuMasuk)) ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($presensi['status_masuk']): ?>
                                                <span class="badge bg-<?= $presensi['status_masuk'] === 'terlambat' ? 'warning' : ($presensi['status_masuk'] === 'hadir' ? 'success' : 'secondary') ?>">
                                                    <?= ucfirst($presensi['status_masuk']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($waktuPulang): ?>
                                                <?= date('H:i:s', strtotime($waktuPulang)) ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($presensi['status_pulang']): ?>
                                                <span class="badge bg-success">
                                                    <?= ucfirst($presensi['status_pulang']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $totalJam ?></td>
                                        <td>
                                            <?php if ($presensi['keterangan']): ?>
                                                <small><?= htmlspecialchars($presensi['keterangan']) ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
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
</div>

