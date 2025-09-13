<?php

class Claim extends Model {
    protected $table = 'claims';
    protected $primaryKey = 'Claim_ID';
    
    public function findByItem($itemId) {
        $sql = "SELECT c.*, u.Name as Claimant_Name, u.Email as Claimant_Email, u.Contact_No as Claimant_Contact,
                       i.Item_Name, i.Item_Type, i.User_ID as Item_Owner_ID
                FROM {$this->table} c 
                LEFT JOIN user u ON c.User_ID = u.User_ID 
                LEFT JOIN items i ON c.Item_ID = i.Item_ID 
                WHERE c.Item_ID = ? 
                ORDER BY c.Claim_Date DESC";
        $stmt = $this->db->executeQuery($sql, [$itemId], 's');
        return $this->db->fetchAll($stmt);
    }
    
    public function findByUser($userId) {
        $sql = "SELECT c.*, i.Item_Name, i.Item_Type, i.Location, i.Image_URL
                FROM {$this->table} c 
                LEFT JOIN items i ON c.Item_ID = i.Item_ID 
                WHERE c.User_ID = ? 
                ORDER BY c.Claim_Date DESC";
        $stmt = $this->db->executeQuery($sql, [$userId], 's');
        return $this->db->fetchAll($stmt);
    }
    
    public function getPendingReview() {
        $sql = "SELECT c.*, u.Name as Claimant_Name, u.Email as Claimant_Email,
                       i.Item_Name, i.Item_Type, i.Location, i.User_ID as Item_Owner_ID
                FROM {$this->table} c 
                LEFT JOIN user u ON c.User_ID = u.User_ID 
                LEFT JOIN items i ON c.Item_ID = i.Item_ID 
                WHERE c.Status = 'pending'
                ORDER BY c.Claim_Date ASC";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchAll($stmt);
    }
    
    public function updateStatus($claimId, $status, $adminId = null) {
        $allowedStatuses = ['pending', 'approved', 'rejected'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }
        
        $data = ['Status' => $status];
        if ($adminId) {
            $data['Reviewed_By'] = $adminId;
            $data['Reviewed_At'] = date('Y-m-d H:i:s');
        }
        
        return $this->update($claimId, $data);
    }
    
    public function updateVerificationScore($claimId, $score) {
        return $this->update($claimId, ['Verification_Score' => $score]);
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                    COUNT(*) as total_claims,
                    SUM(CASE WHEN Status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN Status = 'approved' THEN 1 ELSE 0 END) as approved_count,
                    SUM(CASE WHEN Status = 'rejected' THEN 1 ELSE 0 END) as rejected_count,
                    AVG(Verification_Score) as avg_verification_score
                FROM {$this->table}";
        $stmt = $this->db->executeQuery($sql);
        return $this->db->fetchOne($stmt);
    }
    
    public function calculateSimilarityScore($claimId) {
        // Get claim details
        $claim = $this->find($claimId);
        if (!$claim) return 0;
        
        // Get item details
        $itemModel = new Item();
        $item = $itemModel->find($claim['Item_ID']);
        if (!$item) return 0;
        
        $claimAnswers = json_decode($claim['Verification_Answers'], true);
        if (!is_array($claimAnswers)) return 0;
        
        $totalScore = 0;
        $maxScore = 0;
        $answeredCount = 0;
        
        // Count answered fields
        $answerFields = ['color', 'brand', 'distinguishing_features', 'approximate_value', 'date_lost'];
        foreach ($answerFields as $field) {
            if (!empty($claimAnswers[$field])) {
                $answeredCount++;
            }
        }
        
        // Color similarity (25%)
        if (!empty($claimAnswers['color']) && !empty($item['Color'])) {
            similar_text(
                strtolower(trim($claimAnswers['color'])),
                strtolower(trim($item['Color'])),
                $colorPercent
            );
            $totalScore += ($colorPercent * 0.25);
            $maxScore += 25;
        }
        
        // Brand similarity (20%)
        if (!empty($claimAnswers['brand']) && !empty($item['Brand'])) {
            similar_text(
                strtolower(trim($claimAnswers['brand'])),
                strtolower(trim($item['Brand'])),
                $brandPercent
            );
            $totalScore += ($brandPercent * 0.20);
            $maxScore += 20;
        }
        
        // Distinguishing features similarity (30%)
        if (!empty($claimAnswers['distinguishing_features']) && !empty($item['Distinguishing_Features'])) {
            similar_text(
                strtolower(trim($claimAnswers['distinguishing_features'])),
                strtolower(trim($item['Distinguishing_Features'])),
                $featuresPercent
            );
            $totalScore += ($featuresPercent * 0.30);
            $maxScore += 30;
        }
        
        // Value similarity (15%)
        if (!empty($claimAnswers['approximate_value']) && !empty($item['Approximate_Value'])) {
            similar_text(
                strtolower(trim($claimAnswers['approximate_value'])),
                strtolower(trim($item['Approximate_Value'])),
                $valuePercent
            );
            $totalScore += ($valuePercent * 0.15);
            $maxScore += 15;
        }
        
        // Date similarity (10%)
        if (!empty($claimAnswers['date_lost']) && !empty($item['Date_Lost'])) {
            $claimDate = strtotime($claimAnswers['date_lost']);
            $itemDate = strtotime($item['Date_Lost']);
            
            if ($claimDate && $itemDate) {
                $dateDiff = abs($claimDate - $itemDate);
                $daysDiff = $dateDiff / (60 * 60 * 24);
                
                if ($daysDiff <= 7) {
                    $datePercent = 100;
                } elseif ($daysDiff <= 30) {
                    $datePercent = 70;
                } elseif ($daysDiff <= 90) {
                    $datePercent = 40;
                } else {
                    $datePercent = 10;
                }
                
                $totalScore += ($datePercent * 0.10);
                $maxScore += 10;
            }
        }
        
        // Calculate final percentage
        if ($maxScore > 0) {
            $finalPercentage = round(($totalScore / $maxScore) * 100);
            $finalPercentage = min(100, max(0, $finalPercentage));
            
            if ($finalPercentage === 0 && $answeredCount === 1) {
                return 2;
            }
            return $finalPercentage;
        }
        
        if ($answeredCount === 1) {
            return 2;
        }
        return 0;
    }
}
