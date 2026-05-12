<?php

// DELETE
if (isset($_GET['delete_chat'])) {
    $id = intval($_GET['delete_chat']);

    $stmt = $conn->prepare("UPDATE chat_messages SET status='deleted' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php?page=chat");
    exit();
}

// HIDE
if (isset($_GET['hide_chat'])) {
    $id = intval($_GET['hide_chat']);

    $stmt = $conn->prepare("UPDATE chat_messages SET status='hidden' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php?page=chat");
    exit();
}

// FLAG
if (isset($_GET['flag_chat'])) {
    $id = intval($_GET['flag_chat']);

    $stmt = $conn->prepare("UPDATE chat_messages SET is_flagged=1 WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php?page=chat");
    exit();
}
?>