<?php
session_start();
require 'db/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    // Collect data
    $event_id = (int) ($_POST['event_id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $price = (float) ($_POST['ticket_price'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 1);
    $image_url = $_POST['image_url'] ?? 'assets/images/placeholder.png';

    // Validation
    if (!$event_id || $price <= 0 || $quantity <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid item data.']);
        exit;
    }

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'redirect' => 'login.php']);
        exit;
    }

    $user_id = $_SESSION['user_id'];

    // Save to DB: Check if item exists in cart
    $check = $conn->prepare("SELECT cart_id FROM cart_items WHERE user_id = ? AND event_id = ?");
    $check->bind_param("ii", $user_id, $event_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $update = $conn->prepare("UPDATE cart_items SET quantity = quantity + ? WHERE user_id = ? AND event_id = ?");
        $update->bind_param("iii", $quantity, $user_id, $event_id);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart_items (user_id, event_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $event_id, $quantity);
        $insert->execute();
    }

    // Update session cart
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$event_id])) {
        $_SESSION['cart'][$event_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$event_id] = [
            'event_id' => $event_id,
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
            'image_url' => $image_url
        ];
    }

    $_SESSION['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));

    echo json_encode([
        'success' => true,
        'cart_count' => $_SESSION['cart_count']
    ]);
    exit;
}
?>

