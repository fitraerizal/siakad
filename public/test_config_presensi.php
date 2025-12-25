<?php
/**
 * Test script untuk melihat config presensi
 */

define('ROOT', dirname(__DIR__));
define('DS', DIRECTORY_SEPARATOR);
define('APP', ROOT . DS . 'App');

require_once APP . DS . 'init.php';

// Load config
$presensiConfig = Config::get('presensi');

echo "<h2>Test Config Presensi</h2>";
echo "<pre>";
echo "Config dari file:\n";
print_r($presensiConfig);
echo "</pre>";

// Test konversi waktu
$timeToSeconds = function($timeStr) {
    if (empty($timeStr)) return 0;
    $parts = explode(':', trim($timeStr));
    if (count($parts) < 2) return 0;
    $hour = isset($parts[0]) ? (int)$parts[0] : 0;
    $minute = isset($parts[1]) ? (int)$parts[1] : 0;
    $second = isset($parts[2]) ? (int)$parts[2] : 0;
    return ($hour * 3600) + ($minute * 60) + $second;
};

echo "<h3>Konversi Waktu ke Detik:</h3>";
echo "<ul>";

if (!empty($presensiConfig['masuk'])) {
    $masukMulai = $presensiConfig['masuk']['mulai'] ?? '06:30:00';
    $masukSelesai = $presensiConfig['masuk']['selesai'] ?? '08:00:00';
    echo "<li>Masuk Mulai: {$masukMulai} = " . $timeToSeconds($masukMulai) . " detik</li>";
    echo "<li>Masuk Selesai: {$masukSelesai} = " . $timeToSeconds($masukSelesai) . " detik</li>";
}

if (!empty($presensiConfig['pulang'])) {
    $pulangMulai = $presensiConfig['pulang']['mulai'] ?? '11:00:00';
    $pulangSelesai = $presensiConfig['pulang']['selesai'] ?? '14:00:00';
    echo "<li>Pulang Mulai: {$pulangMulai} = " . $timeToSeconds($pulangMulai) . " detik</li>";
    echo "<li>Pulang Selesai: {$pulangSelesai} = " . $timeToSeconds($pulangSelesai) . " detik</li>";
}

echo "</ul>";

// Test dengan waktu saat ini
echo "<h3>Test dengan Waktu Saat Ini:</h3>";
$currentTime = date('H:i:s');
$currentHour = (int)date('H');
$currentMinute = (int)date('i');
$currentSecond = (int)date('s');
$currentTimeInSeconds = ($currentHour * 3600) + ($currentMinute * 60) + $currentSecond;

echo "<p><strong>Waktu Saat Ini:</strong> {$currentTime} ({$currentTimeInSeconds} detik)</p>";

if (!empty($presensiConfig['masuk']) && !empty($presensiConfig['pulang'])) {
    $startMasuk = $timeToSeconds($presensiConfig['masuk']['mulai']);
    $endMasuk = $timeToSeconds($presensiConfig['masuk']['selesai']);
    $startPulang = $timeToSeconds($presensiConfig['pulang']['mulai']);
    $endPulang = $timeToSeconds($presensiConfig['pulang']['selesai']);
    
    echo "<h4>Evaluasi Kondisi:</h4>";
    echo "<ul>";
    
    $cond1 = ($currentTimeInSeconds >= $startMasuk && $currentTimeInSeconds < $endMasuk);
    echo "<li>Kondisi 1 (Masuk): {$currentTimeInSeconds} >= {$startMasuk} && {$currentTimeInSeconds} < {$endMasuk} = " . ($cond1 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
    
    $cond2 = ($currentTimeInSeconds >= $endMasuk && $currentTimeInSeconds < $startPulang);
    echo "<li>Kondisi 2 (Masuk Berakhir): {$currentTimeInSeconds} >= {$endMasuk} && {$currentTimeInSeconds} < {$startPulang} = " . ($cond2 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
    
    $cond3 = ($currentTimeInSeconds >= $startPulang && $currentTimeInSeconds < $endPulang);
    echo "<li>Kondisi 3 (Pulang): {$currentTimeInSeconds} >= {$startPulang} && {$currentTimeInSeconds} < {$endPulang} = " . ($cond3 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
    
    $cond4 = ($currentTimeInSeconds >= $endPulang);
    echo "<li>Kondisi 4 (Pulang Berakhir): {$currentTimeInSeconds} >= {$endPulang} = " . ($cond4 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
    
    $cond5 = ($currentTimeInSeconds < $startMasuk);
    echo "<li>Kondisi 5 (Belum Mulai): {$currentTimeInSeconds} < {$startMasuk} = " . ($cond5 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
    
    echo "</ul>";
    
    // Tentukan status
    $status = '';
    if ($cond1) {
        $status = 'masuk (06:30 - 08:00)';
    } elseif ($cond2) {
        $status = 'masuk_berakhir (08:00 - ' . substr($presensiConfig['pulang']['mulai'], 0, 5) . ')';
    } elseif ($cond3) {
        $status = 'pulang (' . substr($presensiConfig['pulang']['mulai'], 0, 5) . ' - 14:00)';
    } elseif ($cond4) {
        $status = 'pulang_berakhir (14:00+)';
    } elseif ($cond5) {
        $status = 'belum_mulai (00:00 - 06:30)';
    }
    
    echo "<h4>Status yang Seharusnya:</h4>";
    echo "<p style='font-size: 20px; padding: 10px; background: #f0f0f0;'><strong>{$status}</strong></p>";
}

