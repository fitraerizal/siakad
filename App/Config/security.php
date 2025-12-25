<?php
/**
 * Security Configuration
 */

return [
    // Encryption key (gunakan random string yang kuat)
    // Generate dengan: bin2hex(random_bytes(32))
    'encryption_key' => 'your-secret-encryption-key-change-this-in-production',
    
    // Hash algorithm untuk password
    'hash_algorithm' => PASSWORD_BCRYPT,
    'hash_options' => [
        'cost' => 12,
    ],
    
    // CSRF Protection
    'csrf_protection' => true,
    'csrf_token_name' => 'csrf_token',
    'csrf_token_lifetime' => 3600, // 1 jam
    
    // XSS Protection
    'xss_protection' => true,
    'xss_filter_method' => 'htmlspecialchars', // htmlspecialchars atau strip_tags
    
    // Allowed file upload types
    'allowed_upload_types' => [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'],
        'archive' => ['zip', 'rar', '7z'],
    ],
    
    // Max upload size (dalam bytes)
    'max_upload_size' => 5242880, // 5MB
    
    // Upload path
    'upload_path' => ROOT . DS . 'public' . DS . 'uploads',
    
    // Password requirements
    'password_min_length' => 8,
    'password_require_uppercase' => true,
    'password_require_lowercase' => true,
    'password_require_number' => true,
    'password_require_special' => false,
    
    // Login attempts
    'max_login_attempts' => 5,
    'login_lockout_time' => 900, // 15 menit (dalam detik)
    
    // Token expiration
    'token_expiration' => 3600, // 1 jam
];

