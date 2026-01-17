<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['admin_email'])) {
    exit('Unauthorized');
}

$query = $_POST['query'] ?? '';

$sql = "SELECT id, full_name, email, phone, created_at FROM users WHERE is_blocked = 1";
if (!empty($query)) {
    $sql .= " AND (full_name LIKE :query OR email LIKE :query)";
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
if (!empty($query)) {
    $stmt->execute(['query' => '%' . $query . '%']);
} else {
    $stmt->execute();
}
$blocked_users = $stmt->fetchAll();

if (count($blocked_users) === 0) {
    echo '<tr><td colspan="5" style="text-align: center;">✅ No matching blocked users.</td></tr>';
    exit;
}

foreach ($blocked_users as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user['full_name']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= htmlspecialchars($user['phone']) ?></td>
        <td><?= htmlspecialchars($user['created_at']) ?></td>
        <td>
            <form method="POST" action="admin_blocked_users.php">
                <input type="hidden" name="unblock_id" value="<?= $user['id'] ?>">
                <button type="submit">✅ Unblock</button>
            </form>
        </td>
    </tr>
<?php endforeach;
