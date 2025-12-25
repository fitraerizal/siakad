<?php
/**
 * Mata Pelajaran Kurikulum Controller
 * Menangani pengelolaan mata pelajaran untuk Wakil Kepala Sekolah Bidang Kurikulum
 */

class MatapelajarankurikulumController extends Controller
{
    private $subjectModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan role wakil kepala sekolah bidang kurikulum
        Auth::requireAuth();
        Auth::requireRole('wakil_kepala_sekolah_bidang_kurikulum');
        
        $this->subjectModel = $this->model('Subject');
    }
    
    /**
     * Index - List semua mata pelajaran
     */
    public function index()
    {
        $search = trim($_GET['search'] ?? '');
        $kategori = trim($_GET['kategori'] ?? '');
        $status = trim($_GET['status'] ?? '');
        
        // Get all subjects dengan jumlah guru
        $allSubjects = $this->subjectModel->getAllWithTeacherCount();
        
        // Ensure allSubjects is an array
        if (!is_array($allSubjects)) {
            $allSubjects = [];
        }
        
        // Filter subjects berdasarkan semua kriteria sekaligus
        $subjects = array_filter($allSubjects, function($subject) use ($search, $kategori, $status) {
            // Ensure subject is an array
            if (!is_array($subject)) {
                return false;
            }
            // Filter by search
            if ($search) {
                $matchSearch = stripos($subject['kode_mapel'] ?? '', $search) !== false ||
                              stripos($subject['nama_mapel'] ?? '', $search) !== false ||
                              stripos($subject['keterangan'] ?? '', $search) !== false;
                if (!$matchSearch) {
                    return false;
                }
            }
            
            // Filter by kategori
            if ($kategori) {
                $subjectKategori = $subject['kelompok'] ?? '';
                // Handle backward compatibility: jika data masih A/B/C, map ke kategori baru
                $kategoriMapping = [
                    'A' => 'wajib',
                    'B' => 'pilihan',
                    'C' => 'muatan_lokal'
                ];
                // Jika subject masih menggunakan A/B/C, convert ke kategori baru untuk comparison
                if (isset($kategoriMapping[$subjectKategori])) {
                    $subjectKategori = $kategoriMapping[$subjectKategori];
                }
                if ($subjectKategori !== $kategori) {
                    return false;
                }
            }
            
            // Filter by status
            if ($status) {
                $subjectStatus = $subject['status'] ?? '';
                if ($subjectStatus !== $status) {
                    return false;
                }
            }
            
            return true;
        });
        
        // Re-index array setelah filter untuk memastikan key sequential
        $subjects = array_values($subjects);
        
        $data = [
            'title' => 'Kelola Mata Pelajaran - SIAKAD',
            'page_title' => 'Kelola Mata Pelajaran',
            'page' => 'mata-pelajaran-kurikulum',
            'user' => Auth::user(),
            'subjects' => $subjects,
            'search' => $search,
            'kategori' => $kategori,
            'status' => $status,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('mata-pelajaran-kurikulum/index', $data);
    }
    
    /**
     * Create - Form tambah mata pelajaran
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Mata Pelajaran - SIAKAD',
            'page_title' => 'Tambah Mata Pelajaran Baru',
            'page' => 'mata-pelajaran-kurikulum',
            'user' => Auth::user(),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('mata-pelajaran-kurikulum/create', $data);
    }
    
    /**
     * Store - Simpan mata pelajaran baru
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('matapelajarankurikulum');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('matapelajarankurikulum/create');
            return;
        }
        
        // Get input
        $kodeMapel = InputSanitizer::post('kode_mapel', 'string');
        $namaMapel = InputSanitizer::post('nama_mapel', 'string');
        $kategori = InputSanitizer::post('kategori', 'string');
        $keterangan = InputSanitizer::post('keterangan', 'string');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        
        // Validate
        if (empty($kodeMapel) || empty($namaMapel)) {
            $this->setFlash('error', 'Kode mapel dan nama mapel wajib diisi');
            $this->redirect('matapelajarankurikulum/create');
            return;
        }
        
        if (empty($kategori) || !in_array($kategori, ['wajib', 'pilihan', 'muatan_lokal'])) {
            $this->setFlash('error', 'Kategori wajib diisi dan harus Wajib, Pilihan, atau Muatan Lokal');
            $this->redirect('matapelajarankurikulum/create');
            return;
        }
        
        // Check jika kode mapel sudah ada
        if ($this->subjectModel->isKodeMapelExists($kodeMapel)) {
            $this->setFlash('error', 'Kode mata pelajaran sudah digunakan');
            $this->redirect('matapelajarankurikulum/create');
            return;
        }
        
        // Prepare data (gunakan 'kelompok' sebagai kolom database, tapi isinya kategori)
        $subjectData = [
            'kode_mapel' => strtoupper($kodeMapel),
            'nama_mapel' => $namaMapel,
            'kelompok' => $kategori, // Kolom database masih 'kelompok', tapi isinya kategori
            'keterangan' => $keterangan ?: null,
            'status' => $status
        ];
        
        // Create subject
        $subjectId = $this->subjectModel->create($subjectData);
        
        if (!$subjectId) {
            $this->setFlash('error', 'Gagal membuat mata pelajaran');
            $this->redirect('matapelajarankurikulum/create');
            return;
        }
        
        $this->setFlash('success', 'Mata pelajaran berhasil dibuat');
        $this->redirect('matapelajarankurikulum');
    }
    
    /**
     * Edit - Form edit mata pelajaran
     */
    public function edit($id)
    {
        $subject = $this->subjectModel->find($id);
        
        if (!$subject) {
            $this->setFlash('error', 'Mata pelajaran tidak ditemukan');
            $this->redirect('matapelajarankurikulum');
            return;
        }
        
        // Get teachers yang mengajar mata pelajaran ini
        $teachers = $this->subjectModel->getTeachers($id);
        
        $data = [
            'title' => 'Edit Mata Pelajaran - SIAKAD',
            'page_title' => 'Edit Mata Pelajaran',
            'page' => 'mata-pelajaran-kurikulum',
            'user' => Auth::user(),
            'subject' => $subject,
            'teachers' => $teachers,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('mata-pelajaran-kurikulum/edit', $data);
    }
    
    /**
     * Update - Update mata pelajaran
     */
    public function update($id)
    {
        if (!$this->isPost()) {
            $this->redirect('matapelajarankurikulum');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('matapelajarankurikulum/edit/' . $id);
            return;
        }
        
        $subject = $this->subjectModel->find($id);
        if (!$subject) {
            $this->setFlash('error', 'Mata pelajaran tidak ditemukan');
            $this->redirect('matapelajarankurikulum');
            return;
        }
        
        // Get input
        $kodeMapel = InputSanitizer::post('kode_mapel', 'string');
        $namaMapel = InputSanitizer::post('nama_mapel', 'string');
        $kategori = InputSanitizer::post('kategori', 'string');
        $keterangan = InputSanitizer::post('keterangan', 'string');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        
        // Validate
        if (empty($kodeMapel) || empty($namaMapel)) {
            $this->setFlash('error', 'Kode mapel dan nama mapel wajib diisi');
            $this->redirect('matapelajarankurikulum/edit/' . $id);
            return;
        }
        
        if (empty($kategori) || !in_array($kategori, ['wajib', 'pilihan', 'muatan_lokal'])) {
            $this->setFlash('error', 'Kategori wajib diisi dan harus Wajib, Pilihan, atau Muatan Lokal');
            $this->redirect('matapelajarankurikulum/edit/' . $id);
            return;
        }
        
        // Check jika kode mapel sudah ada (kecuali mata pelajaran yang sama)
        if ($this->subjectModel->isKodeMapelExists($kodeMapel, $id)) {
            $this->setFlash('error', 'Kode mata pelajaran sudah digunakan');
            $this->redirect('matapelajarankurikulum/edit/' . $id);
            return;
        }
        
        // Prepare data
        $subjectData = [
            'kode_mapel' => strtoupper($kodeMapel),
            'nama_mapel' => $namaMapel,
            'kelompok' => $kategori, // Kolom database masih 'kelompok', tapi isinya kategori
            'keterangan' => $keterangan ?: null,
            'status' => $status
        ];
        
        // Update subject
        $this->subjectModel->update($id, $subjectData);
        
        $this->setFlash('success', 'Mata pelajaran berhasil diupdate');
        $this->redirect('matapelajarankurikulum');
    }
    
    /**
     * Delete - Hapus mata pelajaran
     */
    public function delete($id)
    {
        if (!$this->isPost()) {
            $this->redirect('matapelajarankurikulum');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('matapelajarankurikulum');
            return;
        }
        
        $subject = $this->subjectModel->find($id);
        if (!$subject) {
            $this->setFlash('error', 'Mata pelajaran tidak ditemukan');
            $this->redirect('matapelajarankurikulum');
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
            $this->redirect('matapelajarankurikulum');
            return;
        }
        
        // Delete subject
        $this->subjectModel->delete($id);
        
        $this->setFlash('success', 'Mata pelajaran berhasil dihapus');
        $this->redirect('matapelajarankurikulum');
    }
}

