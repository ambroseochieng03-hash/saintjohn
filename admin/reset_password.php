<?php
include '../includes/db.php';

if (!isset($_GET['email'], $_GET['token'])) {
    die("Invalid request.");
}

$email = $_GET['email'];
$token = $_GET['token'];

// Validate token
$stmt = $conn->prepare("SELECT id FROM admins WHERE email=? AND token=?");
$stmt->bind_param("ss", $email, $token);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    die("Invalid or expired link.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST['password'];

    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {

        $hashed = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("
            UPDATE admins 
            SET password=?, token=NULL 
            WHERE email=?
        ");
        $stmt->bind_param("ss", $hashed, $email);
        $stmt->execute();

        $success = "Password reset successful!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #5D0011, #800000);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: #fff;
    width: 100%;
    max-width: 420px;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
}

h2 {
    color: #5D0011;
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
}

button {
    width: 100%;
    margin-top: 15px;
    padding: 12px;
    background: #5D0011;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #800000;
}

.msg {
    margin-top: 10px;
    font-size: 14px;
}

.error {
    color: red;
}

.success {
    color: green;
}
</style>
</head>

<body>

<div class="container">
    <h2>Reset Password</h2>

    <?php if (isset($error)): ?>
        <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div class="msg success">
            <?= htmlspecialchars($success) ?>
            <br><br>
            <a href="index.php"><button>Go To Login</button></a>
        </div>
    <?php else: ?>

    <form method="POST">
        <input type="password" name="password" placeholder="New Password (min 8 chars)" required>
        <button type="submit">Reset Password</button>
    </form>

    <?php endif; ?>
</div>

</body>
</html>