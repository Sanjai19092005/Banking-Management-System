<?php
/**
 * Admin Dashboard Statistics Handler
 * Banking Management System
 * 
 * Retrieves statistics for admin dashboard
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login as admin']);
    exit;
}

try {
    // Get total users
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE status = 'active'");
    $total_users = $stmt->fetch()['total_users'];
    
    // Get total accounts
    $stmt = $pdo->query("SELECT COUNT(*) as total_accounts FROM accounts WHERE status = 'active'");
    $total_accounts = $stmt->fetch()['total_accounts'];
    
    // Get total balance across all accounts
    $stmt = $pdo->query("SELECT SUM(balance) as total_balance FROM accounts WHERE status = 'active'");
    $total_balance = $stmt->fetch()['total_balance'] ?? 0;
    
    // Get total transactions today
    $stmt = $pdo->query("SELECT COUNT(*) as total_transactions FROM transactions 
                        WHERE DATE(transaction_date) = CURDATE()");
    $total_transactions = $stmt->fetch()['total_transactions'];
    
    // Get pending loan applications
    $stmt = $pdo->query("SELECT COUNT(*) as pending_loans FROM loans WHERE status = 'pending'");
    $pending_loans = $stmt->fetch()['pending_loans'];
    
    // Get active loans
    $stmt = $pdo->query("SELECT COUNT(*) as active_loans FROM loans WHERE status IN ('approved', 'disbursed')");
    $active_loans = $stmt->fetch()['active_loans'];
    
    // Get total loan amount disbursed
    $stmt = $pdo->query("SELECT SUM(loan_amount) as total_loan_amount FROM loans WHERE status = 'disbursed'");
    $total_loan_amount = $stmt->fetch()['total_loan_amount'] ?? 0;
    
    // Get recent transactions (last 10)
    $stmt = $pdo->query("SELECT * FROM v_transaction_history ORDER BY transaction_date DESC LIMIT 10");
    $recent_transactions = $stmt->fetchAll();
    
    // Get recent loan applications (last 5)
    $stmt = $pdo->query("SELECT * FROM v_loan_details ORDER BY application_date DESC LIMIT 5");
    $recent_loans = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_users' => $total_users,
            'total_accounts' => $total_accounts,
            'total_balance' => number_format($total_balance, 2),
            'total_transactions' => $total_transactions,
            'pending_loans' => $pending_loans,
            'active_loans' => $active_loans,
            'total_loan_amount' => number_format($total_loan_amount, 2)
        ],
        'recent_transactions' => $recent_transactions,
        'recent_loans' => $recent_loans
    ]);

} catch (PDOException $e) {
    error_log("Dashboard Stats Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
