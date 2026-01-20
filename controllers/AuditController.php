<?php
/**
 * AuditController
 * Handles audit log viewing (Admin only)
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/AuditLog.php';

class AuditController extends Controller {
    private $auditModel;
    
    public function __construct() {
        $this->auditModel = new AuditLog();
    }
    
    /**
     * Show audit logs
     */
    public function index() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        $filters = [
            'search' => $this->getQuery('search'),
            'action' => $this->getQuery('action'),
            'user_id' => $this->getQuery('user'),
            'start_date' => $this->getQuery('start_date'),
            'end_date' => $this->getQuery('end_date')
        ];
        
        $logs = $this->auditModel->getFilteredLogs($filters);
        
        // Get all users for filter
        require_once __DIR__ . '/../models/User.php';
        $userModel = new User();
        $users = $userModel->getAllWithDepartments();
        
        $this->view('audit/logs', [
            'logs' => $logs,
            'users' => $users,
            'filters' => $filters
        ]);
    }
}
