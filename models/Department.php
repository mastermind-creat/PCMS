<?php
/**
 * Department Model
 */

require_once __DIR__ . '/../core/Model.php';

class Department extends Model {
    protected $table = 'departments';
    
    /**
     * Get all active departments
     */
    public function getActiveDepartments() {
        return $this->all('name', 'ASC');
    }
    
    /**
     * Get department with user count
     */
    public function getDepartmentsWithUserCount() {
        $sql = "SELECT d.*, COUNT(u.id) as user_count
                FROM {$this->table} d
                LEFT JOIN users u ON d.id = u.department_id
                GROUP BY d.id
                ORDER BY d.name ASC";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
}
