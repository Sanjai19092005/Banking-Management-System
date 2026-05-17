-- ============================================
-- BANKING MANAGEMENT SYSTEM DATABASE SCHEMA
-- ============================================
-- This SQL file creates the complete database structure
-- for the Banking Management System
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS banking_system;
USE banking_system;

-- ============================================
-- TABLE: ADMINS
-- Stores admin user information
-- ============================================
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    INDEX idx_admin_username (username),
    INDEX idx_admin_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: USERS
-- Stores customer user information
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    date_of_birth DATE,
    aadhar_number VARCHAR(12),
    pan_number VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    INDEX idx_user_username (username),
    INDEX idx_user_email (email),
    INDEX idx_user_phone (phone),
    CONSTRAINT chk_aadhar_length CHECK (LENGTH(aadhar_number) = 12 OR aadhar_number IS NULL),
    CONSTRAINT chk_pan_length CHECK (LENGTH(pan_number) = 10 OR pan_number IS NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: ACCOUNTS
-- Stores bank account information
-- ============================================
CREATE TABLE IF NOT EXISTS accounts (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    account_number VARCHAR(16) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    account_type ENUM('savings', 'current', 'fixed_deposit') NOT NULL DEFAULT 'savings',
    account_name VARCHAR(100) NOT NULL,
    balance DECIMAL(15, 2) DEFAULT 0.00,
    minimum_balance DECIMAL(15, 2) DEFAULT 1000.00,
    interest_rate DECIMAL(5, 2) DEFAULT 3.50,
    status ENUM('active', 'inactive', 'frozen', 'closed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_account_number (account_number),
    INDEX idx_account_user (user_id),
    INDEX idx_account_status (status),
    CONSTRAINT fk_account_user FOREIGN KEY (user_id) 
        REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT chk_balance_non_negative CHECK (balance >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: TRANSACTIONS
-- Stores all transaction records
-- ============================================
CREATE TABLE IF NOT EXISTS transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    transaction_type ENUM('deposit', 'withdrawal', 'transfer', 'loan_disbursement', 'loan_repayment', 'interest') NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    balance_after DECIMAL(15, 2) NOT NULL,
    description TEXT,
    reference_account VARCHAR(16) NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('completed', 'pending', 'failed', 'cancelled') DEFAULT 'completed',
    INDEX idx_transaction_account (account_id),
    INDEX idx_transaction_date (transaction_date),
    INDEX idx_transaction_type (transaction_type),
    INDEX idx_transaction_status (status),
    CONSTRAINT fk_transaction_account FOREIGN KEY (account_id) 
        REFERENCES accounts(account_id) ON DELETE CASCADE,
    CONSTRAINT chk_transaction_amount CHECK (amount > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: LOANS
-- Stores loan application and details
-- ============================================
CREATE TABLE IF NOT EXISTS loans (
    loan_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    loan_type ENUM('personal', 'home', 'education', 'car', 'business') NOT NULL,
    loan_amount DECIMAL(15, 2) NOT NULL,
    interest_rate DECIMAL(5, 2) NOT NULL,
    tenure_months INT NOT NULL,
    emi_amount DECIMAL(15, 2) NOT NULL,
    total_amount DECIMAL(15, 2) NOT NULL,
    amount_paid DECIMAL(15, 2) DEFAULT 0.00,
    remaining_amount DECIMAL(15, 2) NOT NULL,
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approval_date TIMESTAMP NULL,
    status ENUM('pending', 'approved', 'rejected', 'disbursed', 'completed', 'defaulted') DEFAULT 'pending',
    approved_by INT NULL,
    purpose TEXT,
    INDEX idx_loan_account (account_id),
    INDEX idx_loan_status (status),
    INDEX idx_loan_type (loan_type),
    CONSTRAINT fk_loan_account FOREIGN KEY (account_id) 
        REFERENCES accounts(account_id) ON DELETE CASCADE,
    CONSTRAINT fk_loan_admin FOREIGN KEY (approved_by) 
        REFERENCES admins(admin_id) ON DELETE SET NULL,
    CONSTRAINT chk_loan_amount CHECK (loan_amount > 0),
    CONSTRAINT chk_tenure CHECK (tenure_months > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: LOAN_REPAYMENTS
-- Stores loan repayment history
-- ============================================
CREATE TABLE IF NOT EXISTS loan_repayments (
    repayment_id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT NOT NULL,
    account_id INT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_method ENUM('account', 'cash', 'online') DEFAULT 'account',
    status ENUM('completed', 'pending', 'failed') DEFAULT 'completed',
    INDEX idx_repayment_loan (loan_id),
    INDEX idx_repayment_account (account_id),
    INDEX idx_repayment_date (payment_date),
    CONSTRAINT fk_repayment_loan FOREIGN KEY (loan_id) 
        REFERENCES loans(loan_id) ON DELETE CASCADE,
    CONSTRAINT fk_repayment_account FOREIGN KEY (account_id) 
        REFERENCES accounts(account_id) ON DELETE CASCADE,
    CONSTRAINT chk_repayment_amount CHECK (amount > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- INSERT SAMPLE DATA
-- ============================================

-- Insert Admin User
INSERT INTO admins (username, password, email, full_name) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@bank.com', 'System Administrator');

-- Insert Sample Users
INSERT INTO users (username, password, email, full_name, phone, address, date_of_birth, aadhar_number, pan_number) 
VALUES 
('john_doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'john@example.com', 'John Doe', '9876543210', '123 Main St, City', '1990-01-15', '123456789012', 'ABCDE1234F'),
('jane_smith', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'jane@example.com', 'Jane Smith', '9876543211', '456 Oak Ave, Town', '1992-05-20', '234567890123', 'BCDEF5678G');

-- Insert Sample Accounts
INSERT INTO accounts (account_number, user_id, account_type, account_name, balance, interest_rate) 
VALUES 
('1000000000001234', 1, 'savings', 'John Doe - Savings Account', 50000.00, 3.50),
('1000000000001235', 2, 'savings', 'Jane Smith - Savings Account', 75000.00, 3.50);

-- Insert Sample Transactions
INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description) 
VALUES 
(1, 'deposit', 50000.00, 50000.00, 'Initial Deposit'),
(2, 'deposit', 75000.00, 75000.00, 'Initial Deposit');

-- ============================================
-- END OF SCHEMA
-- ============================================
