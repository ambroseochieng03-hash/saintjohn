<?php
include '../includes/db.php';

$type = $_GET['type'];
$id = $_GET['id'];

$tables = [
    "slider" => "home_sliders",
    "video"  => "home_videos",
    "image"  => "home_media",
    "alert"  => "home_alerts",
    "link"   => "home_links"
];

$table = $tables[$type];

$conn->query("DELETE FROM $table WHERE id=$id");

header("Location: home_manager.php");
?>