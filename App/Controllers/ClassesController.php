<?php
/**
 * Classes Controller
 * Menangani CRUD kelas
 */

class ClassesController extends Controller
{
    private $classModel;
    private $userModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan admin role
        Auth::requireAuth();
        Auth::requireRole('admin');
        
        $this->classModel = $this->model('Kelas');
        $this->userModel = $this->model('User');
    }
    
    /**
     * Index - List semua kelas
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        $tingkat = $_GET['tingkat'] ?? '';
        $status = $_GET['status'] ?? '';
        
        // Get all classes dengan jumlah siswa
        $classes = $this->classModel->getAllWithStudentCount();
        
        // Filter by search
        if ($search) {
            $classes = array_filter($classes, function($class) use ($search) {
                return stripos($class['nama_kelas'], $search) !== false ||
                       stripos($class['wali_kelas_nama'] ?? '', $search) !== false;
            });
        }
        
        // Filter by tingkat
        if ($tingkat) {
            $classes = array_filter($classes, function($class) use ($tingkat) {
                return $class['tingkat'] === $tingkat;
            });
        }
        
        // Filter by status
        if ($status) {
            $classes = array_filter($classes, function($class) use ($status) {
                return $class['status'] === $status;
            });
        }
        
        $data = [
            'title' => 'Manajemen Kelas - SIAKAD',
            'page_title' => 'Manajemen Kelas',
            'page' => 'classes',
            'user' => Auth::user(),
            'classes' => $classes,
            'search' => $search,
            'tingkat' => $tingkat,
            'status' => $status,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('classes/index', $data);
    }
    
    /**
     * Create - Form tambah kelas
     */
    public function create()
    {
        // Get all teachers untuk wali kelas
        $teachers = $this->userModel->where(['jenis_user' => 'guru', 'status' => 'aktif']);
        
        $data = [
            'title' => 'Tambah Kelas - SIAKAD',
            'page_title' => 'Tambah Kelas Baru',
            'page' => 'classes',
            'user' => Auth::user(),
            'teachers' => $teachers,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('classes/create', $data);
    }
    
    /**
     * Store - Simpan kelas baru
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('classes');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('classes/create');
            return;
        }
        
        // Get input
        $namaKelas = InputSanitizer::post('nama_kelas', 'string');
        $tingkat = InputSanitizer::post('tingkat', 'string');
        $jurusan = InputSanitizer::post('jurusan', 'string');
        $waliKelasId = InputSanitizer::post('wali_kelas_id', 'int');
        $kapasitas = InputSanitizer::post('kapasitas', 'int');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        $tahunAjaran = InputSanitizer::post('tahun_ajaran', 'string');
        
        // Validate
        if (empty($namaKelas) || empty($tingkat)) {
            $this->setFlash('error', 'Nama kelas dan tingkat wajib diisi');
            $this->redirect('classes/create');
            return;
        }
        
        if (!in_array($tingkat, ['7', '8', '9'])) {
            $this->setFlash('error', 'Tingkat harus 7, 8, atau 9');
            $this->redirect('classes/create');
            return;
        }
        
        // Check jika nama kelas sudah ada untuk tahun ajaran yang sama
        if ($this->classModel->isNamaKelasExists($namaKelas, $tahunAjaran)) {
            $this->setFlash('error', 'Nama kelas sudah digunakan untuk tahun ajaran tersebut');
            $this->redirect('classes/create');
            return;
        }
        
        // Prepare data
        $classData = [
            'nama_kelas' => $namaKelas,
            'tingkat' => $tingkat,
            'jurusan' => $jurusan ?: null,
            'wali_kelas_id' => $waliKelasId ?: null,
            'kapasitas' => $kapasitas ?: 40,
            'status' => $status,
            'tahun_ajaran' => $tahunAjaran ?: date('Y') . '/' . (date('Y') + 1)
        ];
        
        // Create class
        $classId = $this->classModel->create($classData);
        
        if (!$classId) {
            $this->setFlash('error', 'Gagal membuat kelas');
            $this->redirect('classes/create');
            return;
        }
        
        $this->setFlash('success', 'Kelas berhasil dibuat');
        $this->redirect('classes');
    }
    
    /**
     * Edit - Form edit kelas
     */
    public function edit($id)
    {
        $class = $this->classModel->find($id);
        
        if (!$class) {
            $this->setFlash('error', 'Kelas tidak ditemukan');
            $this->redirect('classes');
            return;
        }
        
        // Get all teachers untuk wali kelas
        $teachers = $this->userModel->where(['jenis_user' => 'guru', 'status' => 'aktif']);
        
        // Get siswa dalam kelas
        $students = $this->classModel->getStudents($id);
        
        $data = [
            'title' => 'Edit Kelas - SIAKAD',
            'page_title' => 'Edit Kelas',
            'page' => 'classes',
            'user' => Auth::user(),
            'class' => $class,
            'teachers' => $teachers,
            'students' => $students,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('classes/edit', $data);
    }
    
    /**
     * Update - Update kelas
     */
    public function update($id)
    {
        if (!$this->isPost()) {
            $this->redirect('classes');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('classes/edit/' . $id);
            return;
        }
        
        $class = $this->classModel->find($id);
        if (!$class) {
            $this->setFlash('error', 'Kelas tidak ditemukan');
            $this->redirect('classes');
            return;
        }
        
        // Get input
        $namaKelas = InputSanitizer::post('nama_kelas', 'string');
        $tingkat = InputSanitizer::post('tingkat', 'string');
        $jurusan = InputSanitizer::post('jurusan', 'string');
        $waliKelasId = InputSanitizer::post('wali_kelas_id', 'int');
        $kapasitas = InputSanitizer::post('kapasitas', 'int');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        $tahunAjaran = InputSanitizer::post('tahun_ajaran', 'string');
        
        // Validate
        if (empty($namaKelas) || empty($tingkat)) {
            $this->setFlash('error', 'Nama kelas dan tingkat wajib diisi');
            $this->redirect('classes/edit/' . $id);
            return;
        }
        
        if (!in_array($tingkat, ['7', '8', '9'])) {
            $this->setFlash('error', 'Tingkat harus 7, 8, atau 9');
            $this->redirect('classes/edit/' . $id);
            return;
        }
        
        // Check jika nama kelas sudah ada (kecuali kelas yang sama)
        if ($this->classModel->isNamaKelasExists($namaKelas, $tahunAjaran, $id)) {
            $this->setFlash('error', 'Nama kelas sudah digunakan untuk tahun ajaran tersebut');
            $this->redirect('classes/edit/' . $id);
            return;
        }
        
        // Prepare data
        $classData = [
            'nama_kelas' => $namaKelas,
            'tingkat' => $tingkat,
            'jurusan' => $jurusan ?: null,
            'wali_kelas_id' => $waliKelasId ?: null,
            'kapasitas' => $kapasitas ?: 40,
            'status' => $status,
            'tahun_ajaran' => $tahunAjaran ?: date('Y') . '/' . (date('Y') + 1)
        ];
        
        // Update class
        $this->classModel->update($id, $classData);
        
        $this->setFlash('success', 'Kelas berhasil diupdate');
        $this->redirect('classes');
    }
    
    /**
     * Delete - Hapus kelas
     */
    public function delete($id)
    {
        if (!$this->isPost()) {
            $this->redirect('classes');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('classes');
            return;
        }
        
        $class = $this->classModel->find($id);
        if (!$class) {
            $this->setFlash('error', 'Kelas tidak ditemukan');
            $this->redirect('classes');
            return;
        }
        
        // Check jika kelas memiliki siswa
        $students = $this->classModel->getStudents($id);
        if (!empty($students)) {
            $this->setFlash('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa');
            $this->redirect('classes');
            return;
        }
        
        // Delete class
        $this->classModel->delete($id);
        
        $this->setFlash('success', 'Kelas berhasil dihapus');
        $this->redirect('classes');
    }
}

