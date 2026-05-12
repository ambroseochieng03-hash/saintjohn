<?php
include '../includes/db.php';
include '../includes/mail.php';
session_start();

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);

    // Check if superadmin exists
    $stmt = $conn->prepare("SELECT * FROM super_admins WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 0) {

        $error = "Email not found in Superadmin system.";

    } else {

        // Generate secure token
        $token = bin2hex(random_bytes(32));

        // Save token
        $stmt = $conn->prepare("UPDATE super_admins SET token=? WHERE email=?");
        $stmt->bind_param("ss", $token, $email);
        $stmt->execute();

        // Reset link
        $reset_link = "https://petallike-edith-undatable.ngrok-free.dev/saintjohn/superadmin/reset_password.php?email=" . urlencode($email) . "&token=" . urlencode($token);

        // Email content
        $subject = "Superadmin Password Reset - St John Church";

        $body = "
        <div style='font-family:Poppins,Arial,sans-serif; line-height:1.6; color:#333;'>
            <h2 style='color:#5D0011;'>St John Church Superadmin Password Reset</h2>

            <p>Hello Superadmin,</p>

            <p>We received a request to reset your Superadmin password.</p>

            <p>
                Click the secure link below to reset your password:
            </p>

            <p>
                <a href='$reset_link'
                   style='background:#5D0011;color:#fff;padding:12px 20px;text-decoration:none;border-radius:8px;display:inline-block;'>
                   Reset Password
                </a>
            </p>

            <p>If the button does not work, copy this link:</p>

            <p>$reset_link</p>

            <hr>

            <p style='font-size:13px;color:#777;'>
                If you did not request this reset, please ignore this email.
            </p>

            <p>
                St John Church Governance System
            </p>
        </div>
        ";

        // Send mail
        if (sendMail($email, $subject, $body)) {

            $_SESSION['reset_success'] = "Password reset link sent successfully. Check your email.";
            header("Location: index.php");
            exit;

        } else {

            $error = "Failed to send reset email. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Superadmin Forgot Password - St John Church</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #FDF5E6;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    width: 100%;
    max-width: 500px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.header {
    background: linear-gradient(135deg, #5D0011, #800000);
    color: white;
    text-align: center;
    padding: 30px 20px;
}

.header h2 {
    margin: 0;
    font-size: 2rem;
}

.header p {
    margin-top: 8px;
    opacity: 0.9;
}

.content {
    padding: 30px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #5D0011;
}

input[type="email"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-bottom: 20px;
    box-sizing: border-box;
    font-size: 14px;
}

button {
    width: 100%;
    padding: 12px;
    background: #5D0011;
    color: white;
    border: none;
    border-radius: 30px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #800000;
}

.error {
    background: #ffcccc;
    color: #900;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

.success {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

.back-link {
    text-align: center;
    margin-top: 15px;
}

.back-link a {
    color: #5D0011;
    text-decoration: none;
    font-weight: 600;
}

.back-link a:hover {
    color: #800000;
}

@media(max-width:768px) {
    .content {
        padding: 20px;
    }

    .header h2 {
        font-size: 1.6rem;
    }
}
</style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>Forgot Password?</h2>
        <p>Superadmin Governance Recovery System</p>
    </div>

    <div class="content">

        <?php if($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST">

            <label for="email">Registered Superadmin Email</label>

            <input type="email"
                   name="email"
                   placeholder="Enter your superadmin email"
                   required>

            <button type="submit">
                Send Reset Link
            </button>

        </form>

        <div class="back-link">
            <a href="index.php">← Back to Superadmin Login</a>
        </div>

    </div>

</div>

</body>
</html>