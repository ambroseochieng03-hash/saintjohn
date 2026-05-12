<?php

if (isset($_POST['add_bot_response'])) {

    $keyword = strtolower(trim($_POST['keyword']));
    $response = trim($_POST['response']);

    $stmt = $conn->prepare("
        INSERT INTO chatbot_responses (keyword, response)
        VALUES (?, ?)
    ");

    $stmt->bind_param("ss", $keyword, $response);
    $stmt->execute();

    header("Location: dashboard.php?page=dashboard");
    exit();
}
?>