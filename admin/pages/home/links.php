
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../includes/config.php';

$page_name = 'home_links';

$error = "";
$success = "";

/* =========================================================
   ADD LINK
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_link'])) {

    $title = trim($_POST['title']);
    $url   = trim($_POST['url']);

    if (!empty($title) && !empty($url)) {

        // Auto-add https://
        if (!preg_match("~^(https?://)~i", $url)) {
            $url = "https://" . $url;
        }

        $stmt = $conn->prepare("
            INSERT INTO pages_content (
                page_name,
                title,
                description,
                caption
            )
            VALUES (?, ?, ?, ?)
        ");

        $emptyDescription = "";

        $stmt->bind_param(
            "ssss",
            $page_name,
            $title,
            $emptyDescription,
            $url
        );

        if ($stmt->execute()) {

            echo "<script>
                window.location='?page=home_links';
            </script>";

        } else {
            $error = "Failed to save link.";
        }

    } else {
        $error = "Title and URL are required.";
    }
}

/* =========================================================
   UPDATE LINK
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_link'])) {

    $id    = (int) $_POST['id'];
    $title = trim($_POST['title']);
    $url   = trim($_POST['url']);

    if (!preg_match("~^(https?://)~i", $url)) {
        $url = "https://" . $url;
    }

    $stmt = $conn->prepare("
        UPDATE pages_content
        SET title=?, caption=?
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("ssis", $title, $url, $id, $page_name);

    if ($stmt->execute()) {

        echo "<script>
            window.location='?page=home_links';
        </script>";

    } else {
        $error = "Failed to update link.";
    }
}

/* =========================================================
   DELETE LINK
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
            window.location='?page=home_links';
        </script>";

    } else {
        $error = "Failed to delete link.";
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
   FETCH LINKS
========================================================= */
$stmt = $conn->prepare("
    SELECT *
    FROM pages_content
    WHERE page_name=?
    ORDER BY created_at DESC
");

$stmt->bind_param("s", $page_name);
$stmt->execute();

$links = $stmt->get_result();

?>

<style>

.links-admin-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:18px;
    margin-top:20px;
}

.card{
    background:#fff;
    padding:18px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

input{
    width:100%;
    padding:11px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:14px;
}

input:focus{
    outline:none;
    border-color:#5D0011;
    box-shadow:0 0 0 3px rgba(93,0,17,0.08);
}

button{
    width:100%;
    border:none;
    padding:11px;
    border-radius:8px;
    background:#5D0011;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.2s ease;
}

button:hover{
    background:#7a0018;
}

.link-title{
    font-size:18px;
    font-weight:bold;
    color:#5D0011;
    margin-bottom:10px;
}

.link-actions{
    display:flex;
    gap:10px;
    margin-top:15px;
}

.btn-edit{
    flex:1;
    text-align:center;
    text-decoration:none;
    background:#D4AF37;
    color:white;
    padding:9px;
    border-radius:8px;
    font-size:13px;
    font-weight:bold;
}

.btn-delete{
    flex:1;
    text-align:center;
    text-decoration:none;
    background:#c00000;
    color:white;
    padding:9px;
    border-radius:8px;
    font-size:13px;
    font-weight:bold;
}

.btn-edit:hover{
    opacity:0.9;
}

.btn-delete:hover{
    opacity:0.9;
}

.notice-error{
    background:#ffe5e5;
    color:#c00000;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}

.notice-success{
    background:#e7ffe7;
    color:green;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}

.open-link{
    display:inline-block;
    margin-top:12px;
    color:#D4AF37;
    font-weight:bold;
    font-size:13px;
}

</style>

<!-- =========================================================
     HEADER
========================================================= -->
<div class="card">

    <h2>
        <?= $editMode ? '✏ Edit Link' : '🔗 Links Manager' ?>
    </h2>

    <p>
        Manage homepage links and updates
    </p>

    <?php if($error): ?>
        <div class="notice-error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="notice-success">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST">

        <?php if($editMode): ?>
            <input type="hidden"
                   name="id"
                   value="<?= $editData['id'] ?>">
        <?php endif; ?>

        <input
            type="text"
            name="title"
            placeholder="Link title"
            required
            value="<?= $editMode ? htmlspecialchars($editData['title']) : '' ?>"
        >

        <input
            type="text"
            name="url"
            placeholder="https://example.com"
            required
            value="<?= $editMode ? htmlspecialchars($editData['caption']) : '' ?>"
        >

        <?php if($editMode): ?>

            <button type="submit" name="update_link">
                ✏ Update Link
            </button>

        <?php else: ?>

            <button type="submit" name="add_link">
                ➕ Save Link
            </button>

        <?php endif; ?>

    </form>

</div>

<!-- =========================================================
     LINKS GRID
========================================================= -->
<div class="links-admin-grid">

<?php while($row = $links->fetch_assoc()): ?>

    <div class="card">

        <div class="link-title">
            🔗 <?= htmlspecialchars($row['title']) ?>
        </div>

        <!-- URL HIDDEN -->
        <span class="open-link">
            Clickable link stored internally
        </span>

        <div class="link-actions">

            <a
               href="?page=home_links&edit=<?= $row['id'] ?>"
               class="btn-edit">
               Edit
            </a>

            <a
               href="?page=home_links&delete=<?= $row['id'] ?>"
               class="btn-delete"
               onclick="return confirm('Delete this link?')">
               Delete
            </a>

        </div>

    </div>

<?php endwhile; ?>

</div>

