<?php
/**
 * Kurikulum Controller
 * Menangani pengelolaan data mengajar guru untuk Wakil Kepala Sekolah Bidang Kurikulum
 */

class KurikulumController extends Controller
{
    private $teacherSubjectModel;
    private $teacherModel;
    private $subjectModel;
    private $kelasModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan role wakil kepala sekolah bidang kurikulum
        Auth::requireAuth();
        Auth::requireRole('wakil_kepala_sekolah_bidang_kurikulum');
        
        $this->teacherSubjectModel = $this->model('TeacherSubject');
        $this->teacherModel = $this->model('Teacher');
        $this->subjectModel = $this->model('Subject');
        $this->kelasModel = $this->model('Kelas');
    }
    
    /**
     * Index - List semua data mengajar
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        $guruId = $_GET['guru_id'] ?? '';
        $mapelId = $_GET['mapel_id'] ?? '';
        $kelasId = $_GET['kelas_id'] ?? '';
        $tahunAjaran = $_GET['tahun_ajaran'] ?? '';
        
        // Build conditions
        $conditions = [];
        if ($guruId) {
            $conditions['gmp.guru_id'] = $guruId;
        }
        if ($mapelId) {
            $conditions['gmp.mata_pelajaran_id'] = $mapelId;
        }
        // Handle kelas_id filter: skip if 'all', add condition if specific kelas
        if ($kelasId && $kelasId !== 'all') {
            $conditions['gmp.kelas_id'] = $kelasId;
        }
        if ($tahunAjaran) {
            $conditions['gmp.tahun_ajaran'] = $tahunAjaran;
        }
        
        // Get all data mengajar
        $allData = $this->teacherSubjectModel->getAllWithDetails($conditions);
        
        // Handle filter untuk semua kelas (kelas_id IS NULL)
        if ($kelasId === 'all') {
            // Filter untuk data dimana kelas_id IS NULL
            $dataMengajar = array_filter($allData, function($item) {
                return $item['kelas_id'] === null;
            });
        } else {
            $dataMengajar = $allData;
        }
        
        // Filter by search (client-side filtering bisa juga dilakukan)
        if ($search) {
            $dataMengajar = array_filter($dataMengajar, function($item) use ($search) {
                return stripos($item['nama_guru'], $search) !== false ||
                       stripos($item['nama_mapel'], $search) !== false ||
                       stripos($item['nama_kelas'] ?? '', $search) !== false;
            });
        }
        
        // Get filter options
        $guruList = $this->teacherModel->getAllWithRoles(['status' => 'aktif']);
        $mapelList = $this->subjectModel->where(['status' => 'aktif']);
        $kelasList = $this->kelasModel->where(['status' => 'aktif']);
        
        // Get unique tahun ajaran
        $allData = $this->teacherSubjectModel->getAllWithDetails();
        $tahunAjaranList = array_unique(array_column($allData, 'tahun_ajaran'));
        rsort($tahunAjaranList); // Sort descending
        
        // Set default tahun ajaran jika tidak ada
        if (empty($tahunAjaran) && !empty($tahunAjaranList)) {
            $tahunAjaran = $tahunAjaranList[0];
        }
        
        $this->view('kurikulum/index', [
            'title' => 'Pengelolaan Data Mengajar Guru',
            'page_title' => 'Pengelolaan Data Mengajar Guru',
            'dataMengajar' => $dataMengajar,
            'guruList' => $guruList,
            'mapelList' => $mapelList,
            'kelasList' => $kelasList,
            'tahunAjaranList' => $tahunAjaranList,
            'search' => $search,
            'guruId' => $guruId,
            'mapelId' => $mapelId,
            'kelasId' => $kelasId,
            'tahunAjaran' => $tahunAjaran,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Create - Form tambah data mengajar
     */
    public function create()
    {
        // Get all active teachers
        $guruList = $this->teacherModel->getAllWithRoles(['status' => 'aktif']);
        
        // Get all active subjects
        $mapelList = $this->subjectModel->where(['status' => 'aktif']);
        
        // Get all active classes
        $kelasList = $this->kelasModel->where(['status' => 'aktif']);
        
        // Get current tahun ajaran
        $currentYear = date('Y');
        $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        
        $this->view('kurikulum/create', [
            'title' => 'Tambah Data Mengajar Guru',
            'page_title' => 'Tambah Data Mengajar Guru',
            'guruList' => $guruList,
            'mapelList' => $mapelList,
            'kelasList' => $kelasList,
            'tahunAjaran' => $tahunAjaran,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Store - Simpan data mengajar baru
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kurikulum');
            return;
        }
        
        // Get input
        $guruId = InputSanitizer::post('guru_id', 'int');
        $mataPelajaranId = InputSanitizer::post('mata_pelajaran_id', 'int');
        $kelasId = InputSanitizer::post('kelas_id', 'int');
        $tahunAjaran = InputSanitizer::post('tahun_ajaran', 'string');
        $semuaKelas = isset($_POST['semua_kelas']) && $_POST['semua_kelas'] === '1';
        
        // Validate
        if (empty($guruId) || empty($mataPelajaranId)) {
            $this->setFlash('error', 'Guru dan Mata Pelajaran wajib diisi');
            $this->redirect('kurikulum/create');
            return;
        }
        
        // Jika semua kelas dipilih, set kelas_id ke null
        if ($semuaKelas) {
            $kelasId = null;
        }
        
        // Set default tahun ajaran jika tidak ada
        if (empty($tahunAjaran)) {
            $currentYear = date('Y');
            $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        }
        
        // Validate tahun ajaran format
        if (!preg_match('/^\d{4}\/\d{4}$/', $tahunAjaran)) {
            $this->setFlash('error', 'Format tahun ajaran tidak valid. Gunakan format: YYYY/YYYY (contoh: 2024/2025)');
            $this->redirect('kurikulum/create');
            return;
        }
        
        // Prepare data
        $data = [
            'guru_id' => $guruId,
            'mata_pelajaran_id' => $mataPelajaranId,
            'kelas_id' => $kelasId,
            'tahun_ajaran' => $tahunAjaran
        ];
        
        // Create
        $id = $this->teacherSubjectModel->createTeaching($data);
        
        if ($id) {
            $this->setFlash('success', 'Data mengajar guru berhasil ditambahkan');
        } else {
            $this->setFlash('error', 'Gagal menambahkan data mengajar guru. Mungkin data sudah ada atau terjadi kesalahan');
        }
        
        $this->redirect('kurikulum');
    }
    
    /**
     * Edit - Form edit data mengajar
     */
    public function edit($id)
    {
        $id = (int)$id;
        
        // Get data mengajar
        $dataMengajar = $this->teacherSubjectModel->getById($id);
        
        if (!$dataMengajar) {
            $this->setFlash('error', 'Data mengajar tidak ditemukan');
            $this->redirect('kurikulum');
            return;
        }
        
        // Get all active teachers
        $guruList = $this->teacherModel->getAllWithRoles(['status' => 'aktif']);
        
        // Get all active subjects
        $mapelList = $this->subjectModel->where(['status' => 'aktif']);
        
        // Get all active classes
        $kelasList = $this->kelasModel->where(['status' => 'aktif']);
        
        $this->view('kurikulum/edit', [
            'title' => 'Edit Data Mengajar Guru',
            'page_title' => 'Edit Data Mengajar Guru',
            'dataMengajar' => $dataMengajar,
            'guruList' => $guruList,
            'mapelList' => $mapelList,
            'kelasList' => $kelasList,
            'user' => Auth::user()
        ]);
    }
    
    /**
     * Update - Update data mengajar
     */
    public function update($id)
    {
        $id = (int)$id;
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kurikulum');
            return;
        }
        
        // Get data mengajar
        $dataMengajar = $this->teacherSubjectModel->getById($id);
        
        if (!$dataMengajar) {
            $this->setFlash('error', 'Data mengajar tidak ditemukan');
            $this->redirect('kurikulum');
            return;
        }
        
        // Get input
        $guruId = InputSanitizer::post('guru_id', 'int');
        $mataPelajaranId = InputSanitizer::post('mata_pelajaran_id', 'int');
        $kelasId = InputSanitizer::post('kelas_id', 'int');
        $tahunAjaran = InputSanitizer::post('tahun_ajaran', 'string');
        $semuaKelas = isset($_POST['semua_kelas']) && $_POST['semua_kelas'] === '1';
        
        // Validate
        if (empty($guruId) || empty($mataPelajaranId)) {
            $this->setFlash('error', 'Guru dan Mata Pelajaran wajib diisi');
            $this->redirect('kurikulum/edit/' . $id);
            return;
        }
        
        // Jika semua kelas dipilih, set kelas_id ke null
        if ($semuaKelas) {
            $kelasId = null;
        }
        
        // Set default tahun ajaran jika tidak ada
        if (empty($tahunAjaran)) {
            $currentYear = date('Y');
            $tahunAjaran = $currentYear . '/' . ($currentYear + 1);
        }
        
        // Validate tahun ajaran format
        if (!preg_match('/^\d{4}\/\d{4}$/', $tahunAjaran)) {
            $this->setFlash('error', 'Format tahun ajaran tidak valid. Gunakan format: YYYY/YYYY (contoh: 2024/2025)');
            $this->redirect('kurikulum/edit/' . $id);
            return;
        }
        
        // Prepare data
        $data = [
            'guru_id' => $guruId,
            'mata_pelajaran_id' => $mataPelajaranId,
            'kelas_id' => $kelasId,
            'tahun_ajaran' => $tahunAjaran
        ];
        
        // Update
        $result = $this->teacherSubjectModel->updateTeaching($id, $data);
        
        if ($result) {
            $this->setFlash('success', 'Data mengajar guru berhasil diupdate');
        } else {
            $this->setFlash('error', 'Gagal mengupdate data mengajar guru. Mungkin data sudah ada atau terjadi kesalahan');
        }
        
        $this->redirect('kurikulum');
    }
    
    /**
     * Delete - Hapus data mengajar
     */
    public function delete($id)
    {
        $id = (int)$id;
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kurikulum');
            return;
        }
        
        // Get data mengajar
        $dataMengajar = $this->teacherSubjectModel->getById($id);
        
        if (!$dataMengajar) {
            $this->setFlash('error', 'Data mengajar tidak ditemukan');
            $this->redirect('kurikulum');
            return;
        }
        
        // Delete
        $result = $this->teacherSubjectModel->delete($id);
        
        if ($result) {
            $this->setFlash('success', 'Data mengajar guru berhasil dihapus');
        } else {
            $this->setFlash('error', 'Gagal menghapus data mengajar guru');
        }
        
        $this->redirect('kurikulum');
    }
}

