
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../includes/config.php';

$page_name = 'home_alerts';

$error = "";

/* =========================================================
   ADD ALERT
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_alert'])) {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if (!empty($title) && !empty($description)) {

        $stmt = $conn->prepare("
            INSERT INTO pages_content
            (page_name, title, description)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param(
            "sss",
            $page_name,
            $title,
            $description
        );

        if ($stmt->execute()) {

            echo "<script>
                window.location='?page=home_alerts';
            </script>";

        } else {

            $error = "Failed to save alert.";

        }

    } else {

        $error = "All fields are required.";

    }
}

/* =========================================================
   UPDATE ALERT
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_alert'])) {

    $id = (int) $_POST['id'];

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("
        UPDATE pages_content
        SET title=?, description=?
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param(
        "ssis",
        $title,
        $description,
        $id,
        $page_name
    );

    if ($stmt->execute()) {

        echo "<script>
            window.location='?page=home_alerts';
        </script>";

    } else {

        $error = "Failed to update alert.";

    }
}

/* =========================================================
   DELETE ALERT
========================================================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("
        DELETE FROM pages_content
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("is", $id, $page_name);

    if ($stmt->execute()) {

        echo "<script>
            window.location='?page=home_alerts';
        </script>";

    } else {

        $error = "Failed to delete alert.";

    }
}

/* =========================================================
   EDIT MODE
========================================================= */
$editMode = false;
$editData = null;

if (isset($_GET['edit'])) {

    $editMode = true;

    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare("
        SELECT *
        FROM pages_content
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("is", $id, $page_name);
    $stmt->execute();

    $editData = $stmt->get_result()->fetch_assoc();
}

/* =========================================================
   FETCH ALERTS
========================================================= */
$stmt = $conn->prepare("
    SELECT *
    FROM pages_content
    WHERE page_name=?
    ORDER BY created_at DESC
");

$stmt->bind_param("s", $page_name);
$stmt->execute();

$alerts = $stmt->get_result();

?>

<style>

/* =========================================================
   MAIN CARD
========================================================= */
.alert-main-card{
    background:#fff;
    padding:22px;
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    margin-bottom:22px;
}

.alert-main-card h2{
    margin-top:0;
    color:#5D0011;
}

/* =========================================================
   FORM
========================================================= */
.alert-form{
    margin-top:15px;
}

.alert-form input,
.alert-form textarea{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
    margin-bottom:15px;
    font-size:14px;
    background:#fafafa;
}

.alert-form textarea{
    min-height:120px;
    resize:vertical;
}

.alert-form input:focus,
.alert-form textarea:focus{
    outline:none;
    border-color:#5D0011;
    box-shadow:0 0 0 3px rgba(93,0,17,0.08);
}

/* =========================================================
   BUTTONS
========================================================= */
.btn-primary{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#5D0011;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
    transition:0.2s ease;
}

.btn-primary:hover{
    background:#7a0018;
}

/* =========================================================
   ERROR
========================================================= */
.notice-error{
    background:#ffe5e5;
    color:#c00000;
    padding:12px;
    border-radius:10px;
    margin-bottom:15px;
}

/* =========================================================
   GRID
========================================================= */
.alert-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

@media(max-width:700px){
    .alert-grid{
        grid-template-columns:1fr;
    }
}

/* =========================================================
   ALERT CARD
========================================================= */
.alert-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:0.2s ease;
    border-left:5px solid #c00000;
}

.alert-card:hover{
    transform:translateY(-4px);
}

/* =========================================================
   CONTENT
========================================================= */
.alert-content{
    padding:18px;
}

.alert-title{
    font-size:18px;
    font-weight:bold;
    color:#5D0011;
    margin-bottom:12px;
}

.alert-description{
    color:#444;
    line-height:1.7;
    margin-bottom:18px;
    white-space:pre-wrap;
}

/* =========================================================
   ACTIONS
========================================================= */
.alert-actions{
    display:flex;
    gap:10px;
}

.btn-edit,
.btn-delete{
    flex:1;
    text-align:center;
    text-decoration:none;
    padding:10px;
    border-radius:10px;
    font-weight:bold;
    transition:0.2s ease;
}

.btn-edit{
    background:#D4AF37;
    color:white;
}

.btn-edit:hover{
    background:#bb9523;
}

.btn-delete{
    background:#c00000;
    color:white;
}

.btn-delete:hover{
    background:#990000;
}

/* =========================================================
   EMPTY STATE
========================================================= */
.empty-state{
    background:#fff;
    padding:30px;
    border-radius:18px;
    text-align:center;
    color:#777;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
}

</style>

<!-- =========================================================
     FORM CARD
========================================================= -->
<div class="alert-main-card">

    <h2>🚨 Alerts Manager</h2>

    <p>
        Manage homepage emergency alerts and announcements
    </p>

    <?php if($error): ?>
        <div class="notice-error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="alert-form">

        <?php if($editMode): ?>

            <input
                type="hidden"
                name="id"
                value="<?= $editData['id'] ?>"
            >

        <?php endif; ?>

        <input
            type="text"
            name="title"
            placeholder="Alert title"
            required
            value="<?= $editMode ? htmlspecialchars($editData['title']) : '' ?>"
        >

        <textarea
            name="description"
            placeholder="Alert description"
            required
        ><?= $editMode ? htmlspecialchars($editData['description']) : '' ?></textarea>

        <?php if($editMode): ?>

            <button
                type="submit"
                name="update_alert"
                class="btn-primary"
            >
                ✏ Update Alert
            </button>

        <?php else: ?>

            <button
                type="submit"
                name="add_alert"
                class="btn-primary"
            >
                ➕ Add Alert
            </button>

        <?php endif; ?>

    </form>

</div>

<!-- =========================================================
     ALERTS GRID
========================================================= -->
<?php if($alerts->num_rows > 0): ?>

    <div class="alert-grid">

        <?php while($a = $alerts->fetch_assoc()): ?>

            <div class="alert-card">

                <div class="alert-content">

                    <div class="alert-title">
                        🚨 <?= htmlspecialchars($a['title']) ?>
                    </div>

                    <div class="alert-description">
                        <?= nl2br(htmlspecialchars($a['description'])) ?>
                    </div>

                    <div class="alert-actions">

                        <a
                           href="?page=home_alerts&edit=<?= $a['id'] ?>"
                           class="btn-edit"
                        >
                           Edit
                        </a>

                        <a
                           href="?page=home_alerts&delete=<?= $a['id'] ?>"
                           class="btn-delete"
                           onclick="return confirm('Delete this alert?')"
                        >
                           Delete
                        </a>

                    </div>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

<?php else: ?>

    <div class="empty-state">
        No alerts added yet.
    </div>

<?php endif; ?>