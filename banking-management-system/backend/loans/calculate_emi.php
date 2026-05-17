<?php
/**
 * EMI Calculator Handler
 * Banking Management System
 * 
 * Calculates EMI for loan eligibility check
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
$loan_amount = floatval($_POST['loan_amount'] ?? 0);
$interest_rate = floatval($_POST['interest_rate'] ?? 12);
$tenure_months = intval($_POST['tenure_months'] ?? 12);

// Validation
if ($loan_amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Loan amount must be greater than zero']);
    exit;
}

if ($interest_rate <= 0) {
    echo json_encode(['success' => false, 'message' => 'Interest rate must be greater than zero']);
    exit;
}

if ($tenure_months <= 0) {
    echo json_encode(['success' => false, 'message' => 'Tenure must be greater than zero']);
    exit;
}

try {
    // Call stored procedure to calculate EMI
    $stmt = $pdo->prepare("CALL CalculateEMI(?, ?, ?, @emi, @total_amount)");
    $stmt->execute([$loan_amount, $interest_rate, $tenure_months]);
    
    // Get result
    $stmt = $pdo->query("SELECT @emi AS emi, @total_amount AS total_amount");
    $result = $stmt->fetch();
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'emi' => number_format($result['emi'], 2),
            'total_amount' => number_format($result['total_amount'], 2),
            'total_interest' => number_format($result['total_amount'] - $loan_amount, 2)
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'EMI calculation failed']);
    }

} catch (PDOException $e) {
    error_log("EMI Calculation Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}
?>
