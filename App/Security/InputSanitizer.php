<?php
/**
 * Input Sanitizer Class
 * Menangani sanitization input
 */

class InputSanitizer
{
    /**
     * Sanitize input
     * @param mixed $input Input data
     * @param string $type Input type
     * @return mixed
     */
    public static function sanitize($input, $type = 'string')
    {
        if (is_array($input)) {
            return array_map(function($item) use ($type) {
                return self::sanitize($item, $type);
            }, $input);
        }
        
        switch ($type) {
            case 'string':
                return self::sanitizeString($input);
                
            case 'int':
            case 'integer':
                return self::sanitizeInt($input);
                
            case 'float':
                return self::sanitizeFloat($input);
                
            case 'email':
                return self::sanitizeEmail($input);
                
            case 'url':
                return self::sanitizeUrl($input);
                
            case 'html':
                return self::sanitizeHtml($input);
                
            default:
                return self::sanitizeString($input);
        }
    }
    
    /**
     * Sanitize string
     * @param string $input Input
     * @return string
     */
    public static function sanitizeString($input)
    {
        // Trim whitespace
        $input = trim($input);
        
        // XSS protection
        if (config('security.xss_protection', true)) {
            $method = config('security.xss_filter_method', 'htmlspecialchars');
            if ($method === 'htmlspecialchars') {
                $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            } elseif ($method === 'strip_tags') {
                $input = strip_tags($input);
            }
        }
        
        return $input;
    }
    
    /**
     * Sanitize integer
     * @param mixed $input Input
     * @return int
     */
    public static function sanitizeInt($input)
    {
        return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
    }
    
    /**
     * Sanitize float
     * @param mixed $input Input
     * @return float
     */
    public static function sanitizeFloat($input)
    {
        return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }
    
    /**
     * Sanitize email
     * @param string $input Input
     * @return string
     */
    public static function sanitizeEmail($input)
    {
        return filter_var($input, FILTER_SANITIZE_EMAIL);
    }
    
    /**
     * Sanitize URL
     * @param string $input Input
     * @return string
     */
    public static function sanitizeUrl($input)
    {
        return filter_var($input, FILTER_SANITIZE_URL);
    }
    
    /**
     * Sanitize HTML (allow safe tags)
     * @param string $input Input
     * @param array $allowedTags Allowed tags
     * @return string
     */
    public static function sanitizeHtml($input, $allowedTags = [])
    {
        if (empty($allowedTags)) {
            $allowedTags = '<p><br><strong><em><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6>';
        } else {
            $allowedTags = '<' . implode('><', $allowedTags) . '>';
        }
        
        return strip_tags($input, $allowedTags);
    }
    
    /**
     * Get sanitized POST data
     * @param string|null $key Key (null untuk semua)
     * @param string $type Input type
     * @return mixed
     */
    public static function post($key = null, $type = 'string')
    {
        if ($key === null) {
            return self::sanitize($_POST, $type);
        }
        
        $value = $_POST[$key] ?? null;
        return $value !== null ? self::sanitize($value, $type) : null;
    }
    
    /**
     * Get sanitized GET data
     * @param string|null $key Key (null untuk semua)
     * @param string $type Input type
     * @return mixed
     */
    public static function get($key = null, $type = 'string')
    {
        if ($key === null) {
            return self::sanitize($_GET, $type);
        }
        
        $value = $_GET[$key] ?? null;
        return $value !== null ? self::sanitize($value, $type) : null;
    }
    
    /**
     * Get sanitized REQUEST data
     * @param string|null $key Key (null untuk semua)
     * @param string $type Input type
     * @return mixed
     */
    public static function request($key = null, $type = 'string')
    {
        if ($key === null) {
            return self::sanitize($_REQUEST, $type);
        }
        
        $value = $_REQUEST[$key] ?? null;
        return $value !== null ? self::sanitize($value, $type) : null;
    }
}

