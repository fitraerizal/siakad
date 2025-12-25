<?php
/**
 * User Model
 * Menangani data user dan authentication
 */

class User extends Model
{
    protected $table = 'users';
    
    /**
     * Find user by nomor HP
     * @param string $nomorHp Nomor HP
     * @return array|false
     */
    public function findByNomorHp($nomorHp)
    {
        return $this->findBy(['nomor_hp' => $nomorHp]);
    }
    
    /**
     * Find user by username
     * @param string $username Username
     * @return array|false
     */
    public function findByUsername($username)
    {
        return $this->findBy(['username' => $username]);
    }
    
    /**
     * Find user by username or nomor HP
     * @param string $identifier Username atau nomor HP
     * @return array|false
     */
    public function findByLogin($identifier)
    {
        // Cek apakah identifier adalah username (admin) atau nomor HP
        // Jika mengandung karakter non-numeric, kemungkinan username
        if (preg_match('/[^0-9]/', $identifier)) {
            // Username (admin)
            return $this->findByUsername($identifier);
        } else {
            // Nomor HP (user biasa)
            return $this->findByNomorHp($identifier);
        }
    }
    
    /**
     * Check jika user adalah admin
     * @param int $userId User ID
     * @return bool
     */
    public function isAdmin($userId)
    {
        $user = $this->find($userId);
        return $user && ($user['jenis_user'] ?? '') === 'admin';
    }
    
    /**
     * Verify password
     * @param string $password Password
     * @param string $hash Password hash
     * @return bool
     */
    public function verifyPassword($password, $hash)
    {
        return Password::verify($password, $hash);
    }
    
    /**
     * Get user roles
     * @param int $userId User ID
     * @return array
     */
    public function getRoles($userId)
    {
        $query = "SELECT r.nama_role 
                  FROM user_roles ur 
                  JOIN roles r ON ur.role_id = r.id 
                  WHERE ur.user_id = :user_id";
        
        $stmt = $this->db->query($query, ['user_id' => $userId]);
        $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_column($roles, 'nama_role');
    }
    
    /**
     * Get user dengan roles
     * @param int $userId User ID
     * @return array|false
     */
    public function getUserWithRoles($userId)
    {
        $user = $this->find($userId);
        
        if (!$user) {
            return false;
        }
        
        $user['roles'] = $this->getRoles($userId);
        
        return $user;
    }
    
    /**
     * Check jika user aktif
     * @param int $userId User ID
     * @return bool
     */
    public function isActive($userId)
    {
        $user = $this->find($userId);
        return $user && ($user['status'] ?? '') === 'aktif';
    }
    
    /**
     * Update last login
     * @param int $userId User ID
     * @return bool
     */
    public function updateLastLogin($userId)
    {
        return $this->update($userId, [
            'last_login' => date('Y-m-d H:i:s'),
            'last_login_ip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ]);
    }
    
    /**
     * Get all users dengan roles
     * @param array $conditions Kondisi WHERE (optional)
     * @return array
     */
    public function getAllWithRoles($conditions = [])
    {
        $where = '';
        $params = [];
        
        if (!empty($conditions)) {
            $whereParts = [];
            foreach ($conditions as $key => $value) {
                // Remove 'u.' prefix if exists
                $field = str_replace('u.', '', $key);
                $whereParts[] = "u.{$field} = :{$field}";
                $params[$field] = $value;
            }
            $where = 'WHERE ' . implode(' AND ', $whereParts);
        }
        
        $query = "SELECT u.*, 
                  GROUP_CONCAT(r.nama_role) as roles_list
                  FROM {$this->table} u
                  LEFT JOIN user_roles ur ON u.id = ur.user_id
                  LEFT JOIN roles r ON ur.role_id = r.id
                  {$where}
                  GROUP BY u.id
                  ORDER BY u.created_at DESC";
        
        $stmt = $this->db->query($query, $params);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Parse roles
        foreach ($users as &$user) {
            $user['roles'] = !empty($user['roles_list']) ? explode(',', $user['roles_list']) : [];
            unset($user['roles_list']);
        }
        
        return $users;
    }
    
    /**
     * Assign role ke user
     * @param int $userId User ID
     * @param int $roleId Role ID
     * @return bool
     */
    public function assignRole($userId, $roleId)
    {
        // Check jika role sudah di-assign
        $check = $this->db->fetch(
            "SELECT id FROM user_roles WHERE user_id = :user_id AND role_id = :role_id",
            ['user_id' => $userId, 'role_id' => $roleId]
        );
        
        if ($check) {
            return true; // Already assigned
        }
        
        $query = "INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)";
        return $this->db->query($query, ['user_id' => $userId, 'role_id' => $roleId]);
    }
    
    /**
     * Remove role dari user
     * @param int $userId User ID
     * @param int $roleId Role ID
     * @return bool
     */
    public function removeRole($userId, $roleId)
    {
        $query = "DELETE FROM user_roles WHERE user_id = :user_id AND role_id = :role_id";
        return $this->db->query($query, ['user_id' => $userId, 'role_id' => $roleId]);
    }
    
    /**
     * Update user roles
     * @param int $userId User ID
     * @param array $roleIds Array of role IDs
     * @return bool
     */
    public function updateRoles($userId, $roleIds)
    {
        // Delete existing roles
        $this->db->query("DELETE FROM user_roles WHERE user_id = :user_id", ['user_id' => $userId]);
        
        // Insert new roles
        foreach ($roleIds as $roleId) {
            $this->assignRole($userId, $roleId);
        }
        
        return true;
    }
    
    /**
     * Get all roles
     * @return array
     */
    public function getAllRoles()
    {
        $query = "SELECT * FROM roles ORDER BY nama_role";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

