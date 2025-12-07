<?php
session_start();
require 'db/db_connection.php';

// Only allow admins
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo "Access denied.";
    exit;
}

// Validate POST and order_id
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);

    // Update order status to 'refunded'
    $stmt = $conn->prepare("UPDATE orders SET status = 'refunded' WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        // ✅ Redirect with success
        header("Location: admin_dashboard.php?refund=success");
        exit;
    } else {
        // ❌ Error handling
        echo "Failed to process refund.";
    }
} else {
    echo "Invalid request.";
}
?>
