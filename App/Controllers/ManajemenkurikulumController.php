<?php
/**
 * Manajemen Kurikulum Controller
 * Menangani pengelolaan kurikulum dan fase untuk Wakil Kepala Sekolah Bidang Kurikulum
 */

class ManajemenkurikulumController extends Controller
{
    private $db;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan role wakil kepala sekolah bidang kurikulum
        Auth::requireAuth();
        Auth::requireRole('wakil_kepala_sekolah_bidang_kurikulum');
        
        $this->db = Database::getInstance();
    }
    
    /**
     * Index - List semua kurikulum
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all curriculums
        // Check if curriculum_id column exists in phases table
        $columns = $this->db->query("SHOW COLUMNS FROM phases LIKE 'curriculum_id'")->fetch();
        
        if ($columns) {
            $curriculums = $this->db->query(
                "SELECT c.*, 
                        COUNT(DISTINCT p.id) as phase_count
                 FROM curriculums c
                 LEFT JOIN phases p ON c.id = p.curriculum_id
                 GROUP BY c.id
                 ORDER BY c.is_active DESC, c.name"
            )->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // If column doesn't exist, set phase_count to 0
            $curriculums = $this->db->query(
                "SELECT c.*, 0 as phase_count
                 FROM curriculums c
                 ORDER BY c.is_active DESC, c.name"
            )->fetchAll(PDO::FETCH_ASSOC);
        }
        
        $data = [
            'title' => 'Manajemen Kurikulum - SIAKAD',
            'page_title' => 'Manajemen Kurikulum',
            'page' => 'manajemen-kurikulum',
            'user' => $user,
            'curriculums' => $curriculums,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('manajemen-kurikulum/index', $data);
    }
    
    /**
     * Create - Form tambah kurikulum
     */
    public function create()
    {
        $user = Auth::user();
        
        $data = [
            'title' => 'Tambah Kurikulum - SIAKAD',
            'page_title' => 'Tambah Kurikulum',
            'page' => 'manajemen-kurikulum',
            'user' => $user,
            'curriculum' => null,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('manajemen-kurikulum/form', $data);
    }
    
    /**
     * Store - Simpan kurikulum baru
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $name = trim($_POST['name'] ?? '');
        $code = trim($_POST['code'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        // Validation
        if (empty($name)) {
            $this->setFlash('error', 'Nama kurikulum wajib diisi');
            $this->redirect('manajemenkurikulum/create');
            return;
        }
        
        // Check if code already exists
        if (!empty($code)) {
            $existing = $this->db->fetch(
                "SELECT id FROM curriculums WHERE code = :code",
                ['code' => $code]
            );
            if ($existing) {
                $this->setFlash('error', 'Kode kurikulum sudah digunakan');
                $this->redirect('manajemenkurikulum/create');
                return;
            }
        }
        
        // Insert
        try {
            $this->db->query(
                "INSERT INTO curriculums (name, code, description, is_active) 
                 VALUES (:name, :code, :description, :is_active)",
                [
                    'name' => $name,
                    'code' => $code ?: null,
                    'description' => $description ?: null,
                    'is_active' => $isActive
                ]
            );
            
            $this->setFlash('success', 'Kurikulum berhasil ditambahkan');
            $this->redirect('manajemenkurikulum');
        } catch (Exception $e) {
            $this->setFlash('error', 'Gagal menambahkan kurikulum: ' . $e->getMessage());
            $this->redirect('manajemenkurikulum/create');
        }
    }
    
    /**
     * Edit - Form edit kurikulum
     */
    public function edit($id)
    {
        $user = Auth::user();
        
        $curriculum = $this->db->fetch(
            "SELECT * FROM curriculums WHERE id = :id",
            ['id' => $id]
        );
        
        if (!$curriculum) {
            $this->setFlash('error', 'Kurikulum tidak ditemukan');
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $data = [
            'title' => 'Edit Kurikulum - SIAKAD',
            'page_title' => 'Edit Kurikulum',
            'page' => 'manajemen-kurikulum',
            'user' => $user,
            'curriculum' => $curriculum,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('manajemen-kurikulum/form', $data);
    }
    
    /**
     * Update - Update kurikulum
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $curriculum = $this->db->fetch(
            "SELECT * FROM curriculums WHERE id = :id",
            ['id' => $id]
        );
        
        if (!$curriculum) {
            $this->setFlash('error', 'Kurikulum tidak ditemukan');
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $name = trim($_POST['name'] ?? '');
        $code = trim($_POST['code'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        // Validation
        if (empty($name)) {
            $this->setFlash('error', 'Nama kurikulum wajib diisi');
            $this->redirect('manajemenkurikulum/edit/' . $id);
            return;
        }
        
        // Check if code already exists (exclude current)
        if (!empty($code)) {
            $existing = $this->db->fetch(
                "SELECT id FROM curriculums WHERE code = :code AND id != :id",
                ['code' => $code, 'id' => $id]
            );
            if ($existing) {
                $this->setFlash('error', 'Kode kurikulum sudah digunakan');
                $this->redirect('manajemenkurikulum/edit/' . $id);
                return;
            }
        }
        
        // Update
        try {
            $this->db->query(
                "UPDATE curriculums 
                 SET name = :name, code = :code, description = :description, is_active = :is_active
                 WHERE id = :id",
                [
                    'id' => $id,
                    'name' => $name,
                    'code' => $code ?: null,
                    'description' => $description ?: null,
                    'is_active' => $isActive
                ]
            );
            
            $this->setFlash('success', 'Kurikulum berhasil diperbarui');
            $this->redirect('manajemenkurikulum');
        } catch (Exception $e) {
            $this->setFlash('error', 'Gagal memperbarui kurikulum: ' . $e->getMessage());
            $this->redirect('manajemenkurikulum/edit/' . $id);
        }
    }
    
    /**
     * Delete - Hapus kurikulum
     */
    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $curriculum = $this->db->fetch(
            "SELECT * FROM curriculums WHERE id = :id",
            ['id' => $id]
        );
        
        if (!$curriculum) {
            $this->setFlash('error', 'Kurikulum tidak ditemukan');
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        // Check if has phases
        $columns = $this->db->query("SHOW COLUMNS FROM phases LIKE 'curriculum_id'")->fetch();
        
        if ($columns) {
            $phaseCount = $this->db->fetch(
                "SELECT COUNT(*) as count FROM phases WHERE curriculum_id = :id",
                ['id' => $id]
            );
        } else {
            $phaseCount = ['count' => 0];
        }
        
        if ($phaseCount['count'] > 0) {
            $this->setFlash('error', 'Kurikulum tidak dapat dihapus karena masih memiliki fase');
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        try {
            $this->db->query(
                "DELETE FROM curriculums WHERE id = :id",
                ['id' => $id]
            );
            
            $this->setFlash('success', 'Kurikulum berhasil dihapus');
        } catch (Exception $e) {
            $this->setFlash('error', 'Gagal menghapus kurikulum: ' . $e->getMessage());
        }
        
        $this->redirect('manajemenkurikulum');
    }
    
    /**
     * Fase - List fase untuk kurikulum tertentu
     */
    public function fase($curriculumId)
    {
        $user = Auth::user();
        
        $curriculum = $this->db->fetch(
            "SELECT * FROM curriculums WHERE id = :id",
            ['id' => $curriculumId]
        );
        
        if (!$curriculum) {
            $this->setFlash('error', 'Kurikulum tidak ditemukan');
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        // Get all phases for this curriculum
        // Check if curriculum_id column exists
        $columns = $this->db->query("SHOW COLUMNS FROM phases LIKE 'curriculum_id'")->fetch();
        
        if ($columns) {
            // Column exists, filter by curriculum_id
            $phases = $this->db->query(
                "SELECT p.*, m.nama_mapel, m.kode_mapel
                 FROM phases p
                 LEFT JOIN mata_pelajaran m ON p.subject_id = m.id
                 WHERE p.curriculum_id = :curriculum_id
                 ORDER BY m.nama_mapel, p.name",
                ['curriculum_id' => $curriculumId]
            )->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // Column doesn't exist, get all phases (backward compatibility)
            $phases = $this->db->query(
                "SELECT p.*, m.nama_mapel, m.kode_mapel
                 FROM phases p
                 LEFT JOIN mata_pelajaran m ON p.subject_id = m.id
                 ORDER BY m.nama_mapel, p.name"
            )->fetchAll(PDO::FETCH_ASSOC);
        }
        
        // Get all subjects for dropdown
        $subjects = $this->db->query(
            "SELECT id, kode_mapel, nama_mapel FROM mata_pelajaran WHERE status = 'aktif' ORDER BY nama_mapel"
        )->fetchAll(PDO::FETCH_ASSOC);
        
        $data = [
            'title' => 'Manajemen Fase - ' . $curriculum['name'] . ' - SIAKAD',
            'page_title' => 'Manajemen Fase: ' . $curriculum['name'],
            'page' => 'manajemen-kurikulum',
            'user' => $user,
            'curriculum' => $curriculum,
            'phases' => $phases,
            'subjects' => $subjects,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('manajemen-kurikulum/fase', $data);
    }
    
    /**
     * StoreFase - Simpan fase baru
     */
    public function storeFase()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $curriculumId = intval($_POST['curriculum_id'] ?? 0);
        $subjectId = intval($_POST['subject_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $gradeRange = trim($_POST['grade_range'] ?? '');
        
        // Validation
        if (empty($curriculumId)) {
            $this->setFlash('error', 'Kurikulum wajib dipilih');
            $this->redirect('manajemenkurikulum/fase/' . $curriculumId);
            return;
        }
        
        if (empty($subjectId)) {
            $this->setFlash('error', 'Mata pelajaran wajib dipilih');
            $this->redirect('manajemenkurikulum/fase/' . $curriculumId);
            return;
        }
        
        if (empty($name)) {
            $this->setFlash('error', 'Nama fase wajib diisi');
            $this->redirect('manajemenkurikulum/fase/' . $curriculumId);
            return;
        }
        
        // Check if phase already exists for this curriculum and subject
        $columns = $this->db->query("SHOW COLUMNS FROM phases LIKE 'curriculum_id'")->fetch();
        
        if ($columns) {
            $existing = $this->db->fetch(
                "SELECT id FROM phases 
                 WHERE curriculum_id = :curriculum_id 
                 AND subject_id = :subject_id 
                 AND name = :name",
                [
                    'curriculum_id' => $curriculumId,
                    'subject_id' => $subjectId,
                    'name' => $name
                ]
            );
        } else {
            $existing = $this->db->fetch(
                "SELECT id FROM phases 
                 WHERE subject_id = :subject_id 
                 AND name = :name",
                [
                    'subject_id' => $subjectId,
                    'name' => $name
                ]
            );
        }
        
        if ($existing) {
            $this->setFlash('error', 'Fase dengan nama tersebut sudah ada untuk mata pelajaran ini');
            $this->redirect('manajemenkurikulum/fase/' . $curriculumId);
            return;
        }
        
        // Insert
        try {
            // Check if curriculum_id column exists
            $columns = $this->db->query("SHOW COLUMNS FROM phases LIKE 'curriculum_id'")->fetch();
            
            if ($columns) {
                // Column exists, use it
                $this->db->query(
                    "INSERT INTO phases (curriculum_id, subject_id, name, grade_range) 
                     VALUES (:curriculum_id, :subject_id, :name, :grade_range)",
                    [
                        'curriculum_id' => $curriculumId,
                        'subject_id' => $subjectId,
                        'name' => $name,
                        'grade_range' => $gradeRange ?: null
                    ]
                );
            } else {
                // Column doesn't exist, insert without curriculum_id
                $this->db->query(
                    "INSERT INTO phases (subject_id, name, grade_range) 
                     VALUES (:subject_id, :name, :grade_range)",
                    [
                        'subject_id' => $subjectId,
                        'name' => $name,
                        'grade_range' => $gradeRange ?: null
                    ]
                );
            }
            
            $this->setFlash('success', 'Fase berhasil ditambahkan');
            $this->redirect('manajemenkurikulum/fase/' . $curriculumId);
        } catch (Exception $e) {
            $this->setFlash('error', 'Gagal menambahkan fase: ' . $e->getMessage());
            $this->redirect('manajemenkurikulum/fase/' . $curriculumId);
        }
    }
    
    /**
     * UpdateFase - Update fase
     */
    public function updateFase($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $phase = $this->db->fetch(
            "SELECT * FROM phases WHERE id = :id",
            ['id' => $id]
        );
        
        if (!$phase) {
            $this->setFlash('error', 'Fase tidak ditemukan');
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $name = trim($_POST['name'] ?? '');
        $gradeRange = trim($_POST['grade_range'] ?? '');
        
        // Validation
        if (empty($name)) {
            $this->setFlash('error', 'Nama fase wajib diisi');
            $this->redirect('manajemenkurikulum/fase/' . $phase['curriculum_id']);
            return;
        }
        
        // Check if phase already exists (exclude current)
        $columns = $this->db->query("SHOW COLUMNS FROM phases LIKE 'curriculum_id'")->fetch();
        
        if ($columns && isset($phase['curriculum_id'])) {
            $existing = $this->db->fetch(
                "SELECT id FROM phases 
                 WHERE curriculum_id = :curriculum_id 
                 AND subject_id = :subject_id 
                 AND name = :name 
                 AND id != :id",
                [
                    'curriculum_id' => $phase['curriculum_id'],
                    'subject_id' => $phase['subject_id'],
                    'name' => $name,
                    'id' => $id
                ]
            );
        } else {
            $existing = $this->db->fetch(
                "SELECT id FROM phases 
                 WHERE subject_id = :subject_id 
                 AND name = :name 
                 AND id != :id",
                [
                    'subject_id' => $phase['subject_id'],
                    'name' => $name,
                    'id' => $id
                ]
            );
        }
        
        if ($existing) {
            $this->setFlash('error', 'Fase dengan nama tersebut sudah ada');
            $this->redirect('manajemenkurikulum/fase/' . $phase['curriculum_id']);
            return;
        }
        
        // Update
        try {
            $this->db->query(
                "UPDATE phases 
                 SET name = :name, grade_range = :grade_range
                 WHERE id = :id",
                [
                    'id' => $id,
                    'name' => $name,
                    'grade_range' => $gradeRange ?: null
                ]
            );
            
            $this->setFlash('success', 'Fase berhasil diperbarui');
            $this->redirect('manajemenkurikulum/fase/' . $phase['curriculum_id']);
        } catch (Exception $e) {
            $this->setFlash('error', 'Gagal memperbarui fase: ' . $e->getMessage());
            $this->redirect('manajemenkurikulum/fase/' . $phase['curriculum_id']);
        }
    }
    
    /**
     * DeleteFase - Hapus fase
     */
    public function deleteFase($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $phase = $this->db->fetch(
            "SELECT * FROM phases WHERE id = :id",
            ['id' => $id]
        );
        
        if (!$phase) {
            $this->setFlash('error', 'Fase tidak ditemukan');
            $this->redirect('manajemenkurikulum');
            return;
        }
        
        $curriculumId = $phase['curriculum_id'];
        
        // Check if has elements
        $elementCount = $this->db->fetch(
            "SELECT COUNT(*) as count FROM elements WHERE phase_id = :id",
            ['id' => $id]
        );
        
        if ($elementCount['count'] > 0) {
            $this->setFlash('error', 'Fase tidak dapat dihapus karena masih memiliki elemen');
            $this->redirect('manajemenkurikulum/fase/' . $curriculumId);
            return;
        }
        
        try {
            $this->db->query(
                "DELETE FROM phases WHERE id = :id",
                ['id' => $id]
            );
            
            $this->setFlash('success', 'Fase berhasil dihapus');
        } catch (Exception $e) {
            $this->setFlash('error', 'Gagal menghapus fase: ' . $e->getMessage());
        }
        
        $this->redirect('manajemenkurikulum/fase/' . $curriculumId);
    }
}

