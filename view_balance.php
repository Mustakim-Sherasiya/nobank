<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'user_navbar.php';

$user_id = $_SESSION['user_id'];

// Fetch account info
$stmt = $pdo->prepare("SELECT account_number, balance FROM accounts WHERE user_id = ?");
$stmt->execute([$user_id]);
$account = $stmt->fetch();

if (!$account) {
    echo "<p style='color: #f05454;'>Account not found.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Balance | No Bank</title>
    <style>
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            margin: 0;
            line-height: 1.6;
        }
        
        .balance-container {
            background-color: #16213e;
            border-radius: 10px;
            padding: 2rem;
            max-width: 600px;
            margin: 2rem auto;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        h2 {
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            text-align: center;
        }
        
        .balance-info {
            background-color: #0f3460;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .balance-info p {
            margin: 0.8rem 0;
            font-size: 1.1rem;
        }
        
        strong {
            color: #ffffff;
            display: inline-block;
            width: 150px;
        }
        
        .balance-amount {
            color: #4cc9f0;
            font-size: 1.3rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="balance-container">
        <h2>Your Account Balance</h2>
        
        <div class="balance-info">
            <p><strong>Account Number:</strong> <?php echo htmlspecialchars($account['account_number']); ?></p>
            <p><strong>Current Balance:</strong> 
                <span class="balance-amount">₹<?php echo number_format($account['balance'], 2); ?></span>
            </p>
        </div>
    </div>
</body>
</html>