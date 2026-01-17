<?php
require 'db_connect.php';
session_start();

$request_id = $_GET['request_id'] ?? null;

$stmt = $pdo->prepare("SELECT user_id FROM atm_requests WHERE id = ? AND status = 'pending'");
$stmt->execute([$request_id]);
$request = $stmt->fetch();

if (!$request) {
    die("Invalid or already processed request.");
}

$user_id = $request['user_id'];

// Get full_name
$stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$full_name = $stmt->fetchColumn();

// Generate card
function randCard() { return str_pad(rand(1000000000000000, 9999999999999999), 16, '0', STR_PAD_LEFT); }
function randCVV() { return str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT); }
function randExpiry() { return str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '/' . (date('y') + rand(3,5)); }
function randPIN() { return str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT); }

$card = randCard();
$cvv = randCVV();
$expiry = randExpiry();
$pin = randPIN();

// Insert card
$stmt = $pdo->prepare("INSERT INTO atm_cards (user_id, card_number, cvv, expiry_date, cardholder_name, pin) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$user_id, $card, $cvv, $expiry, $full_name, $pin]);

// Update request
$pdo->prepare("UPDATE atm_requests SET status = 'approved' WHERE id = ?")->execute([$request_id]);

header("Location: admin_atm_requests.php?msg=Approved");
exit();
    