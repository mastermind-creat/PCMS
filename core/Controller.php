<?php
/**
 * Base Controller Class
 * All controllers extend this class
 */

class Controller {
    /**
     * Load model
     */
    protected function model($model) {
        $modelPath = __DIR__ . '/../models/' . $model . '.php';
        if (file_exists($modelPath)) {
            require_once $modelPath;
            return new $model();
        }
        throw new Exception("Model {$model} not found");
    }
    
    /**
     * Load view
     */
    protected function view($view, $data = []) {
        extract($data);
        
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            throw new Exception("View {$view} not found");
        }
    }
    
    /**
     * Check if user is authenticated
     */
    protected function isAuthenticated() {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Require authentication
     */
    protected function requireAuth() {
        if (!$this->isAuthenticated()) {
            $this->redirect('auth/login');
            exit;
        }
    }
    
    /**
     * Check user role
     */
    protected function hasRole($role) {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }
    
    /**
     * Require specific role
     */
    protected function requireRole($role) {
        $this->requireAuth();
        if (!$this->hasRole($role)) {
            $this->setFlash('error', 'Access denied. Insufficient permissions.');
            $this->redirect('dashboard');
            exit;
        }
    }
    
    /**
     * Check if user has any of the specified roles
     */
    protected function hasAnyRole($roles) {
        if (!isset($_SESSION['role'])) {
            return false;
        }
        return in_array($_SESSION['role'], $roles);
    }
    
    /**
     * Require user to have any of the specified roles
     */
    protected function requireAnyRole($roles) {
        $this->requireAuth();
        if (!$this->hasAnyRole($roles)) {
            $this->setFlash('error', 'Access denied. Insufficient permissions.');
            $this->redirect('dashboard');
            exit;
        }
    }
    
    /**
     * Redirect to URL
     */
    protected function redirect($path) {
        header('Location: ' . BASE_URL . '/' . $path);
        exit;
    }
    
    /**
     * Get POST data
     */
    protected function getPost($key, $default = null) {
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get GET data
     */
    protected function getQuery($key, $default = null) {
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Validate CSRF token
     */
    protected function validateCsrf() {
        $token = $this->getPost(CSRF_TOKEN_NAME);
        if (!$token || $token !== $_SESSION[CSRF_TOKEN_NAME]) {
            throw new Exception('Invalid CSRF token');
        }
        return true;
    }
    
    /**
     * Set flash message
     */
    protected function setFlash($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }
    
    /**
     * Return JSON response
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Sanitize input
     */
    protected function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
}
