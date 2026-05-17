<?php
/**
 * Logout Handler
 * Banking Management System
 * 
 * Handles user logout and session destruction
 */

// Include database connection
require_once '../includes/db.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page
header('Location: ../frontend/login.html');
exit();
?>
