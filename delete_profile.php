<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    try {
        // Begin transaction
        $pdo->beginTransaction();

        // Step 1: Delete from child tables first (in correct order)
        $pdo->prepare("DELETE FROM loans WHERE user_id = ?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM atm_requests WHERE user_id = ?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM atm_cards WHERE user_id = ?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM transactions WHERE user_id = ?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM contact_messages WHERE user_id = ?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM accounts WHERE user_id = ?")->execute([$user_id]);

        // Step 2: Delete the user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);

        // Commit transaction
        $pdo->commit();

        // End session
        session_unset();
        session_destroy();

        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Account Deleted | No Bank</title>
            <style>
                body {
                    background-color: #1a1a2e;
                    color: #e6e6e6;
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    padding: 1rem;
                    text-align: center;
                }
                
                .deletion-container {
                    background-color: #16213e;
                    border-radius: 10px;
                    padding: 2rem;
                    max-width: 500px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
                    border: 1px solid rgba(240, 84, 84, 0.3);
                }
                
                h1 {
                    color: #f05454;
                    margin-bottom: 1.5rem;
                }
                
                p {
                    margin-bottom: 1.5rem;
                    font-size: 1.1rem;
                }
                
                .success-link {
                    color: #4cc9f0;
                    text-decoration: none;
                    font-weight: 600;
                    transition: color 0.3s;
                    display: inline-block;
                    margin-top: 1rem;
                    padding: 0.5rem 1rem;
                    border: 1px solid #4cc9f0;
                    border-radius: 6px;
                }
                
                .success-link:hover {
                    color: #3aa8d8;
                    background-color: rgba(76, 201, 240, 0.1);
                }
            </style>
        </head>
        <body>
            <div class="deletion-container">
                <h1>Account Deleted</h1>
                <p>Your profile and all associated data have been permanently removed from our system.</p>
                <a href="register.php" class="success-link">Create New Account</a>
            </div>
        </body>
        </html>
        <?php

    } catch (PDOException $e) {
        // Rollback on error
        $pdo->rollBack();
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Deletion Error | No Bank</title>
            <style>
                body {
                    background-color: #1a1a2e;
                    color: #e6e6e6;
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    padding: 1rem;
                    text-align: center;
                }
                
                .error-container {
                    background-color: #16213e;
                    border-radius: 10px;
                    padding: 2rem;
                    max-width: 500px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
                    border: 1px solid rgba(240, 84, 84, 0.3);
                }
                
                h1 {
                    color: #f05454;
                    margin-bottom: 1.5rem;
                }
                
                p {
                    margin-bottom: 1.5rem;
                    font-size: 1.1rem;
                }
                
                .error-message {
                    background-color: rgba(240, 84, 84, 0.1);
                    padding: 1rem;
                    border-radius: 6px;
                    margin-bottom: 1.5rem;
                }
                
                .return-link {
                    color: #4cc9f0;
                    text-decoration: none;
                    font-weight: 600;
                    transition: color 0.3s;
                    display: inline-block;
                    margin-top: 1rem;
                    padding: 0.5rem 1rem;
                    border: 1px solid #4cc9f0;
                    border-radius: 6px;
                }
                
                .return-link:hover {
                    color: #3aa8d8;
                    background-color: rgba(76, 201, 240, 0.1);
                }
            </style>
        </head>
        <body>
            <div class="error-container">
                <h1>Deletion Error</h1>
                <div class="error-message">
                    Error: <?php echo htmlspecialchars($e->getMessage()); ?>
                </div>
                <a href="user_dashboard.php" class="return-link">Return to Dashboard</a>
            </div>
        </body>
        </html>
        <?php
    }
} else {
    header("Location: user_dashboard.php");
    exit;
}