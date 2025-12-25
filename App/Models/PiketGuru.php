<?php
/**
 * PiketGuru Model (Jadwal Piket Guru)
 * Menangani data jadwal piket guru
 */

class PiketGuru extends Model
{
    protected $table = 'jadwal_piket_guru';
    
    /**
     * Get all jadwal piket dengan detail guru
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
                    // Field dengan table prefix (contoh: jpg.guru_id, u.nama)
                    // Parameter binding tidak bisa menggunakan titik, jadi ganti dengan underscore
                    $paramName = str_replace('.', '_', $key);
                    $whereParts[] = "{$key} = :{$paramName}";
                    $params[$paramName] = $value;
                } else {
                    // Field tanpa prefix (default ke jpg table)
                    $whereParts[] = "jpg.{$key} = :{$key}";
                    $params[$key] = $value;
                }
            }
            $where = 'WHERE ' . implode(' AND ', $whereParts);
        }
        
        $query = "SELECT 
                    jpg.id,
                    jpg.guru_id,
                    jpg.hari,
                    jpg.tahun_ajaran,
                    jpg.semester,
                    jpg.status,
                    jpg.created_at,
                    jpg.updated_at,
                    u.nama as nama_guru,
                    u.nomor_hp,
                    u.email,
                    u.jenis_user
                  FROM {$this->table} jpg
                  JOIN users u ON jpg.guru_id = u.id
                  {$where}
                  ORDER BY 
                    FIELD(jpg.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'),
                    u.nama";
        
        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get jadwal piket by ID
     * @param int $id ID
     * @return array|false
     */
    public function getById($id)
    {
        $result = $this->getAllWithDetails(['jpg.id' => $id]);
        return !empty($result) ? $result[0] : false;
    }
    
    /**
     * Get jadwal piket by hari
     * @param string $hari Hari (Senin, Selasa, dll)
     * @param string|null $tahunAjaran Tahun Ajaran
     * @param string|null $semester Semester
     * @return array
     */
    public function getByHari($hari, $tahunAjaran = null, $semester = null)
    {
        $conditions = ['jpg.hari' => $hari];
        if ($tahunAjaran) {
            $conditions['jpg.tahun_ajaran'] = $tahunAjaran;
        }
        if ($semester) {
            $conditions['jpg.semester'] = $semester;
        }
        return $this->getAllWithDetails($conditions);
    }
    
    /**
     * Get jadwal piket by guru ID
     * @param int $guruId Guru ID
     * @param string|null $tahunAjaran Tahun Ajaran
     * @param string|null $semester Semester
     * @return array
     */
    public function getByGuruId($guruId, $tahunAjaran = null, $semester = null)
    {
        $conditions = ['jpg.guru_id' => $guruId];
        if ($tahunAjaran) {
            $conditions['jpg.tahun_ajaran'] = $tahunAjaran;
        }
        if ($semester) {
            $conditions['jpg.semester'] = $semester;
        }
        return $this->getAllWithDetails($conditions);
    }
    
    /**
     * Get jadwal piket dalam format grid berdasarkan hari
     * @param string $tahunAjaran Tahun Ajaran
     * @param string $semester Semester
     * @return array Array dengan key hari
     */
    public function getPiketGrid($tahunAjaran, $semester)
    {
        $piket = $this->getAllWithDetails([
            'jpg.tahun_ajaran' => $tahunAjaran,
            'jpg.semester' => $semester,
            'jpg.status' => 'aktif'
        ]);
        
        $grid = [];
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        foreach ($hariList as $hari) {
            $grid[$hari] = [];
        }
        
        foreach ($piket as $item) {
            if ($item['status'] === 'aktif') {
                $grid[$item['hari']][] = $item;
            }
        }
        
        return $grid;
    }
    
    /**
     * Check apakah guru sudah memiliki jadwal piket pada hari tertentu
     * @param int $guruId Guru ID
     * @param string $hari Hari
     * @param string $tahunAjaran Tahun Ajaran
     * @param string $semester Semester
     * @param int|null $excludeId ID untuk exclude (untuk update)
     * @return bool
     */
    public function isExists($guruId, $hari, $tahunAjaran, $semester, $excludeId = null)
    {
        $query = "SELECT COUNT(*) as count 
                  FROM {$this->table} 
                  WHERE guru_id = :guru_id 
                  AND hari = :hari 
                  AND tahun_ajaran = :tahun_ajaran 
                  AND semester = :semester";
        
        $params = [
            'guru_id' => $guruId,
            'hari' => $hari,
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester
        ];
        
        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $stmt = $this->db->query($query, $params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return ($result['count'] ?? 0) > 0;
    }
    
    /**
     * Create jadwal piket
     * @param array $data Data jadwal piket
     * @return int|false ID yang baru dibuat atau false jika gagal
     */
    public function createPiket($data)
    {
        // Validate required fields
        if (empty($data['guru_id']) || empty($data['hari'])) {
            return false;
        }
        
        // Set default tahun ajaran jika tidak ada
        if (empty($data['tahun_ajaran'])) {
            $currentYear = date('Y');
            $data['tahun_ajaran'] = $currentYear . '/' . ($currentYear + 1);
        }
        
        // Set default semester jika tidak ada
        if (empty($data['semester'])) {
            $data['semester'] = '1';
        }
        
        // Check apakah sudah ada
        if ($this->isExists($data['guru_id'], $data['hari'], $data['tahun_ajaran'], $data['semester'])) {
            return false; // Sudah ada
        }
        
        return $this->create($data);
    }
    
    /**
     * Update jadwal piket
     * @param int $id ID
     * @param array $data Data jadwal piket
     * @return bool
     */
    public function updatePiket($id, $data)
    {
        // Get existing data
        $existing = $this->find($id);
        if (!$existing) {
            return false;
        }
        
        // Validate required fields
        if (empty($data['guru_id']) || empty($data['hari'])) {
            return false;
        }
        
        // Set default tahun ajaran jika tidak ada
        if (empty($data['tahun_ajaran'])) {
            $currentYear = date('Y');
            $data['tahun_ajaran'] = $currentYear . '/' . ($currentYear + 1);
        }
        
        // Set default semester jika tidak ada
        if (empty($data['semester'])) {
            $data['semester'] = '1';
        }
        
        // Check apakah sudah ada (selain record ini)
        if ($this->isExists($data['guru_id'], $data['hari'], $data['tahun_ajaran'], $data['semester'], $id)) {
            return false; // Sudah ada
        }
        
        return $this->update($id, $data);
    }
}

