<?php
session_start();
include '../includes/db.php';

$type = $_POST['type'];

if ($type == "slider") {

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    $path = "../uploads/home/" . time() . "_" . $file;
    move_uploaded_file($tmp, $path);

    $title = $_POST['title'];

    $conn->query("INSERT INTO home_sliders (image, title) VALUES ('$path', '$title')");
    header("Location: home_manager.php");
}

/* VIDEO LIMIT CHECK */
if ($type == "video") {

    $count = $conn->query("SELECT COUNT(*) as c FROM home_videos")->fetch_assoc()['c'];

    if ($count >= 30) {
        die("Video limit reached (30 max)");
    }

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    $path = "../uploads/videos/" . time() . "_" . $file;
    move_uploaded_file($tmp, $path);

    $title = $_POST['title'];

    $conn->query("INSERT INTO home_videos (file, title) VALUES ('$path', '$title')");
    header("Location: home_manager.php");
}

if ($type == "alert") {

    $title = $_POST['title'];
    $msg = $_POST['message'];
    $level = $_POST['level'];

    $conn->query("INSERT INTO home_alerts (title, message, level) VALUES ('$title','$msg','$level')");
    header("Location: home_manager.php");
}

if ($type == "link") {

    $title = $_POST['title'];
    $url = $_POST['url'];

    $conn->query("INSERT INTO home_links (title, url) VALUES ('$title','$url')");
    header("Location: home_manager.php");
}
?>