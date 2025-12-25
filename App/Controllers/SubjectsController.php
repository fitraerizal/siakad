<?php
/**
 * Subjects Controller (Mata Pelajaran)
 * Menangani CRUD mata pelajaran
 */

class SubjectsController extends Controller
{
    private $subjectModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan admin role
        Auth::requireAuth();
        Auth::requireRole('admin');
        
        $this->subjectModel = $this->model('Subject');
    }
    
    /**
     * Index - List semua mata pelajaran
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        $kelompok = $_GET['kelompok'] ?? '';
        $status = $_GET['status'] ?? '';
        
        // Get all subjects dengan jumlah guru
        $subjects = $this->subjectModel->getAllWithTeacherCount();
        
        // Filter by search
        if ($search) {
            $subjects = array_filter($subjects, function($subject) use ($search) {
                return stripos($subject['kode_mapel'], $search) !== false ||
                       stripos($subject['nama_mapel'], $search) !== false ||
                       stripos($subject['keterangan'] ?? '', $search) !== false;
            });
        }
        
        // Filter by kelompok
        if ($kelompok) {
            $subjects = array_filter($subjects, function($subject) use ($kelompok) {
                return $subject['kelompok'] === $kelompok;
            });
        }
        
        // Filter by status
        if ($status) {
            $subjects = array_filter($subjects, function($subject) use ($status) {
                return $subject['status'] === $status;
            });
        }
        
        $data = [
            'title' => 'Manajemen Mata Pelajaran - SIAKAD',
            'page_title' => 'Manajemen Mata Pelajaran',
            'page' => 'subjects',
            'user' => Auth::user(),
            'subjects' => $subjects,
            'search' => $search,
            'kelompok' => $kelompok,
            'status' => $status,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('subjects/index', $data);
    }
    
    /**
     * Create - Form tambah mata pelajaran
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Mata Pelajaran - SIAKAD',
            'page_title' => 'Tambah Mata Pelajaran Baru',
            'page' => 'subjects',
            'user' => Auth::user(),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('subjects/create', $data);
    }
    
    /**
     * Store - Simpan mata pelajaran baru
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('subjects');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('subjects/create');
            return;
        }
        
        // Get input
        $kodeMapel = InputSanitizer::post('kode_mapel', 'string');
        $namaMapel = InputSanitizer::post('nama_mapel', 'string');
        $kelompok = InputSanitizer::post('kelompok', 'string');
        $keterangan = InputSanitizer::post('keterangan', 'string');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        
        // Validate
        if (empty($kodeMapel) || empty($namaMapel)) {
            $this->setFlash('error', 'Kode mapel dan nama mapel wajib diisi');
            $this->redirect('subjects/create');
            return;
        }
        
        if (!in_array($kelompok, ['wajib', 'pilihan', 'muatan_lokal'])) {
            $this->setFlash('error', 'Kategori harus Wajib, Pilihan, atau Muatan Lokal');
            $this->redirect('subjects/create');
            return;
        }
        
        // Check jika kode mapel sudah ada
        if ($this->subjectModel->isKodeMapelExists($kodeMapel)) {
            $this->setFlash('error', 'Kode mata pelajaran sudah digunakan');
            $this->redirect('subjects/create');
            return;
        }
        
        // Prepare data
        $subjectData = [
            'kode_mapel' => strtoupper($kodeMapel),
            'nama_mapel' => $namaMapel,
            'kelompok' => $kelompok,
            'keterangan' => $keterangan ?: null,
            'status' => $status
        ];
        
        // Create subject
        $subjectId = $this->subjectModel->create($subjectData);
        
        if (!$subjectId) {
            $this->setFlash('error', 'Gagal membuat mata pelajaran');
            $this->redirect('subjects/create');
            return;
        }
        
        $this->setFlash('success', 'Mata pelajaran berhasil dibuat');
        $this->redirect('subjects');
    }
    
    /**
     * Edit - Form edit mata pelajaran
     */
    public function edit($id)
    {
        $subject = $this->subjectModel->find($id);
        
        if (!$subject) {
            $this->setFlash('error', 'Mata pelajaran tidak ditemukan');
            $this->redirect('subjects');
            return;
        }
        
        // Get teachers yang mengajar mata pelajaran ini
        $teachers = $this->subjectModel->getTeachers($id);
        
        $data = [
            'title' => 'Edit Mata Pelajaran - SIAKAD',
            'page_title' => 'Edit Mata Pelajaran',
            'page' => 'subjects',
            'user' => Auth::user(),
            'subject' => $subject,
            'teachers' => $teachers,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('subjects/edit', $data);
    }
    
    /**
     * Update - Update mata pelajaran
     */
    public function update($id)
    {
        if (!$this->isPost()) {
            $this->redirect('subjects');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('subjects/edit/' . $id);
            return;
        }
        
        $subject = $this->subjectModel->find($id);
        if (!$subject) {
            $this->setFlash('error', 'Mata pelajaran tidak ditemukan');
            $this->redirect('subjects');
            return;
        }
        
        // Get input
        $kodeMapel = InputSanitizer::post('kode_mapel', 'string');
        $namaMapel = InputSanitizer::post('nama_mapel', 'string');
        $kelompok = InputSanitizer::post('kelompok', 'string');
        $keterangan = InputSanitizer::post('keterangan', 'string');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        
        // Validate
        if (empty($kodeMapel) || empty($namaMapel)) {
            $this->setFlash('error', 'Kode mapel dan nama mapel wajib diisi');
            $this->redirect('subjects/edit/' . $id);
            return;
        }
        
        if (!in_array($kelompok, ['wajib', 'pilihan', 'muatan_lokal'])) {
            $this->setFlash('error', 'Kategori harus Wajib, Pilihan, atau Muatan Lokal');
            $this->redirect('subjects/edit/' . $id);
            return;
        }
        
        // Check jika kode mapel sudah ada (kecuali mata pelajaran yang sama)
        if ($this->subjectModel->isKodeMapelExists($kodeMapel, $id)) {
            $this->setFlash('error', 'Kode mata pelajaran sudah digunakan');
            $this->redirect('subjects/edit/' . $id);
            return;
        }
        
        // Prepare data
        $subjectData = [
            'kode_mapel' => strtoupper($kodeMapel),
            'nama_mapel' => $namaMapel,
            'kelompok' => $kelompok,
            'keterangan' => $keterangan ?: null,
            'status' => $status
        ];
        
        // Update subject
        $this->subjectModel->update($id, $subjectData);
        
        $this->setFlash('success', 'Mata pelajaran berhasil diupdate');
        $this->redirect('subjects');
    }
    
    /**
     * Delete - Hapus mata pelajaran
     */
    public function delete($id)
    {
        if (!$this->isPost()) {
            $this->redirect('subjects');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('subjects');
            return;
        }
        
        $subject = $this->subjectModel->find($id);
        if (!$subject) {
            $this->setFlash('error', 'Mata pelajaran tidak ditemukan');
            $this->redirect('subjects');
            return;
        }
        
        // Check jika mata pelajaran digunakan (ada nilai atau jadwal)
        $db = Database::getInstance();
        $nilaiCount = $db->fetch(
            "SELECT COUNT(*) as total FROM nilai WHERE mata_pelajaran_id = :id",
            ['id' => $id]
        );
        
        if (($nilaiCount['total'] ?? 0) > 0) {
            $this->setFlash('error', 'Mata pelajaran tidak dapat dihapus karena masih digunakan untuk nilai');
            $this->redirect('subjects');
            return;
        }
        
        // Delete subject
        $this->subjectModel->delete($id);
        
        $this->setFlash('success', 'Mata pelajaran berhasil dihapus');
        $this->redirect('subjects');
    }
}

