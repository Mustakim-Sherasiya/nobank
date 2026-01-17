<?php
session_start();
require 'db_connect.php';
require 'send_emails.php';

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die("Access denied.");
}

if (!isset($_SESSION['is_master']) || !$_SESSION['is_master']) {
    die("Only the master admin can delete admins.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_id'])) {
    $admin_id = $_POST['admin_id'];

    // Prevent master admin from deleting themselves
    if ($admin_id == 1) {
        die("You cannot delete the master admin.");
    }

    // Get email of the admin being deleted
    $stmt = $pdo->prepare("SELECT email FROM admins WHERE id = ?");
    $stmt->execute([$admin_id]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $email = $admin['email'];

        // Delete the admin
        $delete_stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
        if ($delete_stmt->execute([$admin_id])) {

            // ✅ Send different emails to deleted admin and master admin
            notify_admin_deletion($email, $_SESSION['admin_email']);

            // ✅ Log deletion
            $log_msg = "[" . date("Y-m-d H:i:s") . "] Admin deleted: $email by {$_SESSION['admin_email']}\n";
            file_put_contents('admin_deletions.log', $log_msg, FILE_APPEND);

            // ✅ Redirect back to admin list
            header("Location: admin_admins.php");
            exit;
        } else {
            die("Failed to delete admin.");
        }
    } else {
        die("Admin not found.");
    }
} else {
    die("Invalid request.");
}
?>
