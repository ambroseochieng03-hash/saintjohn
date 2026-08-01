
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../includes/config.php';

$page_name = 'mass';

$error = "";

/* =========================================================
   ADD MASS
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_mass'])) {

    $type     = trim($_POST['type']);
    $day      = trim($_POST['day']);
    $time     = trim($_POST['time']);
    $location = trim($_POST['location']);

    if ($type && $day && $time && $location) {

        $desc = "Day: $day | Time: $time | Location: $location";

        $stmt = $conn->prepare("
            INSERT INTO pages_content
            (page_name, title, description)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param("sss", $page_name, $type, $desc);

        if ($stmt->execute()) {

            echo "<script>
                window.location='?page=mass';
            </script>";

        } else {

            $error = "Failed to add mass.";

        }

    } else {
        $error = "All fields are required.";
    }
}

/* =========================================================
   UPDATE MASS
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_mass'])) {

    $id       = (int) $_POST['id'];
    $type     = trim($_POST['type']);
    $day      = trim($_POST['day']);
    $time     = trim($_POST['time']);
    $location = trim($_POST['location']);

    $desc = "Day: $day | Time: $time | Location: $location";

    $stmt = $conn->prepare("
        UPDATE pages_content
        SET title=?, description=?
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("ssis", $type, $desc, $id, $page_name);

    if ($stmt->execute()) {

        echo "<script>
            window.location='?page=mass';
        </script>";

    } else {

        $error = "Failed to update mass.";

    }
}

/* =========================================================
   DELETE MASS
========================================================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("
        DELETE FROM pages_content
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("is", $id, $page_name);

    $stmt->execute();

    echo "<script>
        window.location='?page=mass';
    </script>";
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
   FETCH MASS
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

/* =========================================================
   CONTAINER
========================================================= */
.mass-container{
    background:#fff;
    padding:22px;
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    margin-bottom:22px;
}

.mass-container h2{
    margin-top:0;
    color:#5D0011;
}

/* =========================================================
   FORM
========================================================= */
.mass-form input{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border:1px solid #ddd;
    border-radius:10px;
    background:#fafafa;
}

.mass-form input:focus{
    outline:none;
    border-color:#5D0011;
    box-shadow:0 0 0 3px rgba(93,0,17,0.08);
}

.mass-form button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#5D0011;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
}

/* =========================================================
   GRID
========================================================= */
.mass-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

@media(max-width:700px){
    .mass-grid{
        grid-template-columns:1fr;
    }
}

/* =========================================================
   CARD
========================================================= */
.mass-card{
    background:#fff;
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    padding:18px;
    border-left:5px solid #D4AF37;
    transition:0.2s ease;
}

.mass-card:hover{
    transform:translateY(-4px);
}

/* TITLE */
.mass-title{
    font-size:18px;
    font-weight:bold;
    color:#5D0011;
    margin-bottom:10px;
}

/* DESCRIPTION */
.mass-desc{
    color:#444;
    line-height:1.6;
    white-space:pre-wrap;
    margin-bottom:15px;
}

/* =========================================================
   ACTIONS
========================================================= */
.mass-actions{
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
    font-size:13px;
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

/* =========================================================
   EMPTY
========================================================= */
.empty-state{
    background:#fff;
    padding:30px;
    text-align:center;
    border-radius:18px;
    color:#777;
}

</style>

<!-- =========================================================
     FORM
========================================================= -->
<div class="mass-container">

    <h2>⛪ Mass Manager</h2>

    <?php if($error): ?>
        <p style="color:red"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="mass-form">

        <?php if($editMode): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
        <?php endif; ?>

        <input type="text" name="type" placeholder="Mass Type" required
            value="<?= $editMode ? htmlspecialchars($editData['title']) : '' ?>">

        <?php
            $day = $time = $location = "";

            if ($editMode) {
                preg_match('/Day:\s(.*?)\s\|/', $editData['description'], $d);
                preg_match('/Time:\s(.*?)\s\|/', $editData['description'], $t);
                preg_match('/Location:\s(.*)/', $editData['description'], $l);

                $day = $d[1] ?? "";
                $time = $t[1] ?? "";
                $location = $l[1] ?? "";
            }
        ?>

        <input type="text" name="day" placeholder="Day" required value="<?= htmlspecialchars($day) ?>">
        <input type="time" name="time" placeholder="Time" required value="<?= htmlspecialchars($time) ?>">
        <input type="text" name="location" placeholder="Location" required value="<?= htmlspecialchars($location) ?>">

        <?php if($editMode): ?>
            <button type="submit" name="update_mass">✏ Update Mass</button>
        <?php else: ?>
            <button type="submit" name="add_mass">➕ Add Mass</button>
        <?php endif; ?>

    </form>
</div>

<!-- =========================================================
     GRID
========================================================= -->
<?php if($data->num_rows > 0): ?>

<div class="mass-grid">

<?php while($row = $data->fetch_assoc()): ?>

    <div class="mass-card">

        <div class="mass-title">
            ⛪ <?= htmlspecialchars($row['title']) ?>
        </div>

        <div class="mass-desc">
            <?= nl2br(htmlspecialchars($row['description'])) ?>
        </div>

        <div class="mass-actions">

            <a class="btn-edit"
               href="?page=mass&edit=<?= $row['id'] ?>">
               Edit
            </a>

            <a class="btn-delete"
               href="?page=mass&delete=<?= $row['id'] ?>"
               onclick="return confirm('Delete this mass?')">
               Delete
            </a>

        </div>

    </div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="empty-state">
    No mass schedules added yet.
</div>

<?php endif; ?>