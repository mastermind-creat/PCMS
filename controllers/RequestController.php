<?php
/**
 * RequestController
 * Handles petty cash request operations
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/PettyCashRequest.php';
require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../models/User.php';

class RequestController extends Controller {
    private $requestModel;
    private $departmentModel;
    private $categoryModel;
    private $auditModel;
    private $userModel;
    
    public function __construct() {
        $this->requestModel = new PettyCashRequest();
        $this->departmentModel = new Department();
        $this->categoryModel = new Category();
        $this->auditModel = new AuditLog();
        $this->userModel = new User();
    }
    
    /**
     * List all requests
     */
    public function index() {
        $this->requireAuth();
        
        $role = getCurrentUserRole();
        $userId = getCurrentUserId();
        $departmentId = $_SESSION['department_id'];
        
        // Get filters
        $status = $this->getQuery('status');
        $categoryId = $this->getQuery('category');
        $startDate = $this->getQuery('start_date');
        $endDate = $this->getQuery('end_date');
        
        // Build filters based on role
        $filters = [];
        if ($status) $filters['status'] = $status;
        if ($categoryId) $filters['category_id'] = $categoryId;
        if ($startDate) $filters['start_date'] = $startDate;
        if ($endDate) $filters['end_date'] = $endDate;
        
        // Role-based filtering
        if ($role === ROLE_USER) {
            $filters['user_id'] = $userId;
        } elseif ($role === ROLE_HOD) {
            $filters['department_id'] = $departmentId;
        }
        
        $requests = $this->requestModel->getRequestsWithDetails($filters);
        $categories = $this->categoryModel->getActiveCategories();
        
        $this->view('requests/index', [
            'requests' => $requests,
            'categories' => $categories
        ]);
    }
    
    /**
     * Show create form
     */
    public function create() {
        $this->requireAuth();
        
        $userId = getCurrentUserId();
        $user = $this->userModel->getUserWithDepartment($userId);
        
        // Update session if missing department_name
        if (!isset($_SESSION['department_name'])) {
            $_SESSION['department_name'] = $user['department_name'];
        }
        
        $categories = $this->categoryModel->getActiveCategories();
        
        $this->view('requests/create', [
            'department_name' => $user['department_name'],
            'categories' => $categories
        ]);
    }
    
    /**
     * Store new request
     */
    public function store() {
        $this->requireAuth();
        
        try {
            $this->validateCsrf();
            
            $amount = $this->getPost('amount');
            $purpose = $this->sanitize($this->getPost('purpose'));
            $categoryId = $this->getPost('category_id');
            $departmentId = $this->getPost('department_id');
            $requestDate = $this->getPost('request_date');
            
            // Validation
            $errors = [];
            if (empty($amount) || $amount <= 0) $errors[] = 'Valid amount is required';
            if (empty($purpose)) $errors[] = 'Purpose is required';
            if (empty($categoryId)) $errors[] = 'Category is required';
            if (empty($departmentId)) $errors[] = 'Department is required';
            if (empty($requestDate)) $errors[] = 'Request date is required';
            
            if (!empty($errors)) {
                setOldInput($_POST);
                $this->setFlash('error', implode('<br>', $errors));
                $this->redirect('requests/create');
                return;
            }
            
            // Create request
            $requestData = [
                'user_id' => getCurrentUserId(),
                'department_id' => $departmentId,
                'category_id' => $categoryId,
                'amount' => $amount,
                'purpose' => $purpose,
                'request_date' => $requestDate
            ];
            
            $requestId = $this->requestModel->createRequest($requestData);
            $request = $this->requestModel->find($requestId);
            
            // Log the action
            $this->auditModel->log(
                getCurrentUserId(),
                'CREATE_REQUEST',
                'petty_cash_requests',
                $requestId,
                "Created petty cash request {$request['request_number']} for " . formatCurrency($amount)
            );

            // Notify HODs or fallback to Admins if no HOD exists
            $hods = $this->userModel->getHodsByDepartment($departmentId);
            if (!empty($hods)) {
                foreach ($hods as $hod) {
                    notify(
                        $hod['id'],
                        'New Petty Cash Request',
                        "A new request ({$request['request_number']}) for " . formatCurrency($amount) . " has been submitted for your approval.",
                        url('approvals/queue'),
                        'info'
                    );
                }
            } else {
                // Fallback: Notify Admins
                $admins = $this->userModel->getUsersByRole(ROLE_ADMIN);
                foreach ($admins as $admin) {
                    notify(
                        $admin['id'],
                        'New Request (No HOD)',
                        "A new request ({$request['request_number']}) for " . formatCurrency($amount) . " has been submitted. No HOD is assigned to this department, so please handle or assign an HOD.",
                        url('disbursements/pending'),
                        'warning'
                    );
                }
            }
            
            clearOldInput();
            $this->setFlash('success', 'Request submitted successfully! Request Number: ' . $request['request_number']);
            $this->redirect('requests');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred. Please try again.');
            $this->redirect('requests/create');
        }
    }
    
    /**
     * Show request details
     */
    public function viewRequest() {
        $this->requireAuth();
        
        $id = $this->getQuery('id');
        if (!$id) {
            $this->setFlash('error', 'Request not found');
            $this->redirect('requests');
            return;
        }
        
        $request = $this->requestModel->getRequestWithDetails($id);
        
        if (!$request) {
            $this->setFlash('error', 'Request not found');
            $this->redirect('requests');
            return;
        }
        
        // Check permissions
        $role = getCurrentUserRole();
        $userId = getCurrentUserId();
        
        if ($role === ROLE_USER && $request['user_id'] != $userId) {
            $this->setFlash('error', 'Access denied');
            $this->redirect('requests');
            return;
        }
        
        if ($role === ROLE_HOD && $request['department_id'] != $_SESSION['department_id']) {
            $this->setFlash('error', 'Access denied');
            $this->redirect('requests');
            return;
        }
        
        // Get approval and disbursement info
        require_once __DIR__ . '/../models/Approval.php';
        require_once __DIR__ . '/../models/Disbursement.php';
        
        $approvalModel = new Approval();
        $disbursementModel = new Disbursement();
        
        $approval = $approvalModel->getByRequestId($id);
        $disbursement = $disbursementModel->getByRequestId($id);
        
        $this->view('requests/view', [
            'request' => $request,
            'approval' => $approval,
            'disbursement' => $disbursement
        ]);
    }
    
    /**
     * Cancel request (pending only)
     */
    public function cancel() {
        $this->requireAuth();
        
        try {
            $this->validateCsrf();
            
            $id = $this->getPost('id');
            $request = $this->requestModel->find($id);
            
            if (!$request) {
                $this->json(['success' => false, 'message' => 'Request not found'], 404);
                return;
            }
            
            // Check permissions
            if ($request['user_id'] != getCurrentUserId() && getCurrentUserRole() !== ROLE_ADMIN) {
                $this->json(['success' => false, 'message' => 'Access denied'], 403);
                return;
            }
            
            // Can only cancel pending requests
            if ($request['status'] !== STATUS_PENDING) {
                $this->json(['success' => false, 'message' => 'Can only cancel pending requests'], 400);
                return;
            }
            
            // Delete request
            $this->requestModel->delete($id);
            
            // Log the action
            $this->auditModel->log(
                getCurrentUserId(),
                'CANCEL_REQUEST',
                'petty_cash_requests',
                $id,
                "Cancelled request {$request['request_number']}"
            );
            
            $this->json(['success' => true, 'message' => 'Request cancelled successfully']);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }
}
