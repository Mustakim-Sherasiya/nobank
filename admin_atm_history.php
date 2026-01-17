<?php
require 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_email'])) {
    die("Access denied.");
}

if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    die("Invalid user.");
}

$user_id = intval($_GET['user_id']);

// Get user info
$stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
    
}
?> <a href="request_atm_button.php" class="back-link">⬅ Go Back</a>
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? AND description LIKE '%ATM%' ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$atmTxns = $stmt->fetchAll();
?>

<h2>💳 ATM Transactions for <?= htmlspecialchars($user['full_name']) ?></h2>

<?php if (!$atmTxns): ?>
    <p>No ATM transactions found.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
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

<br>
<a href="admin_all_active_atm_cards.php">⬅️ Back to All Cards</a>
