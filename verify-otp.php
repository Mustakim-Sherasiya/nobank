<?php
session_start();
require 'db_connect.php';

$errors = [];

if (!isset($_SESSION['register_user'])) {
    die("No registration data found. Please register again.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_otp = trim($_POST['otp'] ?? '');

    if ($entered_otp == $_SESSION['register_user']['otp']) {
        // Insert into users table
        $user = $_SESSION['register_user'];

        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone, address, is_verified, created_at)
                               VALUES (?, ?, ?, ?, ?, 1, NOW())");
        $stmt->execute([
            $user['full_name'],
            $user['email'],
            $user['password'],
            $user['phone'],
            $user['address']
        ]);

        // Optionally: add to accounts table (initialize balance 40000)
        $user_id = $pdo->lastInsertId();
        $account_number = "NB" . str_pad($user_id, 8, "0", STR_PAD_LEFT);
        $stmt = $pdo->prepare("INSERT INTO accounts (user_id, account_number, balance) VALUES (?, ?, 40000)");
        $stmt->execute([$user_id, $account_number]);

        // Clean up
        unset($_SESSION['register_user']);

        // ✅ Show success and redirect
        echo "<p style='color:green;'>✅ OTP verified and account created. Redirecting to login...</p>";
        echo "<script>setTimeout(() => { window.location.href = 'login.php'; }, 2000);</script>";
        exit;
    } else {
        $errors[] = "Invalid OTP. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification | No Bank</title>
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
        
        [style*='color:red;'], 
        [style*='color:green;'] {
            margin-bottom: 20px;
            font-size: 14px;
            padding: 10px;
            border-radius: 5px;
        }
        
        [style*='color:red;'] {
            color: #f05454 !important;
            background: rgba(240, 84, 84, 0.1);
        }
        
        [style*='color:green;'] {
            color: #4ade80 !important;
            background: rgba(74, 222, 128, 0.1);
        }
    </style>
</head>
<body>
    <form method="POST">
        <h3>Verify Your Email (OTP)</h3>

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $e): ?>
                <p style='color:red;'><?php echo $e; ?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <label>We've sent an OTP. If you haven't received it, please check your spam folder:</label>
        <input type="text" name="otp" required maxlength="6" placeholder="Enter 6-digit OTP">

        <button type="submit">Verify</button>
    </form>
</body>
</html>