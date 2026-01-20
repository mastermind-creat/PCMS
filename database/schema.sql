-- Petty Cash Management System (PCMS) Database Schema
-- Created: 2026-01-19
-- Database: pcms_db

CREATE DATABASE IF NOT EXISTS pcms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pcms_db;

-- ============================================
-- DEPARTMENTS TABLE
-- ============================================
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- CATEGORIES TABLE
-- ============================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'hod', 'user') NOT NULL DEFAULT 'user',
    user_type ENUM('staff', 'student') DEFAULT 'staff',
    department_id INT,
    is_active TINYINT(1) DEFAULT 1,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_department (department_id)
) ENGINE=InnoDB;

-- ============================================
-- PETTY CASH REQUESTS TABLE
-- ============================================
CREATE TABLE petty_cash_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    department_id INT NOT NULL,
    category_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    purpose TEXT NOT NULL,
    request_date DATE NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'disbursed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_request_date (request_date),
    INDEX idx_user (user_id),
    INDEX idx_department (department_id)
) ENGINE=InnoDB;

-- ============================================
-- APPROVALS TABLE
-- ============================================
CREATE TABLE approvals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    approver_id INT NOT NULL,
    status ENUM('approved', 'rejected') NOT NULL,
    comments TEXT,
    approved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES petty_cash_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (approver_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_request (request_id),
    INDEX idx_approver (approver_id)
) ENGINE=InnoDB;

-- ============================================
-- DISBURSEMENTS TABLE
-- ============================================
CREATE TABLE disbursements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    disbursed_by INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    disbursement_date DATE NOT NULL,
    payment_method ENUM('cash', 'cheque', 'bank_transfer') DEFAULT 'cash',
    reference_number VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES petty_cash_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (disbursed_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_request (request_id),
    INDEX idx_disbursement_date (disbursement_date)
) ENGINE=InnoDB;

-- ============================================
-- PETTY CASH BALANCE TABLE
-- ============================================
CREATE TABLE petty_cash_balance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total_allocation DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    total_disbursed DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    current_balance DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert initial balance record
INSERT INTO petty_cash_balance (total_allocation, total_disbursed, current_balance) 
VALUES (100000.00, 0.00, 100000.00);

-- ============================================
-- AUDIT LOGS TABLE
-- ============================================
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- ============================================
-- NOTIFICATIONS TABLE
-- ============================================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    type VARCHAR(50) DEFAULT 'info',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_is_read (is_read)
) ENGINE=InnoDB;

-- ============================================
-- PETTY CASH TOPUPS TABLE
-- ============================================
CREATE TABLE petty_cash_topups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL,
    description TEXT,
    added_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_added_by (added_by)
) ENGINE=InnoDB;

-- ============================================
-- TRIGGERS FOR AUTOMATIC BALANCE UPDATE
-- ============================================
DELIMITER //

-- Update balance when funds are disbursed
CREATE TRIGGER after_disbursement_insert
AFTER INSERT ON disbursements
FOR EACH ROW
BEGIN
    UPDATE petty_cash_balance
    SET total_disbursed = total_disbursed + NEW.amount,
        current_balance = total_allocation - (total_disbursed + NEW.amount);
END//

-- Update balance when funds are topped up
CREATE TRIGGER after_topup_insert
AFTER INSERT ON petty_cash_topups
FOR EACH ROW
BEGIN
    UPDATE petty_cash_balance
    SET total_allocation = total_allocation + NEW.amount,
        current_balance = current_balance + NEW.amount;
END//

DELIMITER ;
