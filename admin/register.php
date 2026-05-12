<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../includes/db.php';
include '../includes/mail.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect POST data safely
    $name = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: index.php");
        exit;
    }

    // Check if email exists in the authorized admins list (super admin added emails)
    $stmt = $conn->prepare("SELECT * FROM superadmin_emails WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        $_SESSION['error'] = "Email not authorized by Super Admin.";
        header("Location: index.php");
        exit;
    }

    // Check if this email is already registered as admin
    $stmt2 = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt2->bind_param("s", $email);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    if ($result2->num_rows > 0) {
        $_SESSION['error'] = "Email is already registered!";
        header("Location: index.php");
        exit;
    }

    // All good, proceed with registration
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(16)); // for email verification

    $stmt3 = $conn->prepare("INSERT INTO admins (name, email, password, token, verified) VALUES (?, ?, ?, ?, 0)");
    $stmt3->bind_param("ssss", $name, $email, $hashed_password, $token);
    if ($stmt3->execute()) {
        // Send verification email
        $subject = "Verify Your Admin Account";
        $verify_link = "http://localhost/saintjohn/admin/verify.php?token=$token";
        $body = "Hi $name, <br><br>Click the link below to verify your admin account:<br><a href='$verify_link'>$verify_link</a>";
        if(sendMail($email, $subject, $body)) {
            $_SESSION['success'] = "Registration successful! Check your email for verification link.";
            header("Location: index.php");
            exit;
        } else {
            $_SESSION['error'] = "Registration successful but failed to send verification email!";
            header("Location: index.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "Registration failed, try again!";
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php"); // prevent direct access
    exit;
}