 <?php

session_start();

include '../includes/db.php';


if (!isset($_SESSION['admin_email'])) {

header("Location: index.php");

exit();

}


$page = strtolower($_GET['page'] ?? 'dashboard');



/*==================

CHAT MODERATION

==================*/


if ($page === 'chat') {


$stmt = $conn->prepare("

SELECT * FROM chat_messages

ORDER BY created_at DESC

LIMIT 200

");

$stmt->execute();

$chat = $stmt->get_result();

}


if (isset($_GET['delete_chat'])) {


$id = intval($_GET['delete_chat']);


$stmt = $conn->prepare("

UPDATE chat_messages

SET status='deleted'

WHERE id=?

");

$stmt->bind_param("i", $id);

$stmt->execute();


header("Location: dashboard.php?page=chat");

exit();

}


if (isset($_GET['hide_chat'])) {


$id = intval($_GET['hide_chat']);


$stmt = $conn->prepare("

UPDATE chat_messages

SET status='hidden'

WHERE id=?

");

$stmt->bind_param("i", $id);

$stmt->execute();


header("Location: dashboard.php?page=chat");

exit();

}


if (isset($_GET['flag_chat'])) {


$id = intval($_GET['flag_chat']);


$stmt = $conn->prepare("

UPDATE chat_messages

SET is_flagged=1

WHERE id=?

");

$stmt->bind_param("i", $id);

$stmt->execute();


header("Location: dashboard.php?page=chat");

exit();

}


/*==================

CHATBOT RESPONSES

==================*/


if (isset($_POST['add_bot_response'])) {


$keyword = strtolower(trim($_POST['keyword']));

$response = trim($_POST['response']);


$stmt = $conn->prepare("

INSERT INTO chatbot_responses (keyword, response)

VALUES (?, ?)

");

$stmt->bind_param("ss", $keyword, $response);

$stmt->execute();


header("Location: dashboard.php?page=chat");

exit();

}


/* =========================

FETCH CHATBOT RESPONSE

========================= */

$stmt = $conn->prepare("

SELECT response

FROM chatbot_responses

WHERE ? LIKE CONCAT('%', keyword, '%')

ORDER BY priority DESC

LIMIT 1

");

$stmt->bind_param("s", $message);

$stmt->execute();

$res = $stmt->get_result()->fetch_assoc();


if ($res) {

$response = $res['response'];

} else {

$response = "Sorry, I didn’t understand that. Try asking about Mass, Youth, or Confession.";

}


/* =========================

ADD CONTENT

========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_content'])) {


$page_name = strtolower(trim($_POST['page_name']));

$title = trim($_POST['title'] ?? '');

$description = trim($_POST['description'] ?? '');

$status = $_POST['status'] ?? 'NONE';

$caption = trim($_POST['caption'] ?? '');

$file_name = null;

$file_type = 'text';


// Validation: At least one content source

if (empty($title) && empty($description) && empty($_FILES['file']['name'])) {

die("You must provide text, image, or file.");

}


/* FILE HANDLING */

if (!empty($_FILES['file']['name'])) {


$upload_dir = "uploads/{$page_name}/";


if (!is_dir($upload_dir)) {

mkdir($upload_dir, 0777, true);

}


$original = basename($_FILES['file']['name']);

$ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));


$safe_name = preg_replace("/[^a-zA-Z0-9._-]/", "_", $original);

$file_name = time() . "_" . $safe_name;


if (move_uploaded_file($_FILES['file']['tmp_name'], $upload_dir . $file_name)) {


if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {

$file_type = 'image';

} elseif ($ext === 'pdf') {

$file_type = 'pdf';

} elseif (in_array($ext, ['doc', 'docx', 'odt'])) {

$file_type = 'doc';

} else {

$file_type = 'file';

}


} else {

$error = "File upload failed. Please try again.";

}

}


// Default title if image only

if (empty($title) && $file_type === 'image') {

$title = 'Image Upload';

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


/* =========================

DELETE CONTENT

========================= */

if (isset($_GET['delete_id'])) {


$id = intval($_GET['delete_id']);


$stmt = $conn->prepare("SELECT page_name, file FROM pages_content WHERE id=?");

$stmt->bind_param("i", $id);

$stmt->execute();

$res = $stmt->get_result()->fetch_assoc();


if ($res) {


if (!empty($res['file'])) {

$path = "uploads/{$res['page_name']}/" . $res['file'];

if (file_exists($path)) {

unlink($path);

}

}


$del = $conn->prepare("DELETE FROM pages_content WHERE id=?");

$del->bind_param("i", $id);

$del->execute();

}


header("Location: dashboard.php?page=" . ($res['page_name'] ?? 'dashboard'));

exit();

}


/* =========================

FETCH CONTENT

========================= */

$stmt = $conn->prepare("

SELECT * FROM pages_content

WHERE page_name=?

ORDER BY created_at DESC

");

$stmt->bind_param("s", $page);

$stmt->execute();

$page_contents = $stmt->get_result();

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard - St John Church</title>


<style>


</style>

</head>

<body>


<header>

<div class="header-left">

<img src="../assets/images/logo.jpeg" alt="Logo">

<h2>St. John Admin Panel</h2>

</div>

<div>Welcome, <?php echo $_SESSION['admin_name']; ?></div>

</header>


<div class="container">


<div class="sidebar">

<a href="dashboard.php?page=dashboard">Dashboard</a>

<a href="index.php?page=index">Home<a>

<a href="dashboard.php?page=chat">Chatbot 💬</a>

<a href="dashboard.php?page=announcements">Announcements</a>

<a href="dashboard.php?page=youth">Youth</a>

<a href="dashboard.php?page=choir">Choir</a>

<a href="dashboard.php?page=projects">Projects</a>

<a href="dashboard.php?page=pmc">PMC</a>

<a href="dashboard.php?page=education">Education</a>

<a href="dashboard.php?page=outstations">Outstations</a>

<a href="dashboard.php?page=about">About</a>

<a href="dashboard.php?page=contact">Contact</a>

<a href="dashboard.php?page=profile">Profile</a>

<form method="POST" action="logout.php">

<button class="logout" type="submit">Logout</button>

</form>

</div>


<div class="main">


<!-- New Stuffs -->


<?php if($page === 'dashboard'): ?>


<div class="card">

<h2>🤖 Add Chatbot Response</h2>


<form method="POST">


<input type="text" name="keyword" placeholder="Keyword (e.g mass, youth)" required>


<textarea name="response" placeholder="Bot response..." required></textarea>


<button type="submit" name="add_bot_response">Save Response</button>


</form>

</div>


<?php

$stmt = $conn->prepare("

SELECT * FROM chatbot_responses

ORDER BY created_at DESC

");

$stmt->execute();

$responses = $stmt->get_result();

?>


<div class="card">

<h2>🧠 Saved Chatbot Responses</h2>


<?php while($bot = $responses->fetch_assoc()): ?>


<div class="chat-response-box">


<p><b>Keyword:</b> <?= htmlspecialchars($bot['keyword']) ?></p>


<p><b>Response:</b><br>

<?= nl2br(htmlspecialchars($bot['response'])) ?>

</p>


<small><?= $bot['created_at'] ?></small>


<br><br>


<a href="dashboard.php?page=chat&delete_response=<?= $bot['id'] ?>"

onclick="return confirm('Delete this chatbot response?')">

🗑 Delete

</a>


</div>


<hr>


<?php endwhile; ?>


</div>


<div class="card home-panel">



<h2>🏠 Home Page Control Center</h2>

<p>Manage everything displayed on the landing page.</p>


<div class="home-grid">


<a href="dashboard.php?page=home_hero" class="home-box">

🎞 Background Slider

<small>Home images rotation</small>

</a>


<a href="dashboard.php?page=home_videos" class="home-box">

🎥 Videos (Auto Play)

<small>Max 30 recommended</small>

</a>


<a href="dashboard.php?page=home_links" class="home-box">

🔗 Links / Posts

<small>Facebook / WhatsApp posts</small>

</a>


<a href="dashboard.php?page=home_alerts" class="home-box urgent">

🚨 Emergency Alerts

<small>Sticky warnings</small>

</a>


<a href="dashboard.php?page=mass" class="home-box">

⛪ Mass Schedule

</a>


<a href="dashboard.php?page=sacraments" class="home-box">

✝ Sacraments

</a>


</div>


</div>


<?php endif; ?>


<?php if($page === 'chat'): ?>

<div class="card">

<h2>💬 Chat Moderation Panel</h2>

<p>Manage chatbot conversations</p>

</div>


<?php while($row = $chat->fetch_assoc()): ?>


<div class="card">


<p><b>Session:</b> <?= htmlspecialchars($row['session_id']) ?></p>


<p>

<b><?= ucfirst($row['sender_type']) ?>:</b>

<?= htmlspecialchars($row['message']) ?>

</p>


<small><?= $row['created_at'] ?></small>


<br><br>


<?php if($row['status'] !== 'deleted'): ?>


<a href="dashboard.php?page=chat&delete_chat=<?= $row['id'] ?>"

onclick="return confirm('Delete this message?')">

🗑 Delete

</a>


&nbsp;


<a href="dashboard.php?page=chat&hide_chat=<?= $row['id'] ?>">

🙈 Hide

</a>


&nbsp;


<a href="dashboard.php?page=chat&flag_chat=<?= $row['id'] ?>">

🚩 Flag

</a>


<?php else: ?>

<i>Deleted</i>

<?php endif; ?>


</div>


<?php endwhile; ?>

<?php endif; ?>


<?php if($page === 'dashboard'): ?>

<div class="card">

<h1>Welcome Admin 😎</h1>

<p>Manage your church website dynamically.</p>

</div>


<?php else: ?>


<!-- ADD CONTENT -->

<div class="card">

<h2>Add Content to <?php echo ucfirst($page); ?></h2>


<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="page_name" value="<?php echo htmlspecialchars($page); ?>">


<input type="text" name="title" placeholder="Title (Optional for image-only)">


<textarea name="description" rows="4" placeholder="Description (Optional)"></textarea>


<input type="text" name="caption" placeholder="Image Caption (Optional)">


<input type="file" name="file" accept="image/*,video/mp4,video/webm,.pdf,.doc,.docx">


<select name="status">

<option value="NONE">None</option>

<option value="NEW">NEW</option>

<option value="URGENT">URGENT</option>

</select>


<button type="submit" name="add_content">Upload Content</button>

</form>

</div>


<!-- CONTENT LIST -->

<?php while($row = $page_contents->fetch_assoc()): ?>

<div class="card">

<h3>

<?php echo htmlspecialchars($row['title']); ?>


<?php if($row['status'] === 'NEW'): ?>

<span class="badge new">NEW</span>

<?php elseif($row['status'] === 'URGENT'): ?>

<span class="badge urgent">URGENT</span>

<?php endif; ?>

</h3>


<?php if(!empty($row['description'])): ?>

<p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>

<?php endif; ?>


<?php if($row['file_type'] === 'image' && !empty($row['file'])): ?>

<img class="preview" src="uploads/<?php echo $row['page_name']; ?>/<?php echo htmlspecialchars($row['file']); ?>">

<?php elseif(!empty($row['file'])): ?>

<p>

<a href="uploads/<?php echo $row['page_name']; ?>/<?php echo htmlspecialchars($row['file']); ?>" target="_blank">

📄 Open File

</a>

</p>

<?php endif; ?>


<?php if(!empty($row['caption'])): ?>

<small><?php echo htmlspecialchars($row['caption']); ?></small>

<?php endif; ?>


<br><br>


<a href="dashboard.php?page=<?php echo urlencode($page); ?>&delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this content?');">

Delete

</a>

</div>

<?php endwhile; ?>


<?php endif; ?>


</div>

</div>


</body>

</html> 