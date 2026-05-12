<?php
if (!isset($_SESSION['admin_email'])) {
    header("Location: index.php");
    exit();
}
?>