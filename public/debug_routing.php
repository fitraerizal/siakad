<?php
/**
 * Debug Routing - Hapus file ini setelah debugging selesai
 */

echo "<h2>Debug Routing Information</h2>";
echo "<pre>";

echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "\n";
echo "DOCUMENT_ROOT: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "\n";
echo "HTTP_HOST: " . ($_SERVER['HTTP_HOST'] ?? 'N/A') . "\n";
echo "\n";

// Simulasi routing
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];

// Hapus query string
$requestUri = strtok($requestUri, '?');

echo "After removing query string:\n";
echo "requestUri: $requestUri\n";
echo "scriptName: $scriptName\n";
echo "\n";

// Hapus base path
$basePath = str_replace('\\', '/', dirname($scriptName));
echo "basePath (dirname of scriptName): $basePath\n";

if ($basePath !== '/' && $basePath !== '\\') {
    if (strpos($requestUri, $basePath) === 0) {
        $requestUri = substr($requestUri, strlen($basePath));
        echo "After removing basePath: $requestUri\n";
    } else {
        echo "basePath NOT found at start of requestUri\n";
    }
}

echo "\n";
echo "Final requestUri: $requestUri\n";

// Parse
$requestUriNormalized = trim($requestUri, '/');
$requestParts = $requestUriNormalized ? explode('/', $requestUriNormalized) : [];

echo "requestParts: " . print_r($requestParts, true) . "\n";

// Get app folder name
define('ROOT', dirname(__DIR__));
$appFolderName = strtolower(basename(ROOT));
echo "appFolderName: $appFolderName\n";

// Get valid controllers
define('APP', ROOT . DIRECTORY_SEPARATOR . 'App');
$controllerFiles = glob(APP . DIRECTORY_SEPARATOR . 'Controllers' . DIRECTORY_SEPARATOR . '*Controller.php');
$validControllers = [];
foreach ($controllerFiles as $file) {
    $controllerName = basename($file, 'Controller.php');
    $validControllers[] = strtolower($controllerName);
}
echo "validControllers: " . print_r($validControllers, true) . "\n";

$firstPart = !empty($requestParts[0]) ? strtolower($requestParts[0]) : '';
echo "firstPart: $firstPart\n";

if (!empty($firstPart)) {
    if (($firstPart === $appFolderName || $firstPart === 'public')) {
        echo "Skipping first part (folder name)\n";
        $requestParts = array_slice($requestParts, 1);
        if (!empty($requestParts[0]) && strtolower($requestParts[0]) === 'public') {
            $requestParts = array_slice($requestParts, 1);
            echo "Skipping 'public' as well\n";
        }
        echo "After skipping: " . print_r($requestParts, true) . "\n";
    }
}

// Final controller name
$controllerName = !empty($requestParts[0]) ? ucfirst(strtolower($requestParts[0])) . 'Controller' : 'HomeController';
echo "\n";
echo "Final controllerName: $controllerName\n";
echo "Final method: " . (!empty($requestParts[1]) ? $requestParts[1] : 'index') . "\n";

echo "</pre>";

