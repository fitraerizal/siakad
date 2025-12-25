<?php
/**
 * Date Helper Functions
 */

if (!function_exists('format_date')) {
    /**
     * Format tanggal
     * @param string $date Tanggal
     * @param string $format Format output
     * @return string
     */
    function format_date($date, $format = null)
    {
        if (empty($date)) {
            return '';
        }
        
        if ($format === null) {
            $format = config('app.date_format', 'd/m/Y');
        }
        
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        
        if ($timestamp === false) {
            return $date;
        }
        
        return date($format, $timestamp);
    }
}

if (!function_exists('format_datetime')) {
    /**
     * Format tanggal dan waktu
     * @param string $datetime Tanggal dan waktu
     * @param string $format Format output
     * @return string
     */
    function format_datetime($datetime, $format = null)
    {
        if (empty($datetime)) {
            return '';
        }
        
        if ($format === null) {
            $format = config('app.datetime_format', 'd/m/Y H:i:s');
        }
        
        $timestamp = is_numeric($datetime) ? $datetime : strtotime($datetime);
        
        if ($timestamp === false) {
            return $datetime;
        }
        
        return date($format, $timestamp);
    }
}

if (!function_exists('format_time')) {
    /**
     * Format waktu
     * @param string $time Waktu
     * @param string $format Format output
     * @return string
     */
    function format_time($time, $format = null)
    {
        if (empty($time)) {
            return '';
        }
        
        if ($format === null) {
            $format = config('app.time_format', 'H:i:s');
        }
        
        $timestamp = is_numeric($time) ? $time : strtotime($time);
        
        if ($timestamp === false) {
            return $time;
        }
        
        return date($format, $timestamp);
    }
}

if (!function_exists('time_ago')) {
    /**
     * Convert timestamp ke "time ago" format
     * @param string|int $time Timestamp atau date string
     * @return string
     */
    function time_ago($time)
    {
        if (empty($time)) {
            return '';
        }
        
        $timestamp = is_numeric($time) ? $time : strtotime($time);
        
        if ($timestamp === false) {
            return $time;
        }
        
        $diff = time() - $timestamp;
        
        if ($diff < 60) {
            return 'baru saja';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' menit yang lalu';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam yang lalu';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' hari yang lalu';
        } elseif ($diff < 2592000) {
            $weeks = floor($diff / 604800);
            return $weeks . ' minggu yang lalu';
        } elseif ($diff < 31536000) {
            $months = floor($diff / 2592000);
            return $months . ' bulan yang lalu';
        } else {
            $years = floor($diff / 31536000);
            return $years . ' tahun yang lalu';
        }
    }
}

if (!function_exists('is_today')) {
    /**
     * Check jika tanggal adalah hari ini
     * @param string|int $date Tanggal
     * @return bool
     */
    function is_today($date)
    {
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        return date('Y-m-d', $timestamp) === date('Y-m-d');
    }
}

if (!function_exists('is_yesterday')) {
    /**
     * Check jika tanggal adalah kemarin
     * @param string|int $date Tanggal
     * @return bool
     */
    function is_yesterday($date)
    {
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        return date('Y-m-d', $timestamp) === date('Y-m-d', strtotime('-1 day'));
    }
}

if (!function_exists('date_range')) {
    /**
     * Generate array tanggal dalam range
     * @param string $start Start date
     * @param string $end End date
     * @param string $format Format output
     * @return array
     */
    function date_range($start, $end, $format = 'Y-m-d')
    {
        $dates = [];
        $current = strtotime($start);
        $end = strtotime($end);
        
        while ($current <= $end) {
            $dates[] = date($format, $current);
            $current = strtotime('+1 day', $current);
        }
        
        return $dates;
    }
}

