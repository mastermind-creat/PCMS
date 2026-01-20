<?php
/**
 * ReportController
 * Handles reports and analytics
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/PettyCashRequest.php';
require_once __DIR__ . '/../models/Disbursement.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../models/User.php';

class ReportController extends Controller {
    private $requestModel;
    private $disbursementModel;
    private $categoryModel;
    private $departmentModel;
    private $userModel;
    
    public function __construct() {
        $this->requestModel = new PettyCashRequest();
        $this->disbursementModel = new Disbursement();
        $this->categoryModel = new Category();
        $this->departmentModel = new Department();
        $this->userModel = new User();
    }
    
    /**
     * Show reports dashboard
     */
    public function index() {
        $this->requireAuth();
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        // Get date range from query or default to current month
        $startDate = $this->getQuery('start_date', date('Y-m-01'));
        $endDate = $this->getQuery('end_date', date('Y-m-t'));
        
        $filters = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        // HOD sees only their department
        if (getCurrentUserRole() === ROLE_HOD) {
            $filters['department_id'] = $_SESSION['department_id'];
        }
        
        // Get statistics
        $stats = $this->requestModel->getStatistics($filters);
        
        // Get category breakdown
        $categoryBreakdown = $this->disbursementModel->getDisbursementsByCategory($filters);
        
        // Get department breakdown (admin only)
        $departmentBreakdown = [];
        if (getCurrentUserRole() === ROLE_ADMIN) {
            $departmentBreakdown = $this->disbursementModel->getDisbursementsByDepartment($filters);
        }
        
        // Get recent transactions
        $recentTransactions = $this->disbursementModel->getDisbursementsWithDetails($filters);
        
        $this->view('reports/index', [
            'stats' => $stats,
            'categoryBreakdown' => $categoryBreakdown,
            'departmentBreakdown' => $departmentBreakdown,
            'recentTransactions' => $recentTransactions,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
    
    /**
     * Detailed Transactions Report
     */
    public function transactions() {
        $this->requireAuth();
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        $startDate = $this->getQuery('start_date', date('Y-m-01'));
        $endDate = $this->getQuery('end_date', date('Y-m-t'));
        
        $filters = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        if (getCurrentUserRole() === ROLE_HOD) {
            $filters['department_id'] = $_SESSION['department_id'];
        }
        
        $transactions = $this->disbursementModel->getDisbursementsWithDetails($filters);
        
        $this->view('reports/transactions', [
            'transactions' => $transactions,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
    
    /**
     * User Inventory Report
     */
    public function users() {
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        $departmentId = $this->getQuery('department');
        $role = $this->getQuery('role');
        $userType = $this->getQuery('user_type');
        
        $filters = [];
        
        // HOD is locked to their department
        if (getCurrentUserRole() === ROLE_HOD) {
            $departmentId = $_SESSION['department_id'];
        }
        
        if ($departmentId) $filters['department_id'] = $departmentId;
        if ($role) $filters['role'] = $role;
        if ($userType) $filters['user_type'] = $userType;
        
        $users = $this->userModel->getUsersWithDepartments($filters);
        $departments = $this->departmentModel->all();
        
        $this->view('reports/users', [
            'users' => $users,
            'departments' => $departments,
            'filters' => $filters
        ]);
    }
    
    /**
     * Department Summary Report
     */
    public function departments() {
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        $startDate = $this->getQuery('start_date', date('Y-m-01'));
        $endDate = $this->getQuery('end_date', date('Y-m-t'));
        
        $filters = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        // HOD is locked to their department
        if (getCurrentUserRole() === ROLE_HOD) {
            $filters['department_id'] = $_SESSION['department_id'];
        }
        
        $departments = $this->disbursementModel->getDisbursementsByDepartment($filters);
        
        $this->view('reports/departments', [
            'departments' => $departments,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
    
    /**
     * Consolidated Master Report
     */
    public function master() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        $startDate = $this->getQuery('start_date', date('Y-m-01'));
        $endDate = $this->getQuery('end_date', date('Y-m-t'));
        
        $filters = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        // Collect all data
        $stats = $this->requestModel->getStatistics($filters);
        $categoryBreakdown = $this->disbursementModel->getDisbursementsByCategory($filters);
        $departmentBreakdown = $this->disbursementModel->getDisbursementsByDepartment($filters);
        $transactions = $this->disbursementModel->getDisbursementsWithDetails($filters);
        $users = $this->userModel->getUsersWithDepartments();
        
        $this->view('reports/master', [
            'stats' => $stats,
            'categoryBreakdown' => $categoryBreakdown,
            'departmentBreakdown' => $departmentBreakdown,
            'transactions' => $transactions,
            'users' => $users,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
}
