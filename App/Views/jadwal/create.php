<?php
// Extract variables
$kelasList = $kelasList ?? [];
$mapelList = $mapelList ?? [];
$hariList = $hariList ?? [];
$tahunAjaran = $tahunAjaran ?? '';
$error = flash('error');
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Tambah Jadwal Pelajaran</h2>
        <p class="text-muted">Tambahkan jadwal pelajaran baru</p>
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
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-plus-circle-fill me-2"></i>Form Tambah Jadwal</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('jadwal/store') ?>" id="jadwalForm">
            <?= CSRF::field() ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tahun_ajaran" class="form-label">
                        Tahun Ajaran <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                           value="<?= htmlspecialchars($tahunAjaran) ?>" 
                           pattern="\d{4}/\d{4}" 
                           placeholder="2024/2025" required>
                    <small class="text-muted">Format: YYYY/YYYY (contoh: 2024/2025)</small>
                </div>
                
                <div class="col-md-6">
                    <label for="semester" class="form-label">
                        Semester <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="semester" name="semester" required>
                        <option value="1" selected>Semester 1</option>
                        <option value="2">Semester 2</option>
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
                                        <option value="<?= $k['id'] ?>">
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
                                        <option value="<?= $m['id'] ?>">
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
                        <option value="">Pilih Guru (Pilih kelas dan mata pelajaran terlebih dahulu)</option>
                    </select>
                    <small class="text-muted">Guru akan muncul setelah memilih kelas dan mata pelajaran</small>
                </div>
                
                <div class="col-md-6">
                    <label for="hari" class="form-label">
                        Hari <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="hari" name="hari" required>
                        <option value="">Pilih Hari</option>
                        <?php foreach ($hariList as $h): ?>
                            <option value="<?= htmlspecialchars($h) ?>"><?= htmlspecialchars($h) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="jam_mulai" class="form-label">
                        Jam Mulai <span class="text-danger">*</span>
                    </label>
                    <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" required>
                </div>
                
                <div class="col-md-4">
                    <label for="jam_selesai" class="form-label">
                        Jam Selesai <span class="text-danger">*</span>
                    </label>
                    <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" required>
                </div>
                
                <div class="col-md-4">
                    <label for="ruangan" class="form-label">Ruangan</label>
                    <input type="text" class="form-control" id="ruangan" name="ruangan" 
                           placeholder="Contoh: Lab. Komputer">
                    <small class="text-muted">Opsional</small>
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
                    <i class="bi bi-check-circle me-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelasSelect = document.getElementById('kelas_id');
    const mapelSelect = document.getElementById('mata_pelajaran_id');
    const guruSelect = document.getElementById('guru_id');
    const tahunAjaranInput = document.getElementById('tahun_ajaran');
    
    function loadGuru() {
        const kelasId = kelasSelect.value;
        const mapelId = mapelSelect.value;
        const tahunAjaran = tahunAjaranInput.value;
        
        if (!kelasId || !mapelId || !tahunAjaran) {
            guruSelect.innerHTML = '<option value="">Pilih kelas dan mata pelajaran terlebih dahulu</option>';
            return;
        }
        
        // Show loading
        guruSelect.innerHTML = '<option value="">Memuat data guru...</option>';
        guruSelect.disabled = true;
        
        // Fetch guru
        fetch(`<?= base_url('jadwal/getGuruByKelasMapel') ?>?kelas_id=${kelasId}&mata_pelajaran_id=${mapelId}&tahun_ajaran=${tahunAjaran}`)
            .then(response => response.json())
            .then(data => {
                guruSelect.innerHTML = '<option value="">Pilih Guru</option>';
                if (data.length > 0) {
                    data.forEach(guru => {
                        const option = document.createElement('option');
                        option.value = guru.id;
                        option.textContent = `${guru.nama}${guru.nomor_hp ? ' - ' + guru.nomor_hp : ''}`;
                        guruSelect.appendChild(option);
                    });
                } else {
                    guruSelect.innerHTML = '<option value="">Tidak ada guru yang mengajar mata pelajaran ini di kelas ini</option>';
                }
                guruSelect.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                guruSelect.innerHTML = '<option value="">Error memuat data guru</option>';
                guruSelect.disabled = false;
            });
    }
    
    kelasSelect.addEventListener('change', loadGuru);
    mapelSelect.addEventListener('change', loadGuru);
    tahunAjaranInput.addEventListener('change', loadGuru);
});
</script>

