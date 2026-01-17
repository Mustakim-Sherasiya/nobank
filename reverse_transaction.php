<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['is_admin'])) die("Unauthorized.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transaction_id = $_POST['transaction_id'];
    $user_id = $_POST['user_id'];

    // Fetch original transaction
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ?");
    $stmt->execute([$transaction_id]);
    $t = $stmt->fetch();
    if (!$t) die("Transaction not found.");

    $reverse_type = $t['type'] === 'credit' ? 'debit' : 'credit';
    $description = "Reversal of txn ID {$transaction_id}: " . $t['description'];

    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $reverse_type, $t['amount'], $description]);

    // Update balance in accounts
    $balanceChange = $reverse_type === 'credit' ? $t['amount'] : -$t['amount'];
    $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE user_id = ?")->execute([$balanceChange, $user_id]);

    header("Location: admin_user_details.php?user_id=" . $user_id);
    exit;
}
