<div class="card">
    <h2>Add Content (<?= ucfirst($page) ?>)</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="page_name" value="<?= htmlspecialchars($page) ?>">

        <input type="text" name="title" placeholder="Title">
        <textarea name="description" placeholder="Description"></textarea>
        <input type="text" name="caption" placeholder="Caption">

        <input type="file" name="file" accept="image/*,video/*,.pdf,.doc,.docx">

        <select name="status">
            <option value="NONE">NONE</option>
            <option value="NEW">NEW</option>
            <option value="URGENT">URGENT</option>
        </select>

        <button type="submit" name="add_content">Upload</button>

        <div id="preview"></div>

    </form>
</div>

<?php
$stmt = $conn->prepare("
SELECT * FROM pages_content
WHERE page_name=?
ORDER BY created_at DESC
");

$stmt->bind_param("s", $page);
$stmt->execute();
$page_contents = $stmt->get_result();
?>

<?php while($row = $page_contents->fetch_assoc()): ?>

<div class="card">

    <h3><?= htmlspecialchars($row['title']) ?></h3>

    <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>

    <?php if($row['file_type'] === 'image' && !empty($row['file'])): ?>

    <img class="preview" 
         src="../uploads/<?= $row['page_name'] ?>/<?= htmlspecialchars($row['file']) ?>">

    <?php elseif($row['file_type'] === 'video' && !empty($row['file'])): ?>

        <video controls width="100%">
            <source src="uploads/<?php echo $row['page_name']; ?>/<?php echo htmlspecialchars($row['file']); ?>" type="video/mp4">
            Your browser does not support video.
        </video>

    <?php elseif(!empty($row['file'])): ?>

        <a href="../admin/uploads/<?= $row['page_name'] ?>/<?= htmlspecialchars($row['file']) ?>" target="_blank">
            📄 Open File
        </a>

    <?php endif; ?>

    <br><br>

    <a href="?page=<?= $page ?>&delete_id=<?= $row['id'] ?>">Delete</a>

</div>

<?php endwhile; ?>