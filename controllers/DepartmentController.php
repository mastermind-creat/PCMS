<?php
/**
 * DepartmentController
 * Handles department management (Admin only)
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../models/AuditLog.php';

class DepartmentController extends Controller {
    private $departmentModel;
    private $auditModel;
    
    public function __construct() {
        $this->departmentModel = new Department();
        $this->auditModel = new AuditLog();
    }
    
    /**
     * List all departments
     */
    public function index() {
        $this->requireRole(ROLE_ADMIN);
        
        $departments = $this->departmentModel->all();
        
        $this->view('departments/index', [
            'departments' => $departments
        ]);
    }
    
    /**
     * Show create form
     */
    public function create() {
        $this->requireRole(ROLE_ADMIN);
        $this->view('departments/create');
    }
    
    /**
     * Store new department
     */
    public function store() {
        $this->requireRole(ROLE_ADMIN);
        
        try {
            $this->validateCsrf();
            
            $name = $this->sanitize($this->getPost('name'));
            $description = $this->sanitize($this->getPost('description'));
            
            if (empty($name)) {
                $this->setFlash('error', 'Department name is required');
                $this->redirect('departments/create');
                return;
            }
            
            $deptId = $this->departmentModel->create([
                'name' => $name,
                'description' => $description
            ]);
            
            $this->auditModel->log(
                getCurrentUserId(),
                'CREATE_DEPARTMENT',
                'departments',
                $deptId,
                "Created department: {$name}"
            );
            
            $this->setFlash('success', 'Department created successfully');
            $this->redirect('departments');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred. Department name might already exist.');
            $this->redirect('departments/create');
        }
    }
    
    /**
     * Show edit form
     */
    public function edit() {
        $this->requireRole(ROLE_ADMIN);
        
        $id = $this->getQuery('id');
        $department = $this->departmentModel->find($id);
        
        if (!$department) {
            $this->setFlash('error', 'Department not found');
            $this->redirect('departments');
            return;
        }
        
        $this->view('departments/edit', ['department' => $department]);
    }
    
    /**
     * Update department
     */
    public function update() {
        $this->requireRole(ROLE_ADMIN);
        
        try {
            $this->validateCsrf();
            
            $id = $this->getPost('id');
            $name = $this->sanitize($this->getPost('name'));
            $description = $this->sanitize($this->getPost('description'));
            
            if (empty($name)) {
                $this->setFlash('error', 'Department name is required');
                $this->redirect('departments/edit?id=' . $id);
                return;
            }
            
            $this->departmentModel->update($id, [
                'name' => $name,
                'description' => $description
            ]);
            
            $this->auditModel->log(
                getCurrentUserId(),
                'UPDATE_DEPARTMENT',
                'departments',
                $id,
                "Updated department: {$name}"
            );
            
            $this->setFlash('success', 'Department updated successfully');
            $this->redirect('departments');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'An error occurred. Please try again.');
            $this->redirect('departments/edit?id=' . $id);
        }
    }
    
    /**
     * Delete department
     */
    public function delete() {
        $this->requireRole(ROLE_ADMIN);
        
        try {
            $this->validateCsrf();
            
            $id = $this->getPost('id');
            $department = $this->departmentModel->find($id);
            
            if (!$department) {
                $this->json(['success' => false, 'message' => 'Department not found'], 404);
                return;
            }
            
            $this->departmentModel->delete($id);
            
            $this->auditModel->log(
                getCurrentUserId(),
                'DELETE_DEPARTMENT',
                'departments',
                $id,
                "Deleted department: {$department['name']}"
            );
            
            $this->json(['success' => true, 'message' => 'Department deleted successfully']);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Cannot delete department. It may be in use.'], 400);
        }
    }
}
