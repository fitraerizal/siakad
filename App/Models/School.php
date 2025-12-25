<?php
/**
 * School Model
 * Menangani data sekolah
 */

class School extends Model
{
    protected $table = 'sekolah';
    
    /**
     * Get data sekolah (hanya 1 record)
     * @return array|false
     */
    public function getSchool()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id ASC LIMIT 1";
        $stmt = $this->db->query($query);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result : false;
    }
    
    /**
     * Update data sekolah
     * @param array $data Data sekolah
     * @return bool
     */
    public function updateSchool($data)
    {
        // Get existing school
        $school = $this->getSchool();
        
        if ($school) {
            // Update existing record
            return $this->update($school['id'], $data);
        } else {
            // Insert new record
            $data['id'] = 1; // Set ID to 1 for single record
            return $this->create($data) !== false;
        }
    }
    
    /**
     * Get school configuration as array (compatible with config format)
     * Mengambil semua data dari database, termasuk field presensi jika ada
     * @return array
     */
    public function getConfig()
    {
        $school = $this->getSchool();
        
        if (!$school) {
            // Return default values if no school data
            return [
                'nama_sekolah' => 'SMP Negeri 1 Wangi-Wangi Selatan',
                'logo_sekolah' => '',
                'nama_kepala_sekolah' => '',
                'nip_kepala_sekolah' => '',
                'alamat' => '',
                'telepon' => '',
                'email' => '',
                'website' => '',
                'latitude' => '',
                'longitude' => '',
                'radius_presensi' => 200,
                // Field presensi (jika ada di tabel)
                'timezone' => 'Asia/Jakarta',
                'presensi_masuk_mulai' => null,
                'presensi_masuk_selesai' => null,
                'presensi_masuk_batas_tepat_waktu' => null,
                'presensi_pulang_mulai' => null,
                'presensi_pulang_selesai' => null
            ];
        }
        
        // Convert to config format
        // Ensure latitude and longitude are properly converted to float (database might return as string)
        $latitude = isset($school['latitude']) && $school['latitude'] !== '' && $school['latitude'] !== null 
            ? (float)$school['latitude'] 
            : '';
        $longitude = isset($school['longitude']) && $school['longitude'] !== '' && $school['longitude'] !== null 
            ? (float)$school['longitude'] 
            : '';
        
        // Build config array dengan semua field dari database
        $config = [
            'nama_sekolah' => $school['nama_sekolah'] ?? '',
            'logo_sekolah' => $school['logo_sekolah'] ?? '',
            'nama_kepala_sekolah' => $school['nama_kepala_sekolah'] ?? '',
            'nip_kepala_sekolah' => $school['nip_kepala_sekolah'] ?? '',
            'alamat' => $school['alamat'] ?? '',
            'telepon' => $school['telepon'] ?? '',
            'email' => $school['email'] ?? '',
            'website' => $school['website'] ?? '',
            'latitude' => $latitude,
            'longitude' => $longitude,
            'radius_presensi' => isset($school['radius_presensi']) ? (int)$school['radius_presensi'] : 200
        ];
        
        // Include field presensi jika ada di tabel (dari ALTER TABLE sebelumnya)
        // Field ini digunakan untuk tab presensi, tapi juga perlu ada di getConfig() untuk konsistensi
        if (isset($school['timezone'])) {
            $config['timezone'] = $school['timezone'] ?? 'Asia/Jakarta';
        }
        if (isset($school['presensi_masuk_mulai'])) {
            $config['presensi_masuk_mulai'] = $school['presensi_masuk_mulai'] ?? null;
        }
        if (isset($school['presensi_masuk_selesai'])) {
            $config['presensi_masuk_selesai'] = $school['presensi_masuk_selesai'] ?? null;
        }
        if (isset($school['presensi_masuk_batas_tepat_waktu'])) {
            $config['presensi_masuk_batas_tepat_waktu'] = $school['presensi_masuk_batas_tepat_waktu'] ?? null;
        }
        if (isset($school['presensi_pulang_mulai'])) {
            $config['presensi_pulang_mulai'] = $school['presensi_pulang_mulai'] ?? null;
        }
        if (isset($school['presensi_pulang_selesai'])) {
            $config['presensi_pulang_selesai'] = $school['presensi_pulang_selesai'] ?? null;
        }
        
        return $config;
    }
}

