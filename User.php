<?php

class User extends Model {
    protected $table = 'user';
    protected $primaryKey = 'User_ID';
    
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE Email = ?";
        $stmt = $this->db->executeQuery($sql, [$email], 's');
        return $this->db->fetchOne($stmt);
    }
    
    public function findByEmailAndRole($email, $role) {
        $sql = "SELECT * FROM {$this->table} WHERE Email = ? AND Role = ?";
        $stmt = $this->db->executeQuery($sql, [$email, $role], 'ss');
        return $this->db->fetchOne($stmt);
    }
    
    public function incrementLoginAttempts($userId) {
        $sql = "UPDATE {$this->table} SET Login_Attempts = Login_Attempts + 1, Last_Login_Attempt = NOW() WHERE User_ID = ?";
        $stmt = $this->db->executeQuery($sql, [$userId], 's');
        return $stmt->affected_rows > 0;
    }
    
    public function resetLoginAttempts($userId) {
        $sql = "UPDATE {$this->table} SET Login_Attempts = 0, Last_Login = NOW() WHERE User_ID = ?";
        $stmt = $this->db->executeQuery($sql, [$userId], 's');
        return $stmt->affected_rows > 0;
    }
    
    public function isAccountLocked($userId) {
        $sql = "SELECT Login_Attempts, Last_Login_Attempt FROM {$this->table} WHERE User_ID = ?";
        $stmt = $this->db->executeQuery($sql, [$userId], 's');
        $user = $this->db->fetchOne($stmt);
        
        if (!$user) return false;
        
        $maxAttempts = 5; // From config
        $lockoutTime = 900; // 15 minutes
        
        if ($user['Login_Attempts'] >= $maxAttempts) {
            $lastAttempt = strtotime($user['Last_Login_Attempt']);
            $timeSinceLastAttempt = time() - $lastAttempt;
            
            return $timeSinceLastAttempt < $lockoutTime;
        }
        
        return false;
    }
    
    public function updateProfile($userId, $data) {
        $allowedFields = ['Name', 'Contact_No', 'Profile_Photo'];
        $updateData = array_intersect_key($data, array_flip($allowedFields));
        
        if (empty($updateData)) {
            return false;
        }
        
        return $this->update($userId, $updateData);
    }
    
    public function getActiveUsers() {
        $sql = "SELECT * FROM {$this->table} WHERE Account_Status = 'active'";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchAll($stmt);
    }
    
    public function getUsersByRole($role) {
        return $this->findAll(['Role' => $role]);
    }
    
    public function updateAccountStatus($userId, $status) {
        $allowedStatuses = ['active', 'inactive', 'suspended'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }
        
        return $this->update($userId, ['Account_Status' => $status]);
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                    COUNT(*) as total_users,
                    SUM(CASE WHEN Role = 'admin' THEN 1 ELSE 0 END) as admin_count,
                    SUM(CASE WHEN Role = 'user' THEN 1 ELSE 0 END) as user_count,
                    SUM(CASE WHEN Account_Status = 'active' THEN 1 ELSE 0 END) as active_count,
                    SUM(CASE WHEN Account_Status = 'inactive' THEN 1 ELSE 0 END) as inactive_count,
                    SUM(CASE WHEN Account_Status = 'suspended' THEN 1 ELSE 0 END) as suspended_count
                FROM {$this->table}";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchOne($stmt);
    }
}
