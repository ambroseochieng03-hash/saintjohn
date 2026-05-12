<?php
include '../includes/db.php';
include '../includes/mail.php';
session_start();

// Redirect if already logged in
if (isset($_SESSION['superadmin_email'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

// Handle login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM super_admins WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $superadmin = $result->fetch_assoc();

        if (password_verify($password, $superadmin['password'])) {

            $_SESSION['superadmin_email'] = $superadmin['email'];
            $_SESSION['superadmin_name'] = $superadmin['name'];
            $_SESSION['superadmin_id'] = $superadmin['id'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid credentials.";
        }

    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Superadmin Panel - St John Church</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    width: 100%;
    height: 100%;
    margin: 0;
    background: #FDF5E6;
}

.full-height-wrapper {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.login-container {
    display: flex;
    flex-wrap: wrap;
    max-width: 1200px;
    width: 100%;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.login-left, .login-right {
    flex: 1 1 50%;
    min-width: 350px;
    padding: 40px 30px;
    box-sizing: border-box;
}

.login-left {
    background: linear-gradient(135deg, #5D0011, #800000);
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.login-left h2 {
    font-size: 2em;
    margin-bottom: 10px;
    font-weight: 600;
}

.login-left p {
    font-size: 1em;
    opacity: 0.9;
    margin: 0;
}

.login-right .login-title {
    margin-bottom: 25px;
    font-weight: 600;
    color: #5D0011;
    font-size: 1.7em;
    text-align: center;
}

.form-group {
    margin-bottom: 20px;
}

.control-label {
    display: block;
    text-align: left;
    font-weight: 700;
    margin-bottom: 6px;
    font-size: 14px;
    color: #5D0011;
}

.form-control {
    width: 100%;
    height: 45px;
    font-size: 14px;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

.btn-login {
    background-color: #5D0011;
    border: none;
    padding: 12px;
    color: #fff;
    width: 100%;
    border-radius: 30px;
    font-weight: 600;
    box-shadow: 0 8px 16px rgba(93,0,17,0.3);
    margin-top: 10px;
    margin-bottom: 15px;
    transition: background-color 0.3s ease;
    cursor: pointer;
}

.btn-login:hover {
    background-color: #800000;
}

.forgot-password {
    text-align: center;
    margin-top: 5px;
    font-size: 0.85rem;
}

.forgot-password a {
    text-decoration: none;
    color: red;
    cursor: pointer;
}

.forgot-password a:hover {
    color: darkred;
}

.error {
    background: #ffcccc;
    color: #900;
    padding: 8px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.4);
}

.modal-content {
    background-color: #fff;
    margin: 10% auto;
    padding: 20px;
    border-radius: 12px;
    width: 90%;
    max-width: 400px;
    position: relative;
}

.modal-header {
    background-color: #5D0011;
    color: #fff;
    padding: 10px 15px;
    border-radius: 8px 8px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h4 {
    margin: 0;
}

.modal-header .close {
    color: #fff;
    font-size: 24px;
    cursor: pointer;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    margin-top: 10px;
}

.success {
    background: #d4edda;
    color: #155724;
    padding: 8px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

@media (max-width: 768px) {
    .login-container {
        flex-direction: column;
    }

    .login-left, .login-right {
        flex: 1 1 100%;
        min-width: auto;
        padding: 30px 20px;
    }
}
</style>
</head>
<body>

<div class="full-height-wrapper">
    <div class="login-container">

        <div class="login-left">
            <h2>St John Church</h2>
            <p>Superadmin Governance Panel</p>
            <img src="../assets/images/logo.jpeg" alt="Logo"
                 style="max-width: 180px; height: 180px; margin-top: 15px; border-radius: 50%; border: 3px solid #fff; object-fit: cover;">
        </div>

        <div class="login-right">

            <div class="login-title">Superadmin Panel</div>

            <?php if($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION['reset_success'])): ?>
                <div class="success">
                    <?= htmlspecialchars($_SESSION['reset_success']); unset($_SESSION['reset_success']); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label class="control-label">Email</label>
                    <input class="form-control" type="email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <label class="control-label">Password</label>
                    <input class="form-control" type="password" name="password" placeholder="Password" required>
                </div>

                <input type="hidden" name="login" value="1">

                <button type="submit" class="btn-login">Login</button>

            </form>

            <div class="forgot-password">
                <a id="openModal">Forgot Password?</a>
            </div>

            <marquee behavior="scroll" direction="left" class="text-primary fw-bold mt-2">
                🔔 Superadmins can securely reset passwords using registered email.
            </marquee>

        </div>
    </div>
</div>

<!-- Forgot Password Modal -->
<div id="forgotModal" class="modal">
    <div class="modal-content">

        <div class="modal-header">
            <h4>Forgot Password?</h4>
            <span class="close">&times;</span>
        </div>

        <form method="POST" action="forgot_password.php">

            <div class="modal-body">
                <p>Enter your registered superadmin email:</p>
                <input class="form-control" type="email" name="email" placeholder="Email" required>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-login"
                        id="cancelModal"
                        style="background:#ccc;color:#000;margin-right:10px;">
                    Cancel
                </button>

                <button type="submit" class="btn-login">
                    Reset Password
                </button>
            </div>

        </form>

    </div>
</div>

<script>
const modal = document.getElementById("forgotModal");
const openBtn = document.getElementById("openModal");
const closeBtn = modal.querySelector(".close");
const cancelBtn = document.getElementById("cancelModal");

// Open modal
openBtn.onclick = () => {
    modal.style.display = "block";
    modal.querySelector('input[name="email"]').value = '';
};

// Close modal
closeBtn.onclick = () => modal.style.display = "none";
cancelBtn.onclick = () => modal.style.display = "none";

// Outside click close
window.onclick = (e) => {
    if (e.target == modal) {
        modal.style.display = "none";
    }
};
</script>

</body>
</html>