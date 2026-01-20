<?php
/**
 * ProfileController
 * User profile management
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../models/AuditLog.php';

class ProfileController extends Controller {
    private $userModel;
    private $departmentModel;
    private $auditModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->departmentModel = new Department();
        $this->auditModel = new AuditLog();
    }
    
    /**
     * Show user profile
     */
    public function index() {
        $this->requireAuth();
        
        $userId = getCurrentUserId();
        $user = $this->userModel->getUserWithDepartment($userId);
        
        $this->view('profile/index', [
            'user' => $user
        ]);
    }
    
    /**
     * Show edit profile form
     */
    public function edit() {
        $this->requireAuth();
        
        $userId = getCurrentUserId();
        $user = $this->userModel->find($userId);
        $departments = $this->departmentModel->all();
        
        $this->view('profile/edit', [
            'user' => $user,
            'departments' => $departments
        ]);
    }
    
    /**
     * Update profile
     */
    public function update() {
        $this->requireAuth();
        
        try {
            $this->validateCsrf();
            
            $userId = getCurrentUserId();
            $firstName = $this->sanitize($this->getPost('first_name'));
            $lastName = $this->sanitize($this->getPost('last_name'));
            $email = $this->sanitize($this->getPost('email'));
            $phone = $this->sanitize($this->getPost('phone'));
            
            // Validation
            $errors = [];
            if (empty($firstName)) $errors[] = 'First name is required';
            if (empty($lastName)) $errors[] = 'Last name is required';
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Valid email is required';
            }
            
            // Check email uniqueness
            $existingUser = $this->userModel->findByEmail($email);
            if ($existingUser && $existingUser['id'] != $userId) {
                $errors[] = 'Email already exists';
            }
            
            if (!empty($errors)) {
                $this->setFlash('error', implode('<br>', $errors));
                $this->redirect('profile/edit');
                return;
            }
            
            // Update profile
            $this->userModel->update($userId, [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone
            ]);
            
            // Update session
            $_SESSION['first_name'] = $firstName;
            $_SESSION['last_name'] = $lastName;
            $_SESSION['email'] = $email;
            
            // Log action
            $this->auditModel->log(
                $userId,
                'UPDATE_PROFILE',
                'users',
                $userId,
                "Updated own profile"
            );
            
            $this->setFlash('success', 'Profile updated successfully');
            $this->redirect('profile');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred. Please try again.');
            $this->redirect('profile/edit');
        }
    }
    
    /**
     * Change password
     */
    public function changePassword() {
        $this->requireAuth();
        
        try {
            $this->validateCsrf();
            
            $userId = getCurrentUserId();
            $currentPassword = $this->getPost('current_password');
            $newPassword = $this->getPost('new_password');
            $confirmPassword = $this->getPost('confirm_password');
            
            // Validation
            $errors = [];
            if (empty($currentPassword)) $errors[] = 'Current password is required';
            if (empty($newPassword)) $errors[] = 'New password is required';
            if (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
                $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters';
            }
            if ($newPassword !== $confirmPassword) {
                $errors[] = 'Passwords do not match';
            }
            
            if (!empty($errors)) {
                $this->json(['success' => false, 'message' => implode('<br>', $errors)], 400);
                return;
            }
            
            // Verify current password
            $user = $this->userModel->find($userId);
            if (!password_verify($currentPassword, $user['password'])) {
                $this->json(['success' => false, 'message' => 'Current password is incorrect'], 400);
                return;
            }
            
            // Update password
            $this->userModel->changePassword($userId, $newPassword);
            
            // Log action
            $this->auditModel->log(
                $userId,
                'CHANGE_PASSWORD',
                'users',
                $userId,
                "Changed password"
            );
            
            $this->json(['success' => true, 'message' => 'Password changed successfully']);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }
}
