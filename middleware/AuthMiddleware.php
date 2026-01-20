<?php
/**
 * Authentication Middleware
 * Ensures user is authenticated before accessing protected routes
 */

class AuthMiddleware {
    public function handle() {
        // Check if user is authenticated
        if (!isset($_SESSION['user_id'])) {
            setFlash('error', 'Please login to access this page');
            redirect('auth/login');
            return false;
        }
        
        // Check session timeout
        if (isset($_SESSION['last_activity'])) {
            $elapsed = time() - $_SESSION['last_activity'];
            if ($elapsed > SESSION_TIMEOUT) {
                session_destroy();
                setFlash('error', 'Session expired. Please login again.');
                redirect('auth/login');
                return false;
            }
        }
        
        // Update last activity time
        $_SESSION['last_activity'] = time();
        
        return true;
    }
}
