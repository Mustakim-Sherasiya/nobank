<?php
session_start();
require 'db_connect.php';
require 'send_otp.php';

$errors = [];
$success = '';

// Resend OTP logic - only processes when resend is specifically requested
if (isset($_GET['resend'])) {
    if (isset($_SESSION['forgot_user'])) {
        // Check if 30 seconds have passed since last OTP
        $last_otp_time = $_SESSION['forgot_user']['last_otp_time'] ?? 0;
        if ((time() - $last_otp_time) >= 30) {
            $new_otp = rand(100000, 999999);
            $_SESSION['forgot_user']['otp'] = $new_otp;
            $_SESSION['forgot_user']['last_otp_time'] = time();
            
            if (send_otp_email($_SESSION['forgot_user']['email'], $new_otp, 'forgot_password')) {
                $success = "New OTP sent successfully!";
            } else {
                $errors[] = "Failed to resend OTP. Try again.";
            }
        } else {
            $remaining = 30 - (time() - $last_otp_time);
            $errors[] = "Please wait $remaining seconds before requesting new OTP";
        }
    }
}

if (!isset($_SESSION['forgot_user'])) {
    die("No reset request found.");
}

// Password reset logic - only processes POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['resend'])) {
    $otp = trim($_POST['otp'] ?? '');
    $new_pass = $_POST['new_password'] ?? '';

    if ($otp == $_SESSION['forgot_user']['otp']) {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashed, $_SESSION['forgot_user']['email']]);

        unset($_SESSION['forgot_user']);
        $success = "✅ Password has been reset successfully! Redirecting to login...";
        echo "<script>
                setTimeout(() => { 
                    window.location.href = 'login.php'; 
                }, 2000);
              </script>";
        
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
    <title>Reset Password - No Bank</title>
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

        /* ▼▼▼▼▼ ADDED FOR RESEND BUTTON ▼▼▼▼▼ */
        .resend-container {
            margin-top: 15px;
            text-align: center;
        }
        #countdown {
            color: #b8b8b8;
            font-size: 14px;
        }
        #resendLink {
            color: #4cc9f0;
            text-decoration: none;
            transition: color 0.2s;
        }
        #resendLink:hover {
            color: #3aa8d8;
            text-decoration: underline;
        }
        .hidden {
            display: none;
        }
        /* ▲▲▲▲▲ END OF NEW CSS ▲▲▲▲▲ */
    </style>
</head>
<body>
    <form method="POST" action="">
        <h3>Reset Password</h3>

        <?php if ($success): ?>
            <p style='color:green;'><?php echo $success; ?></p>
        <?php endif; ?>

        <?php foreach ($errors as $e): ?>
            <p style='color:red;'><?php echo $e; ?></p>
        <?php endforeach; ?>

        <label>Enter OTP:</label>
        <input type="text" name="otp" required>

        <label>New Password:</label>
        <input type="password" name="new_password" required>

        <button type="submit">Reset Password</button>

        <div class="resend-container">
            <span id="countdown"></span>
            <a href="?resend=1" id="resendLink" class="<?php 
                echo (isset($_SESSION['forgot_user']['last_otp_time'])) && 
                     (time() - $_SESSION['forgot_user']['last_otp_time'] < 30) ? 'hidden' : ''; 
            ?>">Resend OTP</a>
        </div>
    </form>

    <script>
        // Countdown timer for resend OTP
        <?php if (isset($_SESSION['forgot_user']['last_otp_time']) && 
                 (time() - $_SESSION['forgot_user']['last_otp_time'] < 30)): ?>
            const cooldown = 30;
            let remaining = cooldown - (<?= time() - $_SESSION['forgot_user']['last_otp_time'] ?>);
            const countdownEl = document.getElementById('countdown');
            const resendLink = document.getElementById('resendLink');
            
            function updateCountdown() {
                countdownEl.textContent = `Resend available in ${remaining}s`;
                remaining--;
                
                if (remaining <= 0) {
                    countdownEl.textContent = '';
                    resendLink.classList.remove('hidden');
                    return;
                }
                setTimeout(updateCountdown, 1000);
            }
            
            updateCountdown();
        <?php endif; ?>

        // Clear URL parameters when form is submitted
        document.querySelector('form').addEventListener('submit', function() {
            history.replaceState(null, null, window.location.pathname);
        });
    </script>
</body>
</html>