<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if user is blocked
$stmt = $pdo->prepare("SELECT is_blocked FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($user && $user['is_blocked']) {
    echo "<div class='error-message'>❌ Your account is blocked. ATM payments are not allowed.</div>";
    exit;
}

include 'user_navbar.php';
?>
<br>
<?php
// Get user's ATM card
$stmt = $pdo->prepare("SELECT * FROM atm_cards WHERE user_id = ?");
$stmt->execute([$user_id]);
$card = $stmt->fetch();

if (!$card) {
    die("<div class='error-message'>❌ You do not have an ATM card issued.</div>");
}

// Get user's full name for card display
$user_stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch();
$full_name = $user['full_name'] ?? 'CARDHOLDER NAME';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATM Payment | No Bank</title>
    <style>
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            line-height: 1.6;
            margin: 0;
        }
        
        .page-container {
            display: flex;
            max-width: 1200px;
            margin: 0 auto;
            gap: 2rem;
        }
        
        .card-section {
            flex: 1;
            background-color: #16213e;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            height: fit-content;
        }
        
        .form-section {
            flex: 1;
            background-color: #16213e;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .back-link {
            display: inline-block;
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: #3aa8d8;
            text-decoration: underline;
        }
        
        h2 {
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        /* Realistic ATM Card Styles */
        .atm-card {
            background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
            width: 360px;
            height: 220px;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            color: white;
            font-family: 'Courier New', monospace;
        }
        
        .atm-card::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }
        
        .card-logo {
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .card-type {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .card-number {
            font-size: 1.2rem;
            letter-spacing: 2px;
            margin: 1.5rem 0;
            text-align: center;
            font-family: 'Courier New', monospace;
        }
        
        .card-details {
            display: flex;
            justify-content: space-between;
            margin-top: 1.5rem;
        }
        
        .card-holder {
            font-size: 0.9rem;
            text-transform: uppercase;
        }
        
        .card-expiry {
            font-size: 0.9rem;
        }
        
        .card-cvv {
            position: absolute;
            right: 1.5rem;
            bottom: 1.5rem;
            background: rgba(0,0,0,0.3);
            padding: 0.3rem 0.6rem;
            border-radius: 4px;
            font-size: 0.8rem;
        }
        
        /* Card Back Design */
        .atm-card-back {
            background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
            width: 360px;
            height: 220px;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            color: white;
        }
        
        .magnetic-strip {
            height: 40px;
            background: #000;
            margin-top: 1.5rem;
        }
        
        .signature-strip {
            height: 30px;
            background: #fff;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            padding-left: 10px;
            color: #000;
            font-size: 0.8rem;
        }
        
        .cvv-display {
            text-align: right;
            margin-top: 1rem;
            padding-right: 1rem;
        }
        
        /* Form Styles */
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
            transition: all 0.3s;
        }
        
        button[type="submit"]:hover {
            background-color: #3aa8d8;
        }
        
        .error-message {
            color: #f05454;
            background-color: rgba(240, 84, 84, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin: 1.5rem 0;
            text-align: center;
        }
        
        .status-active {
            color: #4cc9f0;
        }
        
        .status-blocked {
            color: #f05454;
        }
        
        .card-info-text {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #b8b8b8;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <!-- Left Column - Card Details -->
        <div class="card-section">
            <a href="make_payment.php" class="back-link">⬅ Go Back</a>
            <h2>💳 ATM Payment</h2>
            
            <!-- Front of Card -->
            <div class="atm-card">
                <div class="card-header">
                    <div class="card-logo">NO BANK</div>
                    <div class="card-type">VIRTUAL CARD</div>
                </div>
                <div class="card-number"><?= chunk_split($card['card_number'], 4, ' ') ?></div>
                <div class="card-details">
                    <div class="card-holder"><?= strtoupper($full_name) ?></div>
                    <div class="card-expiry">EXP: <?= $card['expiry_date'] ?></div>
                </div>
                <div class="card-cvv">CVV: <?= $card['cvv'] ?></div><br><br>
                <p>PIN: <?= $card['pin'] ?></p>
            </div>
            
            <!-- Back of Card -->
            
            
            <div class="card-info-text">
                <h3>Status: <span class="<?= $card['is_blocked'] ? 'status-blocked' : 'status-active' ?>">
                    <?= $card['is_blocked'] ? '❌ Blocked' : '✅ Active' ?>
                </span></p>
                <p>PIN: <?= $card['pin'] ?></p>
            </div>
        </div>

        <!-- Right Column - Payment Form -->
        <div class="form-section">
            <form method="POST" action="make_payment_atm_process.php">
                <label>🔐 Enter PIN:</label>
                <input type="password" name="pin" required>

                <label>📧 Receiver Email:</label>
                <input type="email" name="receiver_email" required>

                <label>💰 Amount:</label>
                <input type="number" name="amount" step="0.01" required>

                <label>📝 Description (optional):</label>
                <input type="text" name="description">

                <input type="hidden" name="card_number" value="<?= htmlspecialchars($card['card_number']) ?>">
                <input type="hidden" name="cvv" value="<?= htmlspecialchars($card['cvv']) ?>">
                <input type="hidden" name="expiry_date" value="<?= htmlspecialchars($card['expiry_date']) ?>">

                <button type="submit" id="payBtn">💳 Make Payment</button>
            </form>
        </div>
    </div>

    <script>
        document.querySelector("form").addEventListener("submit", function() {
            const payBtn = document.getElementById("payBtn");
            payBtn.disabled = true;
            payBtn.innerHTML = "⏳ Processing...";
            payBtn.style.opacity = "0.8";
        });
    </script>
</body>
</html>