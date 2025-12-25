<?php
/**
 * Password Class
 * Menangani password hashing dan validation
 */

class Password
{
    /**
     * Hash password
     * @param string $password Password
     * @return string
     */
    public static function hash($password)
    {
        $algorithm = config('security.hash_algorithm', PASSWORD_BCRYPT);
        $options = config('security.hash_options', ['cost' => 12]);
        
        return password_hash($password, $algorithm, $options);
    }
    
    /**
     * Verify password
     * @param string $password Password
     * @param string $hash Hash
     * @return bool
     */
    public static function verify($password, $hash)
    {
        return password_verify($password, $hash);
    }
    
    /**
     * Check jika password perlu di-rehash
     * @param string $hash Hash
     * @return bool
     */
    public static function needsRehash($hash)
    {
        $algorithm = config('security.hash_algorithm', PASSWORD_BCRYPT);
        $options = config('security.hash_options', ['cost' => 12]);
        
        return password_needs_rehash($hash, $algorithm, $options);
    }
    
    /**
     * Validate password strength
     * @param string $password Password
     * @return array ['valid' => bool, 'errors' => array]
     */
    public static function validateStrength($password)
    {
        $errors = [];
        $config = config('security', []);
        
        // Check minimum length
        $minLength = $config['password_min_length'] ?? 8;
        if (strlen($password) < $minLength) {
            $errors[] = "Password minimal {$minLength} karakter";
        }
        
        // Check uppercase
        if ($config['password_require_uppercase'] ?? true) {
            if (!preg_match('/[A-Z]/', $password)) {
                $errors[] = "Password harus mengandung huruf besar";
            }
        }
        
        // Check lowercase
        if ($config['password_require_lowercase'] ?? true) {
            if (!preg_match('/[a-z]/', $password)) {
                $errors[] = "Password harus mengandung huruf kecil";
            }
        }
        
        // Check number
        if ($config['password_require_number'] ?? true) {
            if (!preg_match('/[0-9]/', $password)) {
                $errors[] = "Password harus mengandung angka";
            }
        }
        
        // Check special character
        if ($config['password_require_special'] ?? false) {
            if (!preg_match('/[^A-Za-z0-9]/', $password)) {
                $errors[] = "Password harus mengandung karakter khusus";
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Generate random password
     * @param int $length Length
     * @param bool $includeSpecial Include special characters
     * @return string
     */
    public static function generate($length = 12, $includeSpecial = true)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        
        if ($includeSpecial) {
            $chars .= '!@#$%^&*()_+-=[]{}|;:,.<>?';
        }
        
        $password = '';
        $max = strlen($chars) - 1;
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $max)];
        }
        
        return $password;
    }
}

