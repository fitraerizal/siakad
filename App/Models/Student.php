<?php
/**
 * Student Model
 * Menangani data siswa
 */

class Student extends Model
{
    protected $table = 'siswa';
    
    /**
     * Get siswa dengan kelas
     * @param array $conditions Kondisi WHERE (optional)
     * @return array
     */
    public function getAllWithClass($conditions = [])
    {
        $where = '';
        $params = [];
        
        if (!empty($conditions)) {
            $whereParts = [];
            foreach ($conditions as $key => $value) {
                $field = str_replace('s.', '', $key);
                $whereParts[] = "s.{$field} = :{$field}";
                $params[$field] = $value;
            }
            $where = 'WHERE ' . implode(' AND ', $whereParts);
        }
        
        $query = "SELECT s.*, k.nama_kelas, k.tingkat
                  FROM {$this->table} s
                  LEFT JOIN kelas k ON s.kelas_id = k.id
                  {$where}
                  ORDER BY k.tingkat, k.nama_kelas, s.nama";
        
        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Find siswa by NIS
     * @param string $nis NIS
     * @return array|false
     */
    public function findByNis($nis)
    {
        return $this->findBy(['nis' => $nis]);
    }
    
    /**
     * Find siswa by NISN
     * @param string $nisn NISN
     * @return array|false
     */
    public function findByNisn($nisn)
    {
        return $this->findBy(['nisn' => $nisn]);
    }
    
    /**
     * Get siswa by kelas
     * @param int $kelasId Kelas ID
     * @return array
     */
    public function getByKelas($kelasId)
    {
        return $this->where(['kelas_id' => $kelasId, 'status' => 'aktif']);
    }
    
    /**
     * Check jika NIS sudah ada
     * @param string $nis NIS
     * @param int $excludeId ID untuk exclude (untuk update)
     * @return bool
     */
    public function isNisExists($nis, $excludeId = null)
    {
        $query = "SELECT id FROM {$this->table} WHERE nis = :nis";
        $params = ['nis' => $nis];
        
        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($query, $params);
        return $result !== false;
    }
    
    /**
     * Get absensi siswa
     * @param int $siswaId Siswa ID
     * @param string $bulan Format: Y-m
     * @return array
     */
    public function getAbsensi($siswaId, $bulan = null)
    {
        $query = "SELECT * FROM absensi WHERE siswa_id = :siswa_id";
        $params = ['siswa_id' => $siswaId];
        
        if ($bulan) {
            $bulanParts = explode('-', $bulan);
            $tahun = $bulanParts[0];
            $month = $bulanParts[1];
            $query .= " AND YEAR(tanggal) = :tahun AND MONTH(tanggal) = :bulan";
            $params['tahun'] = $tahun;
            $params['bulan'] = $month;
        }
        
        $query .= " ORDER BY tanggal DESC";
        
        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get nilai siswa
     * @param int $siswaId Siswa ID
     * @param string $semester Semester (1 atau 2)
     * @param string $tahunAjaran Tahun ajaran
     * @return array
     */
    public function getNilai($siswaId, $semester = null, $tahunAjaran = null)
    {
        $query = "SELECT n.*, m.kode_mapel, m.nama_mapel
                  FROM nilai n
                  JOIN mata_pelajaran m ON n.mata_pelajaran_id = m.id
                  WHERE n.siswa_id = :siswa_id";
        $params = ['siswa_id' => $siswaId];
        
        if ($semester) {
            $query .= " AND n.semester = :semester";
            $params['semester'] = $semester;
        }
        
        if ($tahunAjaran) {
            $query .= " AND n.tahun_ajaran = :tahun_ajaran";
            $params['tahun_ajaran'] = $tahunAjaran;
        }
        
        $query .= " ORDER BY m.nama_mapel";
        
        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

