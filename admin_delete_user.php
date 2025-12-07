<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo "Access denied. Not an admin.";
    exit;
}

require 'db/db_connection.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_users.php?deleted=1");
exit;
?>
