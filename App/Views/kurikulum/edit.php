<?php
// Extract variables
$dataMengajar = $dataMengajar ?? [];
$guruList = $guruList ?? [];
$mapelList = $mapelList ?? [];
$kelasList = $kelasList ?? [];
$error = flash('error');
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Edit Data Mengajar Guru</h2>
        <p class="text-muted">Edit data mengajar guru</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('kurikulum') ?>" class="btn btn-secondary">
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
        <h5 class="mb-0"><i class="bi bi-pencil-fill me-2"></i>Form Edit Data Mengajar</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('kurikulum/update/' . $dataMengajar['id']) ?>">
            <?= CSRF::field() ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="guru_id" class="form-label">
                        Guru <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="guru_id" name="guru_id" required>
                        <option value="">Pilih Guru</option>
                        <?php foreach ($guruList as $guru): ?>
                            <option value="<?= $guru['id'] ?>" <?= $dataMengajar['guru_id'] == $guru['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($guru['nama']) ?> 
                                <?php if (!empty($guru['nomor_hp'])): ?>
                                    - <?= htmlspecialchars($guru['nomor_hp']) ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Pilih guru yang akan mengajar</small>
                </div>
                
                <div class="col-md-6">
                    <label for="mata_pelajaran_id" class="form-label">
                        Mata Pelajaran <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                        <option value="">Pilih Mata Pelajaran</option>
                        <?php 
                        $groupedMapel = [];
                        foreach ($mapelList as $mapel) {
                            $groupedMapel[$mapel['kelompok']][] = $mapel;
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
                                    <?php foreach ($groupedMapel[$kategori] as $mapel): ?>
                                        <option value="<?= $mapel['id'] ?>" <?= $dataMengajar['mata_pelajaran_id'] == $mapel['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($mapel['nama_mapel']) ?> 
                                            (<?= htmlspecialchars($mapel['kode_mapel']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Pilih mata pelajaran yang akan diajar</small>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tahun_ajaran" class="form-label">
                        Tahun Ajaran <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                           value="<?= htmlspecialchars($dataMengajar['tahun_ajaran']) ?>" 
                           pattern="\d{4}/\d{4}" 
                           placeholder="2024/2025" required>
                    <small class="text-muted">Format: YYYY/YYYY (contoh: 2024/2025)</small>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Pilihan Kelas</label>
                    <?php $isSemuaKelas = ($dataMengajar['kelas_id'] === null); ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="semua_kelas" 
                               name="semua_kelas" value="1" <?= $isSemuaKelas ? 'checked' : '' ?>>
                        <label class="form-check-label" for="semua_kelas">
                            <strong>Semua Kelas</strong> (Guru mengajar di semua kelas untuk mata pelajaran ini)
                        </label>
                    </div>
                    <div id="kelas_selection" style="display: <?= $isSemuaKelas ? 'none' : 'block' ?>;">
                        <label for="kelas_id" class="form-label">Kelas Spesifik</label>
                        <select class="form-select" id="kelas_id" name="kelas_id">
                            <option value="">Pilih Kelas (Opsional)</option>
                            <?php 
                            $groupedKelas = [];
                            foreach ($kelasList as $kelas) {
                                $groupedKelas[$kelas['tingkat']][] = $kelas;
                            }
                            ?>
                            <?php foreach (['7', '8', '9'] as $tingkat): ?>
                                <?php if (isset($groupedKelas[$tingkat])): ?>
                                    <optgroup label="Kelas <?= $tingkat ?>">
                                        <?php foreach ($groupedKelas[$tingkat] as $kelas): ?>
                                            <option value="<?= $kelas['id'] ?>" 
                                                    <?= $dataMengajar['kelas_id'] == $kelas['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($kelas['nama_kelas']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Kosongkan jika ingin mengajar semua kelas, atau pilih kelas spesifik</small>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Catatan:</strong>
                <ul class="mb-0">
                    <li>Setiap guru dapat mengajar lebih dari 1 mata pelajaran</li>
                    <li>Setiap guru dapat mengajar di semua jenjang kelas</li>
                    <li>Jika "Semua Kelas" dicentang, guru akan mengajar mata pelajaran ini di semua kelas</li>
                    <li>Jika "Semua Kelas" tidak dicentang, Anda dapat memilih kelas spesifik (atau kosongkan untuk semua kelas)</li>
                </ul>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="<?= base_url('kurikulum') ?>" class="btn btn-secondary me-2">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const semuaKelasCheckbox = document.getElementById('semua_kelas');
    const kelasSelection = document.getElementById('kelas_selection');
    const kelasIdSelect = document.getElementById('kelas_id');
    
    semuaKelasCheckbox.addEventListener('change', function() {
        if (this.checked) {
            kelasSelection.style.display = 'none';
            kelasIdSelect.value = '';
            kelasIdSelect.removeAttribute('required');
        } else {
            kelasSelection.style.display = 'block';
        }
    });
});
</script>

