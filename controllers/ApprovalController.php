<?php
/**
 * ApprovalController
 * Handles request approval/rejection
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/PettyCashRequest.php';
require_once __DIR__ . '/../models/Approval.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../models/User.php';

class ApprovalController extends Controller {
    private $requestModel;
    private $approvalModel;
    private $auditModel;
    private $userModel;
    
    public function __construct() {
        $this->requestModel = new PettyCashRequest();
        $this->approvalModel = new Approval();
        $this->auditModel = new AuditLog();
        $this->userModel = new User();
    }
    
    /**
     * Show approval queue
     */
    public function queue() {
        $this->requireAuth();
        $this->requireRole(ROLE_HOD);
        
        $departmentId = $_SESSION['department_id'];
        
        // Get pending requests for this department
        $pendingRequests = $this->requestModel->getRequestsWithDetails([
            'status' => STATUS_PENDING,
            'department_id' => $departmentId
        ]);
        
        $this->view('approvals/queue', ['requests' => $pendingRequests]);
    }
    
    /**
     * Approve request
     */
    public function approve() {
        $this->requireAuth();
        $this->requireRole(ROLE_HOD);
        
        try {
            $this->validateCsrf();
            
            $requestId = $this->getPost('request_id');
            $comments = $this->sanitize($this->getPost('comments'));
            
            $request = $this->requestModel->find($requestId);
            
            if (!$request) {
                $this->json(['success' => false, 'message' => 'Request not found'], 404);
                return;
            }
            
            // Check if request belongs to HOD's department
            if ($request['department_id'] != $_SESSION['department_id']) {
                $this->json(['success' => false, 'message' => 'Access denied'], 403);
                return;
            }
            
            // Check if already approved/rejected
            if ($request['status'] !== STATUS_PENDING) {
                $this->json(['success' => false, 'message' => 'Request already processed'], 400);
                return;
            }
            
            // Update request status
            $this->requestModel->updateStatus($requestId, STATUS_APPROVED);
            
            // Create approval record
            $this->approvalModel->createApproval($requestId, getCurrentUserId(), 'approved', $comments);
            
            // Log the action
            $requestDetails = $this->requestModel->find($requestId);
            $this->auditModel->log(
                getCurrentUserId(),
                'APPROVE_REQUEST',
                'petty_cash_requests',
                $requestId,
                "Approved request {$requestDetails['request_number']} for " . formatCurrency($requestDetails['amount'])
            );

            // Notify Requester
            notify(
                $request['user_id'],
                'Request Approved',
                "Your request ({$request['request_number']}) for " . formatCurrency($request['amount']) . " has been approved.",
                url('requests/view?id=' . $requestId),
                'success'
            );

            // Notify Admins
            $admins = $this->userModel->getUsersByRole(ROLE_ADMIN);
            foreach ($admins as $admin) {
                notify(
                    $admin['id'],
                    'Request Ready for Disbursement',
                    "Request ({$request['request_number']}) for " . formatCurrency($request['amount']) . " has been approved by HOD and is ready for disbursement.",
                    url('disbursements/pending'),
                    'info'
                );
            }
            
            $this->json(['success' => true, 'message' => 'Request approved successfully']);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }
    
    /**
     * Reject request
     */
    public function reject() {
        $this->requireAuth();
        $this->requireRole(ROLE_HOD);
        
        try {
            $this->validateCsrf();
            
            $requestId = $this->getPost('request_id');
            $comments = $this->sanitize($this->getPost('comments'));
            
            if (empty($comments)) {
                $this->json(['success' => false, 'message' => 'Rejection reason is required'], 400);
                return;
            }
            
            $request = $this->requestModel->find($requestId);
            
            if (!$request) {
                $this->json(['success' => false, 'message' => 'Request not found'], 404);
                return;
            }
            
            // Check if request belongs to HOD's department
            if ($request['department_id'] != $_SESSION['department_id']) {
                $this->json(['success' => false, 'message' => 'Access denied'], 403);
                return;
            }
            
            // Check if already approved/rejected
            if ($request['status'] !== STATUS_PENDING) {
                $this->json(['success' => false, 'message' => 'Request already processed'], 400);
                return;
            }
            
            // Update request status
            $this->requestModel->updateStatus($requestId, STATUS_REJECTED);
            
            // Create approval record
            $this->approvalModel->createApproval($requestId, getCurrentUserId(), 'rejected', $comments);
            
            // Log the action
            $requestDetails = $this->requestModel->find($requestId);
            $this->auditModel->log(
                getCurrentUserId(),
                'REJECT_REQUEST',
                'petty_cash_requests',
                $requestId,
                "Rejected request {$requestDetails['request_number']} - Reason: {$comments}"
            );

            // Notify Requester
            notify(
                $request['user_id'],
                'Request Rejected',
                "Your request ({$request['request_number']}) has been rejected. Reason: {$comments}",
                url('requests/view?id=' . $requestId),
                'error'
            );
            
            $this->json(['success' => true, 'message' => 'Request rejected']);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }
    
    /**
     * View approval history
     */
    public function history() {
        $this->requireAuth();
        $this->requireRole(ROLE_HOD);
        
        $approvals = $this->approvalModel->getByApprover(getCurrentUserId());
        
        $this->view('approvals/history', ['approvals' => $approvals]);
    }
}
