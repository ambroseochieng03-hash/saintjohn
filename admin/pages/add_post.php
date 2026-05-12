<?php
session_start();
if (!isset($_SESSION['admin_email'])) {
    header("Location: index.php");
    exit();
}

include '../includes/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $page = $_POST['page'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_urgent = isset($_POST['is_urgent']) ? 1 : 0;

    $fileName = null;

    // FILE UPLOAD
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $targetDir = "/admin/uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["file"]["name"]);
        $targetFile = $targetDir . $fileName;

        move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("INSERT INTO posts (page_slug, title, content, file, is_new, is_urgent) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssii", $page, $title, $content, $fileName, $is_new, $is_urgent);

    if ($stmt->execute()) {
        $message = "✅ Post added successfully!";
    } else {
        $message = "❌ Error adding post.";
    }
}
?>


<title>Add Post</title>
<style>
body {
    font-family: Arial;
    background: #FDF5E6;
    padding: 20px;
}

.container {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
}

input, textarea, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}

button {
    background: #5D0011;
    color: #fff;
    padding: 10px;
    border: none;
    cursor: pointer;
}

label {
    font-weight: bold;
}
</style>
</head>
<body>

<div class="container">
    <h2>Add New Content</h2>

    <?php if($message) echo "<p>$message</p>"; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Select Page</label>
        <select name="page" required>
            <option value="home">Home</option>
            <option value="announcements">Announcements</option>
            <option value="youth">Youth</option>
            <option value="choir">Choir</option>
            <option value="projects">Projects</option>
            <option value="pmc">PMC</option>
            <option value="education">Education</option>
            <option value="outstations">Outstations</option>
            <option value="about">About</option>
            <option value="contact">Contact</option>
        </select>

        <label>Title</label>
        <input type="text" name="title" required>

        <label>Content</label>
        <textarea name="content" rows="5" required></textarea>

        <label>Upload File / Image</label>
        <input type="file" name="file">

        <label for="NEW">Mark as NEW </label> <input type="checkbox" name="is_new"><br>

        <label for="URGENT">Mark as URGENT </label> <input type="checkbox" name="is_urgent"><br>


        <button type="submit">Add Post</button>

        <div id="preview"></div>

    </form>
</div>
