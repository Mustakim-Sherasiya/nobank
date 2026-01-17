<?php
require 'db_connect.php';
session_start();

$admin_email = $_SESSION['admin_email'] ?? null;
if (!$admin_email) {
    header("Location: admin_login.php");
    exit();
}
?>
<h2>ATM Management</h2>
<?php
include 'admin_navbar.php';

// Handle AJAX search
if (isset($_GET['ajax_search'])) {
    $search = '%' . $_GET['ajax_search'] . '%';
    $stmt = $pdo->prepare("SELECT atm_requests.id, users.full_name, users.email, atm_requests.created_at FROM atm_requests JOIN users ON atm_requests.user_id = users.id WHERE atm_requests.status = 'pending' AND (users.email LIKE ? OR EXISTS (SELECT 1 FROM atm_cards WHERE atm_cards.user_id = users.id AND atm_cards.card_number LIKE ?)) ORDER BY atm_requests.created_at DESC");
    $stmt->execute([$search, $search]);
    echo json_encode($stmt->fetchAll());
    exit();
}

// Fetch all pending
$stmt = $pdo->query("SELECT atm_requests.id, users.full_name, users.email, atm_requests.created_at FROM atm_requests JOIN users ON atm_requests.user_id = users.id WHERE atm_requests.status = 'pending' ORDER BY atm_requests.created_at DESC");
$requests = $stmt->fetchAll();
?>

<h2>Pending ATM Requests</h2>

<a href="admin_all_atm_history.php">📜 View All ATM History</a>|---|---|---|<a href="admin_all_active_atm_cards.php"><button>💳 All ATM Holders</button></a>|---|---|---|<a href="admin_atm_all_history.php"><button>💳 All ATM Transactions</button></a>

<br><br>

<table border="1" id="requestsTable">
    <thead>
        <tr><th>User</th><th>Email</th><th>Requested On</th><th>Actions</th><th>History</th></tr>
    </thead>
    <tbody>
    <?php foreach ($requests as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                 <a href="approve_card.php?request_id=<?= $row['id'] ?>">Approve</a> | 
                  <a href="reject_card.php?request_id=<?= $row['id'] ?>">Reject</a> | 
                 <a href="admin_atm_history.php?email=<?= urlencode($row['email']) ?>">📜 History</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<script>
document.getElementById("searchInput").addEventListener("input", function () {
    const query = this.value.trim();
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "?ajax_search=" + encodeURIComponent(query), true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            const rows = JSON.parse(xhr.responseText);
            const tbody = document.querySelector("#requestsTable tbody");
            tbody.innerHTML = "";
            rows.forEach(row => {
                tbody.innerHTML += `
                    <tr>
                        <td>${row.full_name}</td>
                        <td>${row.email}</td>
                        <td>${row.created_at}</td>
                        <td>
                            <a href="approve_card.php?request_id=${row.id}">Approve</a> |
                            <a href="reject_card.php?request_id=${row.id}">Reject</a>
                        </td>
                        <td>
                            <a href="admin_atm_history.php?email=${encodeURIComponent(row.email)}">📜 History</a>
                        </td>
                    </tr>
                `;
            });
        }
    };
    xhr.send();
});
</script>