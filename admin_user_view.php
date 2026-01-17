<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die("Access denied.");
}

if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    die("No user ID.");
}

$user_id = intval($_GET['user_id']);
$section = $_GET['section'] ?? 'details';
$success = '';
$errors = [];

// Get user basic info
$stmt = $pdo->prepare("
    SELECT u.*, a.balance 
    FROM users u 
    JOIN accounts a ON u.id = a.user_id 
    WHERE u.id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
}

// Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_user'])) {
        $stmt = $pdo->prepare("UPDATE users SET full_name=?, email=?, phone=?, address=? WHERE id=?");
        $stmt->execute([
            $_POST['full_name'], $_POST['email'], $_POST['phone'], $_POST['address'], $user_id
        ]);             
        $stmt = $pdo->prepare("UPDATE accounts SET balance=? WHERE user_id=?");
        $stmt->execute([$_POST['balance'], $user_id]);
        $success = "✅ User updated.";
    }

if (isset($_POST['reverse_transaction_id'])) {
    $tid = intval($_POST['reverse_transaction_id']);

    // Get the transaction to reverse
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$tid, $user_id]);
    $txn = $stmt->fetch();

    if ($txn && !$txn['reversed'] && !$txn['is_reversal']) {
        // Mark this transaction as reversed
        $pdo->prepare("UPDATE transactions SET reversed = 1 WHERE id = ?")->execute([$tid]);

        // Reverse type
        $reverse_type = $txn['type'] === 'credit' ? 'debit' : 'credit';
        $desc = "Reversal of Txn #$tid";

        // Create reversal transaction for this user
        $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description, is_reversal) VALUES (?, ?, ?, ?, 1)")
            ->execute([$user_id, $reverse_type, $txn['amount'], $desc]);

        // Update this user's balance
        $sign = ($reverse_type === 'credit') ? '+' : '-';
        $pdo->exec("UPDATE accounts SET balance = balance $sign {$txn['amount']} WHERE user_id = $user_id");

        // If this is a payment to another user, reverse the receiver side
        if ($txn['type'] === 'debit' && str_starts_with($txn['description'], 'Payment to ')) {
            $receiver_email = trim(str_replace('Payment to ', '', $txn['description']));
            $receiverStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $receiverStmt->execute([$receiver_email]);
            $receiver = $receiverStmt->fetch();

            if ($receiver) {
                $receiver_id = $receiver['id'];

                // Find the matching credit txn in receiver account
                $matchStmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? AND description = ? AND amount = ? AND type = 'credit' AND reversed = 0 AND is_reversal = 0 ORDER BY created_at ASC LIMIT 1");
                $matchStmt->execute([$receiver_id, "Payment from " . $user['email'], $txn['amount']]);
                $matched_txn = $matchStmt->fetch();

                if ($matched_txn) {
                    // Mark receiver transaction as reversed
                    $pdo->prepare("UPDATE transactions SET reversed = 1 WHERE id = ?")->execute([$matched_txn['id']]);

                    // Add reversal in receiver account
                    $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description, is_reversal) VALUES (?, ?, ?, ?, 1)")
                        ->execute([$receiver_id, 'debit', $matched_txn['amount'], "Reversal of Txn #{$matched_txn['id']}"]);

                    // Deduct money from receiver
                    $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE user_id = ?")
                        ->execute([$matched_txn['amount'], $receiver_id]);
                }
            }
        }

        $success = "✅ Transaction #$tid reversed.";
    } else {
        $success = "⚠️ This transaction can't be reversed.";
    }
}




    if (isset($_POST['delete_user'])) {
        $pdo->prepare("DELETE FROM transactions WHERE user_id=?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM loans WHERE user_id=?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM contact_messages WHERE user_id=?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM accounts WHERE user_id=?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$user_id]);
        echo "<p>User deleted.</p>";
        echo "<script>setTimeout(() => { location.href='admin_user_details.php'; }, 1000);</script>";
        exit;
    }
}
require_once 'send_transaction_email.php'; // ✅ Add only once at top of file if not already

// ✅ Fetch email + name for notifications
$stmt = $pdo->prepare("SELECT full_name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$notify_user = $stmt->fetch();
$user_email = $notify_user['email'];
$user_name = $notify_user['full_name'];

// 🚫 Block Card
if (isset($_POST['block_card'])) {
    $pdo->prepare("UPDATE atm_cards SET is_blocked = 1 WHERE user_id = ?")->execute([$user_id]);
    $success = "✅ ATM card has been blocked.";

    // ✉️ Send block email
    send_transaction_email(
        $user_email,
        "🚫 ATM Card Blocked",
        "Dear $user_name,<br><br>Your ATM card has been blocked by the admin. Please contact support if this was unexpected.<br><br>– No Bank"
    );
}

// ✅ Unblock Card
if (isset($_POST['unblock_card'])) {
    $pdo->prepare("UPDATE atm_cards SET is_blocked = 0, failed_attempts = 0 WHERE user_id = ?")->execute([$user_id]);
    $success = "✅ ATM card has been unblocked.";

    // ✉️ Send unblock email
    send_transaction_email(
        $user_email,
        "✅ ATM Card Unblocked",
        "Dear $user_name,<br><br>Your ATM card has been unblocked by the admin. You may now use it again.<br><br>– No Bank"
    );
}

if (isset($_POST['delete_card'])) {
    $pdo->prepare("DELETE FROM atm_cards WHERE user_id = ?")->execute([$user_id]);
    $success = "🗑️ ATM card deleted.";

    // Re-fetch card after deletion to avoid displaying old info
    $stmt = $pdo->prepare("SELECT * FROM atm_cards WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $card = $stmt->fetch();
}



?>
<?php include 'admin_navbar.php';
?>
<!-- Navigation buttons -->
<h2>Manage User: <?= htmlspecialchars($user['full_name']) ?></h2>
<!-- Navigation buttons -->
<p style="white-space: nowrap;">
    <a href="admin_user_details.php">🏠 Home</a> |-| 
    <a href="?user_id=<?= $user_id ?>&section=details">User Details</a> |
    <a href="?user_id=<?= $user_id ?>&section=transactions">Transactions</a> |
    <a href="?user_id=<?= $user_id ?>&section=loans">Loans</a> |
    <a href="?user_id=<?= $user_id ?>&section=messages">Contact Messages</a> |
    <a href="?user_id=<?= $user_id ?>&section=atm">ATM Card</a> |

    |---|---|
    <a href="?user_id=<?= $user_id ?>&section=delete" onclick="return confirm('Delete this user?');">🗑️ Delete User</a>
    |---|---|

    <?php if ($user['is_blocked']): ?>
        <a href="#" onclick="event.preventDefault(); document.getElementById('unblockForm').submit();" style="color: green;">✅ Unblock User</a>
        <form id="unblockForm" method="post" action="unblock_user.php" style="display: inline;">
            <input type="hidden" name="user_id" value="<?= $user_id ?>">
        </form>
    <?php else: ?>
        <a href="#" onclick="event.preventDefault(); document.getElementById('blockForm').submit();" style="color: red;">⛔ Block User</a>
        <form id="blockForm" method="post" action="block_user.php" style="display: inline;">
            <input type="hidden" name="user_id" value="<?= $user_id ?>">
        </form>
    <?php endif; ?>
</p>



 

<?php if ($success) echo "<p>$success</p>"; ?>

<?php if ($section === 'details'): ?>
    <h3>User Info</h3>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>"><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>"><br><br>

        <label>Address:</label><br>
        <textarea name="address"><?= htmlspecialchars($user['address']) ?></textarea><br><br>

        <label>Balance:</label><br>
        <input type="number" step="0.01" name="balance" value="<?= $user['balance'] ?>"><br><br>

        <h3>User Account Status:</h3>



        <button type="submit" name="update_user">Update User</button>
    </form>

<?php elseif ($section === 'transactions'): ?>
    <h3>Transactions</h3>
    
        <form method="GET" style="margin-bottom: 15px;">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">
        <input type="hidden" name="section" value="atm_history">
        <button type="submit">💳 View ATM History</button>
    </form>

    <?php
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$txns = $stmt->fetchAll();
?>

   

    <?php if (!$txns): ?>
        <p>No transactions.</p>
    <?php else: ?>
        
        <table border="1" cellpadding="5">
            <tr><th>ID</th><th>Type</th><th>Amount</th><th>Description</th><th>Date</th><th>Reverse</th></tr>
            <?php foreach ($txns as $t): ?>
                <tr>
                    <td><?= $t['id'] ?></td>
                    <td><?= $t['type'] ?></td>
                    <td>₹<?= $t['amount'] ?></td>
                    <td>
    <?php
    $desc = htmlspecialchars($t['description']);
    if (str_contains($desc, 'ATM')) {
        echo "<span style='color: darkblue; font-weight: bold;'>🧾 $desc</span>";
    } else {
        echo $desc;
    }
    ?>
</td>

                    <td><?= $t['created_at'] ?></td>
                   <td>
    <?php if ($t['is_reversal']): ?>
        <em>Reversal Entry</em>
    <?php elseif ($t['reversed']): ?>
        <em>Reversed</em>
    <?php else: ?>
        <form method="POST">
            <input type="hidden" name="reverse_transaction_id" value="<?= $t['id'] ?>">
            <button type="submit">Reverse</button>
        </form>
    <?php endif; ?>
</td>

                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

<?php elseif ($section === 'loans'): ?>
    <h3>Loan Applications</h3>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM loans WHERE user_id=? ORDER BY created_at ASC");
    $stmt->execute([$user_id]);
    $loans = $stmt->fetchAll();
    ?>
    <?php if (!$loans): ?>
        <p>No loan records.</p>
    <?php else: ?>
        <table border="1" cellpadding="5">
            <tr><th>Amount</th><th>Purpose</th><th>Status</th><th>Date</th></tr>
            <?php foreach ($loans as $l): ?>
                <tr>
                    <td>₹<?= $l['amount'] ?></td>
                    <td><?= htmlspecialchars($l['purpose']) ?></td>
                    <td><?= $l['status'] ?></td>
                    <td><?= $l['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

<?php elseif ($section === 'messages'): ?>
    <h3>Contact Messages</h3>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE user_id=? ORDER BY created_at ASC");
    $stmt->execute([$user_id]);
    $messages = $stmt->fetchAll();
    ?>
    <?php if (!$messages): ?>
        <p>No messages.</p>
    <?php else: ?>
        <table border="1" cellpadding="5">
            <tr><th>Subject</th><th>Message</th><th>Date</th></tr>
            <?php foreach ($messages as $m): ?>
                <tr>
                    <td><?= htmlspecialchars($m['subject']) ?></td>
                    <td><?= htmlspecialchars($m['message']) ?></td>
                    <td><?= $m['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

<?php elseif ($section === 'atm'): ?>
    <h3>ATM Card Info</h3>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM atm_cards WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $card = $stmt->fetch();
    ?>

    <?php if (!$card): ?>
        <p>❌ No ATM card has been issued to this user.</p>
    <?php else: ?>
        <table border="1" cellpadding="5">
            <tr><th>Card Number</th><th>CVV</th><th>Expiry</th><th>PIN</th><th>Status</th><th>Issued On</th></tr>
            <tr>
                <td><?= $card['card_number'] ?></td>
                <td><?= $card['cvv'] ?></td>
                <td><?= $card['expiry_date'] ?></td>
                <td><?= $card['pin'] ?></td>
                <td><?= $card['is_blocked'] ? '❌ Blocked' : '✅ Active' ?></td>
                <td><?= $card['created_at'] ?></td>
            </tr>
        </table>

        <form method="post" style="margin-top: 10px;">
            <?php if (!$card['is_blocked']): ?>
                <button type="submit" name="block_card">🚫 Block Card</button>
            <?php else: ?>
                <button type="submit" name="unblock_card">✅ Unblock Card</button>
            <?php endif; ?>
            <button type="submit" name="delete_card" onclick="return confirm('Delete this ATM card?');">🗑️ Delete Card</button>
        </form>
    <?php endif; ?>

<?php elseif ($section === 'atm_history'): ?>
    <h3>💳 ATM Transaction History</h3>
    <!-- 🔙 Back Button -->
    <form method="get" style="margin-top: 20px;">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">
        <input type="hidden" name="section" value="transactions">
        <button type="submit">⬅️ Back to Transactions</button>
    </form>

    <?php
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? AND description LIKE '%ATM%' ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $atmTxns = $stmt->fetchAll();
    ?>

    <?php if (!$atmTxns): ?>
        <p>No ATM transactions found.</p>
    <?php else: ?>
        <table border="1" cellpadding="5">
            <tr>
                <th>ID</th><th>Type</th><th>Amount</th><th>Description</th><th>Date</th>
            </tr>
            <?php foreach ($atmTxns as $t): ?>
                <tr>
                    <td><?= $t['id'] ?></td>
                    <td><?= $t['type'] ?></td>
                    <td>₹<?= $t['amount'] ?></td>
                    <td style="color:blue;">💳 <?= htmlspecialchars($t['description']) ?></td>
                    <td><?= $t['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    
<?php endif; ?>


<!-- This closes the main ATM section -->
<?php if ($section === 'delete'): ?>
   <form method="POST">
       <p>Are you sure you want to delete this user?</p>
       <button type="submit" name="delete_user">Yes, Delete User</button>
   </form>
<?php endif; ?>


