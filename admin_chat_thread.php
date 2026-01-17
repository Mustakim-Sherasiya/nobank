<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}

$user_id = $_GET['user_id'] ?? 0;
$subject = $_GET['subject'] ?? '';

$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
}
?>

<?php include 'admin_navbar.php'; ?>
<p><a href="admin_user_chat_history.php">⬅  Go Back  </a></p>
<h2>💬 Chat History with <?= htmlspecialchars($user['email']) ?></h2>
<p><strong>Subject:</strong> <?= htmlspecialchars($subject) ?></p>

<div style="background:#f5f5f5; padding:20px; border:1px solid #ccc; max-width:700px;">
    <?php
    $stmt = $pdo->prepare("
        SELECT * FROM contact_messages
        WHERE user_id = ? AND subject = ?
        ORDER BY created_at ASC
    ");
    $stmt->execute([$user_id, $subject]);
    $messages = $stmt->fetchAll();

    foreach ($messages as $msg):
    ?>
    <div style="margin-bottom:15px; padding:10px; background:white; border-left:4px solid #007bff;">
        <strong>📩 User:</strong> <?= nl2br(htmlspecialchars($msg['message'])) ?><br>
        <small><em>Sent at: <?= $msg['sent_at'] ?></em></small>
    </div>
    <?php if ($msg['reply']): ?>
    <div style="margin-bottom:15px; padding:10px; background:#eaffea; border-left:4px solid green;">
        <strong>🛡️ Admin Reply:</strong> <?= nl2br(htmlspecialchars($msg['reply'])) ?><br>
        <small><em>Replied at: <?= $msg['replied_at'] ?></em></small>
    </div>
    <?php endif; ?>
    <?php endforeach; ?>
</div>
