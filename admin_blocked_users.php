<?php
session_start();
require_once 'db_connect.php';

// Redirect if admin not logged in
if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle unblock action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unblock_id'])) {
    $stmt = $pdo->prepare("UPDATE users SET is_blocked = 0 WHERE id = ?");
    $stmt->execute([$_POST['unblock_id']]);
    header("Location: admin_blocked_users.php");
    exit();
}

// Fetch all blocked users
$stmt = $pdo->query("SELECT id, full_name, email, phone, created_at FROM users WHERE is_blocked = 1 ORDER BY created_at DESC");
$blocked_users = $stmt->fetchAll();
?>
<h2>Manage Blocked Users </h2>
<?php

// Include navbar (after headers)
include 'admin_navbar.php';
?>

<!DOCTYPE html>
<html>
<head>
    
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .search-container {
            margin-bottom: 20px;
        }
        .search-container input {
            padding: 8px 12px;
            width: 300px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #4cc9f0;
            color: #fff;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        form {
            display: inline;
        }
        button {
            padding: 6px 12px;
            background-color: #28a745;
            color: white;
            border: none;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        .no-users {
            margin-top: 20px;
            font-style: italic;
        }
        .manage-link {
            font-size: 16px;
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div style="display: flex; align-items: center; gap: 30px; margin-bottom: 20px;">
        <h2 style="margin: 0;">🔒 Blocked Users</h2>
        <a href="admin_user_details.php" class="manage-link">👤 Manage It From Here</a>
    </div>

    <div class="search-container">
        <input type="text" id="search" placeholder="🔍 Search by name or email...">
    </div>

    <table>
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Blocked On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="results">
            <?php foreach ($blocked_users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['full_name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['phone']) ?></td>
                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="unblock_id" value="<?= $user['id'] ?>">
                            <button type="submit">✅ Unblock</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if (count($blocked_users) === 0): ?>
        <p class="no-users">✅ No blocked users currently.</p>
    <?php endif; ?>

    <script>
        document.getElementById("search").addEventListener("keyup", function () {
            const query = this.value;

            const xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax_search_blocked_users.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onload = function () {
                document.getElementById("results").innerHTML = this.responseText;
            };
            xhr.send("query=" + encodeURIComponent(query));
        });
    </script>

</body>
</html>
