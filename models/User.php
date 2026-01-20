<?php
/**
 * User Model
 * Handles user-related database operations
 */

require_once __DIR__ . '/../core/Model.php';

class User extends Model {
    protected $table = 'users';
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE email = ?", [$email]);
        return $stmt->fetch();
    }
    
    /**
     * Create new user
     */
    public function createUser($data) {
        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        
        return $this->create($data);
    }
    
    /**
     * Verify user credentials
     */
    public function verifyCredentials($email, $password) {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        if (!password_verify($password, $user['password'])) {
            return false;
        }
        
        // Check if user is active
        if (!$user['is_active']) {
            return false;
        }
        
        return $user;
    }
    
    /**
     * Update last login
     */
    public function updateLastLogin($userId) {
        $sql = "UPDATE {$this->table} SET last_login = NOW() WHERE id = ?";
        return $this->query($sql, [$userId]);
    }
    
    /**
     * Get users by role
     */
    public function getUsersByRole($role) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE role = ? AND is_active = 1 ORDER BY first_name", [$role]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get users by department
     */
    public function getUsersByDepartment($departmentId) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE department_id = ? AND is_active = 1 ORDER BY first_name", [$departmentId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get HODs for a department
     */
    public function getHodsByDepartment($departmentId) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE department_id = ? AND role = 'hod' AND is_active = 1", [$departmentId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get user with department
     */
    public function getUserWithDepartment($userId) {
        $sql = "SELECT u.*, d.name as department_name 
                FROM {$this->table} u 
                LEFT JOIN departments d ON u.department_id = d.id 
                WHERE u.id = ?";
        $stmt = $this->query($sql, [$userId]);
        return $stmt->fetch();
    }
    
    /**
     * Get all users with departments and optional filtering
     */
    public function getUsersWithDepartments($filters = []) {
        $sql = "SELECT u.*, d.name as department_name 
                FROM {$this->table} u 
                LEFT JOIN departments d ON u.department_id = d.id 
                WHERE 1=1";
        $params = [];
        
        // Apply filters
        if (!empty($filters['search'])) {
            $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['role'])) {
            $sql .= " AND u.role = ?";
            $params[] = $filters['role'];
        }
        
        if (!empty($filters['department_id'])) {
            $sql .= " AND u.department_id = ?";
            $params[] = $filters['department_id'];
        }
        
        $sql .= " ORDER BY u.created_at DESC";
        
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all users with departments (legacy method)
     */
    public function getAllWithDepartments() {
        return $this->getUsersWithDepartments();
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($userId, $data) {
        $allowedFields = ['first_name', 'last_name', 'phone', 'department_id'];
        $updateData = array_intersect_key($data, array_flip($allowedFields));
        
        return $this->update($userId, $updateData);
    }
    
    /**
     * Change password
     */
    public function changePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        return $this->update($userId, ['password' => $hashedPassword]);
    }
    
    /**
     * Toggle user status
     */
    public function toggleStatus($userId) {
        $user = $this->find($userId);
        $newStatus = $user['is_active'] ? 0 : 1;
        return $this->update($userId, ['is_active' => $newStatus]);
    }
    
    /**
     * Get full name
     */
    public function getFullName($user) {
        return $user['first_name'] . ' ' . $user['last_name'];
    }
}
