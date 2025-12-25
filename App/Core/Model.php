<?php
/**
 * Base Model Class
 * Semua model harus extends class ini
 */

class Model
{
    protected $db;
    protected $table;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get semua data
     * @return array
     */
    public function all()
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Find data by ID
     * @param int $id ID data
     * @return array|false
     */
    public function find($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->query($query, ['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Find data by kondisi
     * @param array $conditions Kondisi WHERE
     * @return array|false
     */
    public function findBy($conditions)
    {
        $where = [];
        $params = [];
        
        foreach ($conditions as $key => $value) {
            $where[] = "{$key} = :{$key}";
            $params[$key] = $value;
        }
        
        $whereClause = implode(' AND ', $where);
        $query = "SELECT * FROM {$this->table} WHERE {$whereClause} LIMIT 1";
        $stmt = $this->db->query($query, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get data dengan kondisi
     * @param array $conditions Kondisi WHERE
     * @return array
     */
    public function where($conditions)
    {
        $where = [];
        $params = [];
        
        foreach ($conditions as $key => $value) {
            $where[] = "{$key} = :{$key}";
            $params[$key] = $value;
        }
        
        $whereClause = implode(' AND ', $where);
        $query = "SELECT * FROM {$this->table} WHERE {$whereClause}";
        $stmt = $this->db->query($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Insert data
     * @param array $data Data yang akan diinsert
     * @return int|false Last insert ID atau false jika gagal
     */
    public function create($data)
    {
        $fields = array_keys($data);
        $values = ':' . implode(', :', $fields);
        $fields = implode(', ', $fields);
        
        $query = "INSERT INTO {$this->table} ({$fields}) VALUES ({$values})";
        $params = [];
        foreach ($data as $key => $value) {
            $params[$key] = $value;
        }
        
        $result = $this->db->query($query, $params);
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    /**
     * Update data
     * @param int $id ID data
     * @param array $data Data yang akan diupdate
     * @return bool
     */
    public function update($id, $data)
    {
        $set = [];
        $params = ['id' => $id];
        
        foreach ($data as $key => $value) {
            $set[] = "{$key} = :{$key}";
            $params[$key] = $value;
        }
        
        $setClause = implode(', ', $set);
        $query = "UPDATE {$this->table} SET {$setClause} WHERE id = :id";
        
        return $this->db->query($query, $params);
    }
    
    /**
     * Delete data
     * @param int $id ID data
     * @return bool
     */
    public function delete($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->db->query($query, ['id' => $id]);
    }
    
    /**
     * Count data
     * @param array|null $conditions Kondisi WHERE (optional)
     * @return int
     */
    public function count($conditions = null)
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];
        
        if ($conditions) {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "{$key} = :{$key}";
                $params[$key] = $value;
            }
            $whereClause = implode(' AND ', $where);
            $query .= " WHERE {$whereClause}";
        }
        
        $stmt = $this->db->query($query, $params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }
}

