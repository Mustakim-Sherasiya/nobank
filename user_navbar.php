<!-- <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// add this line at top for include navbar// include 'user_navbar.php';
?>

<?php if (isset($_SESSION['user_id'])): ?>
<style>
    nav {
        background-color: #16213e;
        padding: 15px 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        border-bottom: 1px solid #0f3460;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    nav a {
        color: #b8b8b8;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        border-radius: 5px;
    }
    
    nav a:hover {
        color: #4cc9f0;
        background-color: rgba(76, 201, 240, 0.1);
        text-decoration: none;
    }
    
    /* Vertical separator (|) styling */
    nav {
        color: #2d4059;
    }
</style>

<nav>
    <a href="user_dashboard.php">Dashboard</a> |
    <a href="view_balance.php">View Balance</a> |
    <a href="view_transactions.php">Transactions</a> |
    <a href="make_payment.php">Make Payment</a> |
    <a href="apply_loan.php">Apply for Loan</a> |
    <a href="request_atm_button.php">ATM Card</a> |
    <a href="contact.php">Contact Us</a> |
    <a href="profile.php">Profile</a>
</nav>
<?php endif; ?> -->

<!-- <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php if (isset($_SESSION['user_id'])): ?>
<style>
    nav {
        background-color: #4cc9f0; /* Light blue background */
        padding: 15px 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        transition: background-color 0.3s ease; /* Smooth transition */
    }
    
    nav:hover {
        background-color: #3aa8d8; /* Darker blue when cursor is near */
    }
    
    nav a {
        color: #16213e; /* Dark blue text */
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 12px;
        font-size: 15px;
        font-weight: 600;
        transition: all 0.3s ease;
        border-radius: 5px;
    }
    
    nav a:hover {
        color: #ffffff; /* White text on hover */
        background-color: rgba(22, 33, 62, 0.2); /* Semi-transparent dark */
    }
    
    /* Vertical separator (|) styling */
    nav {
        color: rgba(22, 33, 62, 0.5); /* Dark blue with transparency */
    }
</style>

<nav>
    <a href="user_dashboard.php">Dashboard</a> |
    <a href="view_balance.php">View Balance</a> |
    <a href="view_transactions.php">Transactions</a> |
    <a href="make_payment.php">Make Payment</a> |
    <a href="apply_loan.php">Apply for Loan</a> |
    <a href="request_atm_button.php">ATM Card</a> |
    <a href="contact.php">Contact Us</a> |
    <a href="profile.php">Profile</a>
</nav>
<?php endif; ?> -->

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'db_connect.php';

$is_blocked = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT is_blocked FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $is_blocked = $user && $user['is_blocked'];
}
?>

<?php if (isset($_SESSION['user_id'])): ?>
<style>
    nav {
        background: linear-gradient(to right, rgb(30, 75, 98), rgb(0, 0, 0));
        padding: 15px 20px;
        box-shadow: 0 4px 15px rgba(214, 6, 6, 0.49);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        transition: background-color 0.3s ease;
        border-radius: 0 0 10px 10px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }

    nav a {
        color: #ffffff;
        text-decoration: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
    }

    nav a:hover {
        background: #16213e;
        color: #ffffff;
    }

    nav a.active {
        background: rgb(102, 171, 192);
        color: #ffffff;
    }

    nav span.separator {
        color: #16213e;
    }

    .disabled-link {
        color: #888;
        cursor: not-allowed;
        text-decoration: none;
        pointer-events: none;
        margin: 0 10px;
        padding: 8px 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
    }

    .blocked-blink {
        margin-left: 25px;
        color: #f05454;
        font-weight: bold;
        font-size: 20px;
        animation: blinkAnim 1.5s infinite;
        background-color: rgba(240, 84, 84, 0.15);
        padding: 6px 12px;
        border-radius: 8px;
        pointer-events: none;
    }

    @keyframes blinkAnim {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }
</style>

<nav>
    <a href="user_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'user_dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    <span class="separator">|</span>

    <a href="view_balance.php" class="<?= basename($_SERVER['PHP_SELF']) == 'view_balance.php' ? 'active' : '' ?>">View Balance</a>
    <span class="separator">|</span>

    <a href="view_transactions.php" class="<?= basename($_SERVER['PHP_SELF']) == 'view_transactions.php' ? 'active' : '' ?>">Transactions</a>
    <span class="separator">|</span>

    <?php if (!$is_blocked): ?>
        <a href="make_payment.php" class="<?= basename($_SERVER['PHP_SELF']) == 'make_payment.php' ? 'active' : '' ?>">Make Payment</a>
    <?php else: ?>
        <a class="disabled-link" title="Blocked by Admin">Make Payment</a>
    <?php endif; ?>
    <span class="separator">|</span>

    <?php if (!$is_blocked): ?>
        <a href="apply_loan.php" class="<?= basename($_SERVER['PHP_SELF']) == 'apply_loan.php' ? 'active' : '' ?>">Apply for Loan</a>
    <?php else: ?>
        <a class="disabled-link" title="Blocked by Admin">Apply for Loan</a>
    <?php endif; ?>
    <span class="separator">|</span>

    <?php if (!$is_blocked): ?>
        <a href="request_atm_button.php" class="<?= basename($_SERVER['PHP_SELF']) == 'request_atm_button.php' ? 'active' : '' ?>">ATM Card</a>
    <?php else: ?>
        <a class="disabled-link" title="Blocked by Admin">ATM Card</a>
    <?php endif; ?>
    <span class="separator">|</span>

    <a href="contact.php" class="<?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">Contact Us</a>
    <span class="separator">|</span>

    <a href="profile.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">Profile</a>

    <?php if ($is_blocked): ?>
        <span class="blocked-blink" title="You are blocked by admin">❌ Blocked</span>
    <?php endif; ?>
</nav>
<?php endif; ?>
