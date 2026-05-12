<?php
session_start();
include '../includes/db.php';

header('Content-Type: application/json');

$session_id = session_id();
$message = trim($_POST['message'] ?? '');

if ($message === '') {
    echo json_encode([
        "reply" => "Please type a message."
    ]);
    exit;
}

/* =========================
   SAVE USER MESSAGE
========================= */
$stmt = $conn->prepare("
    INSERT INTO chat_messages (session_id, sender_type, message)
    VALUES (?, 'user', ?)
");
$stmt->bind_param("ss", $session_id, $message);
$stmt->execute();

/* =========================
   SMART DB RESPONSE (ADMIN CONTROLLED)
========================= */
$reply = null;

$stmt = $conn->prepare("
    SELECT response
    FROM chatbot_responses
    WHERE LOWER(?) LIKE CONCAT('%', keyword, '%')
    ORDER BY priority DESC
    LIMIT 1
");
$stmt->bind_param("s", $message);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if ($row) {
    $reply = $row['response'];
} else {
    $reply = "🙏 Sorry, I didn’t understand that. Try asking about Mass, Youth, Confession or Announcements.";
}

/* =========================
   SAVE BOT RESPONSE
========================= */
$stmt = $conn->prepare("
    INSERT INTO chat_messages (session_id, sender_type, message)
    VALUES (?, 'bot', ?)
");
$stmt->bind_param("ss", $session_id, $reply);
$stmt->execute();

/* =========================
   RETURN RESPONSE
========================= */
echo json_encode([
    "reply" => $reply
]);