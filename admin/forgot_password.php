<?php
include '../includes/db.php';
include '../includes/mail.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);

    // Check admin exists
    $stmt = $conn->prepare("SELECT id FROM admins WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 0) {
        $error = "Email not found!";
    } else {

        // Generate secure token
        $token = bin2hex(random_bytes(32));

        // Save token
        $stmt = $conn->prepare("UPDATE admins SET token=? WHERE email=?");
        $stmt->bind_param("ss", $token, $email);
        $stmt->execute();

        // Reset link (change in production)
        $reset_link = "https://petallike-edith-undatable.ngrok-free.dev/saintjohn/admin/reset_password.php?email=" . urlencode($email) . "&token=" . $token;

        $subject = "Password Reset Request";
        $body = "
            <h3>Password Reset</h3>
            <p>Click the link below to reset your password:</p>
            <a href='$reset_link'>$reset_link</a>
        ";

        sendMail($email, $subject, $body);

        $success = "Reset link sent to your email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password - Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/*
|--------------------------------------------------------------------------
| BACKGROUND
|--------------------------------------------------------------------------
*/
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #FDF5E6;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/*
|--------------------------------------------------------------------------
| CONTAINER
|--------------------------------------------------------------------------
*/
.container {
    width: 100%;
    max-width: 420px;
    background: white;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    overflow: hidden;
}

/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/
.header {
    background: linear-gradient(135deg, #5D0011, #800000);
    color: white;
    text-align: center;
    padding: 25px;
}

.header h2 {
    margin: 0;
    font-size: 22px;
}

.header p {
    margin: 5px 0 0;
    font-size: 13px;
    opacity: 0.85;
}

/*
|--------------------------------------------------------------------------
| FORM AREA
|--------------------------------------------------------------------------
*/
.form-area {
    padding: 25px;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| BUTTON
|--------------------------------------------------------------------------
*/
button {
    width: 100%;
    padding: 12px;
    border: none;
    background: #5D0011;
    color: white;
    font-weight: bold;
    border-radius: 30px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #800000;
}

/*
|--------------------------------------------------------------------------
| ALERTS
|--------------------------------------------------------------------------
*/
.error {
    background: #ffdddd;
    color: #a10000;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
}

.success {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
}

/*
|--------------------------------------------------------------------------
| BACK LINK
|--------------------------------------------------------------------------
*/
.back {
    text-align: center;
    margin-top: 15px;
    font-size: 13px;
}

.back a {
    color: #5D0011;
    text-decoration: none;
    font-weight: bold;
}

.back a:hover {
    color: #800000;
}

/*
|--------------------------------------------------------------------------
| MARQUEE STYLE (OPTIONAL BRAND FEEL)
|--------------------------------------------------------------------------
*/
marquee {
    margin-top: 10px;
    font-size: 12px;
    color: #5D0011;
}
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2>Forgot Password</h2>
        <p>Admin Account Recovery</p>
    </div>

    <!-- FORM -->
    <div class="form-area">

        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <marquee behavior="scroll" direction="left">
            Secure password reset system enabled for St John Admin Panel
        </marquee>

    </div>

</div>

</body>
</html>