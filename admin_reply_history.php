<?php
require 'db_connect.php';

if (!isset($_GET['id'])) {
    echo 'No message ID provided.';
    exit();
}

$msg_id = intval($_GET['id']);

// Fetch the original message and user_id + subject
$stmt = $pdo->prepare("SELECT cm.subject, cm.user_id, u.full_name FROM contact_messages cm JOIN users u ON cm.user_id = u.id WHERE cm.id = ?");
$stmt->execute([$msg_id]);
$message = $stmt->fetch();

if (!$message) {
    echo 'Message not found.';
    exit();
}

$user_id = $message['user_id'];
$subject = $message['subject'];
$user_name = htmlspecialchars($message['full_name']);

// Fetch all messages for same user + subject (full thread)
$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE user_id = ? AND subject = ? ORDER BY created_at ASC");
$stmt->execute([$user_id, $subject]);
$messages = $stmt->fetchAll();

foreach ($messages as $msg) {
    echo "<div style='margin-bottom: 10px;'>";
    if ($msg['reply']) {
        echo "<strong>🟢 Admin:</strong><br>" . nl2br(htmlspecialchars($msg['reply'])) . "<br>";
        echo "<small><em>Replied at: {$msg['replied_at']}</em></small>";
    } else {
        echo "<strong>🧑 {$user_name}:</strong><br>" . nl2br(htmlspecialchars($msg['message'])) . "<br>";
        echo "<small><em>Sent at: {$msg['created_at']}</em></small>";
    }
    echo "</div>";
}
?>
