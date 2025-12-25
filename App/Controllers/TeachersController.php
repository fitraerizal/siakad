<?php
/**
 * Teachers Controller
 * Menangani CRUD guru
 */

class TeachersController extends Controller
{
    private $teacherModel;
    private $roleModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan admin role
        Auth::requireAuth();
        Auth::requireRole('admin');
        
        $this->teacherModel = $this->model('Teacher');
        $this->roleModel = $this->model('Role');
    }
    
    /**
     * Index - List semua guru
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $role = $_GET['role'] ?? '';
        
        // Build conditions
        $conditions = [];
        if ($status) {
            $conditions['status'] = $status;
        }
        
        // Get all teachers
        $teachers = $this->teacherModel->getAllWithRoles($conditions);
        
        // Filter by role
        if ($role) {
            $teachers = array_filter($teachers, function($teacher) use ($role) {
                $roles = explode(', ', $teacher['roles'] ?? '');
                return in_array($role, $roles);
            });
        }
        
        // Filter by search
        if ($search) {
            $teachers = array_filter($teachers, function($teacher) use ($search) {
                return stripos($teacher['nama'], $search) !== false ||
                       stripos($teacher['nomor_hp'] ?? '', $search) !== false ||
                       stripos($teacher['email'] ?? '', $search) !== false ||
                       stripos($teacher['roles'] ?? '', $search) !== false;
            });
        }
        
        // Get all roles for filter
        $allRoles = $this->roleModel->all();
        
        $data = [
            'title' => 'Manajemen Guru - SIAKAD',
            'page_title' => 'Manajemen Guru',
            'page' => 'teachers',
            'user' => Auth::user(),
            'teachers' => $teachers,
            'allRoles' => $allRoles,
            'search' => $search,
            'status' => $status,
            'role' => $role,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('teachers/index', $data);
    }
    
    /**
     * Create - Form tambah guru
     */
    public function create()
    {
        // Get all roles
        $roles = $this->roleModel->all();
        
        $data = [
            'title' => 'Tambah Guru - SIAKAD',
            'page_title' => 'Tambah Guru Baru',
            'page' => 'teachers',
            'user' => Auth::user(),
            'roles' => $roles,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('teachers/create', $data);
    }
    
    /**
     * Store - Simpan guru baru
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('teachers');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('teachers/create');
            return;
        }
        
        // Get input
        $nomorHp = InputSanitizer::post('nomor_hp', 'string');
        $nama = InputSanitizer::post('nama', 'string');
        $email = InputSanitizer::post('email', 'string');
        $password = InputSanitizer::post('password', 'string');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        $roles = $_POST['roles'] ?? [];
        
        // Validate
        if (empty($nomorHp) || empty($nama)) {
            $this->setFlash('error', 'Nomor HP dan nama wajib diisi');
            $this->redirect('teachers/create');
            return;
        }
        
        // Check jika nomor HP sudah ada (cek di username dan nomor_hp)
        $userModel = $this->model('User');
        if ($userModel->findByUsername($nomorHp) || $this->teacherModel->isNomorHpExists($nomorHp)) {
            $this->setFlash('error', 'Nomor HP sudah digunakan');
            $this->redirect('teachers/create');
            return;
        }
        
        // Set default password jika kosong
        if (empty($password)) {
            $password = 'guru123';
        }
        
        // Validate password strength
        $passwordCheck = Password::validateStrength($password);
        if (!$passwordCheck['valid']) {
            $this->setFlash('error', implode(', ', $passwordCheck['errors']));
            $this->redirect('teachers/create');
            return;
        }
        
        // Hash password
        $hashedPassword = Password::hash($password);
        
        // Prepare data
        // Untuk user non-admin, nomor HP menjadi username
        $teacherData = [
            'username' => $nomorHp,
            'nomor_hp' => $nomorHp,
            'nama' => $nama,
            'email' => $email ?: null,
            'password' => $hashedPassword,
            'jenis_user' => 'guru',
            'status' => $status
        ];
        
        // Create teacher
        $teacherId = $this->teacherModel->create($teacherData);
        
        if (!$teacherId) {
            $this->setFlash('error', 'Gagal membuat guru');
            $this->redirect('teachers/create');
            return;
        }
        
        // Assign roles
        if (!empty($roles) && is_array($roles)) {
            $userModel = $this->model('User');
            foreach ($roles as $roleId) {
                $userModel->assignRole($teacherId, $roleId);
            }
        }
        
        $this->setFlash('success', 'Guru berhasil dibuat');
        $this->redirect('teachers');
    }
    
    /**
     * Edit - Form edit guru
     */
    public function edit($id)
    {
        $teacher = $this->teacherModel->getById($id);
        
        if (!$teacher) {
            $this->setFlash('error', 'Guru tidak ditemukan');
            $this->redirect('teachers');
            return;
        }
        
        // Get teacher roles
        $teacherRoles = $this->teacherModel->getRoles($id);
        $teacherRoleIds = array_column($teacherRoles, 'id');
        
        // Get all roles
        $roles = $this->roleModel->all();
        
        $data = [
            'title' => 'Edit Guru - SIAKAD',
            'page_title' => 'Edit Guru',
            'page' => 'teachers',
            'user' => Auth::user(),
            'teacher' => $teacher,
            'roles' => $roles,
            'teacherRoleIds' => $teacherRoleIds,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('teachers/edit', $data);
    }
    
    /**
     * Update - Update guru
     */
    public function update($id)
    {
        if (!$this->isPost()) {
            $this->redirect('teachers');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('teachers/edit/' . $id);
            return;
        }
        
        $teacher = $this->teacherModel->getById($id);
        if (!$teacher) {
            $this->setFlash('error', 'Guru tidak ditemukan');
            $this->redirect('teachers');
            return;
        }
        
        // Get input
        $nomorHp = InputSanitizer::post('nomor_hp', 'string');
        $nama = InputSanitizer::post('nama', 'string');
        $email = InputSanitizer::post('email', 'string');
        $password = InputSanitizer::post('password', 'string');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        $roles = $_POST['roles'] ?? [];
        
        // Validate
        if (empty($nomorHp) || empty($nama)) {
            $this->setFlash('error', 'Nomor HP dan nama wajib diisi');
            $this->redirect('teachers/edit/' . $id);
            return;
        }
        
        // Check jika nomor HP sudah ada (kecuali guru yang sama)
        // Cek di username dan nomor_hp karena nomor HP menjadi username
        $userModel = $this->model('User');
        $existingUser = $userModel->findByUsername($nomorHp);
        
        // Jika tidak ditemukan di username, cek di nomor_hp
        if (!$existingUser) {
            // Cek menggunakan isNomorHpExists dengan exclude current user
            if ($this->teacherModel->isNomorHpExists($nomorHp, $id)) {
                $this->setFlash('error', 'Nomor HP sudah digunakan');
                $this->redirect('teachers/edit/' . $id);
                return;
            }
        } else {
            // Jika ditemukan di username, pastikan bukan user yang sama
            if (isset($existingUser['id']) && $existingUser['id'] != $id) {
                $this->setFlash('error', 'Nomor HP sudah digunakan');
                $this->redirect('teachers/edit/' . $id);
                return;
            }
        }
        
        // Prepare data
        // Untuk user non-admin, nomor HP menjadi username
        $teacherData = [
            'username' => $nomorHp,
            'nomor_hp' => $nomorHp,
            'nama' => $nama,
            'email' => $email ?: null,
            'status' => $status
        ];
        
        // Update password if provided
        if (!empty($password)) {
            $passwordCheck = Password::validateStrength($password);
            if (!$passwordCheck['valid']) {
                $this->setFlash('error', implode(', ', $passwordCheck['errors']));
                $this->redirect('teachers/edit/' . $id);
                return;
            }
            $teacherData['password'] = Password::hash($password);
        }
        
        // Update teacher
        $this->teacherModel->update($id, $teacherData);
        
        // Update roles
        $userModel = $this->model('User');
        $userModel->updateRoles($id, $roles);
        
        $this->setFlash('success', 'Guru berhasil diupdate');
        $this->redirect('teachers');
    }
    
    /**
     * Delete - Hapus guru
     */
    public function delete($id)
    {
        if (!$this->isPost()) {
            $this->redirect('teachers');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('teachers');
            return;
        }
        
        $teacher = $this->teacherModel->getById($id);
        if (!$teacher) {
            $this->setFlash('error', 'Guru tidak ditemukan');
            $this->redirect('teachers');
            return;
        }
        
        // Delete teacher
        $this->teacherModel->delete($id);
        
        $this->setFlash('success', 'Guru berhasil dihapus');
        $this->redirect('teachers');
    }
    
    /**
     * Import - Form import Excel
     */
    public function import()
    {
        $data = [
            'title' => 'Import Guru dari Excel - SIAKAD',
            'page_title' => 'Import Guru dari Excel',
            'page' => 'teachers',
            'user' => Auth::user(),
            'error' => $this->getFlash('error'),
            'success' => $this->getFlash('success')
        ];
        
        $this->view->setLayout('default');
        $this->view('teachers/import', $data);
    }
    
    /**
     * Process Import - Proses import Excel
     */
    public function processImport()
    {
        if (!$this->isPost()) {
            $this->redirect('teachers/import');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('teachers/import');
            return;
        }
        
        // Check if file is uploaded
        if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('error', 'File tidak ditemukan atau error saat upload');
            $this->redirect('teachers/import');
            return;
        }
        
        $file = $_FILES['excel_file'];
        $uploadDir = ROOT . DS . 'public' . DS . 'uploads' . DS . 'temp' . DS;
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file type
        $allowedTypes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['csv', 'xls', 'xlsx'];
        
        if (!in_array($extension, $allowedExtensions)) {
            $this->setFlash('error', 'Format file tidak didukung. Gunakan CSV, XLS, atau XLSX');
            $this->redirect('teachers/import');
            return;
        }
        
        // Move uploaded file
        $filename = 'import_teacher_' . time() . '_' . uniqid() . '.' . $extension;
        $filePath = $uploadDir . $filename;
        
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            $this->setFlash('error', 'Gagal menyimpan file');
            $this->redirect('teachers/import');
            return;
        }
        
        try {
            // Read Excel file menggunakan ExcelReader
            $rows = ExcelReader::read($filePath, 0, 2); // Start from row 2 (skip header)
            
            // Get all roles
            $roleModel = $this->model('Role');
            $allRoles = $roleModel->all();
            $roleMap = [];
            foreach ($allRoles as $role) {
                $roleMap[strtolower($role['nama_role'])] = $role['id'];
            }
            
            $successCount = 0;
            $errorCount = 0;
            $errors = [];
            
            // Process each row
            foreach ($rows as $rowIndex => $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }
                
                // Expected format: NIS, Nama, Jenis Kelamin, Tempat Lahir, Tanggal Lahir, Alamat, Nomor HP, Nomor HP Ortu, Email, Agama, Kelas, Status, Tahun Masuk
                // Format: Nomor HP, Nama, Email, Password, Roles (comma separated), Status
                if (count($row) < 3) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Data tidak lengkap";
                    $errorCount++;
                    continue;
                }
                
                $nomorHp = trim($row[0] ?? '');
                $nama = trim($row[1] ?? '');
                $email = trim($row[2] ?? '');
                $password = trim($row[3] ?? ''); // Password dari Excel, jika kosong akan menggunakan default
                $rolesStr = trim($row[4] ?? 'guru_mapel'); // Default role
                $status = trim($row[5] ?? 'aktif');
                
                // Validate
                if (empty($nomorHp) || empty($nama)) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Nomor HP dan nama wajib diisi";
                    $errorCount++;
                    continue;
                }
                
                // Set default password jika kosong
                if (empty($password)) {
                    $password = 'guru123';
                }
                
                // Check if nomor HP already exists (cek di username dan nomor_hp)
                $userModel = $this->model('User');
                if ($userModel->findByUsername($nomorHp) || $this->teacherModel->isNomorHpExists($nomorHp)) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Nomor HP {$nomorHp} sudah digunakan";
                    $errorCount++;
                    continue;
                }
                
                // Validate password strength
                $passwordCheck = Password::validateStrength($password);
                if (!$passwordCheck['valid']) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Password tidak valid - " . implode(', ', $passwordCheck['errors']);
                    $errorCount++;
                    continue;
                }
                
                // Hash password
                $hashedPassword = Password::hash($password);
                
                // Prepare data
                // Untuk user non-admin, nomor HP menjadi username
                $teacherData = [
                    'username' => $nomorHp,
                    'nomor_hp' => $nomorHp,
                    'nama' => $nama,
                    'email' => $email ?: null,
                    'password' => $hashedPassword,
                    'jenis_user' => 'guru',
                    'status' => $status
                ];
                
                // Create teacher
                $teacherId = $this->teacherModel->create($teacherData);
                
                if (!$teacherId) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Gagal membuat guru";
                    $errorCount++;
                    continue;
                }
                
                // Assign roles
                $roleNames = array_map('trim', explode(',', $rolesStr));
                $userModel = $this->model('User');
                foreach ($roleNames as $roleName) {
                    $roleNameLower = strtolower($roleName);
                    if (isset($roleMap[$roleNameLower])) {
                        $userModel->assignRole($teacherId, $roleMap[$roleNameLower]);
                    }
                }
                
                $successCount++;
            }
            
            // Delete temp file
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            // Set flash message
            $message = "Import selesai: {$successCount} berhasil, {$errorCount} gagal";
            if (!empty($errors)) {
                $message .= "<br>Error:<br>" . implode("<br>", array_slice($errors, 0, 10));
                if (count($errors) > 10) {
                    $message .= "<br>... dan " . (count($errors) - 10) . " error lainnya";
                }
            }
            
            if ($errorCount > 0) {
                $this->setFlash('error', $message);
            } else {
                $this->setFlash('success', $message);
            }
            
        } catch (Exception $e) {
            // Delete temp file
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            $this->setFlash('error', 'Error saat membaca file: ' . $e->getMessage());
        }
        
        $this->redirect('teachers/import');
    }
}

