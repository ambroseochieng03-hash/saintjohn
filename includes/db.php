<?php
$host = "localhost";
$user = "root";
$pass = "YOUR PASSWORD HERE";
$db   = "saintjohn_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>