<?php
/**
 * User Login Handler
 * Banking Management System
 * 
 * Handles user authentication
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
$login_type = sanitizeInput($_POST['login_type'] ?? 'user'); // 'user' or 'admin'

// Validation
if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Username and password are required']);
    exit;
}

try {
    if ($login_type === 'admin') {
        // Admin login
        $stmt = $pdo->prepare("SELECT admin_id, username, password, full_name FROM admins WHERE username = ? AND status = 'active'");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            // Set admin session
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['login_type'] = 'admin';

            // Update last login
            $stmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE admin_id = ?");
            $stmt->execute([$admin['admin_id']]);

            echo json_encode([
                'success' => true,
                'message' => 'Admin login successful',
                'redirect' => '../frontend/admin_dashboard.html'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid admin credentials']);
        }
    } else {
        // User login
        $stmt = $pdo->prepare("SELECT user_id, username, password, full_name, status FROM users WHERE username = ? AND status = 'active'");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Set user session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['login_type'] = 'user';

            // Update last login
            $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
            $stmt->execute([$user['user_id']]);

            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'redirect' => '../frontend/dashboard.html'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        }
    }

} catch (PDOException $e) {
    error_log("Login Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
