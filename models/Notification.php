<?php
/**
 * Notification Model
 */

require_once __DIR__ . '/../core/Model.php';

class Notification extends Model {
    protected $table = 'notifications';
    
    /**
     * Get unread notifications for a user
     */
    public function getUnread($userId) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC";
        $stmt = $this->query($sql, [$userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all notifications for a user (limited)
     */
    public function getAllForUser($userId, $limit = 20) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->query($sql, [$userId, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Mark a notification as read
     */
    public function markAsRead($id, $userId) {
        $sql = "UPDATE {$this->table} SET is_read = 1 WHERE id = ? AND user_id = ?";
        return $this->query($sql, [$id, $userId]);
    }
    
    /**
     * Mark all notifications for a user as read
     */
    public function markAllAsRead($userId) {
        $sql = "UPDATE {$this->table} SET is_read = 1 WHERE user_id = ?";
        return $this->query($sql, [$userId]);
    }
    
    /**
     * Create a new notification
     */
    public function add($userId, $title, $message, $link = null, $type = 'info') {
        return $this->create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'type' => $type
        ]);
    }
}
