<?php



error_reporting(E_ALL);
ini_set('display_errors', 1);


if (isset($_POST['add_content'])) {

    $page_name = strtolower(trim($_POST['page_name']));
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $caption = trim($_POST['caption']);
    $status = $_POST['status'];

    $file_name = null;
    $file_type = 'file';

    // upload
    if (!empty($_FILES['file']['name'])) {

        $dir = "../admin/uploads/$page_name/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $safe = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $_FILES['file']['name']);

        $tmpPath = $_FILES['file']['tmp_name'];
        $destination = $dir . $safe;

        if (move_uploaded_file($tmpPath, $destination)) {

            $ext = strtolower(pathinfo($safe, PATHINFO_EXTENSION));

            // IMAGE FILES ONLY
            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                $file_type = 'image';
                $file_name = $safe;
            }

            // PDF
            elseif ($ext === 'pdf') {
                $file_type = 'pdf';
                $file_name = $safe;
            }

            // DOC FILES
            elseif (in_array($ext, ['doc','docx','odt'])) {
                $file_type = 'doc';
                $file_name = $safe;
            }

            // EVERYTHING ELSE FALLS BACK TO FILE
            else {
                $file_type = 'file';
                $file_name = $safe;
            }
        }
    }

    $stmt = $conn->prepare("
        INSERT INTO pages_content
        (page_name, title, description, file, file_type, caption, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssss",
        $page_name,
        $title,
        $description,
        $file_name,
        $file_type,
        $caption,
        $status
    );

    $stmt->execute();

    header("Location: dashboard.php?page=$page_name");
    exit();
}

/* ===================================================
   UPDATE CONTENT
=================================================== */

if (isset($_POST['update_content'])) {

    $id = (int)$_POST['id'];

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $caption = trim($_POST['caption']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        SELECT page_name,file
        FROM pages_content
        WHERE id=?
    ");

    $stmt->bind_param("i",$id);
    $stmt->execute();

    $old = $stmt->get_result()->fetch_assoc();

    if (!$old) {
        die("Content not found");
    }

    $page_name = $old['page_name'];
    $file_name = $old['file'];

    if (!empty($_FILES['file']['name'])) {

        $dir = "../admin/uploads/$page_name/";

        $safe = time() . "_" .
            preg_replace(
                "/[^a-zA-Z0-9._-]/",
                "_",
                $_FILES['file']['name']
            );

        $destination = $dir . $safe;

        if (move_uploaded_file(
            $_FILES['file']['tmp_name'],
            $destination
        )) {

            if (
                !empty($old['file']) &&
                file_exists($dir . $old['file'])
            ) {
                unlink($dir . $old['file']);
            }

            $file_name = $safe;
        }
    }

    $up = $conn->prepare("
        UPDATE pages_content
        SET
            title=?,
            description=?,
            caption=?,
            status=?,
            file=?
        WHERE id=?
    ");

    $up->bind_param(
        "sssssi",
        $title,
        $description,
        $caption,
        $status,
        $file_name,
        $id
    );

    $up->execute();

    header("Location: dashboard.php?page=" . $page_name);
    exit();
}

/* ===================================================
   TOGGLE BADGE
=================================================== */

if (isset($_GET['toggle_badge'])) {

    $id = (int)$_GET['toggle_badge'];

    $stmt = $conn->prepare("
        SELECT status,page_name
        FROM pages_content
        WHERE id=?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    if ($row) {

        $newStatus =
            ($row['status'] === 'NONE')
            ? 'NEW'
            : 'NONE';

        $up = $conn->prepare("
            UPDATE pages_content
            SET status=?
            WHERE id=?
        ");

        $up->bind_param("si", $newStatus, $id);
        $up->execute();

        header("Location: dashboard.php?page=" . $row['page_name']);
        exit();
    }
}

// DELETE
if (isset($_GET['delete_id'])) {

    $id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("SELECT page_name, file FROM pages_content WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res) {

        if ($res['file']) {
            $path = "../admin/uploads/{$res['page_name']}/{$res['file']}";
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $del = $conn->prepare("DELETE FROM pages_content WHERE id=?");
        $del->bind_param("i", $id);
        $del->execute();
    }

    header("Location: dashboard.php?page=" . $res['page_name']);
    exit();
}
?>