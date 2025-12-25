<?php
/**
 * Session Configuration
 */

return [
    // Session name
    'name' => 'SIAKAD_SESSION',
    
    // Session lifetime (dalam detik)
    'lifetime' => 7200, // 2 jam
    
    // Session path
    'path' => '/',
    
    // Session domain
    'domain' => '',
    
    // Secure (HTTPS only)
    'secure' => false,
    
    // HttpOnly (prevent JavaScript access)
    'httponly' => true,
    
    // SameSite cookie attribute
    'samesite' => 'Lax',
    
    // Session storage (files, database, redis, etc)
    'driver' => 'files',
    
    // Session save path (untuk file driver)
    'save_path' => ROOT . DS . 'storage' . DS . 'sessions',
    
    // Garbage collection probability (1/100)
    'gc_probability' => 1,
    'gc_divisor' => 100,
    
    // Session cookie lifetime (0 = until browser closes)
    'cookie_lifetime' => 0,
];

