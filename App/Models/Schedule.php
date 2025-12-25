<?php
/**
 * Schedule Model (Jadwal Pelajaran)
 * Menangani data jadwal pelajaran
 */

class Schedule extends Model
{
    protected $table = 'jadwal_pelajaran';
    
    /**
     * Get all jadwal dengan detail kelas, mata pelajaran, dan guru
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
                    // Field dengan table prefix (contoh: jp.kelas_id, k.tingkat)
                    // Parameter binding tidak bisa menggunakan titik, jadi ganti dengan underscore
                    $paramName = str_replace('.', '_', $key);
                    $whereParts[] = "{$key} = :{$paramName}";
                    $params[$paramName] = $value;
                } else {
                    // Field tanpa prefix (default ke jp table)
                    $whereParts[] = "jp.{$key} = :{$key}";
                    $params[$key] = $value;
                }
            }
            $where = 'WHERE ' . implode(' AND ', $whereParts);
        }
        
        $query = "SELECT 
                    jp.id,
                    jp.kelas_id,
                    jp.mata_pelajaran_id,
                    jp.guru_id,
                    jp.hari,
                    jp.jam_mulai,
                    jp.jam_selesai,
                    jp.ruangan,
                    jp.tahun_ajaran,
                    jp.semester,
                    jp.status,
                    jp.created_at,
                    jp.updated_at,
                    k.nama_kelas,
                    k.tingkat,
                    m.kode_mapel,
                    m.nama_mapel,
                    m.kelompok,
                    u.nama as nama_guru,
                    u.nomor_hp
                  FROM {$this->table} jp
                  JOIN kelas k ON jp.kelas_id = k.id
                  JOIN mata_pelajaran m ON jp.mata_pelajaran_id = m.id
                  JOIN users u ON jp.guru_id = u.id
                  {$where}
                  ORDER BY 
                    FIELD(jp.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'),
                    jp.jam_mulai,
                    k.tingkat,
                    k.nama_kelas";
        
        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get jadwal by ID
     * @param int $id ID
     * @return array|false
     */
    public function getById($id)
    {
        $result = $this->getAllWithDetails(['jp.id' => $id]);
        return !empty($result) ? $result[0] : false;
    }
    
    /**
     * Get jadwal by kelas ID
     * @param int $kelasId Kelas ID
     * @param string|null $tahunAjaran Tahun Ajaran
     * @param string|null $semester Semester
     * @return array
     */
    public function getByKelasId($kelasId, $tahunAjaran = null, $semester = null)
    {
        $conditions = ['jp.kelas_id' => $kelasId];
        if ($tahunAjaran) {
            $conditions['jp.tahun_ajaran'] = $tahunAjaran;
        }
        if ($semester) {
            $conditions['jp.semester'] = $semester;
        }
        return $this->getAllWithDetails($conditions);
    }
    
    /**
     * Get jadwal by guru ID
     * @param int $guruId Guru ID
     * @param string|null $tahunAjaran Tahun Ajaran
     * @param string|null $semester Semester
     * @return array
     */
    public function getByGuruId($guruId, $tahunAjaran = null, $semester = null)
    {
        $conditions = ['jp.guru_id' => $guruId];
        if ($tahunAjaran) {
            $conditions['jp.tahun_ajaran'] = $tahunAjaran;
        }
        if ($semester) {
            $conditions['jp.semester'] = $semester;
        }
        return $this->getAllWithDetails($conditions);
    }
    
    /**
     * Get jadwal by hari
     * @param string $hari Hari (Senin, Selasa, dll)
     * @param string|null $tahunAjaran Tahun Ajaran
     * @param string|null $semester Semester
     * @return array
     */
    public function getByHari($hari, $tahunAjaran = null, $semester = null)
    {
        $conditions = ['jp.hari' => $hari];
        if ($tahunAjaran) {
            $conditions['jp.tahun_ajaran'] = $tahunAjaran;
        }
        if ($semester) {
            $conditions['jp.semester'] = $semester;
        }
        return $this->getAllWithDetails($conditions);
    }
    
    /**
     * Check konflik jadwal
     * @param int $kelasId Kelas ID
     * @param string $hari Hari
     * @param string $jamMulai Jam Mulai (time format)
     * @param string $jamSelesai Jam Selesai (time format)
     * @param string $tahunAjaran Tahun Ajaran
     * @param string $semester Semester
     * @param int|null $excludeId ID untuk exclude (untuk update)
     * @return array Array of conflicts (kelas, guru)
     */
    public function checkConflict($kelasId, $hari, $jamMulai, $jamSelesai, $tahunAjaran, $semester, $excludeId = null)
    {
        $conflicts = [];
        
        // Check konflik dengan kelas yang sama
        // Konflik terjadi jika ada overlap waktu (jam mulai/selesai saling bertumpukan)
        $queryKelas = "SELECT jp.*, k.nama_kelas, m.nama_mapel, u.nama as nama_guru
                      FROM {$this->table} jp
                      JOIN kelas k ON jp.kelas_id = k.id
                      JOIN mata_pelajaran m ON jp.mata_pelajaran_id = m.id
                      JOIN users u ON jp.guru_id = u.id
                      WHERE jp.kelas_id = :kelas_id
                      AND jp.hari = :hari
                      AND jp.tahun_ajaran = :tahun_ajaran
                      AND jp.semester = :semester
                      AND jp.status = 'aktif'
                      AND (
                          (jp.jam_mulai < :jam_selesai AND jp.jam_selesai > :jam_mulai)
                      )";
        
        $paramsKelas = [
            'kelas_id' => $kelasId,
            'hari' => $hari,
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai
        ];
        
        if ($excludeId) {
            $queryKelas .= " AND jp.id != :exclude_id";
            $paramsKelas['exclude_id'] = $excludeId;
        }
        
        $stmtKelas = $this->db->query($queryKelas, $paramsKelas);
        $conflictKelas = $stmtKelas->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($conflictKelas)) {
            $conflicts['kelas'] = $conflictKelas;
        }
        
        return $conflicts;
    }
    
    /**
     * Check konflik dengan guru yang sama
     * @param int $guruId Guru ID
     * @param string $hari Hari
     * @param string $jamMulai Jam Mulai (time format)
     * @param string $jamSelesai Jam Selesai (time format)
     * @param string $tahunAjaran Tahun Ajaran
     * @param string $semester Semester
     * @param int|null $excludeId ID untuk exclude (untuk update)
     * @return array Array of conflicts (guru)
     */
    public function checkGuruConflict($guruId, $hari, $jamMulai, $jamSelesai, $tahunAjaran, $semester, $excludeId = null)
    {
        // Check konflik dengan guru yang sama
        // Konflik terjadi jika ada overlap waktu (jam mulai/selesai saling bertumpukan)
        $queryGuru = "SELECT jp.*, k.nama_kelas, m.nama_mapel, u.nama as nama_guru
                      FROM {$this->table} jp
                      JOIN kelas k ON jp.kelas_id = k.id
                      JOIN mata_pelajaran m ON jp.mata_pelajaran_id = m.id
                      JOIN users u ON jp.guru_id = u.id
                      WHERE jp.guru_id = :guru_id
                      AND jp.hari = :hari
                      AND jp.tahun_ajaran = :tahun_ajaran
                      AND jp.semester = :semester
                      AND jp.status = 'aktif'
                      AND (
                          (jp.jam_mulai < :jam_selesai AND jp.jam_selesai > :jam_mulai)
                      )";
        
        $paramsGuru = [
            'guru_id' => $guruId,
            'hari' => $hari,
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai
        ];
        
        if ($excludeId) {
            $queryGuru .= " AND jp.id != :exclude_id";
            $paramsGuru['exclude_id'] = $excludeId;
        }
        
        $stmtGuru = $this->db->query($queryGuru, $paramsGuru);
        $conflictGuru = $stmtGuru->fetchAll(PDO::FETCH_ASSOC);
        
        return $conflictGuru;
    }
    
    /**
     * Create jadwal
     * @param array $data Data jadwal
     * @return int|false ID yang baru dibuat atau false jika gagal
     */
    public function createSchedule($data)
    {
        // Validate required fields
        if (empty($data['kelas_id']) || empty($data['mata_pelajaran_id']) || 
            empty($data['guru_id']) || empty($data['hari']) || 
            empty($data['jam_mulai']) || empty($data['jam_selesai'])) {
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
        
        // Check konflik
        $conflicts = $this->checkConflict(
            $data['kelas_id'],
            $data['hari'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $data['tahun_ajaran'],
            $data['semester']
        );
        
        if (!empty($conflicts['kelas'])) {
            return false; // Ada konflik
        }
        
        // Check konflik dengan guru
        $conflictGuru = $this->checkGuruConflict(
            $data['guru_id'],
            $data['hari'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $data['tahun_ajaran'],
            $data['semester']
        );
        
        if (!empty($conflictGuru)) {
            return false; // Ada konflik dengan guru
        }
        
        return $this->create($data);
    }
    
    /**
     * Update jadwal
     * @param int $id ID
     * @param array $data Data jadwal
     * @return bool
     */
    public function updateSchedule($id, $data)
    {
        // Get existing data
        $existing = $this->find($id);
        if (!$existing) {
            return false;
        }
        
        // Validate required fields
        if (empty($data['kelas_id']) || empty($data['mata_pelajaran_id']) || 
            empty($data['guru_id']) || empty($data['hari']) || 
            empty($data['jam_mulai']) || empty($data['jam_selesai'])) {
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
        
        // Check konflik
        $conflicts = $this->checkConflict(
            $data['kelas_id'],
            $data['hari'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $data['tahun_ajaran'],
            $data['semester'],
            $id
        );
        
        if (!empty($conflicts['kelas'])) {
            return false; // Ada konflik
        }
        
        // Check konflik dengan guru
        $conflictGuru = $this->checkGuruConflict(
            $data['guru_id'],
            $data['hari'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $data['tahun_ajaran'],
            $data['semester'],
            $id
        );
        
        if (!empty($conflictGuru)) {
            return false; // Ada konflik dengan guru
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Get jadwal dalam format grid untuk ditampilkan
     * @param int $kelasId Kelas ID
     * @param string $tahunAjaran Tahun Ajaran
     * @param string $semester Semester
     * @return array Array dengan key hari dan jam
     */
    public function getScheduleGrid($kelasId, $tahunAjaran, $semester)
    {
        $jadwal = $this->getByKelasId($kelasId, $tahunAjaran, $semester);
        
        $grid = [];
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        foreach ($hariList as $hari) {
            $grid[$hari] = [];
        }
        
        foreach ($jadwal as $item) {
            if ($item['status'] === 'aktif') {
                $key = $item['jam_mulai'] . '-' . $item['jam_selesai'];
                $grid[$item['hari']][$key] = $item;
            }
        }
        
        return $grid;
    }
}

