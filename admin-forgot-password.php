<?php
session_start();
require 'db_connect.php';
require 'send_otp.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $otp = rand(100000, 999999);

        $_SESSION['forgot_admin'] = [
            'email' => $email,
            'otp' => $otp
        ];

        if (send_otp_email($email, $otp, 'admin_forgot_password')) {
            header('Location: admin-verify-otp.php');
            exit;
        } else {
            $errors[] = "Failed to send OTP. Try again.";
        }
    } else {
        $errors[] = "Admin email not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --primary: #4cc9f0;
            --dark-blue: #16213e;
            --darker-blue: #0f3460;
            --background: #1a1a2e;
            --error: #f05454;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--background);
            color: #e6e6e6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        .auth-container {
            background-color: rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        h3 {
            color: var(--primary);
            text-align: center;
            margin-bottom: 25px;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-weight: 500;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            background-color: rgba(255,255,255,0.1);
            border: 1px solid var(--darker-blue);
            border-radius: 8px;
            color: white;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        input:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        button {
            width: 100%;
            padding: 14px;
            background-color: var(--primary);
            color: var(--dark-blue);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        button:hover {
            background-color: #3aa8d8;
        }
        
        button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
        
        .error-message {
            color: var(--error);
            background-color: rgba(240, 84, 84, 0.1);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h3>🔑 Admin Forgot Password</h3>
        
        <?php foreach ($errors as $e): ?>
            <div class="error-message"><?= $e ?></div>
        <?php endforeach; ?>
        
        <form method="POST" onsubmit="this.querySelector('button').disabled = true; this.querySelector('button').innerHTML = 'Sending...';">
            <div class="form-group">
                <label for="email">📧 Admin Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit">🔐 Send OTP</button>
            <a href="admin_login.php" style="
            color: #4cc9f0;
            text-decoration: none;
            transition: color 0.2s;
            display: inline-block;
            margin: 10px 0;
            font-size: 16px;
        ">
        | - | - | - | - | - | - | - | - | - | Login | - | - | - | - | - | - | - | - | - |
        </form>
    </div>
</body>
</html>