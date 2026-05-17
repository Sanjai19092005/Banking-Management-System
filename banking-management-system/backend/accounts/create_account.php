<?php
/**
 * Create Bank Account Handler
 * Banking Management System
 * 
 * Handles creation of new bank accounts
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to create an account']);
    exit;
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and sanitize input data
$user_id = $_SESSION['user_id'];
$account_type = sanitizeInput($_POST['account_type'] ?? 'savings');
$account_name = sanitizeInput($_POST['account_name'] ?? '');
$initial_balance = floatval($_POST['initial_balance'] ?? 0);

// Validation
if (empty($account_name)) {
    echo json_encode(['success' => false, 'message' => 'Account name is required']);
    exit;
}

if (!in_array($account_type, ['savings', 'current', 'fixed_deposit'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid account type']);
    exit;
}

if ($initial_balance < 0) {
    echo json_encode(['success' => false, 'message' => 'Initial balance cannot be negative']);
    exit;
}

try {
    // Call stored procedure to create account
    $stmt = $pdo->prepare("CALL CreateAccount(?, ?, ?, ?, @account_number)");
    $stmt->execute([$user_id, $account_type, $account_name, $initial_balance]);
    
    // Get the generated account number
    $stmt = $pdo->query("SELECT @account_number AS account_number");
    $result = $stmt->fetch();
    
    if ($result && $result['account_number']) {
        echo json_encode([
            'success' => true,
            'message' => 'Account created successfully',
            'account_number' => $result['account_number']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create account']);
    }

} catch (PDOException $e) {
    error_log("Create Account Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
