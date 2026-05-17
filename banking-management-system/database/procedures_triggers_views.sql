-- ============================================
-- STORED PROCEDURES, TRIGGERS, AND VIEWS
-- Banking Management System
-- ============================================

USE banking_system;

-- ============================================
-- STORED PROCEDURES
-- ============================================

-- Procedure: Generate Account Number
DELIMITER //
CREATE PROCEDURE GenerateAccountNumber(OUT account_number VARCHAR(16))
BEGIN
    DECLARE prefix VARCHAR(4) DEFAULT '1000';
    DECLARE random_num BIGINT;
    
    SET random_num = FLOOR(RAND() * 900000000000) + 100000000000;
    SET account_number = CONCAT(prefix, random_num);
END //
DELIMITER ;

-- Procedure: Create New Account
DELIMITER //
CREATE PROCEDURE CreateAccount(
    IN p_user_id INT,
    IN p_account_type VARCHAR(20),
    IN p_account_name VARCHAR(100),
    IN p_initial_balance DECIMAL(15,2),
    OUT p_account_number VARCHAR(16)
)
BEGIN
    DECLARE new_account_number VARCHAR(16);
    
    -- Generate account number
    CALL GenerateAccountNumber(new_account_number);
    
    -- Insert account
    INSERT INTO accounts (account_number, user_id, account_type, account_name, balance)
    VALUES (new_account_number, p_user_id, p_account_type, p_account_name, p_initial_balance);
    
    -- Record initial deposit transaction
    IF p_initial_balance > 0 THEN
        INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description)
        VALUES (LAST_INSERT_ID(), 'deposit', p_initial_balance, p_initial_balance, 'Initial Deposit');
    END IF;
    
    SET p_account_number = new_account_number;
END //
DELIMITER ;

-- Procedure: Deposit Money
DELIMITER //
CREATE PROCEDURE DepositMoney(
    IN p_account_number VARCHAR(16),
    IN p_amount DECIMAL(15,2),
    IN p_description TEXT,
    OUT p_success BOOLEAN,
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_account_id INT;
    DECLARE v_current_balance DECIMAL(15,2);
    DECLARE v_account_status VARCHAR(20);
    
    -- Get account details
    SELECT account_id, balance, status INTO v_account_id, v_current_balance, v_account_status
    FROM accounts WHERE account_number = p_account_number;
    
    -- Validate account
    IF v_account_id IS NULL THEN
        SET p_success = FALSE;
        SET p_message = 'Account not found';
    ELSEIF v_account_status != 'active' THEN
        SET p_success = FALSE;
        SET p_message = 'Account is not active';
    ELSEIF p_amount <= 0 THEN
        SET p_success = FALSE;
        SET p_message = 'Invalid amount';
    ELSE
        -- Start transaction
        START TRANSACTION;
        
        -- Update balance
        UPDATE accounts 
        SET balance = balance + p_amount, updated_at = CURRENT_TIMESTAMP
        WHERE account_id = v_account_id;
        
        -- Record transaction
        INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description)
        VALUES (v_account_id, 'deposit', p_amount, v_current_balance + p_amount, p_description);
        
        COMMIT;
        
        SET p_success = TRUE;
        SET p_message = 'Deposit successful';
    END IF;
END //
DELIMITER ;

-- Procedure: Withdraw Money
DELIMITER //
CREATE PROCEDURE WithdrawMoney(
    IN p_account_number VARCHAR(16),
    IN p_amount DECIMAL(15,2),
    IN p_description TEXT,
    OUT p_success BOOLEAN,
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_account_id INT;
    DECLARE v_current_balance DECIMAL(15,2);
    DECLARE v_minimum_balance DECIMAL(15,2);
    DECLARE v_account_status VARCHAR(20);
    
    -- Get account details
    SELECT account_id, balance, minimum_balance, status 
    INTO v_account_id, v_current_balance, v_minimum_balance, v_account_status
    FROM accounts WHERE account_number = p_account_number;
    
    -- Validate account
    IF v_account_id IS NULL THEN
        SET p_success = FALSE;
        SET p_message = 'Account not found';
    ELSEIF v_account_status != 'active' THEN
        SET p_success = FALSE;
        SET p_message = 'Account is not active';
    ELSEIF p_amount <= 0 THEN
        SET p_success = FALSE;
        SET p_message = 'Invalid amount';
    ELSEIF (v_current_balance - p_amount) < v_minimum_balance THEN
        SET p_success = FALSE;
        SET p_message = CONCAT('Insufficient balance. Minimum balance required: ', v_minimum_balance);
    ELSE
        -- Start transaction
        START TRANSACTION;
        
        -- Update balance
        UPDATE accounts 
        SET balance = balance - p_amount, updated_at = CURRENT_TIMESTAMP
        WHERE account_id = v_account_id;
        
        -- Record transaction
        INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description)
        VALUES (v_account_id, 'withdrawal', p_amount, v_current_balance - p_amount, p_description);
        
        COMMIT;
        
        SET p_success = TRUE;
        SET p_message = 'Withdrawal successful';
    END IF;
END //
DELIMITER ;

-- Procedure: Transfer Money
DELIMITER //
CREATE PROCEDURE TransferMoney(
    IN p_from_account VARCHAR(16),
    IN p_to_account VARCHAR(16),
    IN p_amount DECIMAL(15,2),
    IN p_description TEXT,
    OUT p_success BOOLEAN,
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_from_account_id INT;
    DECLARE v_to_account_id INT;
    DECLARE v_from_balance DECIMAL(15,2);
    DECLARE v_to_balance DECIMAL(15,2);
    DECLARE v_minimum_balance DECIMAL(15,2);
    DECLARE v_from_status VARCHAR(20);
    DECLARE v_to_status VARCHAR(20);
    
    -- Get from account details
    SELECT account_id, balance, minimum_balance, status 
    INTO v_from_account_id, v_from_balance, v_minimum_balance, v_from_status
    FROM accounts WHERE account_number = p_from_account;
    
    -- Get to account details
    SELECT account_id, balance, status 
    INTO v_to_account_id, v_to_balance, v_to_status
    FROM accounts WHERE account_number = p_to_account;
    
    -- Validate accounts
    IF v_from_account_id IS NULL THEN
        SET p_success = FALSE;
        SET p_message = 'Source account not found';
    ELSEIF v_to_account_id IS NULL THEN
        SET p_success = FALSE;
        SET p_message = 'Destination account not found';
    ELSEIF v_from_account_id = v_to_account_id THEN
        SET p_success = FALSE;
        SET p_message = 'Cannot transfer to same account';
    ELSEIF v_from_status != 'active' OR v_to_status != 'active' THEN
        SET p_success = FALSE;
        SET p_message = 'One or both accounts are not active';
    ELSEIF p_amount <= 0 THEN
        SET p_success = FALSE;
        SET p_message = 'Invalid amount';
    ELSEIF (v_from_balance - p_amount) < v_minimum_balance THEN
        SET p_success = FALSE;
        SET p_message = CONCAT('Insufficient balance. Minimum balance required: ', v_minimum_balance);
    ELSE
        -- Start transaction
        START TRANSACTION;
        
        -- Deduct from source account
        UPDATE accounts 
        SET balance = balance - p_amount, updated_at = CURRENT_TIMESTAMP
        WHERE account_id = v_from_account_id;
        
        -- Add to destination account
        UPDATE accounts 
        SET balance = balance + p_amount, updated_at = CURRENT_TIMESTAMP
        WHERE account_id = v_to_account_id;
        
        -- Record withdrawal transaction
        INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description, reference_account)
        VALUES (v_from_account_id, 'transfer', p_amount, v_from_balance - p_amount, 
                CONCAT('Transfer to ', p_to_account), p_to_account);
        
        -- Record deposit transaction
        INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description, reference_account)
        VALUES (v_to_account_id, 'transfer', p_amount, v_to_balance + p_amount, 
                CONCAT('Transfer from ', p_from_account), p_from_account);
        
        COMMIT;
        
        SET p_success = TRUE;
        SET p_message = 'Transfer successful';
    END IF;
END //
DELIMITER ;

-- Procedure: Calculate EMI
DELIMITER //
CREATE PROCEDURE CalculateEMI(
    IN p_loan_amount DECIMAL(15,2),
    IN p_interest_rate DECIMAL(5,2),
    IN p_tenure_months INT,
    OUT p_emi DECIMAL(15,2),
    OUT p_total_amount DECIMAL(15,2)
)
BEGIN
    DECLARE monthly_rate DECIMAL(10,8);
    DECLARE numerator DECIMAL(20,8);
    DECLARE denominator DECIMAL(20,8);
    
    -- Calculate monthly interest rate
    SET monthly_rate = p_interest_rate / 12 / 100;
    
    -- Calculate EMI using formula: EMI = [P x R x (1+R)^N]/[(1+R)^N-1]
    SET numerator = p_loan_amount * monthly_rate * POWER(1 + monthly_rate, p_tenure_months);
    SET denominator = POWER(1 + monthly_rate, p_tenure_months) - 1;
    SET p_emi = numerator / denominator;
    
    -- Calculate total amount
    SET p_total_amount = p_emi * p_tenure_months;
END //
DELIMITER ;

-- Procedure: Apply for Loan
DELIMITER //
CREATE PROCEDURE ApplyLoan(
    IN p_account_number VARCHAR(16),
    IN p_loan_type VARCHAR(20),
    IN p_loan_amount DECIMAL(15,2),
    IN p_tenure_months INT,
    IN p_purpose TEXT,
    OUT p_loan_id INT,
    OUT p_success BOOLEAN,
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_account_id INT;
    DECLARE v_emi DECIMAL(15,2);
    DECLARE v_total_amount DECIMAL(15,2);
    DECLARE v_interest_rate DECIMAL(5,2);
    
    -- Get account details
    SELECT account_id INTO v_account_id FROM accounts WHERE account_number = p_account_number;
    
    -- Validate account
    IF v_account_id IS NULL THEN
        SET p_success = FALSE;
        SET p_message = 'Account not found';
    ELSEIF p_loan_amount <= 0 THEN
        SET p_success = FALSE;
        SET p_message = 'Invalid loan amount';
    ELSEIF p_tenure_months <= 0 THEN
        SET p_success = FALSE;
        SET p_message = 'Invalid tenure';
    ELSE
        -- Set interest rate based on loan type
        CASE p_loan_type
            WHEN 'personal' THEN SET v_interest_rate = 12.00;
            WHEN 'home' THEN SET v_interest_rate = 8.50;
            WHEN 'education' THEN SET v_interest_rate = 9.00;
            WHEN 'car' THEN SET v_interest_rate = 10.00;
            WHEN 'business' THEN SET v_interest_rate = 14.00;
            ELSE SET v_interest_rate = 12.00;
        END CASE;
        
        -- Calculate EMI
        CALL CalculateEMI(p_loan_amount, v_interest_rate, p_tenure_months, v_emi, v_total_amount);
        
        -- Insert loan application
        INSERT INTO loans (account_id, loan_type, loan_amount, interest_rate, tenure_months, 
                          emi_amount, total_amount, remaining_amount, purpose)
        VALUES (v_account_id, p_loan_type, p_loan_amount, v_interest_rate, p_tenure_months,
                v_emi, v_total_amount, v_total_amount, p_purpose);
        
        SET p_loan_id = LAST_INSERT_ID();
        SET p_success = TRUE;
        SET p_message = 'Loan application submitted successfully';
    END IF;
END //
DELIMITER ;

-- Procedure: Approve Loan
DELIMITER //
CREATE PROCEDURE ApproveLoan(
    IN p_loan_id INT,
    IN p_admin_id INT,
    OUT p_success BOOLEAN,
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_account_id INT;
    DECLARE v_account_number VARCHAR(16);
    DECLARE v_loan_amount DECIMAL(15,2);
    DECLARE v_loan_status VARCHAR(20);
    
    -- Get loan details
    SELECT account_id, loan_amount, status INTO v_account_id, v_loan_amount, v_loan_status
    FROM loans WHERE loan_id = p_loan_id;
    
    -- Get account number
    SELECT account_number INTO v_account_number FROM accounts WHERE account_id = v_account_id;
    
    -- Validate loan
    IF v_loan_id IS NULL THEN
        SET p_success = FALSE;
        SET p_message = 'Loan not found';
    ELSEIF v_loan_status != 'pending' THEN
        SET p_success = FALSE;
        SET p_message = 'Loan is not in pending status';
    ELSE
        -- Start transaction
        START TRANSACTION;
        
        -- Update loan status
        UPDATE loans 
        SET status = 'approved', approval_date = CURRENT_TIMESTAMP, approved_by = p_admin_id
        WHERE loan_id = p_loan_id;
        
        -- Disburse loan amount to account
        UPDATE accounts SET balance = balance + v_loan_amount WHERE account_id = v_account_id;
        
        -- Record transaction
        INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description)
        SELECT account_id, 'loan_disbursement', v_loan_amount, balance, 'Loan Disbursement'
        FROM accounts WHERE account_id = v_account_id;
        
        -- Update loan status to disbursed
        UPDATE loans SET status = 'disbursed' WHERE loan_id = p_loan_id;
        
        COMMIT;
        
        SET p_success = TRUE;
        SET p_message = 'Loan approved and disbursed successfully';
    END IF;
END //
DELIMITER ;

-- Procedure: Get Account Summary
DELIMITER //
CREATE PROCEDURE GetAccountSummary(IN p_account_number VARCHAR(16))
BEGIN
    SELECT 
        a.account_number,
        a.account_type,
        a.account_name,
        a.balance,
        a.interest_rate,
        a.status,
        u.full_name,
        u.email,
        u.phone,
        a.created_at
    FROM accounts a
    JOIN users u ON a.user_id = u.user_id
    WHERE a.account_number = p_account_number;
END //
DELIMITER ;

-- ============================================
-- VIEWS
-- ============================================

-- View: Account Summary with User Details
CREATE OR REPLACE VIEW v_account_summary AS
SELECT 
    a.account_id,
    a.account_number,
    a.account_type,
    a.account_name,
    a.balance,
    a.interest_rate,
    a.status AS account_status,
    u.user_id,
    u.username,
    u.full_name,
    u.email,
    u.phone,
    u.status AS user_status,
    a.created_at
FROM accounts a
JOIN users u ON a.user_id = u.user_id;

-- View: Transaction History with Account Details
CREATE OR REPLACE VIEW v_transaction_history AS
SELECT 
    t.transaction_id,
    t.account_id,
    a.account_number,
    a.account_name,
    t.transaction_type,
    t.amount,
    t.balance_after,
    t.description,
    t.reference_account,
    t.transaction_date,
    t.status
FROM transactions t
JOIN accounts a ON t.account_id = a.account_id
ORDER BY t.transaction_date DESC;

-- View: Loan Details with Account and User
CREATE OR REPLACE VIEW v_loan_details AS
SELECT 
    l.loan_id,
    l.account_id,
    a.account_number,
    a.account_name,
    u.full_name AS customer_name,
    l.loan_type,
    l.loan_amount,
    l.interest_rate,
    l.tenure_months,
    l.emi_amount,
    l.total_amount,
    l.amount_paid,
    l.remaining_amount,
    l.application_date,
    l.approval_date,
    l.status,
    l.approved_by,
    admin.username AS approved_by_name
FROM loans l
JOIN accounts a ON l.account_id = a.account_id
JOIN users u ON a.user_id = u.user_id
LEFT JOIN admins admin ON l.approved_by = admin.admin_id;

-- View: Daily Transaction Summary
CREATE OR REPLACE VIEW v_daily_transaction_summary AS
SELECT 
    DATE(transaction_date) AS transaction_date,
    account_id,
    account_number,
    SUM(CASE WHEN transaction_type = 'deposit' THEN amount ELSE 0 END) AS total_deposits,
    SUM(CASE WHEN transaction_type = 'withdrawal' THEN amount ELSE 0 END) AS total_withdrawals,
    SUM(CASE WHEN transaction_type = 'transfer' AND amount > 0 THEN amount ELSE 0 END) AS total_transfers_out,
    COUNT(*) AS transaction_count
FROM transactions t
JOIN accounts a ON t.account_id = a.account_id
GROUP BY DATE(transaction_date), account_id, account_number
ORDER BY transaction_date DESC;

-- View: Customer Portfolio
CREATE OR REPLACE VIEW v_customer_portfolio AS
SELECT 
    u.user_id,
    u.username,
    u.full_name,
    u.email,
    COUNT(DISTINCT a.account_id) AS total_accounts,
    SUM(a.balance) AS total_balance,
    SUM(CASE WHEN a.account_type = 'savings' THEN a.balance ELSE 0 END) AS savings_balance,
    SUM(CASE WHEN a.account_type = 'current' THEN a.balance ELSE 0 END) AS current_balance,
    COUNT(DISTINCT CASE WHEN l.status IN('approved', 'disbursed', 'completed') THEN l.loan_id END) AS active_loans,
    SUM(CASE WHEN l.status IN('approved', 'disbursed', 'completed') THEN l.remaining_amount ELSE 0 END) AS outstanding_loan_amount
FROM users u
LEFT JOIN accounts a ON u.user_id = a.user_id AND a.status = 'active'
LEFT JOIN loans l ON a.account_id = l.account_id
WHERE u.status = 'active'
GROUP BY u.user_id, u.username, u.full_name, u.email;

-- ============================================
-- TRIGGERS
-- ============================================

-- Trigger: Update user timestamp on update
DELIMITER //
CREATE TRIGGER trg_users_update_timestamp
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END //
DELIMITER ;

-- Trigger: Log account balance changes
DELIMITER //
CREATE TRIGGER trg_account_balance_log
AFTER UPDATE ON accounts
FOR EACH ROW
BEGIN
    IF OLD.balance != NEW.balance THEN
        INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description)
        VALUES (NEW.account_id, 'interest', NEW.balance - OLD.balance, NEW.balance, 
                'Balance adjustment');
    END IF;
END //
DELIMITER ;

-- Trigger: Update loan remaining amount on repayment
DELIMITER //
CREATE TRIGGER trg_loan_repayment_update
AFTER INSERT ON loan_repayments
FOR EACH ROW
BEGIN
    UPDATE loans 
    SET amount_paid = amount_paid + NEW.amount,
        remaining_amount = remaining_amount - NEW.amount
    WHERE loan_id = NEW.loan_id;
    
    -- Update loan status if fully paid
    UPDATE loans 
    SET status = 'completed'
    WHERE loan_id = NEW.loan_id AND remaining_amount <= 0;
END //
DELIMITER ;

-- ============================================
-- INDEXES (Additional Performance Optimization)
-- ============================================

-- Composite indexes for common queries
CREATE INDEX idx_transactions_account_date ON transactions(account_id, transaction_date);
CREATE INDEX idx_loans_account_status ON loans(account_id, status);
CREATE INDEX idx_accounts_user_status ON accounts(user_id, status);

-- ============================================
-- END OF PROCEDURES, TRIGGERS, AND VIEWS
-- ============================================
