<?php
session_start();
require 'db_connect.php';
require 'send_transaction_email.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
    die("❌ You must be logged in.");
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];

// Check if user is blocked
$stmt = $pdo->prepare("SELECT is_blocked FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($user && $user['is_blocked']) {
    die("❌ Your account is blocked. You cannot make ATM payments.<br><br>
    <a href='contact.php'><button style='padding: 10px 20px;'>📨 Contact Admin</button></a>");
}



// Validate required fields
$required = ['card_number', 'cvv', 'expiry_date', 'pin', 'receiver_email', 'amount'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        die("❌ Missing field: $field");
    }
}

$card_number = $_POST['card_number'];
$cvv = $_POST['cvv'];
$expiry_date = $_POST['expiry_date'];
$pin = $_POST['pin'];
$receiver_email = $_POST['receiver_email'];
$amount = floatval($_POST['amount']);
$description = $_POST['description'] ?? "ATM Payment";

// 1. Get ATM card
$stmt = $pdo->prepare("SELECT * FROM atm_cards WHERE user_id = ? AND card_number = ? AND cvv = ? AND expiry_date = ?");
$stmt->execute([$user_id, $card_number, $cvv, $expiry_date]);
$card = $stmt->fetch();

if (!$card) {
    die("❌ Invalid card details.");
}

if ($card['is_blocked']) {
    die("❌ Your ATM card is blocked. Contact admin.<br<br>
    <a href='contact.php'>
    <button style='padding: 10px 20px;'>📨 Contact US</button>
</a>");
}

// 2. Verify PIN
// 2. Verify PIN (Plain text comparison)
if ($pin !== $card['pin']) {

    $attempts = $card['failed_attempts'] + 1;

    if ($attempts >= 3) {
        $pdo->prepare("UPDATE atm_cards SET is_blocked = 1, failed_attempts = 0 WHERE id = ?")
             ->execute([$card['id']]);
             
        send_transaction_email(
            $user_email,
            "🚫 ATM Card Blocked",
            "Your ATM card ending in ****" . substr($card['card_number'], -4) . " has been blocked after 3 wrong PIN attempts."
        );

        die("❌ Card blocked due to 3 wrong PIN attempts.<br><br>
<a href='make_payment_atm.php'>
    <button style='padding: 10px 20px;'>🔁 Try Again</button>
</a>");

    } else {
        $pdo->prepare("UPDATE atm_cards SET failed_attempts = ? WHERE id = ?")
             ->execute([$attempts, $card['id']]);

        die("❌ Wrong PIN. Attempt $attempts of 3.<br><br>
<a href='make_payment_atm.php'>
    <button style='padding: 10px 20px;'>🔁 Try Again</button>
</a>");

    }
}

// 3. Reset failed attempts
$pdo->prepare("UPDATE atm_cards SET failed_attempts = 0 WHERE id = ?")->execute([$card['id']]);

// 4. Check sender balance
$stmt = $pdo->prepare("SELECT * FROM accounts WHERE user_id = ?");
$stmt->execute([$user_id]);
$sender = $stmt->fetch();

if (!$sender || $sender['balance'] < $amount) {
    die("❌ Insufficient balance.");
}

// 5. Get receiver
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_verified = 1");
$stmt->execute([$receiver_email]);
$receiver_user = $stmt->fetch();

if (!$receiver_user) {
    die("❌ Receiver not found or not verified.");
}

// ✅ Block receiver if account is blocked
if ($receiver_user['is_blocked']) {
    die("❌ Receiver's account is blocked. Payment cannot be sent.");
}

$stmt = $pdo->prepare("SELECT * FROM accounts WHERE user_id = ?");
$stmt->execute([$receiver_user['id']]);
$receiver_account = $stmt->fetch();

$pdo->beginTransaction();

try {

    // 6. Debit from sender
    $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE user_id = ?")
         ->execute([$amount, $user_id]);
    $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description, is_reversal, reversed, created_at)
                   VALUES (?, 'debit', ?, ?, 0, 0, NOW())")
         ->execute([$user_id, $amount, "ATM Payment to $receiver_email"]);

    // 7. Credit to receiver
    $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE user_id = ?")
         ->execute([$amount, $receiver_user['id']]);
    $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description, is_reversal, reversed, created_at)
                   VALUES (?, 'credit', ?, ?, 0, 0, NOW())")
         ->execute([$receiver_user['id'], $amount, "Received from ATM - $user_email"]);

    $pdo->commit();

    // 8. Email notifications
    send_transaction_email($user_email, "💰 ATM Payment Sent", "You sent ₹$amount to $receiver_email via your ATM card.");
    send_transaction_email($receiver_email, "🎉 Payment Received", "You received ₹$amount from an ATM card payment.");
   
    echo "✅ Payment successful.";
  echo "<script>setTimeout(() => { window.location.href = 'view_transactions.php'; }, 2000);</script>";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "❌ Error: " . $e->getMessage();
}
?>
