<?php
/**
 * Test script untuk melihat config presensi yang dikirim ke view
 */

define('ROOT', dirname(__DIR__));
define('DS', DIRECTORY_SEPARATOR);
define('APP', ROOT . DS . 'App');

require_once APP . DS . 'init.php';

// Simulasi data seperti di controller
$presensiConfig = Config::get('presensi');

echo "<h2>Test Presensi Config untuk JavaScript</h2>";

// Set default values
$defaultMasukConfig = ['mulai' => '06:30:00', 'selesai' => '08:00:00'];
$defaultPulangConfig = ['mulai' => '11:00:00', 'selesai' => '14:00:00'];

// Extract config dengan fallback
if (empty($presensiConfig) || !is_array($presensiConfig)) {
    $masukConfig = $defaultMasukConfig;
    $pulangConfig = $defaultPulangConfig;
} else {
    $masukConfig = !empty($presensiConfig['masuk']) && is_array($presensiConfig['masuk']) 
        ? array_merge($defaultMasukConfig, $presensiConfig['masuk']) 
        : $defaultMasukConfig;
    $pulangConfig = !empty($presensiConfig['pulang']) && is_array($presensiConfig['pulang']) 
        ? array_merge($defaultPulangConfig, $presensiConfig['pulang']) 
        : $defaultPulangConfig;
}

// Pastikan semua nilai ada
$masukConfig['mulai'] = $masukConfig['mulai'] ?? '06:30:00';
$masukConfig['selesai'] = $masukConfig['selesai'] ?? '08:00:00';
$pulangConfig['mulai'] = $pulangConfig['mulai'] ?? '11:00:00';
$pulangConfig['selesai'] = $pulangConfig['selesai'] ?? '14:00:00';

// Convert waktu ke detik
$timeToSeconds = function($timeStr) {
    if (empty($timeStr)) return 0;
    $timeStr = trim($timeStr);
    $parts = explode(':', $timeStr);
    if (count($parts) < 2) return 0;
    $hour = isset($parts[0]) ? (int)$parts[0] : 0;
    $minute = isset($parts[1]) ? (int)$parts[1] : 0;
    $second = isset($parts[2]) ? (int)$parts[2] : 0;
    $result = ($hour * 3600) + ($minute * 60) + $second;
    return $result > 0 ? $result : 0;
};

$startMasukSec = $timeToSeconds($masukConfig['mulai']);
$endMasukSec = $timeToSeconds($masukConfig['selesai']);
$startPulangSec = $timeToSeconds($pulangConfig['mulai']);
$endPulangSec = $timeToSeconds($pulangConfig['selesai']);

// Validasi
if ($startMasukSec <= 0) $startMasukSec = 23400;
if ($endMasukSec <= 0) $endMasukSec = 28800;
if ($startPulangSec <= 0) $startPulangSec = 36000;
if ($endPulangSec <= 0) $endPulangSec = 50400;

$presensiTimeConfig = [
    'startMasuk' => (int)$startMasukSec,
    'endMasuk' => (int)$endMasukSec,
    'startPulang' => (int)$startPulangSec,
    'endPulang' => (int)$endPulangSec,
    'masukMulai' => substr($masukConfig['mulai'], 0, 5),
    'masukSelesai' => substr($masukConfig['selesai'], 0, 5),
    'pulangMulai' => substr($pulangConfig['mulai'], 0, 5),
    'pulangSelesai' => substr($pulangConfig['selesai'], 0, 5)
];

echo "<h3>Config dari PHP:</h3>";
echo "<pre>";
print_r($presensiTimeConfig);
echo "</pre>";

echo "<h3>JavaScript Code yang akan di-generate:</h3>";
echo "<pre>";
echo "const presensiConfig = {\n";
echo "    startMasuk: " . $presensiTimeConfig['startMasuk'] . ",  // " . $presensiTimeConfig['masukMulai'] . "\n";
echo "    endMasuk: " . $presensiTimeConfig['endMasuk'] . ",      // " . $presensiTimeConfig['masukSelesai'] . "\n";
echo "    startPulang: " . $presensiTimeConfig['startPulang'] . ", // " . $presensiTimeConfig['pulangMulai'] . "\n";
echo "    endPulang: " . $presensiTimeConfig['endPulang'] . ",     // " . $presensiTimeConfig['pulangSelesai'] . "\n";
echo "};\n";
echo "</pre>";

echo "<h3>Test dengan waktu saat ini:</h3>";
$currentTime = date('H:i:s');
$currentHour = (int)date('H');
$currentMinute = (int)date('i');
$currentSecond = (int)date('s');
$currentTimeInSeconds = ($currentHour * 3600) + ($currentMinute * 60) + $currentSecond;

echo "<p><strong>Waktu Saat Ini:</strong> {$currentTime} ({$currentTimeInSeconds} detik)</p>";

$cond1 = ($currentTimeInSeconds >= $startMasukSec && $currentTimeInSeconds < $endMasukSec);
$cond2 = ($currentTimeInSeconds >= $endMasukSec && $currentTimeInSeconds < $startPulangSec);
$cond3 = ($currentTimeInSeconds >= $startPulangSec && $currentTimeInSeconds < $endPulangSec);
$cond4 = ($currentTimeInSeconds >= $endPulangSec);
$cond5 = ($currentTimeInSeconds < $startMasukSec);

echo "<h4>Evaluasi Kondisi:</h4>";
echo "<ul>";
echo "<li>Cond 1 (Masuk): {$currentTimeInSeconds} >= {$startMasukSec} && {$currentTimeInSeconds} < {$endMasukSec} = " . ($cond1 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
echo "<li>Cond 2 (Masuk Berakhir): {$currentTimeInSeconds} >= {$endMasukSec} && {$currentTimeInSeconds} < {$startPulangSec} = " . ($cond2 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
echo "<li>Cond 3 (Pulang): {$currentTimeInSeconds} >= {$startPulangSec} && {$currentTimeInSeconds} < {$endPulangSec} = " . ($cond3 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
echo "<li>Cond 4 (Pulang Berakhir): {$currentTimeInSeconds} >= {$endPulangSec} = " . ($cond4 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
echo "<li>Cond 5 (Belum Mulai): {$currentTimeInSeconds} < {$startMasukSec} = " . ($cond5 ? '<strong style="color:green;">TRUE</strong>' : '<strong style="color:red;">FALSE</strong>') . "</li>";
echo "</ul>";

$status = '';
if ($cond1) {
    $status = 'masuk';
} elseif ($cond2) {
    $status = 'masuk_berakhir';
} elseif ($cond3) {
    $status = 'pulang';
} elseif ($cond4) {
    $status = 'pulang_berakhir';
} elseif ($cond5) {
    $status = 'belum_mulai';
}

echo "<h4>Status yang Seharusnya:</h4>";
echo "<p style='font-size: 20px; padding: 10px; background: #f0f0f0;'><strong>{$status}</strong></p>";

