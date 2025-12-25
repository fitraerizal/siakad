<?php
/**
 * Teacher Model
 * Menangani data guru (extends User dengan jenis_user = 'guru')
 */

class Teacher extends Model
{
    protected $table = 'users';
    
    /**
     * Get all teachers dengan roles
     * @param array $conditions Kondisi WHERE (optional)
     * @return array
     */
    public function getAllWithRoles($conditions = [])
    {
        $where = "jenis_user = 'guru'";
        $params = [];
        
        if (!empty($conditions)) {
            foreach ($conditions as $key => $value) {
                $where .= " AND {$key} = :{$key}";
                $params[$key] = $value;
            }
        }
        
        $query = "SELECT u.*, 
                  GROUP_CONCAT(r.nama_role SEPARATOR ', ') as roles
                  FROM {$this->table} u
                  LEFT JOIN user_roles ur ON u.id = ur.user_id
                  LEFT JOIN roles r ON ur.role_id = r.id
                  WHERE {$where}
                  GROUP BY u.id
                  ORDER BY u.nama";
        
        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get teacher by ID
     * @param int $id Teacher ID
     * @return array|false
     */
    public function getById($id)
    {
        $user = $this->find($id);
        if ($user && $user['jenis_user'] === 'guru') {
            return $user;
        }
        return false;
    }
    
    /**
     * Get teacher roles
     * @param int $teacherId Teacher ID
     * @return array
     */
    public function getRoles($teacherId)
    {
        $query = "SELECT r.* FROM roles r
                  JOIN user_roles ur ON r.id = ur.role_id
                  WHERE ur.user_id = :teacher_id";
        
        $stmt = $this->db->query($query, ['teacher_id' => $teacherId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Check jika nomor HP sudah ada
     * @param string $nomorHp Nomor HP
     * @param int $excludeId ID untuk exclude (untuk update)
     * @return bool
     */
    public function isNomorHpExists($nomorHp, $excludeId = null)
    {
        $query = "SELECT id FROM {$this->table} 
                  WHERE nomor_hp = :nomor_hp AND jenis_user = 'guru'";
        $params = ['nomor_hp' => $nomorHp];
        
        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($query, $params);
        return $result !== false;
    }
    
    /**
     * Get teachers by role
     * @param string $roleName Nama role
     * @return array
     */
    public function getByRole($roleName)
    {
        $query = "SELECT u.* FROM {$this->table} u
                  JOIN user_roles ur ON u.id = ur.user_id
                  JOIN roles r ON ur.role_id = r.id
                  WHERE u.jenis_user = 'guru' 
                  AND u.status = 'aktif'
                  AND r.nama_role = :role_name
                  GROUP BY u.id
                  ORDER BY u.nama";
        
        $stmt = $this->db->query($query, ['role_name' => $roleName]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

