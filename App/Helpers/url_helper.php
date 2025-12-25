<?php
/**
 * URL Helper Functions
 */

if (!function_exists('url')) {
    /**
     * Generate URL
     * @param string $path URL path
     * @param array $params Query parameters
     * @return string
     */
    function url($path = '', $params = [])
    {
        $url = base_url($path);
        
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        
        return $url;
    }
}

if (!function_exists('current_url')) {
    /**
     * Get current URL
     * @param bool $includeQuery Include query string
     * @return string
     */
    function current_url($includeQuery = true)
    {
        $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
               '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        
        if (!$includeQuery) {
            $url = strtok($url, '?');
        }
        
        return $url;
    }
}

if (!function_exists('previous_url')) {
    /**
     * Get previous URL
     * @return string|null
     */
    function previous_url()
    {
        return isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : null;
    }
}

if (!function_exists('route')) {
    /**
     * Generate route URL
     * @param string $name Route name
     * @param array $params Route parameters
     * @return string
     */
    function route($name, $params = [])
    {
        // Implementasi routing bisa ditambahkan sesuai kebutuhan
        return base_url($name);
    }
}

if (!function_exists('secure_url')) {
    /**
     * Generate secure URL (HTTPS)
     * @param string $path URL path
     * @return string
     */
    function secure_url($path = '')
    {
        $baseUrl = defined('BASE_URL') ? BASE_URL : '';
        $baseUrl = str_replace('http://', 'https://', $baseUrl);
        $path = ltrim($path, '/');
        return $baseUrl . ($path ? '/' . $path : '');
    }
}

