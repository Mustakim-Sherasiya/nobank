<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}
include 'admin_navbar.php';
?>

<h2>📬 All Users Who Sent Messages</h2>

<p><a href="admin_messages.php">⬅  Go Back  </a></p>

<input type="text" id="searchBox" placeholder="🔍 Search user by email..." style="width:300px; padding:6px; margin-bottom:15px;">

<table border="1" cellpadding="8" width="100%" id="userTable">
    <thead>
        <tr style="background-color:#f0f0f0;">
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="userBody">
        <?php
        $stmt = $pdo->query("
            SELECT DISTINCT u.id, u.email
            FROM contact_messages cm
            JOIN users u ON cm.user_id = u.id
            ORDER BY u.email ASC
        ");
        while ($row = $stmt->fetch()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
                <a href="admin_user_chat_threads.php?user_id=<?= $row['id'] ?>" style="color:blue; text-decoration:underline;">
                    👁️ View Chat
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<script>
document.getElementById("searchBox").addEventListener("input", function () {
    const filter = this.value.toLowerCase();
    document.querySelectorAll("#userTable tbody tr").forEach(row => {
        const email = row.cells[0].textContent.toLowerCase();
        row.style.display = email.includes(filter) ? "" : "none";
    });
});
</script>
