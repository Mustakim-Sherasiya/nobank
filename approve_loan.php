<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die("Access denied.");
}

if (!isset($_GET['loan_id'])) {
    die("No loan ID provided.");
}

$loan_id = intval($_GET['loan_id']);

// Step 1: Get loan details
$stmt = $pdo->prepare("SELECT * FROM loans WHERE id = ?");
$stmt->execute([$loan_id]);
$loan = $stmt->fetch();

if (!$loan || $loan['status'] !== 'pending') {
    die("Invalid or already approved/rejected loan.");
}

$user_id = $loan['user_id'];
$amount = $loan['amount'];

// Step 2: Approve the loan
$stmt = $pdo->prepare("UPDATE loans SET status = 'approved' WHERE id = ?");
$stmt->execute([$loan_id]);

// Step 3: Credit user's account
$stmt = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE user_id = ?");
$stmt->execute([$amount, $user_id]);

// Step 4: Log transaction
$stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'credit', ?, ?)");
$stmt->execute([$user_id, $amount, "Loan credited to user"]);

echo "✅ ₹$amount credited to user account for loan approval.";
echo "<br><a href='admin_loans.php'>⬅ Back to Loan Requests</a>";
?>
