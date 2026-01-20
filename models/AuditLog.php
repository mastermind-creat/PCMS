<?php
/**
 * AuditLog Model
 * Handles audit logging for accountability
 */

require_once __DIR__ . '/../core/Model.php';

class AuditLog extends Model {
    protected $table = 'audit_logs';
    
    /**
     * Log an action
     */
    public function log($userId, $action, $tableName = null, $recordId = null, $description = null) {
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'description' => $description,
            'ip_address' => getClientIp(),
            'user_agent' => getUserAgent()
        ];
        
        return $this->create($data);
    }
    
    /**
     * Get logs with user information
     */
    public function getLogsWithUsers($limit = 100, $offset = 0) {
        $sql = "SELECT al.*, CONCAT(u.first_name, ' ', u.last_name) as user_name, u.email
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                ORDER BY al.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->query($sql, [$limit, $offset]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get logs by user
     */
    public function getLogsByUser($userId, $limit = 50) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?";
        $stmt = $this->query($sql, [$userId, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get logs by action
     */
    public function getLogsByAction($action, $limit = 50) {
        $sql = "SELECT al.*, CONCAT(u.first_name, ' ', u.last_name) as user_name
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE al.action = ?
                ORDER BY al.created_at DESC
                LIMIT ?";
        $stmt = $this->query($sql, [$action, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get logs by date range
     */
    public function getLogsByDateRange($startDate, $endDate) {
        $sql = "SELECT al.*, CONCAT(u.first_name, ' ', u.last_name) as user_name
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE DATE(al.created_at) BETWEEN ? AND ?
                ORDER BY al.created_at DESC";
        $stmt = $this->query($sql, [$startDate, $endDate]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get filtered logs with user information
     */
    public function getFilteredLogs($filters = [], $limit = 100) {
        $sql = "SELECT al.*, CONCAT(u.first_name, ' ', u.last_name) as user_name, u.email
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (al.action LIKE ? OR al.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $search = "%{$filters['search']}%";
            array_push($params, $search, $search, $search, $search);
        }

        if (!empty($filters['user_id'])) {
            $sql .= " AND al.user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (!empty($filters['action'])) {
            $sql .= " AND al.action = ?";
            $params[] = $filters['action'];
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $sql .= " AND DATE(al.created_at) BETWEEN ? AND ?";
            array_push($params, $filters['start_date'], $filters['end_date']);
        }

        $sql .= " ORDER BY al.created_at DESC LIMIT ?";
        $params[] = (int)$limit;

        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
}
