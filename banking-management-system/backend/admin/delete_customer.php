<?php
/**
 * Delete Customer Handler
 * Banking Management System
 * 
 * Handles customer account deletion by admin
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

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get user ID
$user_id = intval($_POST['user_id'] ?? 0);

if ($user_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit;
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Check if user has active accounts
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM accounts WHERE user_id = ? AND status = 'active'");
    $stmt->execute([$user_id]);
    $account_count = $stmt->fetch()['count'];
    
    if ($account_count > 0) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Cannot delete customer with active accounts']);
        exit;
    }
    
    // Check if user has active loans
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM loans l 
                          JOIN accounts a ON l.account_id = a.account_id 
                          WHERE a.user_id = ? AND l.status IN ('approved', 'disbursed')");
    $stmt->execute([$user_id]);
    $loan_count = $stmt->fetch()['count'];
    
    if ($loan_count > 0) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Cannot delete customer with active loans']);
        exit;
    }
    
    // Delete user (accounts will be cascade deleted)
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $result = $stmt->execute([$user_id]);
    
    if ($result) {
        $pdo->commit();
        echo json_encode([
            'success' => true,
            'message' => 'Customer deleted successfully'
        ]);
    } else {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Failed to delete customer']);
    }

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Delete Customer Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
