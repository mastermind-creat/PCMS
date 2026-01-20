<?php
/**
 * DashboardController
 * Handles dashboard display
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/PettyCashRequest.php';
require_once __DIR__ . '/../models/Disbursement.php';
require_once __DIR__ . '/../models/AuditLog.php';

class DashboardController extends Controller {
    private $requestModel;
    private $disbursementModel;
    private $auditModel;
    
    public function __construct() {
        $this->requestModel = new PettyCashRequest();
        $this->disbursementModel = new Disbursement();
        $this->auditModel = new AuditLog();
    }
    
    /**
     * Show dashboard
     */
    public function index() {
        $this->requireAuth();
        
        $userId = getCurrentUserId();
        $role = getCurrentUserRole();
        $departmentId = $_SESSION['department_id'];
        
        // Get statistics based on role
        if ($role === ROLE_ADMIN) {
            // Admin sees all statistics
            $stats = $this->requestModel->getStatistics();
            $recentRequests = $this->requestModel->getRequestsWithDetails(['limit' => 10]);
            $recentDisbursements = $this->disbursementModel->getDisbursementsWithDetails(['limit' => 5]);
            $recentLogs = $this->auditModel->getLogsWithUsers(10);
        } elseif ($role === ROLE_HOD) {
            // HOD sees department statistics
            $stats = $this->requestModel->getStatistics(['department_id' => $departmentId]);
            $recentRequests = $this->requestModel->getDepartmentRequests($departmentId);
            $recentRequests = array_slice($recentRequests, 0, 10);
            $recentDisbursements = $this->disbursementModel->getDisbursementsWithDetails([
                'department_id' => $departmentId,
                'limit' => 5
            ]);
            $recentLogs = $this->auditModel->getLogsByUser($userId, 10);
        } else {
            // User sees only their own statistics
            $userRequests = $this->requestModel->getUserRequests($userId);
            $stats = [
                'total_requests' => count($userRequests),
                'pending_count' => count(array_filter($userRequests, fn($r) => $r['status'] === STATUS_PENDING)),
                'approved_count' => count(array_filter($userRequests, fn($r) => $r['status'] === STATUS_APPROVED)),
                'rejected_count' => count(array_filter($userRequests, fn($r) => $r['status'] === STATUS_REJECTED)),
                'disbursed_count' => count(array_filter($userRequests, fn($r) => $r['status'] === STATUS_DISBURSED)),
                'total_amount' => array_sum(array_column($userRequests, 'amount')),
                'approved_amount' => array_sum(array_column(array_filter($userRequests, fn($r) => $r['status'] === STATUS_APPROVED), 'amount')),
                'disbursed_amount' => array_sum(array_column(array_filter($userRequests, fn($r) => $r['status'] === STATUS_DISBURSED), 'amount'))
            ];
            $recentRequests = array_slice($userRequests, 0, 10);
            $recentDisbursements = [];
            $recentLogs = [];
        }
        
        // Get balance information (admin only)
        $balance = null;
        $deptExpenditure = [];
        $monthlyTrend = [];
        
        if ($role === ROLE_ADMIN) {
            require_once __DIR__ . '/../models/PettyCash.php';
            $pettyCashModel = new PettyCash();
            $balance = $pettyCashModel->getBalance();
            
            // Get department-wise expenditure for pie chart
            $deptExpenditure = $this->disbursementModel->getDisbursementsByDepartment([
                'start_date' => date('Y-m-01'),
                'end_date' => date('Y-m-t')
            ]);
            
            // Get monthly trend for line chart (last 6 months)
            require_once __DIR__ . '/../config/database.php';
            $db = Database::getInstance()->getConnection();
            $sql = "SELECT DATE_FORMAT(disbursement_date, '%b %Y') as month, 
                           SUM(amount) as total 
                    FROM disbursements 
                    WHERE disbursement_date >= DATE_SUB(CURRENT_DATE, INTERVAL 6 MONTH)
                    GROUP BY DATE_FORMAT(disbursement_date, '%b %Y')
                    ORDER BY disbursement_date ASC";
            $monthlyTrend = $db->query($sql)->fetchAll();
        }
        
        $data = [
            'stats' => $stats,
            'recentRequests' => $recentRequests,
            'recentDisbursements' => $recentDisbursements,
            'recentLogs' => $recentLogs,
            'balance' => $balance,
            'deptExpenditure' => $deptExpenditure,
            'monthlyTrend' => $monthlyTrend
        ];
        
        $this->view('dashboard/index', $data);
    }
}
