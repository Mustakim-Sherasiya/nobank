<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'user_navbar.php';


$user_id = $_SESSION['user_id'];
?>
<br><br>
<?php
// First fetch account info at the beginning
$account_stmt = $pdo->prepare("SELECT account_number, balance FROM accounts WHERE user_id = ?");
$account_stmt->execute([$user_id]);
$account = $account_stmt->fetch();

// Then fetch transactions
$stmt = $pdo->prepare("SELECT type, amount, description, created_at FROM transactions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions | No Bank</title>
    <style>
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            margin: 0;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        h2 {
            color: #4cc9f0;
            margin: 1.5rem 0;
            font-size: 1.8rem;
        }
        
        .balance-info {
            background-color: #16213e;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .balance-info p {
            margin: 0;
            font-size: 1.1rem;
        }
        
        strong {
            color: #ffffff;
        }
        
        .balance-amount {
            color: #4cc9f0;
            font-weight: bold;
        }
        
        hr.divider {
            border: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, #0f3460, transparent);
            margin: 2rem 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background-color: #16213e;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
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
        
        .no-transactions {
            background-color: #16213e;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            color: #b8b8b8;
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
        <?php if (!$account): ?>
            <div class="error-message">
                <p>Account not found.</p>
            </div>
        <?php else: ?>
            <div class="balance-info">
                <h2>Your Account Balance</h2>
                <p><strong>Current Balance:</strong> 
                    <span class="balance-amount">₹<?php echo number_format($account['balance'], 2); ?></span>
                </p>
            </div>
            
            <hr class="divider">
            
            <h2>Your Transactions</h2>
            
            <?php if (count($transactions) === 0): ?>
                <div class="no-transactions">
                    <p>No transactions found.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $tx): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($tx['type']); ?></td>
                                <td class="<?php echo $tx['type'] === 'credit' ? 'credit' : 'debit'; ?>">
                                    <?php echo ($tx['type'] === 'debit' ? '-' : '+') . '₹' . number_format($tx['amount'], 2); ?>
                                </td>
                                <td><?php echo htmlspecialchars($tx['description']); ?></td>
                                <td><?php echo date('d M Y h:i A', strtotime($tx['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>