<?php
/**
 * Reports Controller
 * Menangani laporan-laporan sistem
 */

class ReportsController extends Controller
{
    private $db;
    
    public function __construct()
    {
        parent::__construct();
        
        // Require authentication
        Auth::requireAuth();
        
        // Require role admin atau kepala sekolah
        if (!Auth::hasRole(['admin', 'kepala_sekolah'])) {
            $this->redirect('dashboard');
            return;
        }
        
        $this->db = Database::getInstance();
    }
    
    /**
     * Index - Halaman utama laporan
     */
    public function index()
    {
        $data = [
            'title' => 'Laporan - SIAKAD',
            'page_title' => 'Laporan',
            'page' => 'reports',
            'user' => Auth::user(),
        ];
        
        $this->view->setLayout('default');
        $this->view('reports/index', $data);
    }
    
    /**
     * Absensi Siswa - Laporan absensi siswa
     */
    public function absensi_siswa()
    {
        $bulan = $_GET['bulan'] ?? date('Y-m');
        $kelas = $_GET['kelas'] ?? '';
        $export = $_GET['export'] ?? '';
        
        // Parse bulan
        $bulanParts = explode('-', $bulan);
        $tahun = $bulanParts[0] ?? date('Y');
        $month = $bulanParts[1] ?? date('m');
        
        // Query data absensi siswa
        try {
            $query = "SELECT s.id, s.nis, s.nama, k.nama_kelas as kelas,
                      COUNT(CASE WHEN a.status = 'hadir' THEN 1 END) as hadir,
                      COUNT(CASE WHEN a.status = 'sakit' THEN 1 END) as sakit,
                      COUNT(CASE WHEN a.status = 'izin' THEN 1 END) as izin,
                      COUNT(CASE WHEN a.status = 'alpa' THEN 1 END) as alpa,
                      COUNT(a.id) as total
                      FROM siswa s
                      LEFT JOIN kelas k ON s.kelas_id = k.id
                      LEFT JOIN absensi a ON s.id = a.siswa_id 
                          AND YEAR(a.tanggal) = :tahun 
                          AND MONTH(a.tanggal) = :bulan
                      WHERE s.status = 'aktif'";
            
            if ($kelas) {
                $query .= " AND k.nama_kelas = :kelas";
                $params = ['tahun' => $tahun, 'bulan' => $month, 'kelas' => $kelas];
            } else {
                $params = ['tahun' => $tahun, 'bulan' => $month];
            }
            
            $query .= " GROUP BY s.id, s.nis, s.nama, k.nama_kelas
                       ORDER BY k.nama_kelas, s.nama";
            
            $absensi = $this->db->fetchAll($query, $params);
        } catch (Exception $e) {
            $absensi = [];
        }
        
        $data = [
            'title' => 'Laporan Absensi Siswa - SIAKAD',
            'page_title' => 'Laporan Absensi Siswa',
            'page' => 'reports',
            'user' => Auth::user(),
            'bulan' => $bulan,
            'kelas' => $kelas,
            'absensi' => $absensi,
            'export' => $export
        ];
        
        // Export to PDF/Excel
        if ($export === 'pdf') {
            $this->exportAbsensiPDF($absensi, $bulan);
            return;
        } elseif ($export === 'excel') {
            $this->exportAbsensiExcel($absensi, $bulan);
            return;
        }
        
        $this->view->setLayout('default');
        $this->view('reports/absensi_siswa', $data);
    }
    
    /**
     * Nilai Siswa - Laporan nilai siswa
     */
    public function nilai_siswa()
    {
        $semester = $_GET['semester'] ?? '1';
        $tahun = $_GET['tahun'] ?? date('Y');
        $kelas = $_GET['kelas'] ?? '';
        $export = $_GET['export'] ?? '';
        
        // Query data nilai siswa
        try {
            $query = "SELECT s.id, s.nis, s.nama, k.nama_kelas as kelas,
                      m.kode_mapel, m.nama_mapel as mata_pelajaran,
                      n.nilai_tugas, n.nilai_uts, n.nilai_uas, n.nilai_akhir,
                      n.grade, n.keterangan
                      FROM siswa s
                      LEFT JOIN kelas k ON s.kelas_id = k.id
                      LEFT JOIN nilai n ON s.id = n.siswa_id
                      LEFT JOIN mata_pelajaran m ON n.mata_pelajaran_id = m.id
                      WHERE n.semester = :semester 
                      AND n.tahun_ajaran LIKE :tahun
                      AND s.status = 'aktif'";
            
            $tahunPattern = $tahun . '%';
            $params = ['semester' => $semester, 'tahun' => $tahunPattern];
            
            if ($kelas) {
                $query .= " AND k.nama_kelas = :kelas";
                $params['kelas'] = $kelas;
            }
            
            $query .= " ORDER BY k.nama_kelas, s.nama, m.nama_mapel";
            
            $nilai = $this->db->fetchAll($query, $params);
        } catch (Exception $e) {
            $nilai = [];
        }
        
        $data = [
            'title' => 'Laporan Nilai Siswa - SIAKAD',
            'page_title' => 'Laporan Nilai Siswa',
            'page' => 'reports',
            'user' => Auth::user(),
            'semester' => $semester,
            'tahun' => $tahun,
            'kelas' => $kelas,
            'nilai' => $nilai,
            'export' => $export
        ];
        
        // Export to PDF/Excel
        if ($export === 'pdf') {
            $this->exportNilaiPDF($nilai, $semester, $tahun);
            return;
        } elseif ($export === 'excel') {
            $this->exportNilaiExcel($nilai, $semester, $tahun);
            return;
        }
        
        $this->view->setLayout('default');
        $this->view('reports/nilai_siswa', $data);
    }
    
    /**
     * Kehadiran Guru - Laporan kehadiran guru
     */
    public function kehadiran_guru()
    {
        $bulan = $_GET['bulan'] ?? date('Y-m');
        $export = $_GET['export'] ?? '';
        
        // Parse bulan
        $bulanParts = explode('-', $bulan);
        $tahun = $bulanParts[0] ?? date('Y');
        $month = $bulanParts[1] ?? date('m');
        
        // Query data kehadiran guru
        $query = "SELECT u.*, 
                  COUNT(DISTINCT DATE(u.last_login)) as hari_hadir,
                  COUNT(DISTINCT DATE(u.last_login)) as total_hari
                  FROM users u 
                  WHERE u.jenis_user = 'guru' AND u.status = 'aktif'
                  AND YEAR(u.last_login) = :tahun AND MONTH(u.last_login) = :bulan
                  GROUP BY u.id
                  ORDER BY u.nama";
        
        try {
            $kehadiran = $this->db->fetchAll($query, ['tahun' => $tahun, 'bulan' => $month]);
        } catch (Exception $e) {
            $kehadiran = [];
        }
        
        $data = [
            'title' => 'Laporan Kehadiran Guru - SIAKAD',
            'page_title' => 'Laporan Kehadiran Guru',
            'page' => 'reports',
            'user' => Auth::user(),
            'bulan' => $bulan,
            'kehadiran' => $kehadiran,
            'export' => $export
        ];
        
        // Export to PDF/Excel
        if ($export === 'pdf') {
            $this->exportKehadiranGuruPDF($kehadiran, $bulan);
            return;
        } elseif ($export === 'excel') {
            $this->exportKehadiranGuruExcel($kehadiran, $bulan);
            return;
        }
        
        $this->view->setLayout('default');
        $this->view('reports/kehadiran_guru', $data);
    }
    
    /**
     * Bulanan - Laporan bulanan
     */
    public function bulanan()
    {
        $bulan = $_GET['bulan'] ?? date('Y-m');
        $export = $_GET['export'] ?? '';
        
        // Parse bulan
        $bulanParts = explode('-', $bulan);
        $tahun = $bulanParts[0] ?? date('Y');
        $month = $bulanParts[1] ?? date('m');
        
        // Get statistics
        $stats = [
            'total_siswa' => 0,
            'total_guru' => 0,
            'total_absensi' => 0,
            'total_nilai' => 0,
        ];
        
        try {
            // Get total siswa
            $totalSiswa = $this->db->fetch("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
            $stats['total_siswa'] = $totalSiswa['total'] ?? 0;
            
            // Get total guru
            $totalGuru = $this->db->fetch("SELECT COUNT(*) as total FROM users WHERE jenis_user = 'guru' AND status = 'aktif'");
            $stats['total_guru'] = $totalGuru['total'] ?? 0;
            
            // Get total absensi bulan ini
            $totalAbsensi = $this->db->fetch(
                "SELECT COUNT(*) as total FROM absensi WHERE YEAR(tanggal) = :tahun AND MONTH(tanggal) = :bulan",
                ['tahun' => $tahun, 'bulan' => $month]
            );
            $stats['total_absensi'] = $totalAbsensi['total'] ?? 0;
            
            // Get total nilai bulan ini
            $totalNilai = $this->db->fetch(
                "SELECT COUNT(*) as total FROM nilai WHERE YEAR(created_at) = :tahun AND MONTH(created_at) = :bulan",
                ['tahun' => $tahun, 'bulan' => $month]
            );
            $stats['total_nilai'] = $totalNilai['total'] ?? 0;
        } catch (Exception $e) {
            // Tables might not exist yet
        }
        
        $data = [
            'title' => 'Laporan Bulanan - SIAKAD',
            'page_title' => 'Laporan Bulanan',
            'page' => 'reports',
            'user' => Auth::user(),
            'bulan' => $bulan,
            'stats' => $stats,
            'export' => $export
        ];
        
        // Export to PDF/Excel
        if ($export === 'pdf') {
            $this->exportBulananPDF($stats, $bulan);
            return;
        } elseif ($export === 'excel') {
            $this->exportBulananExcel($stats, $bulan);
            return;
        }
        
        $this->view->setLayout('default');
        $this->view('reports/bulanan', $data);
    }
    
    /**
     * Tahunan - Laporan tahunan
     */
    public function tahunan()
    {
        $tahun = $_GET['tahun'] ?? date('Y');
        $export = $_GET['export'] ?? '';
        
        // Get statistics
        $stats = [
            'total_siswa' => 0,
            'total_guru' => 0,
            'total_kelas' => 0,
            'total_mata_pelajaran' => 0,
        ];
        
        try {
            // Get total siswa
            $totalSiswa = $this->db->fetch("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
            $stats['total_siswa'] = $totalSiswa['total'] ?? 0;
            
            // Get total guru
            $totalGuru = $this->db->fetch("SELECT COUNT(*) as total FROM users WHERE jenis_user = 'guru' AND status = 'aktif'");
            $stats['total_guru'] = $totalGuru['total'] ?? 0;
            
            // Get total kelas
            $totalKelas = $this->db->fetch("SELECT COUNT(*) as total FROM kelas WHERE status = 'aktif'");
            $stats['total_kelas'] = $totalKelas['total'] ?? 0;
            
            // Get total mata pelajaran
            $totalMapel = $this->db->fetch("SELECT COUNT(*) as total FROM mata_pelajaran WHERE status = 'aktif'");
            $stats['total_mata_pelajaran'] = $totalMapel['total'] ?? 0;
        } catch (Exception $e) {
            // Tables might not exist yet
        }
        
        $data = [
            'title' => 'Laporan Tahunan - SIAKAD',
            'page_title' => 'Laporan Tahunan',
            'page' => 'reports',
            'user' => Auth::user(),
            'tahun' => $tahun,
            'stats' => $stats,
            'export' => $export
        ];
        
        // Export to PDF/Excel
        if ($export === 'pdf') {
            $this->exportTahunanPDF($stats, $tahun);
            return;
        } elseif ($export === 'excel') {
            $this->exportTahunanExcel($stats, $tahun);
            return;
        }
        
        $this->view->setLayout('default');
        $this->view('reports/tahunan', $data);
    }
    
    /**
     * Export functions (placeholder)
     */
    private function exportAbsensiPDF($data, $bulan)
    {
        // TODO: Implement PDF export
        header('Content-Type: application/pdf');
        echo "PDF Export untuk Absensi Siswa Bulan: $bulan";
        // Use library seperti TCPDF atau FPDF
    }
    
    private function exportAbsensiExcel($data, $bulan)
    {
        // TODO: Implement Excel export
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="absensi_siswa_' . $bulan . '.xls"');
        echo "Excel Export untuk Absensi Siswa Bulan: $bulan";
        // Use library seperti PhpSpreadsheet
    }
    
    private function exportNilaiPDF($data, $semester, $tahun)
    {
        // TODO: Implement PDF export
        header('Content-Type: application/pdf');
        echo "PDF Export untuk Nilai Siswa Semester: $semester Tahun: $tahun";
    }
    
    private function exportNilaiExcel($data, $semester, $tahun)
    {
        // TODO: Implement Excel export
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="nilai_siswa_' . $semester . '_' . $tahun . '.xls"');
        echo "Excel Export untuk Nilai Siswa Semester: $semester Tahun: $tahun";
    }
    
    private function exportKehadiranGuruPDF($data, $bulan)
    {
        // TODO: Implement PDF export
        header('Content-Type: application/pdf');
        echo "PDF Export untuk Kehadiran Guru Bulan: $bulan";
    }
    
    private function exportKehadiranGuruExcel($data, $bulan)
    {
        // TODO: Implement Excel export
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="kehadiran_guru_' . $bulan . '.xls"');
        echo "Excel Export untuk Kehadiran Guru Bulan: $bulan";
    }
    
    private function exportBulananPDF($data, $bulan)
    {
        // TODO: Implement PDF export
        header('Content-Type: application/pdf');
        echo "PDF Export untuk Laporan Bulanan: $bulan";
    }
    
    private function exportBulananExcel($data, $bulan)
    {
        // TODO: Implement Excel export
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="laporan_bulanan_' . $bulan . '.xls"');
        echo "Excel Export untuk Laporan Bulanan: $bulan";
    }
    
    private function exportTahunanPDF($data, $tahun)
    {
        // TODO: Implement PDF export
        header('Content-Type: application/pdf');
        echo "PDF Export untuk Laporan Tahunan: $tahun";
    }
    
    private function exportTahunanExcel($data, $tahun)
    {
        // TODO: Implement Excel export
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="laporan_tahunan_' . $tahun . '.xls"');
        echo "Excel Export untuk Laporan Tahunan: $tahun";
    }
}

