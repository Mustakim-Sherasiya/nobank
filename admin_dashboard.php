<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die("Access denied. Admins only.");
}

$is_master = $_SESSION['is_master'] ?? false;

// Fetch all users
$stmt = $pdo->query("SELECT id, full_name, email, phone, address, created_at FROM users ORDER BY created_at ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - No Bank</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            padding: 20px;
        }
        
        h2, h3 {
            color: #ffffff;
            margin-bottom: 20px;
        }
        
        h2 {
            font-size: 28px;
            border-bottom: 2px solid #4cc9f0;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        
        h3 {
            font-size: 22px;
            margin-top: 30px;
        }
        
        a {
            color: #4cc9f0;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        a:hover {
            color: #3aa8d8;
            text-decoration: underline;
        }
        
        hr {
            border: 1px solid #0f3460;
            margin: 20px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #16213e;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid #2d4059;
        }
        
        th {
            background-color: #0f3460;
            color: #ffffff;
            font-weight: 600;
        }
        
        tr:nth-child(even) {
            background-color: rgba(15, 52, 96, 0.3);
        }
        
        tr:hover {
            background-color: rgba(76, 201, 240, 0.1);
        }
    </style>
</head>
<body>
    <h2>Admin Dashboard - No Bank</h2>

    <?php if ($is_master): ?>
        <p><a href="add_admin.php">➕ Add New Admin</a></p><br>
    <?php endif; ?>
    
    <?php include 'admin_navbar.php'; ?>

    <hr>

    <h3>Registered Users</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Registered On</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>
                <td><?= htmlspecialchars($user['full_name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['phone']) ?></td>
                <td><?= htmlspecialchars($user['address']) ?></td>
                <td><?= htmlspecialchars($user['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>