<?php
/*
|--------------------------------------------------------------------------
| SUPERADMIN AUTH GUARD
|--------------------------------------------------------------------------
| Purpose:
| - Protect all superadmin pages
| - Validate active session
| - Prevent unauthorized access
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| CHECK LOGIN STATE
|--------------------------------------------------------------------------
| If no valid superadmin session → redirect
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['superadmin_email']) || !isset($_SESSION['superadmin_id'])) {

    // Optional: log attempt here later
    header("Location: index.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| GLOBAL SUPERADMIN VARIABLES
|--------------------------------------------------------------------------
| Available across all superadmin pages after include
|--------------------------------------------------------------------------
*/
$SUPERADMIN_ID    = $_SESSION['superadmin_id'];
$SUPERADMIN_NAME  = $_SESSION['superadmin_name'] ?? 'Superadmin';
$SUPERADMIN_EMAIL = $_SESSION['superadmin_email'];

/*
|--------------------------------------------------------------------------
| OPTIONAL SECURITY EXTENSION POINTS
|--------------------------------------------------------------------------
| (We will use these later)
|--------------------------------------------------------------------------
| - session timeout
| - IP binding
| - activity logging
|--------------------------------------------------------------------------
*/
?>