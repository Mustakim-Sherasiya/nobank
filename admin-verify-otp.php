<?php
session_start();
require 'db_connect.php';

$errors = [];
$success = '';

if (!isset($_SESSION['forgot_admin'])) {
    die("<div style='color:red;'>No admin reset request found.</div>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp'] ?? '');
    $new_pass = $_POST['new_password'] ?? '';

    if ($otp == $_SESSION['forgot_admin']['otp']) {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE email = ?");
        $stmt->execute([$hashed, $_SESSION['forgot_admin']['email']]);

        unset($_SESSION['forgot_admin']);
        $success = "✅ OTP verified and password reset successfully. Redirecting to login...";
        echo "<script>setTimeout(() => { window.location.href = 'admin_login.php'; }, 2000);</script>";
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
        
        .reset-container {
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
            margin-bottom: 5px;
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
        
        .error-message {
            color: var(--error);
            background-color: rgba(240, 84, 84, 0.1);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success-message {
            color: var(--success);
            background-color: rgba(76, 201, 240, 0.1);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <h3>🔐 Reset Admin Password</h3>
        
        <?php if ($success): ?>
            <div class="success-message"><?= $success ?></div>
        <?php endif; ?>
        
        <?php foreach ($errors as $e): ?>
            <div class="error-message"><?= $e ?></div>
        <?php endforeach; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="otp">🔢 Enter OTP:</label>
                <input type="text" id="otp" name="otp" required>
            </div>
            
            <div class="form-group">
                <label for="new_password">🛡️ New Password:</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            
            <button type="submit">🔄 Reset Password</button>
        </form>
    </div>
</body>
</html>