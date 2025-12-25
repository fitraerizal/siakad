<?php
/**
 * Path Configuration
 * Konfigurasi path untuk berbagai direktori aplikasi
 */

return [
    // Base paths
    'root' => ROOT,
    'app' => APP,
    'public' => defined('PUBLIC_PATH') ? PUBLIC_PATH : (ROOT . DS . 'public'),
    
    // Storage paths
    'storage' => ROOT . DS . 'storage',
    'logs' => ROOT . DS . 'storage' . DS . 'logs',
    'cache' => ROOT . DS . 'storage' . DS . 'cache',
    'sessions' => ROOT . DS . 'storage' . DS . 'sessions',
    'uploads' => ROOT . DS . 'public' . DS . 'uploads',
    
    // Application paths
    'controllers' => APP . DS . 'Controllers',
    'models' => APP . DS . 'Models',
    'views' => APP . DS . 'Views',
    'helpers' => APP . DS . 'Helpers',
    'core' => APP . DS . 'Core',
    'config' => APP . DS . 'Config',
    
    // View paths
    'layouts' => APP . DS . 'Views' . DS . 'layouts',
    'partials' => APP . DS . 'Views' . DS . 'partials',
    'errors' => APP . DS . 'Views' . DS . 'errors',
    
    // Public paths
    'css' => PUBLIC_PATH . DS . 'css',
    'js' => PUBLIC_PATH . DS . 'js',
    'images' => PUBLIC_PATH . DS . 'img',
    'assets' => PUBLIC_PATH . DS . 'assets',
];

