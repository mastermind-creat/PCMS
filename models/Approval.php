<?php
/**
 * Approval Model
 */

require_once __DIR__ . '/../core/Model.php';

class Approval extends Model {
    protected $table = 'approvals';
    
    /**
     * Create approval record
     */
    public function createApproval($requestId, $approverId, $status, $comments = null) {
        $data = [
            'request_id' => $requestId,
            'approver_id' => $approverId,
            'status' => $status,
            'comments' => $comments
        ];
        
        return $this->create($data);
    }
    
    /**
     * Get approval by request ID
     */
    public function getByRequestId($requestId) {
        $sql = "SELECT a.*, CONCAT(u.first_name, ' ', u.last_name) as approver_name
                FROM {$this->table} a
                LEFT JOIN users u ON a.approver_id = u.id
                WHERE a.request_id = ?";
        $stmt = $this->query($sql, [$requestId]);
        return $stmt->fetch();
    }
    
    /**
     * Get approvals by approver
     */
    public function getByApprover($approverId) {
        $sql = "SELECT a.*, pcr.request_number, pcr.amount, pcr.purpose
                FROM {$this->table} a
                LEFT JOIN petty_cash_requests pcr ON a.request_id = pcr.id
                WHERE a.approver_id = ?
                ORDER BY a.approved_at DESC";
        $stmt = $this->query($sql, [$approverId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Check if request is approved
     */
    public function isRequestApproved($requestId) {
        $approval = $this->getByRequestId($requestId);
        return $approval && $approval['status'] === 'approved';
    }
}
