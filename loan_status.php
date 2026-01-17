<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_email'])) {
    echo "<div class='error-message'>Unauthorized access.</div>";
    exit;
}

$user_email = $_SESSION['user_email'];

// Get user ID
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$user_email]);
$user = $stmt->fetch();

if (!$user) {
    echo "<div class='error-message'>User not found.</div>";
    exit;
}

$user_id = $user['id'];

include 'user_navbar.php';
// Fetch user's loan applications
$stmt = $pdo->prepare("SELECT amount, purpose, status, created_at FROM loans WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$loans = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Status | No Bank</title>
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
        
        h2 {
            color: #4cc9f0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        .back-link {
            display: inline-block;
            color: #4cc9f0;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            transition: all 0.3s;
        }
        
        .back-link:hover {
            background-color: rgba(76, 201, 240, 0.1);
            text-decoration: underline;
        }
        
        .no-loans {
            background-color: #16213e;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            color: #b8b8b8;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background-color: #16213e;
            border-radius: 8px;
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
        
        .status-pending {
            color: #ffcc00;
        }
        
        .status-approved {
            color: #4cc9f0;
        }
        
        .status-rejected {
            color: #f05454;
        }
        
        .error-message {
            color: #f05454;
            background-color: rgba(240, 84, 84, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Loan Status</h2>
        <a href="apply_loan.php" class="back-link">⬅ Go Back</a>

        <?php if (count($loans) === 0): ?>
            <div class="no-loans">
                <p>You have not applied for any loans yet.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Amount</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($loans as $loan): ?>
                        <tr>
                            <td>₹<?= number_format($loan['amount'], 2) ?></td>
                            <td><?= htmlspecialchars($loan['purpose']) ?></td>
                            <td class="status-<?= strtolower($loan['status']) ?>">
                                <?= ucfirst($loan['status']) ?>
                            </td>
                            <td><?= date('d M Y h:i A', strtotime($loan['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>