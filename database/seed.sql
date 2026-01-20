-- Petty Cash Management System (PCMS) - Sample Data
-- This file populates the database with initial data for testing

USE pcms_db;

-- ============================================
-- DEPARTMENTS
-- ============================================
INSERT INTO departments (name, description) VALUES
('Administration', 'Administrative department'),
('Finance', 'Finance and accounting department'),
('Human Resources', 'HR and personnel management'),
('IT', 'Information Technology department'),
('Procurement', 'Procurement and supplies'),
('Maintenance', 'Facilities and maintenance');

-- ============================================
-- CATEGORIES
-- ============================================
INSERT INTO categories (name, description) VALUES
('Office Supplies', 'Stationery, printing materials, etc.'),
('Travel & Transport', 'Fuel, transport allowances, parking'),
('Utilities', 'Electricity, water, internet bills'),
('Refreshments', 'Tea, coffee, meeting refreshments'),
('Maintenance & Repairs', 'Minor repairs and maintenance'),
('Communication', 'Airtime, postage, courier services'),
('Miscellaneous', 'Other petty cash expenses');

-- ============================================
-- USERS
-- ============================================
-- Password for all users: password123 (hashed with bcrypt)
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi

-- Admin User (Principal/Bursar)
INSERT INTO users (first_name, last_name, email, phone, password, role, department_id) VALUES
('Wamani', 'Chrispine', 'admin@school.ac.ke', '+254712345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- HOD Users (Heads of Department)
INSERT INTO users (first_name, last_name, email, phone, password, role, department_id) VALUES
('Mary', 'Wanjiku', 'hod.finance@school.ac.ke', '+254723456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hod', 2),
('Peter', 'Ochieng', 'hod.it@school.ac.ke', '+254734567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hod', 4),
('Grace', 'Akinyi', 'hod.hr@school.ac.ke', '+254745678901', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hod', 3);

-- Regular Users (Staff)
INSERT INTO users (first_name, last_name, email, phone, password, role, department_id) VALUES
('James', 'Mwangi', 'james.mwangi@school.ac.ke', '+254756789012', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 2),
('Sarah', 'Njeri', 'sarah.njeri@school.ac.ke', '+254767890123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 4),
('David', 'Kipchoge', 'david.kipchoge@school.ac.ke', '+254778901234', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 5),
('Lucy', 'Adhiambo', 'lucy.adhiambo@school.ac.ke', '+254789012345', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 3);

-- ============================================
-- SAMPLE PETTY CASH REQUESTS
-- ============================================
INSERT INTO petty_cash_requests (request_number, user_id, department_id, category_id, amount, purpose, request_date, status) VALUES
('PCR-2026-001', 5, 2, 1, 2500.00, 'Purchase of office stationery for Finance department', '2026-01-15', 'approved'),
('PCR-2026-002', 6, 4, 2, 5000.00, 'Fuel for official vehicle - IT department field visit', '2026-01-16', 'approved'),
('PCR-2026-003', 7, 5, 5, 3500.00, 'Repair of office printer', '2026-01-17', 'pending'),
('PCR-2026-004', 8, 3, 4, 1500.00, 'Refreshments for HR training session', '2026-01-18', 'pending'),
('PCR-2026-005', 5, 2, 6, 1000.00, 'Airtime for department mobile phones', '2026-01-19', 'pending');

-- ============================================
-- SAMPLE APPROVALS
-- ============================================
INSERT INTO approvals (request_id, approver_id, status, comments) VALUES
(1, 2, 'approved', 'Approved - necessary office supplies'),
(2, 3, 'approved', 'Approved - official duty confirmed');

-- ============================================
-- SAMPLE DISBURSEMENTS
-- ============================================
INSERT INTO disbursements (request_id, disbursed_by, amount, disbursement_date, payment_method, reference_number, notes) VALUES
(1, 1, 2500.00, '2026-01-16', 'cash', 'CASH-001', 'Cash disbursed to James Mwangi'),
(2, 1, 5000.00, '2026-01-17', 'cash', 'CASH-002', 'Cash disbursed to Sarah Njeri');

-- Update request status to disbursed
UPDATE petty_cash_requests SET status = 'disbursed' WHERE id IN (1, 2);

-- ============================================
-- SAMPLE AUDIT LOGS
-- ============================================
INSERT INTO audit_logs (user_id, action, table_name, record_id, description, ip_address) VALUES
(1, 'LOGIN', 'users', 1, 'Admin logged in', '127.0.0.1'),
(5, 'CREATE_REQUEST', 'petty_cash_requests', 1, 'Created petty cash request PCR-2026-001', '127.0.0.1'),
(2, 'APPROVE_REQUEST', 'petty_cash_requests', 1, 'Approved request PCR-2026-001', '127.0.0.1'),
(1, 'DISBURSE_FUNDS', 'disbursements', 1, 'Disbursed KES 2,500.00 for request PCR-2026-001', '127.0.0.1');
