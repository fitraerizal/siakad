<?php
/**
 * Application Initialization
 * File ini menangani autoloading, routing, dan bootstrap aplikasi
 */

// Definisikan konstanta tambahan
if (!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}

// Hitung BASE_URL dengan benar
// Pertama, coba load config untuk cek base_url
$configPath = APP . DS . 'Config' . DS . 'app.php';
$configBaseUrl = null;

if (file_exists($configPath)) {
    $appConfig = require $configPath;
    if (isset($appConfig['base_url']) && !empty($appConfig['base_url'])) {
        $configBaseUrl = $appConfig['base_url'];
    }
}

// Hitung script path (hilangkan /public jika ada)
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
// Jika script path adalah /public, hilangkan /public
if (strpos($scriptPath, '/public') !== false || strpos($scriptPath, '\\public') !== false) {
    $scriptPath = str_replace(['/public', '\\public'], '', $scriptPath);
}
// Normalisasi path
$scriptPath = str_replace('\\', '/', $scriptPath);
$scriptPath = rtrim($scriptPath, '/');

// Jika ada base_url di config, gunakan itu
if ($configBaseUrl) {
    // Jika base_url sudah lengkap (ada http:// atau https://), gunakan langsung
    if (preg_match('/^https?:\/\//', $configBaseUrl)) {
        $baseUrl = rtrim($configBaseUrl, '/');
        // Jika base_url tidak mengandung path, tambahkan script path jika perlu
        if (!empty($scriptPath) && strpos($baseUrl, $scriptPath) === false) {
            // Cek apakah base_url sudah berakhir dengan path yang sama
            $urlPath = parse_url($baseUrl, PHP_URL_PATH);
            if (empty($urlPath) || $urlPath === '/') {
                $baseUrl .= $scriptPath;
            }
        }
    } else {
        // Jika hanya IP atau domain, tambahkan protocol dan path
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $baseUrl = $protocol . '://' . $configBaseUrl . ($scriptPath ? $scriptPath : '');
    }
} else {
    // Jika tidak ada di config, gunakan auto-detect
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . '://' . $host . ($scriptPath ? $scriptPath : '');
}

define('BASE_URL', rtrim($baseUrl, '/'));

// Autoloader sederhana
spl_autoload_register(function ($class) {
    // Konversi namespace ke path
    $class = str_replace('\\', DS, $class);
    
    // Cari file di berbagai direktori
    $paths = [
        APP . DS . 'Core' . DS . $class . '.php',
        APP . DS . 'Controllers' . DS . $class . '.php',
        APP . DS . 'Models' . DS . $class . '.php',
        APP . DS . 'Helpers' . DS . $class . '.php',
        APP . DS . 'Security' . DS . $class . '.php',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Set timezone (harus dilakukan sebelum load config)
date_default_timezone_set('Asia/Jakarta');

// Load PhpSpreadsheet autoloader jika tersedia
// Cek di beberapa lokasi yang mungkin
$possiblePaths = [
    ROOT . DS . 'plugins' . DS . 'vendor' . DS . 'autoload.php',
    ROOT . DS . 'library' . DS . 'vendor' . DS . 'autoload.php',
    ROOT . DS . 'vendor' . DS . 'autoload.php',
];

foreach ($possiblePaths as $autoloadPath) {
    if (file_exists($autoloadPath)) {
        require_once $autoloadPath;
        break;
    }
}

// Load Config terlebih dahulu
Config::load();

// Set timezone dari config (override default jika ada)
$appConfig = Config::get('app');
if (!empty($appConfig['timezone'])) {
    date_default_timezone_set($appConfig['timezone']);
}

// Try to load timezone from database (after Database class is loaded)
// This will be done after all core classes are loaded
// For now, timezone will be set from database when Config::getPresensiConfig() is called

// Load helper functions jika ada
$helpersPath = APP . DS . 'Helpers';
if (is_dir($helpersPath)) {
    $helpers = glob($helpersPath . DS . '*.php');
    foreach ($helpers as $helper) {
        require_once $helper;
    }
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Routing sederhana
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];

// Hapus query string
$requestUri = strtok($requestUri, '?');

// Hapus base path jika ada
$basePath = str_replace('\\', '/', dirname($scriptName));
if ($basePath !== '/' && $basePath !== '\\') {
    // Jika basePath ada di requestUri, hapus
    if (strpos($requestUri, $basePath) === 0) {
        $requestUri = substr($requestUri, strlen($basePath));
    }
}

// Handle case dimana URL tidak mengandung /public (akses langsung dari root)
// Contoh: /siakad/login (bukan /siakad/public/login)
$requestUriNormalized = trim($requestUri, '/');
$requestParts = $requestUriNormalized ? explode('/', $requestUriNormalized) : [];

// Dapatkan nama folder aplikasi dari ROOT
$appFolderName = strtolower(basename(ROOT)); // Akan menghasilkan 'siakad'

// List controller yang valid (dari file controller yang ada)
$controllerFiles = glob(APP . DS . 'Controllers' . DS . '*Controller.php');
$validControllers = [];
foreach ($controllerFiles as $file) {
    $controllerName = basename($file, 'Controller.php');
    $validControllers[] = strtolower($controllerName);
}

// Handle berbagai skenario URL:
// 1. /siakad/login (akses tanpa /public, basePath mungkin /siakad/public)
// 2. /siakad/public/login (akses dengan /public, basePath mungkin /siakad/public)
// 3. /login (akses langsung, basePath mungkin /siakad/public)

$firstPart = !empty($requestParts[0]) ? strtolower($requestParts[0]) : '';

// Jika bagian pertama adalah nama folder aplikasi atau 'public', skip
// Tapi hanya jika bagian tersebut BUKAN controller yang valid
if (!empty($firstPart)) {
    // Cek jika bagian pertama adalah folder aplikasi atau 'public'
    if (($firstPart === $appFolderName || $firstPart === 'public')) {
        // Skip bagian pertama
        $requestParts = array_slice($requestParts, 1);
        // Jika setelah skip masih ada 'public', skip juga
        if (!empty($requestParts[0]) && strtolower($requestParts[0]) === 'public') {
            $requestParts = array_slice($requestParts, 1);
        }
        $requestUriNormalized = implode('/', $requestParts);
    }
}

// Check jika request adalah file PHP yang ada di public folder
if (!empty($requestUriNormalized)) {
    $publicPath = PUBLIC_PATH . DS . str_replace('/', DS, $requestUriNormalized);
    // Check dengan dan tanpa .php extension
    if (file_exists($publicPath) && is_file($publicPath)) {
        require_once $publicPath;
        exit;
    }
    // Try with .php extension
    if (substr($publicPath, -4) !== '.php') {
        $publicPathWithPhp = $publicPath . '.php';
        if (file_exists($publicPathWithPhp) && is_file($publicPathWithPhp)) {
            require_once $publicPathWithPhp;
            exit;
        }
    }
}

// Parse URL untuk routing
$uriParts = $requestParts; // Gunakan requestParts yang sudah di-normalize

// Skip file-file tool yang bukan controller
$skipFiles = ['create_admin.php', 'debug_login.php', 'generate_password_hash.php', 'database_structure.sql', 'database_migration.sql'];
$firstPart = !empty($uriParts[0]) ? $uriParts[0] : '';

// Jika request adalah file tool, jangan proses sebagai controller
if (in_array($firstPart, $skipFiles) || in_array($firstPart . '.php', $skipFiles)) {
    // File tool, coba serve dari public folder
    $toolFile = PUBLIC_PATH . DS . $firstPart;
    if (file_exists($toolFile)) {
        require_once $toolFile;
        exit;
    }
    http_response_code(404);
    die("File tidak ditemukan");
}

// Default controller dan method
$controllerName = !empty($uriParts[0]) ? ucfirst(strtolower($uriParts[0])) . 'Controller' : 'HomeController';
$method = !empty($uriParts[1]) ? $uriParts[1] : 'index';
$params = array_slice($uriParts, 2);

// Load controller
$controllerFile = APP . DS . 'Controllers' . DS . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        
        if (method_exists($controller, $method)) {
            call_user_func_array([$controller, $method], $params);
        } else {
            // Method tidak ditemukan
            http_response_code(404);
            die("Method {$method} tidak ditemukan di {$controllerName}");
        }
    } else {
        // Class tidak ditemukan
        http_response_code(404);
        die("Controller {$controllerName} tidak ditemukan");
    }
} else {
    // Controller tidak ditemukan
    http_response_code(404);
    die("File controller {$controllerName} tidak ditemukan");
}

