<?php
/**
 * XSS Protection Class
 * Menangani XSS filtering dan sanitization
 */

class XSS
{
    /**
     * Filter string untuk mencegah XSS
     * @param string $string String yang akan di-filter
     * @param string $method Filter method
     * @return string
     */
    public static function filter($string, $method = null)
    {
        if (!config('security.xss_protection', true)) {
            return $string;
        }
        
        if ($method === null) {
            $method = config('security.xss_filter_method', 'htmlspecialchars');
        }
        
        if ($method === 'htmlspecialchars') {
            return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        } elseif ($method === 'strip_tags') {
            return strip_tags($string);
        } elseif ($method === 'htmlentities') {
            return htmlentities($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        
        return $string;
    }
    
    /**
     * Filter array secara recursive
     * @param array $data Data array
     * @param string $method Filter method
     * @return array
     */
    public static function filterArray($data, $method = null)
    {
        if (!is_array($data)) {
            return self::filter($data, $method);
        }
        
        $filtered = [];
        foreach ($data as $key => $value) {
            $filtered[$key] = is_array($value) ? self::filterArray($value, $method) : self::filter($value, $method);
        }
        
        return $filtered;
    }
    
    /**
     * Clean input dari XSS
     * @param mixed $input Input data
     * @return mixed
     */
    public static function clean($input)
    {
        if (is_array($input)) {
            return self::filterArray($input);
        }
        
        return self::filter($input);
    }
    
    /**
     * Sanitize untuk output HTML (allow some tags)
     * @param string $string String
     * @param array $allowedTags Allowed HTML tags
     * @return string
     */
    public static function sanitize($string, $allowedTags = [])
    {
        if (empty($allowedTags)) {
            // Default allowed tags
            $allowedTags = '<p><br><strong><em><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6>';
        } else {
            $allowedTags = '<' . implode('><', $allowedTags) . '>';
        }
        
        return strip_tags($string, $allowedTags);
    }
    
    /**
     * Remove all HTML tags
     * @param string $string String
     * @return string
     */
    public static function strip($string)
    {
        return strip_tags($string);
    }
    
    /**
     * Escape untuk JavaScript
     * @param string $string String
     * @return string
     */
    public static function escapeJS($string)
    {
        return json_encode($string, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }
    
    /**
     * Escape untuk URL
     * @param string $string String
     * @return string
     */
    public static function escapeURL($string)
    {
        return urlencode($string);
    }
}

