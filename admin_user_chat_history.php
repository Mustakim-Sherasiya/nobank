<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<?php include 'admin_navbar.php'; ?>

<h2>📂 All User Chat Threads</h2>

<p><a href="admin_messages.php">⬅  Go Back  </a></p>

<input type="text" id="searchBox" placeholder="Search by user email..." style="width:300px; padding:5px;">
<br><br>

<table border="1" cellpadding="6" width="100%" id="chatTable">
    <thead>
        <tr>
            <th>User Email</th>
            <th>Subject</th>
            <th>Latest Message</th>
            <th>Date</th>
            <th>View</th>
        </tr>
    </thead>
    <tbody id="chatBody">
        <?php
        $stmt = $pdo->query("
            SELECT cm.user_id, u.email, cm.subject, MAX(cm.created_at) as last_date, MAX(cm.message) as last_msg
            FROM contact_messages cm
            JOIN users u ON cm.user_id = u.id
            GROUP BY cm.user_id, cm.subject
            ORDER BY last_date DESC
        ");
        while ($row = $stmt->fetch()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['last_msg']) ?></td>
            <td><?= $row['last_date'] ?></td>
            <td>
                <a href="admin_chat_thread.php?user_id=<?= $row['user_id'] ?>&subject=<?= urlencode($row['subject']) ?>">View</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<script>
document.getElementById("searchBox").addEventListener("input", function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll("#chatTable tbody tr");

    rows.forEach(row => {
        const email = row.cells[0].textContent.toLowerCase();
        row.style.display = email.includes(filter) ? "" : "none";
    });
});
</script>
