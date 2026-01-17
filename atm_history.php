<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'user_navbar.php';

$user_id = $_SESSION['user_id'];

// Get user's ATM card
$stmt = $pdo->prepare("SELECT * FROM atm_cards WHERE user_id = ?");
$stmt->execute([$user_id]);
$card = $stmt->fetch();

// Get ATM transactions
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? AND description LIKE 'ATM%' ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATM History | No Bank</title>
    <style>
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .back-link {
            display: inline-block;
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.3s;
        }
        
        .back-link:hover {
            background-color: rgba(76, 201, 240, 0.1);
            text-decoration: underline;
        }
        
        h2 {
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        h3 {
            color: #ffffff;
            margin: 2rem 0 1rem;
            font-size: 1.4rem;
        }
        
        .card-info {
            background-color: #16213e;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid #0f3460;
        }
        
        .card-info p {
            margin: 0.8rem 0;
            font-size: 1.1rem;
        }
        
        strong {
            color: #ffffff;
        }
        
        .status-active {
            color: #4cc9f0;
        }
        
        .status-blocked {
            color: #f05454;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background-color: #16213e;
            border-radius: 10px;
            overflow: hidden;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #0f3460;
        }
        
        th {
            background-color: #0f3460;
            color: #ffffff;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: rgba(76, 201, 240, 0.05);
        }
        
        .credit {
            color: #4cc9f0;
        }
        
        .debit {
            color: #f05454;
        }
        
        .no-data {
            background-color: #16213e;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            color: #b8b8b8;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="request_atm_button.php" class="back-link">⬅ Go Back</a>
        
        <h2>💳 ATM Card Info</h2>
        
        <?php if (!$card): ?>
            <div class="no-data">
                <p>No ATM card issued.</p>
            </div>
        <?php else: ?>
            <div class="card-info">
                <p><strong>Card:</strong> **** **** **** <?= substr($card['card_number'], -4) ?></p>
                <p><strong>Status:</strong> 
                    <span class="<?= $card['is_blocked'] ? 'status-blocked' : 'status-active' ?>">
                        <?= $card['is_blocked'] ? '❌ Blocked' : '✅ Active' ?>
                    </span>
                </p>
                <p><strong>Expiry:</strong> <?= $card['expiry_date'] ?></p>
            </div>
        <?php endif; ?>

        <h3>🧾 ATM Transactions</h3>
        
        <?php if (!$transactions): ?>
            <div class="no-data">
                <p>No ATM transactions found.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><?= $t['type'] ?></td>
                            <td class="<?= $t['type'] === 'credit' ? 'credit' : 'debit' ?>">
                                ₹<?= number_format($t['amount'], 2) ?>
                            </td>
                            <td><?= htmlspecialchars($t['description']) ?></td>
                            <td><?= date('d M Y h:i A', strtotime($t['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>