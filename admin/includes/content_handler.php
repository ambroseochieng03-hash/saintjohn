<?php

function compressVideo($inputPath, $outputPath) {

    // Escape shell arguments for security
    $inputPath = escapeshellarg($inputPath);
    $outputPath = escapeshellarg($outputPath);

    // Compression:
    // - libx264 = H.264 codec
    // - crf 28 = good compression balance
    // - preset fast = faster processing
    // - aac = compatible audio
    $command = "ffmpeg -i $inputPath -vcodec libx264 -preset fast -crf 28 -pix_fmt yuv420p -movflags +faststart -acodec aac -b:a 128k $outputPath -y 2>&1";
    $output = shell_exec($command);
    file_put_contents(__DIR__ . '/ffmpeg_log.txt', $output);
}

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

            // IMAGE FILES
            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {

                $file_type = 'image';
                $file_name = $safe;

            }

            // VIDEO FILES
            elseif (in_array($ext, ['mp4','mov','avi','mkv','webm'])) {

                $compressedName = "compressed_" . pathinfo($safe, PATHINFO_FILENAME) . ".mp4";
                $compressedPath = $dir . $compressedName;

                compressVideo($destination, $compressedPath);

                if (file_exists($compressedPath) && filesize($compressedPath) > 1000) {
                    unlink($destination);
                    $file_name = $compressedName;
                } else {
                    $file_name = $safe;
                }

                $file_type = 'video';
            }

            // PDF
            elseif ($ext === 'pdf') {
                $file_type = 'pdf';
                $file_name = $safe;
            }

            // DOC
            elseif (in_array($ext, ['doc','docx','odt'])) {
                $file_type = 'doc';
                $file_name = $safe;
            }

            // FALLBACK OR OTHER FILE TYPES
            else {
                $file_type = 'file';
                $file_name = $safe;
            }
        }

        // $file_name = $safe;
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


// DELETE
if (isset($_GET['delete_id'])) {

    $id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("SELECT page_name, file FROM pages_content WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res) {
        if ($res['file']) {
            unlink("../admin/uploads/{$res['page_name']}/{$res['file']}");
        }

        $del = $conn->prepare("DELETE FROM pages_content WHERE id=?");
        $del->bind_param("i", $id);
        $del->execute();
    }

    header("Location: dashboard.php?page=" . $res['page_name']);
    exit();
}
?>