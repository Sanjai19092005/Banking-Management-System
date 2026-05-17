<?php
/**
 * Update Customer Handler
 * Banking Management System
 * 
 * Handles customer details update by admin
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

// Get and sanitize input data
$user_id = intval($_POST['user_id'] ?? 0);
$full_name = sanitizeInput($_POST['full_name'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$phone = sanitizeInput($_POST['phone'] ?? '');
$address = sanitizeInput($_POST['address'] ?? '');
$status = sanitizeInput($_POST['status'] ?? 'active');

// Validation
if ($user_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit;
}

if (empty($full_name) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Name and email are required']);
    exit;
}

if (!validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

if (!in_array($status, ['active', 'inactive', 'suspended'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

try {
    // Update user details
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, address = ?, status = ?, updated_at = NOW() 
                          WHERE user_id = ?");
    $result = $stmt->execute([$full_name, $email, $phone, $address, $status, $user_id]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Customer details updated successfully'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update customer details']);
    }

} catch (PDOException $e) {
    error_log("Update Customer Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
