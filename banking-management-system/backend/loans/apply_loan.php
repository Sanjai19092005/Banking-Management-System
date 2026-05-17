<?php
/**
 * Apply for Loan Handler
 * Banking Management System
 * 
 * Handles loan application submission
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to apply for a loan']);
    exit;
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and sanitize input data
$account_number = sanitizeInput($_POST['account_number'] ?? '');
$loan_type = sanitizeInput($_POST['loan_type'] ?? 'personal');
$loan_amount = floatval($_POST['loan_amount'] ?? 0);
$tenure_months = intval($_POST['tenure_months'] ?? 12);
$purpose = sanitizeInput($_POST['purpose'] ?? '');

// Validation
if (empty($account_number)) {
    echo json_encode(['success' => false, 'message' => 'Account number is required']);
    exit;
}

if (!in_array($loan_type, ['personal', 'home', 'education', 'car', 'business'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid loan type']);
    exit;
}

if ($loan_amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Loan amount must be greater than zero']);
    exit;
}

if ($tenure_months <= 0 || $tenure_months > 360) {
    echo json_encode(['success' => false, 'message' => 'Invalid tenure (must be between 1 and 360 months)']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Verify account belongs to user
    $stmt = $pdo->prepare("SELECT account_id FROM accounts WHERE account_number = ? AND user_id = ? AND status = 'active'");
    $stmt->execute([$account_number, $user_id]);
    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Account not found or does not belong to you']);
        exit;
    }
    
    // Call stored procedure to apply for loan
    $stmt = $pdo->prepare("CALL ApplyLoan(?, ?, ?, ?, ?, ?, @loan_id, @success, @message)");
    $stmt->execute([$account_number, $loan_type, $loan_amount, $tenure_months, $purpose]);
    
    // Get result
    $stmt = $pdo->query("SELECT @loan_id AS loan_id, @success AS success, @message AS message");
    $result = $stmt->fetch();
    
    if ($result && $result['success']) {
        echo json_encode([
            'success' => true,
            'message' => $result['message'],
            'loan_id' => $result['loan_id']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $result['message'] ?? 'Loan application failed'
        ]);
    }

} catch (PDOException $e) {
    error_log("Apply Loan Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
