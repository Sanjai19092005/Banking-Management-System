<?php
/**
 * Transfer Money Handler
 * Banking Management System
 * 
 * Handles money transfer between accounts
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to transfer money']);
    exit;
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and sanitize input data
$from_account = sanitizeInput($_POST['from_account'] ?? '');
$to_account = sanitizeInput($_POST['to_account'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);
$description = sanitizeInput($_POST['description'] ?? 'Transfer');

// Validation
if (empty($from_account) || empty($to_account)) {
    echo json_encode(['success' => false, 'message' => 'Both account numbers are required']);
    exit;
}

if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Amount must be greater than zero']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Verify source account belongs to user
    $stmt = $pdo->prepare("SELECT account_id FROM accounts WHERE account_number = ? AND user_id = ?");
    $stmt->execute([$from_account, $user_id]);
    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Source account not found or does not belong to you']);
        exit;
    }
    
    // Verify destination account exists
    $stmt = $pdo->prepare("SELECT account_id FROM accounts WHERE account_number = ?");
    $stmt->execute([$to_account]);
    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Destination account not found']);
        exit;
    }
    
    // Call stored procedure for transfer
    $stmt = $pdo->prepare("CALL TransferMoney(?, ?, ?, ?, @success, @message)");
    $stmt->execute([$from_account, $to_account, $amount, $description]);
    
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
            'message' => $result['message'] ?? 'Transfer failed'
        ]);
    }

} catch (PDOException $e) {
    error_log("Transfer Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
