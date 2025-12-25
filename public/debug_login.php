<?php
/**
 * Debug Script untuk Login Admin
 * Akses via browser: http://localhost/siakad/debug_login.php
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

// Load init
require_once APP . DS . 'init.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = Database::getInstance();
$errors = [];
$info = [];

// Check database connection
try {
    $db->getConnection();
    $info[] = "✓ Database connection: OK";
} catch (Exception $e) {
    $errors[] = "✗ Database connection: " . $e->getMessage();
}

// Check if users table exists
try {
    $result = $db->query("SHOW TABLES LIKE 'users'");
    if ($result->rowCount() > 0) {
        $info[] = "✓ Table 'users' exists";
    } else {
        $errors[] = "✗ Table 'users' tidak ditemukan";
    }
} catch (Exception $e) {
    $errors[] = "✗ Error checking users table: " . $e->getMessage();
}

// Check if roles table exists
try {
    $result = $db->query("SHOW TABLES LIKE 'roles'");
    if ($result->rowCount() > 0) {
        $info[] = "✓ Table 'roles' exists";
    } else {
        $errors[] = "✗ Table 'roles' tidak ditemukan";
    }
} catch (Exception $e) {
    $errors[] = "✗ Error checking roles table: " . $e->getMessage();
}

// Check admin users
try {
    $admins = $db->fetchAll("SELECT id, username, nama, jenis_user, status FROM users WHERE jenis_user = 'admin'");
    if (count($admins) > 0) {
        $info[] = "✓ Ditemukan " . count($admins) . " admin user(s)";
        foreach ($admins as $admin) {
            $info[] = "  - ID: {$admin['id']}, Username: {$admin['username']}, Nama: {$admin['nama']}, Status: {$admin['status']}";
        }
    } else {
        $errors[] = "✗ Tidak ada admin user di database";
    }
} catch (Exception $e) {
    $errors[] = "✗ Error checking admin users: " . $e->getMessage();
}

// Check admin roles
try {
    $adminRole = $db->fetch("SELECT id, nama_role FROM roles WHERE nama_role = 'admin'");
    if ($adminRole) {
        $info[] = "✓ Role 'admin' ditemukan (ID: {$adminRole['id']})";
        
        // Check if admin users have admin role
        if (count($admins) > 0) {
            foreach ($admins as $admin) {
                $userRole = $db->fetch("SELECT ur.id FROM user_roles ur WHERE ur.user_id = :user_id AND ur.role_id = :role_id", [
                    'user_id' => $admin['id'],
                    'role_id' => $adminRole['id']
                ]);
                if ($userRole) {
                    $info[] = "  ✓ Admin '{$admin['username']}' memiliki role admin";
                } else {
                    $errors[] = "  ✗ Admin '{$admin['username']}' TIDAK memiliki role admin";
                }
            }
        }
    } else {
        $errors[] = "✗ Role 'admin' tidak ditemukan di database";
    }
} catch (Exception $e) {
    $errors[] = "✗ Error checking admin roles: " . $e->getMessage();
}

// Test password verification
if (isset($_POST['test_password'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username && $password) {
        try {
            $user = $db->fetch("SELECT id, username, password, jenis_user, status FROM users WHERE username = :username", [
                'username' => $username
            ]);
            
            if ($user) {
                if ($user['jenis_user'] === 'admin') {
                    $info[] = "✓ User ditemukan: {$user['username']}";
                    $info[] = "  - Jenis User: {$user['jenis_user']}";
                    $info[] = "  - Status: {$user['status']}";
                    
                    // Test password
                    if (Password::verify($password, $user['password'])) {
                        $info[] = "✓ Password VERIFIED - Login seharusnya berhasil!";
                    } else {
                        $errors[] = "✗ Password TIDAK COCOK - Password salah atau hash tidak valid";
                        $info[] = "  - Password hash di database: " . substr($user['password'], 0, 20) . "...";
                    }
                } else {
                    $errors[] = "✗ User '{$username}' bukan admin (jenis_user: {$user['jenis_user']})";
                }
            } else {
                $errors[] = "✗ User dengan username '{$username}' tidak ditemukan";
            }
        } catch (Exception $e) {
            $errors[] = "✗ Error testing password: " . $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Login - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        .card {
            margin-bottom: 20px;
        }
        .info-item {
            padding: 5px 0;
            font-family: monospace;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-bug-fill me-2"></i>Debug Login Admin
                        </h4>
                    </div>
                    <div class="card-body">
                        <h5 class="mb-3">Status Sistem</h5>
                        
                        <?php if (!empty($info)): ?>
                            <div class="alert alert-success">
                                <h6><i class="bi bi-check-circle-fill me-2"></i>Informasi:</h6>
                                <?php foreach ($info as $item): ?>
                                    <div class="info-item"><?= htmlspecialchars($item) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <h6><i class="bi bi-exclamation-triangle-fill me-2"></i>Masalah Ditemukan:</h6>
                                <?php foreach ($errors as $error): ?>
                                    <div class="info-item"><?= htmlspecialchars($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (empty($errors) && !empty($info)): ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <strong>Semua check berhasil!</strong> Jika masih tidak bisa login, coba test password di bawah.
                            </div>
                        <?php endif; ?>
                        
                        <hr>
                        
                        <h5 class="mb-3">Test Password</h5>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="username" class="form-label">Username Admin</label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           placeholder="Masukkan username" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" 
                                           placeholder="Masukkan password" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="submit" name="test_password" class="btn btn-primary w-100">
                                        <i class="bi bi-key-fill me-2"></i>Test Password
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <hr>
                        
                        <h5 class="mb-3">Quick Fix</h5>
                        <div class="alert alert-warning">
                            <h6>Jika admin belum ada atau tidak memiliki role:</h6>
                            <ol>
                                <li>Buka <a href="<?= base_url('create_admin.php') ?>" target="_blank">create_admin.php</a> untuk membuat admin baru</li>
                                <li>Atau jalankan SQL berikut di phpMyAdmin:</li>
                            </ol>
                            <pre class="bg-dark text-light p-3 rounded mt-2" style="font-size: 0.85em;">-- Pastikan ganti password_hash dengan hash yang benar
-- Gunakan generate_password_hash.php untuk generate hash

INSERT INTO `users` (`username`, `password`, `nama`, `email`, `jenis_user`, `status`) 
VALUES ('admin', 'password_hash_disini', 'Administrator', 'admin@siakad.local', 'admin', 'aktif');

INSERT INTO `user_roles` (`user_id`, `role_id`) 
VALUES (LAST_INSERT_ID(), (SELECT id FROM roles WHERE nama_role = 'admin' LIMIT 1));</pre>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="<?= base_url('login') ?>" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Ke Halaman Login
                            </a>
                            <a href="<?= base_url('create_admin.php') ?>" class="btn btn-success">
                                <i class="bi bi-person-plus-fill me-2"></i>Buat Admin Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

