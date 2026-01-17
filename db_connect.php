<?php
// db_connect.php

$host = 'localhost';
$dbname = 'nobank';
$username = 'root';
$password = ''; // Leave empty if you're using default XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
