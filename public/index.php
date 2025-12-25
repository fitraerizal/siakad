<?php
/**
 * Front Controller
 * Entry point untuk aplikasi SIAKAD
 */

// Definisikan konstanta path
define('ROOT', dirname(__DIR__));
define('APP', ROOT . DIRECTORY_SEPARATOR . 'App');
define('PUBLIC_PATH', __DIR__);

// Definisikan environment
define('ENVIRONMENT', 'development'); // development atau production

// Error reporting berdasarkan environment
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Load init file
require_once APP . DIRECTORY_SEPARATOR . 'init.php';

