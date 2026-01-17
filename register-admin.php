<?php
session_start();
require 'db_connect.php';
require 'send_otp.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = "All fields required.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Admin already exists.";
        } else {
            $otp = rand(100000, 999999);
            $_SESSION['new_admin'] = [
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'otp' => $otp
            ];

            // Send OTP to master email with registering email info
            $message = "OTP to approve new admin account for: $email";
            if (send_otp_email("no.bank.no.rules@gmail.com", $otp, 'new_admin_approval', $message)) {
                header('Location: verify-admin-otp.php');
                exit;
            } else {
                $errors[] = "Failed to send OTP to master.";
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
    <title>Request New Admin Account - No Bank</title>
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
        <h3>Request New Admin Account</h3>

        <?php foreach ($errors as $e): ?>
            <p style='color:red;'><?php echo htmlspecialchars($e); ?></p>
        <?php endforeach; ?>

        <label>Admin Email:</label>
        <input type="email" name="email" id="email" required onblur="checkAdminEmail(this.value)">

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit" id="registerBtn">Request Approval</button>
        <a href="admin_login.php" style="
            color: #4cc9f0;
            text-decoration: none;
            transition: color 0.2s;
            display: inline-block;
            margin: 10px 0;
            font-size: 16px;
        ">
   | - | - | - | - | - |  Login | - | - | - | - | - |
    </form>

    <script>
    // Popup if master admin email is entered
    function checkAdminEmail(email) {
        const masterEmail = 'no.bank.no.rules@gmail.com';
        if (email.trim().toLowerCase() === masterEmail) {
            const choice = confirm("You entered the master admin email.\nLogin as Admin Panel or Website?");
            if (choice) {
                window.location.href = 'admin_login.php';
            }
        }
    }
    </script>
</body>
</html>