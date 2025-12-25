<?php
/**
 * Roles Controller
 * Menangani CRUD roles
 */

class RolesController extends Controller
{
    private $roleModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication dan admin role
        Auth::requireAuth();
        Auth::requireRole('admin');
        
        $this->roleModel = $this->model('Role');
    }
    
    /**
     * Index - List semua roles
     */
    public function index()
    {
        $search = $_GET['search'] ?? '';
        
        // Get all roles dengan jumlah users
        $roles = $this->roleModel->getAllWithUserCount();
        
        // Filter by search
        if ($search) {
            $roles = array_filter($roles, function($role) use ($search) {
                return stripos($role['nama_role'], $search) !== false ||
                       stripos($role['deskripsi'] ?? '', $search) !== false;
            });
        }
        
        $data = [
            'title' => 'Manajemen Role - SIAKAD',
            'page_title' => 'Manajemen Role',
            'page' => 'roles',
            'user' => Auth::user(),
            'roles' => $roles,
            'search' => $search,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('roles/index', $data);
    }
    
    /**
     * Create - Form tambah role
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Role - SIAKAD',
            'page_title' => 'Tambah Role Baru',
            'page' => 'roles',
            'user' => Auth::user(),
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('roles/create', $data);
    }
    
    /**
     * Store - Simpan role baru
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('roles');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('roles/create');
            return;
        }
        
        // Get input
        $namaRole = InputSanitizer::post('nama_role', 'string');
        $deskripsi = InputSanitizer::post('deskripsi', 'string');
        
        // Validate
        $validator = new Validator([
            'nama_role' => $namaRole,
            'deskripsi' => $deskripsi
        ]);
        
        $validator->setRules([
            'nama_role' => 'required|min:3',
            'deskripsi' => 'required|min:5'
        ]);
        
        if (!$validator->validate()) {
            $this->setFlash('error', $validator->firstError());
            $this->redirect('roles/create');
            return;
        }
        
        // Check jika nama role sudah ada
        if ($this->roleModel->findByNama($namaRole)) {
            $this->setFlash('error', 'Nama role sudah digunakan');
            $this->redirect('roles/create');
            return;
        }
        
        // Prepare data
        $roleData = [
            'nama_role' => $namaRole,
            'deskripsi' => $deskripsi
        ];
        
        // Create role
        $roleId = $this->roleModel->create($roleData);
        
        if (!$roleId) {
            $this->setFlash('error', 'Gagal membuat role');
            $this->redirect('roles/create');
            return;
        }
        
        $this->setFlash('success', 'Role berhasil dibuat');
        $this->redirect('roles');
    }
    
    /**
     * Edit - Form edit role
     */
    public function edit($id)
    {
        $role = $this->roleModel->find($id);
        
        if (!$role) {
            $this->setFlash('error', 'Role tidak ditemukan');
            $this->redirect('roles');
            return;
        }
        
        // Get users dengan role ini
        $users = $this->roleModel->getUsers($id);
        
        $data = [
            'title' => 'Edit Role - SIAKAD',
            'page_title' => 'Edit Role',
            'page' => 'roles',
            'user' => Auth::user(),
            'role' => $role,
            'users' => $users,
            'error' => $this->getFlash('error')
        ];
        
        $this->view->setLayout('default');
        $this->view('roles/edit', $data);
    }
    
    /**
     * Update - Update role
     */
    public function update($id)
    {
        if (!$this->isPost()) {
            $this->redirect('roles');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('roles/edit/' . $id);
            return;
        }
        
        $role = $this->roleModel->find($id);
        if (!$role) {
            $this->setFlash('error', 'Role tidak ditemukan');
            $this->redirect('roles');
            return;
        }
        
        // Get input
        $namaRole = InputSanitizer::post('nama_role', 'string');
        $deskripsi = InputSanitizer::post('deskripsi', 'string');
        
        // Validate
        $validator = new Validator([
            'nama_role' => $namaRole,
            'deskripsi' => $deskripsi
        ]);
        
        $validator->setRules([
            'nama_role' => 'required|min:3',
            'deskripsi' => 'required|min:5'
        ]);
        
        if (!$validator->validate()) {
            $this->setFlash('error', $validator->firstError());
            $this->redirect('roles/edit/' . $id);
            return;
        }
        
        // Check jika nama role sudah ada (kecuali role yang sama)
        $existingRole = $this->roleModel->findByNama($namaRole);
        if ($existingRole && $existingRole['id'] != $id) {
            $this->setFlash('error', 'Nama role sudah digunakan');
            $this->redirect('roles/edit/' . $id);
            return;
        }
        
        // Prepare data
        $roleData = [
            'nama_role' => $namaRole,
            'deskripsi' => $deskripsi
        ];
        
        // Update role
        $this->roleModel->update($id, $roleData);
        
        $this->setFlash('success', 'Role berhasil diupdate');
        $this->redirect('roles');
    }
    
    /**
     * Delete - Hapus role
     */
    public function delete($id)
    {
        if (!$this->isPost()) {
            $this->redirect('roles');
            return;
        }
        
        // Validate CSRF
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('roles');
            return;
        }
        
        $role = $this->roleModel->find($id);
        if (!$role) {
            $this->setFlash('error', 'Role tidak ditemukan');
            $this->redirect('roles');
            return;
        }
        
        // Check jika role digunakan
        if ($this->roleModel->isUsed($id)) {
            $this->setFlash('error', 'Role tidak dapat dihapus karena masih digunakan oleh user');
            $this->redirect('roles');
            return;
        }
        
        // Delete role
        $this->roleModel->delete($id);
        
        $this->setFlash('success', 'Role berhasil dihapus');
        $this->redirect('roles');
    }
}

