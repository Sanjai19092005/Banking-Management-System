<?php
/**
 * Get Transaction History Handler
 * Banking Management System
 * 
 * Retrieves transaction history for an account
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to view transactions']);
    exit;
}

// Get account number from request
$account_number = sanitizeInput($_GET['account_number'] ?? '');
$limit = intval($_GET['limit'] ?? 50);

if (empty($account_number)) {
    echo json_encode(['success' => false, 'message' => 'Account number is required']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Verify account belongs to user
    $stmt = $pdo->prepare("SELECT account_id FROM accounts WHERE account_number = ? AND user_id = ?");
    $stmt->execute([$account_number, $user_id]);
    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Account not found or does not belong to you']);
        exit;
    }
    
    // Get transactions using view
    $stmt = $pdo->prepare("SELECT * FROM v_transaction_history 
                          WHERE account_number = ? 
                          ORDER BY transaction_date DESC 
                          LIMIT ?");
    $stmt->execute([$account_number, $limit]);
    $transactions = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'transactions' => $transactions
    ]);

} catch (PDOException $e) {
    error_log("Get Transactions Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
