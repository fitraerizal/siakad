<?php
/**
 * Piket Controller
 * Menangani pengelolaan jadwal piket guru untuk Wakil Kepala Sekolah Bidang Kurikulum
 */

class PiketController extends Controller
{
    private $piketModel;
    private $teacherModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan role wakil kepala sekolah bidang kurikulum
        Auth::requireAuth();
        Auth::requireRole('wakil_kepala_sekolah_bidang_kurikulum');
        
        $this->piketModel = $this->model('PiketGuru');
        $this->teacherModel = $this->model('Teacher');
    }
    
    /**
     * Index - List semua jadwal piket
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        $hari = $_GET['hari'] ?? '';
        $tahunAjaran = $_GET['tahun_ajaran'] ?? '';
        $semester = $_GET['semester'] ?? '';
        
        // Build conditions
        $conditions = [];
        if ($hari) {
            $conditions['jpg.hari'] = $hari;
        }
        if ($tahunAjaran) {
            $conditions['jpg.tahun_ajaran'] = $tahunAjaran;
        }
        if ($semester) {
            $conditions['jpg.semester'] = $semester;
        }
        
        // Get all jadwal piket
        $piket = $this->piketModel->getAllWithDetails($conditions);
        
        // Filter by search
        if ($search) {
            $piket = array_filter($piket, function($item) use ($search) {
                return stripos($item['nama_guru'], $search) !== false ||
                       stripos($item['nomor_hp'] ?? '', $search) !== false ||
                       stripos($item['email'] ?? '', $search) !== false;
            });
        }
        
        // Get unique tahun ajaran
        $allPiket = $this->piketModel->getAllWithDetails();
        $tahunAjaranList = array_unique(array_column($allPiket, 'tahun_ajaran'));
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
        
        // Get piket grid untuk ditampilkan per hari
        $piketGrid = $this->piketModel->getPiketGrid($tahunAjaran, $semester);
        
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        $this->view('piket/index', [
            'title' => 'Pengelolaan Jadwal Piket Guru',
            'page_title' => 'Pengelolaan Jadwal Piket Guru',
            'piket' => $piket,
            'piketGrid' => $piketGrid,
            'tahunAjaranList' => $tahunAjaranList,
            'hariList' => $hariList,
            'search' => $search,
            'hari' => $hari,
            'tahunAjaran' => $tahunAjaran,
            'semester' => $semester,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Create - Form tambah jadwal piket
     */
    public function create()
    {
        // Get all active teachers
        $guruList = $this->teacherModel->getAllWithRoles(['status' => 'aktif']);
        
        // Get current tahun ajaran
        $currentYear = date('Y');
        $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        $this->view('piket/create', [
            'title' => 'Tambah Jadwal Piket Guru',
            'page_title' => 'Tambah Jadwal Piket Guru',
            'guruList' => $guruList,
            'hariList' => $hariList,
            'tahunAjaran' => $tahunAjaran,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Store - Simpan jadwal piket baru
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('piket');
            return;
        }
        
        // Get input
        $guruId = InputSanitizer::post('guru_id', 'int');
        $hari = InputSanitizer::post('hari', 'string');
        $tahunAjaran = InputSanitizer::post('tahun_ajaran', 'string');
        $semester = InputSanitizer::post('semester', 'string');
        $status = InputSanitizer::post('status', 'string');
        
        // Validate
        if (empty($guruId) || empty($hari)) {
            $this->setFlash('error', 'Guru dan hari wajib diisi');
            $this->redirect('piket/create');
            return;
        }
        
        // Validate hari
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        if (!in_array($hari, $hariList)) {
            $this->setFlash('error', 'Hari tidak valid');
            $this->redirect('piket/create');
            return;
        }
        
        // Validate tahun ajaran format
        if (!empty($tahunAjaran) && !preg_match('/^\d{4}\/\d{4}$/', $tahunAjaran)) {
            $this->setFlash('error', 'Format tahun ajaran tidak valid. Gunakan format: YYYY/YYYY (contoh: 2024/2025)');
            $this->redirect('piket/create');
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
            'guru_id' => $guruId,
            'hari' => $hari,
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'status' => $status
        ];
        
        // Create
        $id = $this->piketModel->createPiket($data);
        
        if ($id) {
            $this->setFlash('success', 'Jadwal piket guru berhasil ditambahkan');
        } else {
            // Check apakah sudah ada
            if ($this->piketModel->isExists($guruId, $hari, $tahunAjaran, $semester)) {
                $this->setFlash('error', 'Guru sudah memiliki jadwal piket pada hari tersebut untuk tahun ajaran dan semester yang sama');
            } else {
                $this->setFlash('error', 'Gagal menambahkan jadwal piket guru');
            }
        }
        
        $this->redirect('piket');
    }
    
    /**
     * Edit - Form edit jadwal piket
     */
    public function edit($id)
    {
        $id = (int)$id;
        
        // Get jadwal piket
        $piket = $this->piketModel->getById($id);
        
        if (!$piket) {
            $this->setFlash('error', 'Jadwal piket tidak ditemukan');
            $this->redirect('piket');
            return;
        }
        
        // Get all active teachers
        $guruList = $this->teacherModel->getAllWithRoles(['status' => 'aktif']);
        
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        $this->view('piket/edit', [
            'title' => 'Edit Jadwal Piket Guru',
            'page_title' => 'Edit Jadwal Piket Guru',
            'piket' => $piket,
            'guruList' => $guruList,
            'hariList' => $hariList,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Update - Update jadwal piket
     */
    public function update($id)
    {
        $id = (int)$id;
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('piket');
            return;
        }
        
        // Get jadwal piket
        $piket = $this->piketModel->getById($id);
        
        if (!$piket) {
            $this->setFlash('error', 'Jadwal piket tidak ditemukan');
            $this->redirect('piket');
            return;
        }
        
        // Get input
        $guruId = InputSanitizer::post('guru_id', 'int');
        $hari = InputSanitizer::post('hari', 'string');
        $tahunAjaran = InputSanitizer::post('tahun_ajaran', 'string');
        $semester = InputSanitizer::post('semester', 'string');
        $status = InputSanitizer::post('status', 'string');
        
        // Validate
        if (empty($guruId) || empty($hari)) {
            $this->setFlash('error', 'Guru dan hari wajib diisi');
            $this->redirect('piket/edit/' . $id);
            return;
        }
        
        // Validate hari
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        if (!in_array($hari, $hariList)) {
            $this->setFlash('error', 'Hari tidak valid');
            $this->redirect('piket/edit/' . $id);
            return;
        }
        
        // Validate tahun ajaran format
        if (!empty($tahunAjaran) && !preg_match('/^\d{4}\/\d{4}$/', $tahunAjaran)) {
            $this->setFlash('error', 'Format tahun ajaran tidak valid. Gunakan format: YYYY/YYYY (contoh: 2024/2025)');
            $this->redirect('piket/edit/' . $id);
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
            'guru_id' => $guruId,
            'hari' => $hari,
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'status' => $status
        ];
        
        // Update
        $result = $this->piketModel->updatePiket($id, $data);
        
        if ($result) {
            $this->setFlash('success', 'Jadwal piket guru berhasil diupdate');
        } else {
            // Check apakah sudah ada
            if ($this->piketModel->isExists($guruId, $hari, $tahunAjaran, $semester, $id)) {
                $this->setFlash('error', 'Guru sudah memiliki jadwal piket pada hari tersebut untuk tahun ajaran dan semester yang sama');
            } else {
                $this->setFlash('error', 'Gagal mengupdate jadwal piket guru');
            }
        }
        
        $this->redirect('piket');
    }
    
    /**
     * Delete - Hapus jadwal piket
     */
    public function delete($id)
    {
        $id = (int)$id;
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('piket');
            return;
        }
        
        // Get jadwal piket
        $piket = $this->piketModel->getById($id);
        
        if (!$piket) {
            $this->setFlash('error', 'Jadwal piket tidak ditemukan');
            $this->redirect('piket');
            return;
        }
        
        // Delete
        $result = $this->piketModel->delete($id);
        
        if ($result) {
            $this->setFlash('success', 'Jadwal piket guru berhasil dihapus');
        } else {
            $this->setFlash('error', 'Gagal menghapus jadwal piket guru');
        }
        
        $this->redirect('piket');
    }
}

