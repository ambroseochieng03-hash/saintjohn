<style>
.action-row{
    display:flex;
    gap:8px;
    margin-top:10px;
    flex-wrap:wrap;
}

.btn{
    padding:6px 10px;
    border-radius:6px;
    font-size:13px;
    text-decoration:none;
    display:inline-block;
    border:none;
    cursor:pointer;
}

.btn-edit{
    background:#D4AF37;
    color:white;
}

.btn-badge{
    background:#5D0011;
    color:white;
}

.btn-delete{
    background:#c00000;
    color:white;
}

.btn:hover{
    opacity:0.85;
}

/* modal */
.modal{
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.modal-content{
    background:#fff;
    padding:20px;
    width:90%;
    max-width:500px;
    border-radius:12px;
}

.modal-content input,
.modal-content textarea,
.modal-content select{
    width:100%;
    margin:6px 0;
    padding:10px;
    border:1px solid #ddd;
    border-radius:8px;
}

.modal-close{
    float:right;
    cursor:pointer;
    font-weight:bold;
}

.badge {
    display: inline-block;
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 20px;
    margin-left: 8px;
    color: white;
    vertical-align: middle;
}

/* badge types */
.badge-new {
    background: #2ecc71;
    animation: blink 1s infinite;
}

.badge-urgent {
    background: #c00000;
    animation: blink 1.5s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.6; }
    100% { opacity: 1; }
}

.document-link{
    display:inline-block;
    padding:10px 14px;
    background:#f4f4f4;
    border-radius:8px;
    text-decoration:none;
    color:#5D0011;
    font-weight:bold;
    margin-top:10px;
}

.document-link:hover{
    background:#ececec;
}
</style>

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

    <h3>
        <?= htmlspecialchars($row['title']) ?>

        <?php if (!empty($row['status']) && $row['status'] !== 'NONE'): ?>
            <span class="badge badge-<?= strtolower($row['status']) ?>">
                <?= $row['status'] ?>
            </span>
        <?php endif; ?>
    </h3>

    <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>

    <?php if($row['file_type'] === 'image' && !empty($row['file'])): ?>

    <img class="preview" 
         src="uploads/<?= $row['page_name'] ?>/<?= htmlspecialchars($row['file']) ?>">

    <?php elseif(!empty($row['file'])): ?>

        <a href="../uploads/<?= $row['page_name'] ?>/<?= htmlspecialchars($row['file']) ?>"
        target="_blank"
        class="document-link">

        📄 <?= !empty($row['caption'])
                ? htmlspecialchars($row['caption'])
                : htmlspecialchars($row['title']) ?>

        </a>

    <?php endif; ?>

    <br><br>

    <div class="action-row">

        <button class="btn btn-edit"
            onclick="openEditModal(
                <?= $row['id'] ?>,
                `<?= htmlspecialchars($row['title'], ENT_QUOTES) ?>`,
                `<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>`,
                `<?= htmlspecialchars($row['caption'], ENT_QUOTES) ?>`,
                `<?= $row['status'] ?>`
            )">
            ✏ Edit
        </button>

        <a class="btn btn-badge"
        href="?page=<?= urlencode($page) ?>&toggle_badge=<?= $row['id'] ?>">
            🚫 Badge
        </a>

        <a class="btn btn-delete"
        onclick="return confirm('Delete this item?')"
        href="?page=<?= $page ?>&delete_id=<?= $row['id'] ?>">
            🗑 Delete
        </a>

    </div>

</div>

<?php endwhile; ?>

<div id="editModal" class="modal">

    <div class="modal-content">

        <span class="modal-close" onclick="closeEditModal()">✖</span>

        <h3>Edit Content</h3>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="update_content" value="1">
            <input type="hidden" name="id" id="edit_id">

            <input type="text" name="title" id="edit_title">
            <textarea name="description" id="edit_description"></textarea>
            <input type="text" name="caption" id="edit_caption">

            <select name="status" id="edit_status">
                <option value="NONE">NONE</option>
                <option value="NEW">NEW</option>
                <option value="URGENT">URGENT</option>
            </select>

            <input type="file" name="file">

            <button type="submit">Update</button>

        </form>

    </div>

</div>

<script>

function openEditModal(id, title, description, caption, status){

    document.getElementById('edit_id').value = id;
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_caption').value = caption;
    document.getElementById('edit_status').value = status;

    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal(){
    document.getElementById('editModal').style.display = 'none';
}

</script>