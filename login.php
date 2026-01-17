<?php
session_start();
require 'db_connect.php';
require 'config.php';
require 'user_navbar.php';

$error = '';

// Fetch admin emails for JavaScript
$adminEmails = ['no.bank.no.rules@gmail.com']; // Keep master email
$stmt = $pdo->query("SELECT email FROM admins");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $adminEmails[] = strtolower($row['email']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // First check if user exists in admin table
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['is_admin'] = true;
            header("Location: admin_dashboard.php");
            exit;
        }

        // Then check users table
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_verified = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['is_admin'] = false;

            // Store full user session for profile access
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'full_name' => $user['full_name'],
                'phone' => $user['phone'],
                'address' => $user['address']
            ];

            header("Location: user_dashboard.php");
            exit;
        }

        $error = "Invalid credentials or account not verified.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to No Bank</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #1a1a2e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #e6e6e6;
        }
        
        form {
            background-color: #16213e;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        h3 {
            font-size: 28px;
            margin-bottom: 30px;
            color: #ffffff;
            font-weight: 600;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #b8b8b8;
            font-size: 14px;
            text-align: left;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            background-color: #0f3460;
            border: 1px solid #2d4059;
            border-radius: 8px;
            color: #ffffff;
            font-size: 15px;
            transition: all 0.3s;
            margin-bottom: 25px;
        }
        
        input:focus {
            outline: none;
            border-color: #4cc9f0;
            box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.2);
        }
        
        button {
            background-color: #4cc9f0;
            color: #16213e;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            margin-top: 10px;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #3aa8d8;
        }
        
        [style*='color:red;'] {
            color: #f05454 !important;
            margin-bottom: 20px;
            font-size: 14px;
            padding: 10px;
            background: rgba(240, 84, 84, 0.1);
            border-radius: 5px;
        }
        
        a {
            color: #4cc9f0;
            text-decoration: none;
            transition: color 0.2s;
            display: inline-block;
            margin: 10px 0;
        }
        
        a:hover {
            color: #3aa8d8;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <form method="POST">
        <h3>Login to No Bank</h3>

        <?php if ($error): ?>
            <p style='color:red;'><?php echo $error; ?></p>
        <?php endif; ?>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required onblur="checkAdminEmail(this.value)">

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Login</button>

        <div style="margin-top: 25px;">
            <a href="register.php">Create an account</a>
            <a href="forgot-password.php" style="float: right;">Forgot password?</a>
        </div>
    </form>

    <!-- JS: Show popup if admin email -->
    <script>
    const adminEmails = <?php echo json_encode(array_map('strtolower', $adminEmails)); ?>;

    function checkAdminEmail(email) {
        const normalizedEmail = email.trim().toLowerCase();
        if (adminEmails.includes(normalizedEmail)) {
            const choice = confirm("You entered an admin email.\nDo you want to login to Admin Panel?\nClick Cancel to login as regular user.");
            if (choice) {
                window.location.href = 'admin_login.php';
            }
        }
    }
    </script>
</body>
</html>