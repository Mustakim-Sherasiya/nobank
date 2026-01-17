<?php
session_start();
require 'db_connect.php';

// Initialize error variable (fixes the warning)
$error = ''; // <-- THIS LINE WAS MISSING IN YOUR RAW CODE

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "Please enter both email and password.";
    } else {
        // Check if admin exists
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['is_admin'] = true;

            // Check if master admin
            if ($email === 'no.bank.no.rules@gmail.com') {
                $_SESSION['is_master'] = true;
            } else {
                $_SESSION['is_master'] = false;
            }

            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid admin credentials.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - No Bank</title>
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
    <form method="POST" action="admin_login.php">
        <h3>Admin Login - No Bank</h3>

        <?php if (!empty($error)): ?> <!-- Added !empty() for extra safety -->
            <p style='color:red;'><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login as Admin</button>

        <div style="margin-top: 25px;">
            <a href="register-admin.php">Create an account</a>
            <a href="admin-forgot-password.php" style="float: right;">Forgot password?</a>
            <a href="login.php" style="display: block; margin-top: 15px;">User Login ?</a>
        </div>
    </form>
</body>
</html>