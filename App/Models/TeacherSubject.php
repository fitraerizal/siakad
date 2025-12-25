<?php
/**
 * TeacherSubject Model
 * Menangani data guru mata pelajaran (guru_mata_pelajaran)
 */

class TeacherSubject extends Model
{
    protected $table = 'guru_mata_pelajaran';
    
    /**
     * Get all data mengajar dengan detail guru, mata pelajaran, dan kelas
     * @param array $conditions Kondisi WHERE (optional)
     * @return array
     */
    public function getAllWithDetails($conditions = [])
    {
        $where = '';
        $params = [];
        
        if (!empty($conditions)) {
            $whereParts = [];
            foreach ($conditions as $key => $value) {
                if (strpos($key, '.') !== false) {
                    // Field dengan table prefix (contoh: gmp.id, u.nama, k.tingkat)
                    // Parameter binding tidak bisa menggunakan titik, jadi ganti dengan underscore
                    $paramName = str_replace('.', '_', $key);
                    $whereParts[] = "{$key} = :{$paramName}";
                    $params[$paramName] = $value;
                } else {
                    // Field tanpa prefix (default ke gmp table)
                    $whereParts[] = "gmp.{$key} = :{$key}";
                    $params[$key] = $value;
                }
            }
            $where = 'WHERE ' . implode(' AND ', $whereParts);
        }
        
        $query = "SELECT 
                    gmp.id,
                    gmp.guru_id,
                    gmp.mata_pelajaran_id,
                    gmp.kelas_id,
                    gmp.tahun_ajaran,
                    gmp.created_at,
                    u.nama as nama_guru,
                    u.nomor_hp,
                    u.email,
                    m.kode_mapel,
                    m.nama_mapel,
                    m.kelompok,
                    k.nama_kelas,
                    k.tingkat
                  FROM {$this->table} gmp
                  JOIN users u ON gmp.guru_id = u.id
                  JOIN mata_pelajaran m ON gmp.mata_pelajaran_id = m.id
                  LEFT JOIN kelas k ON gmp.kelas_id = k.id
                  {$where}
                  ORDER BY u.nama, m.nama_mapel, k.tingkat, k.nama_kelas";
        
        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get data mengajar by guru ID
     * @param int $guruId Guru ID
     * @return array
     */
    public function getByGuruId($guruId)
    {
        return $this->getAllWithDetails(['gmp.guru_id' => $guruId]);
    }
    
    /**
     * Get data mengajar by mata pelajaran ID
     * @param int $mataPelajaranId Mata Pelajaran ID
     * @return array
     */
    public function getByMataPelajaranId($mataPelajaranId)
    {
        return $this->getAllWithDetails(['gmp.mata_pelajaran_id' => $mataPelajaranId]);
    }
    
    /**
     * Get data mengajar by kelas ID
     * @param int $kelasId Kelas ID
     * @return array
     */
    public function getByKelasId($kelasId)
    {
        return $this->getAllWithDetails(['gmp.kelas_id' => $kelasId]);
    }
    
    /**
     * Get data mengajar by ID
     * @param int $id ID
     * @return array|false
     */
    public function getById($id)
    {
        $result = $this->getAllWithDetails(['gmp.id' => $id]);
        return !empty($result) ? $result[0] : false;
    }
    
    /**
     * Check jika kombinasi guru, mata pelajaran, kelas, dan tahun ajaran sudah ada
     * @param int $guruId Guru ID
     * @param int $mataPelajaranId Mata Pelajaran ID
     * @param int|null $kelasId Kelas ID (bisa null untuk semua kelas)
     * @param string $tahunAjaran Tahun Ajaran
     * @param int|null $excludeId ID untuk exclude (untuk update)
     * @return bool
     */
    public function isExists($guruId, $mataPelajaranId, $kelasId, $tahunAjaran, $excludeId = null)
    {
        // Handle NULL kelas_id properly
        if ($kelasId === null) {
            $query = "SELECT id FROM {$this->table} 
                      WHERE guru_id = :guru_id 
                      AND mata_pelajaran_id = :mata_pelajaran_id 
                      AND kelas_id IS NULL
                      AND tahun_ajaran = :tahun_ajaran";
            $params = [
                'guru_id' => $guruId,
                'mata_pelajaran_id' => $mataPelajaranId,
                'tahun_ajaran' => $tahunAjaran
            ];
        } else {
            $query = "SELECT id FROM {$this->table} 
                      WHERE guru_id = :guru_id 
                      AND mata_pelajaran_id = :mata_pelajaran_id 
                      AND kelas_id = :kelas_id
                      AND tahun_ajaran = :tahun_ajaran";
            $params = [
                'guru_id' => $guruId,
                'mata_pelajaran_id' => $mataPelajaranId,
                'kelas_id' => $kelasId,
                'tahun_ajaran' => $tahunAjaran
            ];
        }
        
        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($query, $params);
        return $result !== false;
    }
    
    /**
     * Create data mengajar
     * @param array $data Data mengajar
     * @return int|false ID yang baru dibuat atau false jika gagal
     */
    public function createTeaching($data)
    {
        // Validate required fields
        if (empty($data['guru_id']) || empty($data['mata_pelajaran_id'])) {
            return false;
        }
        
        // Set default tahun ajaran jika tidak ada
        if (empty($data['tahun_ajaran'])) {
            $data['tahun_ajaran'] = date('Y') . '/' . (date('Y') + 1);
        }
        
        // Kelas ID bisa null (untuk mengajar semua kelas)
        $kelasId = !empty($data['kelas_id']) ? $data['kelas_id'] : null;
        
        // Check if already exists
        if ($this->isExists($data['guru_id'], $data['mata_pelajaran_id'], $kelasId, $data['tahun_ajaran'])) {
            return false; // Already exists
        }
        
        return $this->create([
            'guru_id' => $data['guru_id'],
            'mata_pelajaran_id' => $data['mata_pelajaran_id'],
            'kelas_id' => $kelasId,
            'tahun_ajaran' => $data['tahun_ajaran']
        ]);
    }
    
    /**
     * Update data mengajar
     * @param int $id ID
     * @param array $data Data mengajar
     * @return bool
     */
    public function updateTeaching($id, $data)
    {
        // Get existing data
        $existing = $this->find($id);
        if (!$existing) {
            return false;
        }
        
        // Validate required fields
        if (empty($data['guru_id']) || empty($data['mata_pelajaran_id'])) {
            return false;
        }
        
        // Set default tahun ajaran jika tidak ada
        if (empty($data['tahun_ajaran'])) {
            $data['tahun_ajaran'] = date('Y') . '/' . (date('Y') + 1);
        }
        
        // Kelas ID bisa null (untuk mengajar semua kelas)
        $kelasId = !empty($data['kelas_id']) ? $data['kelas_id'] : null;
        
        // Check if combination already exists (exclude current ID)
        if ($this->isExists($data['guru_id'], $data['mata_pelajaran_id'], $kelasId, $data['tahun_ajaran'], $id)) {
            return false; // Already exists
        }
        
        return $this->update($id, [
            'guru_id' => $data['guru_id'],
            'mata_pelajaran_id' => $data['mata_pelajaran_id'],
            'kelas_id' => $kelasId,
            'tahun_ajaran' => $data['tahun_ajaran']
        ]);
    }
}

