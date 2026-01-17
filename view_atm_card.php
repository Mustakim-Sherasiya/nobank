<?php
require 'db_connect.php';
session_start();
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM atm_cards WHERE user_id = ?");
$stmt->execute([$user_id]);
$card = $stmt->fetch();

if ($card):
?>
    <h2>ATM Card Details</h2>
    <p><strong>Card Number:</strong> <?= $card['card_number'] ?></p>
    <p><strong>Expiry:</strong> <?= $card['expiry_date'] ?></p>
    <p><strong>CVV:</strong> <?= $card['cvv'] ?></p>
    <p><strong>PIN:</strong> <?= $card['pin'] ?></p>
    <p><strong>Cardholder:</strong> <?= $card['cardholder_name'] ?></p>
<?php else: ?>
    <p>No card found.</p>
<?php endif; ?>

