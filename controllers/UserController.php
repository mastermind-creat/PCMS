<?php
/**
 * UserController
 * User management and profile
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../models/AuditLog.php';

class UserController extends Controller {
    private $userModel;
    private $departmentModel;
    private $auditModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->departmentModel = new Department();
        $this->auditModel = new AuditLog();
    }
    
    /**
     * List all users (Admin and HOD)
     */
    public function index() {
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        $role = getCurrentUserRole();
        $departmentId = $_SESSION['department_id'];
        
        $filters = [];
        $filters['search'] = $this->getQuery('search');
        
        // HOD can only see their department
        if ($role === ROLE_HOD) {
            $filters['department_id'] = $departmentId;
        } else {
            // Admin can filter by anything
            $filters['role'] = $this->getQuery('role');
            if ($this->getQuery('department')) {
                $filters['department_id'] = $this->getQuery('department');
            }
        }
        
        $users = $this->userModel->getUsersWithDepartments($filters);
        $departments = $this->departmentModel->all();
        
        $this->view('users/index', [
            'users' => $users,
            'departments' => $departments
        ]);
    }
    
    /**
     * Show create form (Admin and HOD)
     */
    public function create() {
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        $departments = $this->departmentModel->all();
        
        $this->view('users/create', [
            'departments' => $departments
        ]);
    }
    
    /**
     * Store new user (Admin and HOD)
     */
    public function store() {
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        try {
            $this->validateCsrf();
            
            $currentUserRole = getCurrentUserRole();
            
            $firstName = $this->sanitize($this->getPost('first_name'));
            $lastName = $this->sanitize($this->getPost('last_name'));
            $email = $this->sanitize($this->getPost('email'));
            $phone = $this->sanitize($this->getPost('phone'));
            $password = $this->getPost('password');
            
            // Role and department logic
            if ($currentUserRole === ROLE_HOD) {
                // HOD can only create 'user' role in their own department
                $role = ROLE_USER;
                $departmentId = $_SESSION['department_id'];
            } else {
                $role = $this->getPost('role');
                $departmentId = $this->getPost('department_id');
            }
            
            $userType = $this->getPost('user_type', 'staff');
            
            // Validation
            $errors = [];
            if (empty($firstName)) $errors[] = 'First name is required';
            if (empty($lastName)) $errors[] = 'Last name is required';
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Valid email is required';
            }
            if (empty($password) || strlen($password) < PASSWORD_MIN_LENGTH) {
                $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters';
            }
            if (empty($role) || !in_array($role, [ROLE_ADMIN, ROLE_HOD, ROLE_USER])) {
                $errors[] = 'Valid role is required';
            }
            if (empty($departmentId)) $errors[] = 'Department is required';
            if (!in_array($userType, ['staff', 'student'])) $errors[] = 'Invalid user type';
            
            // Check if email exists
            if ($this->userModel->findByEmail($email)) {
                $errors[] = 'Email already exists';
            }
            
            if (!empty($errors)) {
                setOldInput($_POST);
                $this->setFlash('error', implode('<br>', $errors));
                $this->redirect('users/create');
                return;
            }
            
            // Create user
            $userId = $this->userModel->createUser([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone,
                'password' => $password,
                'role' => $role,
                'department_id' => $departmentId,
                'user_type' => $userType
            ]);
            
            // Log action
            $this->auditModel->log(
                getCurrentUserId(),
                'CREATE_USER',
                'users',
                $userId,
                "Created user account for {$firstName} {$lastName} ({$email})"
            );
            
            clearOldInput();
            $this->setFlash('success', 'User created successfully');
            $this->redirect('users');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred. Please try again.');
            $this->redirect('users/create');
        }
    }
    
    /**
     * Show edit form (Admin and HOD)
     */
    public function edit() {
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        $id = $this->getQuery('id');
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('users');
            return;
        }
        
        // HOD can only edit users in their department
        if (getCurrentUserRole() === ROLE_HOD) {
            if ($user['department_id'] != $_SESSION['department_id'] || $user['role'] !== ROLE_USER) {
                $this->setFlash('error', 'Access denied');
                $this->redirect('users');
                return;
            }
        }
        
        $departments = $this->departmentModel->all();
        
        $this->view('users/edit', [
            'user' => $user,
            'departments' => $departments
        ]);
    }
    
    /**
     * Update user (Admin and HOD)
     */
    public function update() {
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        try {
            $this->validateCsrf();
            
            $id = $this->getPost('id');
            $user = $this->userModel->find($id);
            
            if (!$user) {
                $this->setFlash('error', 'User not found');
                $this->redirect('users');
                return;
            }
            
            $currentUserRole = getCurrentUserRole();
            
            // HOD can only edit users in their department
            if ($currentUserRole === ROLE_HOD) {
                if ($user['department_id'] != $_SESSION['department_id'] || $user['role'] !== ROLE_USER) {
                    $this->setFlash('error', 'Access denied');
                    $this->redirect('users');
                    return;
                }
            }
            
            $firstName = $this->sanitize($this->getPost('first_name'));
            $lastName = $this->sanitize($this->getPost('last_name'));
            $email = $this->sanitize($this->getPost('email'));
            $phone = $this->sanitize($this->getPost('phone'));
            $password = $this->getPost('password');
            
            // Role and department logic
            if ($currentUserRole === ROLE_HOD) {
                // HOD cannot change role or department
                $role = $user['role'];
                $departmentId = $user['department_id'];
                $isActive = $user['is_active'];
            } else {
                $role = $this->getPost('role');
                $departmentId = $this->getPost('department_id');
                $isActive = $this->getPost('is_active') ? 1 : 0;
            }
            
            $userType = $this->getPost('user_type', $user['user_type']);
            
            // Validation
            $errors = [];
            if (empty($firstName)) $errors[] = 'First name is required';
            if (empty($lastName)) $errors[] = 'Last name is required';
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Valid email is required';
            }
            if (empty($role)) $errors[] = 'Role is required';
            if (empty($departmentId)) $errors[] = 'Department is required';
            if (!in_array($userType, ['staff', 'student'])) $errors[] = 'Invalid user type';
            
            // Check email uniqueness
            $existingUser = $this->userModel->findByEmail($email);
            if ($existingUser && $existingUser['id'] != $id) {
                $errors[] = 'Email already exists';
            }
            
            if (!empty($errors)) {
                $this->setFlash('error', implode('<br>', $errors));
                $this->redirect('users/edit?id=' . $id);
                return;
            }
            
            // Update data
            $updateData = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone,
                'role' => $role,
                'department_id' => $departmentId,
                'user_type' => $userType,
                'is_active' => $isActive
            ];
            
            // Update password if provided
            if (!empty($password)) {
                if (strlen($password) < PASSWORD_MIN_LENGTH) {
                    $this->setFlash('error', 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters');
                    $this->redirect('users/edit?id=' . $id);
                    return;
                }
                $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
            }
            
            $this->userModel->update($id, $updateData);
            
            // Log action
            $this->auditModel->log(
                getCurrentUserId(),
                'UPDATE_USER',
                'users',
                $id,
                "Updated user account for {$firstName} {$lastName}"
            );
            
            $this->setFlash('success', 'User updated successfully');
            $this->redirect('users');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred. Please try again.');
            $this->redirect('users/edit?id=' . $id);
        }
    }
    
    /**
     * Delete user (Admin and HOD)
     */
    public function delete() {
        $this->requireAnyRole([ROLE_ADMIN, ROLE_HOD]);
        
        try {
            $this->validateCsrf();
            
            $id = $this->getPost('id');
            $user = $this->userModel->find($id);
            
            if (!$user) {
                $this->json(['success' => false, 'message' => 'User not found'], 404);
                return;
            }
            
            // Prevent deleting own account
            if ($id == getCurrentUserId()) {
                $this->json(['success' => false, 'message' => 'Cannot delete your own account'], 400);
                return;
            }
            
            // HOD can only delete users in their department
            if (getCurrentUserRole() === ROLE_HOD) {
                if ($user['department_id'] != $_SESSION['department_id'] || $user['role'] !== ROLE_USER) {
                    $this->json(['success' => false, 'message' => 'Access denied'], 403);
                    return;
                }
            }
            
            $this->userModel->delete($id);
            
            // Log action
            $this->auditModel->log(
                getCurrentUserId(),
                'DELETE_USER',
                'users',
                $id,
                "Deleted user account for {$user['first_name']} {$user['last_name']}"
            );
            
            $this->json(['success' => true, 'message' => 'User deleted successfully']);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }
    
    /**
     * Show user profile
     */
    public function profile() {
        $this->requireAuth();
        
        $user = $this->userModel->getUserWithDepartment(getCurrentUserId());
        $departments = $this->departmentModel->all();
        
        $this->view('users/profile', [
            'user' => $user,
            'departments' => $departments
        ]);
    }
    
    /**
     * Update user profile
     */
    public function updateProfile() {
        $this->requireAuth();
        
        try {
            $this->validateCsrf();
            
            $userId = getCurrentUserId();
            $firstName = $this->sanitize($this->getPost('first_name'));
            $lastName = $this->sanitize($this->getPost('last_name'));
            $phone = $this->sanitize($this->getPost('phone'));
            $currentPassword = $this->getPost('current_password');
            $newPassword = $this->getPost('new_password');
            $confirmPassword = $this->getPost('confirm_password');
            
            // Validation
            $errors = [];
            if (empty($firstName)) $errors[] = 'First name is required';
            if (empty($lastName)) $errors[] = 'Last name is required';
            
            // Password change validation
            if (!empty($newPassword)) {
                if (empty($currentPassword)) {
                    $errors[] = 'Current password is required to change password';
                } else {
                    // Verify current password
                    $user = $this->userModel->find($userId);
                    if (!password_verify($currentPassword, $user['password'])) {
                        $errors[] = 'Current password is incorrect';
                    }
                }
                
                if (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
                    $errors[] = 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters';
                }
                
                if ($newPassword !== $confirmPassword) {
                    $errors[] = 'New passwords do not match';
                }
            }
            
            if (!empty($errors)) {
                $this->setFlash('error', implode('<br>', $errors));
                $this->redirect('profile');
                return;
            }
            
            // Update profile
            $updateData = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone' => $phone
            ];
            
            $this->userModel->update($userId, $updateData);
            
            // Update password if provided
            if (!empty($newPassword)) {
                $this->userModel->changePassword($userId, $newPassword);
            }
            
            // Update session
            $_SESSION['first_name'] = $firstName;
            $_SESSION['last_name'] = $lastName;
            
            // Log action
            $this->auditModel->log(
                $userId,
                'UPDATE_PROFILE',
                'users',
                $userId,
                'Updated profile information'
            );
            
            $this->setFlash('success', 'Profile updated successfully');
            $this->redirect('profile');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred. Please try again.');
            $this->redirect('profile');
        }
    }
}
