<?php
include '../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$admin_id = (int) $_SESSION['admin_id'];

$stmt = $conn->prepare("SELECT name, email, role FROM admins WHERE id=?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
?>

<style>
.profile-container {
    max-width: 700px;
    margin: 30px auto;
}

.profile-card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #5D0011;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: bold;
}

label {
    font-weight: bold;
    display: block;
    margin-top: 12px;
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

button {
    margin-top: 15px;
    background: #5D0011;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: gold;
    color: #5D0011;
}

.success-message {
    background: #d4edda;
    color: #155724;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-weight: bold;
}

</style>

<div class="profile-container">

    <div class="profile-card">

        <div class="profile-header">
            <div class="avatar">
                <?= strtoupper(substr($admin['name'] ?? 'A', 0, 1)) ?>
            </div>

            <div>
                <h2><?= htmlspecialchars($admin['name']) ?></h2>
                <small><?= htmlspecialchars($admin['email']) ?> • <?= htmlspecialchars($admin['role']) ?></small>
            </div>
        </div>

        <hr>

        <?php
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <?php
                    switch ($_GET['error']) {
                        case 'old_password':
                            echo "❌ Old password is incorrect.";
                            break;
                        case 'password_mismatch':
                            echo "❌ New passwords do not match.";
                            break;
                        case 'empty_fields':
                            echo "❌ All fields are required.";
                            break;
                        case 'short_password':
                            echo "❌ Password must be at least 8 characters.";
                            break;
                        default:
                            echo "❌ Something went wrong.";
                    }
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success']) && $_GET['success'] === 'password_changed'): ?>
            <div class="success-message">✅ Password updated successfully.</div>
        <?php endif; ?>

        <h3>🔐 Change Password</h3>

        <form method="POST" action="includes/profile_handler.php">

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label>Old Password</label>
            <input type="password" name="old_password" autocomplete="current-password" required>

            <label>New Password</label>
            <input type="password" name="new_password" minlength="8" autocomplete="new-password" required>

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" minlength="8" autocomplete="new-password" required>

            <button type="submit">Update Password</button>

        </form>

    </div>

</div>