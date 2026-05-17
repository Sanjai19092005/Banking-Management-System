<?php
/**
 * Get Account Details Handler
 * Banking Management System
 * 
 * Retrieves detailed information for a specific account
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to view account details']);
    exit;
}

// Get account number from request
$account_number = sanitizeInput($_GET['account_number'] ?? '');

if (empty($account_number)) {
    echo json_encode(['success' => false, 'message' => 'Account number is required']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Get account details using view
    $stmt = $pdo->prepare("SELECT * FROM v_account_summary 
                          WHERE account_number = ? AND user_id = ?");
    $stmt->execute([$account_number, $user_id]);
    $account = $stmt->fetch();
    
    if ($account) {
        echo json_encode([
            'success' => true,
            'account' => $account
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Account not found']);
    }

} catch (PDOException $e) {
    error_log("Get Account Details Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
