<?php
/**
 * String Helper Functions
 */

if (!function_exists('str_slug')) {
    /**
     * Convert string ke slug
     * @param string $string String
     * @param string $separator Separator
     * @return string
     */
    function str_slug($string, $separator = '-')
    {
        // Convert ke lowercase
        $string = mb_strtolower($string, 'UTF-8');
        
        // Replace karakter khusus
        $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
        
        // Replace spasi dengan separator
        $string = preg_replace('/[\s-]+/', $separator, $string);
        
        // Trim separator dari awal dan akhir
        $string = trim($string, $separator);
        
        return $string;
    }
}

if (!function_exists('str_limit')) {
    /**
     * Limit string length
     * @param string $string String
     * @param int $limit Limit
     * @param string $end End string
     * @return string
     */
    function str_limit($string, $limit = 100, $end = '...')
    {
        if (mb_strlen($string) <= $limit) {
            return $string;
        }
        
        return mb_substr($string, 0, $limit) . $end;
    }
}

if (!function_exists('str_words')) {
    /**
     * Limit words
     * @param string $string String
     * @param int $words Number of words
     * @param string $end End string
     * @return string
     */
    function str_words($string, $words = 100, $end = '...')
    {
        $wordArray = explode(' ', $string);
        
        if (count($wordArray) <= $words) {
            return $string;
        }
        
        return implode(' ', array_slice($wordArray, 0, $words)) . $end;
    }
}

if (!function_exists('str_random')) {
    /**
     * Generate random string
     * @param int $length Length
     * @return string
     */
    function str_random($length = 16)
    {
        return bin2hex(random_bytes($length / 2));
    }
}

if (!function_exists('str_contains')) {
    /**
     * Check jika string mengandung substring
     * @param string $haystack String
     * @param string $needle Substring
     * @return bool
     */
    function str_contains($haystack, $needle)
    {
        return strpos($haystack, $needle) !== false;
    }
}

if (!function_exists('str_starts_with')) {
    /**
     * Check jika string dimulai dengan substring
     * @param string $haystack String
     * @param string $needle Substring
     * @return bool
     */
    function str_starts_with($haystack, $needle)
    {
        return strpos($haystack, $needle) === 0;
    }
}

if (!function_exists('str_ends_with')) {
    /**
     * Check jika string diakhiri dengan substring
     * @param string $haystack String
     * @param string $needle Substring
     * @return bool
     */
    function str_ends_with($haystack, $needle)
    {
        $length = strlen($needle);
        return $length === 0 || substr($haystack, -$length) === $needle;
    }
}

if (!function_exists('camel_case')) {
    /**
     * Convert string ke camelCase
     * @param string $string String
     * @return string
     */
    function camel_case($string)
    {
        $string = str_replace(['-', '_'], ' ', $string);
        $string = ucwords($string);
        $string = str_replace(' ', '', $string);
        return lcfirst($string);
    }
}

if (!function_exists('snake_case')) {
    /**
     * Convert string ke snake_case
     * @param string $string String
     * @return string
     */
    function snake_case($string)
    {
        $string = preg_replace('/([a-z])([A-Z])/', '$1_$2', $string);
        $string = strtolower($string);
        $string = str_replace(['-', ' '], '_', $string);
        return $string;
    }
}

if (!function_exists('studly_case')) {
    /**
     * Convert string ke StudlyCase
     * @param string $string String
     * @return string
     */
    function studly_case($string)
    {
        $string = str_replace(['-', '_'], ' ', $string);
        $string = ucwords($string);
        return str_replace(' ', '', $string);
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML
     * @param string $string String
     * @return string
     */
    function e($string)
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}

