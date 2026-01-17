<?php
?>
<style>
    nav {
        background-color: #2c3e50;
        padding: 12px 20px;
        display: flex;
        gap: 15px;
        overflow-x: auto;
        white-space: nowrap;
        box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        font-family: Arial, sans-serif;
    }

    nav a {
        color: white;
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }

    nav a:hover {
        background-color: #1abc9c;
        color: #fff;
    }
</style>

<nav>
    <a href="admin_dashboard.php">Registered Users</a>
    <a href="admin_user_details.php">Manage Users</a>
    <a href="admin_loans.php">Loan Requests</a>
    <a href="admin_messages.php">Contact Messages</a>
    <a href="admin_transactions.php">Transactions</a>
    <a href="admin_atm_requests.php">ATM Managements</a>
    <a href="admin_blocked_users.php">Blocked Users</a>
    <a href="admin_account_recovery.php">Account Recovery</a>
    <a href="admin_admins.php">Admins</a>
    <a href="logout.php">Logout</a>
</nav>





<!-- <?php
?>
<nav>
    
    <a href="admin_dashboard.php">Registered Users</a> |
    <a href="admin_user_details.php">Manage Users</a> |
    <a href="admin_loans.php">Loan Requests</a> |
    <a href="admin_messages.php">Contact Messages</a> |
    <a href="admin_transactions.php">Transactions</a> |
    <a href="admin_atm_requests.php">ATM Requests</a> |
    <a href="admin_blocked_users.php">Blocked Users</a> |
    <a href="admin_account_recovery.php">Account Recovery</a> |
    <a href="admin_admins.php">Admins</a> |
    <a href="logout.php">Logout</a>
</nav> -->






<!-- aadmin_navbar.php
<nav style="
    background: linear-gradient(to right, rgb(30, 75, 98), rgb(0, 0, 0));
    padding: 15px 20px;
    box-shadow: 0 4px 15px rgba(214, 6, 6, 0.49);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    border-radius: 0 0 10px 10px;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 20px;
">
<a href="admin_account_recovery.php">🔓 Account Recovery Requests</a>

    <a href="admin_dashboard.php"
     style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">🏠 Registered Users</a>|
    <a href="admin_user_details.php" style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">👤 Manage Users</a>|
    <a href="admin_loans.php" style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">💰 Loan Requests</a>|
    <a href="admin_messages.php" style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">📩 Contact Messages</a>|
    <a href="admin_transactions.php" style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">💳 Transactions</a>|
    <a href="admin_atm_requests.php" style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">🏧 ATM Requests</a>|
    <a href="admin_blocked_users.php" style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">❌Blocked Users</a>|
    <a href="admin_admins.php" style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">🔐 Admin Accounts</a>
    <a href="logout.php" style="
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    ">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|--|--|🚪 Logout |--|--|</a>
</nav> -->


