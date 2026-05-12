<div class="card">
    <h2>Welcome Admin 😎</h2>
    <p>Manage your church system from here.</p>
</div>

<div class="card">
    <h2>🤖 Add Chatbot Response</h2>

    <form method="POST">
        <input type="text" name="keyword" placeholder="Keyword" required>
        <textarea name="response" placeholder="Response" required></textarea>
        <button type="submit" name="add_bot_response">Save</button>
    </form>
</div>

<div class="card home-panel">
    <h2>🏠 Home Page Control Center</h2>

    <div class="home-grid">

        <a class="home-box" href="?page=home_hero">🎞 Slider</a>
        <a class="home-box" href="?page=home_videos">🎥 Videos</a>
        <a class="home-box" href="?page=home_links">🔗 Links</a>
        <a class="home-box urgent" href="?page=home_alerts">🚨 Alerts</a>
        <a class="home-box" href="?page=mass">⛪ Mass</a>
        <a class="home-box" href="?page=sacraments">✝ Sacraments</a>

    </div>
</div>

<?php
// chatbot responses list
$stmt = $conn->prepare("SELECT * FROM chatbot_responses ORDER BY created_at DESC");
$stmt->execute();
$responses = $stmt->get_result();
?>

<div class="card">
    <h2>🧠 Chatbot Responses</h2>

    <?php while($bot = $responses->fetch_assoc()): ?>
        <div class="chat-box">
            <b><?= htmlspecialchars($bot['keyword']) ?></b><br>
            <?= nl2br(htmlspecialchars($bot['response'])) ?>
            <br><br>
            <small><?= $bot['created_at'] ?></small>
        </div>
    <?php endwhile; ?>
</div>