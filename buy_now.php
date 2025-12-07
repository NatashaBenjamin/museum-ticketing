<?php
session_start();
require 'db/db_connection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request.");
}

$event_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();
$stmt->close();

if (!$event) {
    die("Event not found.");
}

// Handle purchase - add to cart and redirect
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$event_id])) {
    $_SESSION['cart'][$event_id]['quantity'] += 1;
} else {
    $_SESSION['cart'][$event_id] = [
        'event_id' => $event_id,
        'name' => $event['title'],
        'price' => $event['ticket_price'],
        'quantity' => 1,
        'image_url' => $event['image_url'] ?? 'assets/images/placeholder.png'
    ];
}

$_SESSION['flash'] = "Item added to cart!";
header("Location: checkout.php");
exit;
?>

