<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'] ?? 0;

// Fetch user details from DB
$stmt = $pdo->prepare("SELECT full_name, email, phone, address FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$full_name = $user['full_name'] ?? 'User';
$email = $user['email'] ?? 'Not provided';
$phone = $user['phone'] ?? 'Not provided';
$address = $user['address'] ?? 'Not provided';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | No Bank</title>
    <style>
        body {
            background-color: #1a1a2e;
            color: #e6e6e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 0;
            margin: 0;
            line-height: 1.5;
        }
        
        .profile-container {
            background-color: #1a1a2e;
            padding: 1.5rem;
            margin: 0;
            border-radius: 0 12px 12px 0;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            width: fit-content;
            max-width: 600px;
        }
        
        h2 {
            color: #4cc9f0;
            margin: 0 0 1rem 0;
            font-size: 1.5rem;
            border-bottom: 2px solid #0f3460;
            padding-bottom: 0.5rem;
        }
        
        .profile-details {
            background-color: #0f3460;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .profile-details p {
            margin: 0.75rem 0;
            font-size: 1rem;
        }
        
        strong {
            color: #ffffff;
            display: inline-block;
            width: 80px;
        }
        
        .notice-box {
            background-color: rgba(76, 201, 240, 0.1);
            border-left: 4px solid #4cc9f0;
            padding: 0.75rem;
            border-radius: 0 8px 8px 0;
            margin: 1rem 0;
            font-size: 0.9rem;
        }
        
        .notice-box h3 {
            margin: 0 0 0.5rem 0;
            font-size: 1rem;
        }
        
        .action-links {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }
        
        .logout-link {
            color: #4cc9f0;
            text-decoration: none;
            padding: 0.6rem 1rem;
            border: 1px solid #4cc9f0;
            border-radius: 6px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .logout-link:hover {
            background-color: rgba(76, 201, 240, 0.2);
        }
        
        .delete-btn {
            background-color: rgba(240, 84, 84, 0.1);
            color: #f05454;
            border: 1px solid #f05454;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: inherit;
            font-size: 0.9rem;
        }
        
        .delete-btn:hover {
            background-color: rgba(240, 84, 84, 0.2);
        }
    </style>
</head>
<body>
    <?php include 'user_navbar.php'; ?>
    
    <!-- Profile container starts immediately under navbar at top-left -->
    <div class="profile-container" style="margin-top: 0;">
        <h2>Welcome, <?= htmlspecialchars($full_name) ?>!</h2>
        
        <div class="profile-details">
            <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($address) ?></p>
        </div>
        
        <div class="notice-box">
            <h3>Important Notice</h3>
            <p>Admin messages will appear in your home address. Contact admin through Contact Us if this happens.</p>
        </div>
        
        <div class="action-links">
            <!-- Uncomment if you want to enable profile deletion -->
            <!-- <form method="POST" action="delete_profile.php" onsubmit="return confirm('Are you sure? This cannot be undone.');">
                <input type="hidden" name="user_id" value="<?= $user_id ?>">
                <button type="submit" class="delete-btn">Delete Profile</button>
            </form> -->
           
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </div>
</body>
</html>