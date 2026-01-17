<?php
$stmt = $pdo->prepare("SELECT * FROM atm_cards WHERE user_id = ?");
$stmt->execute([$user_id]);
$card = $stmt->fetch();
?>

<h3>ATM Card Info</h3>

<?php if (!$card): ?>
    <p>❌ No ATM card has been issued to this user.</p>
<?php else: ?>
    <table border="1" cellpadding="5">
        <tr><th>Card Number</th><th>CVV</th><th>Expiry</th><th>PIN</th><th>Status</th><th>Issued On</th></tr>
        <tr>
            <td><?= $card['card_number'] ?></td>
            <td><?= $card['cvv'] ?></td>
            <td><?= $card['expiry_date'] ?></td>
            <td><?= $card['pin'] ?></td>
            <td><?= $card['is_blocked'] ? '❌ Blocked' : '✅ Active' ?></td>
            <td><?= $card['created_at'] ?></td>
        </tr>
    </table>

    <form method="post" style="margin-top: 10px;">
        <?php if (!$card['is_blocked']): ?>
            <button type="submit" name="block_card">🚫 Block Card</button>
        <?php else: ?>
            <button type="submit" name="unblock_card">✅ Unblock Card</button>
        <?php endif; ?>
    </form>
<?php endif; ?>
            