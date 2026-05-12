<?php
/**
 * SUPERADMIN PROFILE - PREMIUM GOVERNANCE UI
 * ------------------------------------------
 * - Uses shared DB connection
 * - No routing changes
 * - UI upgrade only (safe for production)
 */



include __DIR__ . '/includes/auth.php';
include __DIR__ . '/../includes/db.php';

/**
 * SECURITY CHECK
 */
if (!isset($_SESSION['superadmin_email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['superadmin_email'];

/**
 * FETCH SUPERADMIN DATA
 */
$stmt = $conn->prepare("SELECT * FROM super_admins WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/**
 * OPTIONAL CSRF TOKEN (future-proofing)
 */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<style>
/* ===============================
   SUPERADMIN PROFILE - UI SYSTEM
   =============================== */

.profile-wrapper {
    margin-top: 0;
    pointer-events: auto;
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
    position: relative;
    z-index: 1;
}

.profile-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    border-left: 6px solid #5D0011;
    transition: 0.3s ease;
}

.profile-card:hover {
    transform: translateY(-2px);
}

/* ===============================
   HEADER SECTION
   =============================== */

.profile-header {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 25px;
}

.avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #5D0011, #800000);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    font-weight: bold;
    box-shadow: 0 6px 15px rgba(93,0,17,0.3);
}

.profile-meta h2 {
    margin: 0;
    color: #5D0011;
}

.profile-meta small {
    color: #666;
}

/* Role badge */
.badge {
    display: inline-block;
    margin-top: 5px;
    padding: 4px 10px;
    font-size: 12px;
    background: gold;
    color: #5D0011;
    border-radius: 20px;
    font-weight: bold;
}

/* ===============================
   SECTIONS
   =============================== */

.section-title {
    margin-top: 25px;
    margin-bottom: 10px;
    font-size: 14px;
    font-weight: bold;
    color: #5D0011;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.info-box {
    margin-bottom: 10px;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.info-box strong {
    color: #333;
}

/* ===============================
   FORM STYLES
   =============================== */

label {
    font-weight: 600;
    display: block;
    margin-top: 12px;
    color: #333;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border-radius: 10px;
    border: 1px solid #ccc;
    outline: none;
    transition: 0.3s;
}

input:focus {
    border-color: #5D0011;
    box-shadow: 0 0 0 3px rgba(93,0,17,0.1);
}

button {
    margin-top: 18px;
    background: linear-gradient(135deg, #5D0011, #800000);
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

button:hover {
    background: gold;
    color: #5D0011;
}

/* ===============================
   ALERTS (SUPERADMIN LEVEL UI)
   =============================== */

.alert {
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-left: 5px solid #28a745;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-left: 5px solid #dc3545;
}

/* ===============================
   MOBILE RESPONSIVE
   =============================== */

@media (max-width: 600px) {

    .profile-wrapper {
        padding: 12px;
    }

    .profile-card {
        padding: 18px;
    }

    .profile-header {
        gap: 12px;
    }

    .avatar {
        width: 60px;
        height: 60px;
        font-size: 20px;
    }

    input {
        padding: 10px;
    }

    button {
        padding: 10px;
    }
}

/*
|--------------------------------------------------------------------------
| PROFILE SAFE LAYER FIX
|--------------------------------------------------------------------------
*/
.profile-container,
.profile-card {
    width: 100%;
    max-width: 700px;
}

.profile-container * {
    max-width: 100%;
}

body {
    overflow: unset !important;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE OVERRIDE - KEEP SAME UI ON ALL SCREENS
|--------------------------------------------------------------------------
*/

.profile-wrapper {
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
    box-sizing: border-box;
}

/* Make card always fit screen */
.profile-card {
    width: 100%;
    box-sizing: border-box;
}

/* Prevent overflow on small screens */
* {
    box-sizing: border-box;
}

/* Text scaling consistency */
.profile-meta h2 {
    font-size: clamp(18px, 2.5vw, 24px);
}

.profile-meta small {
    font-size: clamp(12px, 2vw, 14px);
}

/* Inputs stay readable but fit screen */
input {
    font-size: 14px;
}

/* Button scaling */
button {
    font-size: 14px;
}

/* Avatar scaling */
.avatar {
    width: 70px;
    height: 70px;
    min-width: 60px;
    min-height: 60px;
}

/* Prevent horizontal scroll issues */
.profile-card {
    overflow-x: hidden;
}
</style>

<div class="profile-wrapper">

    <div class="profile-card">

        <!-- PROFILE HEADER -->
        <div class="profile-header">

            <div class="avatar">
                <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
            </div>

            <div class="profile-meta">
                <h2><?= htmlspecialchars($user['name']) ?></h2>
                <small><?= htmlspecialchars($user['email']) ?></small><br>

                <span class="badge">
                    <?= htmlspecialchars($user['role']) ?>
                </span>
            </div>

        </div>

        <hr>

        <!-- SYSTEM INFO SECTION -->
        <div class="section-title">Profile Information</div>

        <div class="info-box">
            <strong>Name:</strong> <?= htmlspecialchars($user['name']) ?>
        </div>

        <div class="info-box">
            <strong>Email:</strong> <?= htmlspecialchars($user['email']) ?>
        </div>

        <div class="info-box">
            <strong>Role:</strong> <?= htmlspecialchars($user['role']) ?>
        </div>

        <div class="info-box">
            <strong>Description:</strong>
            <?= htmlspecialchars($user['role_description'] ?? 'N/A') ?>
        </div>

        <div class="info-box">
            <strong>Created:</strong> <?= htmlspecialchars($user['created_at']) ?>
        </div>

        <!-- PASSWORD SECTION -->
        <div class="section-title">Security Control</div>

        <!-- SUCCESS / ERROR MESSAGES -->
        <?php if (isset($_GET['success']) && $_GET['success'] === 'password_changed'): ?>
            <div class="alert alert-success">
                ✅ Password updated successfully. Your account is now secure.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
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
                            echo "❌ Security update failed. Try again.";
                    }
                ?>
            </div>
        <?php endif; ?>

        <!-- PASSWORD FORM -->
        <form method="POST" action="includes/profile_handler.php">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label>Current Password</label>
            <input type="password" name="old_password" required>

            <label>New Password</label>
            <input type="password" name="new_password" minlength="8" required>

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" minlength="8" required>

            <button type="submit">🔐 Update Security Credentials</button>

        </form>

    </div>

</div>