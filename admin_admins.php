<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die("Access denied.");
}

$master_email = 'no.bank.no.rules@gmail.com';
$logged_in_email = $_SESSION['admin_email'];

// Fetch all admins
$stmt = $pdo->query("SELECT id, email FROM admins ORDER BY id ASC");

$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Admin Accounts - No Bank</h2>

<?php if ($logged_in_email === $master_email): ?>
    <p><a href="add_admin.php">➕ Add New Admin</a></p>
<?php endif; ?>
<?php 
include 'admin_navbar.php';
?>
<hr>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    <?php foreach ($admins as $admin): ?>
        <tr>
            <td><?= htmlspecialchars($admin['id']) ?></td>
            <td><?= htmlspecialchars($admin['email']) ?></td>
            <td>
                <?php if ($admin['email'] === $master_email): ?>
                    Master
                <?php elseif ($logged_in_email === $master_email): ?>
                    <form method="POST" action="delete_admin.php" style="display:inline;">
                        <input type="hidden" name="admin_id" value="<?= $admin['id'] ?>">
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this admin?')">Delete</button>
                    </form>
                <?php else: ?>
                    Admin
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
