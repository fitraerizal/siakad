<?php
/**
 * Users Controller
 * Menangani CRUD user
 */

class UsersController extends Controller
{
    private $userModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan admin role
        Auth::requireAuth();
        Auth::requireRole('admin');
        
        $this->userModel = $this->model('User');
    }
    
    /**
     * Index - List semua users
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        $jenisUser = $_GET['jenis_user'] ?? '';
        $status = $_GET['status'] ?? '';
        
        // Build conditions
        $conditions = [];
        if ($jenisUser) {
            $conditions['jenis_user'] = $jenisUser;
        }
        if ($status) {
            $conditions['status'] = $status;
        }
        
        // Get all users
        $users = $this->userModel->getAllWithRoles($conditions);
        
        // Filter by search
        if ($search) {
            $users = array_filter($users, function($user) use ($search) {
                return stripos($user['nama'], $search) !== false ||
                       stripos($user['username'] ?? '', $search) !== false ||
                       stripos($user['nomor_hp'] ?? '', $search) !== false ||
                       stripos($user['email'] ?? '', $search) !== false;
            });
        }
        
        $data = [
            'title' => 'Manajemen User - SIAKAD',
            'page_title' => 'Manajemen User',
            'page' => 'users',
            'user' => Auth::user(),
            'users' => $users,
            'search' => $search,
            'jenis_user' => $jenisUser,
            'status' => $status,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('users/index', $data);
    }
    
    /**
     * Create - Form tambah user
     */
    public function create()
    {
        $roles = $this->userModel->getAllRoles();
        
        $data = [
            'title' => 'Tambah User - SIAKAD',
            'page_title' => 'Tambah User Baru',
            'page' => 'users',
            'user' => Auth::user(),
            'roles' => $roles,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('users/create', $data);
    }
    
    /**
     * Store - Simpan user baru
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('users');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('users/create');
            return;
        }
        
        // Get input
        $jenisUser = InputSanitizer::post('jenis_user', 'string');
        $username = InputSanitizer::post('username', 'string');
        $nomorHp = InputSanitizer::post('nomor_hp', 'string');
        $nama = InputSanitizer::post('nama', 'string');
        $email = InputSanitizer::post('email', 'string');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        $roleIds = $_POST['roles'] ?? [];
        
        // Validate
        $validator = new Validator([
            'jenis_user' => $jenisUser,
            'nama' => $nama,
            'password' => $password
        ]);
        
        $validator->setRules([
            'jenis_user' => 'required',
            'nama' => 'required|min:3',
            'password' => 'required|min:6'
        ]);
        
        // Manual validate jenis_user
        if (!in_array($jenisUser, ['admin', 'guru', 'kepala_sekolah', 'staf'])) {
            $this->setFlash('error', 'Jenis user tidak valid');
            $this->redirect('users/create');
            return;
        }
        
        // Validate berdasarkan jenis user
        if ($jenisUser === 'admin') {
            if (empty($username)) {
                $this->setFlash('error', 'Username wajib diisi untuk admin');
                $this->redirect('users/create');
                return;
            }
            
            // Check username unique
            if ($this->userModel->findByUsername($username)) {
                $this->setFlash('error', 'Username sudah digunakan');
                $this->redirect('users/create');
                return;
            }
        } else {
            if (empty($nomorHp)) {
                $this->setFlash('error', 'Nomor HP wajib diisi untuk user');
                $this->redirect('users/create');
                return;
            }
            
            // Check nomor HP unique (cek di username dan nomor_hp)
            // Karena nomor HP akan menjadi username, cek keduanya
            if ($this->userModel->findByUsername($nomorHp) || $this->userModel->findByNomorHp($nomorHp)) {
                $this->setFlash('error', 'Nomor HP sudah digunakan');
                $this->redirect('users/create');
                return;
            }
        }
        
        // Validate password
        if ($password !== $confirmPassword) {
            $this->setFlash('error', 'Password dan konfirmasi password tidak cocok');
            $this->redirect('users/create');
            return;
        }
        
        // Validate password strength
        $passwordCheck = Password::validateStrength($password);
        if (!$passwordCheck['valid']) {
            $this->setFlash('error', implode(', ', $passwordCheck['errors']));
            $this->redirect('users/create');
            return;
        }
        
        // Prepare data
        $userData = [
            'jenis_user' => $jenisUser,
            'nama' => $nama,
            'email' => $email ?: null,
            'password' => Password::hash($password),
            'status' => $status
        ];
        
        if ($jenisUser === 'admin') {
            $userData['username'] = $username;
            $userData['nomor_hp'] = null;
        } else {
            // Untuk user non-admin, nomor HP menjadi username
            $userData['username'] = $nomorHp;
            $userData['nomor_hp'] = $nomorHp;
        }
        
        // Create user
        $userId = $this->userModel->create($userData);
        
        if (!$userId) {
            $this->setFlash('error', 'Gagal membuat user');
            $this->redirect('users/create');
            return;
        }
        
        // Assign roles
        if (!empty($roleIds)) {
            $this->userModel->updateRoles($userId, $roleIds);
        }
        
        $this->setFlash('success', 'User berhasil dibuat');
        $this->redirect('users');
    }
    
    /**
     * Edit - Form edit user
     */
    public function edit($id)
    {
        $user = $this->userModel->getUserWithRoles($id);
        
        if (!$user) {
            $this->setFlash('error', 'User tidak ditemukan');
            $this->redirect('users');
            return;
        }
        
        $roles = $this->userModel->getAllRoles();
        $userRoleIds = [];
        
        // Get user role IDs
        if (!empty($user['roles'])) {
            $db = Database::getInstance();
            $roleNames = "'" . implode("','", $user['roles']) . "'";
            $userRoles = $db->fetchAll("SELECT id FROM roles WHERE nama_role IN ({$roleNames})");
            $userRoleIds = array_column($userRoles, 'id');
        }
        
        $data = [
            'title' => 'Edit User - SIAKAD',
            'page_title' => 'Edit User',
            'page' => 'users',
            'user' => Auth::user(),
            'editUser' => $user,
            'roles' => $roles,
            'userRoleIds' => $userRoleIds,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('users/edit', $data);
    }
    
    /**
     * Update - Update user
     */
    public function update($id)
    {
        if (!$this->isPost()) {
            $this->redirect('users');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('users/edit/' . $id);
            return;
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->setFlash('error', 'User tidak ditemukan');
            $this->redirect('users');
            return;
        }
        
        // Get input
        $jenisUser = InputSanitizer::post('jenis_user', 'string');
        $username = InputSanitizer::post('username', 'string');
        $nomorHp = InputSanitizer::post('nomor_hp', 'string');
        $nama = InputSanitizer::post('nama', 'string');
        $email = InputSanitizer::post('email', 'string');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $status = InputSanitizer::post('status', 'string') ?? 'aktif';
        $roleIds = $_POST['roles'] ?? [];
        
        // Validate
        $validator = new Validator([
            'jenis_user' => $jenisUser,
            'nama' => $nama
        ]);
        
        $validator->setRules([
            'jenis_user' => 'required',
            'nama' => 'required|min:3'
        ]);
        
        // Manual validate jenis_user
        if (!in_array($jenisUser, ['admin', 'guru', 'kepala_sekolah', 'staf'])) {
            $this->setFlash('error', 'Jenis user tidak valid');
            $this->redirect('users/edit/' . $id);
            return;
        }
        
        // Validate berdasarkan jenis user
        if ($jenisUser === 'admin') {
            if (empty($username)) {
                $this->setFlash('error', 'Username wajib diisi untuk admin');
                $this->redirect('users/edit/' . $id);
                return;
            }
            
            // Check username unique (kecuali user yang sama)
            $existingUser = $this->userModel->findByUsername($username);
            if ($existingUser && $existingUser['id'] != $id) {
                $this->setFlash('error', 'Username sudah digunakan');
                $this->redirect('users/edit/' . $id);
                return;
            }
        } else {
            if (empty($nomorHp)) {
                $this->setFlash('error', 'Nomor HP wajib diisi untuk user');
                $this->redirect('users/edit/' . $id);
                return;
            }
            
            // Check nomor HP unique (kecuali user yang sama)
            // Karena nomor HP akan menjadi username, cek keduanya
            $existingUser = $this->userModel->findByUsername($nomorHp);
            if (!$existingUser) {
                $existingUser = $this->userModel->findByNomorHp($nomorHp);
            }
            if ($existingUser && $existingUser['id'] != $id) {
                $this->setFlash('error', 'Nomor HP sudah digunakan');
                $this->redirect('users/edit/' . $id);
                return;
            }
        }
        
        // Prepare data
        $userData = [
            'jenis_user' => $jenisUser,
            'nama' => $nama,
            'email' => $email ?: null,
            'status' => $status
        ];
        
        if ($jenisUser === 'admin') {
            $userData['username'] = $username;
            $userData['nomor_hp'] = null;
        } else {
            // Untuk user non-admin, nomor HP menjadi username
            $userData['username'] = $nomorHp;
            $userData['nomor_hp'] = $nomorHp;
        }
        
        // Update password jika diisi
        if (!empty($password)) {
            if ($password !== $confirmPassword) {
                $this->setFlash('error', 'Password dan konfirmasi password tidak cocok');
                $this->redirect('users/edit/' . $id);
                return;
            }
            
            $passwordCheck = Password::validateStrength($password);
            if (!$passwordCheck['valid']) {
                $this->setFlash('error', implode(', ', $passwordCheck['errors']));
                $this->redirect('users/edit/' . $id);
                return;
            }
            
            $userData['password'] = Password::hash($password);
        }
        
        // Update user
        $this->userModel->update($id, $userData);
        
        // Update roles
        $this->userModel->updateRoles($id, $roleIds);
        
        $this->setFlash('success', 'User berhasil diupdate');
        $this->redirect('users');
    }
    
    /**
     * Delete - Hapus user
     */
    public function delete($id)
    {
        if (!$this->isPost()) {
            $this->redirect('users');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('users');
            return;
        }
        
        // Prevent delete self
        if ($id == Auth::id()) {
            $this->setFlash('error', 'Tidak dapat menghapus akun sendiri');
            $this->redirect('users');
            return;
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->setFlash('error', 'User tidak ditemukan');
            $this->redirect('users');
            return;
        }
        
        // Delete user (cascade akan menghapus user_roles juga)
        $this->userModel->delete($id);
        
        $this->setFlash('success', 'User berhasil dihapus');
        $this->redirect('users');
    }
}

