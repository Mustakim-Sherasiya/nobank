<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<h2>Users Messages - No Bank</h2>
<?php include 'admin_navbar.php'; ?>

<?php
if (isset($_POST['mark_done_id'])) {
    $msg_id = intval($_POST['mark_done_id']);

    // Get user_id and subject for the clicked message
    $stmt = $pdo->prepare("SELECT user_id, subject FROM contact_messages WHERE id = ?");
    $stmt->execute([$msg_id]);
    $row = $stmt->fetch();

    if ($row) {
        // Update all messages in that thread
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'done', is_chat_closed = 1 WHERE user_id = ? AND subject = ?");
        $stmt->execute([$row['user_id'], $row['subject']]);
    }

    exit();
}

if (isset($_POST['mark_done_permanent_id'])) {
    $msg_id = intval($_POST['mark_done_permanent_id']);

    $stmt = $pdo->prepare("SELECT user_id, subject FROM contact_messages WHERE id = ?");
    $stmt->execute([$msg_id]);
    $row = $stmt->fetch();

    if ($row) {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'done', is_chat_closed = 1, permanently_closed = 1 WHERE user_id = ? AND subject = ?");
        $stmt->execute([$row['user_id'], $row['subject']]);
    }

    exit();
}

if (isset($_POST['mark_pending_id'])) {
    $msg_id = intval($_POST['mark_pending_id']);

    $stmt = $pdo->prepare("SELECT user_id, subject FROM contact_messages WHERE id = ?");
    $stmt->execute([$msg_id]);
    $row = $stmt->fetch();

    if ($row) {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'pending', is_chat_closed = 0 WHERE user_id = ? AND subject = ? AND permanently_closed = 0");
        $stmt->execute([$row['user_id'], $row['subject']]);
    }

    exit();
}

if (isset($_POST['reply_id'], $_POST['reply_text'])) {
    $msg_id = intval($_POST['reply_id']);
    $reply = trim($_POST['reply_text']);

    // Get user_id and subject to update latest row in the thread
    $stmt = $pdo->prepare("SELECT user_id, subject FROM contact_messages WHERE id = ?");
    $stmt->execute([$msg_id]);
    $row = $stmt->fetch();

    if ($row) {
        // Update the latest message in the thread with the reply
        $stmt = $pdo->prepare("
            UPDATE contact_messages 
            SET reply = ?, replied_at = NOW() 
            WHERE user_id = ? AND subject = ? 
            ORDER BY created_at DESC 
            LIMIT 1
        ");
        $stmt->execute([$reply, $row['user_id'], $row['subject']]);
    }

    exit();
}

if (isset($_POST['toggle_chat_id'], $_POST['new_status'])) {
    $msg_id = intval($_POST['toggle_chat_id']);
    $new_status = intval($_POST['new_status']);

    // Get user_id and subject for group toggle
    $stmt = $pdo->prepare("SELECT user_id, subject FROM contact_messages WHERE id = ?");
    $stmt->execute([$msg_id]);
    $row = $stmt->fetch();

    if ($row) {
        $stmt = $pdo->prepare("UPDATE contact_messages SET is_chat_closed = ? WHERE user_id = ? AND subject = ? AND permanently_closed = 0");
        $stmt->execute([$new_status, $row['user_id'], $row['subject']]);
    }

    exit();
}


$status_filter = $_GET['filter'] ?? 'all';
$where_clause = ($status_filter === 'pending') ? "WHERE cm.status = 'pending'" : '';

// GROUP BY user_id + subject to prevent duplicate threads
$stmt = $pdo->query("SELECT cm.*, u.full_name, u.email
    FROM contact_messages cm
    JOIN users u ON cm.user_id = u.id
    $where_clause
    GROUP BY cm.user_id, cm.subject
    ORDER BY MAX(cm.created_at) DESC");
$messages = $stmt->fetchAll();

?>

<h2>📨 User Contact Messages</h2>
<p>|---| <a href="?filter=all">Show All</a> |---|---| <a href="?filter=pending">Show Pending Only</a> |---|---| <a href="admin_user_chat_list.php">💬 User Chat Directory</a>|---|---|<a href="admin_user_chat_history.php">💬 View All Chat Histories</a>
<br><br>

<?php if (!$messages): ?>
    <p>No messages found.</p>
<?php else: ?>
    <table border="1" cellpadding="6" width="100%">
        <tr>
            <th>User</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($messages as $msg): ?>
        <tr style="background-color: <?= $msg['status'] === 'done' ? '#d4edda' : '#fff3cd' ?>;">
            <td><?= htmlspecialchars($msg['full_name']) ?></td>
            <td><?= htmlspecialchars($msg['email']) ?></td>
            <td><?= htmlspecialchars($msg['subject']) ?></td>
            <td><?= htmlspecialchars($msg['message']) ?></td>
            <td><?= $msg['created_at'] ?></td>
            <td>
                <?= $msg['status'] === 'done' ? '✅ Done' : '⏳ Remaining' ?>
                <?php if ($msg['status'] !== 'done' && !$msg['is_chat_closed']): ?>
                    <br><button class="reply-btn" data-id="<?= $msg['id'] ?>" data-message="<?= htmlspecialchars($msg['message']) ?>" data-user="<?= htmlspecialchars($msg['full_name']) ?>">💬 Reply</button>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($msg['status'] !== 'done'): ?>
                    <button class="mark-done-btn" data-id="<?= $msg['id'] ?>" style="background:green; color:white;">✅ Mark as Done</button>
                    <button class="mark-done-permanent-btn" data-id="<?= $msg['id'] ?>" style="background:red; color:white;">❌ Mark as Done (Permanent)</button>
                <?php elseif (!$msg['permanently_closed']): ?>
                    <button class="mark-pending-btn" data-id="<?= $msg['id'] ?>">🔄 Mark as Remaining</button>
                <?php else: ?>
                    <em>Chat Permanently Closed</em>
                <?php endif; ?>

                <?php if (!$msg['permanently_closed']): ?>
                <form class="chat-toggle-form" method="post" style="margin-top:5px;">
                    <input type="hidden" name="toggle_chat_id" value="<?= $msg['id'] ?>">
                    <input type="hidden" name="new_status" value="<?= $msg['is_chat_closed'] ? 0 : 1 ?>">
                    <button type="submit" class="toggle-chat-btn" style="background-color:<?= $msg['is_chat_closed'] ? '#28a745' : '#dc3545' ?>; color:white;">
                        <?= $msg['is_chat_closed'] ? '🟢 Start Chat' : '🔴 End Chat' ?>
                    </button>
                </form>
                <?php endif; ?>

                <?php if ($msg['reply']): ?>
                    <div style="margin-top:5px; padding:5px; border:1px solid green; background:#eaffea;">
                        <strong>Reply:</strong> <?= nl2br(htmlspecialchars($msg['reply'])) ?><br>
                        <small>Sent on: <?= $msg['replied_at'] ?></small>
                    </div>
                <?php elseif ($msg['is_chat_closed']): ?>
                    <div style="color:red; margin-top:5px;">❌ Chat Closed</div>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<div id="replyModal" style="display:none; position:fixed; top:10%; left:35%; background:#fff; border:2px solid #333; padding:20px; z-index:9999; width:450px; box-shadow:0px 0px 20px rgba(0,0,0,0.3); border-radius:8px;">
    <h3>Chat with: <span id="modalUser"></span></h3>
    <div style="max-height:300px; overflow-y:auto; margin-bottom:15px; border:1px solid #ccc; padding:10px; background:#f9f9f9;" id="chatHistory"></div>
    <form id="replyForm">
        <input type="hidden" name="reply_id" id="replyId">
        <textarea name="reply_text" id="replyText" rows="3" style="width:100%;" placeholder="Type your reply..."></textarea><br><br>
        <button type="submit">Send Reply</button>
        <button type="button" onclick="document.getElementById('replyModal').style.display='none'">Cancel</button>
    </form>
</div>

<script>
document.querySelectorAll('.mark-done-btn').forEach(button => {
    button.addEventListener('click', function () {
        const id = this.dataset.id;
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'mark_done_id=' + encodeURIComponent(id)
        }).then(() => window.location.reload());
    });
});

document.querySelectorAll('.mark-done-permanent-btn').forEach(button => {
    button.addEventListener('click', function () {
        if (!confirm("Are you sure? After this you cannot undo chat or reply.")) return;
        const id = this.dataset.id;
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'mark_done_permanent_id=' + encodeURIComponent(id)
        }).then(() => window.location.reload());
    });
});

document.querySelectorAll('.mark-pending-btn').forEach(button => {
    button.addEventListener('click', function () {
        const id = this.dataset.id;
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'mark_pending_id=' + encodeURIComponent(id)
        }).then(() => window.location.reload());
    });
});

document.querySelectorAll('.reply-btn').forEach(button => {
    button.addEventListener('click', function () {
        const id = this.dataset.id;
        const user = this.dataset.user;

        document.getElementById('replyModal').style.display = 'block';
        document.getElementById('replyId').value = id;
        document.getElementById('modalUser').textContent = user;

        fetch('admin_reply_history.php?id=' + encodeURIComponent(id))
        .then(response => response.text())
        .then(data => {
            document.getElementById('chatHistory').innerHTML = data;
        });
    });
});

document.getElementById('replyForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('', {
        method: 'POST',
        body: new URLSearchParams(formData)
    }).then(() => window.location.reload());
});
</script>
