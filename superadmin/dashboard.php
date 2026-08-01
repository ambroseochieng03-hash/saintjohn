<?php

/*
----------------
DISPLAY ERRORS
-----------------
*/
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


/*
|--------------------------------------------------------------------------
| SUPERADMIN DASHBOARD - ST JOHN CHURCH
|--------------------------------------------------------------------------
| Purpose:
| - Manage Admins
| - Manage Superadmins
| - Assign roles
| - Delete users
| - Secure governance system
|--------------------------------------------------------------------------
*/

session_start();
include 'auth.php';
include '../includes/db.php';
include '../includes/mail.php';


/*
|--------------------------------------------------------------------------
| AUTHENTICATION GUARD
|--------------------------------------------------------------------------
| Prevent unauthorized access
*/
if (!isset($_SESSION['superadmin_email'])) {
    header("Location: index.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| SESSION VARIABLES
|--------------------------------------------------------------------------
*/
$superadmin_name  = $_SESSION['superadmin_name'] ?? 'Superadmin';
$superadmin_email = $_SESSION['superadmin_email'];

/*
|--------------------------------------------------------------------------
| FEEDBACK VARIABLES
|--------------------------------------------------------------------------
*/
$error = '';
$success = '';

/*
|--------------------------------------------------------------------------
| HANDLE ADDING NEW ADMIN / SUPERADMIN
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {

    // Sanitize inputs
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $temp_password = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#$%'), 0, 12);
    $hashed_password = password_hash($temp_password, PASSWORD_BCRYPT);
    $role     = trim($_POST['role']);
    $type     = $_POST['type']; // admin OR superadmin

    /*
    |--------------------------------------------------------------------------
    | BASIC VALIDATION
    |--------------------------------------------------------------------------
    */
    if (empty($name) || empty($email) || empty($role) || empty($type)) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | HASH PASSWORD USING BCRYPT
        |--------------------------------------------------------------------------
        */
        $hashed_password = password_hash($temp_password, PASSWORD_BCRYPT);

        /*
        |--------------------------------------------------------------------------
        | INSERT INTO CORRECT TABLE
        |--------------------------------------------------------------------------
        */
        if ($type === "admin") {

            // Check duplicate
            $check = $conn->prepare("SELECT id FROM admins WHERE email=? LIMIT 1");
            $check->bind_param("s", $email);
            $check->execute();
            $exists = $check->get_result();

            if ($exists->num_rows > 0) {

                $error = "Admin email already exists.";

            } else {

                $stmt = $conn->prepare("
                    INSERT INTO admins (name, email, password, is_verified, token, role)
                    VALUES (?, ?, ?, 1, NULL, ?)
                ");
                $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

                if ($stmt->execute()) {

                    /*
                    |--------------------------------------------------------------------------
                    | SEND APPOINTMENT EMAIL
                    |--------------------------------------------------------------------------
                    */
                    $subject = "Appointment as Church Admin - St John Church";

                    $body = "
                    <h2>Congratulations, $name</h2>
                    <p>You have been appointed as an Ordinary Admin for St John Church.</p>
                    <p><strong>Assigned Role:</strong> $role</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Temporary Password:</strong> $temp_password</p>
                    <p>Please log in immediately and change your password.</p>
                    ";

                    sendMail($email, $subject, $body);

                    $success = "Admin added successfully.";

                } else {
                    $error = "Failed to add admin.";
                }
            }

        } elseif ($type === "superadmin") {

            // Check duplicate
            $check = $conn->prepare("SELECT id FROM super_admins WHERE email=? LIMIT 1");
            $check->bind_param("s", $email);
            $check->execute();
            $exists = $check->get_result();

            if ($exists->num_rows > 0) {

                $error = "Superadmin email already exists.";

            } else {

                $stmt = $conn->prepare("
                    INSERT INTO super_admins (name, email, password, role)
                    VALUES (?, ?, ?, ?)
                ");

                $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

                if ($stmt->execute()) {

                    $subject = "Appointment as Superadmin - St John Church";

                    $body = "
                    <h2>Congratulations, $name</h2>
                    <p>You have been appointed as a Superadmin for St John Church Governance System.</p>
                    <p><strong>Assigned Role:</strong> $role</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Temporary Password:</strong> $temp_password</p>
                    <p>Please log in immediately and change your password.</p>
                    ";

                    sendMail($email, $subject, $body);

                    $success = "Superadmin added successfully.";

                } else {
                    $error = "Failed to add superadmin.";
                }
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| HANDLE DELETE USER
|--------------------------------------------------------------------------
*/
if (isset($_GET['delete_admin'])) {

    $id = intval($_GET['delete_admin']);

    $stmt = $conn->prepare("DELETE FROM admins WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['delete_superadmin'])) {

    $id = intval($_GET['delete_superadmin']);

    /*
    |--------------------------------------------------------------------------
    | PREVENT SELF-DELETION
    |--------------------------------------------------------------------------
    */
    $check = $conn->prepare("SELECT email FROM super_admins WHERE id=?");
    $check->bind_param("i", $id);
    $check->execute();
    $user = $check->get_result()->fetch_assoc();

    if ($user && $user['email'] !== $superadmin_email) {

        $stmt = $conn->prepare("DELETE FROM super_admins WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: dashboard.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| FETCH ADMINS
|--------------------------------------------------------------------------
*/
$admins = $conn->query("
    SELECT * FROM admins
    ORDER BY created_at DESC
");

/*
|--------------------------------------------------------------------------
| FETCH SUPERADMINS
|--------------------------------------------------------------------------
*/
$superadmins = $conn->query("
    SELECT * FROM super_admins
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Superadmin Dashboard - St John Church</title>

<style>
/*
|--------------------------------------------------------------------------
| GLOBAL RESET
|--------------------------------------------------------------------------
*/
* {
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: #FDF5E6;
    height: 100%;
    overflow: hidden; /* Prevent whole page scroll */
}

/*
|--------------------------------------------------------------------------
| HEADER (FIXED)
|--------------------------------------------------------------------------
*/
header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 70px;
    background: #5D0011;
    color: white;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 999999 !important;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

header h2 {
    margin: 0;
    font-size: 22px;
    display: flex;
    align-items: center;
    gap: 12px;
}

/*
|--------------------------------------------------------------------------
| MOBILE MENU BUTTON
|--------------------------------------------------------------------------
*/
.menu-toggle {
    display: none;
    background: transparent;
    border: none;
    color: white;
    font-size: 28px;
    cursor: pointer;
    margin-right: 10px;
    position: relative;
    z-index: 100000; /* Above sidebar */
    pointer-events: auto; /* Ensure it can be clicked */
}

/*
|--------------------------------------------------------------------------
| MAIN LAYOUT
|--------------------------------------------------------------------------
*/
.container {
    display: flex;
    height: 100vh;
    padding-top: 70px; /* Header height */
}

/*
|--------------------------------------------------------------------------
| SIDEBAR
|--------------------------------------------------------------------------
*/
.sidebar {
    position: fixed;
    top: 70px; /* Below header */
    left: 0;
    width: 260px;
    height: calc(100vh - 70px);
    background: #5D0011;
    color: white;
    padding: 20px;
    overflow-y: auto;
    z-index: 99998;
    transition: left 0.3s ease;
}

/* Sidebar scrollbar */
.sidebar::-webkit-scrollbar {
    width: 6px;
}
.sidebar::-webkit-scrollbar-thumb {
    background: gold;
    border-radius: 10px;
}

/*
|--------------------------------------------------------------------------
| SIDEBAR LINKS
|--------------------------------------------------------------------------
*/
.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 12px 14px;
    margin-bottom: 10px;
    border-radius: 8px;
    transition: 0.3s;
    font-weight: 500;
}

.sidebar a:hover,
.sidebar a.active {
    background: gold;
    color: #5D0011;
}

/*
|--------------------------------------------------------------------------
| MAIN CONTENT
|--------------------------------------------------------------------------
*/
.main {
    position: relative;
    z-index: 2;
    margin-left: 260px;
    width: calc(100% - 260px);
    height: calc(100vh - 70px);
    overflow-y: auto;
    padding: 25px;
}

/* Main content scrollbar */
.main::-webkit-scrollbar {
    width: 8px;
}
.main::-webkit-scrollbar-thumb {
    background: #5D0011;
    border-radius: 10px;
}

/*
|--------------------------------------------------------------------------
| CARD DESIGN
|--------------------------------------------------------------------------
*/
.card {
    background: white;
    padding: 22px;
    margin-bottom: 25px;
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    width: 100%;
}

/*
|--------------------------------------------------------------------------
| FORM ELEMENTS
|--------------------------------------------------------------------------
*/
input, select {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
}

button {
    background: #5D0011;
    color: white;
    padding: 12px 18px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    font-size: 15px;
}

button:hover {
    background: gold;
    color: #5D0011;
}

.btn {
    background: gold;
    color: #5D0011;
    font-weight: bold;
}

/*
|--------------------------------------------------------------------------
| ALERTS
|--------------------------------------------------------------------------
*/
.error {
    background: #ffcccc;
    color: darkred;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.success {
    background: #d4edda;
    color: green;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}

/*
|--------------------------------------------------------------------------
| TABLE
|--------------------------------------------------------------------------
*/
.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 700px;
    border-collapse: collapse;
}

table th, table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

table th {
    background: #f8f8f8;
}

.delete-btn {
    color: red;
    text-decoration: none;
    font-weight: bold;
}

/*
|--------------------------------------------------------------------------
| MOBILE OVERLAY
|--------------------------------------------------------------------------
*/
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 70px;
    left: 0;
    width: 100%;
    height: calc(100vh - 70px);
    background: rgba(0,0,0,0.45);
    z-index: 1000;
}

/*
|--------------------------------------------------------------------------
| MOBILE RESPONSIVE
|--------------------------------------------------------------------------
*/
@media(max-width: 992px) {

    .menu-toggle {
        display: inline-block;
    }

    .sidebar {
        left: -280px;
        width: 260px;
    }

    .sidebar.active {
        left: 0;
    }

    .sidebar-overlay.active {
        display: block;
    }

    .main {
        margin-left: 0;
        width: 100%;
        padding: 18px;
    }

    .card {
        padding: 18px;
    }

    header h2 {
        font-size: 18px;
    }

    table {
        min-width: 650px;
    }
}

/* Ensure modals and profile sections appear above sidebar */

.main,
.profile-container,
.profile-card {
    position: relative;
    z-index: 1;
}
</style>
</head>
<body>

<!-- HEADER -->
<header>
    <h2>
        <button class="menu-toggle" id="menuToggle" type="button" onclick="toggleSidebar()">☰</button>
        👑 Superadmin Dashboard
    </h2>

    <div>
        Welcome, <?= htmlspecialchars($superadmin_name) ?>
    </div>
</header>

<div class="container">

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="dashboard.php?page=home">🏠 Dashboard</a>
        <a href="dashboard.php?page=profile">👤 Profile</a>

        <a href="logout.php" style="color:gold;"><button class="btn">Logout</button></a>
    </div>

    

    <!-- MAIN -->
    <div class="main">
        <?php
        $page = $_GET['page'] ?? 'home';

        switch ($page) {

            case 'profile':
                require __DIR__ . '/profile.php';
                exit;   // 🔥 ADD THIS LINE

            case 'home':
            default:
                // do nothing
                break;
        }
        ?>

        <!-- FEEDBACK -->
        <?php if($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <!-- ADD USER -->
        <div class="card" id="addUser">
            <h2>➕ Add New Admin / Superadmin</h2>

            <form method="POST">

                <input type="text" name="name" placeholder="Full Name" required>

                <input type="email" name="email" placeholder="Email Address" required>

                <input type="text" name="role" placeholder="Assigned Role (e.g Managing Announcements Page)" required>

                <select name="type" required>
                    <option value="">Select User Type</option>
                    <option value="admin">Ordinary Admin</option>
                    <option value="superadmin">Superadmin</option>
                </select>

                <button type="submit" name="add_user">
                    Add User
                </button>

            </form>
        </div>

        <!-- ADMINS -->
        <div class="card" id="admins">
            <h2>👤 Ordinary Admins</h2>

            <div class="table-wrapper">
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>

                <?php while($admin = $admins->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($admin['name']) ?></td>
                    <td><?= htmlspecialchars($admin['email']) ?></td>
                    <td><?= htmlspecialchars($admin['role']) ?></td>
                    <td>
                        <a class="delete-btn"
                           href="dashboard.php?delete_admin=<?= $admin['id'] ?>"
                           onclick="return confirm('Delete this admin?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            </div>        

        </div>

        <!-- SUPERADMINS -->
        <div class="card" id="superadmins">
            <h2>👑 Superadmins</h2>
            
            <div class="table-wrapper">
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>

                <?php while($super = $superadmins->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($super['name']) ?></td>
                    <td><?= htmlspecialchars($super['email']) ?></td>
                    <td><?= htmlspecialchars($super['role']) ?></td>
                    <td>
                        <?php if($super['email'] !== $superadmin_email): ?>
                            <a class="delete-btn"
                               href="dashboard.php?delete_superadmin=<?= $super['id'] ?>"
                               onclick="return confirm('Delete this superadmin?')">
                               Delete
                            </a>
                        <?php else: ?>
                            Protected
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            </div>        
            
        </div>

    </div>
</div>


<script>
function toggleSidebar() {
    const sidebar = document.querySelector(".sidebar");
    const overlay = document.getElementById("sidebarOverlay");

    if (sidebar && overlay) {
        sidebar.classList.toggle("active");
        overlay.classList.toggle("active");
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const overlay = document.getElementById("sidebarOverlay");

    if (overlay) {
        overlay.addEventListener("click", function() {
            document.querySelector(".sidebar").classList.remove("active");
            overlay.classList.remove("active");
        });
    }
});
</script>


</body>
</html>