<?php

class Notification extends Model {
    protected $table = 'notifications';
    protected $primaryKey = 'Notification_ID';
    
    public function findByUser($userId, $unreadOnly = false) {
        $sql = "SELECT * FROM {$this->table} WHERE User_ID = ?";
        $params = [$userId];
        $types = 's';
        
        if ($unreadOnly) {
            $sql .= " AND Is_Read = 0";
        }
        
        $sql .= " ORDER BY Created_At DESC";
        
        $stmt = $this->db->executeQuery($sql, $params, $types);
        return $this->db->fetchAll($stmt);
    }
    
    public function getUnreadCount($userId) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE User_ID = ? AND Is_Read = 0";
        $stmt = $this->db->executeQuery($sql, [$userId], 's');
        $result = $this->db->fetchOne($stmt);
        return $result['count'] ?? 0;
    }
    
    public function markAsRead($userId, $notificationIds = null) {
        if ($notificationIds) {
            $placeholders = str_repeat('?,', count($notificationIds) - 1) . '?';
            $sql = "UPDATE {$this->table} SET Is_Read = 1 WHERE User_ID = ? AND Notification_ID IN ({$placeholders})";
            $params = array_merge([$userId], $notificationIds);
            $types = 's' . str_repeat('i', count($notificationIds));
        } else {
            $sql = "UPDATE {$this->table} SET Is_Read = 1 WHERE User_ID = ?";
            $params = [$userId];
            $types = 's';
        }
        
        $stmt = $this->db->executeQuery($sql, $params, $types);
        return $stmt->affected_rows > 0;
    }
    
    public function sendToAllUsers($senderId, $itemId, $itemName, $itemType, $location) {
        try {
            // Get all active users except sender
            $userModel = new User();
            $users = $userModel->getActiveUsers();
            
            if (empty($users)) {
                return true;
            }
            
            $typeText = ($itemType === 'lost') ? 'lost' : 'found';
            $message = "A new {$typeText} item has been reported: \"{$itemName}\" at {$location}";
            
            $success = true;
            foreach ($users as $user) {
                if ($user['User_ID'] !== $senderId) {
                    $result = $this->create([
                        'User_ID' => $user['User_ID'],
                        'Item_ID' => $itemId,
                        'Type' => 'system',
                        'Message' => $message,
                        'Is_Read' => 0
                    ]);
                    
                    if (!$result) {
                        $success = false;
                    }
                }
            }
            
            return $success;
        } catch (Exception $e) {
            error_log("Send notification to all users error: " . $e->getMessage());
            return false;
        }
    }
    
    public function sendToUser($userId, $itemId, $type, $message) {
        $data = [
            'User_ID' => $userId,
            'Type' => $type,
            'Message' => $message,
            'Is_Read' => 0
        ];
        
        if ($itemId) {
            $data['Item_ID'] = $itemId;
        }
        
        return $this->create($data);
    }
    
    public function getRecentNotifications($userId, $limit = 10) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE User_ID = ? 
                ORDER BY Created_At DESC 
                LIMIT {$limit}";
        $stmt = $this->db->executeQuery($sql, [$userId], 's');
        return $this->db->fetchAll($stmt);
    }
    
    public function deleteOldNotifications($daysOld = 30) {
        $sql = "DELETE FROM {$this->table} 
                WHERE Created_At < DATE_SUB(NOW(), INTERVAL ? DAY)";
        $stmt = $this->db->executeQuery($sql, [$daysOld], 'i');
        return $stmt->affected_rows;
    }
}
