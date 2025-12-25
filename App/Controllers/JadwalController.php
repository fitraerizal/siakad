<?php
/**
 * Jadwal Controller
 * Menangani pengelolaan jadwal pelajaran untuk Wakil Kepala Sekolah Bidang Kurikulum
 */

class JadwalController extends Controller
{
    private $scheduleModel;
    private $kelasModel;
    private $subjectModel;
    private $teacherModel;
    private $teacherSubjectModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan role wakil kepala sekolah bidang kurikulum
        Auth::requireAuth();
        Auth::requireRole('wakil_kepala_sekolah_bidang_kurikulum');
        
        $this->scheduleModel = $this->model('Schedule');
        $this->kelasModel = $this->model('Kelas');
        $this->subjectModel = $this->model('Subject');
        $this->teacherModel = $this->model('Teacher');
        $this->teacherSubjectModel = $this->model('TeacherSubject');
    }
    
    /**
     * Index - List semua jadwal
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        $kelasId = $_GET['kelas_id'] ?? '';
        $hari = $_GET['hari'] ?? '';
        $tahunAjaran = $_GET['tahun_ajaran'] ?? '';
        $semester = $_GET['semester'] ?? '';
        
        // Build conditions
        $conditions = [];
        if ($kelasId) {
            $conditions['jp.kelas_id'] = $kelasId;
        }
        if ($hari) {
            $conditions['jp.hari'] = $hari;
        }
        if ($tahunAjaran) {
            $conditions['jp.tahun_ajaran'] = $tahunAjaran;
        }
        if ($semester) {
            $conditions['jp.semester'] = $semester;
        }
        
        // Get all jadwal
        $jadwal = $this->scheduleModel->getAllWithDetails($conditions);
        
        // Filter by search
        if ($search) {
            $jadwal = array_filter($jadwal, function($item) use ($search) {
                return stripos($item['nama_kelas'], $search) !== false ||
                       stripos($item['nama_mapel'], $search) !== false ||
                       stripos($item['nama_guru'], $search) !== false ||
                       stripos($item['ruangan'] ?? '', $search) !== false;
            });
        }
        
        // Get filter options
        $kelasList = $this->kelasModel->where(['status' => 'aktif']);
        
        // Get unique tahun ajaran
        $allJadwal = $this->scheduleModel->getAllWithDetails();
        $tahunAjaranList = array_unique(array_column($allJadwal, 'tahun_ajaran'));
        rsort($tahunAjaranList);
        
        // Set default tahun ajaran jika tidak ada
        if (empty($tahunAjaran) && !empty($tahunAjaranList)) {
            $tahunAjaran = $tahunAjaranList[0];
        } else if (empty($tahunAjaran)) {
            $currentYear = date('Y');
            $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        }
        
        // Set default semester jika tidak ada
        if (empty($semester)) {
            $semester = '1';
        }
        
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        $this->view('jadwal/index', [
            'title' => 'Pengelolaan Jadwal Pelajaran',
            'page_title' => 'Pengelolaan Jadwal Pelajaran',
            'jadwal' => $jadwal,
            'kelasList' => $kelasList,
            'tahunAjaranList' => $tahunAjaranList,
            'hariList' => $hariList,
            'search' => $search,
            'kelasId' => $kelasId,
            'hari' => $hari,
            'tahunAjaran' => $tahunAjaran,
            'semester' => $semester,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Create - Form tambah jadwal
     */
    public function create()
    {
        // Get all active classes
        $kelasList = $this->kelasModel->where(['status' => 'aktif']);
        
        // Get all active subjects
        $mapelList = $this->subjectModel->where(['status' => 'aktif']);
        
        // Get current tahun ajaran
        $currentYear = date('Y');
        $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        $this->view('jadwal/create', [
            'title' => 'Tambah Jadwal Pelajaran',
            'page_title' => 'Tambah Jadwal Pelajaran',
            'kelasList' => $kelasList,
            'mapelList' => $mapelList,
            'hariList' => $hariList,
            'tahunAjaran' => $tahunAjaran,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Get guru by kelas and mata pelajaran (AJAX)
     */
    public function getGuruByKelasMapel()
    {
        // Set header untuk JSON response
        header('Content-Type: application/json');
        
        $kelasId = $_GET['kelas_id'] ?? '';
        $mataPelajaranId = $_GET['mata_pelajaran_id'] ?? '';
        $tahunAjaran = $_GET['tahun_ajaran'] ?? '';
        
        if (empty($kelasId) || empty($mataPelajaranId)) {
            echo json_encode([]);
            exit;
        }
        
        if (empty($tahunAjaran)) {
            $currentYear = date('Y');
            $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        }
        
        // Get guru yang mengajar mata pelajaran ini di kelas ini atau semua kelas
        // Gunakan kondisi dengan prefix yang benar
        $conditions = [
            'gmp.mata_pelajaran_id' => $mataPelajaranId,
            'gmp.tahun_ajaran' => $tahunAjaran
        ];
        
        // Get semua guru yang mengajar mata pelajaran ini (bisa di kelas spesifik atau semua kelas)
        $guruMengajar = $this->teacherSubjectModel->getAllWithDetails($conditions);
        
        // Filter: ambil guru yang mengajar di kelas ini atau mengajar semua kelas (kelas_id IS NULL)
        $guruList = [];
        $guruIds = [];
        foreach ($guruMengajar as $gm) {
            if (($gm['kelas_id'] == $kelasId || $gm['kelas_id'] === null) && !in_array($gm['guru_id'], $guruIds)) {
                $guruList[] = [
                    'id' => $gm['guru_id'],
                    'nama' => $gm['nama_guru'],
                    'nomor_hp' => $gm['nomor_hp'] ?? ''
                ];
                $guruIds[] = $gm['guru_id'];
            }
        }
        
        echo json_encode($guruList);
        exit;
    }
    
    /**
     * Store - Simpan jadwal baru
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('jadwal');
            return;
        }
        
        // Get input
        $kelasId = InputSanitizer::post('kelas_id', 'int');
        $mataPelajaranId = InputSanitizer::post('mata_pelajaran_id', 'int');
        $guruId = InputSanitizer::post('guru_id', 'int');
        $hari = InputSanitizer::post('hari', 'string');
        $jamMulai = InputSanitizer::post('jam_mulai', 'string');
        $jamSelesai = InputSanitizer::post('jam_selesai', 'string');
        $ruangan = InputSanitizer::post('ruangan', 'string');
        $tahunAjaran = InputSanitizer::post('tahun_ajaran', 'string');
        $semester = InputSanitizer::post('semester', 'string');
        
        // Validate
        if (empty($kelasId) || empty($mataPelajaranId) || empty($guruId) || 
            empty($hari) || empty($jamMulai) || empty($jamSelesai)) {
            $this->setFlash('error', 'Semua field wajib diisi (kecuali ruangan)');
            $this->redirect('jadwal/create');
            return;
        }
        
        // Validate hari
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        if (!in_array($hari, $hariList)) {
            $this->setFlash('error', 'Hari tidak valid');
            $this->redirect('jadwal/create');
            return;
        }
        
        // Validate waktu
        if (strtotime($jamMulai) >= strtotime($jamSelesai)) {
            $this->setFlash('error', 'Jam selesai harus lebih besar dari jam mulai');
            $this->redirect('jadwal/create');
            return;
        }
        
        // Validate tahun ajaran format
        if (!empty($tahunAjaran) && !preg_match('/^\d{4}\/\d{4}$/', $tahunAjaran)) {
            $this->setFlash('error', 'Format tahun ajaran tidak valid. Gunakan format: YYYY/YYYY (contoh: 2024/2025)');
            $this->redirect('jadwal/create');
            return;
        }
        
        // Set default tahun ajaran jika tidak ada
        if (empty($tahunAjaran)) {
            $currentYear = date('Y');
            $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        }
        
        // Set default semester jika tidak ada
        if (empty($semester)) {
            $semester = '1';
        }
        
        // Prepare data
        $data = [
            'kelas_id' => $kelasId,
            'mata_pelajaran_id' => $mataPelajaranId,
            'guru_id' => $guruId,
            'hari' => $hari,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'ruangan' => $ruangan,
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'status' => 'aktif'
        ];
        
        // Create
        $id = $this->scheduleModel->createSchedule($data);
        
        if ($id) {
            $this->setFlash('success', 'Jadwal pelajaran berhasil ditambahkan');
        } else {
            // Check apakah ada konflik
            $conflicts = $this->scheduleModel->checkConflict(
                $kelasId,
                $hari,
                $jamMulai,
                $jamSelesai,
                $tahunAjaran,
                $semester
            );
            
            $conflictGuru = $this->scheduleModel->checkGuruConflict(
                $guruId,
                $hari,
                $jamMulai,
                $jamSelesai,
                $tahunAjaran,
                $semester
            );
            
            $errorMsg = 'Gagal menambahkan jadwal pelajaran. ';
            if (!empty($conflicts['kelas'])) {
                $errorMsg .= 'Konflik jadwal: Kelas sudah memiliki jadwal pada waktu yang sama. ';
            }
            if (!empty($conflictGuru)) {
                $errorMsg .= 'Konflik jadwal: Guru sudah mengajar di kelas lain pada waktu yang sama.';
            }
            if (empty($conflicts['kelas']) && empty($conflictGuru)) {
                $errorMsg .= 'Terjadi kesalahan saat menyimpan data.';
            }
            
            $this->setFlash('error', $errorMsg);
        }
        
        $this->redirect('jadwal');
    }
    
    /**
     * Edit - Form edit jadwal
     */
    public function edit($id)
    {
        $id = (int)$id;
        
        // Get jadwal
        $jadwal = $this->scheduleModel->getById($id);
        
        if (!$jadwal) {
            $this->setFlash('error', 'Jadwal tidak ditemukan');
            $this->redirect('jadwal');
            return;
        }
        
        // Get all active classes
        $kelasList = $this->kelasModel->where(['status' => 'aktif']);
        
        // Get all active subjects
        $mapelList = $this->subjectModel->where(['status' => 'aktif']);
        
        // Get guru yang mengajar mata pelajaran ini di kelas ini
        $guruMengajar = $this->teacherSubjectModel->getAllWithDetails([
            'gmp.mata_pelajaran_id' => $jadwal['mata_pelajaran_id'],
            'gmp.tahun_ajaran' => $jadwal['tahun_ajaran']
        ]);
        
        $guruList = [];
        $guruIds = [];
        foreach ($guruMengajar as $gm) {
            if (($gm['kelas_id'] == $jadwal['kelas_id'] || $gm['kelas_id'] === null) && 
                !in_array($gm['guru_id'], $guruIds)) {
                $guruList[] = [
                    'id' => $gm['guru_id'],
                    'nama' => $gm['nama_guru'],
                    'nomor_hp' => $gm['nomor_hp'] ?? ''
                ];
                $guruIds[] = $gm['guru_id'];
            }
        }
        
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        $this->view('jadwal/edit', [
            'title' => 'Edit Jadwal Pelajaran',
            'page_title' => 'Edit Jadwal Pelajaran',
            'jadwal' => $jadwal,
            'kelasList' => $kelasList,
            'mapelList' => $mapelList,
            'guruList' => $guruList,
            'hariList' => $hariList,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Update - Update jadwal
     */
    public function update($id)
    {
        $id = (int)$id;
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('jadwal');
            return;
        }
        
        // Get jadwal
        $jadwal = $this->scheduleModel->getById($id);
        
        if (!$jadwal) {
            $this->setFlash('error', 'Jadwal tidak ditemukan');
            $this->redirect('jadwal');
            return;
        }
        
        // Get input
        $kelasId = InputSanitizer::post('kelas_id', 'int');
        $mataPelajaranId = InputSanitizer::post('mata_pelajaran_id', 'int');
        $guruId = InputSanitizer::post('guru_id', 'int');
        $hari = InputSanitizer::post('hari', 'string');
        $jamMulai = InputSanitizer::post('jam_mulai', 'string');
        $jamSelesai = InputSanitizer::post('jam_selesai', 'string');
        $ruangan = InputSanitizer::post('ruangan', 'string');
        $tahunAjaran = InputSanitizer::post('tahun_ajaran', 'string');
        $semester = InputSanitizer::post('semester', 'string');
        $status = InputSanitizer::post('status', 'string');
        
        // Validate
        if (empty($kelasId) || empty($mataPelajaranId) || empty($guruId) || 
            empty($hari) || empty($jamMulai) || empty($jamSelesai)) {
            $this->setFlash('error', 'Semua field wajib diisi (kecuali ruangan)');
            $this->redirect('jadwal/edit/' . $id);
            return;
        }
        
        // Validate hari
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        if (!in_array($hari, $hariList)) {
            $this->setFlash('error', 'Hari tidak valid');
            $this->redirect('jadwal/edit/' . $id);
            return;
        }
        
        // Validate waktu
        if (strtotime($jamMulai) >= strtotime($jamSelesai)) {
            $this->setFlash('error', 'Jam selesai harus lebih besar dari jam mulai');
            $this->redirect('jadwal/edit/' . $id);
            return;
        }
        
        // Validate tahun ajaran format
        if (!empty($tahunAjaran) && !preg_match('/^\d{4}\/\d{4}$/', $tahunAjaran)) {
            $this->setFlash('error', 'Format tahun ajaran tidak valid. Gunakan format: YYYY/YYYY (contoh: 2024/2025)');
            $this->redirect('jadwal/edit/' . $id);
            return;
        }
        
        // Set default tahun ajaran jika tidak ada
        if (empty($tahunAjaran)) {
            $currentYear = date('Y');
            $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        }
        
        // Set default semester jika tidak ada
        if (empty($semester)) {
            $semester = '1';
        }
        
        // Set default status jika tidak ada
        if (empty($status)) {
            $status = 'aktif';
        }
        
        // Prepare data
        $data = [
            'kelas_id' => $kelasId,
            'mata_pelajaran_id' => $mataPelajaranId,
            'guru_id' => $guruId,
            'hari' => $hari,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'ruangan' => $ruangan,
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'status' => $status
        ];
        
        // Update
        $result = $this->scheduleModel->updateSchedule($id, $data);
        
        if ($result) {
            $this->setFlash('success', 'Jadwal pelajaran berhasil diupdate');
        } else {
            // Check apakah ada konflik
            $conflicts = $this->scheduleModel->checkConflict(
                $kelasId,
                $hari,
                $jamMulai,
                $jamSelesai,
                $tahunAjaran,
                $semester,
                $id
            );
            
            $conflictGuru = $this->scheduleModel->checkGuruConflict(
                $guruId,
                $hari,
                $jamMulai,
                $jamSelesai,
                $tahunAjaran,
                $semester,
                $id
            );
            
            $errorMsg = 'Gagal mengupdate jadwal pelajaran. ';
            if (!empty($conflicts['kelas'])) {
                $errorMsg .= 'Konflik jadwal: Kelas sudah memiliki jadwal pada waktu yang sama. ';
            }
            if (!empty($conflictGuru)) {
                $errorMsg .= 'Konflik jadwal: Guru sudah mengajar di kelas lain pada waktu yang sama.';
            }
            if (empty($conflicts['kelas']) && empty($conflictGuru)) {
                $errorMsg .= 'Terjadi kesalahan saat menyimpan data.';
            }
            
            $this->setFlash('error', $errorMsg);
        }
        
        $this->redirect('jadwal');
    }
    
    /**
     * Delete - Hapus jadwal
     */
    public function delete($id)
    {
        $id = (int)$id;
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('jadwal');
            return;
        }
        
        // Get jadwal
        $jadwal = $this->scheduleModel->getById($id);
        
        if (!$jadwal) {
            $this->setFlash('error', 'Jadwal tidak ditemukan');
            $this->redirect('jadwal');
            return;
        }
        
        // Delete
        $result = $this->scheduleModel->delete($id);
        
        if ($result) {
            $this->setFlash('success', 'Jadwal pelajaran berhasil dihapus');
        } else {
            $this->setFlash('error', 'Gagal menghapus jadwal pelajaran');
        }
        
        $this->redirect('jadwal');
    }
}

