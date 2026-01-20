<?php
/**
 * NotificationController
 * Handles user notifications
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Notification.php';

class NotificationController extends Controller {
    private $notificationModel;
    
    public function __construct() {
        $this->notificationModel = new Notification();
    }
    
    /**
     * Get recent notifications (AJAX)
     */
    public function getRecent() {
        $this->requireAuth();
        $userId = getCurrentUserId();
        $role = getCurrentUserRole();
        
        $unread = $this->notificationModel->getUnread($userId);
        $recent = $this->notificationModel->getAllForUser($userId, 10);
        
        require_once __DIR__ . '/../helpers/functions.php';
        
        $pendingCount = 0;
        $syntheticNotifications = [];
        
        // Add pending tasks for HODs
        if ($role === ROLE_HOD) {
            $pendingCount = getPendingApprovalsCount($_SESSION['department_id'] ?? null);
            if ($pendingCount > 0) {
                $syntheticNotifications[] = [
                    'id' => 'pending_approvals',
                    'title' => 'Pending Approvals',
                    'message' => "You have {$pendingCount} request(s) awaiting your approval.",
                    'link' => url('approvals/queue'),
                    'type' => 'warning',
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ];
            }
        }
        
        // Add pending payouts for Admins
        if ($role === ROLE_ADMIN) {
            $pendingCount = getPendingPayoutsCount();
            if ($pendingCount > 0) {
                $syntheticNotifications[] = [
                    'id' => 'pending_payouts',
                    'title' => 'Pending Payouts',
                    'message' => "There are {$pendingCount} approved request(s) ready for disbursement.",
                    'link' => url('disbursements/pending'),
                    'type' => 'warning',
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ];
            }
        }
        
        // Combine synthetic and real notifications
        $allNotifications = array_merge($syntheticNotifications, $recent);
        $totalUnread = count($unread) + $pendingCount;
        
        $this->json([
            'unread_count' => $totalUnread,
            'notifications' => array_slice($allNotifications, 0, 10)
        ]);
    }
    
    /**
     * Mark a notification as read
     */
    public function markRead() {
        $this->requireAuth();
        $id = $this->getPost('id');
        $userId = getCurrentUserId();
        
        if ($id) {
            $this->notificationModel->markAsRead($id, $userId);
        } else {
            $this->notificationModel->markAllAsRead($userId);
        }
        
        $this->json(['success' => true]);
    }
}
