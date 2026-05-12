<?php 
include '../includes/db.php'; 
ini_set('display_errors', 1);
error_reporting(E_ALL);

?>

<h2>Upload Announcement</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Title" required><br><br>
    <input type="file" name="image" required><br><br>
    <button type="submit" name="upload">Upload</button>
</form>

<?php
if (isset($_POST['upload'])) {
    $title = $_POST['title'];

    $tmpName = $_FILES['image']['tmp_name'];

    // clean filename
    $imageName = basename($_FILES['image']['name']);
    $imageName = str_replace(' ', '_', $imageName);
    $imageName = preg_replace('/[^A-Za-z0-9_\.-]/', '', $imageName);

    $target = "../assets/images/" . $imageName;

    if (move_uploaded_file($tmpName, $target)) {
        $conn->query("INSERT INTO announcements (title, image) VALUES ('$title', '$imageName')");
        echo "Upload successful!";
    } else {
        echo "Upload failed!";
    }
}
?>
