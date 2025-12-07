<?php
session_start();
require 'db/db_connection.php';

if (!isset($_SESSION['user_id']) || empty($_POST['items'])) {
    header("Location: cart.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$items = $_POST['items'];

$total_amount = 0;
$valid_items = [];
$errors = [];

// 1️⃣ Validate each cart item
foreach ($items as $event_id => $item) {
    $event_id = (int)$event_id;
    $quantity = (int)$item['quantity'];
    $client_price = (float)$item['price'];

    if ($quantity <= 0) {
        $errors[] = "Invalid quantity for an item.";
        continue;
    }

    $stmt = $conn->prepare("SELECT title, ticket_price, available_tickets FROM events WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();

    if (!$event) {
        $errors[] = "Event no longer exists (ID: $event_id).";
        continue;
    }

    if ($event['available_tickets'] < $quantity) {
        $errors[] = "Not enough tickets available for: " . htmlspecialchars($event['title']);
        continue;
    }

    if ($client_price != (float)$event['ticket_price']) {
        $errors[] = "Price has changed for: " . htmlspecialchars($event['title']);
        continue;
    }

    $line_total = $event['ticket_price'] * $quantity;
    $total_amount += $line_total;

    $valid_items[] = [
        'event_id' => $event_id,
        'title' => $event['title'],
        'quantity' => $quantity,
        'price' => $event['ticket_price']
    ];
}

// 2️⃣ If errors, show message
if (!empty($errors)) {
    echo "<h4>🚫 Unable to place order:</h4><ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo '<a href="cart.php" class="btn btn-outline-primary mt-3">Return to Cart</a>';
    exit;
}

// 3️⃣ Insert order
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, order_date) VALUES (?, ?, 'paid', NOW())");
$stmt->bind_param("id", $user_id, $total_amount);
$stmt->execute();
$order_id = $stmt->insert_id;

// 4️⃣ Insert order_items and tickets, and update inventory
$item_stmt = $conn->prepare("INSERT INTO order_items (order_id, event_id, quantity, price_each) VALUES (?, ?, ?, ?)");
$update_stmt = $conn->prepare("UPDATE events SET available_tickets = available_tickets - ? WHERE event_id = ?");
$tickets_stmt = $conn->prepare("INSERT INTO tickets (user_id, event_id, quantity, purchase_date) VALUES (?, ?, ?, NOW())");

foreach ($valid_items as $item) {
    $item_stmt->bind_param("iiid", $order_id, $item['event_id'], $item['quantity'], $item['price']);
    $item_stmt->execute();

    $update_stmt->bind_param("ii", $item['quantity'], $item['event_id']);
    $update_stmt->execute();

    $tickets_stmt->bind_param("iii", $user_id, $item['event_id'], $item['quantity']);
    $tickets_stmt->execute();
}

// 5️⃣ Save receipt data for thank_you.php
$_SESSION['last_order'] = [];
foreach ($valid_items as $item) {
    $_SESSION['last_order'][] = [
        'name' => $item['title'],
        'price' => $item['price'],
        'quantity' => $item['quantity']
    ];
}

// 6️⃣ Final cleanup and redirect
unset($_SESSION['cart']);
$_SESSION['cart_count'] = 0;
$_SESSION['flash'] = "Order successfully placed!";
header("Location: thank_you.php");
exit;
?>


