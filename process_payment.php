<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_email'])) {
    echo "Unauthorized access.";
    exit;
}

$sender_email = $_SESSION['user_email'];
$identifier = trim($_POST['identifier'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);

if ($identifier === '' || $amount <= 0) {
    echo "❌ Invalid input.";
    exit;
}

// Get sender account
$stmt = $pdo->prepare("
    SELECT u.id, u.email, u.is_blocked, a.id AS account_id, a.account_number, a.balance 
    FROM users u 
    JOIN accounts a ON u.id = a.user_id 
    WHERE u.email = ?
");
$stmt->execute([$sender_email]);
$sender = $stmt->fetch();

if (!$sender) {
    echo "❌ Sender not found.";
    exit;
}

if ($sender['is_blocked']) {
    echo "❌ Your account is blocked. You cannot send payments.";
    exit;
}

$sender_id = $sender['id'];
$sender_balance = $sender['balance'];

// Find recipient by email or account number
$stmt = $pdo->prepare("
    SELECT u.id, u.email, u.is_blocked, a.account_number, a.id AS account_id 
    FROM users u 
    JOIN accounts a ON u.id = a.user_id 
    WHERE u.email = ? OR a.account_number = ?
");
$stmt->execute([$identifier, $identifier]);
$recipient = $stmt->fetch();

if (!$recipient) {
    echo "❌ Recipient not found.";
    exit;
}

if ($recipient['id'] == $sender_id) {
    echo "❌ You cannot send money to yourself.";
    exit;
}

if ($recipient['is_blocked']) {
    echo "❌ Recipient account is blocked. You cannot send money to this user.";
    exit;
}

if ($sender_balance < $amount) {
    echo "❌ Insufficient balance.";
    exit;
}

// Record debit transaction for sender
$stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'debit', ?, ?)");
$stmt->execute([$sender_id, $amount, "Sent to {$recipient['email']} (Acc: {$recipient['account_number']})"]);

// Record credit transaction for recipient
$stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'credit', ?, ?)");
$stmt->execute([$recipient['id'], $amount, "Received from {$sender['email']} (Acc: {$sender['account_number']})"]);

// Update balances
$stmt = $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE id = ?");
$stmt->execute([$amount, $sender['account_id']]);

$stmt = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE id = ?");
$stmt->execute([$amount, $recipient['account_id']]);

echo "✅ Payment of ₹$amount successful!";
?>
