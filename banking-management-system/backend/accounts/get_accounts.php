<?php
/**
 * Get User Accounts Handler
 * Banking Management System
 * 
 * Retrieves all accounts for the logged-in user
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to view accounts']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Get all accounts for the user
    $stmt = $pdo->prepare("SELECT account_id, account_number, account_type, account_name, balance, 
                          interest_rate, status, created_at 
                          FROM accounts 
                          WHERE user_id = ? AND status != 'closed'
                          ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $accounts = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'accounts' => $accounts
    ]);

} catch (PDOException $e) {
    error_log("Get Accounts Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
