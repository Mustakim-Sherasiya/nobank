<?php
session_start();
require 'db_connect.php';
require 'send_emails.php';

$master_email = 'no.bank.no.rules@gmail.com';

if (!isset($_SESSION['is_admin']) || $_SESSION['admin_email'] !== $master_email) {
    die("<div class='error-message'>Access denied. Only master admin can add new admins.</div>");
}
include 'admin_navbar.php';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "Both fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Admin with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (email, password) VALUES (?, ?)");
            if ($stmt->execute([$email, $hashed])) {
                $success = "✅ New admin added successfully.";

                // 🎉 Send email to the new admin
                $subject = "Welcome to No Bank Admin Team!";
                $body = "
                <h3 style='color: #16213e;'>Congratulations! 🎉</h3>
                <p>You have been added as an admin to No Bank.</p>
                <div style='background: #f8f9fa; padding: 15px; border-radius: 6px; margin: 15px 0;'>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Password:</strong> $password</p>
                </div>
                <p>Please login at:</p>
                <a href='http://localhost/nobank/admin_login.php' style='display: inline-block; padding: 12px 24px; background-color: #4cc9f0; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;'>Admin Login</a>
                <p style='margin-top: 20px;'>Please change your password after first login.</p>
                ";

                send_custom_email($email, $subject, $body);

            } else {
                $error = "Failed to add admin.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Admin | No Bank</title>
    <style>
        :root {
            --primary: #4cc9f0;
            --dark-blue: #16213e;
            --darker-blue: #0f3460;
            --background: #1a1a2e;
            --error: #f05454;
            --success: #4cc9f0;
        }
        
        body {
            background-color: var(--background);
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: rgba(255,255,255,0.05);
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        
        h2 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--darker-blue);
        }
        
        /* Navigation */
        .admin-nav {
            background-color: var(--dark-blue);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .admin-nav a {
            color: var(--primary);
            text-decoration: none;
            padding: 0.5rem 1rem;
            margin: 0 0.5rem;
            border-radius: 6px;
            transition: all 0.3s;
        }
        
        .admin-nav a:hover {
            background-color: rgba(76, 201, 240, 0.1);
        }
        
        /* Forms */
        .admin-form {
            margin-top: 2rem;
        }
        
        .admin-form label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }
        
        .admin-form input {
            background-color: rgba(255,255,255,0.1);
            border: 1px solid var(--darker-blue);
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            width: 100%;
            max-width: 400px;
            margin-bottom: 1.5rem;
        }
        
        .admin-form button {
            background-color: var(--primary);
            color: var(--dark-blue);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .admin-form button:hover {
            background-color: #3aa8d8;
        }
        
        /* Messages */
        .success-message {
            color: var(--success);
            background-color: rgba(76, 201, 240, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }
        
        .error-message {
            color: var(--error);
            background-color: rgba(240, 84, 84, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>➕ Add New Admin</h2>
        
        <!-- <nav class="admin-nav">
            <a href="admin_dashboard.php">👥 Registered Users</a>
            <a href="admin_admins.php">👑 Admin Accounts</a>
            <a href="logout.php">🚪 Logout</a>
        </nav> -->
        
        <?php if ($success): ?>
            <div class="success-message"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error-message"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST" class="admin-form">
            <label>📧 Email:</label>
            <input type="email" name="email" required>
            
            <label>🔑 Password:</label>
            <input type="password" name="password" required><br>
            
            <button type="submit">✨ Create Admin Account</button>
        </form>
    </div>
</body>
</html>