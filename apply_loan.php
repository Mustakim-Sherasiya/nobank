<?php
session_start();
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Blocked check logic (ADD THIS AFTER db_connect.php)
$is_blocked = false;
$stmt = $pdo->prepare("SELECT is_blocked FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$row = $stmt->fetch();
$is_blocked = $row && $row['is_blocked'];

// If user is blocked, prevent access
if ($is_blocked) {
    echo "<div style='text-align:center; margin-top:40px; font-size:18px; color:#f05454;'>
            🚫 You are <strong>blocked</strong> from applying for a loan. Please contact support.<br><br>
            <a href='contact.php'><button style='padding:10px 20px;'>📨 Contact Us</button></a>
          </div>";
    exit(); // Stop rest of page from loading
}

include 'user_navbar.php';

$message = '';

// Handle loan application
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $amount = $_POST['amount'];
    $purpose = $_POST['purpose'];

    // Simple validation
    if (!is_numeric($amount) || $amount <= 0 || empty($purpose)) {
        $message = "Please enter a valid loan amount and purpose.";
    } else {
        // Insert into loans table
        $stmt = $pdo->prepare("INSERT INTO loans (user_id, amount, purpose) VALUES (?, ?, ?)");
        if ($stmt->execute([$user_id, $amount, $purpose])) {
            $message = "Your loan request has been submitted successfully.";
        } else {
            $message = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Loan | No Bank</title>
    <style>
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        h2 {
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        h4 {
            color: #b8b8b8;
            margin: 1.5rem 0;
            font-weight: normal;
            font-size: 1rem;
        }
        
        .loan-status-link {
            display: inline-block;
            color: #4cc9f0;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            transition: all 0.3s;
        }
        
        .loan-status-link:hover {
            background-color: rgba(76, 201, 240, 0.1);
            text-decoration: underline;
        }
        
        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: bold;
        }
        
        .success {
            background-color: rgba(76, 201, 240, 0.1);
            color: #4cc9f0;
        }
        
        .error {
            background-color: rgba(240, 84, 84, 0.1);
            color: #f05454;
        }
        
        form {
            background-color: #16213e;
            padding: 2rem;
            border-radius: 10px;
            margin-top: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #b8b8b8;
            font-size: 1rem;
        }
        
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px;
            background-color: #0f3460;
            border: 1px solid #2d4059;
            border-radius: 8px;
            color: #ffffff;
            margin-bottom: 1.5rem;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #4cc9f0;
            box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.2);
        }
        
        button[type="submit"] {
            background-color: #4cc9f0;
            color: #16213e;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        button[type="submit"]:hover {
            background-color: #3aa8d8;
        }
        
        .instructions {
            background-color: #16213e;
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 2rem;
            border-left: 4px solid #4cc9f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Apply for a Loan</h2>
        <a href="loan_status.php" class="loan-status-link">📄 Check Loan Status</a>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'successfully') !== false ? 'success' : 'error' ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Loan Amount (₹):</label>
            <input type="number" name="amount" step="0.01" min="1" required>

            <label>Purpose:</label>
            <textarea name="purpose" required placeholder="Explain why you need this loan..."></textarea>

            <?php if ($is_blocked): ?>
    <button type="submit" disabled title="Your account is blocked by Admin" style="background-color: #888; cursor: not-allowed;">❌ Submit Application</button>
<?php else: ?>
    <button type="submit">Submit Application</button>
<?php endif; ?>

        </form>

        <div class="instructions">
            <h4>After applying for a loan, you need to contact admin for approval through the CONTACT US page.</h4>
            <h4>Further discussion will be done through chat.</h4>
        </div>
    </div>
</body>
</html>