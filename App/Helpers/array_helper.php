<?php
/**
 * Array Helper Functions
 */

if (!function_exists('array_get')) {
    /**
     * Get array value dengan dot notation
     * @param array $array Array
     * @param string $key Key
     * @param mixed $default Default value
     * @return mixed
     */
    function array_get($array, $key, $default = null)
    {
        if (is_null($key)) {
            return $array;
        }
        
        if (isset($array[$key])) {
            return $array[$key];
        }
        
        foreach (explode('.', $key) as $segment) {
            if (!is_array($array) || !array_key_exists($segment, $array)) {
                return $default;
            }
            
            $array = $array[$segment];
        }
        
        return $array;
    }
}

if (!function_exists('array_set')) {
    /**
     * Set array value dengan dot notation
     * @param array $array Array
     * @param string $key Key
     * @param mixed $value Value
     * @return array
     */
    function array_set(&$array, $key, $value)
    {
        if (is_null($key)) {
            return $array = $value;
        }
        
        $keys = explode('.', $key);
        
        while (count($keys) > 1) {
            $key = array_shift($keys);
            
            if (!isset($array[$key]) || !is_array($array[$key])) {
                $array[$key] = [];
            }
            
            $array = &$array[$key];
        }
        
        $array[array_shift($keys)] = $value;
        
        return $array;
    }
}

if (!function_exists('array_has')) {
    /**
     * Check jika array memiliki key dengan dot notation
     * @param array $array Array
     * @param string $key Key
     * @return bool
     */
    function array_has($array, $key)
    {
        if (empty($array) || is_null($key)) {
            return false;
        }
        
        if (array_key_exists($key, $array)) {
            return true;
        }
        
        foreach (explode('.', $key) as $segment) {
            if (!is_array($array) || !array_key_exists($segment, $array)) {
                return false;
            }
            
            $array = $array[$segment];
        }
        
        return true;
    }
}

if (!function_exists('array_only')) {
    /**
     * Get hanya key tertentu dari array
     * @param array $array Array
     * @param array $keys Keys
     * @return array
     */
    function array_only($array, $keys)
    {
        return array_intersect_key($array, array_flip($keys));
    }
}

if (!function_exists('array_except')) {
    /**
     * Get array kecuali key tertentu
     * @param array $array Array
     * @param array $keys Keys
     * @return array
     */
    function array_except($array, $keys)
    {
        return array_diff_key($array, array_flip($keys));
    }
}

if (!function_exists('array_flatten')) {
    /**
     * Flatten array multidimensi
     * @param array $array Array
     * @param int $depth Depth
     * @return array
     */
    function array_flatten($array, $depth = INF)
    {
        $result = [];
        
        foreach ($array as $item) {
            if (!is_array($item)) {
                $result[] = $item;
            } elseif ($depth === 1) {
                $result = array_merge($result, array_values($item));
            } else {
                $result = array_merge($result, array_flatten($item, $depth - 1));
            }
        }
        
        return $result;
    }
}

