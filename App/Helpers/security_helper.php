<?php
/**
 * Security Helper Functions
 */

if (!function_exists('hash_password')) {
    /**
     * Hash password
     * @param string $password Password
     * @return string
     */
    function hash_password($password)
    {
        $algorithm = config('security.hash_algorithm', PASSWORD_BCRYPT);
        $options = config('security.hash_options', ['cost' => 12]);
        
        return password_hash($password, $algorithm, $options);
    }
}

if (!function_exists('verify_password')) {
    /**
     * Verify password
     * @param string $password Password
     * @param string $hash Hash
     * @return bool
     */
    function verify_password($password, $hash)
    {
        return password_verify($password, $hash);
    }
}

if (!function_exists('encrypt')) {
    /**
     * Encrypt string
     * @param string $data Data
     * @return string
     */
    function encrypt($data)
    {
        $key = config('security.encryption_key', 'default-key');
        $method = 'AES-256-CBC';
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($method));
        $encrypted = openssl_encrypt($data, $method, $key, 0, $iv);
        return base64_encode($encrypted . '::' . $iv);
    }
}

if (!function_exists('decrypt')) {
    /**
     * Decrypt string
     * @param string $data Encrypted data
     * @return string|false
     */
    function decrypt($data)
    {
        $key = config('security.encryption_key', 'default-key');
        $method = 'AES-256-CBC';
        list($encrypted, $iv) = explode('::', base64_decode($data), 2);
        return openssl_decrypt($encrypted, $method, $key, 0, $iv);
    }
}

if (!function_exists('sanitize_input')) {
    /**
     * Sanitize input
     * @param mixed $input Input
     * @return mixed
     */
    function sanitize_input($input)
    {
        if (is_array($input)) {
            return array_map('sanitize_input', $input);
        }
        
        // Strip tags jika XSS protection enabled
        if (config('security.xss_protection', true)) {
            $method = config('security.xss_filter_method', 'htmlspecialchars');
            if ($method === 'htmlspecialchars') {
                return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
            } elseif ($method === 'strip_tags') {
                return strip_tags($input);
            }
        }
        
        return $input;
    }
}

if (!function_exists('validate_csrf')) {
    /**
     * Validate CSRF token
     * @param string $token Token
     * @return bool
     */
    function validate_csrf($token = null)
    {
        if (!config('security.csrf_protection', true)) {
            return true;
        }
        
        if ($token === null) {
            $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
        }
        
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('generate_token')) {
    /**
     * Generate random token
     * @param int $length Length
     * @return string
     */
    function generate_token($length = 32)
    {
        return bin2hex(random_bytes($length));
    }
}

if (!function_exists('is_ajax')) {
    /**
     * Check jika request adalah AJAX
     * @return bool
     */
    function is_ajax()
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}

if (!function_exists('is_post')) {
    /**
     * Check jika request adalah POST
     * @return bool
     */
    function is_post()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}

if (!function_exists('is_get')) {
    /**
     * Check jika request adalah GET
     * @return bool
     */
    function is_get()
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
}

