
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../includes/config.php';

$page_name = 'home_videos';

$error = "";
$success = "";

/* =========================================================
   UPLOAD VIDEO
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_video'])) {

    $title = trim($_POST['title']);

    if (!isset($_FILES['video']) || $_FILES['video']['error'] !== 0) {

        $error = "Please select a video.";

    } else {

        $file = $_FILES['video'];

        $allowed = ['mp4', 'webm', 'mov'];

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {

            $error = "Only MP4, WEBM and MOV videos are allowed.";

        } else {

            $newName = uniqid('video_', true) . "." . $ext;

            $uploadDir = __DIR__ . '/../../uploads/home_videos/';
            $uploadPath = $uploadDir . $newName;

            // Create folder if missing
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {

                $emptyDescription = '';

                $stmt = $conn->prepare("
                    INSERT INTO pages_content
                    (page_name, title, description, file)
                    VALUES (?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "ssss",
                    $page_name,
                    $title,
                    $emptyDescription,
                    $newName
                );

                if ($stmt->execute()) {

                    echo "<script>
                        window.location='?page=home_videos';
                    </script>";

                } else {

                    $error = "Database error while saving video.";

                }

            } else {

                $error = "Failed to upload video.";

            }
        }
    }
}

/* =========================================================
   DELETE VIDEO
========================================================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    // Fetch file first
    $stmt = $conn->prepare("
        SELECT file
        FROM pages_content
        WHERE id=? AND page_name=?
    ");

    $stmt->bind_param("is", $id, $page_name);
    $stmt->execute();

    $video = $stmt->get_result()->fetch_assoc();

    if ($video) {

        $filePath = __DIR__ . '/../../uploads/home_videos/' . $video['file'];

        // Delete physical file
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete DB row
        $stmt = $conn->prepare("
            DELETE FROM pages_content
            WHERE id=? AND page_name=?
        ");

        $stmt->bind_param("is", $id, $page_name);

        if ($stmt->execute()) {

            echo "<script>
                window.location='?page=home_videos';
            </script>";

        } else {

            $error = "Failed to delete video.";

        }
    }
}

/* =========================================================
   FETCH VIDEOS
========================================================= */
$stmt = $conn->prepare("
    SELECT *
    FROM pages_content
    WHERE page_name=?
    ORDER BY created_at DESC
");

$stmt->bind_param("s", $page_name);
$stmt->execute();

$videos = $stmt->get_result();

?>

<style>

/* =========================================================
   MAIN CARD
========================================================= */
.video-card-main{
    background:#fff;
    padding:20px;
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    margin-bottom:20px;
}

.video-card-main h2{
    margin-top:0;
    color:#5D0011;
}

/* =========================================================
   FORM
========================================================= */
.video-form{
    margin-top:15px;
}

.video-form input[type="text"],
.video-form input[type="file"]{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
    margin-bottom:15px;
    background:#fafafa;
}

.video-form input:focus{
    outline:none;
    border-color:#5D0011;
    box-shadow:0 0 0 3px rgba(93,0,17,0.08);
}

.video-form button{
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

.video-form button:hover{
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

/* =========================================================
   GRID
========================================================= */
.video-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

/* Tablet */
@media(max-width:900px){
    .video-grid{
        grid-template-columns:repeat(3,1fr);
    }
}

/* Phone */
@media(max-width:600px){
    .video-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

/* =========================================================
   VIDEO CARD
========================================================= */
.video-item{
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:0.2s ease;
}

.video-item:hover{
    transform:translateY(-4px);
}

/* =========================================================
   VIDEO WRAPPER
========================================================= */
.video-preview{
    width:100%;
    aspect-ratio:16/11;
    overflow:hidden;
    background:black;
}

.video-preview video{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

/* =========================================================
   CONTENT
========================================================= */
.video-content{
    padding:14px;
}

.video-title{
    font-weight:bold;
    color:#5D0011;
    margin-bottom:12px;
    line-height:1.4;
}

/* =========================================================
   BUTTONS
========================================================= */
.video-actions{
    display:flex;
    gap:10px;
}

.btn-delete{
    flex:1;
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

/* =========================================================
   EMPTY STATE
========================================================= */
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
<div class="video-card-main">

    <h2>🎥 Videos Manager</h2>

    <p>
        Upload and manage homepage videos
    </p>

    <?php if($error): ?>
        <div class="notice-error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        enctype="multipart/form-data"
        class="video-form"
    >

        <input
            type="text"
            name="title"
            placeholder="Video title"
            required
        >

        <input
            type="file"
            name="video"
            accept=".mp4,.webm,.mov,video/*"
            required
        >

        <button type="submit" name="add_video">
            ➕ Upload Video
        </button>

    </form>

</div>

<!-- =========================================================
     VIDEOS GRID
========================================================= -->
<?php if($videos->num_rows > 0): ?>

    <div class="video-grid">

        <?php while($v = $videos->fetch_assoc()): ?>

            <div class="video-item">

                <div class="video-preview">

                    <video
                        autoplay
                        muted
                        loop
                        playsinline
                        controls
                    >
                        <source
                            src="uploads/home_videos/<?= htmlspecialchars($v['file']) ?>"
                        >
                    </video>

                </div>

                <div class="video-content">

                    <div class="video-title">
                        🎥 <?= htmlspecialchars($v['title']) ?>
                    </div>

                    <div class="video-actions">

                        <a
                           href="?page=home_videos&delete=<?= $v['id'] ?>"
                           class="btn-delete"
                           onclick="return confirm('Delete this video?')"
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
        No videos uploaded yet.
    </div>

<?php endif; ?>