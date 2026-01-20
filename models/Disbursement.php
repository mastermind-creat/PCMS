<?php
/**
 * Disbursement Model
 */

require_once __DIR__ . '/../core/Model.php';

class Disbursement extends Model {
    protected $table = 'disbursements';
    
    /**
     * Create disbursement
     */
    public function createDisbursement($data) {
        return $this->create($data);
    }
    
    /**
     * Get disbursements with details
     */
    public function getDisbursementsWithDetails($filters = []) {
        $sql = "SELECT d.*, 
                pcr.request_number,
                pcr.purpose,
                CONCAT(u.first_name, ' ', u.last_name) as requester_name,
                CONCAT(disbursed.first_name, ' ', disbursed.last_name) as disbursed_by_name,
                CONCAT(approver.first_name, ' ', approver.last_name) as approved_by_name,
                dept.name as department_name,
                cat.name as category_name
                FROM {$this->table} d
                LEFT JOIN petty_cash_requests pcr ON d.request_id = pcr.id
                LEFT JOIN users u ON pcr.user_id = u.id
                LEFT JOIN users disbursed ON d.disbursed_by = disbursed.id
                LEFT JOIN approvals app ON (pcr.id = app.request_id AND app.status = 'approved')
                LEFT JOIN users approver ON app.approver_id = approver.id
                LEFT JOIN departments dept ON pcr.department_id = dept.id
                LEFT JOIN categories cat ON pcr.category_id = cat.id
                WHERE 1=1";
        
        $params = [];
        
        if (isset($filters['start_date'])) {
            $sql .= " AND d.disbursement_date >= ?";
            $params[] = $filters['start_date'];
        }
        
        if (isset($filters['end_date'])) {
            $sql .= " AND d.disbursement_date <= ?";
            $params[] = $filters['end_date'];
        }
        
        if (isset($filters['department_id'])) {
            $sql .= " AND pcr.department_id = ?";
            $params[] = $filters['department_id'];
        }
        
        $sql .= " ORDER BY d.disbursement_date DESC";
        
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get disbursement by request ID
     */
    public function getByRequestId($requestId) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE request_id = ?", [$requestId]);
        return $stmt->fetch();
    }
    
    /**
     * Get total disbursed amount
     */
    public function getTotalDisbursed($filters = []) {
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (isset($filters['start_date'])) {
            $sql .= " AND disbursement_date >= ?";
            $params[] = $filters['start_date'];
        }
        
        if (isset($filters['end_date'])) {
            $sql .= " AND disbursement_date <= ?";
            $params[] = $filters['end_date'];
        }
        
        $stmt = $this->query($sql, $params);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Get disbursements by category
     */
    public function getDisbursementsByCategory($filters = []) {
        $sql = "SELECT c.name as category_name, 
                COUNT(d.id) as count,
                COALESCE(SUM(d.amount), 0) as total_amount
                FROM {$this->table} d
                LEFT JOIN petty_cash_requests pcr ON d.request_id = pcr.id
                LEFT JOIN categories c ON pcr.category_id = c.id
                WHERE 1=1";
        
        $params = [];
        
        if (isset($filters['start_date'])) {
            $sql .= " AND d.disbursement_date >= ?";
            $params[] = $filters['start_date'];
        }
        
        if (isset($filters['end_date'])) {
            $sql .= " AND d.disbursement_date <= ?";
            $params[] = $filters['end_date'];
        }

        if (isset($filters['department_id'])) {
            $sql .= " AND pcr.department_id = ?";
            $params[] = $filters['department_id'];
        }
        
        $sql .= " GROUP BY c.id ORDER BY total_amount DESC";
        
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get disbursements by department
     */
    public function getDisbursementsByDepartment($filters = []) {
        $sql = "SELECT dept.name as department_name, 
                COUNT(d.id) as count,
                COALESCE(SUM(d.amount), 0) as total_amount
                FROM {$this->table} d
                LEFT JOIN petty_cash_requests pcr ON d.request_id = pcr.id
                LEFT JOIN departments dept ON pcr.department_id = dept.id
                WHERE 1=1";
        
        $params = [];
        
        if (isset($filters['start_date'])) {
            $sql .= " AND d.disbursement_date >= ?";
            $params[] = $filters['start_date'];
        }
        
        if (isset($filters['end_date'])) {
            $sql .= " AND d.disbursement_date <= ?";
            $params[] = $filters['end_date'];
        }

        if (isset($filters['department_id'])) {
            $sql .= " AND pcr.department_id = ?";
            $params[] = $filters['department_id'];
        }
        
        $sql .= " GROUP BY dept.id ORDER BY total_amount DESC";
        
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
}
