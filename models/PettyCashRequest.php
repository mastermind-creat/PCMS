<?php
/**
 * PettyCashRequest Model
 */

require_once __DIR__ . '/../core/Model.php';

class PettyCashRequest extends Model {
    protected $table = 'petty_cash_requests';
    
    /**
     * Create request with auto-generated request number
     */
    public function createRequest($data) {
        // Generate unique request number
        do {
            $requestNumber = generateRequestNumber();
            $existing = $this->findByRequestNumber($requestNumber);
        } while ($existing);
        
        $data['request_number'] = $requestNumber;
        $data['status'] = STATUS_PENDING;
        
        return $this->create($data);
    }
    
    /**
     * Find by request number
     */
    public function findByRequestNumber($requestNumber) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE request_number = ?", [$requestNumber]);
        return $stmt->fetch();
    }
    
    /**
     * Get requests with related data
     */
    public function getRequestsWithDetails($filters = []) {
        $sql = "SELECT pcr.*, 
                CONCAT(u.first_name, ' ', u.last_name) as requester_name,
                d.name as department_name,
                c.name as category_name
                FROM {$this->table} pcr
                LEFT JOIN users u ON pcr.user_id = u.id
                LEFT JOIN departments d ON pcr.department_id = d.id
                LEFT JOIN categories c ON pcr.category_id = c.id
                WHERE 1=1";
        
        $params = [];
        
        if (isset($filters['status'])) {
            $sql .= " AND pcr.status = ?";
            $params[] = $filters['status'];
        }
        
        if (isset($filters['user_id'])) {
            $sql .= " AND pcr.user_id = ?";
            $params[] = $filters['user_id'];
        }
        
        if (isset($filters['department_id'])) {
            $sql .= " AND pcr.department_id = ?";
            $params[] = $filters['department_id'];
        }
        
        if (isset($filters['category_id'])) {
            $sql .= " AND pcr.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (isset($filters['start_date'])) {
            $sql .= " AND pcr.request_date >= ?";
            $params[] = $filters['start_date'];
        }
        
        if (isset($filters['end_date'])) {
            $sql .= " AND pcr.request_date <= ?";
            $params[] = $filters['end_date'];
        }
        
        $sql .= " ORDER BY pcr.created_at DESC";
        
        if (isset($filters['limit'])) {
            $sql .= " LIMIT ?";
            $params[] = $filters['limit'];
        }
        
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get request by ID with details
     */
    public function getRequestWithDetails($id) {
        $sql = "SELECT pcr.*, 
                CONCAT(u.first_name, ' ', u.last_name) as requester_name,
                u.email as requester_email,
                u.phone as requester_phone,
                d.name as department_name,
                c.name as category_name
                FROM {$this->table} pcr
                LEFT JOIN users u ON pcr.user_id = u.id
                LEFT JOIN departments d ON pcr.department_id = d.id
                LEFT JOIN categories c ON pcr.category_id = c.id
                WHERE pcr.id = ?";
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    /**
     * Update request status
     */
    public function updateStatus($id, $status) {
        return $this->update($id, ['status' => $status]);
    }
    
    /**
     * Get requests by status
     */
    public function getByStatus($status) {
        return $this->getRequestsWithDetails(['status' => $status]);
    }
    
    /**
     * Get user requests
     */
    public function getUserRequests($userId) {
        return $this->getRequestsWithDetails(['user_id' => $userId]);
    }
    
    /**
     * Get department requests
     */
    public function getDepartmentRequests($departmentId) {
        return $this->getRequestsWithDetails(['department_id' => $departmentId]);
    }
    
    /**
     * Get statistics
     */
    public function getStatistics($filters = []) {
        $sql = "SELECT 
                COUNT(*) as total_requests,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_count,
                COUNT(CASE WHEN status = 'approved' THEN 1 END) as approved_count,
                COUNT(CASE WHEN status = 'rejected' THEN 1 END) as rejected_count,
                COUNT(CASE WHEN status = 'disbursed' THEN 1 END) as disbursed_count,
                COALESCE(SUM(amount), 0) as total_amount,
                COALESCE(SUM(CASE WHEN status = 'approved' THEN amount ELSE 0 END), 0) as approved_amount,
                COALESCE(SUM(CASE WHEN status = 'disbursed' THEN amount ELSE 0 END), 0) as disbursed_amount
                FROM {$this->table}
                WHERE 1=1";
        
        $params = [];
        
        if (isset($filters['start_date'])) {
            $sql .= " AND request_date >= ?";
            $params[] = $filters['start_date'];
        }
        
        if (isset($filters['end_date'])) {
            $sql .= " AND request_date <= ?";
            $params[] = $filters['end_date'];
        }
        
        if (isset($filters['department_id'])) {
            $sql .= " AND department_id = ?";
            $params[] = $filters['department_id'];
        }
        
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
}
