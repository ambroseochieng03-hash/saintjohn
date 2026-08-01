<?php
session_start();

if (!isset($_SESSION['admin_email'])) {
    header("Location: index.php");
    exit();
}

require_once '../includes/db.php';
require_once 'includes/auth.php';

$page = strtolower($_GET['page'] ?? 'dashboard');

// Handlers
require_once 'includes/chat_handler.php';
require_once 'includes/chatbot_handler.php';
require_once 'includes/content_handler.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>St. John Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <script defer src="assets/js/dashboard.js"></script>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container">
    
    <?php include 'includes/sidebar.php'; ?>

    <main class="main">
        <?php include 'includes/router.php'; ?>
    </main>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>