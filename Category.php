<?php

class Category extends Model {
    protected $table = 'categories';
    protected $primaryKey = 'Category_ID';
    
    public function findByName($name) {
        $sql = "SELECT * FROM {$this->table} WHERE Category_Name = ?";
        $stmt = $this->db->executeQuery($sql, [$name], 's');
        return $this->db->fetchOne($stmt);
    }
    
    public function getAllWithItemCount() {
        $sql = "SELECT c.*, COUNT(i.Item_ID) as item_count 
                FROM {$this->table} c 
                LEFT JOIN items i ON c.Category_ID = i.Category_ID AND i.Approval_Status = 'approved'
                GROUP BY c.Category_ID 
                ORDER BY c.Category_Name";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchAll($stmt);
    }
    
    public function getPopularCategories($limit = 10) {
        $sql = "SELECT c.*, COUNT(i.Item_ID) as item_count 
                FROM {$this->table} c 
                LEFT JOIN items i ON c.Category_ID = i.Category_ID AND i.Approval_Status = 'approved'
                GROUP BY c.Category_ID 
                ORDER BY item_count DESC 
                LIMIT {$limit}";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchAll($stmt);
    }
    
    public function createIfNotExists($name) {
        $existing = $this->findByName($name);
        if ($existing) {
            return $existing['Category_ID'];
        }
        
        return $this->create(['Category_Name' => $name]);
    }
}
