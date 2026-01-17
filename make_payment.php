<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Check if sender is blocked before proceeding with any payment logic
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT is_blocked FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($user && $user['is_blocked']) {
    echo "<div class='error'>❌ Your account is blocked. You cannot make payments.</div>";
    exit;
}


include 'user_navbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment | No Bank</title>
    <style>
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .payment-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #16213e;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        h2 {
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        h3 {
            color: #ffffff;
            margin: 1.5rem 0;
            font-size: 1.3rem;
        }
        
        .balance-display {
            color: #4cc9f0;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .atm-link {
            display: inline-block;
            background-color: #0f3460;
            color: #4cc9f0;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            margin: 1rem 0;
            transition: all 0.3s;
        }
        
        .atm-link:hover {
            background-color: #4cc9f0;
            color: #16213e;
        }
        
        hr.divider {
            border: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, #0f3460, transparent);
            margin: 1.5rem 0;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #b8b8b8;
            font-size: 1rem;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            background-color: #0f3460;
            border: 1px solid #2d4059;
            border-radius: 8px;
            color: #ffffff;
            font-size: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #4cc9f0;
            box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.2);
        }
        
        button[type="submit"] {
            background-color: #4cc9f0;
            color: #16213e;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 1rem;
            transition: background-color 0.3s;
        }
        
        button[type="submit"]:hover {
            background-color: #3aa8d8;
        }
        
        #message {
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 8px;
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
    </style>
</head>
<body>
    <div class="payment-container">
        <h2>Make a Payment</h2>

        <?php
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit();
        }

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

        <h3>Your Account Balance: <span class="balance-display">₹<?php echo number_format($account['balance'], 2); ?></span></h3>
        <a href="make_payment_atm.php" class="atm-link">💳 Make ATM Payment</a>
        
        <hr class="divider">

        <div id="message"></div>

        <form id="paymentForm">
            <label>Recipient Email or Account Number:</label>
            <input type="text" name="identifier" required>

            <label>Amount:</label>
            <input type="number" name="amount" step="0.01" required>

            <button type="submit">Send Payment</button>
        </form>
    </div>

    <script>
    document.getElementById("paymentForm").addEventListener("submit", function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const messageDiv = document.getElementById("message");
        
        // Clear previous message
        messageDiv.innerHTML = "";
        messageDiv.className = "";
        
        fetch("process_payment.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(data => {
            messageDiv.innerHTML = data;
            messageDiv.className = data.toLowerCase().includes("success") ? "success" : "error";
            this.reset();
        })
        .catch(error => {
            messageDiv.innerHTML = "Payment failed. Please try again.";
            messageDiv.className = "error";
        });
    });
    </script>
</body>
</html>