<?php
/**
 * Script untuk membuat akun Admin
 * Akses via browser: http://localhost/siakad/create_admin.php
 * Atau jalankan via CLI: php create_admin.php
 */

// Load configuration
if (!defined('ROOT')) {
    define('ROOT', dirname(__DIR__));
}
if (!defined('APP')) {
    define('APP', ROOT . DIRECTORY_SEPARATOR . 'App');
}
if (!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}
if (!defined('PUBLIC_PATH')) {
    define('PUBLIC_PATH', __DIR__);
}

// Load init untuk autoloader dan config
require_once APP . DS . 'init.php';

// Start session untuk helper functions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check jika sudah ada admin
function checkExistingAdmin() {
    $db = Database::getInstance();
    $query = "SELECT COUNT(*) as total FROM users WHERE jenis_user = 'admin'";
    $result = $db->fetch($query);
    return $result['total'] > 0;
}

// Create admin function
function createAdmin($username, $password, $nama, $email = '') {
    try {
        $db = Database::getInstance();
        
        // Check jika username sudah ada
        $checkUser = $db->fetch("SELECT id FROM users WHERE username = :username", ['username' => $username]);
        if ($checkUser) {
            return ['success' => false, 'message' => 'Username sudah digunakan'];
        }
        
        // Hash password
        $hashedPassword = Password::hash($password);
        
        // Insert user admin
        $query = "INSERT INTO users (username, password, nama, email, jenis_user, status) 
                  VALUES (:username, :password, :nama, :email, 'admin', 'aktif')";
        
        $db->query($query, [
            'username' => $username,
            'password' => $hashedPassword,
            'nama' => $nama,
            'email' => $email
        ]);
        
        $userId = $db->lastInsertId();
        
        // Get admin role ID
        $role = $db->fetch("SELECT id FROM roles WHERE nama_role = 'admin'");
        if (!$role) {
            return ['success' => false, 'message' => 'Role admin tidak ditemukan. Pastikan database sudah di-import dengan benar.'];
        }
        
        // Assign admin role
        $db->query("INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)", [
            'user_id' => $userId,
            'role_id' => $role['id']
        ]);
        
        return ['success' => true, 'message' => 'Admin berhasil dibuat!', 'user_id' => $userId];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
    }
}

// Handle form submission
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    
    // Validation
    if (empty($username) || empty($password) || empty($nama)) {
        $message = 'Username, Password, dan Nama wajib diisi!';
    } elseif ($password !== $confirmPassword) {
        $message = 'Password dan Konfirmasi Password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $message = 'Password minimal 6 karakter!';
    } else {
        $result = createAdmin($username, $password, $nama, $email);
        $message = $result['message'];
        $success = $result['success'];
    }
}

$hasAdmin = checkExistingAdmin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header bg-primary text-white text-center py-3">
            <h4 class="mb-0">
                <i class="bi bi-person-plus-fill me-2"></i>Buat Akun Admin
            </h4>
        </div>
        <div class="card-body p-4">
            <?php if ($hasAdmin && !$success): ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Peringatan!</strong> Sudah ada admin di database. 
                    Membuat admin baru akan menambahkan admin tambahan.
                </div>
            <?php endif; ?>
            
            <?php if ($message): ?>
                <div class="alert alert-<?= $success ? 'success' : 'danger' ?> alert-dismissible fade show">
                    <i class="bi bi-<?= $success ? 'check-circle' : 'exclamation-triangle' ?>-fill me-2"></i>
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle-fill me-2"></i>Informasi Login:</h6>
                    <ul class="mb-0">
                        <li><strong>Username:</strong> <?= htmlspecialchars($_POST['username']) ?></li>
                        <li><strong>Password:</strong> (password yang Anda masukkan)</li>
                        <li><strong>Jenis Login:</strong> Pilih "Admin (Username)" di halaman login</li>
                    </ul>
                    <hr>
                    <p class="mb-0">
                        <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Ke Halaman Login
                        </a>
                    </p>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">
                            <i class="bi bi-person-fill me-2"></i>Username <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="username" 
                            name="username" 
                            placeholder="Masukkan username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            required
                            autofocus
                        >
                        <small class="text-muted">Username untuk login sebagai admin</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            <i class="bi bi-person-badge-fill me-2"></i>Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="nama" 
                            name="nama" 
                            placeholder="Masukkan nama lengkap"
                            value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                            required
                        >
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope-fill me-2"></i>Email
                        </label>
                        <input 
                            type="email" 
                            class="form-control" 
                            id="email" 
                            name="email" 
                            placeholder="email@example.com"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        >
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock-fill me-2"></i>Password <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            placeholder="Minimal 6 karakter"
                            required
                            minlength="6"
                        >
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">
                            <i class="bi bi-lock-fill me-2"></i>Konfirmasi Password <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Ulangi password"
                            required
                            minlength="6"
                        >
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-person-plus-fill me-2"></i>Buat Admin
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password confirmation validation
        document.getElementById('confirm_password')?.addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password !== confirmPassword) {
                this.setCustomValidity('Password tidak cocok');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>

