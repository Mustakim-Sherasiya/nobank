<?php
require 'db_connect.php';
if (isset($_POST['user_id'])) {
    $stmt = $pdo->prepare("UPDATE users SET is_blocked = 0 WHERE id = ?");
    $stmt->execute([$_POST['user_id']]);
    header("Location: admin_user_view.php?user_id=" . $_POST['user_id']);
    exit;
}
