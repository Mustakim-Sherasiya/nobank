<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

include 'user_navbar.php';

$user_email = $_SESSION['user_email'];
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$user_email]);
$user = $stmt->fetch();
if (!$user) die("<div class='error-message'>User not found.</div>");
$user_id = $user['id'];

$success = '';
$error = '';

// Handle new message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subject'], $_POST['message'])) {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($subject === '' || $message === '') {
        $error = "Please fill in both subject and message.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (user_id, subject, message) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $subject, $message]);
        $success = "Message sent successfully!";
    }
}

// Handle reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'], $_POST['msg_id'])) {
    $msg_id = intval($_POST['msg_id']);
    $reply_msg = trim($_POST['reply_message']);

    // Check if chat is open
    $check = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ? AND user_id = ? AND is_chat_closed = 0 AND permanently_closed = 0");
    $check->execute([$msg_id, $user_id]);
    if ($check->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (user_id, subject, message) SELECT user_id, subject, ? FROM contact_messages WHERE id = ?");
        $stmt->execute([$reply_msg, $msg_id]);
        $success = "Reply sent!";
    } else {
        $error = "Chat is closed. You cannot reply.";
    }
}

// Get all threads grouped by subject
// Get latest message per subject for this user
$stmt = $pdo->prepare("
    SELECT cm1.*
    FROM contact_messages cm1
    INNER JOIN (
        SELECT subject, MAX(created_at) AS latest
        FROM contact_messages
        WHERE user_id = ?
        GROUP BY subject
    ) cm2 ON cm1.subject = cm2.subject AND cm1.created_at = cm2.latest
    WHERE cm1.user_id = ?
    ORDER BY cm1.created_at DESC
");
$stmt->execute([$user_id, $user_id]);
$threads = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Admin | No Bank</title>
    <style>
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        h2 {
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        h3 {
            color: #ffffff;
            margin: 1.5rem 0 1rem;
            font-size: 1.4rem;
        }
        
        h4 {
            color: #4cc9f0;
            margin: 0.5rem 0;
        }
        
        .error-message {
            color: #f05454;
            background-color: rgba(240, 84, 84, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        .success-message {
            color: #4cc9f0;
            background-color: rgba(76, 201, 240, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        form {
            margin-bottom: 2rem;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #b8b8b8;
        }
        
        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            background-color: #0f3460;
            border: 1px solid #2d4059;
            border-radius: 8px;
            color: #ffffff;
            margin-bottom: 1rem;
            max-width: 600px;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        button {
            background-color: #4cc9f0;
            color: #16213e;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #3aa8d8;
        }
        
        .thread {
            background-color: #16213e;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #0f3460;
        }
        
        .thread-closed {
            opacity: 0.7;
            border-color: #f05454;
        }
        
        hr {
            border: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, #0f3460, transparent);
            margin: 2rem 0;
        }
        
        #historyModal {
            display: none;
            position: fixed;
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            background: #16213e;
            border: 1px solid #0f3460;
            padding: 2rem;
            z-index: 9999;
            width: 80%;
            max-width: 700px;
            box-shadow: 0 0 30px rgba(0,0,0,0.5);
            border-radius: 10px;
            max-height: 80vh;
            overflow: hidden;
        }
        
        #chatHistoryBox {
            max-height: 60vh;
            overflow-y: auto;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background-color: #0f3460;
            border-radius: 8px;
        }
        
        .chat-message {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #2d4059;
        }
        
        .chat-message:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📨 Contact Admin</h2>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <h3>🆕 Start New Chat</h3>
        <form method="POST">
            <label>Subject:</label>
            <input type="text" name="subject" required>

            <label>Message:</label>
            <textarea name="message" required></textarea>

            <button type="submit">Send Message</button>
        </form>

        <hr>

        <h3>📚 Previous Chats</h3>
        <?php if (!$threads): ?>
            <p>No previous messages found.</p>
        <?php else: ?>
            <?php foreach ($threads as $thread): ?>
                <div class="thread <?= ($thread['is_chat_closed'] || $thread['permanently_closed']) ? 'thread-closed' : '' ?>">
                    <h4>📝 <?= htmlspecialchars($thread['subject']) ?></h4>

                    <!-- Show History Button -->
                    <button onclick="openHistoryModal(<?= $thread['id'] ?>, '<?= htmlspecialchars($thread['subject']) ?>')">📜 Previous History</button>

                    <?php if (!$thread['is_chat_closed'] && !$thread['permanently_closed']): ?>
                        <form method="POST" style="margin-top:1.5rem;">
                            <input type="hidden" name="msg_id" value="<?= $thread['id'] ?>">
                            <textarea name="reply_message" rows="3" placeholder="Type your message..." style="width:100%;"></textarea>
                            <button type="submit">Reply</button>
                        </form>
                    <?php else: ?>
                        <p style="color:#f05454; margin-top:1rem;"><em>❌ Chat closed by admin. You cannot reply.</em></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- History Modal -->
    <div id="historyModal">
        <h3>📜 History: <span id="modalSubject"></span></h3>
        <div id="chatHistoryBox"></div>
        <button onclick="document.getElementById('historyModal').style.display='none'">❌ Close</button>
    </div>

    <script>
    function openHistoryModal(id, subject) {
        document.getElementById('modalSubject').textContent = subject;
        document.getElementById('historyModal').style.display = 'block';

        fetch('user_reply_history.php?id=' + encodeURIComponent(id))
        .then(response => response.text())
        .then(data => {
            document.getElementById('chatHistoryBox').innerHTML = data;
        });
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('historyModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
    </script>
</body>
</html>