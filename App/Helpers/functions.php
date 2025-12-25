<?php
/**
 * General Helper Functions
 */

if (!function_exists('base_url')) {
    /**
     * Get base URL
     * @param string $path Path tambahan
     * @return string
     */
    function base_url($path = '')
    {
        $baseUrl = defined('BASE_URL') ? BASE_URL : '';
        $path = ltrim($path, '/');
        return $baseUrl . ($path ? '/' . $path : '');
    }
}

if (!function_exists('asset')) {
    /**
     * Get asset URL
     * @param string $path Path asset
     * @return string
     */
    function asset($path)
    {
        return base_url($path);
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect ke URL
     * @param string $url URL tujuan
     * @param int $code HTTP status code
     */
    function redirect($url, $code = 302)
    {
        header("Location: " . base_url($url), true, $code);
        exit();
    }
}

if (!function_exists('dd')) {
    /**
     * Dump and die
     * @param mixed $data Data yang akan di-dump
     */
    function dd($data)
    {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
        die();
    }
}

if (!function_exists('dump')) {
    /**
     * Dump data tanpa die
     * @param mixed $data Data yang akan di-dump
     */
    function dump($data)
    {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
    }
}

if (!function_exists('config')) {
    /**
     * Get config value
     * @param string $key Config key
     * @param mixed $default Default value
     * @return mixed
     */
    function config($key, $default = null)
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('env')) {
    /**
     * Get environment variable
     * @param string $key Key
     * @param mixed $default Default value
     * @return mixed
     */
    function env($key, $default = null)
    {
        $value = getenv($key);
        return $value !== false ? $value : $default;
    }
}

if (!function_exists('old')) {
    /**
     * Get old input value
     * @param string $key Input key
     * @param mixed $default Default value
     * @return mixed
     */
    function old($key, $default = null)
    {
        return isset($_SESSION['old_input'][$key]) ? $_SESSION['old_input'][$key] : $default;
    }
}

if (!function_exists('flash')) {
    /**
     * Get flash message
     * @param string $key Flash key
     * @return string|null
     */
    function flash($key)
    {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }
        return null;
    }
}

if (!function_exists('set_flash')) {
    /**
     * Set flash message
     * @param string $key Flash key
     * @param string $message Message
     */
    function set_flash($key, $message)
    {
        $_SESSION['flash'][$key] = $message;
    }
}

if (!function_exists('calculateDistance')) {
    /**
     * Menghitung jarak antara dua koordinat menggunakan Haversine formula
     * 
     * @param float $lat1 Latitude titik pertama
     * @param float $lon1 Longitude titik pertama
     * @param float $lat2 Latitude titik kedua
     * @param float $lon2 Longitude titik kedua
     * @return float Jarak dalam meter
     */
    function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        // Radius bumi dalam meter
        $earthRadius = 6371000; // 6371 km dalam meter
        
        // Convert derajat ke radian
        $lat1Rad = deg2rad((float)$lat1);
        $lon1Rad = deg2rad((float)$lon1);
        $lat2Rad = deg2rad((float)$lat2);
        $lon2Rad = deg2rad((float)$lon2);
        
        // Perbedaan latitude dan longitude
        $deltaLat = $lat2Rad - $lat1Rad;
        $deltaLon = $lon2Rad - $lon1Rad;
        
        // Haversine formula
        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
             cos($lat1Rad) * cos($lat2Rad) *
             sin($deltaLon / 2) * sin($deltaLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        // Jarak dalam meter
        $distance = $earthRadius * $c;
        
        return $distance;
    }
}

