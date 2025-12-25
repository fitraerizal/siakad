<?php
/**
 * Dashboard Controller
 * Controller untuk halaman dashboard
 */

class DashboardController extends Controller
{
    private $userModel;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication
        Auth::requireAuth();
        
        $this->userModel = $this->model('User');
    }
    
    /**
     * Index - Dashboard utama
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get statistics berdasarkan role
        $stats = $this->getStatistics($user);
        
          // Get status presensi untuk user non-admin
          $presensiStatus = null;
          $presensiHariIni = null;
          $sudahMasuk = false;
          $sudahPulang = false;
          $rentangWaktuStr = '06:30 - 14:00';
          
          // Get jadwal pelajaran untuk guru
          $jadwalHariIni = [];
          $jadwalSemua = [];
          $hariIni = $this->getHariIni();
          
          // Get jadwal piket untuk guru
          $piketHariIni = [];
          $piketSemua = [];
          
          if ($user['jenis_user'] !== 'admin' && ($user['jenis_user'] === 'guru' || Auth::hasRole(['guru_mapel', 'guru_wali', 'wali_kelas']))) {
              $scheduleModel = $this->model('Schedule');
              
              // Get tahun ajaran dan semester saat ini
              // Tahun ajaran: Juli tahun X - Juni tahun X+1
              // Semester 1: Juli-Desember, Semester 2: Januari-Juni
              $bulanSaatIni = (int)date('n');
              $tahunSaatIni = (int)date('Y');
              
              if ($bulanSaatIni >= 7) {
                  // Juli-Desember: Semester 1, Tahun Ajaran: tahun sekarang / tahun berikutnya
                  $semester = '1';
                  $tahunAjaran = $tahunSaatIni . '/' . ($tahunSaatIni + 1);
              } else {
                  // Januari-Juni: Semester 2, Tahun Ajaran: tahun sebelumnya / tahun sekarang
                  $semester = '2';
                  $tahunAjaran = ($tahunSaatIni - 1) . '/' . $tahunSaatIni;
              }
              
              // Get semua jadwal untuk guru
              $jadwalGuru = $scheduleModel->getByGuruId($user['id'], $tahunAjaran, $semester);
              
              // Filter jadwal aktif
              $jadwalAktif = [];
              foreach ($jadwalGuru as $jadwal) {
                  if ($jadwal['status'] === 'aktif') {
                      $jadwalAktif[] = $jadwal;
                  }
              }
              
              // Filter jadwal untuk hari ini
              foreach ($jadwalAktif as $jadwal) {
                  if ($jadwal['hari'] === $hariIni) {
                      $jadwalHariIni[] = $jadwal;
                  }
              }
              
              // Sort jadwal hari ini berdasarkan jam mulai
              usort($jadwalHariIni, function($a, $b) {
                  return strcmp($a['jam_mulai'], $b['jam_mulai']);
              });
              
              // Sort semua jadwal berdasarkan hari dan jam
              // Urutan hari: Senin, Selasa, Rabu, Kamis, Jumat, Sabtu
              $urutanHari = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6];
              usort($jadwalAktif, function($a, $b) use ($urutanHari) {
                  $hariA = $urutanHari[$a['hari']] ?? 99;
                  $hariB = $urutanHari[$b['hari']] ?? 99;
                  
                  if ($hariA != $hariB) {
                      return $hariA - $hariB;
                  }
                  
                  return strcmp($a['jam_mulai'], $b['jam_mulai']);
              });
              
              // Kelompokkan jadwal berdasarkan hari
              $jadwalSemua = [];
              foreach ($jadwalAktif as $jadwal) {
                  $hari = $jadwal['hari'];
                  if (!isset($jadwalSemua[$hari])) {
                      $jadwalSemua[$hari] = [];
                  }
                  $jadwalSemua[$hari][] = $jadwal;
              }
              
              // Get jadwal piket
              $piketModel = $this->model('PiketGuru');
              
              // Get semua jadwal piket untuk tahun ajaran dan semester saat ini
              $allPiket = $piketModel->getAllWithDetails([
                  'jpg.tahun_ajaran' => $tahunAjaran,
                  'jpg.semester' => $semester,
                  'jpg.status' => 'aktif'
              ]);
              
              // Filter piket untuk hari ini
              foreach ($allPiket as $piket) {
                  if ($piket['hari'] === $hariIni) {
                      $piketHariIni[] = $piket;
                  }
              }
              
              // Sort piket hari ini berdasarkan nama guru
              usort($piketHariIni, function($a, $b) {
                  return strcmp($a['nama_guru'], $b['nama_guru']);
              });
              
              // Get jadwal piket untuk guru yang login
              $piketGuruSaya = $piketModel->getByGuruId($user['id'], $tahunAjaran, $semester);
              
              // Kelompokkan semua piket berdasarkan hari
              $piketSemua = [];
              $urutanHariPiket = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6];
              
              // Sort semua piket berdasarkan hari
              usort($allPiket, function($a, $b) use ($urutanHariPiket) {
                  $hariA = $urutanHariPiket[$a['hari']] ?? 99;
                  $hariB = $urutanHariPiket[$b['hari']] ?? 99;
                  
                  if ($hariA != $hariB) {
                      return $hariA - $hariB;
                  }
                  
                  return strcmp($a['nama_guru'], $b['nama_guru']);
              });
              
              // Kelompokkan piket berdasarkan hari
              foreach ($allPiket as $piket) {
                  $hari = $piket['hari'];
                  if (!isset($piketSemua[$hari])) {
                      $piketSemua[$hari] = [];
                  }
                  $piketSemua[$hari][] = $piket;
              }
          }
          
          if ($user['jenis_user'] !== 'admin') {
              $presensiModel = $this->model('PresensiGuru');
              $presensiHariIni = $presensiModel->getPresensiHariIni($user['id']);
              $sudahMasuk = $presensiModel->sudahPresensiMasuk($user['id']);
              $sudahPulang = $presensiModel->sudahPresensiPulang($user['id']);
              
              // Get presensi status (status awal dari server, akan diupdate oleh JavaScript berdasarkan waktu client)
              $presensiStatus = $this->getPresensiStatus($user['id']);
              
              // Get config presensi dari database (prioritas) atau config file (fallback)
              $presensiConfig = Config::getPresensiConfig();
              
              // Extract config dari database (Config::getPresensiConfig() sudah mengambil dari database)
              $masukConfig = $presensiConfig['masuk'] ?? [];
              $pulangConfig = $presensiConfig['pulang'] ?? [];
              
              // Pastikan semua nilai ada (gunakan nilai dari database, jika tidak ada gunakan default)
              // CATATAN: Nilai dari Config::getPresensiConfig() sudah dari database, jadi tidak perlu fallback kecuali benar-benar kosong
              $masukConfig['mulai'] = (!empty($masukConfig['mulai']) && $masukConfig['mulai'] !== null) ? $masukConfig['mulai'] : '06:30:00';
              $masukConfig['selesai'] = (!empty($masukConfig['selesai']) && $masukConfig['selesai'] !== null) ? $masukConfig['selesai'] : '09:00:00';
              $masukConfig['batas_tepat_waktu'] = (!empty($masukConfig['batas_tepat_waktu']) && $masukConfig['batas_tepat_waktu'] !== null) ? $masukConfig['batas_tepat_waktu'] : '07:00:00';
              $pulangConfig['mulai'] = (!empty($pulangConfig['mulai']) && $pulangConfig['mulai'] !== null) ? $pulangConfig['mulai'] : '11:00:00';
              $pulangConfig['selesai'] = (!empty($pulangConfig['selesai']) && $pulangConfig['selesai'] !== null) ? $pulangConfig['selesai'] : '14:00:00';
              
              // Debug log untuk melihat nilai dari database
              error_log("DASHBOARD CONFIG - masuk_mulai: " . $masukConfig['mulai'] . ", masuk_selesai: " . $masukConfig['selesai']);
              
              // Convert waktu ke detik untuk JavaScript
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
              
              // Konversi dengan validasi (gunakan nilai dari database)
              $startMasukSec = $timeToSeconds($masukConfig['mulai']);
              $endMasukSec = $timeToSeconds($masukConfig['selesai']);
              $startPulangSec = $timeToSeconds($pulangConfig['mulai']);
              $endPulangSec = $timeToSeconds($pulangConfig['selesai']);
              
              // Debug log untuk melihat konversi ke detik
              error_log("DASHBOARD CONVERSION - startMasukSec: {$startMasukSec}, endMasukSec: {$endMasukSec} (dari: " . $masukConfig['selesai'] . ")");
              error_log("DASHBOARD RAW CONFIG - masukConfig: " . print_r($masukConfig, true));
              error_log("DASHBOARD RAW PRESENSI CONFIG - masuk: " . print_r($presensiConfig['masuk'], true));
              
              // Validasi hasil (jika 0 atau error, gunakan default - hanya sebagai safety net)
              // CATATAN: Nilai default ini seharusnya tidak digunakan jika database berfungsi dengan benar
              if ($startMasukSec <= 0) {
                  $startMasukSec = 23400; // 06:30
                  error_log("DASHBOARD WARNING - startMasukSec menggunakan default 06:30 karena nilai dari database invalid atau 0. Nilai dari DB: " . ($masukConfig['mulai'] ?? 'NULL'));
              } else {
                  error_log("DASHBOARD - startMasukSec dari database: " . $masukConfig['mulai'] . " = " . $startMasukSec . " detik");
              }
              if ($endMasukSec <= 0) {
                  $endMasukSec = 32400; // 09:00 (default fallback)
                  error_log("DASHBOARD WARNING - endMasukSec menggunakan default 09:00 karena nilai dari database invalid atau 0. Nilai dari DB: " . ($masukConfig['selesai'] ?? 'NULL') . " | Raw dari presensiConfig: " . ($presensiConfig['masuk']['selesai'] ?? 'NULL'));
              } else {
                  error_log("DASHBOARD - endMasukSec dari database: " . $masukConfig['selesai'] . " = " . $endMasukSec . " detik (harus 09:00:00 = 32400 detik)");
                  // Verifikasi: 09:00:00 harus = 32400 detik
                  if ($endMasukSec !== 32400 && $masukConfig['selesai'] === '09:00:00') {
                      error_log("DASHBOARD ERROR - Konversi waktu salah! 09:00:00 seharusnya = 32400 detik, tapi dapat: {$endMasukSec} detik");
                  }
              }
              if ($startPulangSec <= 0) {
                  $startPulangSec = 39600; // 11:00
                  error_log("DASHBOARD WARNING - startPulangSec menggunakan default 11:00 karena nilai dari database invalid atau 0. Nilai dari DB: " . ($pulangConfig['mulai'] ?? 'NULL'));
              } else {
                  error_log("DASHBOARD - startPulangSec dari database: " . $pulangConfig['mulai'] . " = " . $startPulangSec . " detik");
              }
              if ($endPulangSec <= 0) {
                  $endPulangSec = 50400; // 14:00
                  error_log("DASHBOARD WARNING - endPulangSec menggunakan default 14:00 karena nilai dari database invalid atau 0. Nilai dari DB: " . ($pulangConfig['selesai'] ?? 'NULL'));
              } else {
                  error_log("DASHBOARD - endPulangSec dari database: " . $pulangConfig['selesai'] . " = " . $endPulangSec . " detik");
              }
              
              // Pastikan format waktu valid
              $masukMulaiStr = substr($masukConfig['mulai'], 0, 5);
              $masukSelesaiStr = substr($masukConfig['selesai'], 0, 5);
              $pulangMulaiStr = substr($pulangConfig['mulai'], 0, 5);
              $pulangSelesaiStr = substr($pulangConfig['selesai'], 0, 5);
              
              // Get rentang waktu untuk JavaScript
              $rentangWaktu = $presensiConfig['rentang_waktu'] ?? ['mulai' => '06:30:00', 'selesai' => '14:00:00'];
              $rentangMulai = substr($rentangWaktu['mulai'], 0, 5);
              $rentangSelesai = substr($rentangWaktu['selesai'], 0, 5);
              $rentangWaktuStr = $rentangMulai . ' - ' . $rentangSelesai;
              
              // Buat array config dengan semua nilai yang sudah divalidasi
              $presensiTimeConfig = [
                  'startMasuk' => (int)$startMasukSec,
                  'endMasuk' => (int)$endMasukSec,
                  'startPulang' => (int)$startPulangSec,
                  'endPulang' => (int)$endPulangSec,
                  'masukMulai' => (string)$masukMulaiStr,
                  'masukSelesai' => (string)$masukSelesaiStr,
                  'pulangMulai' => (string)$pulangMulaiStr,
                  'pulangSelesai' => (string)$pulangSelesaiStr
              ];
              
              // Debug log
              error_log("PRESENSI CONFIG: startMasuk={$startMasukSec} ({$masukMulaiStr}), endMasuk={$endMasukSec} ({$masukSelesaiStr}), startPulang={$startPulangSec} ({$pulangMulaiStr}), endPulang={$endPulangSec} ({$pulangSelesaiStr})");
          } else {
              // Fallback jika config tidak tersedia atau user adalah admin
              $presensiTimeConfig = [
                  'startMasuk' => 23400,
                  'endMasuk' => 28800,
                  'startPulang' => 36000,
                  'endPulang' => 50400,
                  'masukMulai' => '06:30',
                  'masukSelesai' => '08:00',
                  'pulangMulai' => '10:00',
                  'pulangSelesai' => '14:00'
              ];
              $rentangWaktuStr = '06:30 - 14:00';
          }

          $data = [
              'title' => 'Dashboard - SIAKAD SMP Negeri 1 Wangi-Wangi Selatan',
              'user' => $user,
              'stats' => $stats,
              'presensiStatus' => $presensiStatus,
              'presensiHariIni' => $presensiHariIni,
              'sudahMasuk' => $sudahMasuk,
              'sudahPulang' => $sudahPulang,
              'rentangWaktuStr' => $rentangWaktuStr,
              'presensiTimeConfig' => $presensiTimeConfig ?? null,
              'jadwalHariIni' => $jadwalHariIni ?? [],
              'jadwalSemua' => $jadwalSemua ?? [],
              'piketHariIni' => $piketHariIni ?? [],
              'piketSemua' => $piketSemua ?? [],
              'hariIni' => $hariIni ?? '',
              'page' => 'dashboard'
          ];
        
        $this->view->setLayout('default');
        $this->view('dashboard/index', $data);
    }
    
    /**
     * Get status presensi berdasarkan waktu
     * @param int $userId User ID
     * @return array
     */
    private function getPresensiStatus($userId)
    {
        $presensiModel = $this->model('PresensiGuru');
        $currentHour = (int)date('H');
        $currentMinute = (int)date('i');
        $currentSecond = (int)date('s');
        $currentTime = date('H:i:s');
        
        // Load config presensi dari database (prioritas) atau config file (fallback)
        $presensiConfig = Config::getPresensiConfig();
        
        // Extract config dari database (Config::getPresensiConfig() sudah mengambil dari database)
        $masukConfig = $presensiConfig['masuk'] ?? [];
        $pulangConfig = $presensiConfig['pulang'] ?? [];
        $rentangWaktu = $presensiConfig['rentang_waktu'] ?? [];
        $pesanConfig = $presensiConfig['pesan'] ?? [
            'belum_mulai' => 'Waktu absensi masuk belum dimulai. Waktu presensi: {rentang_waktu}',
            'masuk_berakhir' => 'Waktu presensi masuk sudah berakhir',
            'pulang_berakhir' => 'Waktu presensi pulang sudah berakhir'
        ];
        
        // Pastikan semua nilai ada (gunakan nilai dari database)
        $masukConfig['mulai'] = $masukConfig['mulai'] ?? '06:30:00';
        $masukConfig['selesai'] = $masukConfig['selesai'] ?? '08:00:00';
        $masukConfig['batas_tepat_waktu'] = $masukConfig['batas_tepat_waktu'] ?? '07:00:00';
        $pulangConfig['mulai'] = $pulangConfig['mulai'] ?? '11:00:00';
        $pulangConfig['selesai'] = $pulangConfig['selesai'] ?? '14:00:00';
        $rentangWaktu['mulai'] = $rentangWaktu['mulai'] ?? '06:30:00';
        $rentangWaktu['selesai'] = $rentangWaktu['selesai'] ?? '14:00:00';
        
        // Debug log untuk melihat nilai yang digunakan
        error_log("GETPRESENSISTATUS - masuk_selesai: " . $masukConfig['selesai']);
        
        $status = [
            'type' => '', // 'belum_mulai', 'masuk', 'masuk_berakhir', 'pulang', 'pulang_berakhir'
            'message' => '',
            'showButton' => false,
            'buttonText' => '',
            'buttonUrl' => '',
            'presensiMasuk' => null,
            'presensiPulang' => null,
            'currentTime' => $currentTime,
            'currentTimeFormatted' => date('H:i:s')
        ];
        
        // Get presensi hari ini
        $presensiHariIni = $presensiModel->getPresensiHariIni($userId);
        $sudahMasuk = $presensiModel->sudahPresensiMasuk($userId);
        $sudahPulang = $presensiModel->sudahPresensiPulang($userId);
        
        $status['presensiMasuk'] = $presensiHariIni ? [
            'waktu' => $presensiHariIni['waktu_masuk'] ?? null,
            'status' => $presensiHariIni['status_masuk'] ?? null
        ] : null;
        
        $status['presensiPulang'] = $presensiHariIni ? [
            'waktu' => $presensiHariIni['waktu_pulang'] ?? null,
            'status' => $presensiHariIni['status_pulang'] ?? null
        ] : null;
        
        // Helper function untuk convert time ke seconds
        $timeToSeconds = function($timeStr) {
            if (empty($timeStr)) {
                return 0;
            }
            $timeStr = trim($timeStr);
            $parts = explode(':', $timeStr);
            if (count($parts) < 2) {
                return 0;
            }
            $hour = isset($parts[0]) ? (int)$parts[0] : 0;
            $minute = isset($parts[1]) ? (int)$parts[1] : 0;
            $second = isset($parts[2]) ? (int)$parts[2] : 0;
            $result = ($hour * 3600) + ($minute * 60) + $second;
            return $result;
        };
        
        // Konversi waktu saat ini ke detik
        $timeInSeconds = ($currentHour * 3600) + ($currentMinute * 60) + $currentSecond;
        
        // Konversi waktu dari config ke detik (pastikan menggunakan nilai yang sudah di-validate)
        $startMasuk = $timeToSeconds($masukConfig['mulai']);
        $endMasuk = $timeToSeconds($masukConfig['selesai']);
        $startPulang = $timeToSeconds($pulangConfig['mulai']);
        $endPulang = $timeToSeconds($pulangConfig['selesai']);
        
        // Validasi: jika ada yang 0 atau tidak valid, gunakan nilai default hardcoded
        // CATATAN: Fallback ini hanya digunakan jika database mengembalikan nilai NULL/kosong
        // Seharusnya database selalu memiliki nilai yang valid
        if ($startMasuk <= 0) {
            $startMasuk = (6 * 3600) + (30 * 60); // 06:30 = 23400
            error_log("GETPRESENSISTATUS WARNING - startMasuk menggunakan default 06:30 karena nilai dari database invalid atau 0");
        }
        if ($endMasuk <= 0) {
            $endMasuk = 9 * 3600; // 09:00 = 32400 (diupdate dari 08:00 untuk konsistensi dengan database)
            error_log("GETPRESENSISTATUS WARNING - endMasuk menggunakan default 09:00 karena nilai dari database invalid atau 0");
        } else {
            // Debug log untuk memastikan nilai dari database digunakan
            error_log("GETPRESENSISTATUS - endMasuk dari database: " . $masukConfig['selesai'] . " (" . $endMasuk . " detik)");
        }
        if ($startPulang <= 0) {
            $startPulang = 11 * 3600; // 11:00 = 39600
            error_log("GETPRESENSISTATUS WARNING - startPulang menggunakan default 11:00 karena nilai dari database invalid atau 0");
        }
        if ($endPulang <= 0) {
            $endPulang = 14 * 3600; // 14:00 = 50400
            error_log("GETPRESENSISTATUS WARNING - endPulang menggunakan default 14:00 karena nilai dari database invalid atau 0");
        }
        
        // Format rentang waktu untuk pesan
        $rentangMulai = substr($rentangWaktu['mulai'], 0, 5);
        $rentangSelesai = substr($rentangWaktu['selesai'], 0, 5);
        $rentangWaktuStr = $rentangMulai . ' - ' . $rentangSelesai;
        
        // Logika pengecekan waktu sesuai urutan yang diminta:
        // 1. 06:30 - 08:00: Waktu presensi masuk
        // 2. 08:00 - 11:00: Waktu presensi masuk sudah berakhir  
        // 3. 11:00 - 14:00: Waktu presensi pulang
        // 4. 14:00 - 23:59:59: Waktu presensi pulang sudah berakhir
        // 5. 00:00 - 06:30: Waktu absensi masuk belum dimulai
        
        // LOGIKA PENGECEKAN WAKTU (urut dari yang paling spesifik)
        // Urutan: 1. Masuk (06:30-08:00) → 2. Masuk Berakhir (08:00-11:00) → 3. Pulang (11:00-14:00) → 4. Pulang Berakhir (14:00+) → 5. Belum Mulai (00:00-06:30)
        
        // 1. Cek jika waktu >= 06:30 dan < 08:00 (masuk)
        if ($timeInSeconds >= $startMasuk && $timeInSeconds < $endMasuk) {
            if ($sudahMasuk) {
                $waktuMasuk = $presensiHariIni['waktu_masuk'] ?? '';
                $statusMasuk = $presensiHariIni['status_masuk'] ?? 'hadir';
                $statusText = $statusMasuk === 'terlambat' ? ' (Terlambat)' : ' (Tepat Waktu)';
                $status['type'] = 'masuk';
                $status['message'] = "Anda sudah melakukan presensi masuk pada pukul {$waktuMasuk}{$statusText}";
            } else {
                $status['type'] = 'masuk';
                $waktuMasukStr = substr($masukConfig['mulai'], 0, 5) . ' - ' . substr($masukConfig['selesai'], 0, 5);
                $status['message'] = 'Waktu presensi masuk: ' . $waktuMasukStr;
                $status['showButton'] = true;
                $status['buttonText'] = 'Presensi Masuk';
                $status['buttonUrl'] = base_url('absensi');
            }
        }
        // 2. Cek jika waktu >= 08:00 dan < 11:00 (masuk berakhir)
        elseif ($timeInSeconds >= $endMasuk && $timeInSeconds < $startPulang) {
            $status['type'] = 'masuk_berakhir';
            $status['message'] = $pesanConfig['masuk_berakhir'] ?? 'Waktu presensi masuk sudah berakhir';
            if ($sudahMasuk) {
                $waktuMasuk = $presensiHariIni['waktu_masuk'] ?? '';
                $statusMasuk = $presensiHariIni['status_masuk'] ?? 'hadir';
                $statusText = $statusMasuk === 'terlambat' ? ' (Terlambat)' : ' (Tepat Waktu)';
                $status['message'] .= ". Anda sudah melakukan presensi masuk pada pukul {$waktuMasuk}{$statusText}";
            }
        }
        // 3. Cek jika waktu >= 11:00 dan < 14:00 (pulang)
        elseif ($timeInSeconds >= $startPulang && $timeInSeconds < $endPulang) {
            if ($sudahPulang) {
                $waktuPulang = $presensiHariIni['waktu_pulang'] ?? '';
                $status['type'] = 'pulang';
                $status['message'] = "Anda telah melakukan presensi pulang pada pukul {$waktuPulang}";
            } else {
                $status['type'] = 'pulang';
                $waktuPulangStr = substr($pulangConfig['mulai'], 0, 5) . ' - ' . substr($pulangConfig['selesai'], 0, 5);
                $status['message'] = 'Waktu presensi pulang: ' . $waktuPulangStr;
                $status['showButton'] = true;
                $status['buttonText'] = 'Presensi Pulang';
                $status['buttonUrl'] = base_url('absensi/pulang');
            }
        }
        // 4. Cek jika waktu >= 14:00 (pulang berakhir)
        elseif ($timeInSeconds >= $endPulang) {
            $status['type'] = 'pulang_berakhir';
            $status['message'] = $pesanConfig['pulang_berakhir'] ?? 'Waktu presensi pulang sudah berakhir';
            if ($sudahPulang) {
                $waktuPulang = $presensiHariIni['waktu_pulang'] ?? '';
                $status['message'] .= ". Anda telah melakukan presensi pulang pada pukul {$waktuPulang}";
            }
        }
        // 5. Cek jika waktu < 06:30 (belum mulai) - HARUS DICEK TERAKHIR
        else {
            // Jika semua kondisi di atas false, berarti waktu < 06:30 (00:00 - 06:30)
            $status['type'] = 'belum_mulai';
            $status['message'] = str_replace('{rentang_waktu}', $rentangWaktuStr, 
                $pesanConfig['belum_mulai'] ?? 'Waktu absensi masuk belum dimulai. Waktu presensi: {rentang_waktu}');
        }
        
        return $status;
    }
    
    /**
     * Get statistics berdasarkan role user
     * @param array $user User data
     * @return array
     */
    private function getStatistics($user)
    {
        $db = Database::getInstance();
        $stats = [];
        
        // Statistics untuk admin
        if (Auth::hasRole('admin')) {
            // Total users
            $totalUsers = $db->fetch("SELECT COUNT(*) as total FROM users WHERE status = 'aktif'");
            $stats['total_users'] = $totalUsers['total'] ?? 0;
            
            // Total guru
            $totalGuru = $db->fetch("SELECT COUNT(*) as total FROM users WHERE jenis_user = 'guru' AND status = 'aktif'");
            $stats['total_guru'] = $totalGuru['total'] ?? 0;
            
            // Total siswa
            $totalSiswa = $db->fetch("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
            $stats['total_siswa'] = $totalSiswa['total'] ?? 0;
            
            // Total kelas
            $totalKelas = $db->fetch("SELECT COUNT(*) as total FROM kelas WHERE status = 'aktif'");
            $stats['total_kelas'] = $totalKelas['total'] ?? 0;
        }
        
        // Statistics untuk kepala sekolah
        if (Auth::hasRole('kepala_sekolah')) {
            // Stats khusus kepala sekolah
        }
        
        // Statistics untuk guru
        if (Auth::hasRole(['guru_mapel', 'guru_wali', 'wali_kelas'])) {
            // Stats khusus guru
        }
        
        return $stats;
    }
    
    /**
     * Get hari ini dalam bahasa Indonesia
     * @return string
     */
    private function getHariIni()
    {
        $hari = date('w'); // 0 = Minggu, 1 = Senin, ..., 6 = Sabtu
        $hariIndonesia = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu'
        ];
        
        return $hariIndonesia[$hari] ?? 'Senin';
    }
}

