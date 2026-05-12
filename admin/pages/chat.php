<div class="card">
    <h2>💬 Chat Moderation Panel</h2>
</div>

<?php
$stmt = $conn->prepare("
SELECT * FROM chat_messages
ORDER BY created_at DESC
LIMIT 200
");
$stmt->execute();
$chat = $stmt->get_result();
?>

<?php while($row = $chat->fetch_assoc()): ?>

<div class="card chat-box">

    <p><b><?= ucfirst($row['sender_type']) ?>:</b> 
        <?= htmlspecialchars($row['message']) ?>
    </p>

    <small><?= $row['created_at'] ?></small>

    <br><br>

    <?php if($row['status'] !== 'deleted'): ?>
        <a href="?page=chat&delete_chat=<?= $row['id'] ?>">🗑 Delete</a>
        <a href="?page=chat&hide_chat=<?= $row['id'] ?>">🙈 Hide</a>
        <a href="?page=chat&flag_chat=<?= $row['id'] ?>">🚩 Flag</a>
    <?php else: ?>
        <i>Deleted</i>
    <?php endif; ?>

</div>

<?php endwhile; ?>