<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}

$user_id = intval($_GET['user_id'] ?? 0);

// Fetch user email
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("❌ User not found.");
}

include 'admin_navbar.php';
?>

<h2>💬 Message Threads of <?= htmlspecialchars($user['email']) ?></h2>

<p><a href="admin_user_chat_list.php">⬅ Back to User Chat Directory</a></p>

<table border="1" cellpadding="6" width="100%">
    <thead>
        <tr>
            <th>Subject</th>
            <th>Last Message</th>
            <th>Last Updated</th>
            <th>View</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $pdo->prepare("
            SELECT subject, MAX(created_at) AS last_updated, MAX(message) AS last_message
            FROM contact_messages
            WHERE user_id = ?
            GROUP BY subject
            ORDER BY last_updated DESC
        ");
        $stmt->execute([$user_id]);

        while ($row = $stmt->fetch()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['last_message']) ?></td>
            <td><?= $row['last_updated'] ?></td>
            <td>
                <a href="admin_chat_thread.php?user_id=<?= $user_id ?>&subject=<?= urlencode($row['subject']) ?>">📂 View</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
