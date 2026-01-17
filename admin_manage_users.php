<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['is_admin'])) {
    die("Access denied.");
}

$stmt = $pdo->query("
    SELECT u.id, u.full_name, u.email, u.phone, u.address, u.created_at, a.account_number, a.balance
    FROM users u
    JOIN accounts a ON u.id = a.user_id
    ORDER BY u.created_at DESC
");
$users = $stmt->fetchAll();
?>

<h2>Manage Users</h2>
<table border="1" cellpadding="6">
    <tr>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Account No.</th>
        <th>Balance</th>
        <th>Registered</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= htmlspecialchars($u['full_name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['phone']) ?></td>
        <td><?= $u['account_number'] ?></td>
        <td>₹<?= number_format($u['balance'], 2) ?></td>
        <td><?= $u['created_at'] ?></td>
        <td>
            <a href="admin_user_details.php?user_id=<?= $u['id'] ?>">Details</a> |
            <form method="POST" action="delete_user.php" style="display:inline;" onsubmit="return confirm('Delete this user?');">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
