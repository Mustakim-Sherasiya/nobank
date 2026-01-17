<?php
// // SUPER STRICT ERROR REPORTING
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);

// // MANUALLY CHECK INCLUDED FILES
// echo "<pre>";
// echo "1. Checking file paths...\n";

// $files = [
//     __DIR__ . '/db_connect.php',
//     __DIR__ . '/send_otp.php',
//     __DIR__ . '/PHPMailer/src/PHPMailer.php'
// ];

// foreach ($files as $file) {
//     echo "Checking: $file - ";
//     echo file_exists($file) ? "✅ Exists" : "❌ MISSING";
//     echo "\n";
// }

// // TEST DB CONNECTION
// echo "\n2. Testing database...\n";
// require __DIR__ . '/db_connect.php';
// try {
//     $pdo->query("SELECT 1");
//     echo "✅ Database connection works!\n";
// } catch (PDOException $e) {
//     die("❌ Database failed: " . $e->getMessage());
// }

// // TEST SESSION
// echo "\n3. Testing session...\n";
// session_start();
// $_SESSION['debug_test'] = 'OK';
// echo "✅ Session works: " . $_SESSION['debug_test'];

// // IF WE REACH HERE, CORE SYSTEMS WORK
// die("\n\n🔥 STOPPED BEFORE FORM - BASIC SYSTEMS WORK. Remove this debug block to continue.");


session_start();
require __DIR__ . '/db_connect.php';
require __DIR__ . '/send_otp.php';

// Initialize variables
$errors = [];
$success = '';
$form_data = [
    'full_name' => '',
    'email' => '',
    'phone' => '', 
    'address' => ''
];

// Check for previous submission
if (isset($_SESSION['register_attempt'])) {
    if (time() - $_SESSION['register_attempt'] < 30) { // 30-second cooldown
        $errors[] = "Please wait before trying again.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)) {
    // Mark registration attempt
    $_SESSION['register_attempt'] = time();
    
    // Sanitize and validate inputs
    $form_data['full_name'] = trim($_POST['full_name'] ?? '');
    $form_data['email'] = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $form_data['phone'] = !empty(trim($_POST['phone'] ?? '')) ? trim($_POST['phone']) : null;
    $form_data['address'] = !empty(trim($_POST['address'] ?? '')) ? trim($_POST['address']) : null;

    // Validation
    if (empty($form_data['full_name'])) {
        $errors[] = "Full name is required.";
    }

    if (empty($form_data['email'])) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    // Check existing user only if email is valid
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$form_data['email']]);
            if ($stmt->fetch()) {
                $errors[] = "Email already registered.";
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            $errors[] = "Registration temporarily unavailable.";
        }
    }

    // Process registration if no errors
    if (empty($errors)) {
        try {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $otp = rand(100000, 999999);

            // Store in session
            $_SESSION['register_user'] = [
                'full_name' => $form_data['full_name'],
                'email' => $form_data['email'],
                'password' => $hashed,
                'phone' => $form_data['phone'],
                'address' => $form_data['address'],
                'otp' => $otp,
                'attempt_time' => time()
            ];

            // Send OTP
            if (send_otp_email($form_data['email'], $otp, 'user_registration')) {
                header('Location: verify-otp.php');
                exit;
            } else {
                $errors[] = "Failed to send OTP. Please try again.";
                unset($_SESSION['register_attempt']);
            }
        } catch (Exception $e) {
            error_log("OTP sending error: " . $e->getMessage());
            $errors[] = "System error. Please try later.";
            unset($_SESSION['register_attempt']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - No Bank</title>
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
            max-width: 500px;
        }
        
        h3 {
            font-size: 28px;
            margin-bottom: 30px;
            color: #ffffff;
            font-weight: 600;
            text-align: center;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #b8b8b8;
            font-size: 14px;
        }
        
        .required:after {
            content: " *";
            color: #f05454;
        }
        
        input, textarea {
            width: 100%;
            padding: 12px 15px;
            background-color: #0f3460;
            border: 1px solid #2d4059;
            border-radius: 8px;
            color: #ffffff;
            font-size: 15px;
            margin-bottom: 25px;
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        input:focus, textarea:focus {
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
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #3aa8d8;
        }
        
        button:disabled {
            background-color: #2d4059;
            cursor: not-allowed;
        }
        
        .error {
            color: #f05454;
            margin-bottom: 20px;
            padding: 10px;
            background: rgba(240, 84, 84, 0.1);
            border-radius: 5px;
            list-style: none;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const btn = document.querySelector('button[type="submit"]');
            
            form.addEventListener('submit', function(e) {
                // Client-side validation
                const password = document.querySelector('input[name="password"]');
                if (password.value.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters');
                    return;
                }
                
                // Disable button
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner">⏳</span> Processing...';
            });
        });
    </script>
</head>
<body>
    <form method="POST" action="register.php">
        <h3>Register - 𝐍ⱺ 𝐁α𐓣𝗄</h3>
        

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <label class="required">Full Name</label>
        <input type="text" name="full_name" required 
               value="<?= htmlspecialchars($form_data['full_name']) ?>">

        <label class="required">Email</label>
        <input type="email" name="email" required 
               value="<?= htmlspecialchars($form_data['email']) ?>">

        <label class="required">Password (min 8 characters)</label>
        <input type="password" name="password" required minlength="8">

        <label>Phone (optional)</label>
        <input type="text" name="phone" 
               value="<?= htmlspecialchars($form_data['phone'] ?? '') ?>">

        <label>Address (optional)</label>
        <textarea name="address"><?= htmlspecialchars($form_data['address'] ?? '') ?></textarea>

        <button type="submit">Register</button>
        <a href="login.php" style="
    color: #4cc9f0;
    text-decoration: none;
    transition: color 0.2s;
    display: inline-block;
    margin: 10px 0;
    font-size: 16px;
">
| - | - | - | - | - | - | - | - | - | - | Login | - | - | - | - | - | - | - | - | - | 
</a>

        <!--  Hover effect-->
<style>
    a:hover {
        color: #3aa8d8;
        text-decoration: underline;
    }
</style>
         
    </form>
</body>
</html>















<!-- <?php
// session_start();
// require __DIR__ . '/db_connect.php';
// require __DIR__ . '/send_otp.php';

// // Initialize variables
// $errors = [];
// $success = '';
// $form_data = [
//     'full_name' => '',
//     'email' => '',
//     'phone' => '', 
//     'address' => ''
// ];

// // Check for previous submission
// if (isset($_SESSION['register_attempt'])) {
//     if (time() - $_SESSION['register_attempt'] < 30) { // 30-second cooldown
//         $errors[] = "Please wait before trying again.";
//     }
// }

// if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)) {
//     // Mark registration attempt
//     $_SESSION['register_attempt'] = time();
    
//     // Sanitize and validate inputs
//     $form_data['full_name'] = trim($_POST['full_name'] ?? '');
//     $form_data['email'] = trim($_POST['email'] ?? '');
//     $password = $_POST['password'] ?? '';
//     $form_data['phone'] = !empty(trim($_POST['phone'] ?? '')) ? trim($_POST['phone']) : null;
//     $form_data['address'] = !empty(trim($_POST['address'] ?? '')) ? trim($_POST['address']) : null;

//     // Validation
//     if (empty($form_data['full_name'])) {
//         $errors[] = "Full name is required.";
//     }

//     if (empty($form_data['email'])) {
//         $errors[] = "Email is required.";
//     } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
//         $errors[] = "Invalid email format.";
//     }

//     if (empty($password)) {
//         $errors[] = "Password is required.";
//     } elseif (strlen($password) < 8) {
//         $errors[] = "Password must be at least 8 characters.";
//     }

//     // Check existing user only if email is valid
//     if (empty($errors)) {
//         try {
//             $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
//             $stmt->execute([$form_data['email']]);
//             if ($stmt->fetch()) {
//                 $errors[] = "Email already registered.";
//             }
//         } catch (PDOException $e) {
//             error_log("Database error: " . $e->getMessage());
//             $errors[] = "Registration temporarily unavailable.";
//         }
//     }

//     // Process registration if no errors
//     if (empty($errors)) {
//         try {
//             $hashed = password_hash($password, PASSWORD_DEFAULT);
//             $otp = rand(100000, 999999);

//             // Store in session
//             $_SESSION['register_user'] = [
//                 'full_name' => $form_data['full_name'],
//                 'email' => $form_data['email'],
//                 'password' => $hashed,
//                 'phone' => $form_data['phone'],
//                 'address' => $form_data['address'],
//                 'otp' => $otp,
//                 'attempt_time' => time()
//             ];

//             // Send OTP
//             if (send_otp_email($form_data['email'], $otp, 'user_registration')) {
//                 header('Location: verify-otp.php');
//                 exit;
//             } else {
//                 $errors[] = "Failed to send OTP. Please try again.";
//                 unset($_SESSION['register_attempt']);
//             }
//         } catch (Exception $e) {
//             error_log("OTP sending error: " . $e->getMessage());
//             $errors[] = "System error. Please try later.";
//             unset($_SESSION['register_attempt']);
//         }
//     }
// }
// ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - No Bank</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4cc9f0;
            --primary-dark: #3aa8d8;
            --dark-blue: #16213e;
            --darker-blue: #0f3460;
            --background: #1a1a2e;
            --error: #f05454;
            --success: #4cc9f0;
            --text-light: #e6e6e6;
            --text-lighter: #f8f9fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--background) 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-light);
            padding: 20px;
        }
        
        .register-container {
            width: 100%;
            max-width: 500px;
            position: relative;
            z-index: 1;
        }
        
        .register-container::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: linear-gradient(45deg, 
                var(--primary) 0%, 
                #4e4376 50%, 
                var(--dark-blue) 100%);
            z-index: -2;
            border-radius: 20px;
            animation: gradientBG 15s ease infinite;
            background-size: 400% 400%;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .register-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--darker-blue);
            z-index: -1;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
        }
        
        form {
            padding: 40px;
            border-radius: 15px;
            width: 100%;
            position: relative;
        }
        
        h3 {
            font-size: 28px;
            margin-bottom: 30px;
            color: var(--text-lighter);
            font-weight: 700;
            text-align: center;
            letter-spacing: 1px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .bank-logo {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-light);
            font-size: 14px;
            font-weight: 500;
        }
        
        .required:after {
            content: " *";
            color: var(--error);
        }
        
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }
        
        input, textarea {
            width: 100%;
            padding: 15px 20px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(76, 201, 240, 0.3);
            border-radius: 10px;
            color: var(--text-lighter);
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(76, 201, 240, 0.2);
            background-color: rgba(76, 201, 240, 0.05);
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        button {
            background: linear-gradient(to right, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--dark-blue);
            border: none;
            padding: 16px;
            width: 100%;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 201, 240, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        button:disabled {
            background: var(--darker-blue);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .spinner {
            display: inline-block;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .error {
            color: var(--error);
            margin-bottom: 20px;
            padding: 12px 15px;
            background: rgba(240, 84, 84, 0.1);
            border-radius: 8px;
            list-style: none;
            border-left: 4px solid var(--error);
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .login-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }
        
        .login-link:hover {
            color: var(--text-lighter);
        }
        
        .login-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }
        
        .login-link:hover::after {
            width: 100%;
        }
        
        .password-strength {
            height: 4px;
            background: var(--darker-blue);
            border-radius: 2px;
            margin-top: -20px;
            margin-bottom: 15px;
            overflow: hidden;
            position: relative;
        }
        
        .password-strength::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: var(--error);
            transition: width 0.4s;
        }
        
        input[name="password"]:focus ~ .password-strength::before {
            width: 100%;
            background: linear-gradient(to right, #f05454 0%, #4cc9f0 100%);
        }
        
        input[name="password"]:valid ~ .password-strength::before {
            background: var(--primary);
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const btn = document.querySelector('button[type="submit"]');
            const passwordInput = document.querySelector('input[name="password"]');
            const passwordStrength = document.querySelector('.password-strength');
            
            form.addEventListener('submit', function(e) {
                // Client-side validation
                if (passwordInput.value.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters');
                    return;
                }
                
                // Disable button
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner">⏳</span> Processing...';
            });
            
            // Password strength indicator
            passwordInput.addEventListener('input', function() {
                const strength = Math.min(this.value.length / 8, 1);
                passwordStrength.style.setProperty('--strength', strength);
            });
        });
    </script>
</head>
<body>
    <div class="register-container">
        <form method="POST" action="register.php">
            <div class="bank-logo">𝐍ⱺ 𝐁α𐓣𝗄</div>
            <h3>Create Your Account</h3>

            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="error"><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="input-group">
                <label class="required">Full Name</label>
                <input type="text" name="full_name" required 
                       value="<?= htmlspecialchars($form_data['full_name']) ?>">
            </div>

            <div class="input-group">
                <label class="required">Email</label>
                <input type="email" name="email" required 
                       value="<?= htmlspecialchars($form_data['email']) ?>">
            </div>

            <div class="input-group">
                <label class="required">Password (min 8 characters)</label>
                <input type="password" name="password" required minlength="8">
                <div class="password-strength"></div>
            </div>

            <div class="input-group">
                <label>Phone (optional)</label>
                <input type="text" name="phone" 
                       value="<?= htmlspecialchars($form_data['phone'] ?? '') ?>">
            </div>

            <div class="input-group">
                <label>Address (optional)</label>
                <textarea name="address"><?= htmlspecialchars($form_data['address'] ?? '') ?></textarea>
            </div>

            <button type="submit">Register Now</button>
            
            <a href="login.php" class="login-link">
                Already have an account? Login here
            </a>
        </form>
    </div>
</body>
</html>


 -->


