<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['admin_email'])) {
    header("Location: login.php");
    exit();
}
?>
<h2>Loan Applications - No Bank</h2>
<?php 
include 'admin_navbar.php';


// Handle approve/reject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loan_id'], $_POST['action'])) {
    $loan_id = intval($_POST['loan_id']);
    $action = $_POST['action'];

    if ($action === 'approve') {
        // 1. Get loan info
        $stmt = $pdo->prepare("SELECT * FROM loans WHERE id = ?");
        $stmt->execute([$loan_id]);
        $loan = $stmt->fetch();

        if ($loan && $loan['status'] === 'pending') {
            $user_id = $loan['user_id'];
            $amount = $loan['amount'];

            // 2. Update loan status
            $stmt = $pdo->prepare("UPDATE loans SET status = 'approved' WHERE id = ?");
            $stmt->execute([$loan_id]);

            // 3. Credit user's account
            $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE user_id = ?");
            $stmt->execute([$amount, $user_id]);

            // 4. Add transaction
            $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'credit', ?, ?)");
            $stmt->execute([$user_id, $amount, 'Loan approved and credited']);
        }
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE loans SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$loan_id]);
    }
}

// Fetch all loan applications with user info
$stmt = $pdo->query("
    SELECT loans.*, users.full_name, users.email
    FROM loans
    JOIN users ON loans.user_id = users.id
    ORDER BY loans.created_at DESC
");
$loans = $stmt->fetchAll();
?>



<?php if (count($loans) === 0): ?>
    <p>No loan requests found.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>User</th>
            <th>Email</th>
            <th>Amount</th>
            <th>Purpose</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php foreach ($loans as $loan): ?>
            <tr>
                <td><?php echo htmlspecialchars($loan['full_name']); ?></td>
                <td><?php echo htmlspecialchars($loan['email']); ?></td>
                <td>₹<?php echo number_format($loan['amount'], 2); ?></td>
                <td><?php echo htmlspecialchars($loan['purpose']); ?></td>
                <td><?php echo htmlspecialchars($loan['status']); ?></td>
                <td><?php echo $loan['created_at']; ?></td>
                <td>
                    <?php if ($loan['status'] === 'pending'): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="loan_id" value="<?php echo $loan['id']; ?>">
                            <button name="action" value="approve">Approve</button>
                            <button name="action" value="reject">Reject</button>
                        </form>
                    <?php else: ?>
                        <em><?php echo ucfirst($loan['status']); ?></em>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
