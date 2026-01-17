<?php
require 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}

include 'admin_navbar.php';

// Fetch all ATM requests with user info
$stmt = $pdo->query("
    SELECT ar.*, u.full_name, u.email 
    FROM atm_requests ar
    JOIN users u ON ar.user_id = u.id
    ORDER BY ar.created_at DESC
");
$requests = $stmt->fetchAll();
?>

<h2>📜 All ATM Request History</h2>
<a href="admin_atm_requests.php"> Go Back </a><br><br>


<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>User</th>
            <th>Email</th>
            <th>Status</th>
            <th>Requested On</th>
            <th>Approved/Rejected On</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($requests as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= ucfirst($row['status']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td><?= $row['updated_at'] ?? '—' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
