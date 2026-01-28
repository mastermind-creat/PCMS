<?php
/**
 * DisbursementController
 * Handles fund disbursement (Admin only)
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/PettyCashRequest.php';
require_once __DIR__ . '/../models/Disbursement.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Approval.php';
require_once __DIR__ . '/../models/PettyCash.php';

class DisbursementController extends Controller {
    private $requestModel;
    private $disbursementModel;
    private $auditModel;
    private $userModel;
    private $approvalModel;
    private $pettyCashModel;
    
    public function __construct() {
        $this->requestModel = new PettyCashRequest();
        $this->disbursementModel = new Disbursement();
        $this->auditModel = new AuditLog();
        $this->userModel = new User();
        $this->approvalModel = new Approval();
        $this->pettyCashModel = new PettyCash();
    }

    /**
     * Reject request at disbursement stage
     */
    public function reject() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        try {
            $this->validateCsrf();
            
            $requestId = $this->getPost('request_id');
            $comments = $this->sanitize($this->getPost('comments'));
            
            if (empty($comments)) {
                $this->json(['success' => false, 'message' => 'Rejection reason is required'], 400);
                return;
            }
            
            $request = $this->requestModel->find($requestId);
            if (!$request || $request['status'] !== STATUS_APPROVED) {
                $this->json(['success' => false, 'message' => 'Invalid request'], 400);
                return;
            }
            
            // Update request status
            $this->requestModel->updateStatus($requestId, STATUS_REJECTED);
            
            // Create rejection record (from Admin)
            $this->approvalModel->createApproval($requestId, getCurrentUserId(), 'rejected', "[Admin Rejection] " . $comments);
            
            // Log the action
            $this->auditModel->log(
                getCurrentUserId(),
                'REJECT_REQUEST_DISBURSEMENT',
                'petty_cash_requests',
                $requestId,
                "Admin rejected disbursement for {$request['request_number']} - Reason: {$comments}"
            );

            // Notify Requester
            notify(
                $request['user_id'],
                'Disbursement Rejected',
                "Your request ({$request['request_number']}) for " . formatCurrency($request['amount']) . " was rejected at the disbursement stage. Reason: {$comments}",
                url('requests/view?id=' . $requestId),
                'error'
            );

            // Notify HODs of the department
            $hods = $this->userModel->getHodsByDepartment($request['department_id']);
            foreach ($hods as $hod) {
                notify(
                    $hod['id'],
                    'Request Rejected by Admin',
                    "Request ({$request['request_number']}) approved by you was rejected by the Admin/Bursar. Reason: {$comments}",
                    url('requests/view?id=' . $requestId),
                    'warning'
                );
            }
            
        $this->json(['success' => true, 'message' => 'Request rejected successfully']);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }
    
    /**
     * Add funds to petty cash balance
     */
    public function addFunds() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        try {
            $this->validateCsrf();
            
            $amount = floatval($this->getPost('amount'));
            $description = $this->sanitize($this->getPost('description'));
            
            if ($amount <= 0) {
                $this->json(['success' => false, 'message' => 'Valid amount is required'], 400);
                return;
            }
            
            $success = $this->pettyCashModel->addFunds($amount, $description, getCurrentUserId());
            
            if ($success) {
                // Log the action
                $this->auditModel->log(
                    getCurrentUserId(),
                    'TOPUP_PETTY_CASH',
                    'petty_cash_balance',
                    1,
                    "Added " . formatCurrency($amount) . " to petty cash balance. Description: {$description}"
                );
                
                $this->json(['success' => true, 'message' => 'Funds added successfully']);
            } else {
                $this->json(['success' => false, 'message' => 'Failed to add funds'], 500);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred while adding funds'], 500);
        }
    }

    /**
     * Show treasury management page
     */
    public function manage() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        $balance = $this->pettyCashModel->getBalance();
        $history = $this->pettyCashModel->getTopupHistory();
        $analysis = $this->pettyCashModel->getFinancialAnalysis();
        
        $this->view('disbursements/manage', [
            'balance' => $balance,
            'history' => $history,
            'analysis' => $analysis
        ]);
    }

    /**
     * Synchronize balance from actual records
     */
    public function sync() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        try {
            $this->validateCsrf();
            
            $newBalance = $this->pettyCashModel->syncBalance();
            
            if ($newBalance) {
                // Log the reconciliation
                $this->auditModel->log(
                    getCurrentUserId(),
                    'SYNC_PETTY_CASH',
                    'petty_cash_balance',
                    1,
                    "Manual treasury reconciliation performed. New Balance: " . formatCurrency($newBalance['current_balance'])
                );
                
                $this->json(['success' => true, 'message' => 'Treasury synchronized successfully', 'balance' => $newBalance]);
            } else {
                $this->json(['success' => false, 'message' => 'Failed to synchronize treasury'], 500);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }

    /**
     * List disbursements
     */
    public function index() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        // Get filters
        $startDate = $this->getQuery('start_date');
        $endDate = $this->getQuery('end_date');
        $departmentId = $this->getQuery('department');
        
        $filters = [];
        if ($startDate) $filters['start_date'] = $startDate;
        if ($endDate) $filters['end_date'] = $endDate;
        if ($departmentId) $filters['department_id'] = $departmentId;
        
        $disbursements = $this->disbursementModel->getDisbursementsWithDetails($filters);
        
        // Get balance
        require_once __DIR__ . '/../config/database.php';
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM petty_cash_balance LIMIT 1");
        $balance = $stmt->fetch();
        
        // Get departments for filter
        require_once __DIR__ . '/../models/Department.php';
        $departmentModel = new Department();
        $departments = $departmentModel->getActiveDepartments();
        
        $this->view('disbursements/index', [
            'disbursements' => $disbursements,
            'balance' => $balance,
            'departments' => $departments
        ]);
    }
    
    /**
     * Show approved requests ready for disbursement
     */
    public function pending() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        $approvedRequests = $this->requestModel->getRequestsWithDetails(['status' => STATUS_APPROVED]);
        
        $this->view('disbursements/pending', ['requests' => $approvedRequests]);
    }
    
    /**
     * Disburse funds
     */
    public function disburse() {
        $this->requireAuth();
        $this->requireRole(ROLE_ADMIN);
        
        try {
            $this->validateCsrf();
            
            $requestId = $this->getPost('request_id');
            $amount = $this->getPost('amount');
            $disbursementDate = $this->getPost('disbursement_date');
            $paymentMethod = $this->getPost('payment_method');
            $referenceNumber = $this->sanitize($this->getPost('reference_number'));
            
            // Auto-generate reference number if empty
            if (empty($referenceNumber)) {
                $referenceNumber = generateReferenceNumber();
            }
            
            $notes = $this->sanitize($this->getPost('notes'));
            
            $request = $this->requestModel->find($requestId);
            
            if (!$request) {
                $this->json(['success' => false, 'message' => 'Request not found'], 404);
                return;
            }
            
            // Check if request is approved
            if ($request['status'] !== STATUS_APPROVED) {
                $this->json(['success' => false, 'message' => 'Request must be approved before disbursement'], 400);
                return;
            }
            
            // Check if already disbursed
            $existing = $this->disbursementModel->getByRequestId($requestId);
            if ($existing) {
                $this->json(['success' => false, 'message' => 'Request already disbursed'], 400);
                return;
            }
            
            // Validation
            if (empty($amount) || $amount <= 0) {
                $this->json(['success' => false, 'message' => 'Valid amount is required'], 400);
                return;
            }
            
            if ($amount != $request['amount']) {
                $this->json(['success' => false, 'message' => 'Disbursement amount must match request amount'], 400);
                return;
            }
            
            // Create disbursement
            $disbursementData = [
                'request_id' => $requestId,
                'disbursed_by' => getCurrentUserId(),
                'amount' => $amount,
                'disbursement_date' => $disbursementDate,
                'payment_method' => $paymentMethod,
                'reference_number' => $referenceNumber,
                'notes' => $notes
            ];
            
            $disbursementId = $this->disbursementModel->createDisbursement($disbursementData);
            
            // Update request status
            $this->requestModel->updateStatus($requestId, STATUS_DISBURSED);
            
            // Log the action
            $requestDetails = $this->requestModel->find($requestId);
            $this->auditModel->log(
                getCurrentUserId(),
                'DISBURSE_FUNDS',
                'disbursements',
                $disbursementId,
                "Disbursed " . formatCurrency($amount) . " for request {$requestDetails['request_number']}"
            );

            // Notify Requester
            notify(
                $request['user_id'],
                'Funds Disbursed',
                "Your request ({$request['request_number']}) for " . formatCurrency($amount) . " has been successfully disbursed.",
                url('requests/view?id=' . $requestId),
                'success'
            );

            // Notify HODs of the department
            $hods = $this->userModel->getHodsByDepartment($request['department_id']);
            foreach ($hods as $hod) {
                notify(
                    $hod['id'],
                    'Request Disbursed',
                    "Funds for request ({$request['request_number']}) in your department have been disbursed to the requester.",
                    url('requests/view?id=' . $requestId),
                    'info'
                );
            }
            
            $this->json(['success' => true, 'message' => 'Funds disbursed successfully']);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
