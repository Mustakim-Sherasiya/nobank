<?php
session_start();
require 'db_connect.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $note = $_POST['note'] ?? '';

    if (empty($phone)) {
        $error = "Phone number is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO account_recovery_requests (full_name, phone, email, note, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$full_name, $phone, $email, $note]);
        $success = "✅ Your recovery request has been submitted. We will contact you soon.
        You will recive emial about your account recovery status.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Account Recovery</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f4f4f4;
            padding: 40px;
            text-align: center;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 400px;
        }
        input, textarea {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .msg {
            margin-top: 20px;
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
        }
        .email-info {
            margin-top: 20px;
            color: #555;
        }
        .email-info strong {
            color: #333;
        }
    </style>
</head>
<body>

<h2>🔐 Account Recovery</h2>
<p>If you’ve forgotten your email or can't access your account, fill out this form.</p>

<?php if ($success): ?>
    <p class="msg"><?= $success ?></p>
<?php else: ?>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name (if known)">
        <input type="text" name="phone" placeholder="Registered Phone Number *" required>
        <input type="email" name="email" placeholder="Email (Temporary for Contact)">
        <textarea name="note" placeholder="Any other info (optional)"></textarea>
        <button type="submit">Submit Recovery Request</button>
    </form>
<?php endif; ?>

<div class="email-info">
    <p>📩 Prefer direct email support? Contact us at:<br>
    <strong>nobank.help.contact@gmail.com</strong></p>
    <a href="login.php" style="
            color: #4cc9f0;
            text-decoration: none;
            transition: color 0.2s;
            display: inline-block;
            margin: 10px 0;
            font-size: 16px;
        ">
        | - | - | - | - | - |  Login | - | - | - | - | - |
</div>

</body>
</html>
