<?php
/**
 * Subject Model (Mata Pelajaran)
 * Menangani data mata pelajaran
 */

class Subject extends Model
{
    protected $table = 'mata_pelajaran';
    
    /**
     * Find mata pelajaran by kode
     * @param string $kodeMapel Kode mata pelajaran
     * @return array|false
     */
    public function findByKode($kodeMapel)
    {
        return $this->findBy(['kode_mapel' => $kodeMapel]);
    }
    
    /**
     * Get mata pelajaran by kelompok (deprecated, use getByKategori instead)
     * @param string $kelompok Kelompok (A, B, C)
     * @return array
     */
    public function getByKelompok($kelompok)
    {
        return $this->where(['kelompok' => $kelompok, 'status' => 'aktif']);
    }
    
    /**
     * Get mata pelajaran by kategori
     * @param string $kategori Kategori (wajib, pilihan, muatan_lokal)
     * @return array
     */
    public function getByKategori($kategori)
    {
        return $this->where(['kelompok' => $kategori, 'status' => 'aktif']);
    }
    
    /**
     * Get mata pelajaran dengan jumlah guru
     * @return array
     */
    public function getAllWithTeacherCount()
    {
        $query = "SELECT m.*, 
                  COUNT(DISTINCT gmp.guru_id) as total_guru
                  FROM {$this->table} m
                  LEFT JOIN guru_mata_pelajaran gmp ON m.id = gmp.mata_pelajaran_id
                  GROUP BY m.id
                  ORDER BY m.kelompok, m.nama_mapel";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get guru yang mengajar mata pelajaran
     * @param int $mataPelajaranId Mata Pelajaran ID
     * @return array
     */
    public function getTeachers($mataPelajaranId)
    {
        $query = "SELECT u.*, gmp.kelas_id, k.nama_kelas
                  FROM users u
                  JOIN guru_mata_pelajaran gmp ON u.id = gmp.guru_id
                  LEFT JOIN kelas k ON gmp.kelas_id = k.id
                  WHERE gmp.mata_pelajaran_id = :mata_pelajaran_id
                  ORDER BY u.nama";
        
        $stmt = $this->db->query($query, ['mata_pelajaran_id' => $mataPelajaranId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Check jika kode mapel sudah ada
     * @param string $kodeMapel Kode mata pelajaran
     * @param int $excludeId ID untuk exclude (untuk update)
     * @return bool
     */
    public function isKodeMapelExists($kodeMapel, $excludeId = null)
    {
        $query = "SELECT id FROM {$this->table} WHERE kode_mapel = :kode_mapel";
        $params = ['kode_mapel' => $kodeMapel];
        
        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($query, $params);
        return $result !== false;
    }
}

