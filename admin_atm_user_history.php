<?php
require 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_email'])) {
    die("Access denied. Please login as admin.");
}

if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    die("Invalid user ID.");
}

$user_id = intval($_GET['user_id']);

// Get user info
$stmt = $pdo->prepare("SELECT full_name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
}

include 'admin_navbar.php';
?>

<h2>💳 ATM Transaction History for <?= htmlspecialchars($user['full_name']) ?> (<?= $user['email'] ?>)</h2>
<a href="admin_all_active_atm_cards.php">🔙 Back to All ATM Cards Holder</a><br><br>

<?php
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? AND description LIKE '%ATM%' ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$atmTxns = $stmt->fetchAll();
?>

<?php if (!$atmTxns): ?>
    <p>No ATM transactions found for this user.</p>
<?php else: ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Description</th>
            <th>Date</th>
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
