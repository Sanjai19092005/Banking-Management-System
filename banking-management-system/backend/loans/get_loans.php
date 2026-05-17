<?php
/**
 * Get User Loans Handler
 * Banking Management System
 * 
 * Retrieves all loans for the logged-in user
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to view loans']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Get all loans for the user using view
    $stmt = $pdo->prepare("SELECT * FROM v_loan_details 
                          WHERE user_id = ? 
                          ORDER BY application_date DESC");
    $stmt->execute([$user_id]);
    $loans = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'loans' => $loans
    ]);

} catch (PDOException $e) {
    error_log("Get Loans Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
