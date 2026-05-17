<?php
/**
 * User Registration Handler
 * Banking Management System
 * 
 * Handles new user registration with validation
 */

// Include database connection
require_once '../includes/db.php';

// Set response header for JSON
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and sanitize input data
$username = sanitizeInput($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$email = sanitizeInput($_POST['email'] ?? '');
$full_name = sanitizeInput($_POST['full_name'] ?? '');
$phone = sanitizeInput($_POST['phone'] ?? '');
$address = sanitizeInput($_POST['address'] ?? '');
$date_of_birth = sanitizeInput($_POST['date_of_birth'] ?? '');
$aadhar_number = sanitizeInput($_POST['aadhar_number'] ?? '');
$pan_number = sanitizeInput($_POST['pan_number'] ?? '');

// Validation
if (empty($username) || empty($password) || empty($email) || empty($full_name)) {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
    exit;
}

if (!validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
    exit;
}

// Validate Aadhar number (if provided)
if (!empty($aadhar_number) && !preg_match('/^[0-9]{12}$/', $aadhar_number)) {
    echo json_encode(['success' => false, 'message' => 'Aadhar number must be 12 digits']);
    exit;
}

// Validate PAN number (if provided)
if (!empty($pan_number) && !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', strtoupper($pan_number))) {
    echo json_encode(['success' => false, 'message' => 'Invalid PAN number format']);
    exit;
}

try {
    // Check if username already exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, phone, address, date_of_birth, aadhar_number, pan_number) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $result = $stmt->execute([
        $username,
        $hashed_password,
        $email,
        $full_name,
        $phone,
        $address,
        $date_of_birth,
        $aadhar_number,
        strtoupper($pan_number)
    ]);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Registration successful! Please login.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }

} catch (PDOException $e) {
    error_log("Registration Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
