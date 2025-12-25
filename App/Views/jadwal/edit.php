<?php
// Extract variables
$jadwal = $jadwal ?? [];
$kelasList = $kelasList ?? [];
$mapelList = $mapelList ?? [];
$guruList = $guruList ?? [];
$hariList = $hariList ?? [];
$error = flash('error');
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Edit Jadwal Pelajaran</h2>
        <p class="text-muted">Edit jadwal pelajaran</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('jadwal') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="bi bi-pencil-fill me-2"></i>Form Edit Jadwal</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('jadwal/update/' . $jadwal['id']) ?>">
            <?= CSRF::field() ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tahun_ajaran" class="form-label">
                        Tahun Ajaran <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                           value="<?= htmlspecialchars($jadwal['tahun_ajaran']) ?>" 
                           pattern="\d{4}/\d{4}" 
                           placeholder="2024/2025" required>
                    <small class="text-muted">Format: YYYY/YYYY (contoh: 2024/2025)</small>
                </div>
                
                <div class="col-md-6">
                    <label for="semester" class="form-label">
                        Semester <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="semester" name="semester" required>
                        <option value="1" <?= $jadwal['semester'] === '1' ? 'selected' : '' ?>>Semester 1</option>
                        <option value="2" <?= $jadwal['semester'] === '2' ? 'selected' : '' ?>>Semester 2</option>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kelas_id" class="form-label">
                        Kelas <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="kelas_id" name="kelas_id" required>
                        <option value="">Pilih Kelas</option>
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
                                        <option value="<?= $k['id'] ?>" <?= $jadwal['kelas_id'] == $k['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($k['nama_kelas']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="mata_pelajaran_id" class="form-label">
                        Mata Pelajaran <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                        <option value="">Pilih Mata Pelajaran</option>
                        <?php 
                        $groupedMapel = [];
                        foreach ($mapelList as $m) {
                            $groupedMapel[$m['kelompok']][] = $m;
                        }
                        ?>
                        <?php 
                        $kategoriLabels = [
                            'wajib' => 'Mata Pelajaran Wajib',
                            'pilihan' => 'Mata Pelajaran Pilihan',
                            'muatan_lokal' => 'Mata Pelajaran Muatan Lokal'
                        ];
                        foreach (['wajib', 'pilihan', 'muatan_lokal'] as $kategori): ?>
                            <?php if (isset($groupedMapel[$kategori])): ?>
                                <optgroup label="<?= $kategoriLabels[$kategori] ?>">
                                    <?php foreach ($groupedMapel[$kategori] as $m): ?>
                                        <option value="<?= $m['id'] ?>" <?= $jadwal['mata_pelajaran_id'] == $m['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($m['nama_mapel']) ?> 
                                            (<?= htmlspecialchars($m['kode_mapel']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="guru_id" class="form-label">
                        Guru <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="guru_id" name="guru_id" required>
                        <option value="">Pilih Guru</option>
                        <?php foreach ($guruList as $guru): ?>
                            <option value="<?= $guru['id'] ?>" <?= $jadwal['guru_id'] == $guru['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($guru['nama']) ?> 
                                <?php if (!empty($guru['nomor_hp'])): ?>
                                    - <?= htmlspecialchars($guru['nomor_hp']) ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="hari" class="form-label">
                        Hari <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="hari" name="hari" required>
                        <option value="">Pilih Hari</option>
                        <?php foreach ($hariList as $h): ?>
                            <option value="<?= htmlspecialchars($h) ?>" <?= $jadwal['hari'] === $h ? 'selected' : '' ?>>
                                <?= htmlspecialchars($h) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="jam_mulai" class="form-label">
                        Jam Mulai <span class="text-danger">*</span>
                    </label>
                    <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" 
                           value="<?= date('H:i', strtotime($jadwal['jam_mulai'])) ?>" required>
                </div>
                
                <div class="col-md-4">
                    <label for="jam_selesai" class="form-label">
                        Jam Selesai <span class="text-danger">*</span>
                    </label>
                    <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" 
                           value="<?= date('H:i', strtotime($jadwal['jam_selesai'])) ?>" required>
                </div>
                
                <div class="col-md-4">
                    <label for="ruangan" class="form-label">Ruangan</label>
                    <input type="text" class="form-control" id="ruangan" name="ruangan" 
                           value="<?= htmlspecialchars($jadwal['ruangan'] ?? '') ?>" 
                           placeholder="Contoh: Lab. Komputer">
                    <small class="text-muted">Opsional</small>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="aktif" <?= $jadwal['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= $jadwal['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Catatan:</strong>
                <ul class="mb-0">
                    <li>Sistem akan memeriksa konflik jadwal (kelas atau guru yang sama pada waktu yang sama)</li>
                    <li>Pastikan guru yang dipilih sudah ditugaskan untuk mengajar mata pelajaran di kelas tersebut</li>
                    <li>Jadwal akan otomatis diurutkan berdasarkan hari dan jam</li>
                </ul>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="<?= base_url('jadwal') ?>" class="btn btn-secondary me-2">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>

