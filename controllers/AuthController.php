<?php
/**
 * AuthController
 * Handles user authentication
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/AuditLog.php';

class AuthController extends Controller {
    private $userModel;
    private $auditModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->auditModel = new AuditLog();
    }
    
    /**
     * Show login form
     */
    public function showLogin() {
        // Redirect if already authenticated
        if ($this->isAuthenticated()) {
            $this->redirect('dashboard');
        }
        
        $this->view('auth/login');
    }
    
    /**
     * Handle login
     */
    public function login() {
        try {
            $this->validateCsrf();
            
            $email = $this->sanitize($this->getPost('email'));
            $password = $this->getPost('password');
            $remember = $this->getPost('remember');
            
            // Validate input
            if (empty($email) || empty($password)) {
                $this->setFlash('error', 'Email and password are required');
                $this->redirect('auth/login');
                return;
            }
            
            // Verify credentials
            $user = $this->userModel->verifyCredentials($email, $password);
            
            if (!$user) {
                $this->setFlash('error', 'Invalid email or password');
                $this->redirect('auth/login');
                return;
            }
            
            // Fetch complete user data with department name
            $user = $this->userModel->getUserWithDepartment($user['id']);
            
            // Create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['department_id'] = $user['department_id'];
            $_SESSION['department_name'] = $user['department_name'];
            $_SESSION['last_activity'] = time();
            
            // Update last login
            $this->userModel->updateLastLogin($user['id']);
            
            // Log the action
            $this->auditModel->log($user['id'], 'LOGIN', 'users', $user['id'], 'User logged in');
            
            $this->setFlash('success', 'Welcome back, ' . $user['first_name'] . '!');
            $this->redirect('dashboard');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred. Please try again.');
            $this->redirect('auth/login');
        }
    }
    
    /**
     * Show registration form
     */
    public function showRegister() {
        // Redirect if already authenticated
        if ($this->isAuthenticated()) {
            $this->redirect('dashboard');
        }
        
        require_once __DIR__ . '/../models/Department.php';
        $departmentModel = new Department();
        $departments = $departmentModel->getActiveDepartments();
        
        $this->view('auth/register', ['departments' => $departments]);
    }
    
    /**
     * Handle registration
     */
    public function register() {
        try {
            $this->validateCsrf();
            
            $firstName = $this->sanitize($this->getPost('first_name'));
            $lastName = $this->sanitize($this->getPost('last_name'));
            $email = $this->sanitize($this->getPost('email'));
            $phone = $this->sanitize($this->getPost('phone'));
            $password = $this->getPost('password');
            $confirmPassword = $this->getPost('confirm_password');
            $departmentId = $this->getPost('department_id');
            
            // Validation
            $errors = [];
            
            if (empty($firstName)) $errors[] = 'First name is required';
            if (empty($lastName)) $errors[] = 'Last name is required';
            if (empty($email)) $errors[] = 'Email is required';
            if (!isValidEmail($email)) $errors[] = 'Invalid email format';
            if (empty($password)) $errors[] = 'Password is required';
            if (strlen($password) < PASSWORD_MIN_LENGTH) {
                $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters';
            }
            if ($password !== $confirmPassword) $errors[] = 'Passwords do not match';
            if (empty($departmentId)) $errors[] = 'Department is required';
            
            // Check if email exists
            if ($this->userModel->findByEmail($email)) {
                $errors[] = 'Email already registered';
            }
            
            if (!empty($errors)) {
                setOldInput($_POST);
                $this->setFlash('error', implode('<br>', $errors));
                $this->redirect('auth/register');
                return;
            }
            
            // Create user
            $userData = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone,
                'password' => $password,
                'department_id' => $departmentId,
                'role' => ROLE_USER // Default role
            ];
            
            $userId = $this->userModel->createUser($userData);
            
            // Log the action
            $this->auditModel->log($userId, 'REGISTER', 'users', $userId, 'New user registered');
            
            clearOldInput();
            $this->setFlash('success', 'Registration successful! Please login.');
            $this->redirect('auth/login');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred during registration. Please try again.');
            $this->redirect('auth/register');
        }
    }
    
    /**
     * Handle logout
     */
    public function logout() {
        if ($this->isAuthenticated()) {
            $userId = $_SESSION['user_id'];
            
            // Log the action
            $this->auditModel->log($userId, 'LOGOUT', 'users', $userId, 'User logged out');
            
            // Destroy session
            session_destroy();
        }
        
        $this->setFlash('success', 'You have been logged out successfully');
        $this->redirect('auth/login');
    }
}
