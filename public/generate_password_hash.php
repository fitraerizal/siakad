<?php
/**
 * Script untuk generate password hash
 * Usage: php generate_password_hash.php
 * Atau akses via browser: http://localhost/siakad/generate_password_hash.php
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

$password = '';
$hash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if ($password) {
        $hash = Password::hash($password);
    }
}

// CLI mode
if (php_sapi_name() === 'cli') {
    if ($argc > 1) {
        $password = $argv[1];
        $hash = Password::hash($password);
        echo "Password: $password\n";
        echo "Hash: $hash\n";
        exit(0);
    } else {
        echo "Usage: php generate_password_hash.php <password>\n";
        echo "Example: php generate_password_hash.php admin123\n";
        exit(1);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Password Hash - SIAKAD</title>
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
            max-width: 600px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header bg-info text-white text-center py-3">
            <h5 class="mb-0">
                <i class="bi bi-key-fill me-2"></i>Generate Password Hash
            </h5>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock-fill me-2"></i>Password
                    </label>
                    <input 
                        type="text" 
                        class="form-control form-control-lg" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password"
                        value="<?= htmlspecialchars($password) ?>"
                        required
                        autofocus
                    >
                </div>
                
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-arrow-repeat me-2"></i>Generate Hash
                    </button>
                </div>
            </form>
            
            <?php if ($hash): ?>
                <div class="alert alert-success">
                    <h6><i class="bi bi-check-circle-fill me-2"></i>Password Hash:</h6>
                    <div class="input-group">
                        <input 
                            type="text" 
                            class="form-control" 
                            value="<?= htmlspecialchars($hash) ?>" 
                            id="hashOutput"
                            readonly
                        >
                        <button 
                            class="btn btn-outline-secondary" 
                            type="button" 
                            onclick="copyHash()"
                            title="Copy to clipboard"
                        >
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        Copy hash ini untuk digunakan di SQL query
                    </small>
                </div>
            <?php endif; ?>
            
            <div class="alert alert-info">
                <h6><i class="bi bi-info-circle-fill me-2"></i>Cara Menggunakan:</h6>
                <ol class="mb-0">
                    <li>Masukkan password yang ingin di-hash</li>
                    <li>Klik "Generate Hash"</li>
                    <li>Copy hash yang dihasilkan</li>
                    <li>Gunakan hash tersebut di SQL query untuk membuat admin</li>
                </ol>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyHash() {
            const hashInput = document.getElementById('hashOutput');
            hashInput.select();
            hashInput.setSelectionRange(0, 99999); // For mobile devices
            document.execCommand('copy');
            
            // Show feedback
            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check"></i>';
            btn.classList.add('btn-success');
            btn.classList.remove('btn-outline-secondary');
            
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-secondary');
            }, 2000);
        }
    </script>
</body>
</html>

