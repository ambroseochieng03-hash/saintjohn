<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_email'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Home Manager</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    margin: 0;
}

header {
    background: #5D0011;
    color: white;
    padding: 15px;
    text-align: center;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 20px;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 5px 10px rgba(0,0,0,0.1);
}

.card h3 {
    margin-top: 0;
    color: #5D0011;
}

input, textarea, select {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
}

button {
    background: #5D0011;
    color: white;
    padding: 8px;
    border: none;
    cursor: pointer;
    width: 100%;
    border-radius: 6px;
}

button:hover {
    background: #800000;
}

.preview {
    margin-top: 10px;
}

.item {
    padding: 8px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

small {
    color: gray;
}
</style>

</head>
<body>

<header>
    <h2>HOME MANAGER PANEL</h2>
</header>

<div class="container">

<div class="grid">

<!-- ================= SLIDERS ================= -->
<div class="card">
    <h3>🌄 Background / Hero Images</h3>

    <form action="upload_home.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="type" value="slider">
        <input type="file" name="file">
        <input type="text" name="title" placeholder="Optional title">
        <button>Upload</button>
    </form>

    <div class="preview">
    <?php
    $res = $conn->query("SELECT * FROM home_sliders ORDER BY id DESC");
    while($row = $res->fetch_assoc()):
    ?>
        <div class="item" style="display:flex; align-items:center; justify-content:space-between; gap:10px;">

            <div style="display:flex; align-items:center; gap:10px;">
                <?php if (!empty($row['file'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($row['file']) ?>"
                        style="width:50px; height:40px; object-fit:cover; border-radius:6px;">
                <?php endif; ?>

                <div>
                    🖼 <?= htmlspecialchars($row['title'] ?? 'No title') ?>
                </div>
            </div>

            <a href="delete_home.php?type=slider&id=<?= $row['id'] ?>"
            style="color:white; background:#c0392b; padding:4px 8px; border-radius:6px; text-decoration:none;">
                ❌
            </a>

        </div>
    <?php endwhile; ?>
    </div>
</div>

<!-- ================= VIDEOS ================= -->
<div class="card">
    <h3>🎥 Videos (Max 30)</h3>

    <form action="upload_home.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="type" value="video">
        <input type="file" name="file">
        <input type="text" name="title" placeholder="Optional title">
        <button>Upload Video</button>
    </form>

    <div class="preview">
    <?php
    $res = $conn->query("SELECT COUNT(*) as total FROM home_videos");
    $count = $res->fetch_assoc()['total'];
    echo "<small>Used: $count / 30</small><br>";

    $res = $conn->query("SELECT * FROM home_videos ORDER BY id DESC LIMIT 10");
    while($row = $res->fetch_assoc()):
    ?>
        <div class="item">
            🎬 <?= $row['title'] ?? 'Video' ?>
            <a href="delete_home.php?type=video&id=<?= $row['id'] ?>">❌</a>
        </div>
    <?php endwhile; ?>
    </div>
</div>

<!-- ================= IMAGES ================= -->
<div class="card">
    <h3>🖼 Gallery Images</h3>

    <form action="upload_home.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="type" value="image">
        <input type="file" name="file">
        <input type="text" name="title" placeholder="Optional title">
        <button>Upload Image</button>
    </form>

    <div class="preview">
    <?php
    $res = $conn->query("SELECT * FROM home_media WHERE type='image' ORDER BY id DESC LIMIT 10");
    while($row = $res->fetch_assoc()):
    ?>
        <div class="item">
            📷 <?= $row['title'] ?? 'Image' ?>
            <a href="delete_home.php?type=image&id=<?= $row['id'] ?>">❌</a>
        </div>
    <?php endwhile; ?>
    </div>
</div>

<!-- ================= ALERTS ================= -->
<div class="card">
    <h3>🚨 Alerts</h3>

    <form action="upload_home.php" method="POST">
        <input type="hidden" name="type" value="alert">
        <input type="text" name="title" placeholder="Title">
        <textarea name="message" placeholder="Message"></textarea>

        <select name="level">
            <option>INFO</option>
            <option>NEW</option>
            <option>URGENT</option>
        </select>

        <button>Post Alert</button>
    </form>

    <div class="preview">
    <?php
    $res = $conn->query("SELECT * FROM home_alerts ORDER BY id DESC LIMIT 5");
    while($row = $res->fetch_assoc()):
    ?>
        <div class="item">
            ⚠ <?= $row['title'] ?> (<?= $row['level'] ?>)
            <a href="delete_home.php?type=alert&id=<?= $row['id'] ?>">❌</a>
        </div>
    <?php endwhile; ?>
    </div>
</div>

<!-- ================= LINKS ================= -->
<div class="card">
    <h3>🔗 External Links</h3>

    <form action="upload_home.php" method="POST">
        <input type="hidden" name="type" value="link">
        <input type="text" name="title" placeholder="Title">
        <input type="text" name="url" placeholder="Paste Facebook/WhatsApp link">
        <button>Post Link</button>
    </form>

    <div class="preview">
    <?php
    $res = $conn->query("SELECT * FROM home_links ORDER BY id DESC LIMIT 5");
    while($row = $res->fetch_assoc()):
    ?>
        <div class="item">
            🔗 <?= $row['title'] ?>
            <a href="delete_home.php?type=link&id=<?= $row['id'] ?>">❌</a>
        </div>
    <?php endwhile; ?>
    </div>
</div>

</div>
</div>

</body>
</html>