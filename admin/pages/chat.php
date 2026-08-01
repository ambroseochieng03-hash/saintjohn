<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/chatbot_handler.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/* =========================
   ADD RESPONSE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_bot_response'])) {

    $keyword  = trim($_POST['keyword']);
    $response = trim($_POST['response']);

    if (!empty($keyword) && !empty($response)) {

        $stmt = $conn->prepare("
            INSERT INTO chatbot_responses (keyword, response, created_at)
            VALUES (?, ?, NOW())
        ");
        $stmt->bind_param("ss", $keyword, $response);
        $stmt->execute();
    }
}

/* =========================
   UPDATE RESPONSE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_bot_response'])) {

    $id       = (int) $_POST['id'];
    $keyword  = trim($_POST['keyword']);
    $response = trim($_POST['response']);

    if (!empty($keyword) && !empty($response)) {

        $stmt = $conn->prepare("
            UPDATE chatbot_responses
            SET keyword = ?, response = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ssi", $keyword, $response, $id);
        $stmt->execute();

        header("Location: dashboard.php?page=chat");
        exit;
    }
}

/* =========================
   DELETE RESPONSE
========================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("
        DELETE FROM chatbot_responses WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php?page=chat");
    exit;
}

/* =========================
   EDIT MODE FETCH
========================= */
$editMode = false;
$editData = null;

if (isset($_GET['edit'])) {

    $editMode = true;
    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare("
        SELECT * FROM chatbot_responses WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editData = $stmt->get_result()->fetch_assoc();
}

/* =========================
   FETCH ALL
========================= */
$stmt = $conn->prepare("
    SELECT id, keyword, response, created_at
    FROM chatbot_responses
    ORDER BY created_at DESC
    LIMIT 200
");
$stmt->execute();
$responses = $stmt->get_result();
?>

<!-- =========================
   STYLES (LOCAL ONLY)
========================= -->
<style>
.card {
    background:#fff;
    padding:18px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    margin-bottom:18px;
}

input, textarea {
    width:100%;
    padding:10px;
    margin:6px 0;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:14px;
}

textarea {
    min-height:90px;
    resize:vertical;
}

button {
    background:#5D0011;
    color:#fff;
    border:none;
    padding:10px;
    width:100%;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

button:hover {
    background:#800000;
}

.grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:15px;
}

.chat-card {
    background:#fff;
    padding:15px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    transition:0.2s ease;
}

.chat-card:hover {
    transform:translateY(-3px);
}

.keyword {
    font-weight:bold;
    color:#5D0011;
    margin-bottom:6px;
}

.response {
    font-size:14px;
    color:#333;
    margin-bottom:10px;
    line-height:1.4;
}

.meta {
    font-size:12px;
    color:#777;
}

.actions {
    display:flex;
    gap:8px;
    margin-top:10px;
}

.btn-edit {
    flex:1;
    text-align:center;
    padding:6px;
    border-radius:6px;
    background:#D4AF37;
    color:#fff;
    text-decoration:none;
    font-size:12px;
}

.btn-delete {
    flex:1;
    text-align:center;
    padding:6px;
    border-radius:6px;
    background:#c00000;
    color:#fff;
    text-decoration:none;
    font-size:12px;
}
</style>

<!-- =========================
   ADD / EDIT FORM
========================= -->
<div class="card">

    <h2>🤖 Chatbot Manager</h2>

    <form method="POST">

        <?php if($editMode): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
        <?php endif; ?>

        <input type="text"
               name="keyword"
               placeholder="Keyword"
               value="<?= $editMode ? htmlspecialchars($editData['keyword']) : '' ?>"
               required>

        <textarea name="response"
                  placeholder="Response"
                  required><?= $editMode ? htmlspecialchars($editData['response']) : '' ?></textarea>

        <?php if($editMode): ?>
            <button type="submit" name="update_bot_response">
                ✏ Update Response
            </button>
        <?php else: ?>
            <button type="submit" name="add_bot_response">
                ➕ Save Response
            </button>
        <?php endif; ?>

    </form>
</div>

<!-- =========================
   LIST RESPONSES
========================= -->
<div class="grid">

    <?php while($bot = $responses->fetch_assoc()): ?>

        <div class="chat-card">

            <div class="keyword">
                🧠 <?= htmlspecialchars($bot['keyword']) ?>
            </div>

            <div class="response">
                <?= nl2br(htmlspecialchars($bot['response'])) ?>
            </div>

            <div class="meta">
                <?= $bot['created_at'] ?>
            </div>

            <div class="actions">

                <a class="btn-edit"
                   href="?page=chat&edit=<?= $bot['id'] ?>">
                    Edit
                </a>

                <a class="btn-delete"
                   href="?page=chat&delete=<?= $bot['id'] ?>"
                   onclick="return confirm('Delete this response?')">
                    Delete
                </a>

            </div>

        </div>

    <?php endwhile; ?>

</div>