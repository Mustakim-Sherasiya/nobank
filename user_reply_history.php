<?php
require 'db_connect.php';
session_start();

if (!isset($_GET['id']) || !isset($_SESSION['user_email'])) {
    echo 'Invalid request.';
    exit();
}

$user_email = $_SESSION['user_email'];
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$user_email]);
$user = $stmt->fetch();
if (!$user) exit();

$user_id = $user['id'];
$msg_id = intval($_GET['id']);

// Get subject from selected message
$stmt = $pdo->prepare("SELECT subject FROM contact_messages WHERE id = ? AND user_id = ?");
$stmt->execute([$msg_id, $user_id]);
$row = $stmt->fetch();
if (!$row) exit();

$subject = $row['subject'];

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE user_id = ? AND subject = ? ORDER BY created_at ASC");
$stmt->execute([$user_id, $subject]);
$messages = $stmt->fetchAll();

foreach ($messages as $msg) {
    echo "<div style='margin-bottom:10px;'>";
    if ($msg['reply']) {
        echo "<strong>🟢 Admin:</strong><br>" . nl2br(htmlspecialchars($msg['reply'])) . "<br>";
        echo "<small><em>Replied at: {$msg['replied_at']}</em></small>";
    } else {
        echo "<strong>🧑 You:</strong><br>" . nl2br(htmlspecialchars($msg['message'])) . "<br>";
        echo "<small><em>Sent at: {$msg['created_at']}</em></small>";
    }
    echo "</div>";
}
