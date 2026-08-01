<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../includes/config.php';

$page_name = 'sacraments';

$error = "";

/* =========================================================
   ADD SACRAMENT
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {

    $type     = trim($_POST['type']);
    $title    = trim($_POST['title']);
    $date     = trim($_POST['date']);
    $location = trim($_POST['location']);
    $content  = trim($_POST['content']);

    if ($type && $title && $content) {

        $desc = "Type: $type | Date: $date | Location: $location\n\n$content";

        $stmt = $conn->prepare("
            INSERT INTO pages_content
            (page_name, title, description)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param("sss", $page_name, $title, $desc);

        if ($stmt->execute()) {
            echo "<script>window.location='?page=sacraments';</script>";
        } else {
            $error = "Failed to add sacrament";
        }

    } else {
        $error = "Type, Title and Content are required";
    }
}

/* =========================================================
   UPDATE SACRAMENT
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

    $id       = (int) $_POST['id'];
    $type     = trim($_POST['type']);
    $title    = trim($_POST['title']);
    $date     = trim($_POST['date']);
    $location = trim($_POST['location']);
    $content  = trim($_POST['content']);

    $desc = "Type: $type | Date: $date | Location: $location\n\n$content";

    $stmt = $conn->prepare("
        UPDATE pages_content
        SET title=?, description=?
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("ssis", $title, $desc, $id, $page_name);

    if ($stmt->execute()) {
        echo "<script>window.location='?page=sacraments';</script>";
    } else {
        $error = "Failed to update sacrament";
    }
}

/* =========================================================
   DELETE
========================================================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("
        DELETE FROM pages_content
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("is", $id, $page_name);
    $stmt->execute();

    echo "<script>window.location='?page=sacraments';</script>";
}

/* =========================================================
   EDIT MODE
========================================================= */
$editMode = false;
$editData = null;

$editType = $editDate = $editLocation = $editContent = "";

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

    if ($editData) {

        preg_match('/Type:\s(.*?)\s\|/', $editData['description'], $t);
        preg_match('/Date:\s(.*?)\s\|/', $editData['description'], $d);
        preg_match('/Location:\s(.*?)\n/', $editData['description'], $l);

        $editType     = $t[1] ?? "";
        $editDate     = $d[1] ?? "";
        $editLocation = $l[1] ?? "";

        $parts = explode("\n\n", $editData['description']);
        $editContent = $parts[1] ?? "";
    }
}

/* =========================================================
   FETCH
========================================================= */
$stmt = $conn->prepare("
    SELECT *
    FROM pages_content
    WHERE page_name=?
    ORDER BY created_at DESC
");

$stmt->bind_param("s", $page_name);
$stmt->execute();

$data = $stmt->get_result();

?>

<style>

/* =========================
   CONTAINER
========================= */
.sacrament-box{
    background:#fff;
    padding:22px;
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    margin-bottom:22px;
}

.sacrament-box h2{
    margin-top:0;
    color:#5D0011;
}

/* =========================
   FORM
========================= */
.sacrament-form input,
.sacrament-form textarea{
    width:100%;
    padding:12px;
    margin-bottom:10px;
    border:1px solid #ddd;
    border-radius:10px;
    background:#fafafa;
}

.sacrament-form textarea{
    min-height:100px;
}

.sacrament-form input:focus,
.sacrament-form textarea:focus{
    outline:none;
    border-color:#5D0011;
    box-shadow:0 0 0 3px rgba(93,0,17,0.08);
}

.sacrament-form button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#5D0011;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
}

/* =========================
   GRID
========================= */
.sacrament-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

@media(max-width:700px){
    .sacrament-grid{
        grid-template-columns:1fr;
    }
}

/* =========================
   CARD
========================= */
.sacrament-card{
    background:#fff;
    border-left:5px solid #5D0011;
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    padding:18px;
    transition:0.2s ease;
}

.sacrament-card:hover{
    transform:translateY(-4px);
}

/* TITLE */
.sacrament-title{
    font-size:18px;
    font-weight:bold;
    color:#5D0011;
    margin-bottom:8px;
}

/* META */
.sacrament-meta{
    font-size:13px;
    color:#444;
    margin-bottom:10px;
    white-space:pre-wrap;
}

/* CONTENT */
.sacrament-content{
    color:#333;
    line-height:1.6;
    white-space:pre-wrap;
}

/* =========================
   ACTIONS
========================= */
.actions{
    display:flex;
    gap:10px;
    margin-top:12px;
}

.btn-edit,
.btn-delete{
    flex:1;
    text-align:center;
    padding:10px;
    border-radius:10px;
    text-decoration:none;
    font-size:13px;
    font-weight:bold;
}

.btn-edit{
    background:#D4AF37;
    color:#fff;
}

.btn-edit:hover{
    background:#b8922c;
}

.btn-delete{
    background:#c00000;
    color:#fff;
}

.btn-delete:hover{
    background:#990000;
}

/* EMPTY */
.empty{
    background:#fff;
    padding:30px;
    text-align:center;
    border-radius:18px;
    color:#777;
}

</style>

<!-- =========================
   FORM
========================= -->
<div class="sacrament-box">

<h2>✝ Sacraments Manager</h2>

<?php if($error): ?>
    <p style="color:red"><?= $error ?></p>
<?php endif; ?>

<form method="POST" class="sacrament-form">

<?php if($editMode): ?>
    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
<?php endif; ?>

<input type="text" name="type" placeholder="Type (e.g Baptism)"
       value="<?= htmlspecialchars($editType) ?>" required>

<input type="text" name="title" placeholder="Title"
       value="<?= $editMode ? htmlspecialchars($editData['title']) : '' ?>" required>

<input type="date" name="date" value="<?= htmlspecialchars($editDate) ?>">

<input type="text" name="location" placeholder="Location"
       value="<?= htmlspecialchars($editLocation) ?>">

<textarea name="content" placeholder="Content / Description" required><?= htmlspecialchars($editContent) ?></textarea>

<?php if($editMode): ?>
    <button type="submit" name="update">✏ Update Sacrament</button>
<?php else: ?>
    <button type="submit" name="add">➕ Add Sacrament</button>
<?php endif; ?>

</form>

</div>

<!-- =========================
   GRID
========================= -->
<?php if($data->num_rows > 0): ?>

<div class="sacrament-grid">

<?php while($row = $data->fetch_assoc()): ?>

<div class="sacrament-card">

    <div class="sacrament-title">
        ✝ <?= htmlspecialchars($row['title']) ?>
    </div>

    <div class="sacrament-meta">
        <?= nl2br(htmlspecialchars($row['description'])) ?>
    </div>

    <div class="actions">

        <a class="btn-edit"
           href="?page=sacraments&edit=<?= $row['id'] ?>">
           Edit
        </a>

        <a class="btn-delete"
           href="?page=sacraments&delete=<?= $row['id'] ?>"
           onclick="return confirm('Delete this sacrament?')">
           Delete
        </a>

    </div>

</div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="empty">
    No sacraments added yet.
</div>

<?php endif; ?>