<?php
require 'db_connect.php';

$keyword = $_POST['keyword'] ?? '';
$keyword = trim($keyword);

$query = "
    SELECT u.full_name, u.email, ac.user_id, ac.card_number, ac.cvv, ac.expiry_date, ac.pin, ac.is_blocked, ac.created_at
    FROM atm_cards ac
    JOIN users u ON ac.user_id = u.id
";

$params = [];

if ($keyword !== '') {
    $query .= " WHERE u.email LIKE ? OR ac.card_number LIKE ?";
    $params = ["%$keyword%", "%$keyword%"];
}

$query .= " ORDER BY ac.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$cards = $stmt->fetchAll();

if (!$cards) {
    echo "<p>No cards found.</p>";
    exit;
}
?>

<table border="1" cellpadding="5">
    <tr>
        <th>User</th>
        <th>Email</th>
        <th>Card Number</th>
        <th>CVV</th>
        <th>Expiry</th>
        <th>PIN</th>
        <th>Status</th>
        <th>Issued On</th>
        <th>ATM Transaction History</th>
    </tr>
    <?php foreach ($cards as $card): ?>
    <tr>
        <td><?= htmlspecialchars($card['full_name']) ?></td>
        <td><?= htmlspecialchars($card['email']) ?></td>
        <td><?= $card['card_number'] ?></td>
        <td><?= $card['cvv'] ?></td>
        <td><?= $card['expiry_date'] ?></td>
        <td><?= $card['pin'] ?></td>
        <td><?= $card['is_blocked'] ? '❌ Blocked' : '✅ Active' ?></td>
        <td><?= $card['created_at'] ?></td>
        <td>
            <a href="admin_atm_user_history.php?user_id=<?= $card['user_id'] ?>">🔍 View</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
