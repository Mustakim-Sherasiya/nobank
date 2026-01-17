<?php
require 'db_connect.php';
session_start();

$request_id = $_GET['request_id'] ?? null;
$pdo->prepare("UPDATE atm_requests SET status = 'rejected' WHERE id = ?")->execute([$request_id]);
header("Location: admin_atm_requests.php?msg=Rejected");
exit();
