<?php

require_once __DIR__ . '/config.php';

/*
=====================================================
INSERT / UPDATE HANDLER (HOME MODULES)
=====================================================
*/

if (isset($_POST['save_home_content'])) {

    $id = $_POST['id'] ?? null;
    $page = $_POST['page_name'];

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $caption = trim($_POST['caption'] ?? '');
    $status = $_POST['status'] ?? 'NONE';

    $file_name = null;

    // ================= FILE UPLOAD =================
    if (!empty($_FILES['file']['name'])) {

        $dir = __DIR__ . "/../uploads/$page/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $safe = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $_FILES['file']['name']);

        $tmp = $_FILES['file']['tmp_name'];
        $dest = $dir . $safe;

        if (move_uploaded_file($tmp, $dest)) {
            $file_name = $safe;
        }
    }

    // ================= UPDATE =================
    if ($id) {

        $stmt = $conn->prepare("
            UPDATE pages_content
            SET title=?, description=?, caption=?, status=?
            WHERE id=? AND page_name=?
        ");

        $stmt->bind_param(
            "ssssss",
            $title,
            $description,
            $caption,
            $status,
            $id,
            $page
        );

        $stmt->execute();

    } else {

        // ================= INSERT =================
        $stmt = $conn->prepare("
            INSERT INTO pages_content
            (page_name, title, description, file, file_type, caption, status)
            VALUES (?, ?, ?, ?, 'file', ?, ?)
        ");

        $stmt->bind_param(
            "ssssss",
            $page,
            $title,
            $description,
            $file_name,
            $caption,
            $status
        );

        $stmt->execute();
    }

    header("Location: dashboard.php?page=" . $page);
    exit();
}


/*
=====================================================
DELETE HANDLER (SAFE)
=====================================================
*/

if (isset($_GET['delete_id'])) {

    $id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("SELECT page_name, file FROM pages_content WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row) {

        if (!empty($row['file'])) {
            $path = __DIR__ . "/../uploads/{$row['page_name']}/{$row['file']}";
            if (file_exists($path)) unlink($path);
        }

        $del = $conn->prepare("DELETE FROM pages_content WHERE id=?");
        $del->bind_param("i", $id);
        $del->execute();
    }

    header("Location: dashboard.php?page=" . $row['page_name']);
    exit();
}