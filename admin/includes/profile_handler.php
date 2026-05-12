<?php
session_start();
include __DIR__ . '/../../includes/db.php';

ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

// Auth check
if (!isset($_SESSION['admin_id'])) {
    exit("Session expired. Please login again.");
}

$admin_id = (int) $_SESSION['admin_id'];

$old = trim($_POST['old_password'] ?? '');
$new = trim($_POST['new_password'] ?? '');
$confirm = trim($_POST['confirm_password'] ?? '');

// Validation
if (!$old || !$new || !$confirm) {
    header("Location: ../dashboard.php?page=profile&error=empty_fields");
    exit();
}

if (strlen($new) < 8) {
    header("Location: ../dashboard.php?page=profile&error=short_password");
    exit();
}

if ($new !== $confirm) {
    header("Location: ../dashboard.php?page=profile&error=password_mismatch");
    exit();
}

// Fetch password
$stmt = $conn->prepare("SELECT password FROM admins WHERE id=?");
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    exit("Something went wrong.");
}

$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$res = $result->fetch_assoc();

if (!$res || !password_verify($old, $res['password'])) {
    header("Location: ../dashboard.php?page=profile&error=old_password");
    exit();
}

// Hash new password
$hashed = password_hash($new, PASSWORD_BCRYPT);

// Update
$update = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
if (!$update) {
    error_log("Update prepare failed: " . $conn->error);
    exit("Something went wrong.");
}

$update->bind_param("si", $hashed, $admin_id);

if ($update->execute()) {
    session_regenerate_id(true);
    header("Location: ../dashboard.php?page=profile&success=password_changed");
    exit();
}

error_log("Password update failed for admin ID: $admin_id");
exit("Password update failed.");
?>