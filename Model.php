<?php

abstract class Model {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->executeQuery($sql, [$id], 's');
        return $this->db->fetchOne($stmt);
    }
    
    public function findAll($conditions = [], $orderBy = null, $limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];
        $types = '';
        
        if (!empty($conditions)) {
            $whereClause = [];
            foreach ($conditions as $field => $value) {
                $whereClause[] = "{$field} = ?";
                $params[] = $value;
                $types .= 's';
            }
            $sql .= " WHERE " . implode(' AND ', $whereClause);
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        $stmt = $this->db->executeQuery($sql, $params, $types);
        return $this->db->fetchAll($stmt);
    }
    
    public function create($data) {
        $fields = array_keys($data);
        $placeholders = str_repeat('?,', count($fields) - 1) . '?';
        $types = str_repeat('s', count($fields));
        
        $sql = "INSERT INTO {$this->table} (" . implode(',', $fields) . ") VALUES ({$placeholders})";
        $stmt = $this->db->executeQuery($sql, array_values($data), $types);
        
        return $this->db->getConnection()->insert_id;
    }
    
    public function update($id, $data) {
        $fields = array_keys($data);
        $setClause = implode(' = ?, ', $fields) . ' = ?';
        $types = str_repeat('s', count($fields)) . 's';
        
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = ?";
        $params = array_merge(array_values($data), [$id]);
        
        $stmt = $this->db->executeQuery($sql, $params, $types);
        return $stmt->affected_rows > 0;
    }
    
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->executeQuery($sql, [$id], 's');
        return $stmt->affected_rows > 0;
    }
    
    public function count($conditions = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];
        $types = '';
        
        if (!empty($conditions)) {
            $whereClause = [];
            foreach ($conditions as $field => $value) {
                $whereClause[] = "{$field} = ?";
                $params[] = $value;
                $types .= 's';
            }
            $sql .= " WHERE " . implode(' AND ', $whereClause);
        }
        
        $stmt = $this->db->executeQuery($sql, $params, $types);
        $result = $this->db->fetchOne($stmt);
        return $result['count'] ?? 0;
    }
    
    public function exists($conditions) {
        return $this->count($conditions) > 0;
    }
    
    protected function executeCustomQuery($sql, $params = [], $types = '') {
        $stmt = $this->db->executeQuery($sql, $params, $types);
        return $this->db->fetchAll($stmt);
    }
    
    protected function executeCustomQuerySingle($sql, $params = [], $types = '') {
        $stmt = $this->db->executeQuery($sql, $params, $types);
        return $this->db->fetchOne($stmt);
    }
}
