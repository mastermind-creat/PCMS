<?php
/**
 * Helper Functions
 * Global utility functions
 */

/**
 * Generate CSRF token
 */
function generateCsrfToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Get CSRF token field
 */
function csrfField() {
    $token = generateCsrfToken();
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . $token . '">';
}

/**
 * Sanitize input
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to URL
 */
function redirect($path) {
    header('Location: ' . BASE_URL . '/' . $path);
    exit;
}

/**
 * Get flash message
 */
function getFlash($type) {
    if (isset($_SESSION['flash'][$type])) {
        $message = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    return null;
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return CURRENCY_CODE . ' ' . number_format($amount, 2);
}

/**
 * Format date
 */
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Format datetime
 */
function formatDateTime($datetime, $format = 'd M Y H:i') {
    return date($format, strtotime($datetime));
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 */
function getCurrentUserRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * Check if user is authenticated
 */
function isAuthenticated() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user has role
 */
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Check if user has any of the roles
 */
function hasAnyRole($roles) {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], $roles);
}

/**
 * Get status badge class
 */
function getStatusBadgeClass($status) {
    $classes = [
        STATUS_PENDING => 'bg-yellow-100 text-yellow-800',
        STATUS_APPROVED => 'bg-green-100 text-green-800',
        STATUS_REJECTED => 'bg-red-100 text-red-800',
        STATUS_DISBURSED => 'bg-blue-100 text-blue-800'
    ];
    return $classes[$status] ?? 'bg-gray-100 text-gray-800';
}

/**
 * Get status label
 */
function getStatusLabel($status) {
    return ucfirst($status);
}

/**
 * Generate request number
 */
function generateRequestNumber() {
    return 'PCR-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
}
/**
 * Generate disbursement reference number
 */
function generateReferenceNumber() {
    return 'REF-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (Kenyan format)
 */
function isValidPhone($phone) {
    return preg_match('/^(\+254|0)[17]\d{8}$/', $phone);
}

/**
 * Get client IP address
 */
function getClientIp() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * Get user agent
 */
function getUserAgent() {
    return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
}

/**
 * Truncate text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Asset URL
 */
function asset($path) {
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * URL helper
 */
function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Old input (for form repopulation)
 */
function old($key, $default = '') {
    return $_SESSION['old'][$key] ?? $default;
}

/**
 * Set old input
 */
function setOldInput($data) {
    $_SESSION['old'] = $data;
}

/**
 * Clear old input
 */
function clearOldInput() {
    unset($_SESSION['old']);
}
/**
 * Send a notification to a user
 */
function notify($userId, $title, $message, $link = null, $type = 'info') {
    require_once __DIR__ . '/../models/Notification.php';
    $notificationModel = new Notification();
    return $notificationModel->add($userId, $title, $message, $link, $type);
}

/**
 * Get count of pending payouts (Admin)
 */
function getPendingPayoutsCount() {
    require_once __DIR__ . '/../models/PettyCashRequest.php';
    $requestModel = new PettyCashRequest();
    $requests = $requestModel->getRequestsWithDetails(['status' => STATUS_APPROVED]);
    return count($requests);
}

/**
 * Get count of pending approvals for a department (HOD)
 */
function getPendingApprovalsCount($departmentId) {
    if (!$departmentId) return 0;
    require_once __DIR__ . '/../models/PettyCashRequest.php';
    $requestModel = new PettyCashRequest();
    $requests = $requestModel->getRequestsWithDetails([
        'status' => STATUS_PENDING,
        'department_id' => $departmentId
    ]);
    return count($requests);
}
