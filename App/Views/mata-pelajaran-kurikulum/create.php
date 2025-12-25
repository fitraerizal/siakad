<?php
// Extract variables
$error = $error ?? null;
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Tambah Mata Pelajaran Baru</h2>
        <p class="text-muted">Buat mata pelajaran baru untuk sistem</p>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('matapelajarankurikulum') ?>" class="btn btn-secondary">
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
    <div class="card-body">
        <form method="POST" action="<?= base_url('matapelajarankurikulum/store') ?>" id="subjectForm">
            <?= CSRF::field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kode_mapel" class="form-label">
                        Kode Mata Pelajaran <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" 
                           placeholder="Contoh: MAT, IPA, BIND" required style="text-transform: uppercase;">
                    <small class="form-text text-muted">Contoh: MAT, IPA, BIND, PPKN</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="nama_mapel" class="form-label">
                        Nama Mata Pelajaran <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" 
                           placeholder="Contoh: Matematika" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label">
                        Kategori <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="kategori" name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="wajib">Mata Pelajaran Wajib</option>
                        <option value="pilihan">Mata Pelajaran Pilihan</option>
                        <option value="muatan_lokal">Mata Pelajaran Muatan Lokal</option>
                    </select>
                    <small class="form-text text-muted">
                        <strong>Mata Pelajaran Wajib:</strong> Mata pelajaran yang wajib diikuti semua siswa<br>
                        <strong>Mata Pelajaran Pilihan:</strong> Mata pelajaran yang dapat dipilih siswa<br>
                        <strong>Mata Pelajaran Muatan Lokal:</strong> Mata pelajaran muatan lokal sesuai daerah
                    </small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="aktif" selected>Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                          placeholder="Deskripsi atau keterangan mata pelajaran"></textarea>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Simpan Mata Pelajaran
                    </button>
                    <a href="<?= base_url('matapelajarankurikulum') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('kode_mapel').addEventListener('input', function(e) {
    this.value = this.value.toUpperCase();
});
</script>

