<?php
/**
 * Profile Controller
 * Menangani profil user
 */

class ProfileController extends Controller
{
    private $userModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication
        if (!Auth::check()) {
            $this->redirect('login');
            return;
        }
        
        $this->userModel = $this->model('User');
    }
    
    /**
     * Tampilkan profil user
     */
    public function index()
    {
        $user = Auth::user();
        $userRoles = Auth::roles();
        
        // Get user dengan roles
        $userData = $this->userModel->find($user['id']);
        if (!$userData) {
            $this->setFlash('error', 'User tidak ditemukan');
            $this->redirect('dashboard');
            return;
        }
        
        $data = [
            'title' => 'Profil Saya',
            'page_title' => 'Profil Saya',
            'page' => 'profile',
            'user' => $userData,
            'userRoles' => $userRoles,
        ];
        
        $this->view->setLayout('default');
        $this->view('profile/index', $data);
    }
    
    /**
     * Form edit profil
     */
    public function edit()
    {
        $user = Auth::user();
        $userData = $this->userModel->find($user['id']);
        
        if (!$userData) {
            $this->setFlash('error', 'User tidak ditemukan');
            $this->redirect('profile');
            return;
        }
        
        $data = [
            'title' => 'Edit Profil',
            'page_title' => 'Edit Profil',
            'page' => 'profile',
            'user' => $userData,
        ];
        
        $this->view->setLayout('default');
        $this->view('profile/edit', $data);
    }
    
    /**
     * Update profil
     */
    public function update()
    {
        if (!$this->isPost()) {
            $this->redirect('profile');
            return;
        }
        
        // CSRF protection
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('profile/edit');
            return;
        }
        
        $user = Auth::user();
        $userData = $this->userModel->find($user['id']);
        
        if (!$userData) {
            $this->setFlash('error', 'User tidak ditemukan');
            $this->redirect('profile');
            return;
        }
        
        // Sanitize input
        $nama = InputSanitizer::sanitize($_POST['nama'] ?? '');
        $email = InputSanitizer::sanitize($_POST['email'] ?? '');
        $nomor_hp = InputSanitizer::sanitize($_POST['nomor_hp'] ?? '');
        
        // Validation
        $errors = [];
        
        if (empty($nama)) {
            $errors[] = 'Nama wajib diisi';
        }
        
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email tidak valid';
        }
        
        // Validasi nomor HP jika bukan admin
        if ($userData['jenis_user'] !== 'admin') {
            if (empty($nomor_hp)) {
                $errors[] = 'Nomor HP wajib diisi';
            } elseif (!preg_match('/^[0-9]{10,13}$/', $nomor_hp)) {
                $errors[] = 'Nomor HP tidak valid (10-13 digit)';
            } else {
                // Cek duplikasi nomor HP (kecuali user sendiri)
                $existingUser = $this->userModel->findByNomorHp($nomor_hp);
                if ($existingUser && $existingUser['id'] != $user['id']) {
                    $errors[] = 'Nomor HP sudah digunakan oleh user lain';
                }
            }
        }
        
        // Validasi email jika diisi
        if (!empty($email)) {
            $existingUser = $this->userModel->findBy(['email' => $email]);
            if ($existingUser && $existingUser['id'] != $user['id']) {
                $errors[] = 'Email sudah digunakan oleh user lain';
            }
        }
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('profile/edit');
            return;
        }
        
        // Prepare update data
        $updateData = [
            'nama' => $nama,
            'email' => $email ?: null,
        ];
        
        // Update nomor HP hanya jika bukan admin
        if ($userData['jenis_user'] !== 'admin') {
            $updateData['nomor_hp'] = $nomor_hp;
        }
        
        // Update user
        $updated = $this->userModel->update($user['id'], $updateData);
        
        if ($updated) {
            // Update session data
            $updatedUser = $this->userModel->find($user['id']);
            $_SESSION['user'] = $updatedUser;
            
            $this->setFlash('success', 'Profil berhasil diupdate');
            $this->redirect('profile');
        } else {
            $this->setFlash('error', 'Gagal update profil');
            $this->redirect('profile/edit');
        }
    }
    
    /**
     * Form ganti password
     */
    public function changePassword()
    {
        $user = Auth::user();
        
        $data = [
            'title' => 'Ganti Password',
            'page_title' => 'Ganti Password',
            'page' => 'profile',
            'user' => $user,
        ];
        
        $this->view->setLayout('default');
        $this->view('profile/change_password', $data);
    }
    
    /**
     * Update password
     */
    public function updatePassword()
    {
        if (!$this->isPost()) {
            $this->redirect('profile');
            return;
        }
        
        // CSRF protection
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('profile/changePassword');
            return;
        }
        
        $user = Auth::user();
        $userData = $this->userModel->find($user['id']);
        
        if (!$userData) {
            $this->setFlash('error', 'User tidak ditemukan');
            $this->redirect('profile');
            return;
        }
        
        // Sanitize input
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validation
        $errors = [];
        
        if (empty($currentPassword)) {
            $errors[] = 'Password lama wajib diisi';
        }
        
        if (empty($newPassword)) {
            $errors[] = 'Password baru wajib diisi';
        } elseif (strlen($newPassword) < 6) {
            $errors[] = 'Password baru minimal 6 karakter';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Konfirmasi password tidak cocok';
        }
        
        // Verify current password
        if (!empty($currentPassword) && !Password::verify($currentPassword, $userData['password'])) {
            $errors[] = 'Password lama tidak benar';
        }
        
        // Check jika password baru sama dengan password lama
        if (!empty($newPassword) && Password::verify($newPassword, $userData['password'])) {
            $errors[] = 'Password baru harus berbeda dengan password lama';
        }
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('profile/changePassword');
            return;
        }
        
        // Hash new password
        $hashedPassword = Password::hash($newPassword);
        
        // Update password
        $updated = $this->userModel->update($user['id'], [
            'password' => $hashedPassword
        ]);
        
        if ($updated) {
            $this->setFlash('success', 'Password berhasil diubah');
            $this->redirect('profile');
        } else {
            $this->setFlash('error', 'Gagal mengubah password');
            $this->redirect('profile/changePassword');
        }
    }
}

