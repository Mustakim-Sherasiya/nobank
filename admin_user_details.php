<?php
// admin_user_details.php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die("Access denied. Admins only.");
}
?>
<h2>Manage Users</h2>
<?php
include 'admin_navbar.php';?>
<br>
<?php

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {
    $delete_id = intval($_POST['delete_user_id']);

    // Delete related data
    $pdo->prepare("DELETE FROM transactions WHERE user_id=?")->execute([$delete_id]);
    $pdo->prepare("DELETE FROM loans WHERE user_id=?")->execute([$delete_id]);
    $pdo->prepare("DELETE FROM contact_messages WHERE user_id=?")->execute([$delete_id]);
    $pdo->prepare("DELETE FROM accounts WHERE user_id=?")->execute([$delete_id]);
    $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$delete_id]);

    echo "<p style='color: green;'>✅ User ID $delete_id deleted successfully.</p>";
}

$search = trim($_GET['search'] ?? '');

// Fetch users (filtered if search is used)
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT id, full_name, email, phone, address, created_at FROM users 
    WHERE email LIKE ? OR full_name LIKE ? OR phone LIKE ? ORDER BY created_at ASC");
$stmt->execute(["%$search%", "%$search%", "%$search%"]);

} else {
    $stmt = $pdo->query("SELECT id, full_name, email, phone, address, created_at FROM users ORDER BY created_at ASC");
}

$users = $stmt->fetchAll();
?>



<input type="text" id="searchBox" placeholder="Search by email..." onkeyup="searchUsers()"> 

<div id="userTable"><br><br>
    <?php if (count($users) === 0): ?>
        <p>No users found.</p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Joined On</th>
                <th>Action</th> 
                <th>Delete</th>
            </tr>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['full_name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['phone']) ?></td>
                    <td><?= htmlspecialchars($user['address']) ?></td>
                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                    <td><a href="admin_user_view.php?user_id=<?= $user['id'] ?>">View Details</a></td>
                    <td>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                            <input type="hidden" name="delete_user_id" value="<?= $user['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

<script>
function searchUsers() {
    const query = document.getElementById('searchBox').value;

    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'admin_user_details.php?search=' + encodeURIComponent(query), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(xhr.responseText, 'text/html');
            const newTable = doc.getElementById('userTable');
            document.getElementById('userTable').innerHTML = newTable.innerHTML;
        }
    };
    xhr.send();
}
</script>
