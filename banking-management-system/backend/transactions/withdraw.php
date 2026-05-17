<?php
/**
 * Withdraw Money Handler
 * Banking Management System
 * 
 * Handles money withdrawal from account
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to withdraw money']);
    exit;
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and sanitize input data
$account_number = sanitizeInput($_POST['account_number'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);
$description = sanitizeInput($_POST['description'] ?? 'Withdrawal');

// Validation
if (empty($account_number)) {
    echo json_encode(['success' => false, 'message' => 'Account number is required']);
    exit;
}

if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Amount must be greater than zero']);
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
    
    // Call stored procedure for withdrawal
    $stmt = $pdo->prepare("CALL WithdrawMoney(?, ?, ?, @success, @message)");
    $stmt->execute([$account_number, $amount, $description]);
    
    // Get result
    $stmt = $pdo->query("SELECT @success AS success, @message AS message");
    $result = $stmt->fetch();
    
    if ($result && $result['success']) {
        echo json_encode([
            'success' => true,
            'message' => $result['message']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $result['message'] ?? 'Withdrawal failed'
        ]);
    }

} catch (PDOException $e) {
    error_log("Withdraw Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
