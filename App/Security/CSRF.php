<?php
/**
 * CSRF Protection Class
 * Menangani CSRF token generation dan validation
 */

class CSRF
{
    /**
     * Generate CSRF token
     * @return string
     */
    public static function generateToken()
    {
        if (!isset($_SESSION['csrf_token']) || 
            !isset($_SESSION['csrf_token_time']) ||
            (time() - $_SESSION['csrf_token_time']) > config('security.csrf_token_lifetime', 3600)) {
            
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
        
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Get current CSRF token
     * @return string|null
     */
    public static function getToken()
    {
        return $_SESSION['csrf_token'] ?? null;
    }
    
    /**
     * Validate CSRF token
     * @param string|null $token Token to validate
     * @return bool
     */
    public static function validate($token = null)
    {
        if (!config('security.csrf_protection', true)) {
            return true;
        }
        
        if ($token === null) {
            $token = $_POST[config('security.csrf_token_name', 'csrf_token')] ?? 
                     $_GET[config('security.csrf_token_name', 'csrf_token')] ?? '';
        }
        
        if (empty($token) || !isset($_SESSION['csrf_token'])) {
            return false;
        }
        
        // Check token lifetime
        if (isset($_SESSION['csrf_token_time'])) {
            $lifetime = config('security.csrf_token_lifetime', 3600);
            if ((time() - $_SESSION['csrf_token_time']) > $lifetime) {
                self::regenerateToken();
                return false;
            }
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Regenerate CSRF token
     * @return string
     */
    public static function regenerateToken()
    {
        unset($_SESSION['csrf_token']);
        unset($_SESSION['csrf_token_time']);
        return self::generateToken();
    }
    
    /**
     * Get CSRF token field HTML
     * @return string
     */
    public static function field()
    {
        $token = self::generateToken();
        $name = config('security.csrf_token_name', 'csrf_token');
        return '<input type="hidden" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($token) . '">';
    }
    
    /**
     * Get CSRF token meta tag
     * @return string
     */
    public static function meta()
    {
        $token = self::generateToken();
        $name = config('security.csrf_token_name', 'csrf_token');
        return '<meta name="' . htmlspecialchars($name) . '" content="' . htmlspecialchars($token) . '">';
    }
}

