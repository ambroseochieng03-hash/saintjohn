<?php
/**
 * AUTH GUARD FOR SUPERADMIN PANEL
 * ----------------------------------------
 * Ensures only logged-in superadmins access protected pages
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * If session does not exist → redirect to login
 */
if (!isset($_SESSION['superadmin_email'])) {
    header("Location: index.php");
    exit();
}

/**
 * Optional: store session shortcuts for convenience
 */
$superadmin_email = $_SESSION['superadmin_email'];
$superadmin_name  = $_SESSION['superadmin_name'] ?? 'Superadmin';
$superadmin_id    = $_SESSION['superadmin_id'] ?? null;
?>