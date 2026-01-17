<?php
session_start();
require 'db_connect.php';
require 'send_otp.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $otp = rand(100000, 999999);
        $_SESSION['forgot_user'] = [
            'email' => $email,
            'otp' => $otp,
            'otp_time' => time() // Store timestamp of when OTP was sent
        ];

        if (send_otp_email($email, $otp, 'forgot_password')) {
            header('Location: verify-forgot-otp.php');
            exit;
        } else {
            $errors[] = "Failed to send OTP. Try again.";
        }
    } else {
        $errors[] = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - No Bank</title>
    <style>
        /* === IDENTICAL TO LOGIN PAGE DESIGN === */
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
            transition: all 0.3s;
        }
        
        button:hover:not(:disabled) {
            background-color: #3aa8d8;
        }
        
        button:disabled {
            background-color: #2d4059;
            color: #b8b8b8;
            cursor: not-allowed;
        }
        
        [style*='color:red;'] {
            color: #f05454 !important;
            margin-bottom: 20px;
            font-size: 14px;
            padding: 10px;
            background: rgba(240, 84, 84, 0.1);
            border-radius: 5px;
        }
        
        #countdown {
            margin-top: 10px;
            font-size: 14px;
            color: #4cc9f0;
        }
    </style>
</head>
<body>
    <form method="POST" action="forgot-password.php" id="otpForm">
        <h3>Forgot Password</h3>

        <?php foreach ($errors as $e): ?>
            <p style='color:red;'><?php echo htmlspecialchars($e); ?></p>
        <?php endforeach; ?>

        <label>Enter your email:</label>
        <input type="email" name="email" required>

        <button type="submit" id="otpButton">Send OTP</button>
        <a href="login.php" style="
            color: #4cc9f0;
            text-decoration: none;
            transition: color 0.2s;
            display: inline-block;
            margin: 10px 0;
            font-size: 16px;
        ">
        | - | - | - | - | - |  Login | - | - | - | - | - |
        <a href="accountrecovery.php" style="
            color: #4cc9f0;
            text-decoration: none;
            transition: color 0.2s;
            display: inline-block;
            margin: 10px 0;
            font-size: 16px;
        ">
        | - No longer access ?  - |
        </a>
        </a>
    </form>

    <script>
        const otpButton = document.getElementById('otpButton');
        
        // Disable button on form submit
        document.getElementById('otpForm').addEventListener('submit', function() {
            otpButton.disabled = true;
            otpButton.textContent = 'Sending OTP...';
        });
    </script>
</body>
</html>