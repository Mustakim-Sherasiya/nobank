<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['admin_email'])) {
    header("Location: login.php");
    exit();
}
?>
<h2>All User Transactions - No Bank</h2>
<?php 
include 'admin_navbar.php';

// Fetch all transactions with user info
$stmt = $pdo->query("
    SELECT transactions.*, users.full_name, users.email
    FROM transactions
    JOIN users ON transactions.user_id = users.id
    ORDER BY transactions.created_at DESC
");
$transactions = $stmt->fetchAll();
?>



<?php if (count($transactions) === 0): ?>
    <p>No transactions available.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>User</th>
            <th>Email</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Description</th>
            <th>Date</th>
        </tr>
        <?php foreach ($transactions as $tx): ?>
            <tr>
                <td><?php echo htmlspecialchars($tx['full_name']); ?></td>
                <td><?php echo htmlspecialchars($tx['email']); ?></td>
                <td><?php echo htmlspecialchars($tx['type']); ?></td>
                <td>₹<?php echo number_format($tx['amount'], 2); ?></td>
                <td><?php echo htmlspecialchars($tx['description']); ?></td>
                <td><?php echo $tx['created_at']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
