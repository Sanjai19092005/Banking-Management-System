<?php
/**
 * Approve Loan Handler
 * Banking Management System
 * 
 * Handles loan approval by admin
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

// Get loan ID
$loan_id = intval($_POST['loan_id'] ?? 0);

if ($loan_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid loan ID']);
    exit;
}

try {
    $admin_id = $_SESSION['admin_id'];
    
    // Call stored procedure to approve loan
    $stmt = $pdo->prepare("CALL ApproveLoan(?, ?, @success, @message)");
    $stmt->execute([$loan_id, $admin_id]);
    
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
            'message' => $result['message'] ?? 'Loan approval failed'
        ]);
    }

} catch (PDOException $e) {
    error_log("Approve Loan Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
