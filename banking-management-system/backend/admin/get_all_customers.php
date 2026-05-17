<?php
/**
 * Get All Customers Handler
 * Banking Management System
 * 
 * Retrieves all customers for admin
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

try {
    // Get all customers with their portfolio using view
    $stmt = $pdo->query("SELECT * FROM v_customer_portfolio ORDER BY full_name ASC");
    $customers = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'customers' => $customers
    ]);

} catch (PDOException $e) {
    error_log("Get Customers Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
