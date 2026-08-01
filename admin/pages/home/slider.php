
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../includes/config.php';

$page_name = 'home_hero';

$error = "";
$success = "";

/* =========================================================
   ADD SLIDER IMAGE
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_slider'])) {

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {

        $error = "Please select an image.";

    } else {

        $file = $_FILES['image'];

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {

            $error = "Only JPG, JPEG, PNG and WEBP images are allowed.";

        } else {

            $newName = uniqid('slider_', true) . "." . $ext;

            $uploadDir = __DIR__ . '/../../uploads/home_hero/';
            $uploadPath = $uploadDir . $newName;

            // Create folder if missing
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {

                $emptyTitle = '';
                $emptyDescription = '';

                $stmt = $conn->prepare("
                    INSERT INTO pages_content
                    (page_name, title, description, file)
                    VALUES (?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "ssss",
                    $page_name,
                    $emptyTitle,
                    $emptyDescription,
                    $newName
                );

                if ($stmt->execute()) {

                    echo "<script>
                        window.location='?page=home_hero';
                    </script>";

                } else {

                    $error = "Database error while saving image.";

                }

            } else {

                $error = "Failed to upload image.";

            }
        }
    }
}

/* =========================================================
   DELETE IMAGE
========================================================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    // Fetch image first
    $stmt = $conn->prepare("
        SELECT file
        FROM pages_content
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("is", $id, $page_name);
    $stmt->execute();

    $image = $stmt->get_result()->fetch_assoc();

    if ($image) {

        $filePath = __DIR__ . '/../../uploads/home_hero/' . $image['file'];

        // Delete physical image
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete DB record
        $stmt = $conn->prepare("
            DELETE FROM pages_content
            WHERE id=? AND page_name=?
        ");

        $stmt->bind_param("is", $id, $page_name);

        if ($stmt->execute()) {

            echo "<script>
                window.location='?page=home_hero';
            </script>";

        } else {

            $error = "Failed to delete image.";

        }
    }
}

/* =========================================================
   FETCH SLIDES
========================================================= */
$stmt = $conn->prepare("
    SELECT *
    FROM pages_content
    WHERE page_name=?
    ORDER BY created_at DESC
");

$stmt->bind_param("s", $page_name);
$stmt->execute();

$slides = $stmt->get_result();

?>

<style>

/* =========================================================
   MAIN CARD
========================================================= */
.slider-card{
    background:#fff;
    padding:20px;
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    margin-bottom:20px;
}

.slider-card h2{
    margin-top:0;
    color:#5D0011;
}

/* =========================================================
   FORM
========================================================= */
.slider-form{
    margin-top:15px;
}

.slider-form input[type="file"]{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
    background:#fafafa;
    margin-bottom:15px;
}

.slider-form button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#5D0011;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.2s ease;
}

.slider-form button:hover{
    background:#7a0018;
}

/* =========================================================
   ALERTS
========================================================= */
.notice-error{
    background:#ffe5e5;
    color:#c00000;
    padding:12px;
    border-radius:10px;
    margin-bottom:15px;
}

.notice-success{
    background:#e7ffe7;
    color:green;
    padding:12px;
    border-radius:10px;
    margin-bottom:15px;
}

/* =========================================================
   GRID
========================================================= */
.slider-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

/* Tablet */
@media(max-width:900px){
    .slider-grid{
        grid-template-columns:repeat(3,1fr);
    }
}

/* Phone */
@media(max-width:600px){
    .slider-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

/* =========================================================
   IMAGE CARD
========================================================= */
.slider-item{
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:0.2s ease;
}

.slider-item:hover{
    transform:translateY(-4px);
}

/* =========================================================
   IMAGE
========================================================= */
.slider-image{
    width:100%;
    aspect-ratio:16/11;
    overflow:hidden;
    background:#eee;
}

.slider-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

/* =========================================================
   ACTIONS
========================================================= */
.slider-actions{
    padding:12px;
}

.btn-delete{
    display:block;
    width:100%;
    text-align:center;
    text-decoration:none;
    background:#c00000;
    color:white;
    padding:10px;
    border-radius:8px;
    font-weight:bold;
    transition:0.2s ease;
}

.btn-delete:hover{
    background:#990000;
}

.empty-state{
    background:#fff;
    padding:25px;
    border-radius:14px;
    text-align:center;
    color:#777;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
}

</style>

<!-- =========================================================
     HEADER / FORM
========================================================= -->
<div class="slider-card">

    <h2>🎞 Slider Manager</h2>

    <p>
        Upload and manage homepage hero images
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

    <form
        method="POST"
        enctype="multipart/form-data"
        class="slider-form"
    >

        <input
            type="file"
            name="image"
            accept=".jpg,.jpeg,.png,.webp,image/*"
            required
        >

        <button type="submit" name="add_slider">
            ➕ Upload Slider Image
        </button>

    </form>

</div>

<!-- =========================================================
     GRID
========================================================= -->
<?php if($slides->num_rows > 0): ?>

    <div class="slider-grid">

        <?php while($s = $slides->fetch_assoc()): ?>

            <div class="slider-item">

                <div class="slider-image">

                    <img
                        src="uploads/home_hero/<?= htmlspecialchars($s['file']) ?>"
                        alt="Slider Image"
                    >

                </div>

                <div class="slider-actions">

                    <a
                        href="?page=home_hero&delete=<?= $s['id'] ?>"
                        class="btn-delete"
                        onclick="return confirm('Delete this image?')"
                    >
                        Delete
                    </a>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

<?php else: ?>

    <div class="empty-state">
        No slider images uploaded yet.
    </div>

<?php endif; ?>