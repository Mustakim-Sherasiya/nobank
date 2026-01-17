<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die("Access denied.");
}

include 'admin_navbar.php';
?>

<h2>💳 All ATM Transactions (Global)</h2>
<a href="admin_atm_requests.php"> Go Back </a><br><br>
<?php

$stmt = $pdo->prepare("
    SELECT t.*, u.full_name, u.email 
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    WHERE t.description LIKE '%ATM%'
    ORDER BY t.created_at DESC
");
$stmt->execute();
$atmTxns = $stmt->fetchAll();
?>

<?php if (!$atmTxns): ?>
    <p>No ATM transactions found.</p>
<?php else: ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>User</th><th>Email</th><th>Type</th><th>Amount</th><th>Description</th><th>Date</th>
        </tr>
        <?php foreach ($atmTxns as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['full_name']) ?></td>
                <td><?= htmlspecialchars($t['email']) ?></td>
                <td><?= $t['type'] ?></td>
                <td>₹<?= $t['amount'] ?></td>
                <td style="color:blue;">💳 <?= htmlspecialchars($t['description']) ?></td>
                <td><?= $t['created_at'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
