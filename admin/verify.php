<?php
include '../includes/db.php';

if(isset($_GET['email']) && isset($_GET['token'])) {
    $email = $_GET['email'];
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=? AND token=?");
    $stmt->bind_param("ss", $email, $token);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE admins SET is_verified=1 WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        echo "<p>Email verified! You can now <a href='index.php'>login</a>.</p>";
    } else {
        echo "<p>Invalid verification link.</p>";
    }
} else {
    echo "<p>Missing parameters.</p>";
}
?>