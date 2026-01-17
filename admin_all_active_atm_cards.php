<?php
require 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}

include 'admin_navbar.php';
?>

<a href="admin_atm_requests.php">🔙 Go Back</a>
<h2>💳 All Active ATM Card Holders</h2>     

<input type="text" id="searchInput" placeholder="Search by Email or Card Number..." style="padding:5px; width:300px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="admin_user_details.php">👤 Manage It From Here</a>

<br><br>
<div id="resultArea">
    <p>Loading cards...</p>
</div>

<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const keyword = this.value;
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'search_card_ajax.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        document.getElementById('resultArea').innerHTML = this.responseText;
    };
    xhr.send('keyword=' + encodeURIComponent(keyword));
});

// 🟢 Load all cards by default when page loads
window.addEventListener('DOMContentLoaded', function () {
    document.getElementById('searchInput').dispatchEvent(new Event('input'));
});
</script>
