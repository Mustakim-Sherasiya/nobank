<?php
ob_start(); // Add this line at the top
session_start();

// Admin auth check
if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}

require 'db_connect.php';
?>
<h2> Manage Account Recovery </h2>

<?php require 'admin_navbar.php'; ?>


<?php
$searchPhone = $_GET['search'] ?? '';

// Handle mark as resolved (delete)
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $pdo->prepare("DELETE FROM account_recovery_requests WHERE id = ?")->execute([$delete_id]);
    header("Location: admin_account_recovery.php");
    exit;
}

// Fetch data
if ($searchPhone !== '') {
    $stmt = $pdo->prepare("SELECT * FROM account_recovery_requests WHERE phone LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$searchPhone%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM account_recovery_requests ORDER BY created_at DESC");
}

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Account Recovery Requests</title>
    <style>
        body { font-family: Arial; background-color: #f9f9f9; }
        h2 { text-align: center; margin: 30px 0; }
        .search-box { text-align: center; margin-bottom: 20px; }
        input[type="text"] {
            padding: 10px; width: 250px;
            border-radius: 6px; border: 1px solid #ccc;
        }
        button, .delete-btn {
            background-color: #dc3545; color: white;
            padding: 6px 12px; border: none;
            border-radius: 4px; cursor: pointer;
            text-decoration: none;
        }
        button:hover, .delete-btn:hover {
            background-color: #c82333;
        }
        table {
            border-collapse: collapse; width: 95%; margin: 0 auto;
        }
        th, td {
            padding: 12px; border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #007bff; color: white;
        }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>🛠️ Account Recovery Requests</h2>

<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search by phone number..." value="<?= htmlspecialchars($searchPhone) ?>">
        <button type="submit">Search</button>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Note</th>
        <th>Submitted On</th>
        <th>Action</th>
    </tr>
    <?php if (count($requests) > 0): ?>
        <?php foreach ($requests as $req): ?>
        <tr>
            <td><?= htmlspecialchars($req['id']) ?></td>
            <td><?= htmlspecialchars($req['full_name']) ?></td>
            <td><?= htmlspecialchars($req['phone']) ?></td>
            <td><?= htmlspecialchars($req['email'] ?? '—') ?></td>
            <td><?= nl2br(htmlspecialchars($req['note'])) ?></td>
            <td><?= htmlspecialchars($req['created_at']) ?></td>
            <td>
                <a href="?delete_id=<?= $req['id'] ?>" class="delete-btn" onclick="return confirm('Mark this request as resolved?')">✅ Resolved</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7" style="text-align:center;">No recovery requests found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
