<?php
/*
|--------------------------------------------------------------------------
| SUPERADMIN RESET PASSWORD
|--------------------------------------------------------------------------
| - Validates email + token
| - Allows secure password reset
| - Uses bcrypt hashing
|--------------------------------------------------------------------------
*/
include '../includes/db.php';
session_start();

/*
|--------------------------------------------------------------------------
| VALIDATE INPUT PARAMETERS
|--------------------------------------------------------------------------
*/
if (!isset($_GET['email'], $_GET['token'])) {
    die("Invalid reset request.");
}

$email = $_GET['email'];
$token = $_GET['token'];

$error = '';
$success = '';

/*
|--------------------------------------------------------------------------
| VERIFY TOKEN
|--------------------------------------------------------------------------
*/
$stmt = $conn->prepare("SELECT * FROM super_admins WHERE email=? AND token=? LIMIT 1");
$stmt->bind_param("ss", $email, $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid or expired reset link.");
}

$user = $result->fetch_assoc();

/*
|--------------------------------------------------------------------------
| HANDLE PASSWORD RESET
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */
    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";

    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | HASH NEW PASSWORD
        |--------------------------------------------------------------------------
        */
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        /*
        |--------------------------------------------------------------------------
        | UPDATE PASSWORD + CLEAR TOKEN
        |--------------------------------------------------------------------------
        */
        $update = $conn->prepare("
            UPDATE super_admins
            SET password=?, token=NULL
            WHERE email=?
        ");

        $update->bind_param("ss", $hashed, $email);

        if ($update->execute()) {

            $success = "Password reset successful. You can now log in.";

        } else {
            $error = "Failed to reset password. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password - Superadmin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/*
|--------------------------------------------------------------------------
| GLOBAL STYLE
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
| RESET CARD
|--------------------------------------------------------------------------
*/
.container {
    width: 100%;
    max-width: 450px;
    background: white;
    border-radius: 12px;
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
}

.header p {
    margin-top: 5px;
    font-size: 13px;
    opacity: 0.9;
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
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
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
    background: #ffcccc;
    color: darkred;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
}

.success {
    background: #d4edda;
    color: green;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
}

/*
|--------------------------------------------------------------------------
| BACK LINK
|--------------------------------------------------------------------------
*/
.back {
    text-align: center;
    margin-top: 10px;
}

.back a {
    color: #5D0011;
    text-decoration: none;
    font-weight: bold;
}

.back a:hover {
    color: #800000;
}
</style>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2>Reset Password</h2>
        <p>Superadmin Secure Access Recovery</p>
    </div>

    <!-- FORM -->
    <div class="form-area">

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
            <div class="back">
                <a href="index.php">← Go to Login</a>
            </div>
        <?php else: ?>

        <form method="POST">

            <input type="password" name="password" placeholder="New Password" required>

            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <button type="submit">Reset Password</button>

        </form>

        <?php endif; ?>

    </div>

</div>

</body>
</html>