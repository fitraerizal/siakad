<?php
/**
 * Rate Limiter Class
 * Menangani rate limiting untuk mencegah brute force
 */

class RateLimiter
{
    /**
     * Check login attempts
     * @param string $identifier Identifier (IP, email, etc)
     * @return array ['allowed' => bool, 'remaining' => int, 'reset_time' => int]
     */
    public static function checkAttempts($identifier)
    {
        $key = 'rate_limit_' . md5($identifier);
        $maxAttempts = config('security.max_login_attempts', 5);
        $lockoutTime = config('security.login_lockout_time', 900); // 15 menit
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'attempts' => 0,
                'first_attempt' => time(),
                'locked_until' => 0
            ];
        }
        
        $data = $_SESSION[$key];
        
        // Check jika masih dalam lockout period
        if ($data['locked_until'] > time()) {
            return [
                'allowed' => false,
                'remaining' => 0,
                'reset_time' => $data['locked_until'],
                'message' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . 
                           ceil(($data['locked_until'] - time()) / 60) . ' menit.'
            ];
        }
        
        // Reset jika sudah melewati lockout time
        if ($data['locked_until'] > 0 && time() > $data['locked_until']) {
            $data['attempts'] = 0;
            $data['first_attempt'] = time();
            $data['locked_until'] = 0;
        }
        
        $remaining = max(0, $maxAttempts - $data['attempts']);
        
        return [
            'allowed' => $data['attempts'] < $maxAttempts,
            'remaining' => $remaining,
            'reset_time' => $data['locked_until'],
            'attempts' => $data['attempts']
        ];
    }
    
    /**
     * Record failed attempt
     * @param string $identifier Identifier
     */
    public static function recordAttempt($identifier)
    {
        $key = 'rate_limit_' . md5($identifier);
        $maxAttempts = config('security.max_login_attempts', 5);
        $lockoutTime = config('security.login_lockout_time', 900);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'attempts' => 0,
                'first_attempt' => time(),
                'locked_until' => 0
            ];
        }
        
        $data = $_SESSION[$key];
        $data['attempts']++;
        
        // Lock jika mencapai max attempts
        if ($data['attempts'] >= $maxAttempts) {
            $data['locked_until'] = time() + $lockoutTime;
        }
        
        $_SESSION[$key] = $data;
    }
    
    /**
     * Clear attempts (setelah login berhasil)
     * @param string $identifier Identifier
     */
    public static function clearAttempts($identifier)
    {
        $key = 'rate_limit_' . md5($identifier);
        unset($_SESSION[$key]);
    }
    
    /**
     * Get remaining attempts
     * @param string $identifier Identifier
     * @return int
     */
    public static function getRemainingAttempts($identifier)
    {
        $result = self::checkAttempts($identifier);
        return $result['remaining'];
    }
    
    /**
     * Check rate limit untuk action tertentu
     * @param string $action Action name
     * @param int $maxAttempts Max attempts
     * @param int $timeWindow Time window dalam detik
     * @return bool
     */
    public static function checkRateLimit($action, $maxAttempts = 10, $timeWindow = 60)
    {
        $key = 'rate_limit_' . $action . '_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'count' => 0,
                'start_time' => time()
            ];
        }
        
        $data = $_SESSION[$key];
        
        // Reset jika sudah melewati time window
        if (time() - $data['start_time'] > $timeWindow) {
            $data['count'] = 0;
            $data['start_time'] = time();
        }
        
        if ($data['count'] >= $maxAttempts) {
            return false;
        }
        
        $data['count']++;
        $_SESSION[$key] = $data;
        
        return true;
    }
}

