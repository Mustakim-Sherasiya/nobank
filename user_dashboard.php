<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];

include 'user_navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body {
            background-color: #1a1a2e; /* Dark blue matching login page */
            color: #e6e6e6; /* Light text */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            line-height: 1.6;
        }
        
        h2 {
            color: #4cc9f0; /* Light blue accent */
            margin: 20px 0;
            font-size: 24px;
        }
        
        p {
            margin: 10px 0;
            font-size: 16px;
        }
        
        strong {
            color: #ffffff; /* Brighter white for emphasis */
        }
        
        /* Styling for the separator line */
        hr {
            border: 0;
            height: 1px;
            background-color: #0f3460; /* Darker blue */
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h2>Welcome to 𝐍ⱺ 𝐁α𐓣𝗄, <?php echo htmlspecialchars($user_email); ?>!</h2>

    <?php
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    echo '<hr>'; /* Replaced dashed line with styled horizontal rule */
    
    $user_id = $_SESSION['user_id'];
    
    // Fetch account info
    $stmt = $pdo->prepare("SELECT account_number, balance FROM accounts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $account = $stmt->fetch();
    
    if (!$account) {
        echo "<p>Account not found.</p>";
        exit();
    }
    ?>
    
    <h2>Your Account Balance</h2>
    <p><strong>Account Number:</strong> <?php echo htmlspecialchars($account['account_number']); ?></p>
    <p><strong>Current Balance:</strong> ₹<?php echo number_format($account['balance'], 2); ?></p>
</body>
</html>