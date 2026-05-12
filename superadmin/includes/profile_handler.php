<?php
/**
 * PROFILE PASSWORD UPDATE HANDLER
 * ----------------------------------------
 * Handles secure password changes
 */

require_once __DIR__ . '/../../includes/db.php';


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Ensure user is logged in
if (!isset($_SESSION['superadmin_email'])) {
    header("Location: ../index.php");
    exit();
}

// Collect input
$email = $_SESSION['superadmin_email'];
$old_password = $_POST['old_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validation
if ($new_password !== $confirm_password) {
    header("Location: ../dashboard.php?page=profile&error=password_mismatch");
    exit();
}

// Get user
$stmt = $conn->prepare("SELECT password FROM super_admins WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

// Verify old password
if (!password_verify($old_password, $result['password'])) {
    header("Location: ../dashboard.php?page=profile&error=old_password");
    exit();
}

// Hash new password
$hashed = password_hash($new_password, PASSWORD_BCRYPT);

// Update password
$update = $conn->prepare("UPDATE super_admins SET password=? WHERE email=?");
$update->bind_param("ss", $hashed, $email);
$update->execute();

// Success redirect
header("Location: ../dashboard.php?page=profile&success=password_changed");
exit();
?>