<?php
/**
 * Application Entry Point
 * Front Controller
 */


// Load configuration
require_once __DIR__ . '/../config/app.php';

// Start session
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/functions.php';

// Load core classes
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Model.php';

// Initialize router
$router = new Router();

// ============================================
// ROUTES DEFINITION
// ============================================

// Home - redirect to dashboard or login
$router->get('/', 'DashboardController', 'index', 'AuthMiddleware');
$router->get('/index.php', 'DashboardController', 'index', 'AuthMiddleware');

// Authentication Routes
$router->get('/auth/login', 'AuthController', 'showLogin');
$router->post('/auth/login', 'AuthController', 'login');
$router->get('/auth/register', 'AuthController', 'showRegister');
$router->post('/auth/register', 'AuthController', 'register');
$router->get('/auth/logout', 'AuthController', 'logout');

// Dashboard
$router->get('/dashboard', 'DashboardController', 'index', 'AuthMiddleware');

// Requests
$router->get('/requests', 'RequestController', 'index', 'AuthMiddleware');
$router->get('/requests/create', 'RequestController', 'create', 'AuthMiddleware');
$router->post('/requests/store', 'RequestController', 'store', 'AuthMiddleware');
$router->get('/requests/view', 'RequestController', 'viewRequest', 'AuthMiddleware');
$router->post('/requests/cancel', 'RequestController', 'cancel', 'AuthMiddleware');

// Approvals (HOD only)
$router->get('/approvals/queue', 'ApprovalController', 'queue', 'AuthMiddleware');
$router->post('/approvals/approve', 'ApprovalController', 'approve', 'AuthMiddleware');
$router->post('/approvals/reject', 'ApprovalController', 'reject', 'AuthMiddleware');
$router->get('/approvals/history', 'ApprovalController', 'history', 'AuthMiddleware');

// Disbursements (Admin only)
$router->get('/disbursements', 'DisbursementController', 'index', 'AuthMiddleware');
$router->get('/disbursements/pending', 'DisbursementController', 'pending', 'AuthMiddleware');
$router->post('/disbursements/disburse', 'DisbursementController', 'disburse', 'AuthMiddleware');
$router->post('/disbursements/reject', 'DisbursementController', 'reject', 'AuthMiddleware');
$router->post('/disbursements/add-funds', 'DisbursementController', 'addFunds', 'AuthMiddleware');

// Petty Cash Treasury Management
$router->get('/petty-cash/manage', 'DisbursementController', 'manage', 'AuthMiddleware');
$router->post('/petty-cash/sync', 'DisbursementController', 'sync', 'AuthMiddleware');

// Reports
$router->get('/reports', 'ReportController', 'index', 'AuthMiddleware');
$router->get('/reports/master', 'ReportController', 'master', 'AuthMiddleware');
$router->get('/reports/monthly-summary', 'ReportController', 'monthlySummary', 'AuthMiddleware');
$router->get('/reports/transactions', 'ReportController', 'transactions', 'AuthMiddleware');
$router->get('/reports/users', 'ReportController', 'users', 'AuthMiddleware');
$router->get('/reports/departments', 'ReportController', 'departments', 'AuthMiddleware');

// Audit Logs (Admin only)
$router->get('/audit', 'AuditController', 'index', 'AuthMiddleware');

// Department Management (Admin only)
$router->get('/departments', 'DepartmentController', 'index', 'AuthMiddleware');
$router->get('/departments/create', 'DepartmentController', 'create', 'AuthMiddleware');
$router->post('/departments/store', 'DepartmentController', 'store', 'AuthMiddleware');
$router->get('/departments/edit', 'DepartmentController', 'edit', 'AuthMiddleware');
$router->post('/departments/update', 'DepartmentController', 'update', 'AuthMiddleware');
$router->post('/departments/delete', 'DepartmentController', 'delete', 'AuthMiddleware');

// User Management (Admin and HOD)
$router->get('/users', 'UserController', 'index', 'AuthMiddleware');
$router->get('/users/create', 'UserController', 'create', 'AuthMiddleware');
$router->post('/users/store', 'UserController', 'store', 'AuthMiddleware');
$router->get('/users/edit', 'UserController', 'edit', 'AuthMiddleware');
$router->post('/users/update', 'UserController', 'update', 'AuthMiddleware');
$router->post('/users/delete', 'UserController', 'delete', 'AuthMiddleware');

// Profile (All users)
$router->get('/profile', 'UserController', 'profile', 'AuthMiddleware');
$router->post('/profile/update', 'UserController', 'updateProfile', 'AuthMiddleware');

// Notifications
$router->get('/notifications/recent', 'NotificationController', 'getRecent', 'AuthMiddleware');
$router->post('/notifications/mark-read', 'NotificationController', 'markRead', 'AuthMiddleware');


// Dispatch the request
$router->dispatch();
