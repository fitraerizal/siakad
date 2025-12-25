<?php
/**
 * Guru Mata Pelajaran Controller - Final Design
 * Implementasi Kurikulum Merdeka dengan sistem penugasan
 * Elemen → CP → TP → ATP (kelas/semester/pertemuan) → Modul Ajar
 */

class GurumapelController extends Controller
{
    private $db;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan role guru_mapel
        Auth::requireAuth();
        Auth::requireRole('guru_mapel');
        
        $this->db = Database::getInstance();
    }
    
    /**
     * Index - Tugas Mengajar Saya
     * Menampilkan daftar penugasan aktif untuk guru yang login
     */
    public function index()
    {
        $user = Auth::user();
        $guruId = $user['id'];
        
        // Get semua penugasan aktif untuk guru ini dari teaching_assignments
        $assignments = [];
        try {
            $assignments = $this->db->query(
                "SELECT ta.*, 
                        m.kode_mapel, m.nama_mapel,
                        k.nama_kelas, k.tingkat,
                        st.school_year, st.semester
                 FROM teaching_assignments ta
                 INNER JOIN mata_pelajaran m ON ta.subject_id = m.id
                 INNER JOIN kelas k ON ta.class_id = k.id
                 INNER JOIN school_terms st ON ta.term_id = st.id
                 WHERE ta.teacher_id = :guru_id AND ta.is_active = 1
                 ORDER BY st.school_year DESC, st.semester, m.nama_mapel, k.nama_kelas",
                ['guru_id' => $guruId]
            )->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error loading teaching assignments: " . $e->getMessage());
        }
        
        // Jika tidak ada data di teaching_assignments, coba dari guru_mata_pelajaran (fallback)
        if (empty($assignments)) {
            try {
                $oldAssignments = $this->db->query(
                    "SELECT gmp.*, 
                            m.kode_mapel, m.nama_mapel,
                            k.nama_kelas, k.tingkat,
                            gmp.tahun_ajaran as school_year
                     FROM guru_mata_pelajaran gmp
                     INNER JOIN mata_pelajaran m ON gmp.mata_pelajaran_id = m.id
                     LEFT JOIN kelas k ON gmp.kelas_id = k.id
                     WHERE gmp.guru_id = :guru_id
                     ORDER BY gmp.tahun_ajaran DESC, m.nama_mapel, k.nama_kelas",
                    ['guru_id' => $guruId]
                )->fetchAll(PDO::FETCH_ASSOC);
                
                // Convert format dari guru_mata_pelajaran ke format teaching_assignments
                foreach ($oldAssignments as $old) {
                    // Cari atau buat school_term untuk tahun ajaran ini
                    $term = $this->db->fetch(
                        "SELECT id, school_year, semester FROM school_terms 
                         WHERE school_year = :school_year AND semester = 1 
                         LIMIT 1",
                        ['school_year' => $old['school_year']]
                    );
                    
                    if (!$term && !empty($old['school_year'])) {
                        // Buat term jika belum ada (default semester 1)
                        $this->db->query(
                            "INSERT INTO school_terms (school_year, semester, is_active) 
                             VALUES (:school_year, 1, 1)",
                            ['school_year' => $old['school_year']]
                        );
                        $termId = $this->db->lastInsertId();
                        $term = ['id' => $termId, 'school_year' => $old['school_year'], 'semester' => 1];
                    }
                    
                    if ($term) {
                        // Jika kelas_id NULL, ambil semua kelas aktif
                        $classesToMigrate = [];
                        if ($old['kelas_id']) {
                            $classesToMigrate[] = $old['kelas_id'];
                        } else {
                            // Ambil semua kelas aktif
                            $allClasses = $this->db->query(
                                "SELECT id FROM kelas WHERE status = 'aktif'"
                            )->fetchAll(PDO::FETCH_COLUMN);
                            $classesToMigrate = $allClasses;
                        }
                        
                        // Migrasi untuk setiap kelas
                        foreach ($classesToMigrate as $classId) {
                            // Cek apakah sudah ada di teaching_assignments
                            $existing = $this->db->fetch(
                                "SELECT id FROM teaching_assignments 
                                 WHERE teacher_id = :guru_id 
                                 AND subject_id = :subject_id 
                                 AND class_id = :class_id 
                                 AND term_id = :term_id",
                                [
                                    'guru_id' => $guruId,
                                    'subject_id' => $old['mata_pelajaran_id'],
                                    'class_id' => $classId,
                                    'term_id' => $term['id']
                                ]
                            );
                            
                            if (!$existing) {
                                // Migrasi otomatis ke teaching_assignments
                                try {
                                    $this->db->query(
                                        "INSERT INTO teaching_assignments (teacher_id, subject_id, class_id, term_id, is_active) 
                                         VALUES (:teacher_id, :subject_id, :class_id, :term_id, 1)",
                                        [
                                            'teacher_id' => $guruId,
                                            'subject_id' => $old['mata_pelajaran_id'],
                                            'class_id' => $classId,
                                            'term_id' => $term['id']
                                        ]
                                    );
                                } catch (Exception $e) {
                                    error_log("Error migrating assignment: " . $e->getMessage());
                                }
                            }
                        }
                    }
                }
                
                // Reload dari teaching_assignments setelah migrasi
                if (!empty($oldAssignments)) {
                    try {
                        $assignments = $this->db->query(
                            "SELECT ta.*, 
                                    m.kode_mapel, m.nama_mapel,
                                    k.nama_kelas, k.tingkat,
                                    st.school_year, st.semester
                             FROM teaching_assignments ta
                             INNER JOIN mata_pelajaran m ON ta.subject_id = m.id
                             INNER JOIN kelas k ON ta.class_id = k.id
                             INNER JOIN school_terms st ON ta.term_id = st.id
                             WHERE ta.teacher_id = :guru_id AND ta.is_active = 1
                             ORDER BY st.school_year DESC, st.semester, m.nama_mapel, k.nama_kelas",
                            ['guru_id' => $guruId]
                        )->fetchAll(PDO::FETCH_ASSOC);
                    } catch (Exception $e) {
                        error_log("Error reloading after migration: " . $e->getMessage());
                    }
                }
            } catch (Exception $e) {
                error_log("Error loading from guru_mata_pelajaran: " . $e->getMessage());
            }
        }
        
        // Group by subject untuk tampilan yang lebih rapi
        $groupedAssignments = [];
        foreach ($assignments as $assignment) {
            $subjectId = $assignment['subject_id'];
            if (!isset($groupedAssignments[$subjectId])) {
                $groupedAssignments[$subjectId] = [
                    'subject_id' => $subjectId,
                    'kode_mapel' => $assignment['kode_mapel'],
                    'nama_mapel' => $assignment['nama_mapel'],
                    'assignments' => []
                ];
            }
            $groupedAssignments[$subjectId]['assignments'][] = $assignment;
        }
        
        $data = [
            'title' => 'Tugas Mengajar Saya - SIAKAD',
            'page_title' => 'Tugas Mengajar Saya',
            'page' => 'mata-pelajaran',
            'user' => $user,
            'assignments' => array_values($groupedAssignments),
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('guru-mapel/index', $data);
    }
    
    /**
     * Kelola - Halaman utama untuk mengelola perangkat pembelajaran
     * Hanya untuk penugasan yang aktif
     */
    public function kelola($assignmentId)
    {
        $user = Auth::user();
        $guruId = $user['id'];
        
        // Get assignment dan verify ownership
        $assignment = $this->db->fetch(
            "SELECT ta.*, 
                    m.kode_mapel, m.nama_mapel,
                    k.nama_kelas, k.tingkat,
                    st.school_year, st.semester
             FROM teaching_assignments ta
             JOIN mata_pelajaran m ON ta.subject_id = m.id
             JOIN kelas k ON ta.class_id = k.id
             JOIN school_terms st ON ta.term_id = st.id
             WHERE ta.id = :id AND ta.teacher_id = :guru_id AND ta.is_active = 1",
            ['id' => $assignmentId, 'guru_id' => $guruId]
        );
        
        if (!$assignment) {
            $this->setFlash('error', 'Penugasan tidak ditemukan atau tidak aktif');
            $this->redirect('gurumapel');
            return;
        }
        
        $subjectId = $assignment['subject_id'];
        
        // Get Phases untuk subject ini
        $phases = $this->db->query(
            "SELECT * FROM phases WHERE subject_id = :subject_id ORDER BY name",
            ['subject_id' => $subjectId]
        )->fetchAll(PDO::FETCH_ASSOC);
        
        // Get Elements (filtered by subject)
        $elements = $this->db->query(
            "SELECT e.*, p.name as fase_name
             FROM elements e
             JOIN phases p ON e.phase_id = p.id
             WHERE e.subject_id = :subject_id
             ORDER BY p.name, e.name",
            ['subject_id' => $subjectId]
        )->fetchAll(PDO::FETCH_ASSOC);
        
        // Get CPs (grouped by element)
        $cps = $this->db->query(
            "SELECT cp.*, e.name as element_name, e.phase_id, p.name as fase_name
             FROM cps cp
             JOIN elements e ON cp.element_id = e.id
             JOIN phases p ON e.phase_id = p.id
             WHERE e.subject_id = :subject_id
             ORDER BY p.name, e.name, cp.code",
            ['subject_id' => $subjectId]
        )->fetchAll(PDO::FETCH_ASSOC);
        
        // Get TPs (grouped by CP)
        $tps = [];
        if (!empty($cps)) {
            $cpIds = array_column($cps, 'id');
            $placeholders = implode(',', array_fill(0, count($cpIds), '?'));
            $tps = $this->db->query(
                "SELECT tp.*, cp.description as cp_description, cp.element_id, e.name as element_name
                 FROM tps tp
                 JOIN cps cp ON tp.cp_id = cp.id
                 JOIN elements e ON cp.element_id = e.id
                 WHERE tp.cp_id IN ($placeholders)
                 ORDER BY cp.id, tp.code",
                $cpIds
            )->fetchAll(PDO::FETCH_ASSOC);
        }
        
        // Get ATPs untuk assignment ini
        $atps = $this->db->query(
            "SELECT atp.*, p.name as fase_name, st.school_year, st.semester
             FROM atps atp
             JOIN phases p ON atp.phase_id = p.id
             JOIN school_terms st ON atp.term_id = st.id
             WHERE atp.subject_id = :subject_id 
               AND atp.term_id = :term_id
               AND atp.created_by = :guru_id
             ORDER BY atp.created_at DESC",
            [
                'subject_id' => $subjectId,
                'term_id' => $assignment['term_id'],
                'guru_id' => $guruId
            ]
        )->fetchAll(PDO::FETCH_ASSOC);
        
        // Get ATP Items untuk setiap ATP
        foreach ($atps as &$atp) {
            $atpItems = $this->db->query(
                "SELECT ai.*, tp.description as tp_description, tp.code as tp_code,
                        k.nama_kelas
                 FROM atp_items ai
                 JOIN tps tp ON ai.tp_id = tp.id
                 JOIN kelas k ON ai.class_id = k.id
                 WHERE ai.atp_id = :atp_id
                 ORDER BY ai.order_no",
                ['atp_id' => $atp['id']]
            )->fetchAll(PDO::FETCH_ASSOC);
            $atp['items'] = $atpItems;
        }
        unset($atp);
        
        // Get Modules untuk assignment ini
        $modules = $this->db->query(
            "SELECT module_tbl.*, ai.tp_id, ai.class_id, ai.meeting_count as atp_meeting_count,
                    tp.description as tp_description,
                    k.nama_kelas
             FROM modules module_tbl
             JOIN atp_items ai ON module_tbl.atp_item_id = ai.id
             JOIN tps tp ON ai.tp_id = tp.id
             JOIN kelas k ON ai.class_id = k.id
             WHERE module_tbl.created_by = :guru_id
               AND ai.class_id = :class_id
             ORDER BY module_tbl.created_at DESC",
            [
                'guru_id' => $guruId,
                'class_id' => $assignment['class_id']
            ]
        )->fetchAll(PDO::FETCH_ASSOC);
        
        $data = [
            'title' => 'Kelola Perangkat Pembelajaran - SIAKAD',
            'page_title' => 'Kelola Perangkat Pembelajaran',
            'page' => 'mata-pelajaran',
            'user' => $user,
            'assignment' => $assignment,
            'phases' => $phases,
            'elements' => $elements,
            'cps' => $cps,
            'tps' => $tps,
            'atps' => $atps,
            'modules' => $modules,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('guru-mapel/kelola', $data);
    }
    
    // ========== ELEMEN METHODS ==========
    
    public function saveElement()
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        $subjectId = InputSanitizer::post('subject_id', 'int');
        $elementId = InputSanitizer::post('element_id', 'int');
        $phaseId = InputSanitizer::post('phase_id', 'int');
        $code = InputSanitizer::post('code', 'string');
        $name = InputSanitizer::post('name', 'string');
        $description = InputSanitizer::post('description', 'string');
        
        // Verify assignment
        $assignment = $this->verifyAssignment($user['id'], $subjectId);
        if (!$assignment) {
            $this->setFlash('error', 'Akses ditolak');
            $this->redirect('gurumapel');
            return;
        }
        
        if ($elementId) {
            $this->db->query(
                "UPDATE elements SET phase_id = :phase_id, code = :code, name = :name, description = :desc
                 WHERE id = :id AND subject_id = :subject_id",
                [
                    'id' => $elementId,
                    'subject_id' => $subjectId,
                    'phase_id' => $phaseId,
                    'code' => $code ?: null,
                    'name' => $name,
                    'desc' => $description ?: null
                ]
            );
            $this->setFlash('success', 'Elemen berhasil diupdate');
        } else {
            $this->db->query(
                "INSERT INTO elements (subject_id, phase_id, code, name, description)
                 VALUES (:subject_id, :phase_id, :code, :name, :desc)",
                [
                    'subject_id' => $subjectId,
                    'phase_id' => $phaseId,
                    'code' => $code ?: null,
                    'name' => $name,
                    'desc' => $description ?: null
                ]
            );
            $this->setFlash('success', 'Elemen berhasil ditambahkan');
        }
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    public function deleteElement($id)
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        
        // Get element and verify
        $element = $this->db->fetch(
            "SELECT e.* FROM elements e
             JOIN teaching_assignments ta ON e.subject_id = ta.subject_id
             WHERE e.id = :id AND ta.teacher_id = :guru_id AND ta.is_active = 1",
            ['id' => $id, 'guru_id' => $user['id']]
        );
        
        if (!$element) {
            $this->setFlash('error', 'Elemen tidak ditemukan');
            $this->redirect('gurumapel');
            return;
        }
        
        $this->db->query("DELETE FROM elements WHERE id = :id", ['id' => $id]);
        $this->setFlash('success', 'Elemen berhasil dihapus');
        
        // Get assignment to redirect
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $element['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    // ========== CP METHODS ==========
    
    public function saveCP()
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        $cpId = InputSanitizer::post('cp_id', 'int');
        $elementId = InputSanitizer::post('element_id', 'int');
        $code = InputSanitizer::post('code', 'string');
        $description = InputSanitizer::post('description', 'string');
        
        // Verify through element
        $element = $this->db->fetch(
            "SELECT e.* FROM elements e
             JOIN teaching_assignments ta ON e.subject_id = ta.subject_id
             WHERE e.id = :id AND ta.teacher_id = :guru_id AND ta.is_active = 1",
            ['id' => $elementId, 'guru_id' => $user['id']]
        );
        
        if (!$element) {
            $this->setFlash('error', 'Akses ditolak');
            $this->redirect('gurumapel');
            return;
        }
        
        if ($cpId) {
            $this->db->query(
                "UPDATE cps SET element_id = :element_id, code = :code, description = :desc
                 WHERE id = :id",
                [
                    'id' => $cpId,
                    'element_id' => $elementId,
                    'code' => $code ?: null,
                    'desc' => $description
                ]
            );
            $this->setFlash('success', 'Capaian Pembelajaran berhasil diupdate');
        } else {
            $this->db->query(
                "INSERT INTO cps (element_id, code, description)
                 VALUES (:element_id, :code, :desc)",
                [
                    'element_id' => $elementId,
                    'code' => $code ?: null,
                    'desc' => $description
                ]
            );
            $this->setFlash('success', 'Capaian Pembelajaran berhasil ditambahkan');
        }
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $element['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    public function deleteCP($id)
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        
        $cp = $this->db->fetch(
            "SELECT cp.*, e.subject_id 
             FROM cps cp
             JOIN elements e ON cp.element_id = e.id
             JOIN teaching_assignments ta ON e.subject_id = ta.subject_id
             WHERE cp.id = :id AND ta.teacher_id = :guru_id AND ta.is_active = 1",
            ['id' => $id, 'guru_id' => $user['id']]
        );
        
        if (!$cp) {
            $this->setFlash('error', 'Capaian Pembelajaran tidak ditemukan');
            $this->redirect('gurumapel');
            return;
        }
        
        $this->db->query("DELETE FROM cps WHERE id = :id", ['id' => $id]);
        $this->setFlash('success', 'Capaian Pembelajaran berhasil dihapus');
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $cp['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    // ========== TP METHODS ==========
    
    public function saveTP()
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        $tpId = InputSanitizer::post('tp_id', 'int');
        $cpId = InputSanitizer::post('cp_id', 'int');
        $code = InputSanitizer::post('code', 'string');
        $description = InputSanitizer::post('description', 'string');
        $successCriteria = InputSanitizer::post('success_criteria', 'string');
        $jpEstimate = InputSanitizer::post('jp_estimate_default', 'int');
        
        // Verify through CP
        $cp = $this->db->fetch(
            "SELECT cp.*, e.subject_id 
             FROM cps cp
             JOIN elements e ON cp.element_id = e.id
             JOIN teaching_assignments ta ON e.subject_id = ta.subject_id
             WHERE cp.id = :id AND ta.teacher_id = :guru_id AND ta.is_active = 1",
            ['id' => $cpId, 'guru_id' => $user['id']]
        );
        
        if (!$cp) {
            $this->setFlash('error', 'Akses ditolak');
            $this->redirect('gurumapel');
            return;
        }
        
        if ($tpId) {
            $this->db->query(
                "UPDATE tps SET cp_id = :cp_id, code = :code, description = :desc, 
                 success_criteria = :criteria, jp_estimate_default = :jp
                 WHERE id = :id",
                [
                    'id' => $tpId,
                    'cp_id' => $cpId,
                    'code' => $code ?: null,
                    'desc' => $description,
                    'criteria' => $successCriteria ?: null,
                    'jp' => $jpEstimate ?: null
                ]
            );
            $this->setFlash('success', 'Tujuan Pembelajaran berhasil diupdate');
        } else {
            $this->db->query(
                "INSERT INTO tps (cp_id, code, description, success_criteria, jp_estimate_default)
                 VALUES (:cp_id, :code, :desc, :criteria, :jp)",
                [
                    'cp_id' => $cpId,
                    'code' => $code ?: null,
                    'desc' => $description,
                    'criteria' => $successCriteria ?: null,
                    'jp' => $jpEstimate ?: null
                ]
            );
            $this->setFlash('success', 'Tujuan Pembelajaran berhasil ditambahkan');
        }
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $cp['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    public function deleteTP($id)
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        
        $tp = $this->db->fetch(
            "SELECT tp.*, cp.element_id, e.subject_id 
             FROM tps tp
             JOIN cps cp ON tp.cp_id = cp.id
             JOIN elements e ON cp.element_id = e.id
             JOIN teaching_assignments ta ON e.subject_id = ta.subject_id
             WHERE tp.id = :id AND ta.teacher_id = :guru_id AND ta.is_active = 1",
            ['id' => $id, 'guru_id' => $user['id']]
        );
        
        if (!$tp) {
            $this->setFlash('error', 'Tujuan Pembelajaran tidak ditemukan');
            $this->redirect('gurumapel');
            return;
        }
        
        $this->db->query("DELETE FROM tps WHERE id = :id", ['id' => $id]);
        $this->setFlash('success', 'Tujuan Pembelajaran berhasil dihapus');
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $tp['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    // ========== ATP METHODS ==========
    
    public function saveATP()
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        $assignmentId = InputSanitizer::post('assignment_id', 'int');
        $atpId = InputSanitizer::post('atp_id', 'int');
        $phaseId = InputSanitizer::post('phase_id', 'int');
        $name = InputSanitizer::post('name', 'string');
        $status = InputSanitizer::post('status', 'string') ?: 'draft';
        
        // Verify assignment
        $assignment = $this->verifyAssignment($user['id'], null, $assignmentId);
        if (!$assignment) {
            $this->setFlash('error', 'Akses ditolak');
            $this->redirect('gurumapel');
            return;
        }
        
        if ($atpId) {
            $this->db->query(
                "UPDATE atps SET phase_id = :phase_id, name = :name, status = :status
                 WHERE id = :id AND created_by = :guru_id",
                [
                    'id' => $atpId,
                    'guru_id' => $user['id'],
                    'phase_id' => $phaseId,
                    'name' => $name,
                    'status' => $status
                ]
            );
            $this->setFlash('success', 'ATP berhasil diupdate');
        } else {
            $this->db->query(
                "INSERT INTO atps (subject_id, phase_id, term_id, created_by, name, status)
                 VALUES (:subject_id, :phase_id, :term_id, :guru_id, :name, :status)",
                [
                    'subject_id' => $assignment['subject_id'],
                    'phase_id' => $phaseId,
                    'term_id' => $assignment['term_id'],
                    'guru_id' => $user['id'],
                    'name' => $name,
                    'status' => $status
                ]
            );
            $this->setFlash('success', 'ATP berhasil ditambahkan');
        }
        
        $this->redirect('gurumapel/kelola/' . $assignmentId);
    }
    
    public function saveATPItem()
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        $atpId = InputSanitizer::post('atp_id', 'int');
        $atpItemId = InputSanitizer::post('atp_item_id', 'int');
        $tpId = InputSanitizer::post('tp_id', 'int');
        $classId = InputSanitizer::post('class_id', 'int');
        $orderNo = InputSanitizer::post('order_no', 'int');
        $meetingCount = InputSanitizer::post('meeting_count', 'int') ?: 1;
        $jpTotal = InputSanitizer::post('jp_total', 'int');
        $notes = InputSanitizer::post('notes', 'string');
        
        // Verify ATP ownership
        $atp = $this->db->fetch(
            "SELECT * FROM atps WHERE id = :id AND created_by = :guru_id",
            ['id' => $atpId, 'guru_id' => $user['id']]
        );
        
        if (!$atp) {
            $this->setFlash('error', 'Akses ditolak');
            $this->redirect('gurumapel');
            return;
        }
        
        // Verify class is in assignment
        $assignment = $this->db->fetch(
            "SELECT * FROM teaching_assignments 
             WHERE subject_id = :subject_id AND class_id = :class_id 
               AND teacher_id = :guru_id AND is_active = 1",
            [
                'subject_id' => $atp['subject_id'],
                'class_id' => $classId,
                'guru_id' => $user['id']
            ]
        );
        
        if (!$assignment) {
            $this->setFlash('error', 'Kelas tidak sesuai dengan penugasan');
            $this->redirect('gurumapel');
            return;
        }
        
        if ($atpItemId) {
            $this->db->query(
                "UPDATE atp_items SET tp_id = :tp_id, class_id = :class_id, order_no = :order_no,
                 meeting_count = :meeting_count, jp_total = :jp_total, notes = :notes
                 WHERE id = :id AND atp_id = :atp_id",
                [
                    'id' => $atpItemId,
                    'atp_id' => $atpId,
                    'tp_id' => $tpId,
                    'class_id' => $classId,
                    'order_no' => $orderNo,
                    'meeting_count' => $meetingCount,
                    'jp_total' => $jpTotal ?: null,
                    'notes' => $notes ?: null
                ]
            );
            $this->setFlash('success', 'ATP Item berhasil diupdate');
        } else {
            $this->db->query(
                "INSERT INTO atp_items (atp_id, tp_id, class_id, order_no, meeting_count, jp_total, notes)
                 VALUES (:atp_id, :tp_id, :class_id, :order_no, :meeting_count, :jp_total, :notes)",
                [
                    'atp_id' => $atpId,
                    'tp_id' => $tpId,
                    'class_id' => $classId,
                    'order_no' => $orderNo,
                    'meeting_count' => $meetingCount,
                    'jp_total' => $jpTotal ?: null,
                    'notes' => $notes ?: null
                ]
            );
            $this->setFlash('success', 'ATP Item berhasil ditambahkan');
        }
        
        // Get assignment ID for redirect
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $atp['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    public function deleteATP($id)
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        
        $atp = $this->db->fetch(
            "SELECT * FROM atps WHERE id = :id AND created_by = :guru_id",
            ['id' => $id, 'guru_id' => $user['id']]
        );
        
        if (!$atp) {
            $this->setFlash('error', 'ATP tidak ditemukan');
            $this->redirect('gurumapel');
            return;
        }
        
        $this->db->query("DELETE FROM atps WHERE id = :id", ['id' => $id]);
        $this->setFlash('success', 'ATP berhasil dihapus');
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $atp['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    public function deleteATPItem($id)
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        
        $atpItem = $this->db->fetch(
            "SELECT ai.* FROM atp_items ai
             JOIN atps atp ON ai.atp_id = atp.id
             WHERE ai.id = :id AND atp.created_by = :guru_id",
            ['id' => $id, 'guru_id' => $user['id']]
        );
        
        if (!$atpItem) {
            $this->setFlash('error', 'ATP Item tidak ditemukan');
            $this->redirect('gurumapel');
            return;
        }
        
        $this->db->query("DELETE FROM atp_items WHERE id = :id", ['id' => $id]);
        $this->setFlash('success', 'ATP Item berhasil dihapus');
        
        $atp = $this->db->fetch("SELECT subject_id FROM atps WHERE id = :id", ['id' => $atpItem['atp_id']]);
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $atp['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    // ========== MODUL AJAR METHODS ==========
    
    public function saveModule()
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        $moduleId = InputSanitizer::post('module_id', 'int');
        $atpItemId = InputSanitizer::post('atp_item_id', 'int');
        $title = InputSanitizer::post('title', 'string');
        $jpTotal = InputSanitizer::post('jp_total', 'int');
        $meetingCount = InputSanitizer::post('meeting_count', 'int') ?: 1;
        $status = InputSanitizer::post('status', 'string') ?: 'draft';
        
        // Verify ATP Item ownership
        $atpItem = $this->db->fetch(
            "SELECT ai.*, atp.created_by, atp.subject_id
             FROM atp_items ai
             JOIN atps atp ON ai.atp_id = atp.id
             WHERE ai.id = :id AND atp.created_by = :guru_id",
            ['id' => $atpItemId, 'guru_id' => $user['id']]
        );
        
        if (!$atpItem) {
            $this->setFlash('error', 'Akses ditolak');
            $this->redirect('gurumapel');
            return;
        }
        
        if ($moduleId) {
            $this->db->query(
                "UPDATE modules SET atp_item_id = :atp_item_id, title = :title, 
                 jp_total = :jp_total, meeting_count = :meeting_count, status = :status
                 WHERE id = :id AND created_by = :guru_id",
                [
                    'id' => $moduleId,
                    'guru_id' => $user['id'],
                    'atp_item_id' => $atpItemId,
                    'title' => $title,
                    'jp_total' => $jpTotal ?: null,
                    'meeting_count' => $meetingCount,
                    'status' => $status
                ]
            );
            $this->setFlash('success', 'Modul Ajar berhasil diupdate');
        } else {
            $this->db->query(
                "INSERT INTO modules (atp_item_id, title, jp_total, meeting_count, status, created_by)
                 VALUES (:atp_item_id, :title, :jp_total, :meeting_count, :status, :guru_id)",
                [
                    'atp_item_id' => $atpItemId,
                    'title' => $title,
                    'jp_total' => $jpTotal ?: $atpItem['jp_total'],
                    'meeting_count' => $meetingCount ?: $atpItem['meeting_count'],
                    'status' => $status,
                    'guru_id' => $user['id']
                ]
            );
            $moduleId = $this->db->lastInsertId();
            
            // Auto-create module_meetings based on meeting_count
            for ($i = 1; $i <= $meetingCount; $i++) {
                $this->db->query(
                    "INSERT INTO module_meetings (module_id, meeting_no)
                     VALUES (:module_id, :meeting_no)",
                    ['module_id' => $moduleId, 'meeting_no' => $i]
                );
            }
            
            $this->setFlash('success', 'Modul Ajar berhasil ditambahkan');
        }
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $atpItem['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    public function saveModuleMeeting()
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        $meetingId = InputSanitizer::post('meeting_id', 'int');
        $moduleId = InputSanitizer::post('module_id', 'int');
        $meetingNo = InputSanitizer::post('meeting_no', 'int');
        $topicFocus = InputSanitizer::post('topic_focus', 'string');
        $activities = InputSanitizer::post('activities', 'string');
        $assessmentPlan = InputSanitizer::post('assessment_plan', 'string');
        $resourcesMedia = InputSanitizer::post('resources_media', 'string');
        $differentiation = InputSanitizer::post('differentiation', 'string');
        $reflection = InputSanitizer::post('reflection', 'string');
        
        // Verify module ownership
        $module = $this->db->fetch(
            "SELECT * FROM modules WHERE id = :id AND created_by = :guru_id",
            ['id' => $moduleId, 'guru_id' => $user['id']]
        );
        
        if (!$module) {
            $this->setFlash('error', 'Akses ditolak');
            $this->redirect('gurumapel');
            return;
        }
        
        if ($meetingId) {
            $this->db->query(
                "UPDATE module_meetings SET topic_focus = :topic, activities = :activities,
                 assessment_plan = :assessment, resources_media = :resources,
                 differentiation = :differentiation, reflection = :reflection
                 WHERE id = :id AND module_id = :module_id",
                [
                    'id' => $meetingId,
                    'module_id' => $moduleId,
                    'topic' => $topicFocus ?: null,
                    'activities' => $activities ?: null,
                    'assessment' => $assessmentPlan ?: null,
                    'resources' => $resourcesMedia ?: null,
                    'differentiation' => $differentiation ?: null,
                    'reflection' => $reflection ?: null
                ]
            );
            $this->setFlash('success', 'Detail pertemuan berhasil diupdate');
        } else {
            $this->db->query(
                "INSERT INTO module_meetings (module_id, meeting_no, topic_focus, activities, 
                 assessment_plan, resources_media, differentiation, reflection)
                 VALUES (:module_id, :meeting_no, :topic, :activities, :assessment, 
                         :resources, :differentiation, :reflection)",
                [
                    'module_id' => $moduleId,
                    'meeting_no' => $meetingNo,
                    'topic' => $topicFocus ?: null,
                    'activities' => $activities ?: null,
                    'assessment' => $assessmentPlan ?: null,
                    'resources' => $resourcesMedia ?: null,
                    'differentiation' => $differentiation ?: null,
                    'reflection' => $reflection ?: null
                ]
            );
            $this->setFlash('success', 'Detail pertemuan berhasil ditambahkan');
        }
        
        // Get assignment for redirect
        $atpItem = $this->db->fetch(
            "SELECT ai.*, atp.subject_id 
             FROM atp_items ai
             JOIN atps atp ON ai.atp_id = atp.id
             WHERE ai.id = (SELECT atp_item_id FROM modules WHERE id = :module_id)",
            ['module_id' => $moduleId]
        );
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $atpItem['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    public function deleteModule($id)
    {
        if (!$this->isPost() || !CSRF::validate()) {
            $this->redirect('gurumapel');
            return;
        }
        
        $user = Auth::user();
        
        $module = $this->db->fetch(
            "SELECT * FROM modules WHERE id = :id AND created_by = :guru_id",
            ['id' => $id, 'guru_id' => $user['id']]
        );
        
        if (!$module) {
            $this->setFlash('error', 'Modul Ajar tidak ditemukan');
            $this->redirect('gurumapel');
            return;
        }
        
        $this->db->query("DELETE FROM modules WHERE id = :id", ['id' => $id]);
        $this->setFlash('success', 'Modul Ajar berhasil dihapus');
        
        $atpItem = $this->db->fetch(
            "SELECT ai.*, atp.subject_id 
             FROM atp_items ai
             JOIN atps atp ON ai.atp_id = atp.id
             WHERE ai.id = :atp_item_id",
            ['atp_item_id' => $module['atp_item_id']]
        );
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $atpItem['subject_id'], 'guru_id' => $user['id']]
        );
        
        $this->redirect('gurumapel/kelola/' . $assignment['id']);
    }
    
    /**
     * Module Detail - Detail modul ajar dengan pertemuan
     */
    public function moduleDetail($moduleId)
    {
        $user = Auth::user();
        $guruId = $user['id'];
        
        // Get module and verify ownership
        $module = $this->db->fetch(
            "SELECT m.*, ai.tp_id, ai.class_id, ai.meeting_count as atp_meeting_count,
                    tp.description as tp_description, tp.code as tp_code,
                    k.nama_kelas, atp.name as atp_name
             FROM modules m
             JOIN atp_items ai ON m.atp_item_id = ai.id
             JOIN tps tp ON ai.tp_id = tp.id
             JOIN kelas k ON ai.class_id = k.id
             JOIN atps atp ON ai.atp_id = atp.id
             WHERE m.id = :id AND m.created_by = :guru_id",
            ['id' => $moduleId, 'guru_id' => $guruId]
        );
        
        if (!$module) {
            $this->setFlash('error', 'Modul Ajar tidak ditemukan');
            $this->redirect('gurumapel');
            return;
        }
        
        // Get module meetings
        $meetings = $this->db->query(
            "SELECT * FROM module_meetings 
             WHERE module_id = :module_id 
             ORDER BY meeting_no",
            ['module_id' => $moduleId]
        )->fetchAll(PDO::FETCH_ASSOC);
        
        // Get assignment for navigation
        $atpItem = $this->db->fetch(
            "SELECT ai.*, atp.subject_id 
             FROM atp_items ai
             JOIN atps atp ON ai.atp_id = atp.id
             WHERE ai.id = :atp_item_id",
            ['atp_item_id' => $module['atp_item_id']]
        );
        
        $assignment = $this->db->fetch(
            "SELECT id FROM teaching_assignments 
             WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
             LIMIT 1",
            ['subject_id' => $atpItem['subject_id'], 'guru_id' => $guruId]
        );
        
        $data = [
            'title' => 'Detail Modul Ajar - SIAKAD',
            'page_title' => 'Detail Modul Ajar',
            'page' => 'mata-pelajaran',
            'user' => $user,
            'module' => $module,
            'meetings' => $meetings,
            'assignmentId' => $assignment['id'],
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('guru-mapel/module-detail', $data);
    }
    
    // ========== HELPER METHODS ==========
    
    /**
     * Verify assignment ownership
     */
    private function verifyAssignment($guruId, $subjectId = null, $assignmentId = null)
    {
        if ($assignmentId) {
            return $this->db->fetch(
                "SELECT * FROM teaching_assignments 
                 WHERE id = :id AND teacher_id = :guru_id AND is_active = 1",
                ['id' => $assignmentId, 'guru_id' => $guruId]
            );
        } elseif ($subjectId) {
            return $this->db->fetch(
                "SELECT * FROM teaching_assignments 
                 WHERE subject_id = :subject_id AND teacher_id = :guru_id AND is_active = 1 
                 LIMIT 1",
                ['subject_id' => $subjectId, 'guru_id' => $guruId]
            );
        }
        return false;
    }
}
