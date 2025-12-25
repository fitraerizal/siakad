<?php
/**
 * Role Model
 * Menangani data roles
 */

class Role extends Model
{
    protected $table = 'roles';
    
    /**
     * Get role by nama
     * @param string $namaRole Nama role
     * @return array|false
     */
    public function findByNama($namaRole)
    {
        return $this->findBy(['nama_role' => $namaRole]);
    }
    
    /**
     * Get users dengan role tertentu
     * @param int $roleId Role ID
     * @return array
     */
    public function getUsers($roleId)
    {
        $query = "SELECT u.* 
                  FROM users u
                  JOIN user_roles ur ON u.id = ur.user_id
                  WHERE ur.role_id = :role_id
                  ORDER BY u.nama";
        
        $stmt = $this->db->query($query, ['role_id' => $roleId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get role dengan jumlah users
     * @return array
     */
    public function getAllWithUserCount()
    {
        $query = "SELECT r.*, 
                  COUNT(ur.user_id) as total_users
                  FROM {$this->table} r
                  LEFT JOIN user_roles ur ON r.id = ur.role_id
                  GROUP BY r.id
                  ORDER BY r.nama_role";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Check jika role digunakan oleh user
     * @param int $roleId Role ID
     * @return bool
     */
    public function isUsed($roleId)
    {
        $query = "SELECT COUNT(*) as total FROM user_roles WHERE role_id = :role_id";
        $result = $this->db->fetch($query, ['role_id' => $roleId]);
        return ($result['total'] ?? 0) > 0;
    }
}

