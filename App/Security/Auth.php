<?php
/**
 * Authentication Class
 * Menangani authentication dan authorization
 */

class Auth
{
    /**
     * Check jika user sudah login
     * @return bool
     */
    public static function check()
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Get current user ID
     * @return int|null
     */
    public static function id()
    {
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * Get current user data
     * @return array|null
     */
    public static function user()
    {
        if (!self::check()) {
            return null;
        }
        
        return $_SESSION['user'] ?? null;
    }
    
    /**
     * Login user
     * @param int $userId User ID
     * @param array $userData User data
     * @param bool $remember Remember me
     * @return bool
     */
    public static function login($userId, $userData = [], $remember = false)
    {
        $_SESSION['user_id'] = $userId;
        $_SESSION['user'] = $userData;
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        if ($remember) {
            // Set remember me cookie
            $token = bin2hex(random_bytes(32));
            $expire = time() + (30 * 24 * 60 * 60); // 30 hari
            
            setcookie('remember_token', $token, $expire, '/', '', false, true);
            $_SESSION['remember_token'] = $token;
        }
        
        return true;
    }
    
    /**
     * Logout user
     * @return bool
     */
    public static function logout()
    {
        // Clear session
        unset($_SESSION['user_id']);
        unset($_SESSION['user']);
        unset($_SESSION['logged_in']);
        unset($_SESSION['login_time']);
        unset($_SESSION['remember_token']);
        
        // Clear remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }
        
        return true;
    }
    
    /**
     * Check jika user memiliki role tertentu
     * @param string|array $roles Role atau array of roles
     * @return bool
     */
    public static function hasRole($roles)
    {
        if (!self::check()) {
            return false;
        }
        
        // Support multiple roles (array)
        $userRoles = $_SESSION['user']['roles'] ?? [];
        
        // Jika user hanya punya single role (backward compatibility)
        if (empty($userRoles) && isset($_SESSION['user']['role'])) {
            $userRoles = [$_SESSION['user']['role']];
        }
        
        if (is_array($roles)) {
            // Check jika salah satu role user ada di dalam roles yang di-check
            return !empty(array_intersect($userRoles, $roles));
        }
        
        // Check single role
        return in_array($roles, $userRoles);
    }
    
    /**
     * Get all user roles
     * @return array
     */
    public static function roles()
    {
        if (!self::check()) {
            return [];
        }
        
        $userRoles = $_SESSION['user']['roles'] ?? [];
        
        // Backward compatibility
        if (empty($userRoles) && isset($_SESSION['user']['role'])) {
            return [$_SESSION['user']['role']];
        }
        
        return $userRoles;
    }
    
    /**
     * Check jika user memiliki semua roles yang di-specified
     * @param array $roles Array of roles
     * @return bool
     */
    public static function hasAllRoles($roles)
    {
        if (!self::check()) {
            return false;
        }
        
        $userRoles = self::roles();
        return empty(array_diff($roles, $userRoles));
    }
    
    /**
     * Check jika user memiliki permission tertentu
     * @param string|array $permissions Permission atau array of permissions
     * @return bool
     */
    public static function hasPermission($permissions)
    {
        if (!self::check()) {
            return false;
        }
        
        $userPermissions = $_SESSION['user']['permissions'] ?? [];
        
        if (is_array($permissions)) {
            return !empty(array_intersect($permissions, $userPermissions));
        }
        
        return in_array($permissions, $userPermissions);
    }
    
    /**
     * Require authentication
     * Redirect ke login jika belum login
     * @param string $redirectUrl Redirect URL
     */
    public static function requireAuth($redirectUrl = '/login')
    {
        if (!self::check()) {
            redirect($redirectUrl);
        }
    }
    
    /**
     * Require role
     * Redirect jika tidak memiliki role
     * @param string|array $roles Required roles
     * @param string $redirectUrl Redirect URL
     */
    public static function requireRole($roles, $redirectUrl = '/')
    {
        self::requireAuth();
        
        if (!self::hasRole($roles)) {
            redirect($redirectUrl);
        }
    }
    
    /**
     * Require permission
     * Redirect jika tidak memiliki permission
     * @param string|array $permissions Required permissions
     * @param string $redirectUrl Redirect URL
     */
    public static function requirePermission($permissions, $redirectUrl = '/')
    {
        self::requireAuth();
        
        if (!self::hasPermission($permissions)) {
            redirect($redirectUrl);
        }
    }
    
    /**
     * Get login time
     * @return int|null
     */
    public static function loginTime()
    {
        return $_SESSION['login_time'] ?? null;
    }
    
    /**
     * Check session timeout
     * @param int $timeout Timeout dalam detik
     * @return bool
     */
    public static function checkTimeout($timeout = null)
    {
        if (!self::check()) {
            return false;
        }
        
        if ($timeout === null) {
            $timeout = config('session.lifetime', 7200);
        }
        
        $loginTime = self::loginTime();
        if ($loginTime && (time() - $loginTime) > $timeout) {
            self::logout();
            return false;
        }
        
        return true;
    }
}

