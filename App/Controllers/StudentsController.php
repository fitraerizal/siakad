<?php
/**
 * Students Controller
 * Menangani CRUD siswa
 */

class StudentsController extends Controller
{
    private $studentModel;
    private $classModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication
        Auth::requireAuth();
        
        // Require role admin atau staf tu atau wali kelas
        if (!Auth::hasRole(['admin', 'staf_tu', 'wali_kelas', 'guru_wali'])) {
            $this->redirect('dashboard');
            return;
        }
        
        $this->studentModel = $this->model('Student');
        $this->classModel = $this->model('Kelas');
    }
    
    /**
     * Index - List semua siswa
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        $kelasId = $_GET['kelas_id'] ?? '';
        $status = $_GET['status'] ?? '';
        
        // Build conditions
        $conditions = [];
        if ($kelasId) {
            $conditions['s.kelas_id'] = $kelasId;
        }
        if ($status) {
            $conditions['s.status'] = $status;
        }
        
        // Get all students
        $students = $this->studentModel->getAllWithClass($conditions);
        
        // Filter by search
        if ($search) {
            $students = array_filter($students, function($student) use ($search) {
                return stripos($student['nama'], $search) !== false ||
                       stripos($student['nis'] ?? '', $search) !== false ||
                       stripos($student['nisn'] ?? '', $search) !== false ||
                       stripos($student['nomor_hp_ortu'] ?? '', $search) !== false;
            });
        }
        
        // Get all classes for filter
        $classes = $this->classModel->where(['status' => 'aktif']);
        
        $data = [
            'title' => 'Manajemen Siswa - SIAKAD',
            'page_title' => 'Manajemen Siswa',
            'page' => 'students',
            'user' => Auth::user(),
            'students' => $students,
            'classes' => $classes,
            'search' => $search,
            'kelas_id' => $kelasId,
            'status' => $status,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('students/index', $data);
    }
    
    /**
     * Create - Form tambah siswa
     */
    public function create()
    {
        // Get all classes
        $classes = $this->classModel->where(['status' => 'aktif']);
        
        $data = [
            'title' => 'Tambah Siswa - SIAKAD',
            'page_title' => 'Tambah Siswa Baru',
            'page' => 'students',
            'user' => Auth::user(),
            'classes' => $classes,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('students/create', $data);
    }
    
    /**
     * Store - Simpan siswa baru
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('students');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('students/create');
            return;
        }
        
        // Get input
        $nis = InputSanitizer::post('nis', 'string');
        $nisn = InputSanitizer::post('nisn', 'string');
        $nama = InputSanitizer::post('nama', 'string');
        $jenisKelamin = InputSanitizer::post('jenis_kelamin', 'string');
        $tempatLahir = InputSanitizer::post('tempat_lahir', 'string');
        $tanggalLahir = InputSanitizer::post('tanggal_lahir', 'string');
        $alamat = InputSanitizer::post('alamat', 'string');
        $nomorHp = InputSanitizer::post('nomor_hp', 'string');
        $nomorHpOrtu = InputSanitizer::post('nomor_hp_ortu', 'string');
        $email = InputSanitizer::post('email', 'string');
        $agama = InputSanitizer::post('agama', 'string');
        $kelasId = InputSanitizer::post('kelas_id', 'int');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        $tahunMasuk = InputSanitizer::post('tahun_masuk', 'int');
        
        // Validate
        if (empty($nis) || empty($nama) || empty($jenisKelamin)) {
            $this->setFlash('error', 'NIS, nama, dan jenis kelamin wajib diisi');
            $this->redirect('students/create');
            return;
        }
        
        // Check jika NIS sudah ada
        if ($this->studentModel->isNisExists($nis)) {
            $this->setFlash('error', 'NIS sudah digunakan');
            $this->redirect('students/create');
            return;
        }
        
        // Validate jenis kelamin
        if (!in_array($jenisKelamin, ['L', 'P'])) {
            $this->setFlash('error', 'Jenis kelamin tidak valid');
            $this->redirect('students/create');
            return;
        }
        
        // Prepare data
        $studentData = [
            'nis' => $nis,
            'nisn' => $nisn ?: null,
            'nama' => $nama,
            'jenis_kelamin' => $jenisKelamin,
            'tempat_lahir' => $tempatLahir ?: null,
            'tanggal_lahir' => $tanggalLahir ?: null,
            'alamat' => $alamat ?: null,
            'nomor_hp' => $nomorHp ?: null,
            'nomor_hp_ortu' => $nomorHpOrtu ?: null,
            'email' => $email ?: null,
            'agama' => $agama ?: 'Islam',
            'kelas_id' => $kelasId ?: null,
            'status' => $status,
            'tahun_masuk' => $tahunMasuk ?: date('Y')
        ];
        
        // Create student
        $studentId = $this->studentModel->create($studentData);
        
        if (!$studentId) {
            $this->setFlash('error', 'Gagal membuat siswa');
            $this->redirect('students/create');
            return;
        }
        
        $this->setFlash('success', 'Siswa berhasil dibuat');
        $this->redirect('students');
    }
    
    /**
     * Edit - Form edit siswa
     */
    public function edit($id)
    {
        $student = $this->studentModel->find($id);
        
        if (!$student) {
            $this->setFlash('error', 'Siswa tidak ditemukan');
            $this->redirect('students');
            return;
        }
        
        // Get all classes
        $classes = $this->classModel->where(['status' => 'aktif']);
        
        $data = [
            'title' => 'Edit Siswa - SIAKAD',
            'page_title' => 'Edit Siswa',
            'page' => 'students',
            'user' => Auth::user(),
            'student' => $student,
            'classes' => $classes,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('students/edit', $data);
    }
    
    /**
     * Update - Update siswa
     */
    public function update($id)
    {
        if (!$this->isPost()) {
            $this->redirect('students');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('students/edit/' . $id);
            return;
        }
        
        $student = $this->studentModel->find($id);
        if (!$student) {
            $this->setFlash('error', 'Siswa tidak ditemukan');
            $this->redirect('students');
            return;
        }
        
        // Get input
        $nis = InputSanitizer::post('nis', 'string');
        $nisn = InputSanitizer::post('nisn', 'string');
        $nama = InputSanitizer::post('nama', 'string');
        $jenisKelamin = InputSanitizer::post('jenis_kelamin', 'string');
        $tempatLahir = InputSanitizer::post('tempat_lahir', 'string');
        $tanggalLahir = InputSanitizer::post('tanggal_lahir', 'string');
        $alamat = InputSanitizer::post('alamat', 'string');
        $nomorHp = InputSanitizer::post('nomor_hp', 'string');
        $nomorHpOrtu = InputSanitizer::post('nomor_hp_ortu', 'string');
        $email = InputSanitizer::post('email', 'string');
        $agama = InputSanitizer::post('agama', 'string');
        $kelasId = InputSanitizer::post('kelas_id', 'int');
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        $tahunMasuk = InputSanitizer::post('tahun_masuk', 'int');
        
        // Validate
        if (empty($nis) || empty($nama) || empty($jenisKelamin)) {
            $this->setFlash('error', 'NIS, nama, dan jenis kelamin wajib diisi');
            $this->redirect('students/edit/' . $id);
            return;
        }
        
        // Check jika NIS sudah ada (kecuali siswa yang sama)
        if ($this->studentModel->isNisExists($nis, $id)) {
            $this->setFlash('error', 'NIS sudah digunakan');
            $this->redirect('students/edit/' . $id);
            return;
        }
        
        // Validate jenis kelamin
        if (!in_array($jenisKelamin, ['L', 'P'])) {
            $this->setFlash('error', 'Jenis kelamin tidak valid');
            $this->redirect('students/edit/' . $id);
            return;
        }
        
        // Prepare data
        $studentData = [
            'nis' => $nis,
            'nisn' => $nisn ?: null,
            'nama' => $nama,
            'jenis_kelamin' => $jenisKelamin,
            'tempat_lahir' => $tempatLahir ?: null,
            'tanggal_lahir' => $tanggalLahir ?: null,
            'alamat' => $alamat ?: null,
            'nomor_hp' => $nomorHp ?: null,
            'nomor_hp_ortu' => $nomorHpOrtu ?: null,
            'email' => $email ?: null,
            'agama' => $agama ?: 'Islam',
            'kelas_id' => $kelasId ?: null,
            'status' => $status,
            'tahun_masuk' => $tahunMasuk ?: date('Y')
        ];
        
        // Update student
        $this->studentModel->update($id, $studentData);
        
        $this->setFlash('success', 'Siswa berhasil diupdate');
        $this->redirect('students');
    }
    
    /**
     * Delete - Hapus siswa
     */
    public function delete($id)
    {
        if (!$this->isPost()) {
            $this->redirect('students');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('students');
            return;
        }
        
        $student = $this->studentModel->find($id);
        if (!$student) {
            $this->setFlash('error', 'Siswa tidak ditemukan');
            $this->redirect('students');
            return;
        }
        
        // Delete student (cascade akan menghapus absensi dan nilai juga)
        $this->studentModel->delete($id);
        
        $this->setFlash('success', 'Siswa berhasil dihapus');
        $this->redirect('students');
    }
    
    /**
     * Import - Form import Excel
     */
    public function import()
    {
        // Get all classes
        $classes = $this->classModel->where(['status' => 'aktif']);
        
        $data = [
            'title' => 'Import Siswa dari Excel - SIAKAD',
            'page_title' => 'Import Siswa dari Excel',
            'page' => 'students',
            'user' => Auth::user(),
            'classes' => $classes,
            'error' => $this->getFlash('error'),
            'success' => $this->getFlash('success')
        ];
        
        $this->view->setLayout('default');
        $this->view('students/import', $data);
    }
    
    /**
     * Process Import - Proses import Excel
     */
    public function processImport()
    {
        if (!$this->isPost()) {
            $this->redirect('students/import');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('students/import');
            return;
        }
        
        // Check if file is uploaded
        if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('error', 'File tidak ditemukan atau error saat upload');
            $this->redirect('students/import');
            return;
        }
        
        $file = $_FILES['excel_file'];
        $uploadDir = ROOT . DS . 'public' . DS . 'uploads' . DS . 'temp' . DS;
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file type
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['csv', 'xls', 'xlsx'];
        
        if (!in_array($extension, $allowedExtensions)) {
            $this->setFlash('error', 'Format file tidak didukung. Gunakan CSV, XLS, atau XLSX');
            $this->redirect('students/import');
            return;
        }
        
        // Move uploaded file
        $filename = 'import_student_' . time() . '_' . uniqid() . '.' . $extension;
        $filePath = $uploadDir . $filename;
        
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            $this->setFlash('error', 'Gagal menyimpan file');
            $this->redirect('students/import');
            return;
        }
        
        try {
            // Read Excel file menggunakan ExcelReader
            $rows = ExcelReader::read($filePath, 0, 2); // Start from row 2 (skip header)
            
            // Get all classes for mapping
            $classes = $this->classModel->where(['status' => 'aktif']);
            $classMap = [];
            foreach ($classes as $class) {
                $classMap[strtolower($class['nama_kelas'])] = $class['id'];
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
                
                // Expected format: NIS, NISN, Nama, Jenis Kelamin, Tempat Lahir, Tanggal Lahir, Alamat, Nomor HP, Nomor HP Ortu, Email, Agama, Kelas, Status, Tahun Masuk
                // Extract data dari row (handle jika ada kurang kolom)
                $nis = isset($row[0]) ? trim($row[0]) : '';
                $nisn = isset($row[1]) ? trim($row[1]) : '';
                $nama = isset($row[2]) ? trim($row[2]) : '';
                $jenisKelamin = isset($row[3]) ? strtoupper(trim($row[3])) : 'L';
                $tempatLahir = isset($row[4]) ? trim($row[4]) : '';
                $tanggalLahir = isset($row[5]) ? trim($row[5]) : '';
                $alamat = isset($row[6]) ? trim($row[6]) : '';
                $nomorHp = isset($row[7]) ? trim($row[7]) : '';
                $nomorHpOrtu = isset($row[8]) ? trim($row[8]) : '';
                $email = isset($row[9]) ? trim($row[9]) : '';
                $agama = isset($row[10]) ? trim($row[10]) : 'Islam';
                $kelasNama = isset($row[11]) ? trim($row[11]) : '';
                $status = isset($row[12]) ? trim($row[12]) : 'aktif';
                $tahunMasuk = isset($row[13]) ? trim($row[13]) : date('Y');
                
                // Validate wajib: Nama, NISN, Kelas, Nomor HP Ortu
                if (empty($nama)) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Nama wajib diisi";
                    $errorCount++;
                    continue;
                }
                
                if (empty($nisn)) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": NISN wajib diisi";
                    $errorCount++;
                    continue;
                }
                
                if (empty($kelasNama)) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Kelas wajib diisi";
                    $errorCount++;
                    continue;
                }
                
                if (empty($nomorHpOrtu)) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Nomor HP Ortu wajib diisi";
                    $errorCount++;
                    continue;
                }
                
                // Generate NIS otomatis jika kosong
                if (empty($nis)) {
                    // Generate NIS berdasarkan tahun masuk + NISN (4 digit terakhir) atau random
                    $tahun = $tahunMasuk ?: date('Y');
                    $nisSuffix = !empty($nisn) ? substr($nisn, -4) : str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                    $nis = $tahun . $nisSuffix;
                    
                    // Pastikan NIS unik
                    $counter = 1;
                    $originalNis = $nis;
                    while ($this->studentModel->isNisExists($nis)) {
                        $nis = $originalNis . str_pad($counter, 2, '0', STR_PAD_LEFT);
                        $counter++;
                    }
                } else {
                    // Check if NIS already exists
                    if ($this->studentModel->isNisExists($nis)) {
                        $errors[] = "Baris " . ($rowIndex + 2) . ": NIS {$nis} sudah digunakan";
                        $errorCount++;
                        continue;
                    }
                }
                
                // Validate jenis kelamin (jika diisi)
                if (!empty($jenisKelamin) && !in_array($jenisKelamin, ['L', 'P'])) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Jenis kelamin harus L atau P";
                    $errorCount++;
                    continue;
                }
                
                // Set default jenis kelamin jika kosong
                if (empty($jenisKelamin)) {
                    $jenisKelamin = 'L';
                }
                
                // Map kelas dengan berbagai format
                $kelasId = null;
                if (!empty($kelasNama)) {
                    $kelasNamaOriginal = $kelasNama;
                    $kelasNama = trim($kelasNama);
                    $kelasNamaLower = strtolower($kelasNama);
                    
                    // 1. Try exact match (case insensitive)
                    if (isset($classMap[$kelasNamaLower])) {
                        $kelasId = $classMap[$kelasNamaLower];
                    } else {
                        // 2. Try normalized match (remove spaces, dashes, underscores)
                        $kelasNamaNormalized = strtolower(str_replace(['-', '_', ' ', '.'], '', $kelasNama));
                        foreach ($classMap as $className => $classId) {
                            $classNameNormalized = strtolower(str_replace(['-', '_', ' ', '.'], '', $className));
                            if ($kelasNamaNormalized === $classNameNormalized) {
                                $kelasId = $classId;
                                break;
                            }
                        }
                    }
                    
                    // 3. Try Roman numeral conversion (VII -> 7, VIII -> 8, IX -> 9)
                    if (!$kelasId) {
                        $romanToNumber = [
                            'vii' => '7', 'viii' => '8', 'ix' => '9',
                            'vi' => '6', 'v' => '5', 'iv' => '4', 'iii' => '3', 'ii' => '2', 'i' => '1'
                        ];
                        $kelasLower = strtolower($kelasNama);
                        foreach ($romanToNumber as $roman => $num) {
                            if (stripos($kelasLower, $roman) === 0) {
                                // Replace Roman numeral with number
                                $kelasWithNumber = str_ireplace($roman, $num, $kelasNama);
                                $kelasWithNumberLower = strtolower($kelasWithNumber);
                                
                                // Try to match with classes
                                foreach ($classMap as $className => $classId) {
                                    $classNameLower = strtolower($className);
                                    // Check if class name starts with the number
                                    if (preg_match('/^' . preg_quote($num, '/') . '[^0-9]/', $classNameLower) || 
                                        preg_match('/^' . preg_quote($num, '/') . '$/', $classNameLower)) {
                                        $kelasId = $classId;
                                        break 2;
                                    }
                                }
                            }
                        }
                    }
                    
                    // 4. Try partial number match
                    if (!$kelasId) {
                        // Extract first number from kelas name
                        if (preg_match('/(\d+)/', $kelasNama, $matches)) {
                            $kelasNumber = $matches[1];
                            foreach ($classMap as $className => $classId) {
                                if (preg_match('/^' . preg_quote($kelasNumber, '/') . '/i', $className)) {
                                    $kelasId = $classId;
                                    break;
                                }
                            }
                        }
                    }
                    
                    if (!$kelasId) {
                        $errors[] = "Baris " . ($rowIndex + 2) . ": Kelas '{$kelasNamaOriginal}' tidak ditemukan. Kelas yang tersedia: " . implode(', ', array_keys($classMap));
                        $errorCount++;
                        continue;
                    }
                }
                
                // Format tanggal lahir (support berbagai format)
                $tanggalLahirFormatted = null;
                if (!empty($tanggalLahir)) {
                    // Remove whitespace
                    $tanggalLahir = trim($tanggalLahir);
                    
                    // Try different date formats
                    $dateFormats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'd.m.Y'];
                    $date = false;
                    
                    foreach ($dateFormats as $format) {
                        $date = date_create_from_format($format, $tanggalLahir);
                        if ($date !== false) {
                            break;
                        }
                    }
                    
                    // If still not parsed, try generic date_create
                    if ($date === false) {
                        $date = date_create($tanggalLahir);
                    }
                    
                    if ($date !== false) {
                        $tanggalLahirFormatted = date_format($date, 'Y-m-d');
                    }
                }
                
                // Prepare data
                $studentData = [
                    'nis' => $nis,
                    'nisn' => $nisn ?: null,
                    'nama' => $nama,
                    'jenis_kelamin' => $jenisKelamin,
                    'tempat_lahir' => $tempatLahir ?: null,
                    'tanggal_lahir' => $tanggalLahirFormatted,
                    'alamat' => $alamat ?: null,
                    'nomor_hp' => $nomorHp ?: null,
                    'nomor_hp_ortu' => $nomorHpOrtu ?: null,
                    'email' => $email ?: null,
                    'agama' => $agama,
                    'kelas_id' => $kelasId,
                    'status' => $status,
                    'tahun_masuk' => $tahunMasuk ?: date('Y')
                ];
                
                // Create student
                $studentId = $this->studentModel->create($studentData);
                
                if (!$studentId) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Gagal membuat siswa";
                    $errorCount++;
                    continue;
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
        
        $this->redirect('students/import');
    }
    
    /**
     * Download Template - Download template Excel untuk import
     */
    public function downloadTemplate()
    {
        // Create CSV template
        $filename = 'template_import_siswa.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, [
            'NIS',
            'NISN',
            'Nama',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat',
            'Nomor HP',
            'Nomor HP Ortu',
            'Email',
            'Agama',
            'Kelas',
            'Status',
            'Tahun Masuk'
        ]);
        
        // Sample data
        fputcsv($output, [
            '', // NIS (opsional, akan auto-generate jika kosong)
            '0012345678', // NISN (wajib)
            'Ahmad Fauzi', // Nama (wajib)
            'L', // Jenis Kelamin (opsional, default: L)
            'Wangi-Wangi', // Tempat Lahir (opsional)
            '2010-01-15', // Tanggal Lahir (opsional)
            'Jl. Pendidikan No. 1', // Alamat (opsional)
            '081234567890', // Nomor HP (opsional)
            '081234567891', // Nomor HP Ortu (wajib)
            'ahmad@example.com', // Email (opsional)
            'Islam', // Agama (opsional, default: Islam)
            '7A', // Kelas (wajib)
            'aktif', // Status (opsional, default: aktif)
            '2024' // Tahun Masuk (opsional, default: tahun sekarang)
        ]);
        
        fclose($output);
        exit;
    }
}

