<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("<div class='error-message'>Access denied. Please login.</div>");
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';
 include 'user_navbar.php';
// Check if user already has a card
$stmt = $pdo->prepare("SELECT * FROM atm_cards WHERE user_id = ?");
$stmt->execute([$user_id]);
$card = $stmt->fetch();

// If no card, check if request is pending
if (!$card) {
    $stmt = $pdo->prepare("SELECT * FROM atm_requests WHERE user_id = ? AND status = 'pending'");
    $stmt->execute([$user_id]);
    $pending = $stmt->fetch();

    // Handle request submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_card'])) {
        if (!$pending) {
            $stmt = $pdo->prepare("INSERT INTO atm_requests (user_id, status) VALUES (?, 'pending')");
            $stmt->execute([$user_id]);
            $success = "✅ Your ATM card request has been submitted!";
        } else {
            $error = "⚠️ You already have a pending request.";
        }
    }
}

// Get user details for card
$stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATM Card | No Bank</title>
    <style>
        :root {
            --primary: #4cc9f0;
            --dark-blue: #16213e;
            --darker-blue: #0f3460;
            --background: #1a1a2e;
            --error: #f05454;
            --success: #4cc9f0;
        }
        
        body {
            background-color: var(--background);
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        /* Improved Navbar */
        .navbar {
            background-color: var(--dark-blue);
            padding: 1rem 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .nav-links {
            display: flex;
            gap: 1.5rem;
        }
        
        .nav-links a {
            color: var(--primary);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-links a:hover {
            background-color: rgba(76, 201, 240, 0.1);
        }
        
        /* ATM Card Design */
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
        
        /* Responsive Grid */
        .card-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .card-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Other Styles */
        .success-message, .error-message, .info-message {
            padding: 1rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }
        
        .success-message {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }
        
        .error-message {
            background-color: rgba(240, 84, 84, 0.1);
            color: var(--error);
        }
        
        .info-message {
            background-color: var(--dark-blue);
            text-align: center;
        }
        
        button {
            background-color: var(--primary);
            color: var(--dark-blue);
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        button:hover {
            background-color: #3aa8d8;
        }
        
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
        }
        
        .details-table th, .details-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--darker-blue);
        }
        
        .details-table th {
            background-color: var(--darker-blue);
            color: #ffffff;
        }
        
        .status-active {
            color: var(--success);
        }
        
        .status-blocked {
            color: var(--error);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Improved Navbar -->
        <nav class="navbar">
            <h2>🧾 ATM Card Services</h2>
            <div class="nav-links">
                <a href="make_payment_atm.php">💳 Make Payment</a>
                <a href="atm_history.php">📜 Payment History</a>
                <a href="user_dashboard.php">🏠 Dashboard</a>
            </div>
        </nav>

        <?php if ($success): ?>
            <div class="success-message"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error-message"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($card): ?>
            <div class="card-grid">
                <!-- Front of Card -->
                <div class="atm-card">
                    <div class="card-header">
                        <div class="card-logo">NO BANK</div>
                        <div class="card-type">VIRTUAL CARD</div>
                    </div>
                    <div class="card-number"><?= chunk_split($card['card_number'], 4, ' ') ?></div>
                    <div class="card-details">
                        <div class="card-holder"><?= strtoupper($user['full_name'] ?? 'CARD HOLDER') ?></div>
                        <div class="card-expiry">EXP: <?= $card['expiry_date'] ?></div>
                    </div>
                    <div class="card-cvv">CVV: <?= $card['cvv'] ?></div>
                </div>
                
                <!-- Back of Card -->
                <div class="atm-card-back">
                    <div class="magnetic-strip"></div>
                    <div class="signature-strip">AUTHORIZED SIGNATURE</div>
                    <div class="cvv-display">SECURITY CODE: <?= $card['cvv'] ?></div>
                </div>
            </div>

            <!-- Card Details Table -->
            <table class="details-table">
                <thead>
                    <tr>
                        <th>Detail</th>
                        <th>Value</th>
                        <th>Security</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Card Number</td>
                        <td><?= chunk_split($card['card_number'], 4, ' ') ?></td>
                        <td>Never share publicly</td>
                    </tr>
                    <tr>
                        <td>Expiry Date</td>
                        <td><?= $card['expiry_date'] ?></td>
                        <td>Required for transactions</td>
                    </tr>
                    <tr>
                        <td>CVV</td>
                        <td><?= $card['cvv'] ?></td>
                        <td>Never share with anyone</td>
                    </tr>
                    <tr>
                        <td>PIN</td>
                        <td><?= $card['pin'] ?></td>
                        <td>Memorize and destroy</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td class="<?= $card['is_blocked'] ? 'status-blocked' : 'status-active' ?>">
                            <?= $card['is_blocked'] ? '❌ Blocked' : '✅ Active' ?>
                        </td>
                        <td>Issued on <?= $card['created_at'] ?></td>
                    </tr>
                </tbody>
            </table>
            
            <div class="info-message">
                <p>🔐 For security reasons, never share your card details with anyone.</p>
                <p>❌ Report lost/stolen cards immediately.</p>
            </div>
        <?php elseif (isset($pending) && $pending): ?>
            <div class="info-message">
                <p>⏳ Your ATM card request is pending approval.</p>
                <p>We'll notify you once your virtual card is ready.</p>
            </div>
        <?php else: ?>
            <div class="info-message">
                <p>❌ You don't have an ATM card yet.</p>
                <form method="POST">
                    <button type="submit" name="request_card">📝 Request Virtual ATM Card</button>
                </form>
                <p style="margin-top: 1rem;">Virtual cards are issued instantly upon approval.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>