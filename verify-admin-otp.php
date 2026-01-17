<?php
session_start();
require 'db_connect.php';

$errors = [];
$success = '';

if (!isset($_SESSION['new_admin'])) {
    die("No request found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp'] ?? '');

    if ($otp == $_SESSION['new_admin']['otp']) {
        $admin = $_SESSION['new_admin'];

        $stmt = $pdo->prepare("INSERT INTO admins (email, password, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$admin['email'], $admin['password']]);

        unset($_SESSION['new_admin']);
        $success = "New admin created successfully.";
    } else {
        $errors[] = "Incorrect OTP.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify New Admin - No Bank</title>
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
        
        [style*='color:green;'] {
            color: #4CAF50 !important;
            margin-bottom: 20px;
            font-size: 14px;
            padding: 10px;
            background: rgba(76, 175, 80, 0.1);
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
        <h3>Verify New Admin Account</h3>

        <?php if ($success): ?>
            <p style='color:green;'><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <?php foreach ($errors as $e): ?>
            <p style='color:red;'><?php echo htmlspecialchars($e); ?></p>
        <?php endforeach; ?>

        <label>Enter OTP (sent to master email):</label>
        <input type="text" name="otp" required>

        <button type="submit">Verify</button>

        <div style="margin-top: 20px;">
            <a href="admin_login.php">Login</a>
        </div>
    </form>
</body>
</html>