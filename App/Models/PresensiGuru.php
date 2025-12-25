<?php
/**
 * Presensi Guru Model
 * Menangani data presensi untuk guru/staf
 */

class PresensiGuru extends Model
{
    protected $table = 'presensi_guru';
    
    /**
     * Get presensi by user ID and tanggal
     * @param int $userId User ID
     * @param string $tanggal Tanggal (Y-m-d)
     * @return array|false
     */
    public function getByUserAndTanggal($userId, $tanggal)
    {
        return $this->findBy([
            'user_id' => $userId,
            'tanggal' => $tanggal
        ]);
    }
    
    /**
     * Get presensi masuk hari ini
     * @param int $userId User ID
     * @return array|false
     */
    public function getPresensiMasukHariIni($userId)
    {
        $tanggal = date('Y-m-d');
        $presensi = $this->getByUserAndTanggal($userId, $tanggal);
        
        if ($presensi && !empty($presensi['waktu_masuk'])) {
            return $presensi;
        }
        
        return false;
    }
    
    /**
     * Get presensi pulang hari ini
     * @param int $userId User ID
     * @return array|false
     */
    public function getPresensiPulangHariIni($userId)
    {
        $tanggal = date('Y-m-d');
        $presensi = $this->getByUserAndTanggal($userId, $tanggal);
        
        if ($presensi && !empty($presensi['waktu_pulang'])) {
            return $presensi;
        }
        
        return false;
    }
    
    /**
     * Get presensi hari ini (masuk dan pulang)
     * @param int $userId User ID
     * @return array|false
     */
    public function getPresensiHariIni($userId)
    {
        $tanggal = date('Y-m-d');
        return $this->getByUserAndTanggal($userId, $tanggal);
    }
    
    /**
     * Get riwayat presensi user
     * @param int $userId User ID
     * @param int $limit Limit hasil
     * @param int $offset Offset
     * @return array
     */
    public function getRiwayatPresensi($userId, $limit = 100, $offset = 0)
    {
        $query = "SELECT * FROM {$this->table} 
                  WHERE user_id = :user_id 
                  ORDER BY tanggal DESC, created_at DESC 
                  LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        
        $stmt = $this->db->query($query, [
            'user_id' => $userId
        ]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get total presensi user
     * @param int $userId User ID
     * @return int
     */
    public function getTotalPresensi($userId)
    {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = :user_id",
            ['user_id' => $userId]
        );
        
        return $result['total'] ?? 0;
    }
    
    /**
     * Create or update presensi masuk
     * @param int $userId User ID
     * @param string $waktu Waktu masuk (H:i:s)
     * @param string $status Status (hadir, terlambat)
     * @param string|null $latitude Latitude
     * @param string|null $longitude Longitude
     * @return int|false Presensi ID or false
     */
    public function presensiMasuk($userId, $waktu, $status = 'hadir', $latitude = null, $longitude = null)
    {
        $tanggal = date('Y-m-d');
        
        // Cek apakah sudah ada presensi hari ini
        $existing = $this->getByUserAndTanggal($userId, $tanggal);
        
        if ($existing) {
            // Update presensi masuk
            $updated = $this->update($existing['id'], [
                'waktu_masuk' => $waktu,
                'status_masuk' => $status,
                'latitude_masuk' => $latitude,
                'longitude_masuk' => $longitude,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            return $updated ? $existing['id'] : false;
        } else {
            // Create new presensi
            $presensiId = $this->create([
                'user_id' => $userId,
                'tanggal' => $tanggal,
                'waktu_masuk' => $waktu,
                'status_masuk' => $status,
                'latitude_masuk' => $latitude,
                'longitude_masuk' => $longitude
            ]);
            
            return $presensiId;
        }
    }
    
    /**
     * Update presensi pulang
     * @param int $userId User ID
     * @param string $waktu Waktu pulang (H:i:s)
     * @param string $status Status (hadir)
     * @param string|null $latitude Latitude
     * @param string|null $longitude Longitude
     * @return bool
     */
    public function presensiPulang($userId, $waktu, $status = 'hadir', $latitude = null, $longitude = null)
    {
        $tanggal = date('Y-m-d');
        
        // Cek apakah sudah ada presensi hari ini
        $existing = $this->getByUserAndTanggal($userId, $tanggal);
        
        if ($existing) {
            // Update presensi pulang
            return $this->update($existing['id'], [
                'waktu_pulang' => $waktu,
                'status_pulang' => $status,
                'latitude_pulang' => $latitude,
                'longitude_pulang' => $longitude,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            // Create new presensi dengan hanya waktu pulang
            $presensiId = $this->create([
                'user_id' => $userId,
                'tanggal' => $tanggal,
                'waktu_pulang' => $waktu,
                'status_pulang' => $status,
                'latitude_pulang' => $latitude,
                'longitude_pulang' => $longitude
            ]);
            
            return $presensiId ? true : false;
        }
    }
    
    /**
     * Check apakah user sudah presensi masuk hari ini
     * @param int $userId User ID
     * @return bool
     */
    public function sudahPresensiMasuk($userId)
    {
        $presensi = $this->getPresensiMasukHariIni($userId);
        return $presensi !== false;
    }
    
    /**
     * Check apakah user sudah presensi pulang hari ini
     * @param int $userId User ID
     * @return bool
     */
    public function sudahPresensiPulang($userId)
    {
        $presensi = $this->getPresensiPulangHariIni($userId);
        return $presensi !== false;
    }
}

