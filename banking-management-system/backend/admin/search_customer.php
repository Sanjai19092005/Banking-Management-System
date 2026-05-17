<?php
/**
 * Search Customer Handler
 * Banking Management System
 * 
 * Searches for customers by name, email, or account number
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

// Get search term
$search_term = sanitizeInput($_GET['search'] ?? '');

if (empty($search_term)) {
    echo json_encode(['success' => false, 'message' => 'Search term is required']);
    exit;
}

try {
    // Search in users table
    $stmt = $pdo->prepare("SELECT user_id, username, full_name, email, phone, status, created_at 
                          FROM users 
                          WHERE full_name LIKE ? OR email LIKE ? OR username LIKE ?
                          ORDER BY full_name ASC");
    $search_param = "%$search_term%";
    $stmt->execute([$search_param, $search_param, $search_param]);
    $users = $stmt->fetchAll();
    
    // Search in accounts table
    $stmt = $pdo->prepare("SELECT a.account_number, a.account_name, a.balance, a.status, u.full_name 
                          FROM accounts a 
                          JOIN users u ON a.user_id = u.user_id 
                          WHERE a.account_number LIKE ? OR a.account_name LIKE ?
                          ORDER BY a.account_number ASC");
    $stmt->execute([$search_param, $search_param]);
    $accounts = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'users' => $users,
        'accounts' => $accounts
    ]);

} catch (PDOException $e) {
    error_log("Search Customer Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
