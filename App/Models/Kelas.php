<?php
/**
 * Kelas Model
 * Menangani data kelas
 */

class Kelas extends Model
{
    protected $table = 'kelas';
    
    /**
     * Get kelas dengan wali kelas
     * @return array
     */
    public function getAllWithWali()
    {
        $query = "SELECT k.*, u.nama as wali_kelas_nama
                  FROM {$this->table} k
                  LEFT JOIN users u ON k.wali_kelas_id = u.id
                  ORDER BY k.tingkat, k.nama_kelas";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get kelas dengan jumlah siswa
     * @return array
     */
    public function getAllWithStudentCount()
    {
        $query = "SELECT k.*, 
                  u.nama as wali_kelas_nama,
                  COUNT(s.id) as total_siswa
                  FROM {$this->table} k
                  LEFT JOIN users u ON k.wali_kelas_id = u.id
                  LEFT JOIN siswa s ON k.id = s.kelas_id AND s.status = 'aktif'
                  GROUP BY k.id
                  ORDER BY k.tingkat, k.nama_kelas";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get kelas by tingkat
     * @param string $tingkat Tingkat (7, 8, 9)
     * @return array
     */
    public function getByTingkat($tingkat)
    {
        return $this->where(['tingkat' => $tingkat, 'status' => 'aktif']);
    }
    
    /**
     * Get siswa dalam kelas
     * @param int $kelasId Kelas ID
     * @return array
     */
    public function getStudents($kelasId)
    {
        $query = "SELECT * FROM siswa WHERE kelas_id = :kelas_id AND status = 'aktif' ORDER BY nama";
        $stmt = $this->db->query($query, ['kelas_id' => $kelasId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Check jika nama kelas sudah ada
     * @param string $namaKelas Nama kelas
     * @param string $tahunAjaran Tahun ajaran
     * @param int $excludeId ID untuk exclude (untuk update)
     * @return bool
     */
    public function isNamaKelasExists($namaKelas, $tahunAjaran, $excludeId = null)
    {
        $query = "SELECT id FROM {$this->table} 
                  WHERE nama_kelas = :nama_kelas AND tahun_ajaran = :tahun_ajaran";
        $params = ['nama_kelas' => $namaKelas, 'tahun_ajaran' => $tahunAjaran];
        
        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($query, $params);
        return $result !== false;
    }
}

