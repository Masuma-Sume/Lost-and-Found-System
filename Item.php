<?php

class Item extends Model {
    protected $table = 'items';
    protected $primaryKey = 'Item_ID';
    
    public function findByType($type, $limit = null) {
        $sql = "SELECT i.*, c.Category_Name, u.Name as User_Name 
                FROM {$this->table} i 
                LEFT JOIN categories c ON i.Category_ID = c.Category_ID 
                LEFT JOIN user u ON i.User_ID = u.User_ID 
                WHERE i.Item_Type = ? AND i.Approval_Status = 'approved'
                ORDER BY i.Date_Reported DESC";
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        $stmt = $this->db->executeQuery($sql, [$type], 's');
        return $this->db->fetchAll($stmt);
    }
    
    public function findByUser($userId) {
        $sql = "SELECT i.*, c.Category_Name 
                FROM {$this->table} i 
                LEFT JOIN categories c ON i.Category_ID = c.Category_ID 
                WHERE i.User_ID = ? 
                ORDER BY i.Date_Reported DESC";
        $stmt = $this->db->executeQuery($sql, [$userId], 's');
        return $this->db->fetchAll($stmt);
    }
    
    public function findByCategory($categoryId, $type = null) {
        $sql = "SELECT i.*, c.Category_Name, u.Name as User_Name 
                FROM {$this->table} i 
                LEFT JOIN categories c ON i.Category_ID = c.Category_ID 
                LEFT JOIN user u ON i.User_ID = u.User_ID 
                WHERE i.Category_ID = ? AND i.Approval_Status = 'approved'";
        
        $params = [$categoryId];
        $types = 's';
        
        if ($type) {
            $sql .= " AND i.Item_Type = ?";
            $params[] = $type;
            $types .= 's';
        }
        
        $sql .= " ORDER BY i.Date_Reported DESC";
        
        $stmt = $this->db->executeQuery($sql, $params, $types);
        return $this->db->fetchAll($stmt);
    }
    
    public function search($query, $filters = []) {
        $sql = "SELECT i.*, c.Category_Name, u.Name as User_Name 
                FROM {$this->table} i 
                LEFT JOIN categories c ON i.Category_ID = c.Category_ID 
                LEFT JOIN user u ON i.User_ID = u.User_ID 
                WHERE i.Approval_Status = 'approved'";
        
        $params = [];
        $types = '';
        
        // Text search
        if (!empty($query)) {
            $sql .= " AND (i.Item_Name LIKE ? OR i.Description LIKE ? OR i.Location LIKE ?)";
            $searchTerm = "%{$query}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
            $types .= 'sss';
        }
        
        // Apply filters
        if (!empty($filters['type'])) {
            $sql .= " AND i.Item_Type = ?";
            $params[] = $filters['type'];
            $types .= 's';
        }
        
        if (!empty($filters['category'])) {
            $sql .= " AND i.Category_ID = ?";
            $params[] = $filters['category'];
            $types .= 's';
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND i.Status = ?";
            $params[] = $filters['status'];
            $types .= 's';
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND i.Date_Reported >= ?";
            $params[] = $filters['date_from'];
            $types .= 's';
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND i.Date_Reported <= ?";
            $params[] = $filters['date_to'];
            $types .= 's';
        }
        
        $sql .= " ORDER BY i.Date_Reported DESC";
        
        $stmt = $this->db->executeQuery($sql, $params, $types);
        return $this->db->fetchAll($stmt);
    }
    
    public function getPendingApproval() {
        $sql = "SELECT i.*, c.Category_Name, u.Name as User_Name 
                FROM {$this->table} i 
                LEFT JOIN categories c ON i.Category_ID = c.Category_ID 
                LEFT JOIN user u ON i.User_ID = u.User_ID 
                WHERE i.Approval_Status = 'pending'
                ORDER BY i.Date_Reported ASC";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchAll($stmt);
    }
    
    public function updateApprovalStatus($itemId, $status, $adminId = null) {
        $allowedStatuses = ['pending', 'approved', 'rejected'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }
        
        $data = ['Approval_Status' => $status];
        if ($adminId) {
            $data['Approved_By'] = $adminId;
            $data['Approved_At'] = date('Y-m-d H:i:s');
        }
        
        return $this->update($itemId, $data);
    }
    
    public function updateStatus($itemId, $status) {
        $allowedStatuses = ['open', 'claimed', 'closed', 'expired'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }
        
        return $this->update($itemId, ['Status' => $status]);
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                    COUNT(*) as total_items,
                    SUM(CASE WHEN Item_Type = 'lost' THEN 1 ELSE 0 END) as lost_count,
                    SUM(CASE WHEN Item_Type = 'found' THEN 1 ELSE 0 END) as found_count,
                    SUM(CASE WHEN Status = 'open' THEN 1 ELSE 0 END) as open_count,
                    SUM(CASE WHEN Status = 'claimed' THEN 1 ELSE 0 END) as claimed_count,
                    SUM(CASE WHEN Status = 'closed' THEN 1 ELSE 0 END) as closed_count,
                    SUM(CASE WHEN Approval_Status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN Approval_Status = 'approved' THEN 1 ELSE 0 END) as approved_count
                FROM {$this->table}";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchOne($stmt);
    }
    
    public function getHotspots($limit = 10) {
        $sql = "SELECT Location, COUNT(*) as item_count, 
                       AVG(Latitude) as avg_lat, AVG(Longitude) as avg_lng
                FROM {$this->table} 
                WHERE Approval_Status = 'approved' AND Latitude IS NOT NULL AND Longitude IS NOT NULL
                GROUP BY Location 
                ORDER BY item_count DESC 
                LIMIT {$limit}";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchAll($stmt);
    }
}
